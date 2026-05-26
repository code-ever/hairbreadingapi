<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\FrequentlyAskQ;
use Illuminate\Http\Request;

class FrequentlyaskqController extends Controller
{
    /**
     * PUBLIC: Get all FAQs
     */
    public function index()
    {
        return response()->json(
            FrequentlyAskQ::latest()->get()
        );
    }

    /**
     * PUBLIC: Get single FAQ
     */
    public function show(FrequentlyAskQ $frequentlyaskq)
    {
        return response()->json($frequentlyaskq);
    }

    /**
     * PROTECTED: Create FAQ
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string',
            'description' => 'required|string',
        ]);

        $faq = FrequentlyAskQ::create($request->all());

        return response()->json([
            'message' => 'FAQ created successfully',
            'data' => $faq
        ]);
    }

    /**
     * PROTECTED: Update FAQ
     */
    public function update(Request $request, FrequentlyAskQ $frequentlyaskq)
    {
        $request->validate([
            'title' => 'sometimes|string',
            'description' => 'sometimes|string',
        ]);

        $frequentlyaskq->update($request->all());

        return response()->json([
            'message' => 'FAQ updated successfully',
            'data' => $frequentlyaskq
        ]);
    }

    /**
     * PROTECTED: Delete FAQ
     */
    public function destroy(FrequentlyAskQ $frequentlyaskq)
    {
        $frequentlyaskq->delete();

        return response()->json([
            'message' => 'FAQ deleted successfully'
        ]);
    }
}