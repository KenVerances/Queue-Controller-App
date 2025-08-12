<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Cache;
use Illuminate\Http\Request;

Route::get('/', function () {
    return view('control');
});

Route::get('/display', function () {
    return view('display');
});

// API to update the queue number
Route::post('/update-queue', function (Request $request) {
    $action = $request->input('action');
    $currentNumber = Cache::get('queue_number', 1);

    if ($action === 'next') {
        $currentNumber++;
    } elseif ($action === 'previous' && $currentNumber > 1) {
        $currentNumber--;
    } elseif ($action === 'jump') {
        $currentNumber = max(1, (int) $request->input('number'));
    }

    Cache::put('queue_number', $currentNumber, now()->addHours(1));

    return response()->json(['queue_number' => $currentNumber]);
});

// API to get the queue number
Route::get('/get-queue', function () {
    return response()->json(['queue_number' => Cache::get('queue_number', 1)]);
});
