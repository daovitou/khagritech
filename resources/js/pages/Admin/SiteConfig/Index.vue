<script setup lang="ts">
import { Head, router, useForm } from '@inertiajs/vue3';
import {
    ArrowDown,
    ArrowUp,
    Eye,
    EyeOff,
    Globe,
    Image as ImageIcon,
    LayoutTemplate,
    Menu as MenuIcon,
    Plus,
    RotateCcw,
    Save,
    SearchCheck,
    Trash2,
    Upload,
    X,
} from 'lucide-vue-next';
import { computed, ref } from 'vue';
import { useI18n } from '@/composables/useI18n';
import { usePermissions } from '@/composables/usePermissions';
import AdminLayout from '@/layouts/AdminLayout.vue';
import type {
    MediaAssetDto,
    SiteConfigDto,
    SiteMenuItemDto,
} from '@/types/domain';

const props = defineProps<{
    config: SiteConfigDto;
    defaults: SiteConfigDto;
    mediaAssets: MediaAssetDto[];
}>();

const { locale } = useI18n();
const { can } = usePermissions();

const activeTab = ref<'header' | 'menu' | 'footer' | 'seo'>('header');
const mediaModalTarget = ref<'logo' | 'og_image' | null>(null);
const logoPreviewUrl = ref<string | null>(props.config.logo_url ?? null);
const ogPreviewUrl = ref<string | null>(props.config.og_image_url ?? null);

const canUpdate = computed(() => can('settings.update'));

const form = useForm({
    _method: 'put' as const,
    site_name_en: props.config.site_name_en,
    site_name_km: props.config.site_name_km,
    site_tagline_en: props.config.site_tagline_en,
    site_tagline_km: props.config.site_tagline_km,
    logo_id: props.config.logo_id,
    logo: null as File | null,
    show_theme_toggle: props.config.show_theme_toggle,
    show_language_switcher: props.config.show_language_switcher,
    show_admin_button: props.config.show_admin_button,
    menu_items: props.config.menu_items.map((item) => ({ ...item })),
    footer_about_en: props.config.footer_about_en,
    footer_about_km: props.config.footer_about_km,
    footer_copyright_en: props.config.footer_copyright_en,
    footer_copyright_km: props.config.footer_copyright_km,
    contact_phone: props.config.contact_phone,
    contact_email: props.config.contact_email,
    contact_telegram: props.config.contact_telegram,
    contact_address_en: props.config.contact_address_en,
    contact_address_km: props.config.contact_address_km,
    working_hours_en: props.config.working_hours_en,
    working_hours_km: props.config.working_hours_km,
    meta_title_en: props.config.meta_title_en,
    meta_title_km: props.config.meta_title_km,
    meta_description_en: props.config.meta_description_en,
    meta_description_km: props.config.meta_description_km,
    meta_keywords_en: props.config.meta_keywords_en,
    meta_keywords_km: props.config.meta_keywords_km,
    og_image_id: props.config.og_image_id,
    og_image: null as File | null,
    robots_index: props.config.robots_index,
});

function submit(): void {
    form.post('/admin/site-config', {
        forceFormData: true,
        preserveScroll: true,
        onSuccess: () => {
            form.logo = null;
            form.og_image = null;
            logoPreviewUrl.value = props.config.logo_url ?? null;
            ogPreviewUrl.value = props.config.og_image_url ?? null;
        },
    });
}

function resetToDefaults(): void {
    router.post(
        '/admin/site-config/reset',
        {},
        {
            preserveScroll: true,
            onSuccess: () => {
                Object.assign(form, {
                    ...props.defaults,
                    _method: 'put',
                    logo: null,
                    og_image: null,
                    menu_items: props.defaults.menu_items.map((m) => ({
                        ...m,
                    })),
                });
                logoPreviewUrl.value = props.defaults.logo_url ?? null;
                ogPreviewUrl.value = props.defaults.og_image_url ?? null;
            },
        },
    );
}

function onLogoFileChange(event: Event): void {
    const input = event.target as HTMLInputElement;
    const file = input.files?.[0] ?? null;
    if (!file) {
        return;
    }
    form.logo = file;
    logoPreviewUrl.value = URL.createObjectURL(file);
}

function onOgFileChange(event: Event): void {
    const input = event.target as HTMLInputElement;
    const file = input.files?.[0] ?? null;
    if (!file) {
        return;
    }
    form.og_image = file;
    ogPreviewUrl.value = URL.createObjectURL(file);
}

function clearLogo(): void {
    form.logo = null;
    form.logo_id = null;
    logoPreviewUrl.value = null;
}

