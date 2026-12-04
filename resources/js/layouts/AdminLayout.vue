<script setup lang="ts">
import { Link, router, usePage } from '@inertiajs/vue3';
import {
    Activity,
    Award,
    ChevronDown,
    ExternalLink,
    FileText,
    FlaskConical,
    FolderTree,
    Globe,
    Image as ImageIcon,
    Images,
    LayoutDashboard,
    Leaf,
    List,
    LogOut,
    MapPin,
    Menu,
    MessageSquare,
    Moon,
    Package,
    PanelLeftClose,
    PanelLeftOpen,
    PlusCircle,
    RotateCcw,
    Settings,
    Share2,
    Shield,
    Sprout,
    Sun,
    Trash2,
    UserCog,
    Users,
    X,
} from 'lucide-vue-next';
import { computed, onMounted, reactive, ref, watch } from 'vue';
import LocaleFlag from '@/components/LocaleFlag.vue';
import { useI18n } from '@/composables/useI18n';
import { usePermissions } from '@/composables/usePermissions';
import { useTheme } from '@/composables/useTheme';

type AdminSubLink = {
    label: string;
    href: string;
    visible: boolean;
    kind: 'all' | 'create' | 'trash';
};

type AdminModuleItem = {
    key: string;
    label: string;
    href: string;
    icon: unknown;
    visible: boolean;
    children?: AdminSubLink[];
};

const page = usePage<{
    flash?: { success?: string | null; error?: string | null };
    adminSidebarStyle?: 'classic' | 'kroma';
}>();

const { t, locale } = useI18n();
const { user, can, isSuperAdmin } = usePermissions();
const { isDark, toggleTheme } = useTheme();
const isKromaMenu = computed(() => page.props.adminSidebarStyle === 'kroma');
const sidebarOpen = ref(false);
const expandedGroups = reactive<Record<string, boolean>>({
    overview: true,
    catalog: true,
    editorial: true,
    access: true,
});
const expandedModules = reactive<Record<string, boolean>>({});

