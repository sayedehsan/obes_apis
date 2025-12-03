<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use illuminate\http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\http\UploadedFile;
use App\Http\Requests\ObesExpertRequest;
use App\Http\Requests\ImageUploadRequest;
use App\Models\obesExpert;

class ObesExpertController extends Controller
{

    public function index()
    {
        $user = Auth::user();
        if ($user && $user->role == 'admin') {
            $data = obesExpert::all();
        }else{
            $data = obesExpert::where('status', 'active')->get();
        }
        $allData = [];
        foreach ($data as $expert) {
            $expert->drimg = url('images/obesexperts/' . $expert->drimg);
            $allData[] = $expert;
        }

        return response()->json(['message'=>'All','data'=>$allData,'status'=>200]);
    }

    public function store(ObesExpertRequest $request)
    {
        $doctorData = $request->validated();

        try {
            $insert = obesExpert::create($doctorData);
            return response()->json(['message'=>'Created','data'=>$insert,'status'=>201]);
        } catch (\Illuminate\Database\QueryException $e) {
            return response()->json(['message'=>'Error','error'=>$e->getMessage(),'status'=>500], 500);
        }
    }

    public function show($obesExpertId)
    {
        $obesExpert = obesExpert::find($obesExpertId);
        if (!$obesExpert) {
            return response()->json(['message'=>'Not Found','status'=>404], 404);
        }
        $obesExpert->drimg = url('https://api.obesitybes.com/public/images/obesexperts/' . $obesExpert->drimg);
        return response()->json(['message'=>'Found','data'=>$obesExpert,'status'=>200]);
    }

    public function imageupload(ImageUploadRequest $request){
        $requestData = $request->validated();
        if($requestData['moduletitle']){
            if($requestData['moduletitle'] == 'obesexpertimg'){
                $destinationPath = public_path('/images/obesexperts/');
                if (!file_exists($destinationPath)) {
                 mkdir($destinationPath, 0755, true);
                }
                $imagPath = 'https://api.obesitybes.com/public/images/obesexperts/';
            }
            if($requestData['moduletitle'] == 'newsletterimg'){
                $destinationPath = public_path('/images/newsletters/');
                if (!file_exists($destinationPath)) {
                 mkdir($destinationPath, 0755, true);
                }
                $imagPath = 'https://api.obesitybes.com/public/images/newsletters/';
            }
            if($requestData['moduletitle'] == 'newspdfdoc'){
                $destinationPath = public_path('/images/newsletters/pdfs/');
                if (!file_exists($destinationPath)) {
                 mkdir($destinationPath, 0755, true);
                }
                $imagPath = 'https://api.obesitybes.com/public/images/newsletters/pdfs/';

            }
            if($requestData['moduletitle'] == 'drpdfimg'){
                $destinationPath = public_path('/images/drpdfmaterial/');
                if (!file_exists($destinationPath)) {
                 mkdir($destinationPath, 0755, true);
                }
                $imagPath = 'https://api.obesitybes.com/public/images/drpdfmaterial/';
            }
            if($requestData['moduletitle'] == 'drpdfdoc'){
                $destinationPath = public_path('/images/drpdfmaterial/pdfs/');
                if (!file_exists($destinationPath)) {
                 mkdir($destinationPath, 0755, true);
                }
                $imagPath = 'https://api.obesitybes.com/public/images/drpdfmaterial/pdfs/';

            }

             if($requestData['moduletitle'] == 'obeseduimg'){
                $destinationPath = public_path('/images/obeseducation/');
                if (!file_exists($destinationPath)) {
                 mkdir($destinationPath, 0755, true);
                }
                $imagPath = 'https://api.obesitybes.com/public/images/obeseducation/';
            }
              if($requestData['moduletitle'] == 'profileimg'){
                $destinationPath = public_path('/images/profileimg/');
                if (!file_exists($destinationPath)) {
                 mkdir($destinationPath, 0755, true);
                }
                $imagPath = 'https://api.obesitybes.com/public/images/profileimg/';
            }
        }else{
            return response()->json(['message'=>'Module Title Missing','status'=>400],400);
        }
        if ($request->hasFile('uploadimg')) {
            $file = $request->file('uploadimg');
            $filename = time() . '.' . $file->getClientOriginalExtension();
            if (!file_exists($destinationPath)) {
                mkdir($destinationPath, 0755, true);
            }
            if($file->move($destinationPath, $filename)){
                $data = [
                    'filename' => $filename,
                    'filepath' => url($imagPath. $filename)
                ];
                return response()->json(['message'=>'Image Uploaded','data'=> $data,'status'=>200]);
            }else{
                return response()->json(['message'=>'Image Not Uploaded','status'=>500],500);
            }

        }

        return response()->json(['message'=>'Image Not Uploaded','status'=>500],500);


    }
    public function update(ObesExpertRequest $request, $obesExpertId)
    {
        // Image upload and update logic
        $obesExpert = obesExpert::find($obesExpertId);
        if (!$obesExpert) {
            return response()->json(['message'=>'Not Found','status'=>404], 404);
        }
        $obesExpertData = $request->validated();
        if($obesExpert->drimg != $obesExpertData['drimg'] && $obesExpertData['drimg'] != null){
            $obesExpertData['drimg'] =  $obesExpertData['drimg'];
        }else{
            $obesExpertData['drimg'] = $obesExpert->drimg; // Keep the existing image if not updated
        }

        try {
            $obesExpert->update($obesExpertData);
            return response()->json(['message'=>'Updated','data'=>$obesExpert,'status'=>200]);
        } catch (\Illuminate\Database\QueryException $e) {
            return response()->json(['message'=>'Error','error'=>$e->getMessage(),'status'=>500], 500);
        }
    }

    public function expupdate(ObesExpertRequest $request, $obesExpertId)
    {
        // Image upload and update logic
        $obesExpert = obesExpert::find($obesExpertId);

        if (!$obesExpert) {
            return response()->json(['message'=>'Not Found','status'=>404], 404);
        }

        $obesExpertData = $request->validated();
        //return response()->json($obesExpertData); "drimg" ={},

        if ($request->hasFile('drimg')) {
            $file = $request->file('drimg');
            //dd($file); // File FOund here
            $filename = time() . '.' . $file->getClientOriginalExtension();
            //$file->move(public_path('https://api.obesitybes.com/public/images/obesexperts'), $filename);
            //$obesExpertData['drimg'] = 'https://api.obesitybes.com/public/images/obesexperts/' . $filename;
            $file->move(public_path('/images/obesexperts/'), $filename);
            $obesExpertData['drimg'] = $filename;
        }
        else
        {
            $obesExpertData['drimg'] = $obesExpert->drimg; // Keep the existing image if not updated
        }

        // Update Table
        try {
            $obesExpert->update($obesExpertData);
            return response()->json(['message'=>'Updated','data'=>$obesExpert,'status'=>200]);
        } catch (\Illuminate\Database\QueryException $e) {
            return response()->json(['message'=>'Error','error'=>$e->getMessage(),'status'=>500], 500);
        }
    }


    public function destroy($obesExpertId)
    {
        $obesExpert = obesExpert::find($obesExpertId);
        if (!$obesExpert) {
            return response()->json(['message'=>'Not Found','status'=>404], 404);
        }
        try {
            $obesExpert->delete();
            return response()->json(['message'=>'Deleted','status'=>200]);
        } catch (\Illuminate\Database\QueryException $e) {
            return response()->json(['message'=>'Error','error'=>$e->getMessage(),'status'=>500], 500);
        }
    }
}
