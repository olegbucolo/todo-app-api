<?php

namespace App\Http\Controllers;

use App\Models\Todo;
use Illuminate\Http\Request;

class TodoController extends Controller
{
    public function index()
    {
        return Todo::all();
    }

    public function replaceAll(Request $request){

    $todos = $request->all();

        Todo::truncate(); // remove old ones
        foreach ($todos as $todo) {
            Todo::create($todo);
        }
        return Todo::all();
    }
}
