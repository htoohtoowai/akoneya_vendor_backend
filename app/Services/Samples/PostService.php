<?php
namespace App\Services\Samples;

class PostService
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
        $this->deletedsuccessMsg = trans('message.deleteSuccessMsg');
        $this->alreadyRegister = trans('message.alreadyRegister');
        $this->notFoundMsg = trans('message.notFoundMsg');
        $this->unauthorisedMsg = trans('message.notFoundMsg');
        $this->badRequestMsg = trans('message.badRequestMsg');
    }
   
    public function getAll()
    {
        
    }
    public function createPost()
    {
    }
    public function updatePost()
    {
    }
    public function destoryPost()
    {
    }
}
