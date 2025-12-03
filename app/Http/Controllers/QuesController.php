<?php

namespace App\Http\Controllers;

use App\Models\Ques;
use App\Models\Drqueslists;
use Illuminate\Http\Request;
use App\Http\Requests\QuesRequest;
use App\Http\Requests\DrquesStoreRequest;
use Illuminate\Database\Eloquent\Casts\Json;
use Illuminate\Database\QueryException;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
class QuesController extends Controller
{ 
    public function index()
    { 
        try {
            $userData = Auth::user();
            if($userData['role'] == 'user' || $userData['role'] == 'admin'){
                $data = Ques::select('ques.*', 'catname as category', 'catbangla as category_bangla')
                    ->leftJoin('qcats', 'ques.catid', '=', 'qcats.catid')
                    ->orderBy('ques.catid', 'asc')
                    ->orderBy('ques.qid', 'asc')
                    ->get();
                $datalists = [];
            }
            if($userData['role'] == 'doctor'){
                 $data = Drqueslists::select('drqueslists.*', 'catname as category', 'catbangla as category_bangla')
                    ->leftJoin('qcats', 'drqueslists.catid', '=', 'qcats.catid')
                    ->orderBy('drqueslists.catid', 'asc')
                    ->orderBy('drqueslists.id', 'asc')
                    ->get();
                $datalists = [];
            }
            foreach ($data as $item) {
                  if($userData['role'] == 'doctor'){
                    $item->qid = $item->id;
                  }
                $item->qaoptioneng = json_decode($item->qaoptioneng);
                $item->qaoptionbng = json_decode($item->qaoptionbng);
                $datalists[] = $item;
            }
            return response()->json(['message' => 'All', 'data' => $datalists, 'status' => 200]);
        }
        catch (QueryException $e) {
            return response()->json(['message' => 'An error occurred. Question Insert!!', 'error' => $e->getMessage(), 'status' => 500], 500);
        }

        //return response()->json(['message'=>'All','data'=>$data,'status'=>200]);
    }

    public function create()
    {

    }

