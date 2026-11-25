<?php

namespace App\Http\Controllers\Certificate\Template;

use App\Http\Controllers\Controller;
use App\Http\Requests\Certificate\Template\StoreCertificateTemplateRequest;
use App\Http\Requests\Certificate\Template\UpdateCertificateTemplateRequest;
use App\Models\Certificate\Template\CertificateTemplate;
use App\Services\Certificate\Template\CertificateTemplateService;
use App\Traits\ApiResponseTrait;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Throwable;


class CertificateTemplateController extends Controller
{

    use ApiResponseTrait;

    public function __construct(private CertificateTemplateService $service) {}

    public function index()
    {
        try {
            return $this->successMessage($this->service->list(), 'Certificate retrieved.');
        } catch (Throwable $e) {
            return $this->fail($e);
        }
    }

    public function store(StoreCertificateTemplateRequest $request)
    {
        try {
            $template = $this->service->create(
                $request->validated(),
                $request->file('file')
            );
            return $this->successMessage($template, 'Certificate saved successfully', 201);
        } catch (Throwable $e) {
            return $this->fail($e);
        }
    }

    public function update(UpdateCertificateTemplateRequest $request, int $certificateTemplateId)
    {
        try {
            $template = $this->service->updateDesign($certificateTemplateId, $request->validated()['design_config']);

            return $this->successMessage($template, 'Certificate update successfully');
        } catch (Throwable $e) {
            return $this->fail($e);
        }
    }

    private function fail(Throwable $e)
    {
        $code = $e->getCode();
        $code = (is_int($code) && $code >= 400 && $code < 600) ? $code : 500;

        // Huwag ilabas ang internal na error message kapag 500
        return $this->errorMessage($code === 500 ? 'Something went wrong.' : $e->getMessage(), $code);
    }

    public function file(int $id)
    {
        $template = CertificateTemplate::findOrFail($id);
        $disk = Storage::disk('local');

        abort_unless(
            $template->file_path && $disk->exists($template->file_path),
            404,
            'File not found.'
        );

        return $disk->response(
            $template->file_path,
            $template->file_name,
            [
                'Content-Type'  => $disk->mimeType($template->file_path),
                'Cache-Control' => 'private, max-age=3600',
            ],
            'inline'
        );
    }

    public function destroy(int $certificateTemplateId)
    {
        try {
            $this->service->delete($certificateTemplateId);

            return $this->successMessage(null, 'Certificate deleted successfully.');
        } catch (Throwable $e) {
            return $this->fail($e);
        }
    }

    public function toggleActive(Request $request, int $certificateTemplateId)
    {
        $validated = $request->validate([
            'is_active' => 'required|boolean',
        ]);

        try {
            $template = $this->service->toggle($certificateTemplateId, $validated);

            return $this->successMessage(
                $template->is_active ? 'Certificate activated.' : 'Certificate deactivated.'
            );
        } catch (Throwable $e) {
            return $this->fail($e);
        }
    }
}
