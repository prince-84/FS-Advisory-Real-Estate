<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\Consultation;
use Illuminate\Http\Request;

class AdminConsultationController extends Controller
{
    public function index()
    {
        $consultations = Consultation::orderBy('created_at', 'desc')->get();
        return response()->json([
            'success' => true,
            'data' => $consultations,
        ]);
    }

    public function updateStatus(Request $request, int $id)
    {
        $consultation = Consultation::find($id);
        if (!$consultation) {
            return response()->json([
                'success' => false,
                'message' => 'Consultation record not found.',
            ], 404);
        }

        $validated = $request->validate([
            'status' => 'required|string',
        ]);

        $consultation->status = $validated['status'];
        $consultation->save();

        return response()->json([
            'success' => true,
            'message' => 'Consultation status updated.',
            'data' => $consultation,
        ]);
    }
}
