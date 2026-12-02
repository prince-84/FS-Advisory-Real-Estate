import { PageItem, MediaItem, AuthUser } from '@/types/cms';

export const API_BASE_URL = process.env.NEXT_PUBLIC_API_URL || 'http://localhost:8000';

const TOKEN_KEY = 'fs_cms_auth_token';
const USER_KEY = 'fs_cms_auth_user';

export function getStoredToken(): string | null {
  if (typeof window === 'undefined') return null;
  return localStorage.getItem(TOKEN_KEY);
}

export function setStoredToken(token: string): void {
  if (typeof window === 'undefined') return;
  localStorage.setItem(TOKEN_KEY, token);
}

export function removeStoredToken(): void {
  if (typeof window === 'undefined') return;
  localStorage.removeItem(TOKEN_KEY);
  localStorage.removeItem(USER_KEY);
}

export function getStoredUser(): AuthUser | null {
  if (typeof window === 'undefined') return null;
  const raw = localStorage.getItem(USER_KEY);
  try {
    return raw ? JSON.parse(raw) : null;
  } catch {
    return null;
  }
}

export function setStoredUser(user: AuthUser): void {
  if (typeof window === 'undefined') return;
  localStorage.setItem(USER_KEY, JSON.stringify(user));
}

export async function apiRequest<T = any>(
  endpoint: string,
  options: RequestInit = {}
): Promise<T> {
  const token = getStoredToken();
  const headers = new Headers(options.headers || {});

  if (token && !headers.has('Authorization')) {
    headers.set('Authorization', `Bearer ${token}`);
  }

  if (!(options.body instanceof FormData) && !headers.has('Content-Type')) {
    headers.set('Content-Type', 'application/json');
  }

  if (!headers.has('Accept')) {
    headers.set('Accept', 'application/json');
  }

  const url = endpoint.startsWith('http') ? endpoint : `${API_BASE_URL}${endpoint}`;
  const response = await fetch(url, { ...options, headers });

  if (response.status === 401) {
    removeStoredToken();
    if (typeof window !== 'undefined') {
      window.dispatchEvent(new CustomEvent('cms:unauthorized'));
    }
    throw new Error('Session expired or unauthorized. Please log in again.');
  }

  const text = await response.text();
  let data: any;
  try {
    data = text ? JSON.parse(text) : {};
  } catch {
    throw new Error(`Server returned unexpected response (${response.status})`);
  }

  if (!response.ok) {
    throw new Error(data.message || `Request failed with status ${response.status}`);
  }

  return data;
}

// ---------------- AUTH API ----------------

export async function apiLogin(email: string, password: string): Promise<{
  success: boolean;
  message: string;
  access_token: string;
  token_type: string;
  user: AuthUser;
}> {
  const res = await apiRequest('/api/v1/admin/auth/login', {
    method: 'POST',
    body: JSON.stringify({ email, password }),
  });

  if (res.access_token) {
    setStoredToken(res.access_token);
    if (res.user) {
      setStoredUser(res.user);
    }
  }

  return res;
}

export async function apiGetMe(): Promise<{ success: boolean; user: AuthUser }> {
  return apiRequest('/api/v1/admin/auth/me', {
    method: 'GET',
  });
}

export async function apiLogout(): Promise<void> {
  try {
    await apiRequest('/api/v1/admin/auth/logout', {
      method: 'POST',
    });
  } catch (err) {
    console.error('Logout error on backend:', err);
  } finally {
    removeStoredToken();
  }
}

// ---------------- PAGES API ----------------

export async function apiGetPages(): Promise<PageItem[]> {
  const res = await apiRequest<{ success: boolean; data: any[] }>('/api/v1/admin/pages', {
    method: 'GET',
  });
  return res.data || [];
}

export async function apiCreatePage(newPage: PageItem): Promise<any> {
  return apiRequest('/api/v1/admin/pages', {
    method: 'POST',
    body: JSON.stringify(newPage),
  });
}

export async function apiUpdatePage(pageId: string, updatedPage: PageItem): Promise<any> {
  return apiRequest(`/api/v1/admin/pages/${pageId}`, {
    method: 'PUT',
    body: JSON.stringify(updatedPage),
  });
}

export async function apiDeletePage(pageId: string): Promise<any> {
  return apiRequest(`/api/v1/admin/pages/${pageId}`, {
    method: 'DELETE',
  });
}

// ---------------- MEDIA API ----------------

export async function apiGetMedia(): Promise<MediaItem[]> {
  const res = await apiRequest<{ success: boolean; data: any[] }>('/api/v1/admin/media', {
    method: 'GET',
  });

  return (res.data || []).map((m: any) => ({
    id: m.id,
    name: m.name,
    url: m.url,
    size: m.size || '0 KB',
    type: m.type || 'IMAGE',
    uploadedAt: m.uploaded_at || m.created_at || 'Recently',
  }));
}

export async function apiUploadMedia(file: File): Promise<MediaItem> {
  const formData = new FormData();
  formData.append('file', file);

  const res = await apiRequest<{ success: boolean; message: string; data: any }>('/api/v1/admin/media', {
    method: 'POST',
    body: formData,
  });

  const m = res.data;
  return {
    id: m.id,
    name: m.name,
    url: m.url,
    size: m.size || '0 KB',
    type: m.type || 'IMAGE',
    uploadedAt: m.uploaded_at || 'Just now',
  };
}

export async function apiDeleteMedia(id: string): Promise<any> {
  return apiRequest(`/api/v1/admin/media/${id}`, {
    method: 'DELETE',
  });
}

// ---------------- SETTINGS API ----------------

export async function apiGetSettings(): Promise<Record<string, any>> {
  try {
    const res = await apiRequest<{ success: boolean; data: Record<string, any> }>('/api/v1/admin/settings', {
      method: 'GET',
    });
    return res.data || {};
  } catch (err) {
    console.warn('Failed to fetch settings from backend:', err);
    return {};
  }
}

export async function apiSaveSettings(settings: Record<string, any>): Promise<any> {
  return apiRequest('/api/v1/admin/settings', {
    method: 'POST',
    body: JSON.stringify(settings),
  });
}
