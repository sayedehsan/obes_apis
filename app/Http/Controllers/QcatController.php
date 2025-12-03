<?php

namespace App\Http\Controllers;

use App\Models\Qcat;
use Illuminate\Http\Request;
use App\Http\Requests\QcatRequest;
use Illuminate\Database\QueryException;

class QcatController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data = Qcat::all();
        return response()->json(['message'=>'All','data'=>$data,'status'=>200]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {

    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(QcatRequest $request)
    {
        //
        // Validate the request
        $validatedData = $request->validated();
        //Token for storing
        $validatedData['token'] = $request->user()->createToken('auth_token')->plainTextToken;
        $validatedData['remember_token'] = \Illuminate\Support\Str::random(60);  // fillable

        // Create a new Qcat instance
        //$qcat = new Qcat();
        try {
            $insert = Qcat::create($validatedData);

            return response()->json(['message' => 'Category Created', 'data' => $insert, 'status' => 201]);
        }
        catch (QueryException $e)
        {

            return response()->json(['message' => 'An error occurred. Insert!!','error'=> $e->getMessage(),'status' => 500], 500);
        }
        // catch (\Illuminate\Database\QueryException $e) {
        //     return response()->json(['message' => 'Error creating Qcat', 'error' => $e->getMessage(), 'status' => 500], 500);
        // }
    }

    /**
     * Display the specified resource.
     */
    public function show(Qcat $qcat)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(QcatRequest $qcat)
    {
        //update Qcat based on id
        $data = Qcat::find($qcat->catid);

        if ($data) {
            return response()->json(['message' => 'Category Found', 'data' => $data, 'status' => 200]);
        } else {
            return response()->json(['message' => 'Category Not Found', 'status' => 404]);
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(QcatRequest $request, Qcat $qcat)
    {
        //validate then update
        $validatedData = $request->validated();
        try {
            $qcat->update($validatedData);
            return response()->json(['message' => 'Category Updated', 'data' => $validatedData, 'status' => 200]);
        } catch (QueryException $e) {
            return response()->json(['message' => 'An error occurred. Update!!', 'error' => $e->getMessage(), 'status' => 500], 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Qcat $qcat)
    {
        // delete Qcat based on id
        try {
            $qcat->delete();
            return response()->json(['message' => 'Category Deleted', 'status' => 200]);
        } catch (QueryException $e) {
            return response()->json(['message' => 'An error occurred. Delete!!', 'error' => $e->getMessage(), 'status' => 500], 500);
        }
    }

}
