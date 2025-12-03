<?php
namespace App\Http\Controllers;

use App\Models\Ques;
// use Maatwebsite\Excel\Facades\Excel;

use App\Models\Ouser;
use App\Models\QansIndi;
use App\Models\Qansjson;
use App\Models\Drqansjsons;
use App\Models\Drqueslists;
use Illuminate\Support\Facades\Auth;
use GuzzleHttp\Psr7\Request;
use App\Exports\QansExport;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\QansjsonExport;
use App\Http\Requests\QansjsonRequest;
use Illuminate\Database\QueryException;

class QansjsonController extends Controller
{

    // public function exportXls()
    // {
    //     return Excel::download(new QansExport, 'qans_last_answers.xlsx');
    // }

    // public function exportXls()
    // {
    //     return Excel::download(new QansjsonExport, 'qansjson_last_answers.xlsx');
    // }
    public function exportCsv()
    {
        $latestIds = \App\Models\Qansjson::selectRaw('MAX(id) as id')->groupBy('user_id')->pluck('id');
        $lastJsons = \App\Models\Qansjson::whereIn('id', $latestIds)->get();
        // $lastJsons = Qansjson::all();

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="qansjson_last_answers.csv"',
        ];

        $callback = function() use ($lastJsons) {
            $handle = fopen('php://output', 'w');
            // Headings
            $questionList = Ques::select('ques.qid','ques.catid','ques.qeng','ques.qbang', 'qcats.catname as category')
                ->leftJoin('qcats', 'ques.catid', '=', 'qcats.catid')
                ->get();
                $titleData = ['Sl', 'Lang Type', 'Answered By'];
                foreach($questionList as $ques) {
                    $titleQues[] = $ques->qeng; // Assuming you want English questions
                }
                $titleData = array_merge($titleData, $titleQues);
                // dd  ($titleData); // Debugging line to check the headings

            fputcsv($handle, $titleData);
            $sl = 1;
            foreach ($lastJsons as $json) {
                $user = Ouser::find($json->user_id);
                $jsonAns = [];
                $jsonAns = [
                    $sl++,
                    $json->langtype,
                    $json->ansby
                ];
                    $ansArray = json_decode($json->ansjson);
                    $jsonAnsList = [];
                    foreach( $ansArray as $ans){

                        if(is_array($ans[1])){
                            $ans[1] = implode(", ", $ans[1]);
                        }else{
                            $ans[1] = $ans[1];
                        }
                        $jsonAnsList [] = $ans[1];
                    }
                    $allansLists = array_merge($jsonAns, $jsonAnsList); // Debugging line to check the data before exporting

                fputcsv($handle,$allansLists);
            }
            fclose($handle);
        };

