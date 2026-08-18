import { siteConfig } from "./site";
import type { ApiError } from "./types";

const BASE_URL = siteConfig.apiUrl;

const TOKEN_KEY = "lehf_token";

export function getToken(): string | null {
  if (typeof window === "undefined") return null;
  return window.localStorage.getItem(TOKEN_KEY);
}

export function setToken(token: string | null): void {
  if (typeof window === "undefined") return;
  if (token) {
    window.localStorage.setItem(TOKEN_KEY, token);
    document.cookie = "lehf_auth=1; path=/; max-age=86400*7";
  } else {
    window.localStorage.removeItem(TOKEN_KEY);
    document.cookie = "lehf_auth=; path=/; max-age=0";
  }
}

export function clearSession(): void {
  setToken(null);
}

class ApiClientError extends Error implements ApiError {
  status: number;
  errors?: Record<string, string[]>;

  constructor(status: number, message: string, errors?: Record<string, string[]>) {
    super(message);
    this.status = status;
    this.errors = errors;
  }
}

export { ApiClientError };

async function request<T>(
  path: string,
  options: RequestInit = {},
  auth = true,
): Promise<T> {
  const headers = new Headers(options.headers);
  headers.set("Accept", "application/json");

  if (options.body && typeof options.body !== "string" && !(options.body instanceof FormData)) {
    headers.set("Content-Type", "application/json");
    options.body = JSON.stringify(options.body);
  }

  const token = getToken();
  if (auth && token) headers.set("Authorization", `Bearer ${token}`);

  let res: Response;
  try {
    res = await fetch(`${BASE_URL}${path}`, { ...options, headers, cache: "no-store" });
  } catch {
    throw new ApiClientError(
      0,
      "Unable to reach the server. Is the backend running?",
    );
  }

  if (!res.ok) {
    let message = `Request failed (${res.status})`;
    let errors: Record<string, string[]> | undefined;
    try {
      const body = await res.json();
      message = body.message ?? message;
      errors = body.errors;
    } catch {
      /* non-JSON error body */
    }
    throw new ApiClientError(res.status, message, errors);
  }

  if (res.status === 204) return undefined as T;

  const ct = res.headers.get("content-type") ?? "";
  if (ct.includes("application/json")) {
    return (await res.json()) as T;
  }
  return (await res.text()) as T;
}

export const api = {
  get: <T>(path: string, auth = true) => request<T>(path, { method: "GET" }, auth),
  post: <T>(path: string, body?: unknown, auth = true) =>
    request<T>(path, { method: "POST", body: body as BodyInit }, auth),
  put: <T>(path: string, body?: unknown, auth = true) =>
    request<T>(path, { method: "PUT", body: body as BodyInit }, auth),
  patch: <T>(path: string, body?: unknown, auth = true) =>
    request<T>(path, { method: "PATCH", body: body as BodyInit }, auth),
  del: <T>(path: string, auth = true) => request<T>(path, { method: "DELETE" }, auth),
};

/** Public fetch helper for Server Components (ISR-friendly, fail-soft). */
export async function fetchPublic<T>(path: string, revalidate = 300): Promise<T | null> {
  try {
    const res = await fetch(`${BASE_URL}${path}`, {
      headers: { Accept: "application/json" },
      next: { revalidate },
    });
    if (!res.ok) return null;
    return (await res.json()) as T;
  } catch {
    return null;
  }
}

/** Resolve a relative file path to an absolute URL for media. */
export function mediaUrl(media: { url?: string; full_url?: string } | null | undefined): string | undefined {
  if (!media) return undefined;
  return media.full_url ?? media.url;
}
