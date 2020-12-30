<?php
namespace App\Http\Utilities;

class HttpResponseUtility
{
    public function __construct()
    {
        $this->createStatusCode = config('http_status.created');
        $this->successStatusCode = config('http_status.success');
        $this->badRequestStatusCode = config('http_status.badRequest');
        $this->notFoundStatusCode = config('http_status.badRequest');
        $this->unauthorizedStatusCode = config('http_status.unauthorized');
        $this->successMsg = trans('message.successMsg');
        $this->createSuccessMsg = trans('message.createSuccessMsg');
        $this->updateSuccessMsg = trans('message.updateSuccessMsg');
        $this->deletedSuccessMsg = trans('message.deleteSuccessMsg');
        $this->alreadyRegister = trans('message.alreadyRegister');
        $this->notFoundMsg = trans('message.notFoundMsg');
        $this->unauthorisedMsg = trans('message.notFoundMsg');
        $this->badRequestMsg = trans('message.badRequestMsg');
    }

    public function jsonResponse($data, $statusCode, $message)
    {
        return response()->json([
            'result' => $data,
            'statusCode' => $statusCode,
            'message'=> $message
        ], $statusCode);
    }

    public function successResponse($data = null, $message = null)
    {
        return $this->jsonResponse($data, $this->successStatusCode, $message ?? $this->successMsg);
    }

    public function badRequestResponse($data = null, $message = null)
    {
        return $this->jsonResponse($data, $this->badRequestStatusCode, $message ?? $this->badRequestMsg);
    }

    public function notFoundResponse($data = null, $message = null)
    {
        return $this->jsonResponse($data, $this->notFoundStatusCode, $message ?? $this->notFoundMsg);
    }

    public function unauthorizedResponse($data = null, $message = null)
    {
        return $this->jsonResponse($data, $this->unauthorizedStatusCode, $message ?? $this->unauthorisedMsg);
    }
    
    public function createResponse($data = null, $message = null)
    {
        return $this->jsonResponse($data, $this->createStatusCode, $message ?? $this->createSuccessMsg);
    }

    public function updateResponse($data = null, $message = null)
    {
        return $this->jsonResponse($data, $this->successStatusCode, $message ?? $this->updateSuccessMsg);
    }

    public function createResponse($data = null, $message = null)
    {
        return $this->jsonResponse($data, $this->successStatusCode, $message ?? $this->deletedSuccessMsg);
    }
}
