<?php

use Illuminate\Support\Facades\Route;
use Dedoc\Scramble\Scramble;

Route::domain('docs.myhealthrow.com')->group(function () {
    Scramble::registerUiRoute('api');
    Scramble::registerJsonSpecificationRoute('api.json');
});

Route::get('/', function () {
    return view('welcome');
});
