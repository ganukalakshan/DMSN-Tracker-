<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\ProposalController;
use App\Http\Controllers\PickupController;

Route::get('/user', function (Request $request) {
    return redirect($request->user());
})->middleware('auth:sanctum');
Route::post('/submit', [ContactController::class, 'submit']);
Route::post('/proposals/submit', [ProposalController::class, 'submit']);
Route::post('/pickup/submit', [PickupController::class, 'submit']);

Route::get('/contacts/export', [ContactController::class, 'export'])->name('contacts.export');
Route::get('/check-new-contacts', [ContactController::class, 'checkNewContacts'])->name('contacts.checkNewContacts');