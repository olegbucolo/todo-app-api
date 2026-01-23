<?php

use Illuminate\Support\Facades\Route;
use App\Models\Todo; // <--- import the model
use Illuminate\Http\Request;

Route::get('/todos', function (){
    // return require app_path('Data/todoData.php');
    return Todo::all(); // reads from database

});

Route::put('/todos', function (\Illuminate\Http\Request $request) {
    // For now: just inspect what React sends
    // return response()->json([
    //     'received' => $request->all(),
    // ]);

    // Example: replace all todos
    Todo::truncate(); // remove old ones
    foreach ($request->all() as $todo) {
        Todo::create($todo);
    }
    return Todo::all();
});