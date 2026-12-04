<script setup lang="ts">
import { Head, router, useForm } from '@inertiajs/vue3';
import { Palette, RotateCcw, Save, Sparkles } from 'lucide-vue-next';
import { watch } from 'vue';
import FieldError from '@/components/FieldError.vue';
import { useI18n } from '@/composables/useI18n';
import { usePermissions } from '@/composables/usePermissions';
import { applyThemeColors, useTheme } from '@/composables/useTheme';
import AdminLayout from '@/layouts/AdminLayout.vue';
import type { ThemeColorsDto } from '@/types';

const props = defineProps<{
    colors: ThemeColorsDto;
    defaults: ThemeColorsDto;
}>();

const { t } = useI18n();
const { can } = usePermissions();
const { isDark } = useTheme();

const form = useForm<ThemeColorsDto>({
    ...props.colors,
});

watch(
    () => form.data(),
    (next) => {
        applyThemeColors(next);
    },
    { deep: true },
);

const presets: Array<{
    name: string;
    description: string;
    values: ThemeColorsDto;
}> = [
    {
        name: 'Bong Din Forest (Default)',
        description:
            'Deep organic forest green with harvest gold & warm earth.',
        values: { ...props.defaults },
    },
    {
        name: 'Kroma Cobalt & Snow',
        description:
            'Crisp white SaaS dashboard with royal cobalt blue and growth emerald.',
        values: {
            primary: '#2563eb',
            primary_hover: '#1d4ed8',
            primary_soft: '#3b82f6',
            primary_deep: '#1e3a8a',
            accent: '#10b981',
            accent_hover: '#059669',
            background: '#f8fafc',
            surface: '#ffffff',
            border: '#e2e8f0',
            text: '#0f172a',
            dark_background: '#0b1120',
            dark_surface: '#111827',
            dark_border: '#1e293b',
        },
    },
    {
        name: 'Kroma Indigo & Sky',
        description:
            'Clean enterprise snow canvas with electric indigo and sky blue.',
        values: {
            primary: '#4f46e5',
            primary_hover: '#4338ca',
            primary_soft: '#6366f1',
            primary_deep: '#312e81',
            accent: '#0ea5e9',
            accent_hover: '#0284c7',
            background: '#f8fafc',
            surface: '#ffffff',
            border: '#e2e8f0',
            text: '#0f172a',
            dark_background: '#0b1021',
            dark_surface: '#131a30',
            dark_border: '#232d4b',
        },
    },
    {
        name: 'Kroma Azure & Teal',
        description:
            'Airy light-slate workspace with bright azure blue and fresh teal.',
        values: {
            primary: '#0284c7',
            primary_hover: '#0369a1',
            primary_soft: '#38bdf8',
            primary_deep: '#0c4a6e',
            accent: '#14b8a6',
            accent_hover: '#0d9488',
            background: '#f8fafc',
            surface: '#ffffff',
            border: '#e2e8f0',
            text: '#0f172a',
            dark_background: '#08141e',
            dark_surface: '#0f202e',
            dark_border: '#1b3448',
        },
    },
    {
        name: 'Kroma Sapphire & Violet',
        description:
            'Modern fintech snow UI with deep sapphire blue and soft violet.',
        values: {
            primary: '#1d4ed8',
            primary_hover: '#1e40af',
            primary_soft: '#60a5fa',
            primary_deep: '#172554',
            accent: '#7c3aed',
            accent_hover: '#6d28d9',
            background: '#f9fafb',
            surface: '#ffffff',
            border: '#e5e7eb',
            text: '#111827',
            dark_background: '#0a0f1d',
            dark_surface: '#111827',
            dark_border: '#1f2937',
        },
    },
    {
        name: 'Kroma Ice & Emerald',
        description:
            'Minimalist ice-white cards with crisp emerald and cobalt accents.',
        values: {
            primary: '#059669',
            primary_hover: '#047857',
            primary_soft: '#34d399',
            primary_deep: '#064e3b',
            accent: '#2563eb',
            accent_hover: '#1d4ed8',
            background: '#f8fafc',
            surface: '#ffffff',
            border: '#e2e8f0',
            text: '#0f172a',
            dark_background: '#071510',
            dark_surface: '#0d2119',
            dark_border: '#18382b',
        },
    },
    {
        name: 'Kroma Steel & Cyan',
        description:
            'Neutral cool steel slate paired with luminous cyan highlights.',
        values: {
            primary: '#334155',
            primary_hover: '#1e293b',
            primary_soft: '#64748b',
            primary_deep: '#0f172a',
            accent: '#06b6d4',
            accent_hover: '#0891b2',
            background: '#f8fafc',
            surface: '#ffffff',
            border: '#e2e8f0',
            text: '#0f172a',
            dark_background: '#090d16',
            dark_surface: '#111827',
            dark_border: '#1e293b',
        },
    },
    {
        name: 'Kroma Periwinkle & Mint',
        description:
            'Clean soft-indigo SaaS palette balanced with fresh mint green.',
        values: {
            primary: '#4338ca',
            primary_hover: '#3730a3',
            primary_soft: '#818cf8',
            primary_deep: '#1e1b4b',
            accent: '#10b981',
            accent_hover: '#059669',
            background: '#f8fafc',
            surface: '#ffffff',
            border: '#e0e7ff',
            text: '#111827',
            dark_background: '#0b0d1f',
            dark_surface: '#131631',
            dark_border: '#242852',
        },
    },
    {
        name: 'Emerald & Amber',
        description: 'Crisp emerald botanical tone with bright amber accents.',
        values: {
            primary: '#065f46',
            primary_hover: '#047857',
            primary_soft: '#10b981',
            primary_deep: '#064e3b',
            accent: '#f59e0b',
            accent_hover: '#d97706',
            background: '#f7faf8',
            surface: '#ffffff',
            border: '#d1fae5',
            text: '#0f291e',
            dark_background: '#061510',
            dark_surface: '#0b221a',
            dark_border: '#133a2c',
        },
    },
    {
        name: 'Royal Teal & Gold',
        description: 'Modern agritech teal paired with warm golden highlights.',
        values: {
            primary: '#115e59',
            primary_hover: '#0f766e',
            primary_soft: '#14b8a6',
            primary_deep: '#134e4a',
            accent: '#eab308',
            accent_hover: '#ca8a04',
            background: '#f5f9f9',
            surface: '#ffffff',
            border: '#cce3e1',
            text: '#102a29',
            dark_background: '#071717',
            dark_surface: '#0d2424',
            dark_border: '#173c3c',
        },
    },
    {
        name: 'Deep Slate & Lime',
        description: 'High-contrast slate navy with vibrant crop-lime accents.',
        values: {
            primary: '#1e293b',
            primary_hover: '#334155',
            primary_soft: '#475569',
            primary_deep: '#0f172a',
            accent: '#84cc16',
            accent_hover: '#65a30d',
            background: '#f8fafc',
            surface: '#ffffff',
            border: '#e2e8f0',
            text: '#0f172a',
            dark_background: '#090d16',
            dark_surface: '#111827',
            dark_border: '#1f2937',
        },
    },
    {
        name: 'Midnight Indigo & Cyan',
        description:
            'Popular modern SaaS indigo paired with crisp cyan accents.',
        values: {
            primary: '#312e81',
            primary_hover: '#3730a3',
            primary_soft: '#4f46e5',
            primary_deep: '#1e1b4b',
            accent: '#06b6d4',
            accent_hover: '#0891b2',
            background: '#f8fafc',
            surface: '#ffffff',
            border: '#e0e7ff',
            text: '#1e1b4b',
            dark_background: '#09091a',
            dark_surface: '#11112b',
            dark_border: '#23234d',
        },
    },
    {
        name: 'Ocean Blue & Coral',
        description:
            'Trustworthy ocean blue balanced with energetic warm coral.',
        values: {
            primary: '#1e40af',
            primary_hover: '#1d4ed8',
            primary_soft: '#3b82f6',
            primary_deep: '#172554',
            accent: '#f97316',
            accent_hover: '#ea580c',
            background: '#f8fafc',
            surface: '#ffffff',
            border: '#dbeafe',
            text: '#0f172a',
            dark_background: '#081024',
            dark_surface: '#0f1b38',
            dark_border: '#1e3363',
        },
    },
    {
        name: 'Terracotta & Olive',
        description: 'Warm Mediterranean harvest clay with fresh olive green.',
        values: {
            primary: '#9a3412',
            primary_hover: '#c2410c',
            primary_soft: '#ea580c',
            primary_deep: '#431407',
            accent: '#65a30d',
            accent_hover: '#4d7c0f',
            background: '#fdf8f6',
            surface: '#ffffff',
            border: '#fed7aa',
            text: '#29150e',
            dark_background: '#170c08',
            dark_surface: '#24130d',
            dark_border: '#3d2116',
        },
    },
    {
        name: 'Royal Purple & Rose',
        description: 'Bold creative plum matched with vibrant rose highlights.',
        values: {
            primary: '#581c87',
            primary_hover: '#6b21a8',
            primary_soft: '#9333ea',
            primary_deep: '#3b0764',
            accent: '#f43f5e',
            accent_hover: '#e11d48',
            background: '#faf8ff',
            surface: '#ffffff',
            border: '#ede9fe',
            text: '#1f102e',
            dark_background: '#12081c',
            dark_surface: '#1c0e2b',
            dark_border: '#331a4d',
        },
    },
    {
        name: 'Charcoal & Copper',
        description: 'Minimalist obsidian charcoal with refined copper gold.',
        values: {
            primary: '#18181b',
            primary_hover: '#27272a',
            primary_soft: '#52525b',
            primary_deep: '#09090b',
            accent: '#d97706',
            accent_hover: '#b45309',
            background: '#fafafa',
            surface: '#ffffff',
            border: '#e4e4e7',
            text: '#18181b',
            dark_background: '#09090b',
            dark_surface: '#141417',
            dark_border: '#27272a',
        },
    },
    {
        name: 'Nordic Pine & Mint',
        description: 'Cool Scandinavian pine green with refreshing mint.',
        values: {
            primary: '#14532d',
            primary_hover: '#166534',
            primary_soft: '#22c55e',
            primary_deep: '#052e16',
            accent: '#10b981',
            accent_hover: '#059669',
            background: '#f4fbf7',
            surface: '#ffffff',
            border: '#bbf7d0',
            text: '#052e16',
            dark_background: '#04170c',
            dark_surface: '#092414',
            dark_border: '#133d23',
        },
    },
    {
        name: 'Soft Sage & Mist',
        description: 'Gentle botanical sage paired with muted warm honey.',
        values: {
            primary: '#4b6b5a',
            primary_hover: '#3d594a',
            primary_soft: '#6d917e',
            primary_deep: '#31473b',
            accent: '#c99c5e',
            accent_hover: '#b38649',
            background: '#f5f8f6',
            surface: '#ffffff',
            border: '#dce6df',
            text: '#26362d',
            dark_background: '#111915',
            dark_surface: '#19241e',
            dark_border: '#293b31',
        },
    },
    {
        name: 'Dusty Rose & Sand',
        description: 'Soft blush rose with warm champagne sand accents.',
        values: {
            primary: '#8f5662',
            primary_hover: '#784550',
            primary_soft: '#b37683',
            primary_deep: '#613640',
            accent: '#c89b7b',
            accent_hover: '#b28465',
            background: '#faf6f7',
            surface: '#ffffff',
            border: '#eddce0',
            text: '#382227',
            dark_background: '#1a1214',
            dark_surface: '#261a1d',
            dark_border: '#3d2a2e',
        },
    },
    {
        name: 'Calm Lavender & Lilac',
        description: 'Soothing muted lavender with soft periwinkle tones.',
        values: {
            primary: '#5d5482',
            primary_hover: '#4c446d',
            primary_soft: '#8278ad',
            primary_deep: '#3c3657',
            accent: '#a78bfa',
            accent_hover: '#8b6fe6',
            background: '#f7f6fb',
            surface: '#ffffff',
            border: '#e4e0f2',
            text: '#272338',
            dark_background: '#13111c',
            dark_surface: '#1c1929',
            dark_border: '#2f2a45',
        },
    },
    {
        name: 'Seafoam & Warm Linen',
        description: 'Serene coastal seafoam balanced with soft linen sand.',
        values: {
            primary: '#3c6e71',
            primary_hover: '#2f585b',
            primary_soft: '#5c9194',
            primary_deep: '#244547',
            accent: '#d4a373',
            accent_hover: '#be8b5b',
            background: '#f5f8f8',
            surface: '#ffffff',
            border: '#dae5e5',
            text: '#1f3335',
            dark_background: '#101819',
            dark_surface: '#172324',
            dark_border: '#273a3b',
        },
    },
    {
        name: 'Soft Peach & Mocha',
        description: 'Warm pastel peach paired with gentle toasted mocha.',
        values: {
            primary: '#7c5c4e',
            primary_hover: '#664a3e',
            primary_soft: '#9e7b6b',
            primary_deep: '#4f3930',
            accent: '#e09f7d',
            accent_hover: '#ca8765',
            background: '#fbf7f4',
            surface: '#ffffff',
            border: '#ede0d8',
            text: '#362721',
            dark_background: '#191310',
            dark_surface: '#241b17',
            dark_border: '#3b2d26',
        },
    },
    {
        name: 'Powder Blue & Cloud',
        description: 'Airy powder blue with soft buttercream highlights.',
        values: {
            primary: '#4a6b82',
            primary_hover: '#3b576b',
            primary_soft: '#6c90a8',
            primary_deep: '#2e4554',
            accent: '#d4b46a',
            accent_hover: '#bd9d53',
            background: '#f5f8fb',
            surface: '#ffffff',
            border: '#dbe5ee',
            text: '#1e2c36',
            dark_background: '#10161c',
            dark_surface: '#172029',
            dark_border: '#273645',
        },
    },
];

