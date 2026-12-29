<?php

use App\Http\Controllers\Arms\EmployeeAttendanceController;
use App\Http\Controllers\Arms\EmployeeScheduleController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Certificate\Template\CertificateTemplateController;
use App\Http\Controllers\Erms\Assessment\AssessmentController as ErmsAssessmentController;
use App\Http\Controllers\Erms\Certificate\CertificateController as CertificateCertificateController;
use App\Http\Controllers\Erms\Documents\DocumentController;
use App\Http\Controllers\Erms\EmployeeEventController;
use App\Http\Controllers\Erms\Form\EmployeeCascadingController;
use App\Http\Controllers\Erms\Form\EmployeeEvalautionInstrumentController;
use App\Http\Controllers\Erms\Form\EmployeeLearnerProgressFormController;
use App\Http\Controllers\Erms\Form\EmployeeLearningApplicationMonitoringFormController;
use App\Http\Controllers\Erms\Form\EmployeeLearningApplicationPlanFormController;
use App\Http\Controllers\Erms\Form\EmployeeLearningImplementationFormController;
use App\Http\Controllers\Erms\Form\EmployeeNonAttendanceController;
use App\Http\Controllers\Erms\Form\EmployeeTrainingEvaluationController;
use App\Http\Controllers\Event\AssessmentController;
use App\Http\Controllers\Event\EventController;
use App\Http\Controllers\Event\Library\EventCategoryController;
use App\Http\Controllers\Event\Library\EventModeController;
use App\Http\Controllers\Event\Library\EventSourceController;
use App\Http\Controllers\Event\Library\EventTitleController;
use App\Http\Controllers\Event\Library\EventTypeController;
use App\Http\Controllers\Event\Library\EventVenueController;
use App\Http\Controllers\Event\Library\SpeakerController;
use App\Http\Controllers\Event\Request\EventRequestController;
use App\Http\Controllers\Event\ScheduleController;
use App\Http\Controllers\Feedback\FeedBackController;
use App\Http\Controllers\File\ExcelController;
use App\Http\Controllers\File\PDFController;
use App\Http\Controllers\HR\AssessmentResultController;
use App\Http\Controllers\HR\CertificateController;
use App\Http\Controllers\HR\DashboardController;
use App\Http\Controllers\HR\EmployeeFormSubmissionController;
use App\Http\Controllers\HR\NominatedEmployeeController;
use App\Http\Controllers\HR\OfficeEmployeeController;
use App\Http\Controllers\Mobile\EventAttendanceController;
use App\Http\Controllers\Mobile\QR\ScanController;
use App\Http\Controllers\NotificationController;

use App\Http\Controllers\Office\BpmController;
use App\Http\Controllers\Office\DashboardController as OfficeDashboardController;

use App\Http\Controllers\Office\EmployeeController;

use App\Http\Controllers\Office\EventController as OfficeEventController;
use App\Http\Controllers\Office\NominationFormController;
use App\Http\Controllers\Office\OfficeController;
use App\Http\Controllers\Office\PostActivityReportController;
use App\Http\Controllers\Print\FormPdfController;

use App\Http\Controllers\ReportController;;
use App\Http\Controllers\User\PermissionController;
use App\Http\Controllers\User\RoleController;
use App\Http\Controllers\User\UserController;
use Illuminate\Support\Facades\Route;












// Route::prefix('mobile')->group(function () {
//     Route::get('/event', [EventAttendanceController::class, 'getListEvent']);
//     Route::get('/event-attendance/{eventScheduleId}', [EventAttendanceController::class, 'getEventScheduleEmployeeAttendance']);

//     Route::prefix('scan')->group(function () {
//         Route::post('/attendance', [ScanController::class, 'store']);
//     });
// });