const navGroups = computed(() => [
    {
        key: 'overview',
        label: t('admin.group_overview'),
        items: [
            {
                key: 'dashboard',
                label: t('admin.dashboard'),
                href: '/admin',
                icon: LayoutDashboard,
                visible: true,
            },
        ] as AdminModuleItem[],
    },
    {
        key: 'catalog',
        label: t('admin.group_catalog'),
        items: [
            {
                key: 'products',
                label: t('admin.products'),
                href: '/admin/products',
                icon: Package,
                visible: can('products.view'),
                children: [
                    {
                        label: t('admin.menu_all'),
                        href: '/admin/products',
                        visible: can('products.view'),
                        kind: 'all',
                    },
                    {
                        label: t('admin.menu_create'),
                        href: '/admin/products/create',
                        visible: can('products.create'),
                        kind: 'create',
                    },
                    {
                        label: t('admin.menu_trash'),
                        href: '/admin/products?trashed=only',
                        visible: can('products.view'),
                        kind: 'trash',
                    },
                ],
            },
            {
                key: 'categories',
                label: t('admin.categories'),
                href: '/admin/categories',
                icon: FolderTree,
                visible: can('categories.view'),
                children: [
                    {
                        label: t('admin.menu_all'),
                        href: '/admin/categories',
                        visible: can('categories.view'),
                        kind: 'all',
                    },
                    {
                        label: t('admin.menu_trash'),
                        href: '/admin/categories?trashed=only',
                        visible: can('categories.view'),
                        kind: 'trash',
                    },
                ],
            },
            {
                key: 'crops',
                label: t('admin.crops'),
                href: '/admin/crops',
                icon: Sprout,
                visible: can('crops.view'),
                children: [
                    {
                        label: t('admin.menu_all'),
                        href: '/admin/crops',
                        visible: can('crops.view'),
                        kind: 'all',
                    },
                    {
                        label: t('admin.menu_trash'),
                        href: '/admin/crops?trashed=only',
                        visible: can('crops.view'),
                        kind: 'trash',
                    },
                ],
            },
            {
                key: 'case_studies',
                label: t('admin.case_studies'),
                href: '/admin/case-studies',
                icon: FlaskConical,
                visible: can('case_studies.view'),
                children: [
                    {
                        label: t('admin.menu_all'),
                        href: '/admin/case-studies',
                        visible: can('case_studies.view'),
                        kind: 'all',
                    },
                    {
                        label: t('admin.menu_create'),
                        href: '/admin/case-studies/create',
                        visible: can('case_studies.create'),
                        kind: 'create',
                    },
                    {
                        label: t('admin.menu_trash'),
                        href: '/admin/case-studies?trashed=only',
                        visible: can('case_studies.view'),
                        kind: 'trash',
                    },
                ],
            },
        ] as AdminModuleItem[],
    },
    {
        key: 'editorial',
        label: t('admin.group_editorial'),
        items: [
            {
                key: 'posts',
                label: t('admin.posts'),
                href: '/admin/posts',
                icon: FileText,
                visible: can('posts.view'),
                children: [
                    {
                        label: t('admin.menu_all'),
                        href: '/admin/posts',
                        visible: can('posts.view'),
                        kind: 'all',
                    },
                    {
                        label: t('admin.menu_create'),
                        href: '/admin/posts/create',
                        visible: can('posts.create'),
                        kind: 'create',
                    },
                    {
                        label: t('admin.menu_trash'),
                        href: '/admin/posts?trashed=only',
                        visible: can('posts.view'),
                        kind: 'trash',
                    },
                ],
            },
            {
                key: 'pages',
                label: t('admin.pages'),
                href: '/admin/pages',
                icon: Globe,
                visible: can('pages.view'),
                children: [
                    {
                        label: t('admin.menu_all'),
                        href: '/admin/pages',
                        visible: can('pages.view'),
                        kind: 'all',
                    },
                    {
                        label: t('admin.menu_create'),
                        href: '/admin/pages/create',
                        visible: can('pages.create'),
                        kind: 'create',
                    },
                    {
                        label: t('admin.menu_trash'),
                        href: '/admin/pages?trashed=only',
                        visible: can('pages.view'),
                        kind: 'trash',
                    },
                ],
            },
            {
                key: 'slides',
                label: t('admin.slides'),
                href: '/admin/slides',
                icon: Images,
                visible: can('slides.view'),
                children: [
                    {
                        label: t('admin.menu_all'),
                        href: '/admin/slides',
                        visible: can('slides.view'),
                        kind: 'all',
                    },
                    {
                        label: t('admin.menu_create'),
                        href: '/admin/slides/create',
                        visible: can('slides.create'),
                        kind: 'create',
                    },
                    {
                        label: t('admin.menu_trash'),
                        href: '/admin/slides?trashed=only',
                        visible: can('slides.view'),
                        kind: 'trash',
                    },
                ],
            },
            {
                key: 'sponsors',
                label: t('admin.sponsors'),
                href: '/admin/sponsors',
                icon: Award,
                visible: can('sponsors.view'),
                children: [
                    {
                        label: t('admin.menu_all'),
                        href: '/admin/sponsors',
                        visible: can('sponsors.view'),
                        kind: 'all',
                    },
                    {
                        label: t('admin.menu_trash'),
                        href: '/admin/sponsors?trashed=only',
                        visible: can('sponsors.view'),
                        kind: 'trash',
                    },
                ],
            },
            {
                key: 'social_links',
                label: t('admin.social_links'),
                href: '/admin/social-links',
                icon: Share2,
                visible: can('social_links.view'),
                children: [
                    {
                        label: t('admin.menu_all'),
                        href: '/admin/social-links',
                        visible: can('social_links.view'),
                        kind: 'all',
                    },
                    {
                        label: t('admin.menu_trash'),
                        href: '/admin/social-links?trashed=only',
                        visible: can('social_links.view'),
                        kind: 'trash',
                    },
                ],
            },
            {
                key: 'dealers',
                label: t('admin.dealers'),
                href: '/admin/dealers',
                icon: MapPin,
                visible: can('dealers.view'),
                children: [
                    {
                        label: t('admin.menu_all'),
                        href: '/admin/dealers',
                        visible: can('dealers.view'),
                        kind: 'all',
                    },
                    {
                        label: t('admin.menu_trash'),
                        href: '/admin/dealers?trashed=only',
                        visible: can('dealers.view'),
                        kind: 'trash',
                    },
                ],
            },
            {
                key: 'inquiries',
                label: t('admin.inquiries'),
                href: '/admin/inquiries',
                icon: MessageSquare,
                visible: can('inquiries.view'),
                children: [
                    {
                        label: t('admin.menu_all'),
                        href: '/admin/inquiries',
                        visible: can('inquiries.view'),
                        kind: 'all',
                    },
                    {
                        label: t('admin.menu_trash'),
                        href: '/admin/inquiries?trashed=only',
                        visible: can('inquiries.view'),
                        kind: 'trash',
                    },
                ],
            },
            {
                key: 'media',
                label: t('admin.media'),
                href: '/admin/media',
                icon: ImageIcon,
                visible: can('media.view'),
                children: [
                    {
                        label: t('admin.menu_all'),
                        href: '/admin/media',
                        visible: can('media.view'),
                        kind: 'all',
                    },
                    {
                        label: t('admin.menu_trash'),
                        href: '/admin/media?trashed=only',
                        visible: can('media.view'),
                        kind: 'trash',
                    },
                ],
            },
        ] as AdminModuleItem[],
    },
    {
        key: 'access',
        label: t('admin.group_access'),
        items: [
            {
                key: 'users',
                label: t('admin.users'),
                href: '/admin/users',
                icon: Users,
                visible: can('users.view'),
                children: [
                    {
                        label: t('admin.menu_all'),
                        href: '/admin/users',
                        visible: can('users.view'),
                        kind: 'all',
                    },
                    {
                        label: t('admin.menu_trash'),
                        href: '/admin/users?trashed=only',
                        visible: can('users.view'),
                        kind: 'trash',
                    },
                ],
            },
            {
                key: 'roles',
                label: t('admin.roles'),
                href: '/admin/roles',
                icon: Shield,
                visible: can('roles.view'),
                children: [
                    {
                        label: t('admin.menu_all'),
                        href: '/admin/roles',
                        visible: can('roles.view'),
                        kind: 'all',
                    },
                    {
                        label: t('admin.menu_trash'),
                        href: '/admin/roles?trashed=only',
                        visible: can('roles.view'),
                        kind: 'trash',
                    },
                ],
            },
            {
                key: 'activity_logs',
                label: t('admin.activity_logs'),
                href: '/admin/activity-logs',
                icon: Activity,
                visible: can('activity_logs.view'),
                children: [
                    {
                        label: t('admin.menu_all'),
                        href: '/admin/activity-logs',
                        visible: can('activity_logs.view'),
                        kind: 'all',
                    },
                    {
                        label: t('admin.menu_trash'),
                        href: '/admin/activity-logs?trashed=only',
                        visible: can('activity_logs.view'),
                        kind: 'trash',
                    },
                ],
            },
            {
                key: 'site_settings',
                label: t('admin.site_settings'),
                href: '/admin/site-config',
                icon: Settings,
                visible: can('settings.view') || isSuperAdmin(),
                children: [
                    {
                        label: t('admin.theme'),
                        href: '/admin/theme',
                        visible: can('settings.view'),
                        kind: 'all',
                    },
                    {
                        label: t('admin.site_config'),
                        href: '/admin/site-config',
                        visible: can('settings.view'),
                        kind: 'all',
                    },
                    {
                        label: t('admin.display_settings'),
                        href: '/admin/display-settings',
                        visible: isSuperAdmin(),
                        kind: 'all',
                    },
                ],
            },
        ] as AdminModuleItem[],
    },
]);

