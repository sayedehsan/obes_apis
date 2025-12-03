<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use App\Http\Requests\NewsletterRequest;
use App\Models\newsletter;

class NewsletterController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        if ($user && $user->role == 'admin') {
            $datanews = newsletter::all();
        }else{
            $datanews = newsletter::where('status', 'published')
                            ->orderBy('published_date', 'desc')
                           ->get();
        }

        $dataAll = [];
        foreach ($datanews as $news) {
            $news->coverimage = url('images/newsletters/' . $news->coverimage);
            $news->pdflink = url('images/newsletters/pdfs/' . $news->pdflink);
            $dataAll[] = $news;
        }

        return response()->json(['message'=>'All','data'=>$dataAll,'status'=>200]);
    }
    
    public function store(NewsletterRequest $request)
    {
        $validated = $request->validated();
        try {
            $insert = newsletter::create($validated);
            return response()->json(['message'=>'Created','data'=>$insert,'status'=>201]);
        } catch (\Illuminate\Database\QueryException $e) {
            return response()->json(['message'=>'Error','error'=>$e->getMessage(),'status'=>500], 500);
        }
    }

    public function show($id)
    {
        $newsletter = newsletter::find($id);

        if (!$newsletter) {
            return response()->json(['message'=>'Not Found','status'=>404], 404);
        }
        $newsletter->coverimage = url('images/newsletters/' . $newsletter->coverimage);
        $newsletter->pdflink = url('images/newsletters/pdfs/' . $newsletter->pdflink);
        return response()->json(['message'=>'Found','data'=>$newsletter,'status'=>200]);
    }

    public function update(NewsletterRequest $request, $newsletterId)
    {
        $newsletter = newsletter::where('id', $newsletterId)->first();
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
        $newsletter = newsletter::where('id',$newsletterId)->first();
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