    public function store(QuesRequest $request)
    {

        try {
            $validatedData = $request->validated();
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'message' => 'Validation Error',
                'errors' => $e->errors(),
                'status' => 422
            ], 422);
        }
        // dd($validatedData);

        $validatedData['qaoptioneng'] = json_encode($validatedData['qaoptioneng']);
        $validatedData['qaoptionbng'] = json_encode($validatedData['qaoptionbng']);
        // return response()->json(['message' => 'Validated Data', 'data' => $validatedData, 'checkbng' => json_decode($validatedData['qaoptionbng']), 'status' => 200], 200);
        

        try {
            $insertQ = Ques::create($validatedData); // insert
            return response()->json(['message' => 'Question Created', 'data' => $insertQ, 'status' => 201], 201);
        } catch (QueryException $e) {
            return response()->json(['message' => 'An error occurred. Question Insert!!', 'error' => $e->getMessage(), 'status' => 500], 500);
        }
    }

    public function show($ques)
    {
        // Return a single question with category info
        // dd( $ques);
        $data = Ques::select('ques.*', 'catname as category', 'catbangla as category_bangla')
            ->leftJoin('qcats', 'ques.catid', '=', 'qcats.catid')
            ->where('ques.qid', $ques)
            ->first();
        if (!$data) {
            return response()->json(['message' => 'Question not found', 'status' => 404], 404);
        }
        return response()->json(['message' => 'Question', 'data' => $data, 'status' => 200]);
    }

    public function update(QuesRequest $request, $qid): JsonResponse
    {
        $ques = Ques::where('ques.qid', $qid)->first();
        if (!$ques) {
            return response()->json(['message' => 'Question not found', 'status' => 404], 404);
        }

        $validatedData = $request->validated();

        $validatedData['qaoptioneng'] = json_encode($validatedData['qaoptioneng']);
        $validatedData['qaoptionbng'] = json_encode($validatedData['qaoptionbng']);

        $ques->update($validatedData);
        // Ques::update($ques); // insert

        return response()->json(['message' => 'Question Updated', 'data' => $ques, 'status' => 200]);
    }

    /**
     * Remove the specified resource from storage.
     */

    public function destroy($qid) : JsonResponse
    {
        $ques = Ques::where('qid', $qid)->first();

        if (!$ques) {
            return response()->json(['message' => 'Question not found', 'status' => 404], 404);
        }
        try {
            $ques->delete();
            return response()->json(['message' => 'Question Deleted', 'status' => 200]);
        } catch (QueryException $e) {
            return response()->json(['message' => 'An error occurred. Question Delete!!', 'error' => $e->getMessage(), 'status' => 500], 500);
        }
    }

    // dr questions and answers functions below

    public function storeDrQues(DrquesStoreRequest $request): JsonResponse
    {
        try {
            $validated = $request->validated();
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'message' => 'Validation Error',
                'errors' => $e->errors(),
                'status' => 422
            ], 422);
        }

        // Set default status if not provided
        $validated['qstatus'] = $validated['qstatus'] ?? 'open';
        $validated['qaoptioneng'] = json_encode($validated['qaoptioneng']);
        // $validated['qaoptionbng'] = json_encode([]);
        // dd($validated);
        try {
            $drq = Drqueslists::create($validated);
            return response()->json(['message' => 'Doctor Question Created', 'data' => $drq, 'status' => 201], 201);
        } catch (QueryException $e) {
            return response()->json(['message' => 'An error occurred. Doctor Question Insert!!', 'error' => $e->getMessage(), 'status' => 500], 500);
        }
    }

    public function listDrQues(): JsonResponse
    {
        try {
            $drQuestions = Drqueslists::select('drqueslists.*', 'catname as category', 'catbangla as category_bangla')
                                    ->leftJoin('qcats', 'drqueslists.catid', '=', 'qcats.catid')
                                    ->orderBy('drqueslists.catid', 'asc')
                                    ->orderBy('drqueslists.id', 'asc')
                                    ->get();
            $datalists = [];
            foreach ($drQuestions as $item) {
                    $item->qaoptioneng = json_decode($item->qaoptioneng);
                    $item->qaoptionbng = [];
                    $datalists[] = $item;
                }
            return response()->json(['message' => 'Doctor Questions Retrieved', 'data' => $datalists, 'status' => 200], 200);
        } catch (QueryException $e) {
            return response()->json(['message' => 'An error occurred. Retrieving Doctor Questions!!', 'error' => $e->getMessage(), 'status' => 500], 500);
        }
    }
    public function updateDrQues(DrquesStoreRequest $request, $id): JsonResponse
    {
        $drQues = Drqueslists::where('drqueslists.id', $id)->first();
        if (!$drQues) {
            return response()->json(['message' => 'Question not found', 'status' => 404], 404);
        }

        $validatedData = $request->validated();

        $validatedData['qaoptioneng'] = json_encode($validatedData['qaoptioneng']);
        $validatedData['qaoptionbng'] = json_encode([]);

        $drQues->update($validatedData);

        return response()->json(['message' => 'Doctor Question Updated', 'data' => $drQues, 'status' => 200]);
    }

    public function showDrQues($ques)
    {
        // Return a single question with category info
        // dd( $ques);
        $data = Drqueslists::select('drqueslists.*', 'catname as category', 'catbangla as category_bangla')
            ->leftJoin('qcats', 'drqueslists.catid', '=', 'qcats.catid')
            ->where('drqueslists.id', $ques)
            ->first();
        if (!$data) {
            return response()->json(['message' => 'Question not found', 'status' => 404], 404);
        }
        return response()->json(['message' => 'Question', 'data' => $data, 'status' => 200]);
    }

    public function destroyDrQues($id) : JsonResponse
    {
        $drQues = Drqueslists::where('id', $id)->first();

        if (!$drQues) {
            return response()->json(['message' => 'Question not found', 'status' => 404], 404);
        }

        try {
            $drQues->delete();
            return response()->json(['message' => 'Doctor Question Deleted', 'status' => 200]);
        } catch (QueryException $e) {
            return response()->json(['message' => 'An error occurred. Question Delete!!', 'error' => $e->getMessage(), 'status' => 500], 500);
        }
    }

}