const colorGroups: Array<{
    title: string;
    fields: Array<{ key: keyof ThemeColorsDto; label: string }>;
}> = [
    {
        title: 'Brand & Action Colors',
        fields: [
            { key: 'primary', label: 'Primary Color' },
            { key: 'primary_hover', label: 'Primary Hover' },
            { key: 'primary_soft', label: 'Primary Soft' },
            { key: 'primary_deep', label: 'Primary Deep' },
            { key: 'accent', label: 'Accent Color' },
            { key: 'accent_hover', label: 'Accent Hover' },
        ],
    },
    {
        title: 'Light Mode Surfaces',
        fields: [
            { key: 'background', label: 'Page Background' },
            { key: 'surface', label: 'Card Surface' },
            { key: 'border', label: 'Border Color' },
            { key: 'text', label: 'Primary Text' },
        ],
    },
    {
        title: 'Dark Mode Surfaces',
        fields: [
            { key: 'dark_background', label: 'Dark Page Background' },
            { key: 'dark_surface', label: 'Dark Card Surface' },
            { key: 'dark_border', label: 'Dark Border Color' },
        ],
    },
];

function applyPreset(values: ThemeColorsDto) {
    for (const key of Object.keys(values) as Array<keyof ThemeColorsDto>) {
        form[key] = values[key];
    }
}