watch(
    () => page.url,
    (url) => {
        for (const group of navGroups.value) {
            for (const item of group.items) {
                const matchesSelf =
                    item.href !== '/admin' && url.startsWith(item.href);
                const matchesChild =
                    item.children?.some((c) => url.startsWith(c.href)) ?? false;
                if (matchesSelf || matchesChild) {
                    expandedGroups[group.key] = true;
                    expandedModules[item.key] = true;
                }
            }
        }
    },
    { immediate: true },
);

function isModuleActive(item: AdminModuleItem): boolean {
    if (item.href === '/admin') {
        return page.url === '/admin';
    }
    return (
        page.url.startsWith(item.href) ||
        (item.children?.some((c) => page.url.startsWith(c.href)) ?? false)
    );
}

function switchLocale(target: 'km' | 'en') {
    router.post(`/locale/${target}`, {}, { preserveScroll: true });
}

const sidebarCollapsed = ref(false);

onMounted(() => {
    if (localStorage.getItem('admin_sidebar_collapsed') === '1') {
        sidebarCollapsed.value = true;
    }
});

function toggleSidebarCollapsed(): void {
    sidebarCollapsed.value = !sidebarCollapsed.value;
    hoveredFlyout.value = null;
    localStorage.setItem(
        'admin_sidebar_collapsed',
        sidebarCollapsed.value ? '1' : '0',
    );
}

const hoveredFlyout = ref<{
    item: AdminModuleItem;
    top: number;
} | null>(null);
let flyoutTimer: ReturnType<typeof setTimeout> | null = null;

function openFlyout(item: AdminModuleItem, event: MouseEvent): void {
    if (!sidebarCollapsed.value) {
        return;
    }
    if (flyoutTimer) {
        clearTimeout(flyoutTimer);
        flyoutTimer = null;
    }
    const target = event.currentTarget as HTMLElement | null;
    const rectTop = target ? target.getBoundingClientRect().top : 80;
    const clampedTop = Math.max(
        16,
        Math.min(rectTop, window.innerHeight - 240),
    );
    hoveredFlyout.value = { item, top: clampedTop };
}

function scheduleCloseFlyout(): void {
    if (flyoutTimer) {
        clearTimeout(flyoutTimer);
    }
    flyoutTimer = setTimeout(() => {
        hoveredFlyout.value = null;
    }, 140);
}

function cancelCloseFlyout(): void {
    if (flyoutTimer) {
        clearTimeout(flyoutTimer);
        flyoutTimer = null;
    }
}
</script>

