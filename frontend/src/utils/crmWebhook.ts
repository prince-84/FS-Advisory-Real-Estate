export interface LeadCrmPayload {
  name: string;
  phone: string;
  email: string;
  source?: string;
  sub_source?: string;
  utm_campaign?: string;
  campaign_url?: string;
  project?: string;
  developer?: string;
  community?: string;
  property_type?: string;
  key_requirement?: string;
  activity_description?: string;
}

export const CRM_WEBHOOK_URL = 'https://n8n.srv1625508.hstgr.cloud/webhook/979a4b97-a515-4ee0-96e3-5d0ddb475e99';
export const CRM_WEBHOOK_TOKEN = 'fsa_n8n_secret_token_2026_x99a';

/**
 * Builds the key_requirement parameter with Message, Question Answer, and optional Marketing Consent separated by a pipe sign (|)
 */
export function buildKeyRequirement(
  message?: string,
  questionAnswer?: string,
  marketingConsent?: boolean
): string {
  const parts = [message?.trim(), questionAnswer?.trim()].filter(Boolean);
  if (marketingConsent) {
    parts.push('Subscribed to Dubai property market updates & new launch alerts by email');
  }
  return parts.join(' | ');
}

/**
 * Extracts UTM campaign, source, and campaign URL from the browser window
 */
export function getTrackingContext() {
  if (typeof window === 'undefined') {
    return {
      source: 'Website',
      utm_campaign: '',
      campaign_url: 'https://fsadvisory.ae',
    };
  }

  const urlParams = new URLSearchParams(window.location.search);
  const source = urlParams.get('utm_source') || 'Website';
  const utm_campaign = urlParams.get('utm_campaign') || '';
  const campaign_url = window.location.href;

  return { source, utm_campaign, campaign_url };
}

/**
 * Dispatches lead payload directly to the n8n CRM webhook
 */
export async function sendLeadToCrm(payload: LeadCrmPayload): Promise<void> {
  try {
    await fetch(CRM_WEBHOOK_URL, {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        'Authorization': CRM_WEBHOOK_TOKEN,
      },
      body: JSON.stringify(payload),
    });
  } catch (err) {
    // Backend also dispatches webhook automatically as server-to-server fallback
    console.warn('Client CRM webhook dispatch:', err);
  }
}
