import { flushPromises, mount } from '@vue/test-utils';
import { afterEach, describe, expect, it, vi } from 'vitest';
import HealthStatus from '../../resources/js/components/HealthStatus.vue';
import { applyLocale, i18n } from '../../resources/js/i18n';
import ar from '../../resources/js/i18n/ar';
import en from '../../resources/js/i18n/en';

const keys = (o: object, p = ''): string[] =>
    Object.entries(o).flatMap(([k, v]) => (typeof v === 'object' ? keys(v, `${p}${k}.`) : [`${p}${k}`]));

const render = () => mount(HealthStatus, { global: { plugins: [i18n] } });

afterEach(() => vi.unstubAllGlobals());

describe('localisation', () => {
    it('has the same keys in Arabic and English', () => {
        expect(keys(ar)).toEqual(keys(en));
    });

    it('switches document direction with the language', () => {
        applyLocale('en');
        expect(document.documentElement.dir).toBe('ltr');
        applyLocale('ar');
        expect(document.documentElement.dir).toBe('rtl');
    });
});

describe('HealthStatus', () => {
    it('shows success from the API', async () => {
        const fetch = vi.fn().mockResolvedValue({ ok: true, json: async () => ({ data: {} }) });
        vi.stubGlobal('fetch', fetch);
        const wrapper = render();
        await flushPromises();
        expect(fetch).toHaveBeenCalledWith('/api/v1/health', expect.anything());
        expect(wrapper.text()).toContain(ar.health.ok);
    });

    it('offers a retry when the API fails', async () => {
        vi.stubGlobal('fetch', vi.fn().mockResolvedValue({ ok: false, status: 503 }));
        const wrapper = render();
        await flushPromises();
        expect(wrapper.text()).toContain(ar.health.error);
        expect(wrapper.find('button').exists()).toBe(true);
    });
});
