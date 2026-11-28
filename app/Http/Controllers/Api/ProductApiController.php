<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ProductApiController extends Controller
{
    /**
    * Return a structured JSON response for products
     * @return JsonResponse
     */
    public function index()
    {
        // prepare a sample list of products as an array of associative arrays
        $products = [
            [
                'id' => 1,
                'name' => 'Smartphone Model X',
                'price' => 699.99,
                'features' => [
                    'Display' => '6.1 inch OLED',
                    'Battery' => '3700 mAh',
                    'Camera' => '12 MP dual rear camera'
                ]
            ],
            [
                'id' => 2,
                'name' => 'Laptop Pro 15',
                'price' => 1299.99,
                'features' => [
                    'Display' => '15.6 inch Retina',
                    'Processor' => 'Intel i7',
                    'Memory' => '32 GB'
                ]
            ]
        ];

        // Define a custom response structure
        $response = [
            'success' => true,
            'data' => $products,
            'message' => 'Products fetched successfully.'
        ];

        // Return the JSON response with an appropriate HTTP status code
        return response()->json($response, 200);
    }

}