function clearOgImage(): void {
    form.og_image = null;
    form.og_image_id = null;
    ogPreviewUrl.value = null;
}

function pickMediaAsset(asset: MediaAssetDto): void {
    if (mediaModalTarget.value === 'logo') {
        form.logo = null;
        form.logo_id = asset.id;
        logoPreviewUrl.value = asset.url;
    } else if (mediaModalTarget.value === 'og_image') {
        form.og_image = null;
        form.og_image_id = asset.id;
        ogPreviewUrl.value = asset.url;
    }
    mediaModalTarget.value = null;
}

function addMenuItem(): void {
    const index = form.menu_items.length + 1;
    const nextItem: SiteMenuItemDto = {
        key: `custom_${index}`,
        label_en: 'New Link',
        label_km: 'តំណភ្ជាប់ថ្មី',
        href: '/products',
        visible: true,
    };
    form.menu_items.push(nextItem);
}

function removeMenuItem(index: number): void {
    form.menu_items.splice(index, 1);
}

function moveMenuItem(index: number, delta: number): void {
    const target = index + delta;
    if (target < 0 || target >= form.menu_items.length) {
        return;
    }
    const [item] = form.menu_items.splice(index, 1);
    form.menu_items.splice(target, 0, item);
}

const tabs = computed(() => [
    {
        id: 'header' as const,
        label: locale.value === 'km' ? 'ក្បាលទំព័រ & ម៉ាក' : 'Header & Brand',
        icon: LayoutTemplate,
    },
    {
        id: 'menu' as const,
        label: locale.value === 'km' ? 'ម៉ឺនុយរុករក' : 'Navigation Menu',
        icon: MenuIcon,
    },
    {
        id: 'footer' as const,
        label:
            locale.value === 'km'
                ? 'ជើងទំព័រ & ព័ត៌មានទំនាក់ទំនង'
                : 'Footer & Page Info',
        icon: Globe,
    },
    {
        id: 'seo' as const,
        label: locale.value === 'km' ? 'Page Meta & SEO' : 'Page Meta & SEO',
        icon: SearchCheck,
    },
]);
</script>

