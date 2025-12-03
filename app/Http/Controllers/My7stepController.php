<?php

namespace App\Http\Controllers;

use App\Http\Requests\My7stepRequest;
use App\Models\My7step;
use Illuminate\Http\Request;

class My7stepController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // view all
        $my7steps = My7step::all();
        return response()->json(['message' => '7steps retrieved successfully', 'data' => $my7steps,'status' => 200]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(My7stepRequest $request)
    {
        //
        $my7step = My7step::create($request->validated()); //Store/Insert data with validation in One Single line
        return response()->json(['message'=>'7step created successfully', 'data' => $my7step, 'status' => 201]);
    }

    /**
     * Display the specified resource.
     */
    //public function show(My7step $id)
    public function show($user_id)
    {
        //dd($id);
        // first check the authenticated user is asking for the 7step data
         if (auth()->user()->id != $user_id) {
             return response()->json(['message' => 'Unauthorized Access', 'status' => 403], 403);
         }


        // Show specific user data
        //$my7step = My7step::find($user_id); // Fetch the 7step by id default PK
        //$my7step = My7step::where('user_id', $user_id)->first(); // Fetch the 7step by user_id
        $my7step = My7step::where('user_id', $user_id)->get(); // All the records of 7step by user_id

        if (!$my7step) {
            return response()->json(['message' => ' User 7step not found', 'status' => 404], 404);
        }
        //dd($my7step);
        return response()->json(['message' => '7step retrieved successfully', 'data' => $my7step, 'status' => 200]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(My7step $my7step)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, My7step $my7step)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(My7step $my7step)
    {
        //
    }
}
