<?php

namespace App\Http\Controllers\Feedback;

use App\Http\Controllers\Controller;
use App\Http\Requests\Feedback\FeedbackStoreRequest;
use App\Services\Feedback\FeedbackService;
use App\Traits\ApiResponseTrait;


class FeedBackController extends Controller
{
    //
    use ApiResponseTrait;

    protected FeedbackService $feedbackService;

    public function __construct(FeedbackService $feedbackService)
    {
        // throw new \Exception('Not implemented');

        $this->feedbackService = $feedbackService;
    }

    public function store(FeedbackStoreRequest $request)
    {
        $validated  = $request->validated();

        try {
            $data = $this->feedbackService->feedbackStore($validated);

            return $this->successMessage($data, 'save success', 201);
        } catch (\Throwable $e) {
            return $this->errorMessage($e->getMessage(), 500);
        }
    }


        public function show(int $feedbackId)
    {
 

        try {
            $data = $this->feedbackService->getFeedBack($feedbackId);

            return $this->successMessage($data, 'successfully fetch', 200);
        } catch (\Throwable $e) {
            return $this->errorMessage($e->getMessage(), 500);
        }
    }
}
