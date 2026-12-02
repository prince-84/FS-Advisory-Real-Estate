<?php

namespace App\Http\Controllers\Api\Public;

use App\Http\Controllers\Controller;
use App\Models\Consultation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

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
            'marketing_consent' => 'nullable',
            'source' => 'nullable|string',
            'sub_source' => 'nullable|string',
            'utm_campaign' => 'nullable|string',
            'campaign_url' => 'nullable|string',
            'project' => 'nullable|string',
            'developer' => 'nullable|string',
            'community' => 'nullable|string',
            'property_type' => 'nullable|string',
            'key_requirement' => 'nullable|string',
            'activity_description' => 'nullable|string',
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

        $rawMessage = $request->input('message') ?? '';
        if ($request->boolean('marketing_consent')) {
            $rawMessage = trim($rawMessage . "\n[Market Updates & Launch Alerts: Subscribed]");
        }

        // 1. Save Consultation record to database for CMS
        $consultation = Consultation::create([
            'name' => $name,
            'email' => $validated['email'],
            'phone' => $validated['phone'],
            'interest' => $interest,
            'message' => !empty($rawMessage) ? $rawMessage : null,
            'status' => 'pending',
        ]);

        // 2. Prepare Lead CRM Webhook Payload (Message & Question Answer in key_requirement separated by |)
        $keyRequirement = $request->input('key_requirement');
        if (empty($keyRequirement)) {
            $messagePart = trim($request->input('message') ?? '');
            $questionPart = trim($interest !== 'Strategy Session' ? $interest : '');
            $parts = array_values(array_filter([$messagePart, $questionPart]));
            if ($request->boolean('marketing_consent')) {
                $parts[] = 'Subscribed to Dubai property market updates & new launch alerts by email';
            }
            $keyRequirement = !empty($parts) ? implode(' | ', $parts) : '';
        } elseif ($request->boolean('marketing_consent') && !str_contains($keyRequirement, 'market updates')) {
            $keyRequirement .= ' | Subscribed to Dubai property market updates & new launch alerts by email';
        }

        $crmPayload = [
            'name' => $name,
            'phone' => $validated['phone'],
            'email' => $validated['email'],
            'source' => $request->input('source') ?: 'Website',
            'sub_source' => $request->input('sub_source') ?: 'FS Real Estate Advisory',
            'utm_campaign' => $request->input('utm_campaign') ?: '',
            'campaign_url' => $request->input('campaign_url') ?: ($request->headers->get('referer') ?: 'https://fsadvisory.ae'),
            'project' => $request->input('project') ?: '',
            'developer' => $request->input('developer') ?: '',
            'community' => $request->input('community') ?: '',
            'property_type' => $request->input('property_type') ?: '',
            'key_requirement' => $keyRequirement,
            'activity_description' => $request->input('activity_description') ?: 'Lead form submitted on website',
        ];

        // 3. Dispatch to n8n Webhook
        $webhookUrl = env('CRM_WEBHOOK_URL', 'https://n8n.srv1625508.hstgr.cloud/webhook/979a4b97-a515-4ee0-96e3-5d0ddb475e99');
        $webhookToken = env('CRM_WEBHOOK_TOKEN', 'fsa_n8n_secret_token_2026_x99a');
        $webhookUser = env('CRM_WEBHOOK_USER', null);
        $webhookPass = env('CRM_WEBHOOK_PASSWORD', null);

        try {
            $http = Http::timeout(6)->asJson();
            if (!empty($webhookToken)) {
                $http = $http->withHeaders(['Authorization' => $webhookToken]);
            } elseif (!empty($webhookUser) && !empty($webhookPass)) {
                $http = $http->withBasicAuth($webhookUser, $webhookPass);
            }
            $webhookResponse = $http->post($webhookUrl, $crmPayload);
            Log::info('CRM Webhook dispatched', [
                'status' => $webhookResponse->status(),
                'body' => $webhookResponse->body(),
                'payload' => $crmPayload,
            ]);
        } catch (\Throwable $e) {
            Log::error('CRM Webhook dispatch error: ' . $e->getMessage(), [
                'payload' => $crmPayload,
            ]);
        }

        return response()->json([
            'success' => true,
            'message' => 'Consultation strategy session booked successfully!',
            'data' => $consultation,
        ], 201);
    }
}
