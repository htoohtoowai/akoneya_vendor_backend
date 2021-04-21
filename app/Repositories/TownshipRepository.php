<?php

namespace App\Repositories;

use App\Repositories\BaseRepository;
use App\Repositories\ResponseRepository;
use App\Http\Resources\TownshipListResource;
use App\Models\Township as TownshipModel;

class TownshipRepository extends BaseRepository
{
	public function __construct(ResponseRepository $responseRepo,TownshipModel $townshipModel)
	{
		$this->responseRepo = $responseRepo;
		$this->townshipModel = $townshipModel;
		$this->disableDeletedStatus = config('enums.disableDeletedStatus');
	}

	public function getByZoneId($zoneId)
	{
		return $this->townshipModel->where('zone_id',$zoneId)->where('deleted_status', $this->disableDeletedStatus)->orderBy('township_name')->get();
	}
}