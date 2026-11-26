<?php

namespace App\Http\Controllers\HR;

use App\Http\Controllers\Controller;
use App\Models\Employee\NominatedEmployee;
use App\Models\Event\Assessment\Assessment;
use App\Models\Event\Assessment\AssessmentAnswer;
use App\Traits\ApiResponseTrait;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Throwable;

class AssessmentResultController extends Controller
{
    use ApiResponseTrait;

    // ---------------------------------------------------------------
    // LISTAHAN NG SCORE (may search at pagination)
    // ---------------------------------------------------------------
// ---------------------------------------------------------------
// LISTAHAN NG SCORE (may search, filters at pagination)
// ---------------------------------------------------------------
public function listOfEmployeeScore(Request $request, int $assessmentId)
{
    // Nasa labas ng try para 422 ang ibabalik kapag mali ang input, hindi 500
    $validated = $request->validate([
        'search'            => 'nullable|string|max:100',
        'page'              => 'nullable|integer|min:1',
        'per_page'          => 'nullable|integer|min:1|max:100',
        // true = nag-submit na, false = hindi pa nag-submit
        'submission_status' => 'nullable|in:true,false,1,0',
        // passed / failed (para lang sa mga nag-submit na)
        'result'            => 'nullable|in:passed,failed',
    ]);

    $perPage = (int) ($validated['per_page'] ?? 10);
    $search  = trim($validated['search'] ?? '');
    $result  = $validated['result'] ?? null;

    // Hindi tinatanggap ng "boolean" rule ang string na "true"/"false", kaya manual ang convert
    $submissionStatus = isset($validated['submission_status'])
        ? filter_var($validated['submission_status'], FILTER_VALIDATE_BOOLEAN)
        : null;

    try {
        $assessment   = $this->findAssessment($assessmentId);
        $passingScore = (int) $assessment->passing_score;

        $paginator = NominatedEmployee::query()
            // LEFT JOIN: kasama pati ang mga walang sagot pa
            ->leftJoinSub(
                $this->scoresQuery($assessmentId),
                'scores',
                'scores.nominated_employee_id',
                '=',
                'nominated_employees.id'
            )
            ->select(
                'nominated_employees.*',
                'scores.total_score',
                'scores.nominated_employee_id as scored_employee_id'
            )
            // Mga participant lang ng schedule ng assessment na ito
            ->where('nominated_employees.event_schedule_id', $assessment->event_schedule_id)
            ->where('nominated_employees.nominate_status', 'Approved')
            // SEARCH: pangalan lang
            ->when(
                $search !== '',
                fn ($q) => $q->where('nominated_employees.full_name', 'like', "%{$search}%")
            )
            // FILTER: nag-submit na
            ->when(
                $submissionStatus === true,
                fn ($q) => $q->whereNotNull('scores.nominated_employee_id')
            )
            // FILTER: hindi pa nag-submit
            ->when(
                $submissionStatus === false,
                fn ($q) => $q->whereNull('scores.nominated_employee_id')
            )
            // FILTER: passed (submitted lang, score >= passing score)
            ->when(
                $result === 'passed',
                fn ($q) => $q->whereNotNull('scores.nominated_employee_id')
                             ->where('scores.total_score', '>=', $passingScore)
            )
            // FILTER: failed (submitted lang, score < passing score)
            ->when(
                $result === 'failed',
                fn ($q) => $q->whereNotNull('scores.nominated_employee_id')
                             ->where('scores.total_score', '<', $passingScore)
            )
            // Mga nag-submit muna, pinakamataas na score ang una; sunod ang mga hindi pa, alphabetical
            ->orderByRaw('CASE WHEN scores.nominated_employee_id IS NULL THEN 1 ELSE 0 END')
            ->orderByDesc('scores.total_score')
            ->orderBy('nominated_employees.full_name')
            ->paginate($perPage)
            ->withQueryString() // dala ang search, filters at per_page sa mga link
            ->through(function ($employee) use ($passingScore) {
                $submitted = $employee->scored_employee_id !== null;

                return [
                    'nominated_employee_id' => $employee->nominated_employee_id,
                    'full_name'             => $employee->full_name,
                    'submission_status'     => $submitted,
                    'total_score'           => $submitted ? (int) $employee->total_score : 0,
                    // null kapag hindi pa nag-submit, kasi wala pang resulta
                    'passed'                => $submitted ? (int) $employee->total_score >= $passingScore : null,
                ];
            });

        return $this->successMessage([
            'assessmentId'  => $assessment->id,
            'title'         => $assessment->title,
            'passing_score' => $passingScore,
            'total_points'  => (int) $assessment->total_points,
            'employees'     => $paginator,
        ], 'Employee Score');
    } catch (Throwable $e) {
        // return $this->fail($e);
    }
}
    // ---------------------------------------------------------------
    // CHART DATA (mga bilang lang, walang listahan)
    // ---------------------------------------------------------------
    public function assessmentSummary(int $assessmentId)
    {
        try {
            $assessment   = $this->findAssessment($assessmentId);
            $passingScore = (int) $assessment->passing_score;

            // Lahat ng nominated na employee ng schedule ng assessment na ito
            $totalParticipants = NominatedEmployee::where('event_schedule_id', $assessment->event_schedule_id)
                ->where('nominate_status', 'Approved')
                ->count();

            // Isang query: ilan ang nag-submit at ilan sa kanila ang pumasa (approved lang)
            $stats = DB::query()
                ->fromSub($this->scoresQuery($assessmentId), 's')
                ->join('nominated_employees as ne', 'ne.id', '=', 's.nominated_employee_id')
                ->where('ne.nominate_status', 'Approved')
                ->selectRaw(
                    'COUNT(*) as submitted,
                    SUM(CASE WHEN s.total_score >= ? THEN 1 ELSE 0 END) as passed',
                    [$passingScore]
                )
                ->first();

            $submitted = (int) ($stats->submitted ?? 0);
            $passed    = (int) ($stats->passed ?? 0);
            $pending   = max($totalParticipants - $submitted, 0);

            return $this->successMessage([
                'assessmentId'  => $assessment->id,
                // 'title'         => $assessment->title,
                // 'passing_score' => $passingScore,
                // 'total_points'  => (int) $assessment->total_points,

                'total_number_of_participant'        => $totalParticipants,
                'total_number_of_submit_assessment'  => $submitted,
                'total_number_of_pending_assessment' => $pending,

                'total_number_of_passed' => $passed,
                'total_number_of_failed' => $submitted - $passed,
            ], 'Assessment Summary');
        } catch (Throwable $e) {
            // return $this->fail($e);
        }
    }

    // ---------------------------------------------------------------
    // Pinagsasaluhan ng dalawang method sa itaas
    // ---------------------------------------------------------------

    // Assessment kasama ang pinakamataas na posibleng score (kabuuan ng points ng lahat ng tanong)
    private function findAssessment(int $assessmentId): Assessment
    {
        return Assessment::withSum('questions as total_points', 'points')
            ->findOrFail($assessmentId);
    }

    // Total score kada employee, para lang sa assessment na ito
    private function scoresQuery(int $assessmentId)
    {
        return AssessmentAnswer::query()
            ->join(
                'assessment_questions as q',
                'q.id',
                '=',
                'assessment_answers.assessment_question_id'
            )
            ->where('q.assessment_id', $assessmentId)
            ->groupBy('assessment_answers.nominated_employee_id')
            ->selectRaw('
                assessment_answers.nominated_employee_id,
                SUM(assessment_answers.earned_points) as total_score
            ');
    }
}
