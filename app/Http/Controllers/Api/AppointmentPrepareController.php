<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\AppointmentPrepare;
use Illuminate\Http\Request;

class AppointmentPrepareController extends Controller
{
    /**
     * PUBLIC: Get all records
     */
    public function index()
    {
        return response()->json(
            AppointmentPrepare::latest()->get()
        );
    }

    /**
     * PUBLIC: Get single record
     */
    public function show(AppointmentPrepare $appointmentPrepare)
    {
        return response()->json($appointmentPrepare);
    }

    /**
     * PROTECTED: Create record
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string',
            'description' => 'required|string',
        ]);

        $item = AppointmentPrepare::create($request->all());

        return response()->json([
            'message' => 'Created successfully',
            'data' => $item
        ]);
    }

    /**
     * PROTECTED: Update record
     */
    public function update(Request $request, AppointmentPrepare $appointmentPrepare)
    {
        $request->validate([
            'title' => 'sometimes|string',
            'description' => 'sometimes|string',
        ]);

        $appointmentPrepare->update($request->all());

        return response()->json([
            'message' => 'Updated successfully',
            'data' => $appointmentPrepare
        ]);
    }

    /**
     * PROTECTED: Delete record
     */
    public function destroy(AppointmentPrepare $appointmentPrepare)
    {
        $appointmentPrepare->delete();

        return response()->json([
            'message' => 'Deleted successfully'
        ]);
    }
}