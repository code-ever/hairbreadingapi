<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\BeforeBook;
use Illuminate\Http\Request;

class BeforeBookController extends Controller
{
    /**
     * GET: list all
     */
    public function index()
    {
        return response()->json(BeforeBook::latest()->get());
    }

    /**
     * STORE: create new
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string',
            'description' => 'required|string',
        ]);

        $data = BeforeBook::create($request->all());

        return response()->json([
            'message' => 'Created successfully',
            'data' => $data
        ]);
    }

    /**
     * SHOW single item
     */
    public function show(BeforeBook $beforeBook)
    {
        return response()->json($beforeBook);
    }

    /**
     * UPDATE
     */
    public function update(Request $request, BeforeBook $beforeBook)
    {
        $request->validate([
            'title' => 'required|string',
            'description' => 'required|string',
        ]);

        $beforeBook->update($request->all());

        return response()->json([
            'message' => 'Updated successfully',
            'data' => $beforeBook
        ]);
    }

    /**
     * DELETE
     */
    public function destroy(BeforeBook $beforeBook)
    {
        $beforeBook->delete();

        return response()->json([
            'message' => 'Deleted successfully'
        ]);
    }
}