        return response()->stream($callback, 200, $headers);
    }

    public function exportDrquesAnsCsv()
    {

        // $latestIds = Drqansjsons::selectRaw('MAX(id) as id')->groupBy('user_id')->pluck('id');
        $lastJsons = Drqansjsons::all();
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="dr_answers.csv"',
        ];

        $callback = function() use ($lastJsons) {
            $handle = fopen('php://output', 'w');
            // Headings
            $questionList = Drqueslists::select('drqueslists.id','drqueslists.catid','drqueslists.qeng', 'qcats.catname as category')
                ->leftJoin('qcats', 'drqueslists.catid', '=', 'qcats.catid')
                ->get();
                $titleData = ['Sl'];
                $questionIdToHeaderMap = [];
                foreach($questionList as $ques) {
                    $titleData[] = $ques->qeng; // Assuming you want English questions
                  $questionIdToHeaderMap[$ques->id] = count($titleData) - 1;
                }
            fputcsv($handle, $titleData);
            $sl = 1;
            $allansLists = [];
                foreach ($lastJsons as $json) {
                    $static_array = [];
                        $static_array =[
                            "Sl" => $sl,
                        ];
                        $ansArray = json_decode($json->ansjson);
                        $jsonAnsList =[];
                        foreach( $ansArray as $ans){
                            $ansQusId = (string)$ans[0];

                        if (isset($questionIdToHeaderMap[$ansQusId])) {
                            // $columnIndex = $questionIdToHeaderMap[$ansQusId];
                                if(is_array($ans[1])){
                                    $ans[1] = implode(", ", $ans[1]);
                                }else{
                                    $ans[1] = $ans[1];
                                }
                                $jsonAnsList [] = $ans[1];
                            }else{
                                $jsonAnsList [] = '';
                            }
                        }
                        $allansLists = array_merge($static_array, $jsonAnsList);

                    fputcsv($handle,$allansLists);
                    $sl++; // Increment sl for next row
                }
            fclose($handle);
        };

        return response()->stream($callback, 200, $headers);
    }

    Public function index()
    {
        try {
            //$data = Qansjson::all();
            $userData = Auth::user();
            if($userData['role'] == 'user'){
                $data = Qansjson::get(); //orderBy('catid', 'asc')->
            }
            if($userData['role'] == 'doctor'){
                $data = Drqansjsons::get(); //orderBy('catid', 'asc')->
                // $data['qid'] = $data['id'];
            }

            return response()->json(['message' => 'All', 'data' => $data, 'status' => 200]);
        }
        catch (QueryException $e) {
            return response()->json(['message' => 'An error occurred. Question Insert!!', 'error' => $e->getMessage(), 'status' => 500], 500);
        }
    }

    public function anslist()
    {

        $QuesList = Ques::select('ques.qid','ques.catid','ques.qeng','ques.qbang', 'qcats.catname as category', 'qcats.catbangla as category_bangla')
            ->leftJoin('qcats', 'ques.catid', '=', 'qcats.catid')
            ->orderBy('ques.catid', 'asc')
            ->get();
        $latestIds = Qansjson::selectRaw('MAX(id) as id')->groupBy('user_id')->pluck('id');
        $lastJsons = Qansjson::whereIn('id', $latestIds)->get()->keyBy('user_id');

        $result = [];
        foreach ($lastJsons as $userId => $json) {
            $user = Ouser::where('id', $userId)->get(['fulname','smsmobile','logemail'])->first();
            $indiEntries = QansIndi::where('ansjsonid', $json->id)
                ->get(['qid', 'qans', 'langtype']);
            $result[] = [
                'user' => $user,
                'quesList' => $QuesList,
                'qansjson_id' => $json->id,
                'qans_indi' => $indiEntries,
            ];
        }
        return response()->json(['data' => $result]);
    }

    public function dranslist()
    {
        $latestIds = Drqansjsons::selectRaw('MAX(id) as id')->groupBy('user_id')->pluck('id');
        $lastJsons = Drqansjsons::whereIn('id', $latestIds)->get()->keyBy('user_id');
        $result = [];
        foreach ($lastJsons as $userId => $json) {
            $user = Ouser::where('id', $userId)->get(['fulname','smsmobile','logemail'])->first();
            $result[] = [
                'user' => $user,
                'qansjson_id' => $json->id,
            ];
        }
        return response()->json(['data' => $result]);
    }


    public function store(QansjsonRequest $request)
    {
        $validatedData = $request->validated();

        $userData = Auth::user();
        if($userData['role'] == "user"){
            $quesList = Ques::select('ques.qid','ques.catid','ques.qaoptioneng','ques.qaoptionbng')->get();
            //format qaoptioneng and qaoptionbng string to array
            foreach($quesList as $ques){
                if(is_string($ques->qaoptioneng) && is_string($ques->qaoptionbng)){
                    $ques->qaoptioneng =  json_decode($ques->qaoptioneng);
                    $ques->qaoptionbng =  json_decode($ques->qaoptionbng);
                    $quesList[] = $ques;
                }
                $queslist[] = $ques;
            }
        }
        if($userData['role'] == "doctor"){
            $drQuesList = Drqueslists::select('drqueslists.id','drqueslists.catid','drqueslists.qaoptioneng')->get();
            //format qaoptioneng and qaoptionbng string to array
            foreach($drQuesList as $drques){
                if(is_string($drques->qaoptioneng) && is_string($drques->qaoptionbng)){
                    $drques->qaoptioneng =  json_decode($drques->qaoptioneng);
                    $drques->qaoptionbng =  [];
                    $quesList[] = $drques;
                }
                $queslist[] = $drques;
            }
        }

        $ansjsonData = $validatedData['ansjson'];

        foreach($ansjsonData as $key => $ans){
            if(is_array($ans[1]) && $validatedData['langtype'] == 'bangla'){
                foreach($ans[1] as $k => $v){
                    $ans[1][$k] = trim($v);
                }
                $englishAns = [];
                foreach($ans[1] as $bngAns){
                    $qid = $ans[0];
                    // $quesListSolo = $quesList->where('qid', $qid)->first();

                    if($userData['role'] == "user"){
                        $quesListSolo = $quesList->where('qid', $qid)->first();
                    }
                     if($userData['role'] == "doctor"){
                        $quesListSolo = $quesList->where('id', $qid)->first();
                    }
                    $index = array_search($bngAns, $quesListSolo->qaoptionbng);
                    $englishAns[] = $quesListSolo->qaoptioneng[$index] ?? $bngAns;
                }
                $convertData = $englishAns;

            }else{
                $convertData = $ans[1];
            }

            $ansjsonData[$key] = [$ans[0],$convertData];
        }

        $validatedData['ansjson'] = json_encode($ansjsonData);

        try{
            if($userData['role'] == "user"){
                $insertQ = qansjson::create($validatedData); // insert
                $quesAnsArray = json_decode($insertQ->ansjson,true);
                foreach ($quesAnsArray as $singleans) {
                    $jsonDataindi = [
                        'user_id' => $validatedData['user_id'],
                        'ansjsonid' => $insertQ->id,
                        'qid' => $singleans[0],
                        'qans' =>  is_array($singleans[1]) ? json_encode($singleans[1]) : $singleans[1],
                        'ansby' => $validatedData['ansby'] ?? 'admin',
                    ];
                    $ansIndi = QansIndi::create($jsonDataindi);
                }
                return response()->json(['message' => 'Answer Submitted ', 'data' => $insertQ, 'status' => 201], 201);
            }
            if($userData['role'] == "doctor"){
                $insertDrQ = Drqansjsons::create($validatedData); // insert
                return response()->json(['message' => 'Doctor Question Answer Submitted ', 'data' => $insertDrQ, 'status' => 201], 201);
            }
        }
        catch (QueryException $e)
        {
            return response()->json(['message' => 'An error occurred. Question Insert!!','error'=> $e->getMessage(),'status' => 500], 500);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show($userId)
    {
        // Fetch the answer by user ID last submitted
        // Assuming user_id is the identifier for the answer
        if (!is_numeric($userId)) {
            return response()->json(['message' => 'Invalid User ID', 'status' => 400], 400);
        }

        $userData = Auth::user();
        if($userData['role'] == 'user'){
            $quesansJson = Qansjson::where('user_id', $userId)->orderBy('id', 'desc')->first();
        }

        if($userData['role'] == 'doctor'){
            $quesansJson = Drqansjsons::where('user_id', $userId)->orderBy('id', 'desc')->first();
        }

        if (!$quesansJson) {
            return response()->json(['message' => 'Answer not found', 'status' => 404], 404);
        }

        if($userData['role'] == "user"){
            $quesList = Ques::select('ques.qid','ques.catid','ques.qeng','ques.qbang', 'qcats.catname as category', 'qcats.catbangla as category_bangla')
                   ->leftJoin('qcats', 'ques.catid', '=', 'qcats.catid')
                   ->get();
        }
        if($userData['role'] == "doctor"){
            $quesList = Drqueslists::select('drqueslists.id as qid','drqueslists.catid','drqueslists.qeng', 'qcats.catname as category')
                   ->leftJoin('qcats', 'drqueslists.catid', '=', 'qcats.catid')
                   ->get();
        }


        // Decode the ansjson field
       $quesAnsArray = json_decode($quesansJson->ansjson, true);
       $answerArray = [];
       foreach ($quesAnsArray as $ans) {

            $qid = $ans[0];

            if($quesansJson->langtype == 'bangla') {
                    $category =  $quesList->where('qid', $qid)->first()->category_bangla ?? null;
                    $ques = $quesList->where('qid', $qid)->first()->qbang ?? null;
                } else {
                    $category =  $quesList->where('qid', $qid)->first()->category ?? null;
                    $ques = $quesList->where('qid', $qid)->first()->qeng ?? null;
            }

            $answerArray[] = [
                'qid' => $qid,
                'catid' => $quesList->where('qid', $qid)->first()->catid ?? null,
                'category' => $category,
                'ques' => $ques,
                'ans'  => $ans[1], // Ensure ans is a string
            ];
        }
        $dataAnsJson = [
            'anslist' => $quesansJson,
            'answerArray' => $answerArray,
        ];

        return response()->json(['message' => 'Answer Retrieved', 'data' => $dataAnsJson, 'status' => 200], 200);
    }

    /**
     * Show the form for editing the specified resource.
     */

    /**
     * Update the specified resource in storage.
     */
    public function update(QansjsonRequest $request, qansjson $qansjson)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($qansjson)
    {
        $quesansJson = Qansjson::where('id', $qansjson)->first();
            QansIndi::where('ansjsonid', $qansjson)->delete();

         if (!$quesansJson) {
            return response()->json(['message' => 'Question not found', 'status' => 404], 404);
        }

        try {
            $quesansJson->delete();
            return response()->json(['message' => 'Answer Deleted', 'status' => 200], 200);
        } catch (QueryException $e) {
            return response()->json(['message' => 'An error occurred. Answer Delete!!', 'error' => $e->getMessage(), 'status' => 500], 500);
        }

    }
}
