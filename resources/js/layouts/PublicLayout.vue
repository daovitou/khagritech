<script setup lang="ts">
import { Head, Link, usePage } from '@inertiajs/vue3';
import {
    ArrowUp,
    ChevronDown,
    ChevronRight,
    Clock,
    ExternalLink,
    Leaf,
    Mail,
    MapPin,
    Menu,
    Moon,
    Phone,
    ShieldCheck,
    Sun,
    X,
} from 'lucide-vue-next';
import { computed, onBeforeUnmount, onMounted, reactive, ref } from 'vue';
import LocaleFlag from '@/components/LocaleFlag.vue';
import SocialIcon from '@/components/SocialIcon.vue';
import { useI18n } from '@/composables/useI18n';
import { useTheme } from '@/composables/useTheme';
import type { Auth, SiteConfigDto, SocialLinkDto } from '@/types';

type NavChild = {
    label: string;
    href: string;
    children?: NavChild[];
};

type NavItem = {
    key: string;
    label: string;
    href: string;
    children?: NavChild[];
};

const page = usePage<{
    auth: Auth;
    flash?: { success?: string | null; error?: string | null };
    socialLinks?: SocialLinkDto[];
    siteConfig?: SiteConfigDto;
    navMenu?: {
        categories: Array<{ id: string; name: string; slug: string }>;
        crops: Array<{ id: string; name: string; slug: string }>;
    };
}>();

const { t, isKm, locale, alternateUrls } = useI18n();
const { isDark, toggleTheme } = useTheme();
const mobileOpen = ref(false);
const openDesktopMenu = ref<string | null>(null);
const openSubMenu = ref<string | null>(null);
const mobileExpanded = reactive<Record<string, boolean>>({});
const showBackToTop = ref(false);

function handleScroll(): void {
    showBackToTop.value = window.scrollY > 320;
}

function scrollToTop(): void {
    window.scrollTo({ top: 0, behavior: 'smooth' });
}

onMounted(() => {
    window.addEventListener('scroll', handleScroll, { passive: true });
    handleScroll();
});

onBeforeUnmount(() => {
    window.removeEventListener('scroll', handleScroll);
});

const siteConfig = computed(() => page.props.siteConfig);

const siteName = computed(() => {
    const cfg = siteConfig.value;
    if (!cfg) {
        return t('app.name');
    }
    return isKm.value
        ? cfg.site_name_km || cfg.site_name_en || t('app.name')
        : cfg.site_name_en || cfg.site_name_km || t('app.name');
});

const siteTagline = computed(() => {
    const cfg = siteConfig.value;
    if (!cfg) {
        return t('app.tagline');
    }
    return isKm.value
        ? cfg.site_tagline_km || cfg.site_tagline_en || t('app.tagline')
        : cfg.site_tagline_en || cfg.site_tagline_km || t('app.tagline');
});

const footerAbout = computed(() => {
    const cfg = siteConfig.value;
    if (!cfg) {
        return t('hero.subtitle');
    }
    return isKm.value
        ? cfg.footer_about_km || cfg.footer_about_en || t('hero.subtitle')
        : cfg.footer_about_en || cfg.footer_about_km || t('hero.subtitle');
});

const footerCopyright = computed(() => {
    const cfg = siteConfig.value;
    if (!cfg) {
        return '';
    }
    return isKm.value
        ? cfg.footer_copyright_km || cfg.footer_copyright_en || ''
        : cfg.footer_copyright_en || cfg.footer_copyright_km || '';
});

const contactPhone = computed(
    () => siteConfig.value?.contact_phone || '+855 23 900 111',
);
const contactEmail = computed(() => siteConfig.value?.contact_email || '');
const contactTelegram = computed(
    () => siteConfig.value?.contact_telegram || '@bongdinagro_hq',
);
const contactAddress = computed(() => {
    const cfg = siteConfig.value;
    if (!cfg) {
        return '';
    }
    return isKm.value
        ? cfg.contact_address_km || cfg.contact_address_en || ''
        : cfg.contact_address_en || cfg.contact_address_km || '';
});
const workingHours = computed(() => {
    const cfg = siteConfig.value;
    if (!cfg) {
        return '';
    }
    return isKm.value
        ? cfg.working_hours_km || cfg.working_hours_en || ''
        : cfg.working_hours_en || cfg.working_hours_km || '';
});

