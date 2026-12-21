import { usePage } from '@inertiajs/react';

const lookup = (source, key) => key.split('.').reduce((value, part) => (value == null ? undefined : value[part]), source);

/** Returns a translator bound to the Laravel lang files shared by the server. */
export function useT() {
    const { t: translations } = usePage().props;

    return (key, replace = {}) => {
        let value = lookup(translations, key);
        if (value == null) return key;
        if (typeof value === 'string') {
            Object.entries(replace).forEach(([name, val]) => {
                value = value.replaceAll(`:${name}`, val);
            });
        }
        return value;
    };
}

export function useLocale() {
    const { locale, dir, routes, switchLocale, contactInfo } = usePage().props;
    return { locale, dir, isRtl: dir === 'rtl', routes, switchLocale, contactInfo };
}

/** Pathname without query string — used to detect the active page and key transitions. */
export const pathOf = (url) => new URL(url, window.location.origin).pathname.replace(/\/$/, '') || '/';
