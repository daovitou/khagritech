import { usePage } from '@inertiajs/vue3';
import { computed, onMounted, ref, watch } from 'vue';
import type { ThemeColorsDto } from '@/types';

export type ThemeMode = 'light' | 'dark';

const STORAGE_KEY = 'bongdin_theme';
const theme = ref<ThemeMode>('light');
let initialized = false;

function applyTheme(next: ThemeMode) {
    theme.value = next;
    if (typeof document !== 'undefined') {
        document.documentElement.classList.toggle('dark', next === 'dark');
    }
    if (typeof localStorage !== 'undefined') {
        localStorage.setItem(STORAGE_KEY, next);
    }
}

export function applyThemeColors(colors?: Partial<ThemeColorsDto> | null) {
    if (typeof document === 'undefined' || !colors) {
        return;
    }

    const root = document.documentElement.style;
    const mapping: Array<[keyof ThemeColorsDto, string]> = [
        ['primary', '--theme-primary'],
        ['primary_hover', '--theme-primary-hover'],
        ['primary_soft', '--theme-primary-soft'],
        ['primary_deep', '--theme-primary-deep'],
        ['accent', '--theme-accent'],
        ['accent_hover', '--theme-accent-hover'],
        ['background', '--theme-bg'],
        ['surface', '--theme-surface'],
        ['border', '--theme-border'],
        ['text', '--theme-text'],
        ['dark_background', '--theme-dark-bg'],
        ['dark_surface', '--theme-dark-surface'],
        ['dark_border', '--theme-dark-border'],
    ];

    for (const [propKey, cssVar] of mapping) {
        const val = colors[propKey];
        if (typeof val === 'string' && /^#[0-9a-fA-F]{6}$/.test(val)) {
            root.setProperty(cssVar, val);
        }
    }
}

export function useTheme() {
    const page = usePage<{ themeColors?: ThemeColorsDto }>();

    watch(
        () => page.props.themeColors,
        (colors) => {
            if (colors) {
                applyThemeColors(colors);
            }
        },
        { immediate: true, deep: true },
    );

    onMounted(() => {
        if (initialized || typeof window === 'undefined') {
            return;
        }
        initialized = true;
        const stored = localStorage.getItem(STORAGE_KEY);
        if (stored === 'dark' || stored === 'light') {
            applyTheme(stored);
            return;
        }
        const prefersDark = window.matchMedia?.(
            '(prefers-color-scheme: dark)',
        ).matches;
        applyTheme(prefersDark ? 'dark' : 'light');
    });

    const isDark = computed(() => theme.value === 'dark');

    function toggleTheme() {
        applyTheme(theme.value === 'dark' ? 'light' : 'dark');
    }

    return {
        theme,
        isDark,
        toggleTheme,
        applyThemeColors,
    };
}