const defaultMetaTitle = computed(() => {
    const cfg = siteConfig.value;
    if (!cfg) {
        return siteName.value;
    }
    return isKm.value
        ? cfg.meta_title_km || cfg.meta_title_en || siteName.value
        : cfg.meta_title_en || cfg.meta_title_km || siteName.value;
});

const defaultMetaDescription = computed(() => {
    const cfg = siteConfig.value;
    if (!cfg) {
        return siteTagline.value;
    }
    return isKm.value
        ? cfg.meta_description_km ||
              cfg.meta_description_en ||
              siteTagline.value
        : cfg.meta_description_en ||
              cfg.meta_description_km ||
              siteTagline.value;
});

const defaultMetaKeywords = computed(() => {
    const cfg = siteConfig.value;
    if (!cfg) {
        return '';
    }
    return isKm.value
        ? cfg.meta_keywords_km || cfg.meta_keywords_en || ''
        : cfg.meta_keywords_en || cfg.meta_keywords_km || '';
});

const robotsMeta = computed(() =>
    siteConfig.value?.robots_index === false
        ? 'noindex, nofollow'
        : 'index, follow',
);

function resolveLocalizedHref(rawHref: string, loc: string): string {
    if (rawHref.startsWith('http://') || rawHref.startsWith('https://')) {
        return rawHref;
    }
    if (rawHref === '/' || rawHref === '') {
        return `/${loc}`;
    }
    return `/${loc}${rawHref.startsWith('/') ? rawHref : `/${rawHref}`}`;
}

const navItems = computed<NavItem[]>(() => {
    const loc = locale.value;
    const categories = page.props.navMenu?.categories ?? [];
    const crops = page.props.navMenu?.crops ?? [];

    const defaultChildrenByKey: Record<string, NavChild[]> = {
        about: [
            { label: t('nav.company_overview'), href: `/${loc}/about` },
            { label: t('nav.privacy'), href: `/${loc}/privacy` },
            { label: t('nav.terms'), href: `/${loc}/terms` },
        ],
        products: [
            { label: t('nav.all_products'), href: `/${loc}/products` },
            {
                label: t('nav.by_category'),
                href: `/${loc}/products`,
                children: categories.map((cat) => ({
                    label: cat.name,
                    href: `/${loc}/products?category=${cat.slug}`,
                })),
            },
            {
                label: t('nav.by_crop'),
                href: `/${loc}/products`,
                children: crops.map((crop) => ({
                    label: crop.name,
                    href: `/${loc}/products?crop=${crop.slug}`,
                })),
            },
        ],
        news: [
            { label: t('nav.all_news'), href: `/${loc}/news` },
            { label: t('nav.news_company'), href: `/${loc}/news?type=news` },
            {
                label: t('nav.news_tips'),
                href: `/${loc}/news?type=agronomy_tip`,
            },
            {
                label: t('nav.news_visits'),
                href: `/${loc}/news?type=field_visit`,
            },
        ],
        contact: [
            { label: t('nav.inquiry_general'), href: `/${loc}/contact` },
            {
                label: t('nav.inquiry_quote'),
                href: `/${loc}/contact?type=quotation`,
            },
            {
                label: t('nav.inquiry_dealer'),
                href: `/${loc}/contact?type=dealership`,
            },
        ],
    };

    const configuredMenu = siteConfig.value?.menu_items;
    if (configuredMenu && configuredMenu.length > 0) {
        return configuredMenu
            .filter((item) => item.visible !== false)
            .map((item) => ({
                key: item.key,
                label: isKm.value
                    ? item.label_km || item.label_en
                    : item.label_en || item.label_km,
                href: resolveLocalizedHref(item.href, loc),
                children: defaultChildrenByKey[item.key],
            }));
    }

    return [
        { key: 'home', label: t('nav.home'), href: `/${loc}` },
        {
            key: 'about',
            label: t('nav.about'),
            href: `/${loc}/about`,
            children: defaultChildrenByKey.about,
        },
        {
            key: 'products',
            label: t('nav.products'),
            href: `/${loc}/products`,
            children: defaultChildrenByKey.products,
        },
        {
            key: 'news',
            label: t('nav.news'),
            href: `/${loc}/news`,
            children: defaultChildrenByKey.news,
        },
        {
            key: 'case_studies',
            label: t('nav.case_studies'),
            href: `/${loc}/case-studies`,
        },
        { key: 'dealers', label: t('nav.dealers'), href: `/${loc}/dealers` },
        {
            key: 'contact',
            label: t('nav.contact'),
            href: `/${loc}/contact`,
            children: defaultChildrenByKey.contact,
        },
    ];
});