<template>
    <AdminLayout>
        <Head
            :title="
                locale === 'km'
                    ? 'គ្រប់គ្រងក្បាលទំព័រ ម៉ឺនុយ ជើងទំព័រ & SEO'
                    : 'Site Header, Menu, Footer & SEO'
            "
        />

        <div class="mx-auto max-w-6xl space-y-6">
            <!-- Page Header -->
            <div
                class="flex flex-wrap items-center justify-between gap-4 rounded-3xl border border-[#e3ded2] bg-white p-6 shadow-sm dark:border-[#1e3328] dark:bg-[#0f1f18]"
            >
                <div>
                    <h1
                        class="text-2xl font-bold text-[#162019] dark:text-[#e8efe9]"
                    >
                        {{
                            locale === 'km'
                                ? 'គ្រប់គ្រងក្បាលទំព័រ ម៉ឺនុយ ជើងទំព័រ & SEO'
                                : 'Site Header, Menu, Footer, Page Info & SEO'
                        }}
                    </h1>
                    <p class="mt-1 text-sm text-[#55665a] dark:text-[#8aa192]">
                        {{
                            locale === 'km'
                                ? 'កំណត់រចនាសម្ព័ន្ធម៉ាកយីហោ តំណម៉ឺនុយ ព័ត៌មានជើងទំព័រ ទំនាក់ទំនង និងទិន្នន័យ Meta លំនាំដើមសម្រាប់គេហទំព័រសាធារណៈ។'
                                : 'Manage global site branding, navigation menu items, footer content, contact page info, and default SEO meta tags.'
                        }}
                    </p>
                </div>

                <div v-if="canUpdate" class="flex flex-wrap items-center gap-3">
                    <button
                        type="button"
                        title="Reset all site configuration fields to defaults"
                        :disabled="form.processing"
                        class="inline-flex items-center gap-2 rounded-xl border border-[#e3ded2] bg-white px-4 py-2.5 text-sm font-semibold text-[#39483e] transition hover:bg-[#f2efe8] disabled:opacity-50 dark:border-[#1e3328] dark:bg-[#13261d] dark:text-[#cfe2d6] dark:hover:bg-[#193527]"
                        @click="resetToDefaults"
                    >
                        <RotateCcw class="h-4 w-4" />
                        <span>{{
                            locale === 'km' ? 'កំណត់ឡើងវិញ' : 'Reset Defaults'
                        }}</span>
                    </button>

                    <button
                        type="button"
                        title="Save site header, menu, footer, and SEO settings"
                        :disabled="form.processing"
                        class="inline-flex items-center gap-2 rounded-xl bg-[#0f3d2e] px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-[#15523e] disabled:opacity-50"
                        @click="submit"
                    >
                        <Save class="h-4 w-4" />
                        <span>{{
                            form.processing
                                ? locale === 'km'
                                    ? 'កំពុងរក្សាទុក...'
                                    : 'Saving...'
                                : locale === 'km'
                                  ? 'រក្សាទុកការកំណត់'
                                  : 'Save Configuration'
                        }}</span>
                    </button>
                </div>
            </div>

            <!-- Validation Error Summary -->
            <div
                v-if="Object.keys(form.errors).length > 0"
                class="rounded-2xl border border-red-300 bg-red-50 p-4 text-sm text-red-800 dark:border-red-900/50 dark:bg-red-950/40 dark:text-red-200"
            >
                <div class="font-bold">
                    {{
                        locale === 'km'
                            ? 'សូមពិនិត្យកំហុសខាងក្រោមមុនពេលរក្សាទុក៖'
                            : 'Please fix the following validation errors before saving:'
                    }}
                </div>
                <ul class="mt-2 list-disc space-y-1 pl-5 text-xs">
                    <li v-for="(msg, field) in form.errors" :key="field">
                        <span class="font-semibold">{{ field }}:</span>
                        {{ msg }}
                    </li>
                </ul>
            </div>

            <!-- Tabs -->
            <div class="flex flex-wrap gap-2">
                <button
                    v-for="tab in tabs"
                    :key="tab.id"
                    type="button"
                    :title="tab.label"
                    :class="[
                        'inline-flex items-center gap-2 rounded-2xl px-4 py-2.5 text-sm font-semibold transition',
                        activeTab === tab.id
                            ? 'bg-[#0f3d2e] text-white shadow-sm'
                            : 'border border-[#e3ded2] bg-white text-[#39483e] hover:bg-[#f2efe8] dark:border-[#1e3328] dark:bg-[#0f1f18] dark:text-[#cfe2d6] dark:hover:bg-[#14281e]',
                    ]"
                    @click="activeTab = tab.id"
                >
                    <component :is="tab.icon" class="h-4 w-4" />
                    <span>{{ tab.label }}</span>
                </button>
            </div>

            <!-- TAB 1: HEADER & BRAND -->
            <div
                v-show="activeTab === 'header'"
                class="space-y-6 rounded-3xl border border-[#e3ded2] bg-white p-6 shadow-sm dark:border-[#1e3328] dark:bg-[#0f1f18]"
            >
                <div class="grid gap-6 md:grid-cols-2">
                    <div>
                        <label
                            class="mb-1.5 block text-sm font-semibold text-[#162019] dark:text-[#e8efe9]"
                        >
                            Site Name (EN) *
                        </label>
                        <input
                            v-model="form.site_name_en"
                            type="text"
                            class="w-full rounded-xl border border-[#e3ded2] bg-[#FAF8F4] px-3.5 py-2.5 text-sm dark:border-[#1e3328] dark:bg-[#0b1510]"
                        />
                        <p
                            v-if="form.errors.site_name_en"
                            class="mt-1 text-xs text-red-600"
                        >
                            {{ form.errors.site_name_en }}
                        </p>
                    </div>

                    <div>
                        <label
                            class="mb-1.5 block text-sm font-semibold text-[#162019] dark:text-[#e8efe9]"
                        >
                            Site Name (KM) *
                        </label>
                        <input
                            v-model="form.site_name_km"
                            type="text"
                            class="w-full rounded-xl border border-[#e3ded2] bg-[#FAF8F4] px-3.5 py-2.5 text-sm dark:border-[#1e3328] dark:bg-[#0b1510]"
                        />
                        <p
                            v-if="form.errors.site_name_km"
                            class="mt-1 text-xs text-red-600"
                        >
                            {{ form.errors.site_name_km }}
                        </p>
                    </div>

                    <div>
                        <label
                            class="mb-1.5 block text-sm font-semibold text-[#162019] dark:text-[#e8efe9]"
                        >
                            Tagline (EN)
                        </label>
                        <input
                            v-model="form.site_tagline_en"
                            type="text"
                            class="w-full rounded-xl border border-[#e3ded2] bg-[#FAF8F4] px-3.5 py-2.5 text-sm dark:border-[#1e3328] dark:bg-[#0b1510]"
                        />
                    </div>

                    <div>
                        <label
                            class="mb-1.5 block text-sm font-semibold text-[#162019] dark:text-[#e8efe9]"
                        >
                            Tagline (KM)
                        </label>
                        <input
                            v-model="form.site_tagline_km"
                            type="text"
                            class="w-full rounded-xl border border-[#e3ded2] bg-[#FAF8F4] px-3.5 py-2.5 text-sm dark:border-[#1e3328] dark:bg-[#0b1510]"
                        />
                    </div>
                </div>

                <!-- Brand Logo -->
                <div
                    class="rounded-2xl border border-[#e3ded2] bg-[#FAF8F4] p-5 dark:border-[#1e3328] dark:bg-[#0b1510]"
                >
                    <h3
                        class="text-sm font-bold text-[#162019] dark:text-[#e8efe9]"
                    >
                        Brand Logo
                    </h3>
                    <p
                        class="mt-0.5 text-xs text-[#55665a] dark:text-[#8aa192]"
                    >
                        Shown in header and footer. Leave empty to use the
                        default Leaf emblem.
                    </p>

                    <div class="mt-4 flex flex-wrap items-center gap-4">
                        <div
                            class="flex h-16 w-16 items-center justify-center overflow-hidden rounded-2xl border border-[#e3ded2] bg-white dark:border-[#1e3328] dark:bg-[#0f1f18]"
                        >
                            <img
                                v-if="logoPreviewUrl"
                                :src="logoPreviewUrl"
                                alt="Site Logo"
                                class="h-full w-full object-contain p-1"
                            />
                            <ImageIcon v-else class="h-6 w-6 text-[#8aa192]" />
                        </div>

                        <label
                            title="Upload a new logo image"
                            class="inline-flex cursor-pointer items-center gap-2 rounded-xl border border-[#e3ded2] bg-white px-4 py-2 text-xs font-semibold text-[#162019] transition hover:bg-[#f2efe8] dark:border-[#1e3328] dark:bg-[#13261d] dark:text-[#e8efe9]"
                        >
                            <Upload class="h-4 w-4" />
                            <span>Upload Logo</span>
                            <input
                                type="file"
                                accept="image/png,image/jpeg,image/webp"
                                class="hidden"
                                @change="onLogoFileChange"
                            />
                        </label>

                        <button
                            type="button"
                            title="Choose logo from Media Library"
                            class="inline-flex items-center gap-2 rounded-xl border border-[#e3ded2] bg-white px-4 py-2 text-xs font-semibold text-[#162019] transition hover:bg-[#f2efe8] dark:border-[#1e3328] dark:bg-[#13261d] dark:text-[#e8efe9]"
                            @click="mediaModalTarget = 'logo'"
                        >
                            <ImageIcon class="h-4 w-4" />
                            <span>Choose from Media</span>
                        </button>

                        <button
                            v-if="logoPreviewUrl"
                            type="button"
                            title="Remove custom logo"
                            class="inline-flex items-center gap-1.5 rounded-xl border border-red-200 bg-red-50 px-3 py-2 text-xs font-semibold text-red-700 transition hover:bg-red-100"
                            @click="clearLogo"
                        >
                            <X class="h-3.5 w-3.5" />
                            <span>Remove</span>
                        </button>
                    </div>
                </div>

                <!-- Header Visibility Toggles -->
                <div class="grid gap-4 sm:grid-cols-3">
                    <label
                        class="flex cursor-pointer items-center justify-between rounded-2xl border border-[#e3ded2] p-4 dark:border-[#1e3328]"
                    >
                        <span class="text-sm font-medium"
                            >Show Language Switcher</span
                        >
                        <input
                            v-model="form.show_language_switcher"
                            type="checkbox"
                            class="h-4 w-4 accent-[#0f3d2e]"
                        />
                    </label>

                    <label
                        class="flex cursor-pointer items-center justify-between rounded-2xl border border-[#e3ded2] p-4 dark:border-[#1e3328]"
                    >
                        <span class="text-sm font-medium"
                            >Show Theme Toggle</span
                        >
                        <input
                            v-model="form.show_theme_toggle"
                            type="checkbox"
                            class="h-4 w-4 accent-[#0f3d2e]"
                        />
                    </label>

                    <label
                        class="flex cursor-pointer items-center justify-between rounded-2xl border border-[#e3ded2] p-4 dark:border-[#1e3328]"
                    >
                        <span class="text-sm font-medium"
                            >Show Admin / Login Button</span
                        >
                        <input
                            v-model="form.show_admin_button"
                            type="checkbox"
                            class="h-4 w-4 accent-[#0f3d2e]"
                        />
                    </label>
                </div>
            </div>

            <!-- TAB 2: NAVIGATION MENU -->
            <div
                v-show="activeTab === 'menu'"
                class="space-y-4 rounded-3xl border border-[#e3ded2] bg-white p-6 shadow-sm dark:border-[#1e3328] dark:bg-[#0f1f18]"
            >
                <div class="flex items-center justify-between">
                    <div>
                        <h2
                            class="text-lg font-bold text-[#162019] dark:text-[#e8efe9]"
                        >
                            Header & Footer Navigation Links
                        </h2>
                        <p class="text-xs text-[#55665a] dark:text-[#8aa192]">
                            Use relative paths like <code>/products</code> or
                            full URLs. Locale prefix (e.g. <code>/km</code> or
                            <code>/en</code>) is added automatically for
                            internal paths.
                        </p>
                    </div>
                    <button
                        type="button"
                        title="Add a new menu item"
                        class="inline-flex items-center gap-1.5 rounded-xl bg-[#0f3d2e] px-3.5 py-2 text-xs font-semibold text-white transition hover:bg-[#15523e]"
                        @click="addMenuItem"
                    >
                        <Plus class="h-4 w-4" />
                        <span>Add Link</span>
                    </button>
                </div>

                <div class="space-y-3">
                    <div
                        v-for="(item, idx) in form.menu_items"
                        :key="`${item.key}-${idx}`"
                        class="grid items-center gap-3 rounded-2xl border border-[#e3ded2] bg-[#FAF8F4] p-4 md:grid-cols-12 dark:border-[#1e3328] dark:bg-[#0b1510]"
                    >
                        <div class="md:col-span-2">
                            <label class="mb-1 block text-[11px] font-semibold"
                                >Key</label
                            >
                            <input
                                v-model="item.key"
                                type="text"
                                class="w-full rounded-lg border border-[#e3ded2] bg-white px-2.5 py-1.5 text-xs dark:border-[#1e3328] dark:bg-[#0f1f18]"
                            />
                        </div>
                        <div class="md:col-span-3">
                            <label class="mb-1 block text-[11px] font-semibold"
                                >Label (EN)</label
                            >
                            <input
                                v-model="item.label_en"
                                type="text"
                                class="w-full rounded-lg border border-[#e3ded2] bg-white px-2.5 py-1.5 text-xs dark:border-[#1e3328] dark:bg-[#0f1f18]"
                            />
                        </div>
                        <div class="md:col-span-3">
                            <label class="mb-1 block text-[11px] font-semibold"
                                >Label (KM)</label
                            >
                            <input
                                v-model="item.label_km"
                                type="text"
                                class="w-full rounded-lg border border-[#e3ded2] bg-white px-2.5 py-1.5 text-xs dark:border-[#1e3328] dark:bg-[#0f1f18]"
                            />
                        </div>
                        <div class="md:col-span-2">
                            <label class="mb-1 block text-[11px] font-semibold"
                                >Path / URL</label
                            >
                            <input
                                v-model="item.href"
                                type="text"
                                placeholder="/products"
                                class="w-full rounded-lg border border-[#e3ded2] bg-white px-2.5 py-1.5 text-xs dark:border-[#1e3328] dark:bg-[#0f1f18]"
                            />
                        </div>
                        <div
                            class="flex items-center justify-end gap-1.5 pt-4 md:col-span-2 md:pt-0"
                        >
                            <button
                                type="button"
                                :title="
                                    item.visible
                                        ? 'Visible (click to hide)'
                                        : 'Hidden (click to show)'
                                "
                                :class="[
                                    'rounded-lg p-2 transition',
                                    item.visible
                                        ? 'bg-emerald-100 text-emerald-800 dark:bg-emerald-950/50 dark:text-emerald-300'
                                        : 'bg-gray-200 text-gray-500 dark:bg-gray-800',
                                ]"
                                @click="item.visible = !item.visible"
                            >
                                <Eye v-if="item.visible" class="h-4 w-4" />
                                <EyeOff v-else class="h-4 w-4" />
                            </button>
                            <button
                                type="button"
                                title="Move up"
                                :disabled="idx === 0"
                                class="rounded-lg border border-[#e3ded2] bg-white p-2 text-[#39483e] disabled:opacity-40 dark:border-[#1e3328] dark:bg-[#0f1f18] dark:text-[#cfe2d6]"
                                @click="moveMenuItem(idx, -1)"
                            >
                                <ArrowUp class="h-4 w-4" />
                            </button>
                            <button
                                type="button"
                                title="Move down"
                                :disabled="idx === form.menu_items.length - 1"
                                class="rounded-lg border border-[#e3ded2] bg-white p-2 text-[#39483e] disabled:opacity-40 dark:border-[#1e3328] dark:bg-[#0f1f18] dark:text-[#cfe2d6]"
                                @click="moveMenuItem(idx, 1)"
                            >
                                <ArrowDown class="h-4 w-4" />
                            </button>
                            <button
                                type="button"
                                title="Remove link"
                                class="rounded-lg border border-red-200 bg-red-50 p-2 text-red-600 hover:bg-red-100"
                                @click="removeMenuItem(idx)"
                            >
                                <Trash2 class="h-4 w-4" />
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- TAB 3: FOOTER & PAGE INFO -->
            <div
                v-show="activeTab === 'footer'"
                class="space-y-6 rounded-3xl border border-[#e3ded2] bg-white p-6 shadow-sm dark:border-[#1e3328] dark:bg-[#0f1f18]"
            >
                <div class="grid gap-6 md:grid-cols-2">
                    <div>
                        <label class="mb-1.5 block text-sm font-semibold"
                            >Footer About Description (EN)</label
                        >
                        <textarea
                            v-model="form.footer_about_en"
                            rows="3"
                            class="w-full rounded-xl border border-[#e3ded2] bg-[#FAF8F4] px-3.5 py-2.5 text-sm dark:border-[#1e3328] dark:bg-[#0b1510]"
                        />
                    </div>
                    <div>
                        <label class="mb-1.5 block text-sm font-semibold"
                            >Footer About Description (KM)</label
                        >
                        <textarea
                            v-model="form.footer_about_km"
                            rows="3"
                            class="w-full rounded-xl border border-[#e3ded2] bg-[#FAF8F4] px-3.5 py-2.5 text-sm dark:border-[#1e3328] dark:bg-[#0b1510]"
                        />
                    </div>

                    <div>
                        <label class="mb-1.5 block text-sm font-semibold"
                            >Footer Copyright (EN)</label
                        >
                        <input
                            v-model="form.footer_copyright_en"
                            type="text"
                            class="w-full rounded-xl border border-[#e3ded2] bg-[#FAF8F4] px-3.5 py-2.5 text-sm dark:border-[#1e3328] dark:bg-[#0b1510]"
                        />
                    </div>
                    <div>
                        <label class="mb-1.5 block text-sm font-semibold"
                            >Footer Copyright (KM)</label
                        >
                        <input
                            v-model="form.footer_copyright_km"
                            type="text"
                            class="w-full rounded-xl border border-[#e3ded2] bg-[#FAF8F4] px-3.5 py-2.5 text-sm dark:border-[#1e3328] dark:bg-[#0b1510]"
                        />
                    </div>
                </div>

                <hr class="border-[#e3ded2] dark:border-[#1e3328]" />

                <h3 class="text-base font-bold">Global Page & Contact Info</h3>

                <div class="grid gap-6 md:grid-cols-3">
                    <div>
                        <label class="mb-1.5 block text-sm font-semibold"
                            >Contact Phone</label
                        >
                        <input
                            v-model="form.contact_phone"
                            type="text"
                            class="w-full rounded-xl border border-[#e3ded2] bg-[#FAF8F4] px-3.5 py-2.5 text-sm dark:border-[#1e3328] dark:bg-[#0b1510]"
                        />
                    </div>
                    <div>
                        <label class="mb-1.5 block text-sm font-semibold"
                            >Contact Email</label
                        >
                        <input
                            v-model="form.contact_email"
                            type="email"
                            class="w-full rounded-xl border border-[#e3ded2] bg-[#FAF8F4] px-3.5 py-2.5 text-sm dark:border-[#1e3328] dark:bg-[#0b1510]"
                        />
                    </div>
                    <div>
                        <label class="mb-1.5 block text-sm font-semibold"
                            >Telegram Handle</label
                        >
                        <input
                            v-model="form.contact_telegram"
                            type="text"
                            placeholder="@bongdinagro_hq"
                            class="w-full rounded-xl border border-[#e3ded2] bg-[#FAF8F4] px-3.5 py-2.5 text-sm dark:border-[#1e3328] dark:bg-[#0b1510]"
                        />
                    </div>
                </div>

                <div class="grid gap-6 md:grid-cols-2">
                    <div>
                        <label class="mb-1.5 block text-sm font-semibold"
                            >Office Address (EN)</label
                        >
                        <input
                            v-model="form.contact_address_en"
                            type="text"
                            class="w-full rounded-xl border border-[#e3ded2] bg-[#FAF8F4] px-3.5 py-2.5 text-sm dark:border-[#1e3328] dark:bg-[#0b1510]"
                        />
                    </div>
                    <div>
                        <label class="mb-1.5 block text-sm font-semibold"
                            >Office Address (KM)</label
                        >
                        <input
                            v-model="form.contact_address_km"
                            type="text"
                            class="w-full rounded-xl border border-[#e3ded2] bg-[#FAF8F4] px-3.5 py-2.5 text-sm dark:border-[#1e3328] dark:bg-[#0b1510]"
                        />
                    </div>
                    <div>
                        <label class="mb-1.5 block text-sm font-semibold"
                            >Working Hours (EN)</label
                        >
                        <input
                            v-model="form.working_hours_en"
                            type="text"
                            class="w-full rounded-xl border border-[#e3ded2] bg-[#FAF8F4] px-3.5 py-2.5 text-sm dark:border-[#1e3328] dark:bg-[#0b1510]"
                        />
                    </div>
                    <div>
                        <label class="mb-1.5 block text-sm font-semibold"
                            >Working Hours (KM)</label
                        >
                        <input
                            v-model="form.working_hours_km"
                            type="text"
                            class="w-full rounded-xl border border-[#e3ded2] bg-[#FAF8F4] px-3.5 py-2.5 text-sm dark:border-[#1e3328] dark:bg-[#0b1510]"
                        />
                    </div>
                </div>
            </div>

            <!-- TAB 4: PAGE META & SEO -->
            <div
                v-show="activeTab === 'seo'"
                class="space-y-6 rounded-3xl border border-[#e3ded2] bg-white p-6 shadow-sm dark:border-[#1e3328] dark:bg-[#0f1f18]"
            >
                <div class="grid gap-6 md:grid-cols-2">
                    <div>
                        <label class="mb-1.5 block text-sm font-semibold"
                            >Default Meta Title (EN)</label
                        >
                        <input
                            v-model="form.meta_title_en"
                            type="text"
                            class="w-full rounded-xl border border-[#e3ded2] bg-[#FAF8F4] px-3.5 py-2.5 text-sm dark:border-[#1e3328] dark:bg-[#0b1510]"
                        />
                    </div>
                    <div>
                        <label class="mb-1.5 block text-sm font-semibold"
                            >Default Meta Title (KM)</label
                        >
                        <input
                            v-model="form.meta_title_km"
                            type="text"
                            class="w-full rounded-xl border border-[#e3ded2] bg-[#FAF8F4] px-3.5 py-2.5 text-sm dark:border-[#1e3328] dark:bg-[#0b1510]"
                        />
                    </div>
                    <div>
                        <label class="mb-1.5 block text-sm font-semibold"
                            >Default Meta Description (EN)</label
                        >
                        <textarea
                            v-model="form.meta_description_en"
                            rows="3"
                            class="w-full rounded-xl border border-[#e3ded2] bg-[#FAF8F4] px-3.5 py-2.5 text-sm dark:border-[#1e3328] dark:bg-[#0b1510]"
                        />
                    </div>
                    <div>
                        <label class="mb-1.5 block text-sm font-semibold"
                            >Default Meta Description (KM)</label
                        >
                        <textarea
                            v-model="form.meta_description_km"
                            rows="3"
                            class="w-full rounded-xl border border-[#e3ded2] bg-[#FAF8F4] px-3.5 py-2.5 text-sm dark:border-[#1e3328] dark:bg-[#0b1510]"
                        />
                    </div>
                    <div>
                        <label class="mb-1.5 block text-sm font-semibold"
                            >Meta Keywords (EN)</label
                        >
                        <input
                            v-model="form.meta_keywords_en"
                            type="text"
                            placeholder="fertilizer, NPK, Cambodia, crop nutrition"
                            class="w-full rounded-xl border border-[#e3ded2] bg-[#FAF8F4] px-3.5 py-2.5 text-sm dark:border-[#1e3328] dark:bg-[#0b1510]"
                        />
                    </div>
                    <div>
                        <label class="mb-1.5 block text-sm font-semibold"
                            >Meta Keywords (KM)</label
                        >
                        <input
                            v-model="form.meta_keywords_km"
                            type="text"
                            class="w-full rounded-xl border border-[#e3ded2] bg-[#FAF8F4] px-3.5 py-2.5 text-sm dark:border-[#1e3328] dark:bg-[#0b1510]"
                        />
                    </div>
                </div>

                <!-- OG Image -->
                <div
                    class="rounded-2xl border border-[#e3ded2] bg-[#FAF8F4] p-5 dark:border-[#1e3328] dark:bg-[#0b1510]"
                >
                    <h3 class="text-sm font-bold">
                        Default Open Graph (OG) Share Image
                    </h3>
                    <p
                        class="mt-0.5 text-xs text-[#55665a] dark:text-[#8aa192]"
                    >
                        Recommended 1200x630px for Facebook, Telegram, and
                        search previews.
                    </p>
                    <div class="mt-4 flex flex-wrap items-center gap-4">
                        <div
                            class="flex h-20 w-32 items-center justify-center overflow-hidden rounded-xl border border-[#e3ded2] bg-white dark:border-[#1e3328] dark:bg-[#0f1f18]"
                        >
                            <img
                                v-if="ogPreviewUrl"
                                :src="ogPreviewUrl"
                                alt="OG Share Image"
                                class="h-full w-full object-cover"
                            />
                            <ImageIcon v-else class="h-6 w-6 text-[#8aa192]" />
                        </div>

                        <label
                            title="Upload OG share image"
                            class="inline-flex cursor-pointer items-center gap-2 rounded-xl border border-[#e3ded2] bg-white px-4 py-2 text-xs font-semibold text-[#162019] transition hover:bg-[#f2efe8] dark:border-[#1e3328] dark:bg-[#13261d] dark:text-[#e8efe9]"
                        >
                            <Upload class="h-4 w-4" />
                            <span>Upload OG Image</span>
                            <input
                                type="file"
                                accept="image/png,image/jpeg,image/webp"
                                class="hidden"
                                @change="onOgFileChange"
                            />
                        </label>

                        <button
                            type="button"
                            title="Choose OG image from Media Library"
                            class="inline-flex items-center gap-2 rounded-xl border border-[#e3ded2] bg-white px-4 py-2 text-xs font-semibold text-[#162019] transition hover:bg-[#f2efe8] dark:border-[#1e3328] dark:bg-[#13261d] dark:text-[#e8efe9]"
                            @click="mediaModalTarget = 'og_image'"
                        >
                            <ImageIcon class="h-4 w-4" />
                            <span>Choose from Media</span>
                        </button>

                        <button
                            v-if="ogPreviewUrl"
                            type="button"
                            title="Remove OG image"
                            class="inline-flex items-center gap-1.5 rounded-xl border border-red-200 bg-red-50 px-3 py-2 text-xs font-semibold text-red-700 transition hover:bg-red-100"
                            @click="clearOgImage"
                        >
                            <X class="h-3.5 w-3.5" />
                            <span>Remove</span>
                        </button>
                    </div>
                </div>

                <label
                    class="flex cursor-pointer items-center justify-between rounded-2xl border border-[#e3ded2] p-4 dark:border-[#1e3328]"
                >
                    <div>
                        <div class="text-sm font-semibold">
                            Allow Search Engine Indexing (robots: index, follow)
                        </div>
                        <div class="text-xs text-[#55665a] dark:text-[#8aa192]">
                            Turn off to add noindex, nofollow meta tag on public
                            pages.
                        </div>
                    </div>
                    <input
                        v-model="form.robots_index"
                        type="checkbox"
                        class="h-4 w-4 accent-[#0f3d2e]"
                    />
                </label>
            </div>
        </div>

        <!-- Media Library Picker Modal -->
        <div
            v-if="mediaModalTarget"
            class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4 backdrop-blur-xs"
        >
            <div
                class="flex max-h-[85vh] w-full max-w-3xl flex-col overflow-hidden rounded-3xl border border-[#e3ded2] bg-white shadow-xl dark:border-[#1e3328] dark:bg-[#0f1f18]"
            >
                <div
                    class="flex items-center justify-between border-b border-[#e3ded2] px-6 py-4 dark:border-[#1e3328]"
                >
                    <h3 class="text-base font-bold">
                        Select Image from Media Library
                    </h3>
                    <button
                        type="button"
                        title="Close media picker"
                        class="rounded-lg p-1.5 text-[#55665a] hover:bg-[#f2efe8]"
                        @click="mediaModalTarget = null"
                    >
                        <X class="h-5 w-5" />
                    </button>
                </div>

                <div
                    class="grid grid-cols-3 gap-3 overflow-y-auto p-6 sm:grid-cols-4 md:grid-cols-5"
                >
                    <button
                        v-for="asset in mediaAssets"
                        :key="asset.id"
                        type="button"
                        :title="asset.original_name"
                        class="group overflow-hidden rounded-2xl border border-[#e3ded2] bg-[#FAF8F4] text-left transition hover:border-[#0f3d2e] dark:border-[#1e3328] dark:bg-[#0b1510]"
                        @click="pickMediaAsset(asset)"
                    >
                        <img
                            :src="asset.url"
                            :alt="asset.original_name"
                            class="h-24 w-full object-cover transition group-hover:scale-105"
                        />
                        <div class="truncate px-2 py-1 text-[11px]">
                            {{ asset.original_name }}
                        </div>
                    </button>
                </div>
            </div>
        </div>
    </AdminLayout>
</template>
