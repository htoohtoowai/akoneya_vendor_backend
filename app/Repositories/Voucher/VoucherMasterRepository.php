<?php
namespace App\Repositories\Voucher;

use App\Repositories\BaseRepository;
use App\Models\Vouchers\VoucherMaster;

class VoucherMasterRepository extends BaseRepository
{
    public function __construct(VoucherMaster $model)
    {
        $this->model = $model;  
    }
}
