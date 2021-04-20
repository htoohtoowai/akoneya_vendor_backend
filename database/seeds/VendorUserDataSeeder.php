<?php

use Illuminate\Database\Seeder;
use App\User;
use App\Models\Vendors\VendorGroup;
use App\Models\Vendors\VendorInformation;



class VendorUserDataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {   
        $vendorGroup = VendorGroup::create([
            'name' => 'Chan Chan'
        ]);

        $vendorInformation = VendorInformation::create([
            'name' => 'Chan Chan in Hlaing',
            'vendor_group_id' => $vendorGroup->id,
            'business_id' => 'Demo Vendor',
            'business_logo' => config('mock_data.fakeProfile'),
            'license_photo' =>config('mock_data.fakeProfile'),
            'warranty' => '2',
            'email' => 'vendor@gmail.com',
            'phone' => '09234324',
            'address' => 'Hlaing',
        ]);

        User::create([
            'vendor_id' => $vendorInformation->id,
            'name' => 'Vendor User',
            'email' => 'vendoruser1@gmail.com',
            'login_type' => 'email',
            'password' => bcrypt('vendor'),
            'profile_image'=>config('mock_data.fakeProfile'),
            'point' => 100,
            'created_at' => now(),
            'updated_at' => now()
        ]);

    }
}
