<?php

test('convert usd to eur successful', function () {
    $convertedCurrency = app('App\Services\CurrencyService')->convert(100, 'usd', 'eur');

    expect($convertedCurrency)
        ->toBeFloat()
        ->toEqual(98.0);
});

test('convert usd to gbp returns zero', function () {
    $convertedCurrency = app('App\Services\CurrencyService')->convert(100, 'usd', 'gbp');

    expect($convertedCurrency)
        ->toBeFloat()
        ->toEqual(0.0);
});
