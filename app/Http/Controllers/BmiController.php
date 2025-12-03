<?php

namespace App\Http\Controllers;

use App\Http\Requests\BmiRequest;
use App\Models\Bmi;
use App\Models\Ouser;
use App\Services\UpdateProfileBmiCaloryService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class BmiController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //view all
        try {
            $bmis = Bmi::all();
            return response()->json(['data' => $bmis, 'status' => 200], 200);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Error fetching BMI records', 'error' => $e->getMessage(), 'status' => 500], 500);
        }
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
    public function store(BmiRequest $request,UpdateProfileBmiCaloryService $updateService) //BmiRequest $request
    {
        // get post data
        $validatedData = $request->validated();
        $id = $validatedData['user_id'];
        // validate
        // Call the UpdateProfileBmiCaloryService to update the profile, BMI, and calory records
        try {
            $result = $updateService->updateProfile($id,
                [
                    'myhight' => $validatedData['height'],
                    'myweight' => round($validatedData['weight']),
                    'mybmi' => $validatedData['bmi'],
                    'bmicat' => $validatedData['category'],
                    'mycalory' => $validatedData['calory']
                ]
            );
        }
        catch (\Exception $e)
        {
            return response()->json(['message' => 'Error updating profile and BMI records', 'error' => $e->getMessage(), 'status' => 500], 500);
        }


        // // create a new BMI record
        try{
            $bmi = Bmi::create($validatedData);
            return response()->json(['message' => 'BMI record created successfully','data' => $bmi, 'status'=>200], 201);
        }
        catch (\Exception $e) {
            return response()->json(['message' => 'Error creating BMI record','error' => $e->getMessage(),'status'=>500], 500);
        }
    }

    public function showuser(Bmi $bmi,$userid)
    {
        try {
            // Fetch the BMI record for the authenticated user using user_id
            //$bmiRecord = Bmi::where('user_id', $bmi->user_id)->first();
            //$bmiRecord = Bmi::where('user_id', $bmi->$userid)->first();
            //$bmiRecord = Bmi::find('user_id', $userid)->first(); //SQL: select `4` from `bmis` where `bmis`.`id` = user_id limit 1)

            $bmiRecord = Bmi::where('user_id', $userid)->get(); // Alhamdulillah // SQL: select * from `bmis` where `bmis`.`user_id` = 1 limit 1
            //dd($bmiRecord);

            if (!$bmiRecord) {
                return response()->json(['message' => 'Unauthorized access to this BMI record','status' => 403], 403);
            }
            else {
                return response()->json(['message'=>'Individual BMI Record','data' => $bmiRecord,'status' => 200], 200);
            }

        } catch (\Exception $e) {
            return response()->json(['message' => 'Error fetching BMI record',
                'error' => $e->getMessage(),
                'status' => 500
            ], 500);
        }
    }

    public function show(Bmi $bmi)
    {
        try {
            // Check if the authenticated user is the owner of this BMI record
            if (Auth::id() !== $bmi->user_id) {
                return response()->json([
                    'message' => 'Unauthorized access to this BMI record',
                    'status' => 403
                ], 403);
            }

            return response()->json([
                'data' => $bmi,
                'status' => 200
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Error fetching BMI record',
                'error' => $e->getMessage(),
                'status' => 500
            ], 500);
        }
    }




    /**
     * Update the specified resource in storage.
     */
    //public function update(BmiRequest $request, $usrid)
    public function update(BmiRequest $request, Bmi $bmi, Ouser $id, UpdateProfileBmiCaloryService $updateService)
     {
        // validate
        $validatedData = $request->validated();

       /* Calory Calculation will be done in FRONT END and Marufa send the Data
       // Add the mycalory in $validatedData if it exists in the request
         $calcalory = $request->input('mycalory', null);

         if ($gender == 'male')
             $calcalory = 15*$validatedData['weight'] -500;
         elseif ($gender == 'female')
                $calcalory = 13*$validatedData['weight'] - 500;
         else
                $calcalory = 0;

        if ($request->has('mycalory')) {
            $validatedData['mycalory'] = $calcalory;
        }
       */

        // Call the UpdateProfileBmiCaloryService to update the profile, BMI, and calory records
         try {
             $result = $updateService->updateProfile($id,
                 [
                     'myhight' => $validatedData['height'],
                     'myweight' => round($validatedData['weight']),
                     'mybmi' => $validatedData['bmi'],
                     'bmicat' => $validatedData['category'],
                     'mycalory' => $validatedData['mycalory'],
                 ],
             );
         }
         catch (\Exception $e)
         {
           return response()->json(['message' => 'Error updating profile and BMI records', 'error' => $e->getMessage(), 'status' => 500], 500);
         }

        // update the BMI record

        try {
            // Check if the authenticated user is the owner of this BMI record
            if (Auth::id() !== $bmi->user_id) {
                return response()->json(['message' => 'Unauthorized access to this BMI record', 'status' => 403], 403);
            }

            $bmi->update($validatedData);
            return response()->json(['message' => 'BMI and All records updated successfully', 'data' => $bmi, 'status' => 200], 200);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Error updating BMI record', 'error' => $e->getMessage(), 'status' => 500], 500);
        }

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Bmi $bmi)
    {
        //
    }
}
