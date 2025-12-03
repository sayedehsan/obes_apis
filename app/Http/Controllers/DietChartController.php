<?php

namespace App\Http\Controllers;

use App\Http\Requests\DietChartRequest;
use App\Models\DietChart;
//use Illuminate\Http\Request;

class DietChartController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // show all diet charts
        // $data = DietChart::where('caloryen',1000)->get(); // Fetch all diet charts from the database
        $data = DietChart::all(); // Fetch all diet charts from the database

        //json_decode all attributes
        foreach ($data as $chart) {
            $chart->breakfastbn = json_decode($chart->breakfastbn, true);
            $chart->breakfasten = json_decode($chart->breakfasten, true);
            $chart->morn_snacksbn = json_decode($chart->morn_snacksbn, true);
            $chart->morn_snacksen = json_decode($chart->morn_snacksen, true);
            $chart->lunchbn = json_decode($chart->lunchbn, true);
            $chart->lunchen = json_decode($chart->lunchen, true);
            $chart->anoon_snacksbn = json_decode($chart->anoon_snacksbn, true);
            $chart->anoon_snacksen = json_decode($chart->anoon_snacksen, true);
            $chart->dinnerbn = json_decode($chart->dinnerbn, true);
            $chart->dinneren = json_decode($chart->dinneren, true);
            $chart->sleep_milkbn = json_decode($chart->sleep_milkbn, true);
            $chart->sleep_milken = json_decode($chart->sleep_milken, true);
        }
        // Return a JSON response with the diet charts

        return response()->json(['message' => 'All diet charts', 'data' => $data, 'status' => 200]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(DietChartRequest $request)
    {
        // Validate and store the diet chart
        // Validate the request data using DietChartRequest
        $valDChart = $request->validated(); // Validate the request data
        //dd($valDChart); // Debugging line to check the validated data

        // json_encode all json data
        $valDChart['breakfastbn'] = json_encode($valDChart['breakfastbn']);
        $valDChart['breakfasten'] = isset($valDChart['breakfasten']) ? json_encode($valDChart['breakfasten']) : null;
        $valDChart['morn_snacksbn'] = isset($valDChart['morn_snacksbn']) ? json_encode($valDChart['morn_snacksbn']) : null;
        $valDChart['morn_snacksen'] = isset($valDChart['morn_snacksen']) ? json_encode($valDChart['morn_snacksen']) : null;
        $valDChart['lunchbn'] = isset($valDChart['lunchbn']) ? json_encode($valDChart['lunchbn']) : null;
        $valDChart['lunchen'] = isset($valDChart['lunchen']) ? json_encode($valDChart['lunchen']) : null;
        $valDChart['anoon_snacksbn'] = isset($valDChart['anoon_snacksbn']) ? json_encode($valDChart['anoon_snacksbn']) : null;
        $valDChart['anoon_snacksen'] = isset($valDChart['anoon_snacksen']) ? json_encode($valDChart['anoon_snacksen']) : null;
        $valDChart['dinnerbn'] = isset($valDChart['dinnerbn']) ? json_encode($valDChart['dinnerbn']) : null;
        $valDChart['dinneren'] = isset($valDChart['dinneren']) ? json_encode($valDChart['dinneren']) : null;
        $valDChart['sleep_milkbn'] = isset($valDChart['sleep_milkbn']) ? json_encode($valDChart['sleep_milkbn']) : null;
        $valDChart['sleep_milken'] = isset($valDChart['sleep_milken']) ? json_encode($valDChart['sleep_milken']) : null;

        $dietChart = DietChart::create($valDChart); // Create a new diet chart with validated data
        //$dietChart = DietChart::create($request->validated()); // single line to store/insert data with validation


        // Return a success response with the created diet chart
        if (!$dietChart) {
            return response()->json(['message' => 'Failed to add diet chart', 'status' => 500], 500);
        }
        // Return a success response with the created diet chart

        return response()->json(['message' => 'Diet chart added successfully', 'data' => $dietChart, 'status' => 201], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(DietChart $dietChart, $caloryen)
    {
        // Show a specific diet chart by its  caloryen
        // Check if the diet chart exists
        $dietChart = DietChart::where('caloryen', $caloryen)->first(); // Fetch the diet chart by caloryen
        // Decode the JSON attributes
        if ($dietChart) {
            $dietChart->breakfastbn = json_decode($dietChart->breakfastbn, true);
            $dietChart->breakfasten = json_decode($dietChart->breakfasten, true);
            $dietChart->morn_snacksbn = json_decode($dietChart->morn_snacksbn, true);
            $dietChart->morn_snacksen = json_decode($dietChart->morn_snacksen, true);
            $dietChart->lunchbn = json_decode($dietChart->lunchbn, true);
            $dietChart->lunchen = json_decode($dietChart->lunchen, true);
            $dietChart->anoon_snacksbn = json_decode($dietChart->anoon_snacksbn, true);
            $dietChart->anoon_snacksen = json_decode($dietChart->anoon_snacksen, true);
            $dietChart->dinnerbn = json_decode($dietChart->dinnerbn, true);
            $dietChart->dinneren = json_decode($dietChart->dinneren, true);
            $dietChart->sleep_milkbn = json_decode($dietChart->sleep_milkbn, true);
            $dietChart->sleep_milken = json_decode($dietChart->sleep_milken, true);
        }

        if (!$dietChart) {
            return response()->json(['message' => 'Diet chart not found', 'status' => 404], 404);
        }
        // Return a JSON response with the diet chart
        return response()->json(['message' => 'Diet chart found', 'data' => $dietChart, 'status' => 200], 200);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(DietChartRequest $request, $id)
    {
        $dietChart = DietChart::find($id); // Find the diet chart by ID
       // Validate the request data and update the diet chart
        $valDChart = $request->validated(); // Validate the request data
        if (!$dietChart) {
            return response()->json(['message' => 'Diet chart not found', 'status' => 404], 404);
        }
        $valDChart = $request->validated(); // Validate the request data
        //dd($valDChart); // Debugging line to check the validated data

        // json_encode all json data
        $valDChart['breakfastbn'] = json_encode($valDChart['breakfastbn']);
        $valDChart['breakfasten'] = isset($valDChart['breakfasten']) ? json_encode($valDChart['breakfasten']) : null;
        $valDChart['morn_snacksbn'] = isset($valDChart['morn_snacksbn']) ? json_encode($valDChart['morn_snacksbn']) : null;
        $valDChart['morn_snacksen'] = isset($valDChart['morn_snacksen']) ? json_encode($valDChart['morn_snacksen']) : null;
        $valDChart['lunchbn'] = isset($valDChart['lunchbn']) ? json_encode($valDChart['lunchbn']) : null;
        $valDChart['lunchen'] = isset($valDChart['lunchen']) ? json_encode($valDChart['lunchen']) : null;
        $valDChart['anoon_snacksbn'] = isset($valDChart['anoon_snacksbn']) ? json_encode($valDChart['anoon_snacksbn']) : null;
        $valDChart['anoon_snacksen'] = isset($valDChart['anoon_snacksen']) ? json_encode($valDChart['anoon_snacksen']) : null;
        $valDChart['dinnerbn'] = isset($valDChart['dinnerbn']) ? json_encode($valDChart['dinnerbn']) : null;
        $valDChart['dinneren'] = isset($valDChart['dinneren']) ? json_encode($valDChart['dinneren']) : null;
        $valDChart['sleep_milkbn'] = isset($valDChart['sleep_milkbn']) ? json_encode($valDChart['sleep_milkbn']) : null;
        $valDChart['sleep_milken'] = isset($valDChart['sleep_milken']) ? json_encode($valDChart['sleep_milken']) : null;
        $dietChart->fill($valDChart);

        // Update the diet chart with validated data
        $dietChart->update(); // Update the diet chart with validated data
        return response()->json(['message' => 'Diet chart updated successfully', 'data' => $dietChart, 'status' => 200], 200);
    }
    /**
     * Remove the specified resource from storage.
     */
    public function destroy($dietChartId)
    {
        $dietChart = DietChart::find($dietChartId); // Find the diet chart by ID
        if (!$dietChart) {
            return response()->json(['message' => 'Diet chart not found', 'status' => 404], 404);
        }
        try {
            $dietChart->delete();
            return response()->json(['message' => 'Diet chart deleted successfully', 'status' => 200], 200);
        } catch (\Exception $e) {
            return response()->json(['message' => 'An error occurred. Diet chart not deleted!!', 'error' => $e->getMessage(), 'status' => 500], 500);
        }
    }
}