<template>
    <div
        class="flex min-h-screen bg-[var(--theme-bg,#FAF8F4)] text-[var(--theme-text,#162019)] transition-colors duration-200 dark:bg-[var(--theme-dark-bg,#0b1510)] dark:text-[#e8efe9]"
    >
        <!-- Mobile Backdrop -->
        <Transition name="fade-slide">
            <div
                v-if="sidebarOpen"
                class="fixed inset-0 z-30 bg-black/50 backdrop-blur-xs lg:hidden"
                @click="sidebarOpen = false"
            />
        </Transition>

        <!-- Polished Multi-Level Sidebar -->
        <aside
            :class="[
                'fixed inset-y-0 left-0 z-40 flex shrink-0 flex-col border-r transition-all duration-200 lg:sticky lg:top-0 lg:h-screen lg:translate-x-0',
                isKromaMenu
                    ? 'border-slate-200 bg-white text-slate-700 shadow-xs dark:border-[#1e3328] dark:bg-[#0f1f18] dark:text-[#cfe2d6]'
                    : 'admin-sidebar text-white shadow-xl',
                sidebarCollapsed ? 'w-72 lg:w-20' : 'w-72',
                sidebarOpen ? 'translate-x-0' : '-translate-x-full',
            ]"
        >
            <div
                :class="[
                    'flex h-[72px] shrink-0 items-center border-b',
                    isKromaMenu
                        ? 'border-slate-200/80 dark:border-[#1e3328]'
                        : 'border-white/10',
                    sidebarCollapsed
                        ? 'justify-between px-5 lg:justify-center lg:px-3'
                        : 'justify-between px-5',
                ]"
            >
                <Link
                    href="/admin"
                    :title="t('app.name')"
                    class="flex items-center gap-3"
                >
                    <div
                        :class="[
                            'flex h-10 w-10 shrink-0 items-center justify-center rounded-2xl shadow-md',
                            isKromaMenu
                                ? 'bg-[var(--theme-primary,#2563eb)] text-white'
                                : 'bg-gradient-to-br from-[#d99b26] to-[#b87e14] text-white',
                        ]"
                    >
                        <Leaf class="h-5 w-5" />
                    </div>
                    <div :class="[sidebarCollapsed ? 'lg:hidden' : '']">
                        <div
                            :class="[
                                'text-sm font-bold tracking-tight',
                                isKromaMenu
                                    ? 'text-slate-900 dark:text-white'
                                    : '',
                            ]"
                        >
                            {{ t('app.name') }}
                        </div>
                        <div
                            :class="[
                                'text-[11px] font-medium',
                                isKromaMenu
                                    ? 'text-slate-500 dark:text-[#8aa192]'
                                    : 'text-[#a5cbb4]',
                            ]"
                        >
                            CMS & API Control
                        </div>
                    </div>
                </Link>
                <button
                    type="button"
                    :class="[
                        'rounded-lg p-1 lg:hidden',
                        isKromaMenu
                            ? 'text-slate-500 hover:bg-slate-100'
                            : 'text-white/70 hover:bg-white/10',
                    ]"
                    @click="sidebarOpen = false"
                >
                    <X class="h-5 w-5" />
                </button>
            </div>

            <!-- KROMA MODERN LIGHT TREE MENU -->
            <nav
                v-if="isKromaMenu"
                class="flex-1 space-y-2 overflow-y-auto px-3 py-4"
            >
                <template v-for="group in navGroups" :key="group.key">
                    <div
                        v-if="group.items.some((i) => i.visible)"
                        class="space-y-1"
                    >
                        <!-- Overview renders direct pill(s) like screenshot top item -->
                        <template v-if="group.key === 'overview'">
                            <template
                                v-for="item in group.items"
                                :key="item.key"
                            >
                                <Link
                                    v-if="item.visible"
                                    :href="item.href"
                                    :title="
                                        sidebarCollapsed
                                            ? undefined
                                            : item.label
                                    "
                                    :class="[
                                        'flex items-center gap-3 rounded-xl border px-3.5 py-2.5 text-sm font-semibold transition',
                                        sidebarCollapsed
                                            ? 'lg:justify-center lg:px-0'
                                            : '',
                                        isModuleActive(item)
                                            ? 'border-[color-mix(in_srgb,var(--theme-primary,#2563eb)_28%,transparent)] bg-[color-mix(in_srgb,var(--theme-primary,#2563eb)_8%,white)] text-[var(--theme-primary,#2563eb)] dark:bg-[#193527] dark:text-[#a5cbb4]'
                                            : 'border-transparent text-slate-700 hover:bg-slate-100 dark:text-[#cfe2d6] dark:hover:bg-white/8',
                                    ]"
                                    @click="sidebarOpen = false"
                                    @mouseenter="openFlyout(item, $event)"
                                    @mouseleave="scheduleCloseFlyout"
                                >
                                    <component
                                        :is="item.icon"
                                        class="h-4 w-4 shrink-0"
                                    />
                                    <span
                                        :class="[
                                            'truncate',
                                            sidebarCollapsed ? 'lg:hidden' : '',
                                        ]"
                                        >{{ item.label }}</span
                                    >
                                </Link>
                            </template>
                        </template>

                        <!-- Other Groups: Clean Tree Accordion -->
                        <template v-else>
                            <button
                                type="button"
                                :title="group.label"
                                :class="[
                                    'flex w-full items-center justify-between rounded-xl py-2 pr-2 pl-3.5 text-sm font-semibold text-slate-700 transition hover:bg-slate-100 dark:text-[#cfe2d6] dark:hover:bg-white/8',
                                    sidebarCollapsed ? 'lg:hidden' : '',
                                ]"
                                @click="
                                    expandedGroups[group.key] =
                                        !expandedGroups[group.key]
                                "
                            >
                                <span class="flex items-center gap-3 truncate">
                                    <component
                                        :is="
                                            group.items.find((i) => i.visible)
                                                ?.icon
                                        "
                                        class="h-4 w-4 shrink-0 text-slate-500 dark:text-[#8aa192]"
                                    />
                                    <span class="truncate">{{
                                        group.label
                                    }}</span>
                                </span>
                                <span
                                    class="flex h-7 w-7 shrink-0 items-center justify-center"
                                >
                                    <ChevronDown
                                        :class="[
                                            'h-4 w-4 text-slate-400 transition-transform duration-200',
                                            expandedGroups[group.key]
                                                ? 'rotate-180'
                                                : '',
                                        ]"
                                    />
                                </span>
                            </button>

                            <div
                                v-if="sidebarCollapsed"
                                class="mx-2 hidden border-t border-slate-200 pt-1 lg:block dark:border-[#1e3328]"
                            />

                            <div
                                v-show="
                                    sidebarCollapsed ||
                                    expandedGroups[group.key]
                                "
                                :class="[
                                    'space-y-1',
                                    sidebarCollapsed
                                        ? ''
                                        : 'ml-5 border-l border-slate-200 pl-4 dark:border-[#1e3328]',
                                ]"
                            >
                                <template
                                    v-for="item in group.items"
                                    :key="item.key"
                                >
                                    <div v-if="item.visible">
                                        <div
                                            :class="[
                                                'flex items-center justify-between rounded-xl transition',
                                                sidebarCollapsed ? '' : 'pr-2',
                                                isModuleActive(item)
                                                    ? 'bg-[color-mix(in_srgb,var(--theme-primary,#2563eb)_8%,white)] text-[var(--theme-primary,#2563eb)] dark:bg-[#193527] dark:text-[#a5cbb4]'
                                                    : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900 dark:text-[#b6c7bc] dark:hover:bg-white/8 dark:hover:text-white',
                                            ]"
                                        >
                                            <Link
                                                :href="item.href"
                                                :title="
                                                    sidebarCollapsed
                                                        ? undefined
                                                        : item.label
                                                "
                                                :class="[
                                                    'flex min-w-0 flex-1 items-center gap-2.5 px-2.5 py-2 text-sm',
                                                    sidebarCollapsed
                                                        ? 'lg:justify-center lg:px-0'
                                                        : '',
                                                    isModuleActive(item)
                                                        ? 'font-semibold'
                                                        : 'font-medium',
                                                ]"
                                                @click="sidebarOpen = false"
                                                @mouseenter="
                                                    openFlyout(item, $event)
                                                "
                                                @mouseleave="
                                                    scheduleCloseFlyout
                                                "
                                            >
                                                <component
                                                    :is="item.icon"
                                                    :class="[
                                                        'h-4 w-4 shrink-0',
                                                        sidebarCollapsed
                                                            ? ''
                                                            : 'lg:hidden',
                                                    ]"
                                                />
                                                <span
                                                    :class="[
                                                        'truncate',
                                                        sidebarCollapsed
                                                            ? 'lg:hidden'
                                                            : '',
                                                    ]"
                                                    >{{ item.label }}</span
                                                >
                                            </Link>

                                            <button
                                                v-if="
                                                    item.children?.some(
                                                        (c) => c.visible,
                                                    )
                                                "
                                                type="button"
                                                :title="`Toggle ${item.label} submenu`"
                                                :class="[
                                                    'flex h-7 w-7 shrink-0 items-center justify-center rounded-lg text-slate-400 transition hover:bg-black/5 hover:text-slate-700 dark:hover:bg-white/10 dark:hover:text-white',
                                                    sidebarCollapsed
                                                        ? 'lg:hidden'
                                                        : '',
                                                ]"
                                                @click="
                                                    expandedModules[item.key] =
                                                        !expandedModules[
                                                            item.key
                                                        ]
                                                "
                                            >
                                                <ChevronDown
                                                    :class="[
                                                        'h-4 w-4 transition-transform duration-200',
                                                        expandedModules[
                                                            item.key
                                                        ]
                                                            ? 'rotate-180'
                                                            : '',
                                                    ]"
                                                />
                                            </button>
                                        </div>

                                        <div
                                            v-if="
                                                item.children?.some(
                                                    (c) => c.visible,
                                                ) && expandedModules[item.key]
                                            "
                                            :class="[
                                                'mt-1 ml-2 space-y-0.5 border-l border-slate-200 pl-3 dark:border-[#1e3328]',
                                                sidebarCollapsed
                                                    ? 'lg:hidden'
                                                    : '',
                                            ]"
                                        >
                                            <template
                                                v-for="sub in item.children"
                                                :key="sub.href"
                                            >
                                                <Link
                                                    v-if="sub.visible"
                                                    :href="sub.href"
                                                    :class="[
                                                        'block rounded-lg px-2.5 py-1.5 text-xs transition',
                                                        page.url === sub.href
                                                            ? 'font-semibold text-[var(--theme-primary,#2563eb)]'
                                                            : 'text-slate-500 hover:text-slate-900 dark:text-[#8aa192] dark:hover:text-white',
                                                    ]"
                                                    @click="sidebarOpen = false"
                                                >
                                                    {{ sub.label }}
                                                </Link>
                                            </template>
                                        </div>
                                    </div>
                                </template>
                            </div>
                        </template>
                    </div>
                </template>
            </nav>

            <!-- CLASSIC DARK SIDEBAR MENU -->
            <nav
                v-else
                class="admin-sidebar-nav flex-1 space-y-4 overflow-y-auto px-3 py-5"
            >
                <div
                    v-for="group in navGroups"
                    :key="group.key"
                    class="space-y-1"
                >
                    <template v-if="group.items.some((i) => i.visible)">
                        <!-- Level 1: Group Pill Header -->
                        <button
                            type="button"
                            :class="[
                                'flex w-full items-center justify-between rounded-xl px-3 py-1.5 text-[11px] font-bold tracking-wider text-[#a5cbb4]/90 uppercase transition hover:bg-white/5 hover:text-white',
                                sidebarCollapsed ? 'lg:hidden' : '',
                            ]"
                            @click="
                                expandedGroups[group.key] =
                                    !expandedGroups[group.key]
                            "
                        >
                            <span>{{ group.label }}</span>
                            <ChevronDown
                                :class="[
                                    'h-3.5 w-3.5 transition-transform duration-200',
                                    expandedGroups[group.key]
                                        ? 'rotate-180'
                                        : '',
                                ]"
                            />
                        </button>
                        <div
                            v-if="sidebarCollapsed"
                            class="mx-2 hidden border-t border-white/10 pt-1 lg:block"
                        />

                        <!-- Level 2: Module Tree -->
                        <Transition name="fade-slide">
                            <div
                                v-show="
                                    sidebarCollapsed ||
                                    expandedGroups[group.key]
                                "
                                class="space-y-1 pt-0.5"
                            >
                                <template
                                    v-for="item in group.items"
                                    :key="item.key"
                                >
                                    <div v-if="item.visible" class="rounded-xl">
                                        <div
                                            :class="[
                                                'flex items-center rounded-xl transition',
                                                isModuleActive(item)
                                                    ? 'bg-white/14 shadow-xs ring-1 ring-white/15'
                                                    : 'hover:bg-white/8',
                                            ]"
                                        >
                                            <Link
                                                :href="item.href"
                                                :title="
                                                    sidebarCollapsed
                                                        ? undefined
                                                        : item.label
                                                "
                                                :class="[
                                                    'flex flex-1 items-center gap-3 py-2.5 text-sm transition',
                                                    sidebarCollapsed
                                                        ? 'px-3 lg:justify-center lg:px-0'
                                                        : 'px-3',
                                                    isModuleActive(item)
                                                        ? 'font-semibold text-white'
                                                        : 'font-medium text-[#cfe2d6] hover:text-white',
                                                ]"
                                                @click="sidebarOpen = false"
                                                @mouseenter="
                                                    openFlyout(item, $event)
                                                "
                                                @mouseleave="
                                                    scheduleCloseFlyout
                                                "
                                            >
                                                <span
                                                    :class="[
                                                        'flex h-7 w-7 shrink-0 items-center justify-center rounded-lg transition',
                                                        isModuleActive(item)
                                                            ? 'bg-[#d99b26] text-[#0a291f]'
                                                            : 'bg-white/8 text-[#a5cbb4]',
                                                    ]"
                                                >
                                                    <component
                                                        :is="item.icon"
                                                        class="h-4 w-4 shrink-0"
                                                    />
                                                </span>
                                                <span
                                                    :class="[
                                                        'truncate',
                                                        sidebarCollapsed
                                                            ? 'lg:hidden'
                                                            : '',
                                                    ]"
                                                    >{{ item.label }}</span
                                                >
                                            </Link>

                                            <button
                                                v-if="
                                                    item.children?.some(
                                                        (c) => c.visible,
                                                    )
                                                "
                                                type="button"
                                                :class="[
                                                    'mr-1.5 rounded-lg p-1.5 text-[#a5cbb4] transition hover:bg-white/10 hover:text-white',
                                                    sidebarCollapsed
                                                        ? 'lg:hidden'
                                                        : '',
                                                ]"
                                                @click="
                                                    expandedModules[item.key] =
                                                        !expandedModules[
                                                            item.key
                                                        ]
                                                "
                                            >
                                                <ChevronDown
                                                    :class="[
                                                        'h-3.5 w-3.5 transition-transform duration-200',
                                                        expandedModules[
                                                            item.key
                                                        ]
                                                            ? 'rotate-180'
                                                            : '',
                                                    ]"
                                                />
                                            </button>
                                        </div>

                                        <!-- Level 3: Clean Indented Sub-Actions with Icons -->
                                        <Transition name="fade-slide">
                                            <div
                                                v-if="
                                                    item.children?.some(
                                                        (c) => c.visible,
                                                    ) &&
                                                    expandedModules[item.key]
                                                "
                                                :class="[
                                                    'mt-1 ml-6 space-y-0.5 border-l border-white/15 pl-3',
                                                    sidebarCollapsed
                                                        ? 'lg:hidden'
                                                        : '',
                                                ]"
                                            >
                                                <template
                                                    v-for="sub in item.children"
                                                    :key="sub.href"
                                                >
                                                    <Link
                                                        v-if="sub.visible"
                                                        :href="sub.href"
                                                        :class="[
                                                            'flex items-center gap-2 rounded-lg px-2.5 py-1.5 text-xs font-medium transition',
                                                            page.url ===
                                                            sub.href
                                                                ? 'bg-white/12 font-semibold text-[#f7d58b]'
                                                                : 'text-[#cfe2d6]/80 hover:bg-white/8 hover:text-white',
                                                        ]"
                                                        @click="
                                                            sidebarOpen = false
                                                        "
                                                    >
                                                        <PlusCircle
                                                            v-if="
                                                                sub.kind ===
                                                                'create'
                                                            "
                                                            class="h-3.5 w-3.5 shrink-0 opacity-80"
                                                        />
                                                        <Trash2
                                                            v-else-if="
                                                                sub.kind ===
                                                                'trash'
                                                            "
                                                            class="h-3.5 w-3.5 shrink-0 opacity-80"
                                                        />
                                                        <List
                                                            v-else
                                                            class="h-3.5 w-3.5 shrink-0 opacity-80"
                                                        />
                                                        <span>{{
                                                            sub.label
                                                        }}</span>
                                                    </Link>
                                                </template>
                                            </div>
                                        </Transition>
                                    </div>
                                </template>
                            </div>
                        </Transition>
                    </template>
                </div>
            </nav>

            <div
                :class="[
                    'border-t',
                    isKromaMenu
                        ? 'border-slate-200/80 dark:border-[#1e3328]'
                        : 'border-white/10',
                    sidebarCollapsed ? 'p-4 lg:p-2.5' : 'p-4',
                ]"
            >
                <Link
                    href="/admin/profile"
                    :title="
                        user?.name
                            ? `${user.name} — Profile & 2FA`
                            : 'Profile & 2FA'
                    "
                    :class="[
                        'mb-3 flex items-center gap-2.5 rounded-2xl border backdrop-blur-xs transition',
                        isKromaMenu
                            ? 'border-slate-200 bg-slate-50 hover:bg-slate-100 dark:border-[#1e3328] dark:bg-white/8 dark:hover:bg-white/15'
                            : 'border-white/10 bg-white/8 hover:bg-white/15',
                        sidebarCollapsed
                            ? 'justify-between p-3 lg:justify-center lg:p-2'
                            : 'justify-between p-3',
                    ]"
                    @click="sidebarOpen = false"
                >
                    <div class="flex min-w-0 items-center gap-2.5">
                        <div
                            :class="[
                                'flex h-9 w-9 shrink-0 items-center justify-center overflow-hidden rounded-full text-xs font-bold',
                                isKromaMenu
                                    ? 'bg-[var(--theme-primary,#2563eb)] text-white'
                                    : 'bg-[#d99b26] text-[#0a291f]',
                            ]"
                        >
                            <img
                                v-if="user?.avatar_url"
                                :src="user.avatar_url"
                                :alt="user.name"
                                class="h-full w-full object-cover"
                            />
                            <span v-else>{{
                                (user?.name ?? 'U').slice(0, 2).toUpperCase()
                            }}</span>
                        </div>
                        <div
                            :class="[
                                'min-w-0',
                                sidebarCollapsed ? 'lg:hidden' : '',
                            ]"
                        >
                            <div
                                :class="[
                                    'truncate text-xs font-semibold',
                                    isKromaMenu
                                        ? 'text-slate-900 dark:text-white'
                                        : 'text-white',
                                ]"
                            >
                                {{ user?.name }}
                            </div>
                            <div
                                :class="[
                                    'truncate text-[11px]',
                                    isKromaMenu
                                        ? 'text-slate-500 dark:text-[#8aa192]'
                                        : 'text-[#a5cbb4]',
                                ]"
                            >
                                {{ user?.email }}
                            </div>
                        </div>
                    </div>
                    <UserCog
                        :class="[
                            'h-4 w-4 shrink-0',
                            isKromaMenu
                                ? 'text-slate-400 dark:text-[#f7d58b]'
                                : 'text-[#f7d58b]',
                            sidebarCollapsed ? 'lg:hidden' : '',
                        ]"
                    />
                </Link>
                <Link
                    href="/logout"
                    method="post"
                    as="button"
                    :title="t('nav.logout')"
                    :class="[
                        'flex w-full items-center justify-center gap-2 rounded-xl px-3 py-2 text-xs font-semibold transition',
                        isKromaMenu
                            ? 'border border-slate-200 bg-white text-slate-700 hover:border-red-200 hover:bg-red-50 hover:text-red-700 dark:border-[#1e3328] dark:bg-white/10 dark:text-white'
                            : 'bg-white/10 text-white hover:bg-red-600/80',
                    ]"
                >
                    <LogOut class="h-3.5 w-3.5 shrink-0" />
                    <span :class="[sidebarCollapsed ? 'lg:hidden' : '']">{{
                        t('nav.logout')
                    }}</span>
                </Link>
            </div>

            <!-- Minimal Menu Hover Submenu Flyout -->
            <Transition name="fade-slide">
                <div
                    v-if="sidebarCollapsed && hoveredFlyout"
                    :style="{ top: `${hoveredFlyout.top}px` }"
                    class="fixed left-[84px] z-50 hidden w-60 rounded-2xl border border-slate-200 bg-white p-2 text-slate-700 shadow-2xl lg:block dark:border-[#1e3328] dark:bg-[#0f1f18] dark:text-[#e8efe9]"
                    @mouseenter="cancelCloseFlyout"
                    @mouseleave="scheduleCloseFlyout"
                >
                    <div
                        class="border-b border-slate-100 px-3 py-2 text-sm font-bold text-slate-900 dark:border-[#1e3328] dark:text-white"
                    >
                        {{ hoveredFlyout.item.label }}
                    </div>

                    <div
                        v-if="
                            hoveredFlyout.item.children?.some((c) => c.visible)
                        "
                        class="mt-1.5 space-y-0.5"
                    >
                        <template
                            v-for="sub in hoveredFlyout.item.children"
                            :key="sub.href"
                        >
                            <Link
                                v-if="sub.visible"
                                :href="sub.href"
                                :class="[
                                    'flex items-center gap-2 rounded-xl px-3 py-2 text-sm transition',
                                    page.url === sub.href
                                        ? 'bg-[color-mix(in_srgb,var(--theme-primary,#2563eb)_10%,white)] font-semibold text-[var(--theme-primary,#2563eb)] dark:bg-[#193527] dark:text-[#a5cbb4]'
                                        : 'font-medium text-slate-600 hover:bg-slate-100 hover:text-slate-900 dark:text-[#cfe2d6] dark:hover:bg-white/8 dark:hover:text-white',
                                ]"
                                @click="hoveredFlyout = null"
                            >
                                <span>{{ sub.label }}</span>
                            </Link>
                        </template>
                    </div>
                    <div v-else class="mt-1.5">
                        <Link
                            :href="hoveredFlyout.item.href"
                            class="block rounded-xl px-3 py-2 text-sm font-medium text-slate-600 transition hover:bg-slate-100 hover:text-slate-900 dark:text-[#cfe2d6] dark:hover:bg-white/8 dark:hover:text-white"
                            @click="hoveredFlyout = null"
                        >
                            {{ hoveredFlyout.item.label }}
                        </Link>
                    </div>
                </div>
            </Transition>
        </aside>

        <div class="flex min-w-0 flex-1 flex-col">
            <header
                class="sticky top-0 z-20 flex h-[72px] shrink-0 items-center justify-between border-b border-[var(--theme-border,#e3ded2)] bg-[var(--theme-surface,#ffffff)]/90 px-4 backdrop-blur-md sm:px-6 dark:border-[var(--theme-dark-border,#1e3328)] dark:bg-[var(--theme-dark-surface,#0f1d16)]/90"
            >
                <div class="flex items-center gap-3">
                    <button
                        type="button"
                        title="Open sidebar menu"
                        class="inline-flex h-9 w-9 items-center justify-center rounded-xl border border-[#e3ded2] bg-white lg:hidden dark:border-[#21382c] dark:bg-[#112119]"
                        @click="sidebarOpen = true"
                    >
                        <Menu class="h-4 w-4" />
                    </button>
                    <button
                        type="button"
                        :title="
                            sidebarCollapsed
                                ? 'Expand menu'
                                : 'Collapse to minimal menu'
                        "
                        class="hidden h-9 w-9 items-center justify-center rounded-xl border border-[#e3ded2] bg-white text-[#0f3d2e] transition hover:bg-[#f2efe8] lg:inline-flex dark:border-[#21382c] dark:bg-[#112119] dark:text-[#cfe2d6] dark:hover:bg-[#193024]"
                        @click="toggleSidebarCollapsed"
                    >
                        <PanelLeftOpen
                            v-if="sidebarCollapsed"
                            class="h-4 w-4"
                        />
                        <PanelLeftClose v-else class="h-4 w-4" />
                    </button>
                    <slot name="header">
                        <h1
                            class="text-base font-bold text-[#0f3d2e] dark:text-[#cfe2d6]"
                        >
                            {{ t('admin.dashboard') }}
                        </h1>
                    </slot>
                </div>

                <div class="flex items-center gap-2.5">
                    <button
                        type="button"
                        class="inline-flex h-9 w-9 items-center justify-center rounded-xl border border-[#e3ded2] bg-white text-[#0f3d2e] transition hover:bg-[#f2efe8] dark:border-[#21382c] dark:bg-[#112119] dark:text-[#f7d58b] dark:hover:bg-[#193024]"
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
                        class="inline-flex items-center gap-0.5 rounded-xl border border-[#e3ded2] bg-[#f2efe8] p-0.5 dark:border-[#21382c] dark:bg-[#112119]"
                    >
                        <button
                            type="button"
                            :class="[
                                'inline-flex items-center gap-1.5 rounded-lg px-2.5 py-1 text-xs font-bold whitespace-nowrap transition',
                                locale === 'km'
                                    ? 'bg-[var(--theme-primary,#0f3d2e)] text-white'
                                    : 'text-[#4e5d52] dark:text-[#b6c7bc]',
                            ]"
                            @click="switchLocale('km')"
                        >
                            <LocaleFlag locale="km" />
                            <span>ភាសាខ្មែរ</span>
                        </button>
                        <button
                            type="button"
                            :class="[
                                'inline-flex items-center gap-1.5 rounded-lg px-2.5 py-1 text-xs font-bold whitespace-nowrap transition',
                                locale === 'en'
                                    ? 'bg-[var(--theme-primary,#0f3d2e)] text-white'
                                    : 'text-[#4e5d52] dark:text-[#b6c7bc]',
                            ]"
                            @click="switchLocale('en')"
                        >
                            <LocaleFlag locale="en" />
                            <span>English</span>
                        </button>
                    </div>

                    <Link
                        :href="`/${locale}`"
                        class="inline-flex items-center gap-1.5 rounded-xl border border-[#e3ded2] bg-white px-3 py-1.5 text-xs font-semibold text-[#0f3d2e] transition hover:bg-[#e7f0ea] dark:border-[#21382c] dark:bg-[#112119] dark:text-[#cfe2d6] dark:hover:bg-[#193024]"
                    >
                        <ExternalLink class="h-3.5 w-3.5" />
                        <span class="hidden sm:inline">{{
                            t('admin.view_site')
                        }}</span>
                    </Link>
                </div>
            </header>

            <main class="flex-1 p-4 sm:p-6 lg:p-8">
                <div
                    v-if="page.props.flash?.success"
                    class="mb-5 rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-900 dark:border-emerald-800 dark:bg-emerald-950/60 dark:text-emerald-200"
                >
                    {{ page.props.flash.success }}
                </div>
                <div
                    v-if="page.props.flash?.error"
                    class="mb-5 rounded-2xl border border-red-200 bg-red-50 px-4 py-3 text-sm font-medium text-red-900 dark:border-red-800 dark:bg-red-950/60 dark:text-red-200"
                >
                    {{ page.props.flash.error }}
                </div>
                <Transition name="page-motion" mode="out-in" appear>
                    <div :key="page.url">
                        <slot />
                    </div>
                </Transition>
            </main>
        </div>
    </div>
</template>
