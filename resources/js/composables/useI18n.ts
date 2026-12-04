import { usePage } from '@inertiajs/vue3';
import { computed, watch } from 'vue';
import type { LocaleCode } from '@/types';

export function useI18n() {
    const page = usePage<{
        locale: LocaleCode;
        translations: Record<string, string>;
        alternateUrls?: Record<LocaleCode, string>;
    }>();

    const locale = computed<LocaleCode>(() => page.props.locale ?? 'km');
    const isKm = computed(() => locale.value === 'km');
    const alternateUrls = computed(() => page.props.alternateUrls ?? null);

    watch(
        locale,
        (val) => {
            if (typeof document !== 'undefined') {
                document.documentElement.lang = val;
            }
        },
        { immediate: true },
    );

    function t(key: string, fallback?: string): string {
        return page.props.translations?.[key] ?? fallback ?? key;
    }

    function formatDate(iso: string | null | undefined): string {
        if (!iso) {
            return '';
        }
        const date = new Date(iso);
        if (Number.isNaN(date.getTime())) {
            return iso;
        }
        return date.toLocaleDateString(
            locale.value === 'km' ? 'km-KH' : 'en-US',
            {
                year: 'numeric',
                month: 'short',
                day: 'numeric',
            },
        );
    }

    return {
        locale,
        isKm,
        alternateUrls,
        t,
        formatDate,
    };
}