Route::prefix('certification')->group(function () {

    Route::get('/preview/{nominatedEmployeeId}', [CertificateController::class, 'preview']); // list of employee for 
    Route::post('/send/{nominatedEmployeeId}', [CertificateController::class, 'send']);
    Route::get('/release', [CertificateController::class, 'employeeCertificateRelease']);
    Route::get('/list/certificate/{controlNo}', [CertificateController::class, 'employeeListOfCertificate']);

    //  Route::get('employee/{controlNo}', [CertificateController::class, 'employeeListOfCertificate']);

    Route::get('/employee/profile/{controlNo}', [CertificateController::class, 'getEmployeeProfile']);
    Route::get('/training/{controlNo}', [CertificateController::class, 'certificateTraining']);
});



Route::prefix('arms')->group(function () {
    Route::get('/event/employee/{eventScheduleId}', [EmployeeScheduleController::class, 'employeeScheduleEvent']); // list of employee for 
    // Route::get('/event/employee/{eventScheduleId}', [EmployeeScheduleController::class, 'employeeScheduleEvent']); // list of employee for 
});


Route::middleware('auth:sanctum')->group(function () {
    //   Route::get('/employeeNominated/{eventId}/{eventScheduleId}', [NominationFormController::class, 'employeeNominated']);

    Route::prefix('user')->group(function () {
        Route::post('/login', [AuthController::class, 'login'])->withoutMiddleware(['auth:sanctum']);
        Route::put('/edit/{userId}', [UserController::class, 'edit']);
        Route::delete('/delete/{userId}', [UserController::class, 'destroy']);
        Route::post('/logout', [AuthController::class, 'logout']);
        Route::get('/profile', [AuthController::class, 'profileView']);
        Route::put('/profile/update', [AuthController::class, 'profileUpdate']);
    });


    Route::prefix('erms')->group(function () {

        Route::get('/index/{controlNo}', [EmployeeEventController::class, 'index'])->withoutMiddleware(['auth:sanctum']);
        Route::get('/view/event/{eventId}/schedule/{scheduleId}/{controlNo}', [EmployeeEventController::class, 'show'])->withoutMiddleware(['auth:sanctum']);
        Route::get('/competency/event/{eventId}/schedule/{scheduleId}/{controlNo}', [EmployeeEventController::class, 'competencyEvent'])->withoutMiddleware(['auth:sanctum']);

        Route::prefix('form')->group(function () {
            Route::get('/event/{eventId}/schedule/{scheduleId}/{controlNo}/{formName}', [EmployeeEventController::class, 'getForm'])->withoutMiddleware(['auth:sanctum']);
            Route::get('/learner-progress/{employeeFormSubmissionId}', [EmployeeEventController::class, 'viewLearnerProgress'])->withoutMiddleware(['auth:sanctum']);
            Route::get('/learning-application-monitoring/{employeeFormSubmissionId}', [EmployeeEventController::class, 'viewLearnerApplicationMonitoring'])->withoutMiddleware(['auth:sanctum']);
            Route::get('/learning-application-plan/{employeeFormSubmissionId}', [EmployeeEventController::class, 'viewLearningApplicationPlan'])->withoutMiddleware(['auth:sanctum']);
            Route::get('/learning-implementation/{employeeFormSubmissionId}', [EmployeeEventController::class, 'viewLearningImplementation'])->withoutMiddleware(['auth:sanctum']);
            Route::get('/resource-speaker-evaluation/{employeeFormSubmissionId}', [EmployeeEventController::class, 'viewResourcesSpeakerEvaluation'])->withoutMiddleware(['auth:sanctum']);
            Route::get('/evaluation-instrument/{employeeFormSubmissionId}', [EmployeeEventController::class, 'viewEvaluationInstrument'])->withoutMiddleware(['auth:sanctum']);
        });

        Route::prefix('learner-progress')->group(function () {
            // Route::get('/{learnerProgressFormId}', [EmployeeLearnerProgressFormController::class, 'show'])->withoutMiddleware(['auth:sanctum']);
            Route::post('/store', [EmployeeLearnerProgressFormController::class, 'store'])->withoutMiddleware(['auth:sanctum']);
            Route::put('/upload/supporting/image/{learnerProgressFormId}', [EmployeeLearnerProgressFormController::class, 'upload'])->withoutMiddleware(['auth:sanctum']);
            // Route::put('/update/{learnerProgressFormId}', [EmployeeLearnerProgressFormController::class, 'update'])->withoutMiddleware(['auth:sanctum']);
            Route::get('/image/{learnerProgressFormId}', [EmployeeLearnerProgressFormController::class, 'viewImage'])->withoutMiddleware(['auth:sanctum']);

            Route::delete('/delete/{learnerProgressFormId}', [EmployeeLearnerProgressFormController::class, 'destroy'])->withoutMiddleware(['auth:sanctum']);
        });

        Route::prefix('learning-application-monitoring')->group(function () {
            // Route::get('/{learningMonitoringFormId}', [EmployeeLearningApplicationMonitoringFormController::class, 'show'])->withoutMiddleware(['auth:sanctum']);
            Route::post('/store', [EmployeeLearningApplicationMonitoringFormController::class, 'store'])->withoutMiddleware(['auth:sanctum']);
            Route::put('/upload/supporting/image/{learningMonitoringFormId}', [EmployeeLearningApplicationMonitoringFormController::class, 'upload'])->withoutMiddleware(['auth:sanctum']);
            Route::get('/image/{learningMonitoringFormId}', [EmployeeLearningApplicationMonitoringFormController::class, 'viewImage'])->withoutMiddleware(['auth:sanctum']);

            // Route::put('/update/{learningMonitoringFormId}', [EmployeeLearningApplicationMonitoringFormController::class, 'update'])->withoutMiddleware(['auth:sanctum']);
            Route::delete('/delete/{learningMonitoringFormId}', [EmployeeLearningApplicationMonitoringFormController::class, 'destroy'])->withoutMiddleware(['auth:sanctum']);
        });

        Route::prefix('learning-application-plan')->group(function () {
            Route::get('/{learningApplicationPlanFormId}', [EmployeeLearningApplicationPlanFormController::class, 'show'])->withoutMiddleware(['auth:sanctum']);
            Route::post('/store', [EmployeeLearningApplicationPlanFormController::class, 'store'])->withoutMiddleware(['auth:sanctum']);
            Route::put('/upload/supporting/image/{learningApplicationPlanFormId}', [EmployeeLearningApplicationPlanFormController::class, 'upload'])->withoutMiddleware(['auth:sanctum']);
            Route::get('/image/{learningApplicationPlanFormId}', [EmployeeLearningApplicationPlanFormController::class, 'viewImage'])->withoutMiddleware(['auth:sanctum']);

            // Route::put('/update/{learningApplicationPlanFormId}', [EmployeeLearningApplicationPlanFormController::class, 'update'])->withoutMiddleware(['auth:sanctum']);
            Route::delete('/delete/{learningApplicationPlanFormId}', [EmployeeLearningApplicationPlanFormController::class, 'destroy'])->withoutMiddleware(['auth:sanctum']);
        });

        Route::prefix('learning-implementation')->group(function () {
            // Route::get('/{learningImplementationFormId}', [EmployeeLearningImplementationFormController::class, 'show'])->withoutMiddleware(['auth:sanctum']);
            Route::post('/store', [EmployeeLearningImplementationFormController::class, 'store'])->withoutMiddleware(['auth:sanctum']);
            Route::put('/upload/supporting/image/{learningImplementationFormId}', [EmployeeLearningImplementationFormController::class, 'upload'])->withoutMiddleware(['auth:sanctum']);
            Route::get('/image/{learningImplementationFormId}', [EmployeeLearningImplementationFormController::class, 'viewImage'])->withoutMiddleware(['auth:sanctum']);

            // Route::put('/update/{learningImplementationFormId}', [EmployeeLearningImplementationFormController::class, 'update'])->withoutMiddleware(['auth:sanctum']);
            Route::delete('/delete/{learningImplementationFormId}', [EmployeeLearningImplementationFormController::class, 'destroy'])->withoutMiddleware(['auth:sanctum']);
        });


        Route::prefix('evaluation-instrument')->group(function () {
            Route::post('/store', [EmployeeEvalautionInstrumentController::class, 'store'])->withoutMiddleware(['auth:sanctum']);
            Route::put('/upload/supporting/image/{evaluationInstrumentId}', [EmployeeEvalautionInstrumentController::class, 'upload'])->withoutMiddleware(['auth:sanctum']);
            Route::get('/image/{evaluationInstrumentId}', [EmployeeEvalautionInstrumentController::class, 'viewImage'])->withoutMiddleware(['auth:sanctum']);
        });

        Route::prefix('cascading')->group(function () {
            Route::get('/employee/{nominatedEmployeeId}', [EmployeeCascadingController::class, 'cascading'])->withoutMiddleware(['auth:sanctum']);
        });


        Route::prefix('resource-speaker-evaluation')->group(function () {
            Route::post('/store', [EmployeeTrainingEvaluationController::class, 'store'])->withoutMiddleware(['auth:sanctum']);
            Route::put('/upload/supporting/image/{resourceSpeakerEvaluationId}', [EmployeeTrainingEvaluationController::class, 'upload'])->withoutMiddleware(['auth:sanctum']);
            Route::get('/image/{resourceSpeakerEvaluationId}', [EmployeeTrainingEvaluationController::class, 'viewImage'])->withoutMiddleware(['auth:sanctum']);
        });


        Route::prefix('document')->group(function () {
            Route::post('/store', [DocumentController::class, 'storeDocument'])->withoutMiddleware(['auth:sanctum']);
            Route::get('/file/event/{eventId}/schedule/{eventScheduleId}/{controlNo}', [DocumentController::class, 'getImage'])->withoutMiddleware(['auth:sanctum']);
            Route::get('/file/{document}', [DocumentController::class, 'viewFile'])->withoutMiddleware(['auth:sanctum']);
            Route::delete('/file/{document}', [DocumentController::class, 'deleteDocument'])->withoutMiddleware(['auth:sanctum']);
        });

        Route::prefix('certificate')->group(function () {
            Route::get('list/{controlNo}', [CertificateCertificateController::class, 'myCertificate'])->withoutMiddleware(['auth:sanctum']);
            Route::get('file/{certificate}', [CertificateCertificateController::class, 'viewfile'])->withoutMiddleware(['auth:sanctum']);
        });

        Route::prefix('notifications')->group(function () {
            Route::get('controlno/{controlNo}', [NotificationController::class, 'ermsNotification'])->withoutMiddleware(['auth:sanctum']);
            Route::put('/{id}/read', [NotificationController::class, 'ermsMarkAsRead'])->withoutMiddleware(['auth:sanctum']);
            Route::get('/unread/count', [NotificationController::class, 'ermsunreadCount'])->withoutMiddleware(['auth:sanctum']);
        });


        Route::prefix('print')->group(function () {
            Route::get('/form-submissions/{submissionId}/pdf/learner-progress', [FormPdfController::class, 'learnerProgress'])->withoutMiddleware(['auth:sanctum']);
            Route::get('/form-submissions/{submissionId}/pdf/learning-application-plan', [FormPdfController::class, 'learningApplicationPlan'])->withoutMiddleware(['auth:sanctum']);
            Route::get('/form-submissions/{submissionId}/pdf/learning-implementation', [FormPdfController::class, 'learningImplementation'])->withoutMiddleware(['auth:sanctum']);
            Route::get('/form-submissions/{submissionId}/pdf/learning-application-monitoring', [FormPdfController::class, 'learningApplicationMonitoring'])->withoutMiddleware(['auth:sanctum']);
            Route::get('/form-submissions/{submissionId}/pdf/resource-speaker-evaluation', [FormPdfController::class, 'resourceSpeakerEvaluation'])->withoutMiddleware(['auth:sanctum']);
            Route::get('/form-submissions/{submissionId}/pdf/evaluation-instrument', [FormPdfController::class, 'evaluationInstrument'])->withoutMiddleware(['auth:sanctum']);
        });

        Route::prefix('assessment')->group(function () {

            Route::get('/{assessmentId}', [AssessmentController::class, 'getAssessment'])->withoutMiddleware(['auth:sanctum']);
            Route::post('/{assessmentId}/submit', [ErmsAssessmentController::class, 'submitAssessmentAnswer'])->withoutMiddleware(['auth:sanctum']);
            Route::get('{assessmentId}/result', [ErmsAssessmentController::class, 'myResult'])->withoutMiddleware(['auth:sanctum']);
        });

        Route::prefix('incomplete-attendance')->group(function () {
            Route::get('/generate/{nominatedEmployeeId}', [EmployeeNonAttendanceController::class, 'generateNonAttendance'])->withoutMiddleware(['auth:sanctum']);
            Route::post('/upload/justification', [EmployeeNonAttendanceController::class, 'uploadNonAttendance'])->withoutMiddleware(['auth:sanctum']);
            Route::get('/view/justification/{employeeNonAttendanceId}', [EmployeeNonAttendanceController::class, 'viewImageNonAttendance'])->withoutMiddleware(['auth:sanctum']);
        });
    });

    Route::prefix('notifications')->group(function () {
        Route::get('/', [NotificationController::class, 'index']);
        Route::put('/{id}/read', [NotificationController::class, 'markAsRead']);
        Route::get('/unread/count', [NotificationController::class, 'unreadCount']);
    });

    Route::prefix('employee')->group(function () {
        Route::get('/{controlNo}/photo', [EmployeeController::class, 'photo']);
    });
});

