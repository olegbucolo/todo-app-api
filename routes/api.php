<?php

use Illuminate\Support\Facades\Route;

$todoData = 



Route::get('/todos', function (){
    return require app_path('Data/todoData.php');
});

Route::put('/todos', function (\Illuminate\Http\Request $request) {
    // For now: just inspect what React sends
    return response()->json([
        'received' => $request->all(),
    ]);
});