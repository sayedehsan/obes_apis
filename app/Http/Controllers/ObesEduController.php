<?php

namespace App\Http\Controllers;

use App\Http\Requests\ObesEduRequest;
use App\Models\ObesEdu;
use Illuminate\Http\Request;

class ObesEduController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // show all ObesEdu records
        $obesEdus = ObesEdu::all();
        return response ()->json(['message'=>'Success All Data','data'=>$obesEdus,'status'=>200],200);

    }
    /**
     * Store a newly created resource in storage.
     */
    public function store(ObesEduRequest $request)
    {
        // validate the request and store all ObesEdu records
        $validatedData = $request->validated();
        // Image
        try {
            // if ($request->hasFile('mimage')) {
            //     $file = $request->file('mimage');
            //     $filename = time() . '.' . $file->getClientOriginalExtension();
            //     $destinationPath = public_path('images/obeseducation/');
            //     if (!file_exists($destinationPath)) {
            //         mkdir($destinationPath, 0755, true);
            //     }
            //     $file->move($destinationPath, $filename);
            //     //$validatedData->mimage = 'https://api.obesitybes.com/public/images/obeseducation/' . $filename;
            //     $validatedData['mimage'] = 'https://api.obesitybes.com/public/images/obeseducation/' . $filename;
            // }

            $validatedData['mimage'] = 'https://api.obesitybes.com/public/images/obeseducation/' . $validatedData['mimage'];
            $obesEdu = ObesEdu::create($validatedData);
            return response()->json(['message' => 'ObesEdu created successfully', 'data' => $obesEdu, 'status' => 201], 201);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Error creating ObesEdu: ' . $e->getMessage(), 'status' => 500], 500);
        }
    }


    /**
     * Display the specified resource.
     */
    public function show(ObesEdu $obesEdu)
    {
        // show a specific ObesEdu record
        // show data based on modtype
        if ($obesEdu->modtype == 'Education') {
            $obesEdu = ObesEdu::where('modtype', 'Education')->get();
        } elseif ($obesEdu->modtype == 'Assessment') {
            $obesEdu = ObesEdu::where('modtype', 'Assessment')->get();
        }
        elseif ($obesEdu->modtype == 'Motivation') {
            $obesEdu = ObesEdu::where('modtype', 'Motivation')->get();
        }
        elseif ($obesEdu->modtype == 'Lifestyle Modification') {
            $obesEdu = ObesEdu::where('modtype', 'Lifestyle Modification')->get();
        }
        else {
            $obesEdu = ObesEdu::all(); //
        }

        if (!$obesEdu) {
            return response()->json(['message' => 'ObesEdu not found', 'status' => 404], 404);
        }

        return response()->json(['message' => 'Success', 'data' => $obesEdu, 'status' => 200], 200);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(ObesEduRequest $request, $id)
    {
        // Update the specific ObesEdu record
        $validatedData = $request->validated();

        try {
            $obesEdu = ObesEdu::find($id);

            if (!$obesEdu) {
                return response()->json(['message' => 'ObesEdu not found', 'status' => 404], 404);
            }
            if($obesEdu->mimage != $validatedData['mimage'] && $validatedData['mimage'] != null){
                $validatedData['mimage'] = 'https://api.obesitybes.com/public/images/obeseducation/' . $validatedData['mimage'];
            }else{
                $validatedData['mimage'] = $obesEdu->mimage;
            }

            $obesEdu->update($validatedData);


            return response()->json(['message' => 'ObesEdu updated successfully', 'data' => $obesEdu, 'status' => 200], 200);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Error updating ObesEdu: ' . $e->getMessage(), 'status' => 500], 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        // Delete the specific ObesEdu record
        try {
            $obesEdu = ObesEdu::find($id);
            if (!$obesEdu) {
                return response()->json(['message' => 'Record not found', 'status' => 404], 404);
            }

            $obesEdu->delete(); // delete the record
            return response()->json(['message' => 'ObesEdu deleted successfully', 'status' => 200], 200);

        } catch (\Exception $e) {
            return response()->json(['message' => 'Error deleting ObesEdu: ' . $e->getMessage(), 'status' => 500], 500);
        }
    }
}
