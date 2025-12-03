<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use App\Http\Requests\DrpdfmaterialRequest;
use App\Models\Drpdfmaterial;

class DrpdfmaterialController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        if ($user && $user->role == 'admin') {
            $datanews = drpdfmaterial::all();
        }else{
            $datanews = drpdfmaterial::where('status', 'published')
                            ->orderBy('published_date', 'desc')
                           ->get();
        }

        $dataAll = [];
        foreach ($datanews as $news) {
            $news->coverimage = url('images/drpdfmaterial/' . $news->coverimage);
            $news->pdflink = url('images/drpdfmaterial/pdfs/' . $news->pdflink);
            $dataAll[] = $news;
        }

        return response()->json(['message'=>'All','data'=>$dataAll,'status'=>200]);
    }
    
    public function store(DrpdfmaterialRequest $request)
    {
        $validated = $request->validated();
        try {
            $insert = drpdfmaterial::create($validated);
            return response()->json(['message'=>'Created','data'=>$insert,'status'=>201]);
        } catch (\Illuminate\Database\QueryException $e) {
            return response()->json(['message'=>'Error','error'=>$e->getMessage(),'status'=>500], 500);
        }
    }

    public function show($id)
    {
        $newsletter = drpdfmaterial::find($id);

        if (!$newsletter) {
            return response()->json(['message'=>'Not Found','status'=>404], 404);
        }
        $newsletter->coverimage = url('images/drpdfmaterial/' . $newsletter->coverimage);
        $newsletter->pdflink = url('images/drpdfmaterial/pdfs/' . $newsletter->pdflink);
        return response()->json(['message'=>'Found','data'=>$newsletter,'status'=>200]);
    }

    public function update(DrpdfmaterialRequest $request, $newsletterId)
    {
        $newsletter = drpdfmaterial::where('id', $newsletterId)->first();
        if (!$newsletter) {
            return response()->json(['message'=>'Not Found','status'=>404], 404);
        }
        
        $validated = $request->validated();
        if($newsletter->coverimage != $validated['coverimage'] && $validated['coverimage'] != null){
            $validated['coverimage'] = $validated['coverimage'];
        }else{
            $validated['coverimage'] = $newsletter->coverimage;
        }
        if($newsletter->pdflink != $validated['pdflink'] && $validated['pdflink'] != null){
            $validated['pdflink'] = $validated['pdflink'];
        }else{
            $validated['pdflink'] = $newsletter->pdflink;
        }
        

        try {
            $newsletter->update($validated);
            return response()->json(['message'=>'Updated','data'=>$newsletter,'status'=>200]);
        } catch (\Illuminate\Database\QueryException $e) {
            return response()->json(['message'=>'Error','error'=>$e->getMessage(),'status'=>500], 500);
        }
    }

    public function destroy($newsletterId)
    {
        $newsletter = drpdfmaterial::where('id',$newsletterId)->first();
        if (!$newsletter) {
            return response()->json(['message'=>'Not Found','status'=>404], 404);
        }
        try {
            $newsletter->delete();
            return response()->json(['message'=>'Deleted','status'=>200]);
        } catch (\Illuminate\Database\QueryException $e) {
            return response()->json(['message'=>'Error','error'=>$e->getMessage(),'status'=>500], 500);
        }
    }
}
