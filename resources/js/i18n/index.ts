import { createI18n } from 'vue-i18n';
import ar from './ar';
import en from './en';

export type Locale = 'ar' | 'en';

const KEY = 'academy.locale';

function storedLocale(): Locale {
    try {
        return localStorage.getItem(KEY) === 'en' ? 'en' : 'ar';
    } catch {
        return 'ar';
    }
}

export const i18n = createI18n({
    legacy: false,
    locale: storedLocale() as Locale,
    fallbackLocale: 'en',
    messages: { ar, en },
});

export function applyLocale(locale: Locale): void {
    i18n.global.locale.value = locale;
    document.documentElement.lang = locale;
    document.documentElement.dir = locale === 'ar' ? 'rtl' : 'ltr';
    try {
        localStorage.setItem(KEY, locale);
    } catch {
        // Private browsing: the choice lasts for this visit only.
    }
}
