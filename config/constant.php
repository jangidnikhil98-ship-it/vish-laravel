<?php

return [

    'product_type' => [
        'Birthday' => 'Birthday',
        'Wedding Anniversary' => 'Wedding Anniversary',
        'Fathers Day' => 'Fathers Day',
        'Mothers Day' => 'Mothers Day',
        'Teachers Day' => 'Teachers Day',
        'Trending Products' => 'Trending Products',
        'Bestsellers Products' => 'Bestsellers Products',
        'Frames Products' => 'Frames Products',
        'Slices Products' => 'Slices Products',
        'Latest Products' => 'Latest Products',
    ],

    // config/services.php
    'razorpay' => [
        'key' => env('RAZORPAY_KEY'),
        'secret' => env('RAZORPAY_SECRET'),
    ],


];
