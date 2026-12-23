export class ApiError extends Error {
    constructor(
        public readonly status: number,
        public readonly code?: string,
        message?: string,
    ) {
        super(message || `API request failed (${status})`);
    }
}

function readCookie(name: string): string | null {
    const match = document.cookie.match(new RegExp(`(?:^|; )${name}=([^;]*)`));
    return match ? decodeURIComponent(match[1]) : null;
}

export async function ensureCsrfCookie(): Promise<void> {
    await fetch('/sanctum/csrf-cookie', {
        method: 'GET',
        credentials: 'same-origin',
        headers: { Accept: 'application/json' },
    });
}

async function parseError(response: Response): Promise<never> {
    let message: string | undefined;
    let code: string | undefined;
    try {
        const body = (await response.json()) as { message?: string; code?: string };
        message = body.message;
        code = body.code;
    } catch {
        // Ignore non-JSON error bodies.
    }
    throw new ApiError(response.status, code, message);
}

export async function apiGet<T>(path: string, locale: string): Promise<T> {
    const response = await fetch(`/api/v1${path}`, {
        headers: { Accept: 'application/json', 'Accept-Language': locale },
        credentials: 'same-origin',
    });
    if (!response.ok) {
        await parseError(response);
    }
    const body = (await response.json()) as { data: T };
    return body.data;
}

export async function apiPost<T>(path: string, payload: Record<string, unknown>, locale: string): Promise<T> {
    if (!readCookie('XSRF-TOKEN')) {
        await ensureCsrfCookie();
    }

    const xsrf = readCookie('XSRF-TOKEN');
    const headers: Record<string, string> = {
        Accept: 'application/json',
        'Content-Type': 'application/json',
        'Accept-Language': locale,
    };
    if (xsrf) {
        headers['X-XSRF-TOKEN'] = xsrf;
    }

    const response = await fetch(`/api/v1${path}`, {
        method: 'POST',
        headers,
        credentials: 'same-origin',
        body: JSON.stringify(payload),
    });
    if (!response.ok) {
        await parseError(response);
    }
    const body = (await response.json()) as { data: T };
    return body.data;
}