//------------------------------------------------------office admin -------------------------------------------------------------\\


Route::middleware(['auth:sanctum', 'role:office_admin'])->group(function () {

    Route::prefix('office')->group(function () {

        Route::prefix('dashboard')->group(function () {
            Route::get('/calendar', [OfficeDashboardController::class, 'eventDate']);
            Route::get('/event/status', [OfficeDashboardController::class, 'eventStatus']);
        });

        Route::prefix('employee')->group(function () {
            Route::get('/', [OfficeController::class, 'show']);
            Route::post('/store', [EmployeeController::class, 'store']);
            Route::get('/nomination-list', [EmployeeController::class, 'index']);
            Route::put('/nominated-employee/{nominatedEmployeeId}/reason', [EmployeeController::class, 'editReason']);
            Route::delete('/delete/{nominatedEmployeeId}', [EmployeeController::class, 'destory']); //  employee remove on the nominated event
            Route::get('/leave/application/checker', [EmployeeController::class, 'leaveApplicationChecker']);
        });

        Route::prefix('event')->group(function () {
            Route::get('/list-of-event', [OfficeEventController::class, 'index']);
            Route::get('/view-event/{scheduleId}', [OfficeEventController::class, 'show']);
            Route::get('/employee/nominate/{scheduleId}', [EmployeeController::class, 'employeeNominatedByOffice']); // list of employee nominated


            Route::prefix('request')->group(function () {
            Route::post('/store', [EventRequestController::class, 'storeRequest']);
            Route::delete('/delete/{eventRequestedId}', [EventRequestController::class, 'deleteRequest']);
            // Route::get('/show', [EventRequestController::class, 'indexRequest']);
            Route::get('/list', [EventRequestController::class, 'indexRequest']);
            Route::post('/nominate-employee', [EventRequestController::class, 'storeEmployeeRequest']);
            // Route::get('/employee-nominated', [EventRequestController::class, 'storeEmployeeRequest']);

        });
        });

        Route::prefix('form')->group(function () {
            Route::get('/inhouse-nomination/{eventId}/{eventScheduleId}', [NominationFormController::class, 'inHouseNomination']);
            Route::get('/post-activity-report/{eventId}', [PostActivityReportController::class, 'generatePostActivityReport']);
        });

        Route::prefix('bpm')->group(function () {

            Route::get('/list', [BpmController::class, 'getListBpm']);
            Route::post('/store', [BpmController::class, 'storeBpm']);
            Route::get('/view/{bpmDateId}', [BpmController::class, 'viewBpm']);
            Route::delete('/delete/{bpmDateId}', [BpmController::class, 'deleteBpm']);
            Route::post('/edit/{bpmDateId}', [BpmController::class, 'updateBpm']);
        });
    });
});


