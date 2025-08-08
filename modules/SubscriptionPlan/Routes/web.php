<?php

use Illuminate\Support\Facades\Route;
use Modules\SubscriptionPlan\Http\Controllers\SubscriptionPlanController;
use App\Enums\PanelPrefixEnum;

Route::prefix(PanelPrefixEnum::ADMIN->value)->group(function () {
    Route::group(['prefix' => 'subscription-plan', 'middleware' => ['auth']], function () {

        Route::controller(SubscriptionPlanController::class)->name('subscriptionplan.')->group(function () {

            Route::get('/', 'index')->name('index');                    // View all plans
            Route::get('/create', 'create')->name('create');            // Show create form
            Route::post('/store', 'store')->name('store');              // Save new plan
            Route::get('/edit/{id}', 'edit')->name('edit');             // Edit form
            Route::put('/update/{id}', 'update')->name('update');       // Update plan
            Route::delete('/delete/{id}', 'destroy')->name('destroy');  // Delete plan

        });
    });
});
