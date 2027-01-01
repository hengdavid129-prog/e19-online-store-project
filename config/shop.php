<?php

return [
    /*
    |------------------------------------------------------------------------
    | Flat Delivery Fee
    |------------------------------------------------------------------------
    |
    | Charged once per order, in dollars. Replace with a shipping table once
    | rates vary by province.
    |
    */

    'shipping_fee' => (float) env('SHOP_SHIPPING_FEE', 1.50),
];
