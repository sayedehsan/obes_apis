<?php

namespace App\Http\Controllers;

use App\Http\Requests\YoutubeRequest;
use App\Models\Youtubelink;
use Illuminate\Http\Request;

class YoutubelinkController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $data = Youtubelink::all(); // Fetch all YouTube links from the database
        return response()->json(['message' => 'All YouTube links', 'data' => $data, 'status' => 200]);
    }


    /**
     * Store a newly created resource in storage.
     */
    public function store(YoutubeRequest $request)
    {
        // validate and store the YouTube link
        $youval = $request->validated();
        if (!$youval)
        {
            return response()->json(['message' => 'Validation failed', 'data'=> $youval, 'status' => 400], 400);

        }
        else {
            $mytube = Youtubelink::create($youval); // single line to store/insert data with validation
            return response()->json(['message' => 'YouTube link added successfully', 'data' => $mytube, 'status' => 201], 201);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Youtubelink $youtubelink)
    {
        //specific YouTube link details
        if (!$youtubelink) {
            return response()->json(['message' => 'YouTube link not found', 'status' => 404], 404);
        }
        // Return the details of the specified YouTube link
        return response()->json(['message' => 'YouTube link details', 'data' => $youtubelink, 'status' => 200]);

    }


    /**
     * Update the specified resource in storage.
     */
    public function update(YoutubeRequest $request, $id)
    {
        //dd($id, $request->validated());

        $youtubelink = Youtubelink::where('id', $id)->firstOrFail(); // Fetch the YouTube link by ID or fail if not found
        // Validate the request data and update the YouTube link
        if (!$youtubelink) {
            return response()->json(['message' => 'YouTube link not found', 'status' => 404], 404);
        }
        // Update the YouTube link with validated data
        $youtubelink->update($request->validated()); // Update the YouTube link with validated data

        return response()->json(['message' => 'YouTube link updated successfully', 'data' => $youtubelink, 'status' => 200]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $youtubelink = Youtubelink::find($id); // Find the YouTube link by ID
        if (!$youtubelink) {
            return response()->json(['message' => 'YouTube link not found', 'status' => 404], 404);
        }
        $youtubelink->delete(); // Delete the YouTube link
        return response()->json(['message' => 'YouTube link deleted successfully', 'status' => 200]);
    }
}