const switchKmUrl = computed(() => alternateUrls.value?.km ?? '/km');
const switchEnUrl = computed(() => alternateUrls.value?.en ?? '/en');
const user = computed(() => page.props.auth?.user);

function isItemActive(href: string): boolean {
    return (
        page.url === href ||
        (href !== `/${locale.value}` && page.url.startsWith(href))
    );
}

function toggleMobileSection(key: string) {
    mobileExpanded[key] = !mobileExpanded[key];
}

function closeMenus() {
    openDesktopMenu.value = null;
    openSubMenu.value = null;
    mobileOpen.value = false;
}
</script>

<template>
    <div
        class="flex min-h-screen flex-col bg-[var(--theme-bg,#FAF8F4)] text-[var(--theme-text,#162019)] transition-colors duration-200 dark:bg-[var(--theme-dark-bg,#0b1510)] dark:text-[#e8efe9]"
    >
        <Head :title="defaultMetaTitle">
            <meta
                head-key="description"
                name="description"
                :content="defaultMetaDescription"
            />
            <meta
                v-if="defaultMetaKeywords"
                head-key="keywords"
                name="keywords"
                :content="defaultMetaKeywords"
            />
            <meta head-key="robots" name="robots" :content="robotsMeta" />
            <meta
                head-key="og:title"
                property="og:title"
                :content="defaultMetaTitle"
            />
            <meta
                head-key="og:description"
                property="og:description"
                :content="defaultMetaDescription"
            />
            <meta
                v-if="siteConfig?.og_image_url"
                head-key="og:image"
                property="og:image"
                :content="siteConfig.og_image_url"
            />
        </Head>

        <header
            class="sticky top-0 z-40 border-b border-[var(--theme-border,#e3ded2)]/80 bg-[var(--theme-surface,#FAF8F4)]/95 backdrop-blur-md dark:border-[var(--theme-dark-border,#1e3328)] dark:bg-[var(--theme-dark-surface,#0b1510)]/90"
        >
            <div
                class="mx-auto flex max-w-7xl items-center justify-between gap-4 px-4 py-3.5 sm:px-6 lg:px-8"
            >
                <Link
                    :href="`/${locale}`"
                    class="flex shrink-0 items-center gap-3"
                >
                    <div
                        class="flex h-10 w-10 items-center justify-center overflow-hidden rounded-2xl bg-gradient-to-br from-[#0f3d2e] to-[#1b6b4d] text-white shadow-sm"
                    >
                        <img
                            v-if="siteConfig?.logo_url"
                            :src="siteConfig.logo_url"
                            :alt="siteName"
                            class="h-full w-full bg-white object-contain p-1"
                        />
                        <Leaf v-else class="h-5 w-5" />
                    </div>
                    <div class="min-w-0">
                        <div
                            class="text-base font-bold tracking-tight whitespace-nowrap text-[var(--theme-primary,#0f3d2e)] dark:text-white"
                        >
                            {{ siteName }}
                        </div>
                        <div
                            class="hidden truncate text-[11px] font-medium text-[#55665a] xl:block dark:text-[#8aa192]"
                        >
                            {{ siteTagline }}
                        </div>
                    </div>
                </Link>

                <!-- Desktop Multi-Level Navigation -->
                <nav class="hidden items-center gap-1 lg:flex">
                    <div
                        v-for="item in navItems"
                        :key="item.key"
                        class="relative"
                        @mouseenter="
                            item.children?.length
                                ? (openDesktopMenu = item.key)
                                : (openDesktopMenu = null)
                        "
                        @mouseleave="
                            openDesktopMenu = null;
                            openSubMenu = null;
                        "
                    >
                        <div class="flex items-center">
                            <Link
                                :href="item.href"
                                prefetch
                                :class="[
                                    'inline-flex items-center gap-1 rounded-xl px-3 py-2 text-sm font-semibold whitespace-nowrap transition',
                                    isItemActive(item.href)
                                        ? 'bg-[color-mix(in_srgb,var(--theme-primary,#0f3d2e)_12%,transparent)] text-[var(--theme-primary,#0f3d2e)] dark:bg-white/12 dark:text-white'
                                        : 'text-[#39483e] hover:bg-black/5 hover:text-[var(--theme-primary,#0f3d2e)] dark:text-[#b6c7bc] dark:hover:bg-white/8 dark:hover:text-white',
                                ]"
                                @click="closeMenus"
                            >
                                <span>{{ item.label }}</span>
                                <ChevronDown
                                    v-if="item.children?.length"
                                    :class="[
                                        'h-3.5 w-3.5 transition-transform duration-150',
                                        openDesktopMenu === item.key
                                            ? 'rotate-180'
                                            : '',
                                    ]"
                                />
                            </Link>
                        </div>

                        <!-- Level 2 Dropdown -->
                        <Transition name="fade-slide">
                            <div
                                v-if="
                                    item.children?.length &&
                                    openDesktopMenu === item.key
                                "
                                class="absolute top-full left-0 z-50 min-w-56 pt-1.5"
                            >
                                <div
                                    class="rounded-2xl border border-[#e3ded2] bg-white p-1.5 shadow-xl dark:border-[#21382c] dark:bg-[#112119]"
                                >
                                    <div
                                        v-for="child in item.children"
                                        :key="child.label"
                                        class="relative"
                                        @mouseenter="
                                            openSubMenu = child.children?.length
                                                ? child.label
                                                : null
                                        "
                                    >
                                        <Link
                                            :href="child.href"
                                            class="flex items-center justify-between gap-3 rounded-xl px-3.5 py-2 text-sm font-medium text-[#2c3a30] transition hover:bg-[#e7f0ea] hover:text-[#0f3d2e] dark:text-[#d5e3d9] dark:hover:bg-[#1a3427] dark:hover:text-white"
                                            @click="closeMenus"
                                        >
                                            <span>{{ child.label }}</span>
                                            <ChevronRight
                                                v-if="child.children?.length"
                                                class="h-3.5 w-3.5 shrink-0 text-[#6d7c71]"
                                            />
                                        </Link>

                                        <!-- Level 3 Flyout -->
                                        <Transition name="fade-slide">
                                            <div
                                                v-if="
                                                    child.children?.length &&
                                                    openSubMenu === child.label
                                                "
                                                class="absolute top-0 left-full z-50 min-w-56 pl-1.5"
                                            >
                                                <div
                                                    class="rounded-2xl border border-[#e3ded2] bg-white p-1.5 shadow-xl dark:border-[#21382c] dark:bg-[#112119]"
                                                >
                                                    <Link
                                                        v-for="grand in child.children"
                                                        :key="
                                                            grand.href +
                                                            grand.label
                                                        "
                                                        :href="grand.href"
                                                        class="block rounded-xl px-3.5 py-2 text-sm font-medium text-[#2c3a30] transition hover:bg-[#e7f0ea] hover:text-[#0f3d2e] dark:text-[#d5e3d9] dark:hover:bg-[#1a3427] dark:hover:text-white"
                                                        @click="closeMenus"
                                                    >
                                                        {{ grand.label }}
                                                    </Link>
                                                </div>
                                            </div>
                                        </Transition>
                                    </div>
                                </div>
                            </div>
                        </Transition>
                    </div>
                </nav>

                <div class="flex shrink-0 items-center gap-2">
                    <button
                        v-if="siteConfig?.show_theme_toggle !== false"
                        type="button"
                        class="inline-flex h-9 w-9 items-center justify-center rounded-xl border border-[#e3ded2] bg-white text-[#0f3d2e] shadow-2xs transition hover:bg-[#f2efe8] dark:border-[#21382c] dark:bg-[#112119] dark:text-[#f7d58b] dark:hover:bg-[#193024]"
                        :aria-label="
                            isDark
                                ? 'Switch to Light Mode'
                                : 'Switch to Dark Mode'
                        "
                        @click="toggleTheme"
                    >
                        <Sun v-if="isDark" class="h-4 w-4" />
                        <Moon v-else class="h-4 w-4" />
                    </button>

                    <div
                        v-if="siteConfig?.show_language_switcher !== false"
                        class="inline-flex items-center gap-0.5 rounded-xl border border-[var(--theme-border,#e3ded2)] bg-[var(--theme-surface,#ffffff)] p-0.5 shadow-2xs dark:border-[var(--theme-dark-border,#21382c)] dark:bg-[var(--theme-dark-surface,#112119)]"
                    >
                        <Link
                            :href="switchKmUrl"
                            :class="[
                                'inline-flex items-center gap-1.5 rounded-lg px-2.5 py-1 text-xs font-bold whitespace-nowrap transition',
                                locale === 'km'
                                    ? 'bg-[var(--theme-primary,#0f3d2e)] text-white'
                                    : 'text-[#4e5d52] hover:text-[var(--theme-primary,#0f3d2e)] dark:text-[#b6c7bc] dark:hover:text-white',
                            ]"
                        >
                            <LocaleFlag locale="km" />
                            <span>ភាសាខ្មែរ</span>
                        </Link>
                        <Link
                            :href="switchEnUrl"
                            :class="[
                                'inline-flex items-center gap-1.5 rounded-lg px-2.5 py-1 text-xs font-bold whitespace-nowrap transition',
                                locale === 'en'
                                    ? 'bg-[var(--theme-primary,#0f3d2e)] text-white'
                                    : 'text-[#4e5d52] hover:text-[var(--theme-primary,#0f3d2e)] dark:text-[#b6c7bc] dark:hover:text-white',
                            ]"
                        >
                            <LocaleFlag locale="en" />
                            <span>English</span>
                        </Link>
                    </div>

                    <template v-if="siteConfig?.show_admin_button !== false">
                        <Link
                            v-if="user"
                            href="/admin"
                            class="hidden items-center gap-1.5 rounded-xl bg-[#0f3d2e] px-3.5 py-2 text-xs font-semibold whitespace-nowrap text-white transition hover:bg-[#14533c] sm:inline-flex dark:bg-[#1b6b4d] dark:hover:bg-[#238661]"
                        >
                            <ShieldCheck class="h-3.5 w-3.5" />
                            <span>{{ t('nav.admin') }}</span>
                        </Link>
                        <Link
                            v-else
                            href="/login"
                            class="hidden rounded-xl border border-[#cfe2d6] bg-white px-3.5 py-2 text-xs font-semibold whitespace-nowrap text-[#0f3d2e] transition hover:bg-[#e7f0ea] sm:inline-flex dark:border-[#21382c] dark:bg-[#112119] dark:text-[#cfe2d6] dark:hover:bg-[#193024]"
                        >
                            {{ t('nav.login') }}
                        </Link>
                    </template>

                    <button
                        type="button"
                        class="inline-flex h-10 w-10 items-center justify-center rounded-xl border border-[#e3ded2] bg-white text-[#0f3d2e] lg:hidden dark:border-[#21382c] dark:bg-[#112119] dark:text-[#cfe2d6]"
                        aria-label="Toggle Menu"
                        @click="mobileOpen = !mobileOpen"
                    >
                        <X v-if="mobileOpen" class="h-5 w-5" />
                        <Menu v-else class="h-5 w-5" />
                    </button>
                </div>
            </div>

            <!-- Mobile Multi-Level Accordion Drawer -->
            <Transition name="fade-slide">
                <div
                    v-if="mobileOpen"
                    class="max-h-[80vh] overflow-y-auto border-t border-[#e3ded2] bg-white px-4 py-4 lg:hidden dark:border-[#21382c] dark:bg-[#112119]"
                >
                    <div class="flex flex-col gap-1">
                        <div v-for="item in navItems" :key="item.key">
                            <div class="flex items-center justify-between">
                                <Link
                                    :href="item.href"
                                    class="flex-1 rounded-xl px-3.5 py-2.5 text-sm font-semibold text-[#2c3a30] hover:bg-[#e7f0ea] dark:text-[#d5e3d9] dark:hover:bg-[#193024]"
                                    @click="closeMenus"
                                >
                                    {{ item.label }}
                                </Link>
                                <button
                                    v-if="item.children?.length"
                                    type="button"
                                    class="rounded-lg p-2 text-[#4e5d52] hover:bg-[#f2efe8] dark:text-[#8aa192] dark:hover:bg-[#193024]"
                                    @click="toggleMobileSection(item.key)"
                                >
                                    <ChevronDown
                                        :class="[
                                            'h-4 w-4 transition-transform',
                                            mobileExpanded[item.key]
                                                ? 'rotate-180'
                                                : '',
                                        ]"
                                    />
                                </button>
                            </div>

                            <!-- Mobile Level 2 -->
                            <div
                                v-if="
                                    item.children?.length &&
                                    mobileExpanded[item.key]
                                "
                                class="ml-3 space-y-1 border-l-2 border-[#e7f0ea] pl-3 dark:border-[#21382c]"
                            >
                                <div
                                    v-for="child in item.children"
                                    :key="child.label"
                                >
                                    <div
                                        class="flex items-center justify-between"
                                    >
                                        <Link
                                            :href="child.href"
                                            class="flex-1 rounded-lg px-3 py-2 text-xs font-semibold text-[#39483e] hover:bg-[#e7f0ea] dark:text-[#b6c7bc] dark:hover:bg-[#193024]"
                                            @click="closeMenus"
                                        >
                                            {{ child.label }}
                                        </Link>
                                        <button
                                            v-if="child.children?.length"
                                            type="button"
                                            class="rounded-lg p-1.5 text-[#4e5d52] hover:bg-[#f2efe8] dark:text-[#8aa192]"
                                            @click="
                                                toggleMobileSection(
                                                    `${item.key}:${child.label}`,
                                                )
                                            "
                                        >
                                            <ChevronDown
                                                :class="[
                                                    'h-3.5 w-3.5 transition-transform',
                                                    mobileExpanded[
                                                        `${item.key}:${child.label}`
                                                    ]
                                                        ? 'rotate-180'
                                                        : '',
                                                ]"
                                            />
                                        </button>
                                    </div>

                                    <!-- Mobile Level 3 -->
                                    <div
                                        v-if="
                                            child.children?.length &&
                                            mobileExpanded[
                                                `${item.key}:${child.label}`
                                            ]
                                        "
                                        class="ml-3 space-y-1 border-l border-[#e3ded2] pl-3 dark:border-[#21382c]"
                                    >
                                        <Link
                                            v-for="grand in child.children"
                                            :key="grand.href + grand.label"
                                            :href="grand.href"
                                            class="block rounded-lg px-3 py-1.5 text-xs text-[#4e5d52] hover:bg-[#e7f0ea] dark:text-[#8aa192] dark:hover:bg-[#193024]"
                                            @click="closeMenus"
                                        >
                                            {{ grand.label }}
                                        </Link>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <Link
                            v-if="siteConfig?.show_admin_button !== false"
                            :href="user ? '/admin' : '/login'"
                            class="mt-3 rounded-xl bg-[#0f3d2e] px-4 py-2.5 text-center text-sm font-semibold text-white"
                            @click="closeMenus"
                        >
                            {{ user ? t('nav.admin') : t('nav.login') }}
                        </Link>
                    </div>
                </div>
            </Transition>
        </header>

        <div
            v-if="page.props.flash?.success"
            class="mx-auto mt-4 w-full max-w-7xl px-4 sm:px-6 lg:px-8"
        >
            <div
                class="rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-900 dark:border-emerald-800 dark:bg-emerald-950/60 dark:text-emerald-200"
            >
                {{ page.props.flash.success }}
            </div>
        </div>

        <main class="flex-1">
            <Transition name="page-motion" mode="out-in" appear>
                <div :key="page.url">
                    <slot />
                </div>
            </Transition>
        </main>

        <footer
            class="mt-20 border-t border-[var(--theme-border,#e3ded2)] bg-[var(--theme-primary-deep,#0f3d2e)] text-white dark:border-[var(--theme-dark-border,#1e3328)] dark:bg-[var(--theme-dark-bg,#08130e)]"
        >
            <div
                class="mx-auto grid max-w-7xl gap-10 px-4 py-14 sm:px-6 md:grid-cols-4 lg:px-8"
            >
                <div class="md:col-span-2">
                    <div class="flex items-center gap-3">
                        <div
                            class="flex h-10 w-10 items-center justify-center overflow-hidden rounded-2xl bg-[#d99b26] text-white"
                        >
                            <img
                                v-if="siteConfig?.logo_url"
                                :src="siteConfig.logo_url"
                                :alt="siteName"
                                class="h-full w-full bg-white object-contain p-1"
                            />
                            <Leaf v-else class="h-5 w-5" />
                        </div>
                        <span class="text-lg font-bold">{{ siteName }}</span>
                    </div>
                    <p
                        class="mt-4 max-w-md text-sm leading-relaxed text-[#cfe2d6]"
                    >
                        {{ footerAbout }}
                    </p>
                    <div
                        class="mt-5 flex flex-wrap items-center gap-x-5 gap-y-2 text-sm text-[#e7f0ea]"
                    >
                        <span
                            v-if="contactPhone"
                            class="inline-flex items-center gap-2"
                        >
                            <Phone class="h-4 w-4 text-[#d99b26]" />
                            {{ contactPhone }}
                        </span>
                        <span
                            v-if="contactEmail"
                            class="inline-flex items-center gap-2"
                        >
                            <Mail class="h-4 w-4 text-[#d99b26]" />
                            {{ contactEmail }}
                        </span>
                        <span v-if="contactTelegram">
                            Telegram: {{ contactTelegram }}
                        </span>
                    </div>
                    <div
                        v-if="contactAddress || workingHours"
                        class="mt-3 flex flex-wrap items-center gap-x-5 gap-y-1.5 text-xs text-[#cfe2d6]"
                    >
                        <span
                            v-if="contactAddress"
                            class="inline-flex items-center gap-1.5"
                        >
                            <MapPin class="h-3.5 w-3.5 text-[#d99b26]" />
                            {{ contactAddress }}
                        </span>
                        <span
                            v-if="workingHours"
                            class="inline-flex items-center gap-1.5"
                        >
                            <Clock class="h-3.5 w-3.5 text-[#d99b26]" />
                            {{ workingHours }}
                        </span>
                    </div>

                    <div
                        v-if="page.props.socialLinks?.length"
                        class="mt-5 flex flex-wrap items-center gap-2.5"
                    >
                        <a
                            v-for="link in page.props.socialLinks"
                            :key="link.id"
                            :href="link.url"
                            target="_blank"
                            rel="noopener noreferrer"
                            :title="
                                isKm && link.label_km
                                    ? link.label_km
                                    : link.label
                            "
                            class="inline-flex items-center gap-1.5 rounded-xl border border-white/15 bg-white/10 px-3 py-1.5 text-xs font-semibold text-white transition hover:border-[#d99b26] hover:bg-white/20"
                        >
                            <img
                                v-if="link.custom_icon_url"
                                :src="link.custom_icon_url"
                                :alt="link.label"
                                class="h-4 w-4 rounded-xs object-contain"
                            />
                            <SocialIcon
                                v-else
                                :name="link.icon || link.platform"
                                size-class="h-3.5 w-3.5"
                                :style="{
                                    color: link.icon_color || '#d99b26',
                                }"
                            />
                            <span>{{
                                isKm && link.label_km
                                    ? link.label_km
                                    : link.label
                            }}</span>
                            <ExternalLink class="h-3 w-3 opacity-70" />
                        </a>
                    </div>
                </div>

                <div>
                    <h4
                        class="text-xs font-bold tracking-wider text-[#d99b26] uppercase"
                    >
                        {{ t('nav.products') }}
                    </h4>
                    <ul class="mt-4 space-y-2.5 text-sm text-[#cfe2d6]">
                        <li>
                            <Link
                                :href="`/${locale}/products`"
                                class="hover:text-white"
                                >{{ t('products.title') }}</Link
                            >
                        </li>
                        <li>
                            <Link
                                :href="`/${locale}/case-studies`"
                                class="hover:text-white"
                                >{{ t('nav.case_studies') }}</Link
                            >
                        </li>
                        <li>
                            <Link
                                :href="`/${locale}/news`"
                                class="hover:text-white"
                                >{{ t('nav.news') }}</Link
                            >
                        </li>
                        <li>
                            <Link
                                :href="`/${locale}/dealers`"
                                class="hover:text-white"
                                >{{ t('nav.dealers') }}</Link
                            >
                        </li>
                    </ul>
                </div>

                <div>
                    <h4
                        class="text-xs font-bold tracking-wider text-[#d99b26] uppercase"
                    >
                        {{ t('nav.about') }}
                    </h4>
                    <ul class="mt-4 space-y-2.5 text-sm text-[#cfe2d6]">
                        <li>
                            <Link
                                :href="`/${locale}/about`"
                                class="hover:text-white"
                                >{{ t('nav.about') }}</Link
                            >
                        </li>
                        <li>
                            <Link
                                :href="`/${locale}/contact`"
                                class="hover:text-white"
                                >{{ t('nav.contact') }}</Link
                            >
                        </li>
                        <li>
                            <Link
                                :href="`/${locale}/privacy`"
                                class="hover:text-white"
                                >{{ t('nav.privacy') }}</Link
                            >
                        </li>
                        <li>
                            <Link
                                :href="`/${locale}/terms`"
                                class="hover:text-white"
                                >{{ t('nav.terms') }}</Link
                            >
                        </li>
                    </ul>
                </div>
            </div>
            <div
                class="border-t border-white/10 py-5 text-center text-xs text-[#a5cbb4]"
            >
                <template v-if="footerCopyright">
                    {{ footerCopyright }}
                </template>
                <template v-else>
                    &copy; {{ new Date().getFullYear() }} {{ siteName }}.
                    {{ siteTagline }}.
                </template>
            </div>
        </footer>

        <Transition name="fade-slide">
            <button
                v-if="showBackToTop"
                type="button"
                title="Back to top"
                aria-label="Back to top"
                class="fixed right-6 bottom-6 z-40 inline-flex h-11 w-11 items-center justify-center rounded-full bg-[var(--theme-primary,#0f3d2e)] text-white shadow-lg ring-1 ring-white/20 transition hover:-translate-y-0.5 hover:bg-[var(--theme-primary-hover,#15523e)]"
                @click="scrollToTop"
            >
                <ArrowUp class="h-5 w-5" />
            </button>
        </Transition>
    </div>
</template>
