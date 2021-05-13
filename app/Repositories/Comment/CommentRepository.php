<?php
namespace App\Repositories\Comment;
use App\Repositories\BaseRepository;
use App\Exceptions\NotFoundException;
use App\Models\Order;
use App\User;
use App\Models\Service\ServiceArea;
use App\Models\Service\ServicePrice;
use App\Models\OrderComment;
use App\Models\HousekeepingService\HousekeepingServiceOrderDetail;
use App\Models\PointHistory;


class CommentRepository extends BaseRepository
{
    public function __construct(OrderComment $model)
    {
        $this->model = $model;
        $this->perPage = config('enums.perPage');
    }

}