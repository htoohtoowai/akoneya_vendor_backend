<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColumnToVoucherMastersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        $driver = Schema::connection($this->getConnection())->getConnection()->getDriverName();
        Schema::table('voucher_masters', function (Blueprint $table) use ($driver) {
            if ('sqlite' === $driver) {
                $table->unsignedBigInteger('service_category_id')->default(0)->after('id');
                $table->integer('voucher_type')->nullabel()->default('');
                $table->tinyInteger('payment_type')->default(1);
                $table->integer('cus_agree_status')->nullabel()->default('');
                $table->string('op_approve_status')->nullabel()->default('');
            } else {
                $table->unsignedBigInteger('service_category_id')->default(0)->after('id');
                $table->tinyInteger('voucher_type')->nullable();
                $table->tinyInteger('payment_type')->default(1);
                $table->tinyInteger('cus_agree_status')->nullable();
                $table->tinyInteger('op_approve_status')->nullable();
            }
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        $driver = Schema::connection($this->getConnection())->getConnection()->getDriverName();
        Schema::table('voucher_masters', function (Blueprint $table) use ($driver) {
            if ('sqlite' !== $driver) {
                $table->dropColumn('service_category_id');
                $table->dropColumn('voucher_type');
                $table->dropColumn('payment_type');
                $table->dropColumn('cus_agree_status');
                $table->dropColumn('op_aprove_status');
            }
        });
    }
}
