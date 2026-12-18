<?php

use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::inertia('/', 'catalog/Index')->name('home');
Route::inertia('/catalog', 'catalog/Index')->name('catalog.index');

Route::prefix('staff')->name('staff.')->group(function () {
    Route::inertia('/', 'staff/Dashboard')->name('dashboard');
    Route::get('/catalog', fn () => Inertia::render('staff/Placeholder', [
        'heading' => 'Catalog',
        'description' => 'Book and copy management arrives in Phase 4.',
    ]))->name('catalog');
    Route::get('/circulation', fn () => Inertia::render('staff/Placeholder', [
        'heading' => 'Circulation',
        'description' => 'Issue, return, and renew workflows arrive in Phase 6.',
    ]))->name('circulation');
    Route::get('/members', fn () => Inertia::render('staff/Placeholder', [
        'heading' => 'Members',
        'description' => 'Member management arrives in Phase 5.',
    ]))->name('members');
    Route::get('/reports', fn () => Inertia::render('staff/Placeholder', [
        'heading' => 'Reports',
        'description' => 'Dashboards and exports arrive in Phase 10.',
    ]))->name('reports');
    Route::get('/settings', fn () => Inertia::render('staff/Placeholder', [
        'heading' => 'Settings',
        'description' => 'Branch and system settings arrive with multi-branch setup.',
    ]))->name('settings');
});

Route::prefix('member')->name('member.')->group(function () {
    Route::inertia('/', 'member/Dashboard')->name('dashboard');
    Route::get('/account', fn () => Inertia::render('member/Placeholder', [
        'heading' => 'My Account',
        'description' => 'Profile and membership details arrive in Phase 5.',
    ]))->name('account');
    Route::get('/borrowings', fn () => Inertia::render('member/Placeholder', [
        'heading' => 'Borrowings',
        'description' => 'Active loans and history arrive in Phase 6.',
    ]))->name('borrowings');
    Route::get('/reservations', fn () => Inertia::render('member/Placeholder', [
        'heading' => 'Reservations',
        'description' => 'Holds and pickup queues arrive in Phase 7.',
    ]))->name('reservations');
    Route::get('/fines', fn () => Inertia::render('member/Placeholder', [
        'heading' => 'Fines',
        'description' => 'Fine balances and Stripe payments arrive in Phase 8.',
    ]))->name('fines');
});
