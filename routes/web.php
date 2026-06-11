<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect('/zoho-demo');
});

Route::get('/zoho-demo', [App\Http\Controllers\ZohoDemoController::class, 'index']);
Route::post('/zoho-demo/execute', [App\Http\Controllers\ZohoDemoController::class, 'execute']);
