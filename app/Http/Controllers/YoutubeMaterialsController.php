<?php

namespace App\Http\Controllers;

use App\Http\Requests\YoutubeMaterialsRequest;
use App\Models\YoutubeMaterials;
use Illuminate\Http\Request;

class YoutubeMaterialsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // Fetch all YouTube materials from the database
        $data = YoutubeMaterials::all();
        //dd($data);
        // Return the list of YouTube materials
        return response()->json(['message' => 'YouTube materials list', 'data' => $data, 'status' => 200]);
    }


    /**
     * Store a newly created resource in storage.
     */
    public function store(YoutubeMaterialsRequest $request)
    {
        // validate and store the YouTube material
        $tubevalidated = $request->validated();
        // Create a new YouTube material record in the database
        if (!$tubevalidated) {
            return response()->json(['message' => 'Validation failed', 'data'=> $tubevalidated, 'status' => 400], 400);
        }
        else {
            $youtubeMaterial = YoutubeMaterials::create($tubevalidated);
            return response()->json(['message' => 'Doctors material uploaded successfully', 'data' => $youtubeMaterial, 'status' => 201], 201);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(YoutubeMaterials $youtubeMaterials)
    {
        // specific YouTube material details
        if (!$youtubeMaterials) {
            return response()->json(['message' => 'YouTube material not found', 'status' => 404], 404);
        }
        // Return the details of the specified YouTube material
        return response()->json(['message' => 'YouTube material details', 'data' => $youtubeMaterials, 'status' => 200]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function update(YoutubeMaterialsRequest $request, $id)
    {
        // Return the edit form for the specified YouTube material
        $youtubeMaterials = YoutubeMaterials::find($id);
        if (!$youtubeMaterials)
        {
            return response()->json(['message' => 'YouTube material not found', 'status' => 404], 404);
        }
        // Return the edit form for the specified YouTube material
        // Update the YouTube material with validated data
        $tubevalidated = $request->validated();
        if (!$tubevalidated) {
            return response()->json(['message' => 'Validation failed', 'data'=> $tubevalidated, 'status' => 400], 400);
        }
        else {
            $youtubeMaterials->update($tubevalidated);
            return response()->json(['message' => 'Edit YouTube material', 'data' => $youtubeMaterials, 'status' => 200]);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    //public function destroy(YoutubeMaterials $youtubeMaterials)
   public function destroy($id)
    {
        $youtubeMaterials = YoutubeMaterials::find($id);
        if (!$youtubeMaterials) {
            return response()->json(['message' => 'YouTube material not found', 'status' => 404], 404);
        }
        $youtubeMaterials->delete();
        return response()->json(['message' => 'YouTube material deleted successfully', 'status' => 200]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function edit(YoutubeMaterials $youtubeMaterials)
   {
        //
    }
}
