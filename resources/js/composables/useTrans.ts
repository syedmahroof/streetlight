import { usePage } from '@inertiajs/vue3';

export function useTrans() {
    const page = usePage<{ translations: Record<string, string> }>();

    function t(key: string, replace?: Record<string, string | number>): string {
        let value = page.props.translations?.[key] ?? key;
        if (replace) {
            for (const [k, v] of Object.entries(replace)) {
                value = value.replace(`:${k}`, String(v));
            }
        }
        return value;
    }

    return { t };
}
