<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\todolist;

class TodolistController extends Controller
{

    public function index()
    {
        $todolist =todolist::all();

        return response()->json([
            'status' => true,
            'message' => 'Successfully',
            'data'=> $todolist
        ]);
    }
    public function delete(Request $request)
    {
        $todo  = $request->user();
        $todo->delete();

        return response()->json([
            'status' =>true,
            'message' => 'Successfully.',
        ]);
    }


    public function update(Request $request, $id)
    {

        $todo = todolist::find($id);
        $todo = $request->user();
        $request->validate([
            'user_id' => ['required', 'integer', 'exists:users,id'],
            'title' => ['required','string'],
            'description' => ['required','string', 'unllable'],
            'is_active' => ['required'],
            
        ]);

        $todo = todolist::update([
            'user_id'=> $request->user()->id,
            'title'=> $request->title,
            'description'=> $request->description,
            'is_active' => $request->is_active

        ]);

        return response()->json([
            'status'=> true,
            'message'=> 'Update Successfully.',
            'data'=> $todo
        ]);
    }


    public function addnew(Request $request)
    {
         $request->validate([
            'user_id' => ['required', 'integer', 'exists:users,id'],
            'title' => ['required','string'],
            'description' => ['required','string', 'unllable'],
            'is_active' => ['required'],
            
        ]);

        $todo = todolist::create([
            'user_id'=> $request->user()->id,
            'title'=> $request->title,
            'description'=> $request->description,
            'is_active' =>['required']
        ]);

        return response()->json([
            'status'=> true,
            'message'=> 'Successfully.',
            'data'=> $todo
        ]);

    }
}
