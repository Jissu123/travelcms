<?php
function currency_symbol(){
    $currency = session('currency','INR');

    return match($currency){
        'USD' => '$',
        'AED' => 'د.إ',
        default => '₹'
    };
}