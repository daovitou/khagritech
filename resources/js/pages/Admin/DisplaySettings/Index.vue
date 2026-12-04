<script setup lang="ts">
import { Head, router, useForm } from '@inertiajs/vue3';
import {
    Award,
    Images,
    LayoutGrid,
    RotateCcw,
    Save,
    SlidersHorizontal,
} from 'lucide-vue-next';
import FieldError from '@/components/FieldError.vue';
import { useI18n } from '@/composables/useI18n';
import AdminLayout from '@/layouts/AdminLayout.vue';
import type { DisplaySettingsDto } from '@/types';

const props = defineProps<{
    settings: DisplaySettingsDto;
    defaults: DisplaySettingsDto;
}>();

const { t } = useI18n();

const form = useForm<DisplaySettingsDto>({
    ...props.settings,
    admin_sidebar_style: props.settings.admin_sidebar_style ?? 'classic',
});

function submit() {
    form.put('/admin/display-settings', {
        preserveScroll: true,
    });
}

function resetDefaults() {
    Object.assign(form, props.defaults);
    router.post(
        '/admin/display-settings/reset',
        {},
        {
            preserveScroll: true,
        },
    );
}
</script>

<template>
    <AdminLayout>
        <Head :title="t('admin.display_settings')" />
        <template #header>
            <div class="flex items-center gap-2.5">
                <SlidersHorizontal
                    class="h-5 w-5 text-[#0f3d2e] dark:text-emerald-300"
                />
                <h1
                    class="text-lg font-bold text-[#0f3d2e] dark:text-[#e6f3eb]"
                >
                    {{ t('admin.display_settings') }}
                </h1>
                <span
                    class="rounded-full bg-amber-100 px-2.5 py-0.5 text-[10px] font-bold text-amber-800 uppercase dark:bg-amber-900/40 dark:text-amber-200"
                >
                    Super Admin Only
                </span>
            </div>
        </template>

        <form class="space-y-6" @submit.prevent="submit">
            <!-- Hero & Slideshow Controls -->
            <div
                class="rounded-2xl border border-[#e3ded2] bg-white p-6 shadow-xs dark:border-slate-800 dark:bg-slate-900"
            >
                <div class="mb-4 flex items-center gap-2">
                    <Images
                        class="h-4 w-4 text-[#0f3d2e] dark:text-emerald-300"
                    />
                    <h2
                        class="text-sm font-bold text-[#0f3d2e] dark:text-emerald-300"
                    >
                        Hero & Slideshow Controls
                    </h2>
                </div>

                <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                    <div>
                        <label class="mb-1.5 block text-xs font-semibold">
                            Max Hero Slides to Display (1 - 20)
                        </label>
                        <input
                            v-model.number="form.hero_max_slides"
                            type="number"
                            min="1"
                            max="20"
                            class="w-full rounded-xl border border-[#d6d0c4] px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-800"
                        />
                        <FieldError :message="form.errors.hero_max_slides" />
                    </div>

                    <div>
                        <label class="mb-1.5 block text-xs font-semibold">
                            Slideshow Speed (ms) —
                            {{
                                (form.slideshow_interval_ms / 1000).toFixed(1)
                            }}s per slide
                        </label>
                        <input
                            v-model.number="form.slideshow_interval_ms"
                            type="number"
                            min="1500"
                            max="20000"
                            step="500"
                            class="w-full rounded-xl border border-[#d6d0c4] px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-800"
                        />
                        <FieldError
                            :message="form.errors.slideshow_interval_ms"
                        />
                    </div>

                    <div class="flex flex-col justify-center gap-2.5 pt-2">
                        <label
                            class="flex items-center gap-2 text-sm font-medium"
                        >
                            <input
                                v-model="form.slideshow_autoplay"
                                type="checkbox"
                                class="h-4 w-4 rounded"
                            />
                            <span>Enable Auto-Play</span>
                        </label>
                        <label
                            class="flex items-center gap-2 text-sm font-medium"
                        >
                            <input
                                v-model="form.slideshow_pause_on_hover"
                                type="checkbox"
                                class="h-4 w-4 rounded"
                            />
                            <span>Pause Slideshow on Hover</span>
                        </label>
                        <label
                            class="flex items-center gap-2 text-sm font-medium"
                        >
                            <input
                                v-model="form.slideshow_show_controls"
                                type="checkbox"
                                class="h-4 w-4 rounded"
                            />
                            <span>Show Arrows & Dot Indicators</span>
                        </label>
                    </div>
                </div>
            </div>

            <!-- Sponsors Marquee Controls -->
            <div
                class="rounded-2xl border border-[#e3ded2] bg-white p-6 shadow-xs dark:border-slate-800 dark:bg-slate-900"
            >
                <div class="mb-4 flex items-center gap-2">
                    <Award
                        class="h-4 w-4 text-[#0f3d2e] dark:text-emerald-300"
                    />
                    <h2
                        class="text-sm font-bold text-[#0f3d2e] dark:text-emerald-300"
                    >
                        Sponsors Marquee Controls
                    </h2>
                </div>

                <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                    <div>
                        <label class="mb-1.5 block text-xs font-semibold">
                            Scroll Direction
                        </label>
                        <select
                            v-model="form.sponsors_direction"
                            class="w-full rounded-xl border border-[#d6d0c4] px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-800"
                        >
                            <option value="ltr">
                                Left to Right (ឆ្វេង -> ស្តាំ)
                            </option>
                            <option value="rtl">
                                Right to Left (ស្តាំ -> ឆ្វេង)
                            </option>
                        </select>
                        <FieldError :message="form.errors.sponsors_direction" />
                    </div>

                    <div>
                        <label class="mb-1.5 block text-xs font-semibold">
                            Loop Speed (seconds, lower = faster)
                        </label>
                        <input
                            v-model.number="form.sponsors_speed_seconds"
                            type="number"
                            min="5"
                            max="120"
                            class="w-full rounded-xl border border-[#d6d0c4] px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-800"
                        />
                        <FieldError
                            :message="form.errors.sponsors_speed_seconds"
                        />
                    </div>

                    <div>
                        <label class="mb-1.5 block text-xs font-semibold">
                            Max Sponsors to Display (1 - 50)
                        </label>
                        <input
                            v-model.number="form.sponsors_max_items"
                            type="number"
                            min="1"
                            max="50"
                            class="w-full rounded-xl border border-[#d6d0c4] px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-800"
                        />
                        <FieldError :message="form.errors.sponsors_max_items" />
                    </div>

                    <div class="flex flex-col justify-center gap-2.5 pt-2">
                        <label
                            class="flex items-center gap-2 text-sm font-medium"
                        >
                            <input
                                v-model="form.sponsors_enabled"
                                type="checkbox"
                                class="h-4 w-4 rounded"
                            />
                            <span>Show Sponsors Section</span>
                        </label>
                        <label
                            class="flex items-center gap-2 text-sm font-medium"
                        >
                            <input
                                v-model="form.sponsors_pause_on_hover"
                                type="checkbox"
                                class="h-4 w-4 rounded"
                            />
                            <span>Pause Marquee on Hover</span>
                        </label>
                    </div>
                </div>
            </div>

            <!-- Home Page Sections & Limits -->
            <div
                class="rounded-2xl border border-[#e3ded2] bg-white p-6 shadow-xs dark:border-slate-800 dark:bg-slate-900"
            >
                <div class="mb-4 flex items-center gap-2">
                    <LayoutGrid
                        class="h-4 w-4 text-[#0f3d2e] dark:text-emerald-300"
                    />
                    <h2
                        class="text-sm font-bold text-[#0f3d2e] dark:text-emerald-300"
                    >
                        Home Page Section Limits & Visibility
                    </h2>
                </div>

                <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                    <div>
                        <label class="mb-1.5 block text-xs font-semibold">
                            Featured Products Limit (1 - 12)
                        </label>
                        <input
                            v-model.number="form.home_featured_products_limit"
                            type="number"
                            min="1"
                            max="12"
                            class="w-full rounded-xl border border-[#d6d0c4] px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-800"
                        />
                        <FieldError
                            :message="form.errors.home_featured_products_limit"
                        />
                    </div>

                    <div>
                        <label class="mb-1.5 block text-xs font-semibold">
                            Latest News Limit (1 - 12)
                        </label>
                        <input
                            v-model.number="form.home_latest_posts_limit"
                            type="number"
                            min="1"
                            max="12"
                            class="w-full rounded-xl border border-[#d6d0c4] px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-800"
                        />
                        <FieldError
                            :message="form.errors.home_latest_posts_limit"
                        />
                    </div>

                    <div>
                        <label class="mb-1.5 block text-xs font-semibold">
                            Field Trials Limit (1 - 12)
                        </label>
                        <input
                            v-model.number="form.home_case_studies_limit"
                            type="number"
                            min="1"
                            max="12"
                            class="w-full rounded-xl border border-[#d6d0c4] px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-800"
                        />
                        <FieldError
                            :message="form.errors.home_case_studies_limit"
                        />
                    </div>

                    <div class="flex flex-col justify-center gap-2.5 pt-2">
                        <label
                            class="flex items-center gap-2 text-sm font-medium"
                        >
                            <input
                                v-model="form.home_show_categories"
                                type="checkbox"
                                class="h-4 w-4 rounded"
                            />
                            <span>Show Categories Strip</span>
                        </label>
                        <label
                            class="flex items-center gap-2 text-sm font-medium"
                        >
                            <input
                                v-model="form.home_show_crops"
                                type="checkbox"
                                class="h-4 w-4 rounded"
                            />
                            <span>Show Crops Section</span>
                        </label>
                    </div>
                </div>
            </div>

            <!-- Admin Sidebar Menu Style (Super Admin) -->
            <div
                class="rounded-3xl border border-[#e3ded2] bg-white p-6 shadow-xs dark:border-slate-800 dark:bg-slate-900"
            >
                <div class="mb-4 flex items-center gap-2.5">
                    <div
                        class="flex h-9 w-9 items-center justify-center rounded-xl bg-blue-50 text-blue-600 dark:bg-blue-950/60 dark:text-blue-300"
                    >
                        <LayoutGrid class="h-5 w-5" />
                    </div>
                    <div>
                        <h2 class="text-base font-bold">
                            Admin Sidebar Menu Style
                        </h2>
                        <p class="text-xs text-[#55665a] dark:text-slate-400">
                            Choose between the classic dark sidebar or the
                            modern light tree menu (Kroma style).
                        </p>
                    </div>
                </div>

                <div class="grid gap-4 sm:grid-cols-2">
                    <label
                        :class="[
                            'flex cursor-pointer items-start gap-3 rounded-2xl border p-4 transition',
                            form.admin_sidebar_style === 'classic'
                                ? 'border-[#0f3d2e] bg-[#f4f7f5] ring-2 ring-[#0f3d2e]/20 dark:border-emerald-500 dark:bg-emerald-950/30'
                                : 'border-[#e3ded2] hover:bg-[#faf8f4] dark:border-slate-800 dark:hover:bg-slate-800/50',
                        ]"
                    >
                        <input
                            v-model="form.admin_sidebar_style"
                            type="radio"
                            value="classic"
                            class="mt-1 h-4 w-4 accent-[#0f3d2e]"
                        />
                        <div>
                            <div class="text-sm font-bold">
                                Classic Dark Sidebar (Default)
                            </div>
                            <div
                                class="mt-0.5 text-xs text-[#55665a] dark:text-slate-400"
                            >
                                Deep forest/themed sidebar with golden active
                                icon badges and expandable modules.
                            </div>
                        </div>
                    </label>

                    <label
                        :class="[
                            'flex cursor-pointer items-start gap-3 rounded-2xl border p-4 transition',
                            form.admin_sidebar_style === 'kroma'
                                ? 'border-blue-600 bg-blue-50/60 ring-2 ring-blue-600/20 dark:border-blue-400 dark:bg-blue-950/30'
                                : 'border-[#e3ded2] hover:bg-[#faf8f4] dark:border-slate-800 dark:hover:bg-slate-800/50',
                        ]"
                    >
                        <input
                            v-model="form.admin_sidebar_style"
                            type="radio"
                            value="kroma"
                            class="mt-1 h-4 w-4 accent-blue-600"
                        />
                        <div>
                            <div class="text-sm font-bold">
                                Modern Light Tree (Kroma Style)
                            </div>
                            <div
                                class="mt-0.5 text-xs text-[#55665a] dark:text-slate-400"
                            >
                                Crisp white sidebar with outlined active pill,
                                vertical tree guide lines, and clean chevrons.
                            </div>
                        </div>
                    </label>
                </div>
            </div>

            <div class="flex flex-wrap items-center justify-end gap-3">
                <button
                    type="button"
                    title="Reset to Defaults"
                    :disabled="form.processing"
                    class="inline-flex items-center gap-1.5 rounded-xl border border-[#d6d0c4] px-4 py-2.5 text-sm font-semibold text-[#3c4b41] hover:bg-[#f4f7f5] disabled:opacity-50 dark:border-slate-700 dark:text-slate-200 dark:hover:bg-slate-800"
                    @click="resetDefaults"
                >
                    <RotateCcw class="h-4 w-4" />
                    <span>Reset to Defaults</span>
                </button>
                <button
                    type="submit"
                    :title="t('common.save')"
                    :disabled="form.processing"
                    class="inline-flex items-center gap-1.5 rounded-xl bg-[#0f3d2e] px-6 py-2.5 text-sm font-bold text-white hover:bg-[#14533c] disabled:opacity-50"
                >
                    <Save class="h-4 w-4" />
                    <span>{{
                        form.processing ? t('common.loading') : t('common.save')
                    }}</span>
                </button>
            </div>
        </form>
    </AdminLayout>
</template>
