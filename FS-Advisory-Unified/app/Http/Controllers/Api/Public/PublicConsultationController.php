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

        // 2. Prepare Lead CRM Webhook Payload (All extra fields besides name/email/phone joined with | in key_requirement)
        $keyRequirement = trim((string) $request->input('key_requirement', ''));
        if ($keyRequirement === '') {
            $excludedKeys = [
                '_token', '_method',
                'name', 'full_name', 'fullName',
                'email', 'phone',
                'source', 'sub_source', 'utm_campaign', 'campaign_url',
                'project', 'developer', 'community', 'property_type',
                'key_requirement', 'activity_description',
                'marketing_consent',
            ];

            $parts = [];
            foreach ($request->all() as $fieldKey => $fieldVal) {
                if (in_array($fieldKey, $excludedKeys, true)) {
                    continue;
                }
                if (is_array($fieldVal)) {
                    $fieldVal = implode(', ', array_filter(array_map('strval', $fieldVal)));
                }
                $cleanVal = trim((string) $fieldVal);
                if ($cleanVal !== '') {
                    $parts[] = $cleanVal;
                }
            }

            if ($request->boolean('marketing_consent')) {
                $parts[] = 'Subscribed to Dubai property market updates & new launch alerts by email';
            }

            $parts = array_values(array_unique($parts));
            $keyRequirement = !empty($parts) ? implode(' | ', $parts) : '';
        } elseif ($request->boolean('marketing_consent') && !str_contains($keyRequirement, 'market updates')) {
            $keyRequirement .= ' | Subscribed to Dubai property market updates & new launch alerts by email';
        }

        $referer = $request->headers->get('referer') ?: 'https://fsadvisory.ae';
        $utmCampaign = trim((string) $request->input('utm_campaign', ''));
        if ($utmCampaign === '' && $referer) {
            $parsedQuery = parse_url($referer, PHP_URL_QUERY);
            if ($parsedQuery) {
                parse_str($parsedQuery, $queryParams);
                $utmCampaign = trim((string) ($queryParams['utm_campaign'] ?? ''));
            }
        }

        $crmPayload = [
            'name' => $name,
            'phone' => $validated['phone'],
            'email' => $validated['email'],
            'source' => 'Website',
            'sub_source' => 'FS Real Estate Advisory AE',
            'utm_campaign' => $utmCampaign,
            'campaign_url' => $request->input('campaign_url') ?: $referer,
            'project' => $request->input('project') ?: '',
            'developer' => $request->input('developer') ?: '',
            'community' => $request->input('community') ?: '',
            'property_type' => $request->input('property_type') ?: '',
            'key_requirement' => $keyRequirement,
            'activity_description' => $request->input('activity_description') ?: 'Lead form submitted on website',
        ];

        // 3. Dispatch to n8n Webhook
        $webhookUrl = config('services.crm_webhook.url');
        $webhookHeaderName = config('services.crm_webhook.header_name') ?: 'Authorization';
        $webhookToken = config('services.crm_webhook.token');

        if (!empty($webhookUrl)) {
            try {
                $http = Http::timeout(8)->asJson();
                if (!empty($webhookToken)) {
                    $http = $http->withHeaders([$webhookHeaderName => $webhookToken]);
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
        }

        return response()->json([
            'success' => true,
            'message' => 'Consultation strategy session booked successfully!',
            'redirect_url' => route('thank-you'),
            'data' => $consultation,
        ], 201);
    }
}
