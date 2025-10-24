<?php


use App\Http\Controllers\PromotionController;

Route::redirect('/', '/promotions');

Route::resource('promotions', PromotionController::class)->parameters([
    'promotions' => 'promotion'
]);