//------------------------------------------------------hr admin -------------------------------------------------------------\\

Route::middleware(['auth:sanctum', 'role:hr_admin'])->group(function () {

    Route::prefix('hr')->group(function () {

        Route::prefix('dashboard')->group(function () {
            Route::get('/up-coming/events', [DashboardController::class, 'index']);
            Route::get('/calendar', [DashboardController::class, 'calendar']);
            Route::get('/event/status', [DashboardController::class, 'numberEventStatus']);
        });


        Route::prefix('employee')->group(function () {
            Route::get('/list/suggested/training/{office}', [OfficeEmployeeController::class, 'show']);
        });


        Route::prefix('pdf')->group(function () {
            Route::get('attendance/{eventId}/{eventScheduleId}/{scheduleDateTimeId}', [PDFController::class, 'attendanceSheet']);
            Route::get('nomination/{eventId}/{eventScheduleId}/', [PDFController::class, 'nomination']);
        });

        Route::prefix('bpm')->group(function () {
            Route::get('/submitted', [BpmController::class, 'bpmSubmittedByOffice']);
            Route::get('/view/{bpmDateId}', [BpmController::class, 'viewBpm']);
        });
    });


    // Roles
    Route::prefix('role')->group(function () {
        Route::get('/index', [RoleController::class, 'index']);
        Route::post('/store', [RoleController::class, 'store']);
        Route::put('/update/{roleId}', [RoleController::class, 'update']);
        Route::delete('/destroy/{roleId}', [RoleController::class, 'destroy']);
    });

    // Permission
    Route::prefix('permission')->group(function () {
        Route::get('/index', [PermissionController::class, 'index']);
        Route::post('/store', [PermissionController::class, 'store']);
        Route::put('/update/{permissionId}', [PermissionController::class, 'update']);
        Route::delete('/destroy/{permissionId}', [PermissionController::class, 'destroy']);
    });

    Route::prefix('type')->group(function () {
        Route::get('/', [EventTypeController::class, 'index']);
        Route::post('/store', [EventTypeController::class, 'store']);
        Route::put('/update/{typeId}', [EventTypeController::class, 'update']);
        Route::delete('/delete/{typeId}', [EventTypeController::class, 'destroy']);
    });

    Route::prefix('mode')->group(function () {
        Route::get('/', [EventModeController::class, 'index']);
        Route::post('/store', [EventModeController::class, 'store']);
        Route::put('/update/{modeId}', [EventModeController::class, 'update']);
        Route::delete('/delete/{modeId}', [EventModeController::class, 'destroy']);
    });

    Route::prefix('category')->group(function () {
        Route::get('/', [EventCategoryController::class, 'index']);
        Route::post('/store', [EventCategoryController::class, 'store']);
        Route::put('/update/{categoryId}', [EventCategoryController::class, 'update']);
        Route::delete('/delete/{categoryId}', [EventCategoryController::class, 'destroy']);
    });

    Route::prefix('source')->group(function () {
        Route::get('/index', [EventSourceController::class, 'index']);
        Route::post('/store', [EventSourceController::class, 'store']);
        Route::put('/update/{sourceId}', [EventSourceController::class, 'update']);
        Route::delete('/delete/{sourceId}', [EventSourceController::class, 'destroy']);
    });

    Route::prefix('title')->group(function () {
        Route::get('/', [EventTitleController::class, 'index']);
        Route::post('/store', [EventTitleController::class, 'store']);
        Route::put('/update/{titleId}', [EventTitleController::class, 'update']);
        Route::delete('/delete/{titleId}', [EventTitleController::class, 'destroy']);
    });


    Route::prefix('venue')->group(function () {
        Route::get('/', [EventVenueController::class, 'index']);
        Route::post('/store', [EventVenueController::class, 'store']);
        Route::put('/update/{venueId}', [EventVenueController::class, 'update']);
        Route::delete('/delete/{venueId}', [EventVenueController::class, 'destroy']);
    });


    Route::prefix('speaker')->group(function () {
        Route::get('/', [SpeakerController::class, 'index']);
        Route::get('/fetch', [SpeakerController::class, 'fetchSpeaker']);
        Route::get('/show/{speakerId}', [SpeakerController::class, 'show']);
        Route::post('/store', [SpeakerController::class, 'store']);
        Route::put('/update/{speakerId}', [SpeakerController::class, 'update']);
        Route::delete('/delete/{speakerId}', [SpeakerController::class, 'destroy']);
        Route::get('history/{speakerId}', [SpeakerController::class, 'history']);
    });




    Route::prefix('event')->group(function () {
        Route::get('/index', [EventController::class, 'index']);
        Route::post('/store', [EventController::class, 'store']);
        Route::put('/edit/{eventId}', [EventController::class, 'edit']);
        Route::get('/view/{eventId}', [EventController::class, 'view']);
        Route::get('/details/{eventId}/{eventScheduleId}', [EventController::class, 'eventDetails']);
        Route::get('/nominated-employee/{eventId}/{eventScheduleId}', [EventController::class, 'show']);
        Route::delete('/delete/{eventId}', [EventController::class, 'destory']);
        Route::get('/details-offices/{eventId}', [EventController::class, 'eventDetailsOffice']);
        
        Route::prefix('schedule')->group(function () {
            Route::post('/store', [ScheduleController::class, 'store']);
            Route::put('/edit/{eventScheduleId}', [ScheduleController::class, 'edit']);
            Route::get('/view/{eventScheduleId}', [ScheduleController::class, 'view']);
            Route::put('/update-status/{eventScheduleId}', [ScheduleController::class, 'update']);
            Route::delete('/delete/{eventScheduleId}', [ScheduleController::class, 'destory']);
        });


        Route::prefix('employee')->group(function () {
            Route::put('/nomination/approval/{nominatedEmployeeId}', [NominatedEmployeeController::class, 'update']);
            Route::get('/information/{nominatedEmployeeId}', [NominatedEmployeeController::class, 'show'])->withoutMiddleware([
                'auth:sanctum',
                'role:hr_admin'
            ]);
            Route::get('/list/forms/', [EmployeeFormSubmissionController::class, 'index']);
            Route::get('/forms', [EmployeeFormSubmissionController::class, 'show']);
            Route::get('/list/assessment/', [EmployeeFormSubmissionController::class, 'employeeAssessment']);
            Route::get('/{controlNo}/photo', [EmployeeController::class, 'photo'])->withoutMiddleware([
                'auth:sanctum',
                'role:hr_admin'
            ]);

            Route::prefix('submission')->group(function () {
                Route::put('/update/{employeeFormSubmissionId}', [EmployeeFormSubmissionController::class, 'update']); // approved or returned with remarks
                Route::get('/list/schedule/{scheduleId}', [EmployeeFormSubmissionController::class, 'listOfEmployeeSubmitted']); // list of employee submitted
                Route::get('/event/participants', [EmployeeFormSubmissionController::class, 'listOfEventParticipants']); // list of employee submitted
                Route::get('/event/{eventId}/schedule/{scheduleId}', [EmployeeFormSubmissionController::class, 'eventDetails']); // list of employee submitted

            });

            Route::prefix('attendance')->group(function () {
                // Route::get('/{nominatedEmployeeId}', [EmployeeAttendanceController::class, 'show']);
                Route::get('/data/{nominatedEmployeeId}', [EmployeeAttendanceController::class, 'show'])->withoutMiddleware([
                    'auth:sanctum',
                    'role:hr_admin'
                ]);
                // Route::post('/present', [EmployeeAttendanceController::class, 'store']);
            });

            Route::prefix('documents')->group(function () {
                Route::get('/event/{eventId}/schedule/{eventScheduleId}/{controlNo}', [DocumentController::class, 'getImage']);
                Route::get('/file/{document}', [DocumentController::class, 'viewFile']);
            });
        });


        Route::prefix('assessment')->group(function () {

            Route::get('/{assessmentId}', [AssessmentController::class, 'getAssessment']);
            Route::get('/print/{assessmentId}', [AssessmentController::class, 'printAssessment']);
            Route::get('/employee/score/{assessmentId}', [AssessmentResultController::class, 'listOfEmployeeScore']);
            Route::get('/summary/{assessmentId}', [AssessmentResultController::class, 'assessmentSummary']);
        });

        Route::prefix('feedback')->group(function () {

            Route::get('/{feedbackId}', [FeedBackController::class, 'show']);
            Route::post('/store', [FeedBackController::class, 'store']);
            // Route::get('/employee/score/{assessmentId}', [AssessmentResultController::class, 'listOfEmployeeScore']);
            // Route::get('/summary/{assessmentId}', [AssessmentResultController::class, 'assessmentSummary']);
        });

        
        Route::prefix('speaker')->group(function () {
            Route::get('generate/{speakerId}', [SpeakerController::class, 'generateSpeakerProfile']);
        });

        Route::prefix('request')->group(function () {
            Route::get('/list', [EventRequestController::class, 'getEventRequest']);
            Route::get('/show/{eventRequestedId}', [EventRequestController::class, 'getShowEvent'])->withoutMiddleware([
                    'auth:sanctum',
                    'role:hr_admin'
                ]);
            Route::get('/{eventRequestedId}/document/{field}', [EventRequestController::class, 'viewDocument'])->withoutMiddleware([
                    'auth:sanctum',
                    'role:hr_admin'
                ]);
            Route::post('/approve/{eventRequestedId}', [EventRequestController::class, 'approve']); // for approved
            Route::post('/disapprove/{eventRequestedId}', [EventRequestController::class, 'disapprove']); // for approved

            });
    });

    Route::prefix('user')->group(function () {
        Route::get('/index', [UserController::class, 'index']);
        Route::post('/register', [AuthController::class, 'register']);
        Route::get('/structure', [AuthController::class, 'officeStructure']);
        Route::put('/update/{userId}', [AuthController::class, 'update']);
        Route::delete('/delete/{userId}', [UserController::class, 'destroy']);
    });

    Route::prefix('office')->group(function () {
        Route::get('/index', [OfficeController::class, 'index']);
        Route::get('/employee-list', [OfficeController::class, 'employee']);
    });

    Route::prefix('report')->group(function () {
        Route::get('/list', [ReportController::class, 'index']);
        Route::post('/store', [ReportController::class, 'store']);
    });

    Route::prefix('excel')->group(function () {
        Route::get('/agency-learning-development', [ExcelController::class, 'agencyLearningDevelopmentMonitoringReport']); // list of employee for 
    });

    Route::prefix('certificate-templates')->group(function () {
        Route::get('/', [CertificateTemplateController::class, 'index']);
        Route::post('/store', [CertificateTemplateController::class, 'store']);
        Route::get('/{certificateTemplateId}/file', [CertificateTemplateController::class, 'file']);
        Route::delete('/delete/{certificateTemplateId}/file', [CertificateTemplateController::class, 'destroy']);
        Route::put('/update/{certificateTemplateId}/design', [CertificateTemplateController::class, 'update']);
        Route::put('/toggle/{certificateTemplateId}', [CertificateTemplateController::class, 'toggleActive']);
    });
});
