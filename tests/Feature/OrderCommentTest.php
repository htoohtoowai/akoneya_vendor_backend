<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Models\Order;
use App\Models\OrderComment;

class OrderCommentTest extends TestCase
{
    public function setUp(): void
    {
        parent::setUp();
    }

    public function testGetOrderCommentListSuccessfully()
    {
        $order = $this->createOrder($this->customer, $this->vendorInfo);
    
        $comment = $this->createOrderComment($order, $this->customer, $this->vendorInfo);

        $response = $this->get('api/order/'.$order->id.'/comments', $this->headers);

        $response->assertOk();
 
        $response->assertJson($this->successJson(
            [
                [
                    "id" => $comment->id,
                    "comment"=> config('mock_data.orderComment'),
                    "createdAt"=> strTo24hrFormat($comment->created_at),
                    "vendor"=> [
                        "id" => $this->user->id,
                        "name"=> config('mock_data.name'),
                        "profile"=> getFileUrlFromAkoneyaMedia($this->user->profile_image),
                    ]
                ]
            ],
            $this->successStatusCode,
            $this->successMsg
        ));
    }

    public function testGetOrderCommentListFailed_WhenOrderIdIsInvalid()
    {
        $this->createOrder($this->customer, $this->vendorInfo);

        $response = $this->get('api/order/9999999/comments', $this->headers);

        $response->assertStatus($this->badRequestStatusCode);

        $response->assertJson($this->failedJson());
    }

    public function testCreateOrderCommentSuccessfully()
    {
        $order = $this->createOrder($this->customer, $this->vendorInfo);

        $requestBody = [
            'comment' => config('mock_data.orderComment')
        ];

        $response = $this->json('POST', 'api/order/'.$order->id.'/comment', $requestBody, $this->headers);
     
        $response->assertCreated();

        $response->assertJson($this->successJson(null, $this->createStatusCode, trans('message.commentCreateSuccessMsg')));
    }

    public function testCreateOrderCommentFailed()
    {
        $order = $this->createOrder($this->customer, $this->vendorInfo);

        $requestBody = [
            'comment' => null
        ];

        $response = $this->json('POST', 'api/order/'.$order->id.'/comment', $requestBody, $this->headers);

        $response->assertStatus($this->badRequestStatusCode);

        $response->assertJson($this->failedJsonForValidation());
    }

    public function testCreateOrderCommentFailed_WhenOrderIdIsInvalid()
    {
        $this->createOrder($this->customer, $this->vendorInfo);

        $requestBody = [
            'comment' => config('mock_data.orderComment')
        ];

        $response = $this->json('POST', 'api/order/99999999/comment', $requestBody, $this->headers);

        $response->assertStatus($this->badRequestStatusCode);

        $response->assertJson($this->failedJson());
    }

    public function testUpdateOrderCommentSuccessfully()
    {
        $order = $this->createOrder($this->customer, $this->vendorInfo);

        $comment = $this->createOrderComment($order, $this->customer, $this->vendorInfo);

        $requestBody = [
            'comment' => config('mock_data.orderComment')
        ];
   
        $response = $this->json('PUT', 'api/order/'.$order->id.'/comments'.'/'.$comment->id, $requestBody, $this->headers);

        $response->assertOk();

        $response->assertJson($this->successJson(null,$this->successStatusCode,$this->updateSuccessMsg));
    }

    public function testUpdateOrderCommentFailed_WhenCommentIdIsInvalid()
    {
        $order = $this->createOrder($this->customer, $this->vendorInfo);

        $requestBody = [
            'comment' => config('mock_data.orderComment')
        ];
        $response = $this->json('PUT', 'api/order/'.$order->id.'/comments'.'/99999', $requestBody, $this->headers);

        $response->assertStatus($this->badRequestStatusCode);

        $response->assertJson($this->failedJson());
    }

    public function testDeleteOrderCommentSuccessfully()
    {
        $order = $this->createOrder($this->customer, $this->vendorInfo);

        $comment = $this->createOrderComment($order, $this->customer, $this->vendorInfo);
        
        $response = $this->json('Delete', 'api/order/'.$order->id.'/comments'.'/'.$comment->id, [], $this->headers);

        $response->assertOk();
        
        $response->assertJson($this->successJson(null, $this->successStatusCode, trans('message.deleteSuccessMsg')));
    }


    public function testDeleteOrderCommentFailed_WhenCommentIdIsInvalid()
    {
        $order = $this->createOrder($this->customer, $this->vendorInfo);
        
        $response = $this->json('Delete', 'api/order/'.$order->id.'/comments'.'/99999', [], $this->headers);
        
        $response->assertStatus($this->badRequestStatusCode);

        $response->assertJson($this->failedJson());
    }

    public function createOrder($customer, $vendor)
    {
        return Order::create([
            'order_code' => config('mock_data.orderCode'),
            'vendor_id' => $vendor->id, 
            'customer_id' => $customer->id,
            'service_category_id' => config('mock_data.ariconServiceId'),
            'desire_date' => config('mock_data.desireDate'),
            'desire_time' => config('mock_data.desireTime'),
            'order_status' => config('mock_data.orderStatus.inProgress'),
            'phone' => config('mock_data.phone'),
            'address' => config('mock_data.address'),
            'zone_id' => config('mock_data.zoneId'),
            'township_id' => config('mock_data.townshipId'),
            'address_latitude' => config('mock_data.latitude'),
            'address_longitude' => config('mock_data.longitude')
        ]);
    }

    public function createOrderComment($order, $customer, $vendor)
    {
        return OrderComment::create([
            'order_id' => $order->id,
            'customer_id' => $customer->id,
            'vendor_id' => $vendor->id,
            'sender_id' => $vendor->id,
            'receiver_id' => $customer->id,
            'comment' => config('mock_data.orderComment')
        ]);
    }
}