<?php

namespace App\Http\Controllers\Api\Public;

use App\Http\Controllers\Controller;
use App\Models\Consultation;
use Illuminate\Http\Request;

class PublicConsultationController extends Controller
{
    /**
     * Submit a strategy session / consultation booking request.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'nullable|string|max:255',
            'full_name' => 'nullable|string|max:255',
            'fullName' => 'nullable|string|max:255',
            'phone' => 'required|string|max:50',
            'email' => 'required|email|max:255',
            'interest' => 'nullable|string',
            'service_interest' => 'nullable|string',
            'role' => 'nullable|string',
            'user_type' => 'nullable|string',
            'message' => 'nullable|string',
        ]);

        $name = $request->input('name') ?? ($request->input('full_name') ?? $request->input('fullName'));
        if (empty($name)) {
            return response()->json([
                'message' => 'The name field is required.',
                'errors' => ['name' => ['The name field is required.']]
            ], 422);
        }

        $interest = $request->input('interest') 
            ?? ($request->input('service_interest') 
            ?? ($request->input('role') 
            ?? ($request->input('user_type') ?? 'Strategy Session')));

        $consultation = Consultation::create([
            'name' => $name,
            'email' => $validated['email'],
            'phone' => $validated['phone'],
            'interest' => $interest,
            'message' => $request->input('message') ?? null,
            'status' => 'pending',
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Consultation strategy session booked successfully!',
            'data' => $consultation,
        ], 201);
    }
}
