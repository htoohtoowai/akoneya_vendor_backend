<?php

namespace App\Repositories;

use Illuminate\Database\Eloquent\Model;

abstract class BaseRepository
{
    protected $model;

    public function __construct(Model $model)
    {
        $this->model = $model;
        $this->disableDeletedStatus = config('enums.disableDeletedStatus');
        $this->enableDeletedStatus = config('enums.enableDeletedStatus');
    }

    public function create(array $data)
    {
        return $this->model->create($data);
    }

    public function getAll()
    {
        return $this->model->orderBy('id', 'DESC')->get();
    }

    public function getById($id)
    {
        return $this->model->where('id', $id)->first();
    }

    public function getPaginated($page)
    {
        return $this->model->where('deleted_status', $this->disableDeletedStatus)->orderBy('id', 'DESC')->paginate($page);
    }

    public function update(array $data, $id)
    {
        $getData = $this->getById($id);
        $getData->fill($data);
        return $getData->push();
    }
    
    public function delete($id)
    {
        return $this->model->destroy($id);
    }

    public function softDelete($id)
    {
        $getData = $this->getById($id);
        $getData['deleted_status'] = $this->enableDeletedStatus;
        return $getData->push();
    }
}
