<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import {
    FileText,
    FlaskConical,
    FolderTree,
    Image as ImageIcon,
    MapPin,
    MessageSquare,
    Package,
    Sprout,
    Trash2,
    Users,
} from 'lucide-vue-next';
import { useI18n } from '@/composables/useI18n';
import AdminLayout from '@/layouts/AdminLayout.vue';
import type { ActivityLogDto, InquiryDto } from '@/types';

defineProps<{
    counts: Record<string, number>;
    recentInquiries: InquiryDto[];
    recentLogs: ActivityLogDto[];
}>();

const { t, formatDate } = useI18n();
</script>

<template>
    <AdminLayout>
        <Head :title="t('admin.dashboard')" />
        <template #header>
            <h1 class="text-lg font-bold text-[#0f3d2e]">
                {{ t('admin.dashboard') }}
            </h1>
        </template>

        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
            <Link
                href="/admin/products"
                class="rounded-2xl border border-[#e3ded2] bg-white p-5 transition hover:border-[#1b6b4d]"
            >
                <div class="flex items-center justify-between">
                    <span class="text-xs font-semibold text-[#55665a]">{{
                        t('admin.products')
                    }}</span>
                    <Package class="h-5 w-5 text-[#1b6b4d]" />
                </div>
                <div class="mt-3 text-3xl font-extrabold text-[#0f3d2e]">
                    {{ counts.products }}
                </div>
            </Link>

            <Link
                href="/admin/posts"
                class="rounded-2xl border border-[#e3ded2] bg-white p-5 transition hover:border-[#1b6b4d]"
            >
                <div class="flex items-center justify-between">
                    <span class="text-xs font-semibold text-[#55665a]">{{
                        t('admin.posts')
                    }}</span>
                    <FileText class="h-5 w-5 text-[#1b6b4d]" />
                </div>
                <div class="mt-3 text-3xl font-extrabold text-[#0f3d2e]">
                    {{ counts.posts }}
                </div>
            </Link>

            <Link
                href="/admin/case-studies"
                class="rounded-2xl border border-[#e3ded2] bg-white p-5 transition hover:border-[#1b6b4d]"
            >
                <div class="flex items-center justify-between">
                    <span class="text-xs font-semibold text-[#55665a]">{{
                        t('admin.case_studies')
                    }}</span>
                    <FlaskConical class="h-5 w-5 text-[#1b6b4d]" />
                </div>
                <div class="mt-3 text-3xl font-extrabold text-[#0f3d2e]">
                    {{ counts.case_studies }}
                </div>
            </Link>

            <Link
                href="/admin/inquiries"
                class="rounded-2xl border border-amber-200 bg-amber-50/70 p-5 transition hover:border-amber-400"
            >
                <div class="flex items-center justify-between">
                    <span class="text-xs font-semibold text-amber-900">
                        {{ t('admin.open_inquiries') }}
                    </span>
                    <MessageSquare class="h-5 w-5 text-amber-700" />
                </div>
                <div class="mt-3 text-3xl font-extrabold text-amber-900">
                    {{ counts.inquiries_open }}
                </div>
                <div class="mt-1 text-[11px] text-amber-800">
                    {{ counts.inquiries_total }} total
                </div>
            </Link>

            <Link
                href="/admin/categories"
                class="rounded-2xl border border-[#e3ded2] bg-white p-5"
            >
                <div class="flex items-center justify-between">
                    <span class="text-xs font-semibold text-[#55665a]">{{
                        t('admin.categories')
                    }}</span>
                    <FolderTree class="h-4 w-4 text-[#1b6b4d]" />
                </div>
                <div class="mt-2 text-2xl font-bold">
                    {{ counts.categories }}
                </div>
            </Link>

            <Link
                href="/admin/crops"
                class="rounded-2xl border border-[#e3ded2] bg-white p-5"
            >
                <div class="flex items-center justify-between">
                    <span class="text-xs font-semibold text-[#55665a]">{{
                        t('admin.crops')
                    }}</span>
                    <Sprout class="h-4 w-4 text-[#1b6b4d]" />
                </div>
                <div class="mt-2 text-2xl font-bold">{{ counts.crops }}</div>
            </Link>

            <Link
                href="/admin/dealers"
                class="rounded-2xl border border-[#e3ded2] bg-white p-5"
            >
                <div class="flex items-center justify-between">
                    <span class="text-xs font-semibold text-[#55665a]">{{
                        t('admin.dealers')
                    }}</span>
                    <MapPin class="h-4 w-4 text-[#1b6b4d]" />
                </div>
                <div class="mt-2 text-2xl font-bold">{{ counts.dealers }}</div>
            </Link>

            <div class="rounded-2xl border border-[#e3ded2] bg-white p-5">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-semibold text-[#55665a]">
                        {{ t('admin.trashed_records') }}
                    </span>
                    <Trash2 class="h-4 w-4 text-red-600" />
                </div>
                <div class="mt-2 text-2xl font-bold text-red-700">
                    {{ counts.trashed }}
                </div>
                <div
                    class="mt-1 flex items-center gap-3 text-[11px] text-[#55665a]"
                >
                    <span class="inline-flex items-center gap-1"
                        ><ImageIcon class="h-3 w-3" /> {{ counts.media }}</span
                    >
                    <span class="inline-flex items-center gap-1"
                        ><Users class="h-3 w-3" /> {{ counts.users }}</span
                    >
                </div>
            </div>
        </div>

        <div class="mt-8 grid gap-6 lg:grid-cols-2">
            <div class="rounded-2xl border border-[#e3ded2] bg-white p-6">
                <div class="flex items-center justify-between">
                    <h2 class="text-base font-bold text-[#0f3d2e]">
                        {{ t('admin.recent_inquiries') }}
                    </h2>
                    <Link
                        href="/admin/inquiries"
                        class="text-xs font-semibold text-[#1b6b4d] hover:underline"
                        >{{ t('common.view_all') }}</Link
                    >
                </div>
                <div class="mt-4 divide-y divide-[#f2efe8]">
                    <div
                        v-for="inq in recentInquiries"
                        :key="inq.id"
                        class="py-3"
                    >
                        <div class="flex items-center justify-between gap-2">
                            <span
                                class="text-sm font-semibold text-[#162019]"
                                >{{ inq.subject }}</span
                            >
                            <span
                                class="rounded-full bg-[#e7f0ea] px-2.5 py-0.5 text-[11px] font-bold text-[#0f3d2e]"
                                >{{ inq.status }}</span
                            >
                        </div>
                        <div class="mt-1 text-xs text-[#55665a]">
                            {{ inq.full_name }} • {{ inq.phone }}
                        </div>
                    </div>
                </div>
            </div>

            <div class="rounded-2xl border border-[#e3ded2] bg-white p-6">
                <div class="flex items-center justify-between">
                    <h2 class="text-base font-bold text-[#0f3d2e]">
                        {{ t('admin.activity_logs') }}
                    </h2>
                    <Link
                        href="/admin/activity-logs"
                        class="text-xs font-semibold text-[#1b6b4d] hover:underline"
                        >{{ t('common.view_all') }}</Link
                    >
                </div>
                <div class="mt-4 divide-y divide-[#f2efe8]">
                    <div
                        v-for="log in recentLogs"
                        :key="log.id"
                        class="flex items-center justify-between gap-2 py-2.5 text-xs"
                    >
                        <div>
                            <span
                                class="rounded-md bg-[#f2efe8] px-2 py-0.5 font-bold text-[#0f3d2e]"
                                >{{ log.action }}</span
                            >
                            <span class="ml-2 font-medium text-[#2c3a30]">{{
                                log.subject_type
                            }}</span>
                            <span v-if="log.user" class="ml-1 text-[#6d7c71]"
                                >by {{ log.user.name }}</span
                            >
                        </div>
                        <span class="text-[#6d7c71]">{{
                            formatDate(log.created_at)
                        }}</span>
                    </div>
                </div>
            </div>
        </div>
    </AdminLayout>
</template>
