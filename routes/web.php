<?php

use App\Http\Controllers\ProposalController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\CompletedController;
use App\Http\Controllers\PickupController;

Route::get('/', function () {
    return redirect()->route('contacts.index');
});
Route::get('/contacts', [ContactController::class, 'index'])->name('contacts.index');

Route::get('/contacts/{id}/edit', [ContactController::class, 'edit'])->name('contacts.edit');
Route::put('/contacts/{id}', [ContactController::class, 'update'])->name('contacts.update');
Route::delete('/contacts/{id}', [ContactController::class, 'destroy'])->name('contacts.destroy');

Route::put('/contacts/{id}/status', [ContactController::class, 'updateStatus'])->name('contacts.updateStatus');
Route::post('/contacts/{id}/submit-reason', [ContactController::class, 'submitReason'])->name('contacts.submitReason');
Route::get('/contacts/completed', [ContactController::class, 'completed'])->name('contacts.completed');
Route::put('/contacts/{contact}/note', [ContactController::class, 'updateNote'])->name('contacts.updateNote');






// complted controls
Route::resource('completedContacts', CompletedController::class);


//proposals
Route::get('/proposals', [ProposalController::class, 'index'])->name('proposals.index');
Route::get('/proposals/{id}/edit', [ProposalController::class, 'edit'])->name('proposals.edit');
Route::put('/proposals/{id}', [ProposalController::class, 'update'])->name('proposals.update');
Route::delete('/proposals/{id}', [ProposalController::class, 'destroy'])->name('proposals.destroy');
Route::get('/proposals/search', [ProposalController::class, 'search'])->name('proposals.search');
Route::put('/contacts/update-note/{id}', [ProposalController::class, 'updateNote'])->name('contacts.updateNote');
Route::put('/proposals/update-status/{id}', [ProposalController::class, 'updateStatus'])->name('proposals.updateStatus');
Route::post('/proposals/submit-reason/{id}', [ProposalController::class, 'submitReason'])->name('proposals.submitReason');
// Completed proposals

// Update proposal status
Route::get('/proposals/completed', [ProposalController::class, 'completed'])->name('proposals.completed');
Route::put('/proposals/update-status/{id}', [ProposalController::class, 'updateStatus'])->name('proposals.updateStatus');
Route::get('/completed-proposals/{id}/edit1', [ProposalController::class, 'edit1'])->name('completedProposals.edit1');
Route::put('/completed-proposals/{id}/update1', [ProposalController::class, 'update1'])->name('completedProposals.update1');
Route::delete('/completed-proposals/{id}/delete1', [ProposalController::class, 'delete1'])->name('completedProposals.delete1');
Route::get('/api/check-new-proposals', [ProposalController::class, 'checkNewProposals']);


// pickup
Route::get('/pickups/{id}/edit', [PickupController::class, 'edit'])->name('pickups.edit');
Route::put('/pickups/{id}', [PickupController::class, 'update'])->name('pickups.update');
Route::delete('/pickups/{id}', [PickupController::class, 'destroy'])->name('pickups.destroy');
Route::resource('pickups', PickupController::class);
Route::put('/pickups/{id}/update-note', [PickupController::class, 'updateNote'])->name('pickups.updateNote');
Route::put('/pickups/{id}/update-status', [PickupController::class, 'updateStatus'])->name('pickups.updateStatus');
Route::put('/pickups/{id}/update-status', [PickupController::class, 'updateStatus'])->name('pickups.updateStatus');
Route::get('/completed-pickups', [PickupController::class, 'completedPickups'])->name('completed.pickups.index');