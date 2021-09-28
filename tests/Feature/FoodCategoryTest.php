<?php

namespace Tests\Feature;

use App\Models\Foods\FoodShopCategory;
use Tests\TestCase;

class FoodCategoryTest extends TestCase
{
    public function setUp(): void
    {
        parent::setUp();
        $this->availableService = $this->createVendorAvailableService($this->vendorInfo->id, config('enums.serviceCategory.foodshop'));
        $this->foodCategory = $this->createFoodCategory();
    }

    public function createFoodCategory()
    {
        return FoodShopCategory::create(
            [
                'vendor_id' => $this->vendorInfo->id,
                'name' => 'Chinese Food',
            ]
        );
    }

    public function testFoodCategoryCreateSuccessfully()
    {
        $requestBody = [
            'name' => config('mock_data.foodCategoryName'),
        ];
        $response = $this->json('POST', 'api/food-shops/food-categories', $requestBody, $this->headers);
        $response->assertJson(
            $this->successJson(
                null,
                $this->createStatusCode,
                $this->createSuccessMsg
            )
        );
    }

}
