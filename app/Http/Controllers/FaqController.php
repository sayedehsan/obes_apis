<?php

namespace App\Http\Controllers;

use App\Http\Requests\FaqRequest;
use App\Models\FAQ;
use Illuminate\Http\Request;

class FaqController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // view all FAQs
        try {
            $faqs = FAQ::all();
            return response()->json(['data' => $faqs, 'status' => 200], 200);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Error fetching FAQs', 'error' => $e->getMessage(), 'status' => 500], 500);
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(FaqRequest $request)
    {
        // validate the request
        $validated = $request->validated();
        // create a new FAQ entry
        /*$faq = FAQ::create([
            'faqen' => $validated['faqen'],
            'fansen' => $validated['fansen'],
            'faqbn' => $validated['faqbn'],
            'fansbn' => $validated['fansbn'],
            'faqby' => $validated['faqby'],
        ]);*/
        try {
            $faqinsert = FAQ::create($validated);
            return response()->json(['message' => 'FAQ created successfully', 'data' => $faqinsert, 'status' => 201], 201);
        }
        catch (\Exception $e) {
            return response()->json(['message' => 'Error creating FAQ', 'error' => $e->getMessage(), 'status' => 500], 500);
        }

    }

    /**
     * Update the specified resource in storage.
     */
    public function update(FaqRequest $request, $faqid)
    {
        // Update an existing FAQ entry by ID with validation
        $faqvalidated = $request->validated();
        $faq = FAQ::where('faqid', $faqid)->first();

        try {
            $faq->update($faqvalidated);
            return response()->json(['message' => 'FAQ updated successfully', 'data' => $faq, 'status' => 200], 200);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Error updating FAQ', 'error' => $e->getMessage(), 'status' => 500], 500);
        }

    }

    /**
     * Remove the specified resource from storage.
     */

    public function destroy(FAQ $fAQ)
    {
        // Delete an FAQ entry by ID
        //return response()->json(['message' => $fAQ, 'faqid' => $id] );
        try {
            $fAQ->delete();
            //FAQ::where('faqid', $fAQ->faqid)->delete();
            return response()->json(['message' => 'FAQ Deleted Successfully '. $fAQ, 'status' => 200], 200);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Error deleting FAQ', 'error' => $e->getMessage(), 'status' => 500], 500);
        }
    }
    public function destroyOP2($faqid)  //WORKING
    {
        $faq = FAQ::where('faqid', $faqid)->first();
        //return response()->json(['message' => $faq, 'status' => $faqid] );
        if (!$faq) {
            return response()->json(['message' => 'FAQ not found', 'status' => 404], 404);
        }
        try {
            $faq->delete();
            return response()->json(['message' => 'FAQ deleted successfully', 'status' => 200]);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Error deleting FAQ', 'error' => $e->getMessage(), 'status' => 500], 500);
        }
    }


}// end of class
