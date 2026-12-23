import { computed, ref } from 'vue';
import { apiGet, apiPost, ensureCsrfCookie } from '../api/client';

export interface AuthUser {
    id: number;
    name: string;
    username: string;
    email: string | null;
    phone: string | null;
    account_type: 'staff' | 'student' | 'parent';
    status: 'active' | 'suspended' | 'disabled';
    locale: string;
    role: string | null;
    permissions?: string[];
}

const user = ref<AuthUser | null>(null);
const initialized = ref(false);

export function useAuth() {
    const isAuthenticated = computed(() => user.value !== null);

    async function fetchMe(locale: string): Promise<AuthUser | null> {
        try {
            const data = await apiGet<{ user: AuthUser }>('/auth/me', locale);
            user.value = data.user;
        } catch {
            user.value = null;
        } finally {
            initialized.value = true;
        }
        return user.value;
    }

    async function login(username: string, password: string, locale: string): Promise<AuthUser> {
        await ensureCsrfCookie();
        const data = await apiPost<{ user: AuthUser }>('/auth/login', { username, password }, locale);
        user.value = data.user;
        initialized.value = true;
        return data.user;
    }

    async function logout(locale: string): Promise<void> {
        try {
            await apiPost<{ message: string }>('/auth/logout', {}, locale);
        } finally {
            user.value = null;
        }
    }

    return {
        user,
        initialized,
        isAuthenticated,
        fetchMe,
        login,
        logout,
    };
}