function submit() {
    form.put('/admin/theme', {
        preserveScroll: true,
    });
}

function resetDefaults() {
    applyPreset(props.defaults);
    router.post(
        '/admin/theme/reset',
        {},
        {
            preserveScroll: true,
        },
    );
}
</script>

<template>
    <AdminLayout>
        <Head :title="t('admin.theme')" />
        <template #header>
            <div class="flex items-center gap-2.5">
                <Palette class="h-5 w-5 text-[#0f3d2e] dark:text-emerald-300" />
                <h1
                    class="text-lg font-bold text-[#0f3d2e] dark:text-[#e6f3eb]"
                >
                    {{ t('admin.theme') }}
                </h1>
            </div>
        </template>

        <div class="space-y-6">
            <!-- Preset Palettes -->
            <div
                class="rounded-2xl border border-[#e3ded2] bg-white p-6 shadow-xs dark:border-slate-800 dark:bg-slate-900"
            >
                <div class="mb-4 flex items-center gap-2">
                    <Sparkles class="h-4 w-4 text-[#d99b26]" />
                    <h2
                        class="text-sm font-bold text-[#0f3d2e] dark:text-emerald-300"
                    >
                        Quick Theme Presets
                    </h2>
                </div>
                <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-4">
                    <button
                        v-for="preset in presets"
                        :key="preset.name"
                        type="button"
                        class="rounded-xl border border-[#e3ded2] p-3.5 text-left transition hover:border-[#0f3d2e] hover:bg-[#faf8f4] dark:border-slate-700 dark:hover:border-emerald-500 dark:hover:bg-slate-800"
                        @click="applyPreset(preset.values)"
                    >
                        <div class="flex items-center gap-1.5">
                            <span
                                class="h-4 w-4 rounded-full border border-black/10"
                                :style="{
                                    backgroundColor: preset.values.primary,
                                }"
                            />
                            <span
                                class="h-4 w-4 rounded-full border border-black/10"
                                :style="{
                                    backgroundColor: preset.values.accent,
                                }"
                            />
                            <span
                                class="h-4 w-4 rounded-full border border-black/10"
                                :style="{
                                    backgroundColor: preset.values.background,
                                }"
                            />
                            <span
                                class="h-4 w-4 rounded-full border border-white/10"
                                :style="{
                                    backgroundColor:
                                        preset.values.dark_background,
                                }"
                            />
                        </div>
                        <div
                            class="mt-2.5 text-xs font-bold text-[#162019] dark:text-slate-100"
                        >
                            {{ preset.name }}
                        </div>
                        <div
                            class="mt-0.5 text-[11px] text-[#55665a] dark:text-slate-400"
                        >
                            {{ preset.description }}
                        </div>
                    </button>
                </div>
            </div>

            <!-- Live Preview -->
            <div
                class="rounded-2xl border p-6 shadow-xs transition-colors"
                :style="{
                    backgroundColor: isDark
                        ? form.dark_surface
                        : form.background,
                    borderColor: isDark ? form.dark_border : form.border,
                    color: isDark ? '#e8efe9' : form.text,
                }"
            >
                <div class="flex flex-wrap items-center justify-between gap-4">
                    <div>
                        <div class="flex items-center gap-2">
                            <span
                                class="inline-block rounded-full px-3 py-1 text-xs font-bold text-white"
                                :style="{ backgroundColor: form.accent }"
                            >
                                Live Preview
                            </span>
                            <span
                                class="rounded-full border px-2.5 py-0.5 text-[11px] font-semibold opacity-80"
                                :style="{
                                    borderColor: isDark
                                        ? form.dark_border
                                        : form.border,
                                }"
                            >
                                {{ isDark ? 'Dark Mode' : 'Light Mode' }}
                            </span>
                        </div>
                        <h3 class="mt-2 text-lg font-extrabold">
                            Global Website Palette Preview
                        </h3>
                        <p class="text-xs opacity-80">
                            Changes preview live here and apply across all
                            public and admin pages once saved.
                        </p>
                    </div>
                    <div class="flex flex-wrap items-center gap-2">
                        <span
                            class="rounded-xl px-4 py-2 text-xs font-bold text-white"
                            :style="{ backgroundColor: form.primary }"
                        >
                            Primary Button
                        </span>
                        <span
                            class="rounded-xl px-4 py-2 text-xs font-bold text-white"
                            :style="{ backgroundColor: form.accent }"
                        >
                            Accent CTA
                        </span>
                    </div>
                </div>
            </div>

            <!-- Color Pickers Form -->
            <form class="space-y-6" @submit.prevent="submit">
                <div
                    v-for="group in colorGroups"
                    :key="group.title"
                    class="rounded-2xl border border-[#e3ded2] bg-white p-6 shadow-xs dark:border-slate-800 dark:bg-slate-900"
                >
                    <h2
                        class="mb-4 text-sm font-bold text-[#0f3d2e] dark:text-emerald-300"
                    >
                        {{ group.title }}
                    </h2>
                    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                        <div
                            v-for="field in group.fields"
                            :key="field.key"
                            class="rounded-xl border border-[#eee9de] p-3 dark:border-slate-800"
                        >
                            <label
                                class="mb-2 block text-xs font-bold text-[#3c4b41] dark:text-slate-300"
                            >
                                {{ field.label }}
                            </label>
                            <div class="flex items-center gap-2.5">
                                <input
                                    v-model="form[field.key]"
                                    type="color"
                                    class="h-10 w-12 cursor-pointer rounded-lg border border-[#d6d0c4] bg-transparent p-0.5 dark:border-slate-700"
                                />
                                <input
                                    v-model="form[field.key]"
                                    type="text"
                                    maxlength="7"
                                    class="w-full rounded-xl border border-[#d6d0c4] px-3 py-2 font-mono text-xs uppercase dark:border-slate-700 dark:bg-slate-800 dark:text-slate-100"
                                />
                            </div>
                            <FieldError :message="form.errors[field.key]" />
                        </div>
                    </div>
                </div>

                <div
                    v-if="can('settings.update')"
                    class="flex flex-wrap items-center justify-end gap-3"
                >
                    <button
                        type="button"
                        :disabled="form.processing"
                        class="inline-flex items-center gap-1.5 rounded-xl border border-[#d6d0c4] px-4 py-2.5 text-sm font-semibold text-[#3c4b41] hover:bg-[#f4f7f5] disabled:opacity-50 dark:border-slate-700 dark:text-slate-200 dark:hover:bg-slate-800"
                        @click="resetDefaults"
                    >
                        <RotateCcw class="h-4 w-4" />
                        <span>Reset to Defaults</span>
                    </button>
                    <button
                        type="submit"
                        :disabled="form.processing"
                        class="inline-flex items-center gap-1.5 rounded-xl bg-[#0f3d2e] px-6 py-2.5 text-sm font-bold text-white hover:bg-[#14533c] disabled:opacity-50"
                    >
                        <Save class="h-4 w-4" />
                        <span>{{
                            form.processing
                                ? t('common.loading')
                                : t('common.save')
                        }}</span>
                    </button>
                </div>
            </form>
        </div>
    </AdminLayout>
</template>
