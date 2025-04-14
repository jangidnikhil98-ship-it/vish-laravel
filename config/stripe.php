<?php


return [
    'api_keys' => [
        'secret_key' => env('STRIPE_SECRET_KEY', null),
        'publishable_key' => env('STRIPE_PUNLISHABLE_KEY', null)

    ],
    'SupplierPlan' => [
        'starter_monthly_plan_key' => env('STRIPE_SUPPLIER_MONTHLY_STARTER_PLAN_PRICE_KEY', null),
        'starter_yearly_plan_key' => env('STRIPE_SUPPLIER_YEARLY_STARTER_PLAN_PRICE_KEY', null),
        'accelerator_monthly_plan_key' => env('STRIPE_SUPPLIER_MONTHLY_ACCELERATOR_PLAN_PRICE_KEY', null),
        'accelerator_yearly_plan_key' => env('STRIPE_SUPPLIER_YEARLY_ACCELERATOR_PLAN_PRICE_KEY', null),
    ],
    'BuyerPlan' => [
        'starter_monthly_plan_key' => env('STRIPE_BUYER_MONTHLY_STARTER_PLAN_PRICE_KEY', null),
        'starter_yearly_plan_key' => env('STRIPE_BUYER_YEARLY_STARTER_PLAN_PRICE_KEY', null)

    ]
];
