<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import {
    ChevronDown,
    ChevronUp,
    Edit,
    Flame,
    Images,
    Plus,
    RotateCcw,
    Trash2,
} from 'lucide-vue-next';
import ConfirmModal from '@/components/ConfirmModal.vue';
import DataTableToolbar from '@/components/DataTableToolbar.vue';
import PaginationBar from '@/components/PaginationBar.vue';
import SortableHeader from '@/components/SortableHeader.vue';
import { useCrudTable } from '@/composables/useCrudTable';
import { useI18n } from '@/composables/useI18n';
import { usePermissions } from '@/composables/usePermissions';
import AdminLayout from '@/layouts/AdminLayout.vue';
import type { HeroSlideDto, Paginated } from '@/types';

const props = defineProps<{
    slides: Paginated<HeroSlideDto>;
    filters: { search: string; trashed: string; sort?: string; dir?: string };
    trashedCount: number;
}>();

const { t } = useI18n();
const { can } = usePermissions();
const table = useCrudTable(
    '/admin/slides',
    () => props.slides.data,
    props.filters,
);
</script>

<template>
    <AdminLayout>
        <Head :title="t('admin.slides')" />
        <template #header>
            <h1 class="text-lg font-bold text-[#0f3d2e] dark:text-[#e6f3eb]">
                {{ t('admin.slides') }}
            </h1>
        </template>

        <DataTableToolbar
            v-model:search="table.search.value"
            :trashed="table.trashed.value"
            :trashed-count="trashedCount"
            :selected-count="table.selectedIds.value.length"
            :can-bulk-delete="can('slides.bulk-delete')"
            :can-bulk-destroy="can('slides.bulk-destroy')"
            :can-reorder="can('slides.update')"
            :has-order-changes="table.hasOrderChanges.value"
            :reorder-processing="table.reorderProcessing.value"
            @update:trashed="table.setTrashed"
            @search="table.applyFilter"
            @bulk-delete="table.openConfirm('bulk-delete')"
            @bulk-destroy="table.openConfirm('bulk-destroy')"
            @save-order="table.saveOrder"
        >
            <template #actions>
                <Link
                    v-if="can('slides.create')"
                    href="/admin/slides/create"
                    :title="t('common.create')"
                    class="inline-flex items-center gap-1.5 rounded-xl bg-[#0f3d2e] px-4 py-2 text-xs font-bold text-white hover:bg-[#14533c]"
                >
                    <Plus class="h-4 w-4" />
                    <span>{{ t('common.create') }}</span>
                </Link>
            </template>
        </DataTableToolbar>

        <div
            class="mt-4 overflow-x-auto rounded-2xl border border-[#e3ded2] bg-white shadow-xs dark:border-slate-800 dark:bg-slate-900"
        >
            <table class="w-full text-left text-sm">
                <thead>
                    <tr
                        class="border-b border-[#e3ded2] bg-[#faf8f4] text-xs font-bold text-[#4e5d52] uppercase dark:border-slate-800 dark:bg-slate-800/70 dark:text-slate-300"
                    >
                        <th class="w-10 px-4 py-3">
                            <input
                                type="checkbox"
                                :checked="table.allSelected.value"
                                class="h-4 w-4 rounded"
                                @change="table.toggleAll"
                            />
                        </th>
                        <th class="w-32 px-4 py-3">
                            <SortableHeader
                                :label="t('common.row_no')"
                                column="row_no"
                                :sort="table.sort.value"
                                :dir="table.dir.value"
                                @sort="table.toggleSort"
                            />
                        </th>
                        <th class="px-4 py-3">Slide</th>
                        <th class="px-4 py-3">
                            <SortableHeader
                                label="Type"
                                column="slide_type"
                                :sort="table.sort.value"
                                :dir="table.dir.value"
                                @sort="table.toggleSort"
                            />
                        </th>
                        <th class="px-4 py-3">
                            <SortableHeader
                                :label="t('common.status')"
                                column="is_active"
                                :sort="table.sort.value"
                                :dir="table.dir.value"
                                @sort="table.toggleSort"
                            />
                        </th>
                        <th class="px-4 py-3 text-right">
                            {{ t('common.actions') }}
                        </th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#eee9de] dark:divide-slate-800">
                    <tr
                        v-for="row in slides.data"
                        :key="row.id"
                        class="hover:bg-[#faf8f4]/70 dark:hover:bg-slate-800/40"
                    >
                        <td class="px-4 py-3">
                            <input
                                type="checkbox"
                                :checked="
                                    table.selectedIds.value.includes(row.id)
                                "
                                class="h-4 w-4 rounded"
                                @change="table.toggleSelect(row.id)"
                            />
                        </td>
                        <td class="px-4 py-3">
                            <div class="flex items-center gap-1">
                                <input
                                    v-model.number="table.rowOrders[row.id]"
                                    type="number"
                                    min="0"
                                    :disabled="!can('slides.update')"
                                    class="w-16 rounded-lg border border-[#d6d0c4] px-2 py-1 text-xs font-semibold dark:border-slate-700 dark:bg-slate-800 dark:text-slate-100"
                                />
                                <button
                                    v-if="can('slides.update')"
                                    type="button"
                                    title="Move Up"
                                    class="rounded p-1 hover:bg-[#e8f0ec] dark:hover:bg-slate-700"
                                    @click="table.bumpOrder(row.id, -1)"
                                >
                                    <ChevronUp class="h-3.5 w-3.5" />
                                </button>
                                <button
                                    v-if="can('slides.update')"
                                    type="button"
                                    title="Move Down"
                                    class="rounded p-1 hover:bg-[#e8f0ec] dark:hover:bg-slate-700"
                                    @click="table.bumpOrder(row.id, 1)"
                                >
                                    <ChevronDown class="h-3.5 w-3.5" />
                                </button>
                            </div>
                        </td>
                        <td class="px-4 py-3">
                            <div class="flex items-center gap-3">
                                <div
                                    class="flex h-12 w-16 shrink-0 items-center justify-center overflow-hidden rounded-xl border border-[#e3ded2] bg-[#faf8f4] dark:border-slate-700 dark:bg-slate-800"
                                >
                                    <img
                                        v-if="
                                            row.image?.url ||
                                            row.product?.primary_image?.url
                                        "
                                        :src="
                                            row.image?.url ||
                                            row.product?.primary_image?.url
                                        "
                                        :alt="row.translations.en.title"
                                        class="h-full w-full object-cover"
                                    />
                                    <Images
                                        v-else
                                        class="h-5 w-5 text-[#6d7c71]"
                                    />
                                </div>
                                <div class="min-w-0">
                                    <div
                                        class="line-clamp-1 font-bold text-[#162019] dark:text-slate-100"
                                    >
                                        {{ row.translations.en.title }}
                                    </div>
                                    <div
                                        class="line-clamp-1 text-xs text-[#55665a] dark:text-slate-400"
                                    >
                                        {{ row.translations.km.title }}
                                    </div>
                                </div>
                            </div>
                        </td>
                        <td class="px-4 py-3">
                            <span
                                class="rounded-full bg-[#e7f0ea] px-2.5 py-0.5 text-[11px] font-bold text-[#0f3d2e] uppercase dark:bg-slate-800 dark:text-emerald-300"
                            >
                                {{ row.slide_type }}
                            </span>
                        </td>
                        <td class="px-4 py-3">
                            <span
                                class="rounded-full px-2.5 py-0.5 text-xs font-semibold"
                                :class="
                                    row.is_active
                                        ? 'bg-[#e6f3eb] text-[#176840] dark:bg-emerald-950/60 dark:text-emerald-300'
                                        : 'bg-[#f1eee6] text-[#617066] dark:bg-slate-800 dark:text-slate-400'
                                "
                            >
                                {{ row.is_active ? 'Active' : 'Hidden' }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-right">
                            <div class="inline-flex items-center gap-1.5">
                                <Link
                                    v-if="can('slides.update')"
                                    :href="`/admin/slides/${row.id}/edit`"
                                    :title="t('common.edit')"
                                    class="rounded-lg border border-[#d6d0c4] p-1.5 text-[#0f3d2e] hover:bg-[#f4f7f5] dark:border-slate-700 dark:text-emerald-300 dark:hover:bg-slate-800"
                                >
                                    <Edit class="h-4 w-4" />
                                </Link>
                                <button
                                    v-if="
                                        !row.deleted_at && can('slides.delete')
                                    "
                                    type="button"
                                    :title="t('common.delete')"
                                    class="rounded-lg border border-amber-200 p-1.5 text-amber-700 hover:bg-amber-50 dark:border-amber-900/50 dark:text-amber-300"
                                    @click="table.openConfirm('delete', row.id)"
                                >
                                    <Trash2 class="h-4 w-4" />
                                </button>
                                <button
                                    v-if="
                                        row.deleted_at && can('slides.restore')
                                    "
                                    type="button"
                                    :title="t('common.restore')"
                                    class="rounded-lg border border-emerald-200 p-1.5 text-emerald-700 hover:bg-emerald-50 dark:border-emerald-900/50 dark:text-emerald-300"
                                    @click="
                                        table.openConfirm('restore', row.id)
                                    "
                                >
                                    <RotateCcw class="h-4 w-4" />
                                </button>
                                <button
                                    v-if="can('slides.destroy')"
                                    type="button"
                                    :title="t('common.destroy')"
                                    class="rounded-lg border border-red-200 p-1.5 text-red-700 hover:bg-red-50 dark:border-red-900/50 dark:text-red-400"
                                    @click="
                                        table.openConfirm('destroy', row.id)
                                    "
                                >
                                    <Flame class="h-4 w-4" />
                                </button>
                            </div>
                        </td>
                    </tr>
                    <tr v-if="slides.data.length === 0">
                        <td
                            colspan="6"
                            class="px-4 py-10 text-center text-sm text-[#617066] dark:text-slate-400"
                        >
                            {{ t('common.no_records') }}
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div class="mt-4">
            <PaginationBar :links="slides.links" />
        </div>

        <ConfirmModal
            :open="table.confirmState.open"
            :variant="
                table.confirmState.action === 'restore'
                    ? 'restore'
                    : table.confirmState.action.includes('destroy')
                      ? 'danger'
                      : 'warning'
            "
            :title="
                table.confirmState.action === 'restore'
                    ? t('common.confirm_restore_title')
                    : table.confirmState.action.includes('destroy')
                      ? t('common.confirm_destroy_title')
                      : t('common.confirm_delete_title')
            "
            :body="
                table.confirmState.action === 'restore'
                    ? t('common.confirm_restore_body')
                    : table.confirmState.action.includes('destroy')
                      ? t('common.confirm_destroy_body')
                      : t('common.confirm_delete_body')
            "
            :confirm-label="t('common.save')"
            :cancel-label="t('common.cancel')"
            :processing="table.confirmState.processing"
            @close="table.confirmState.open = false"
            @confirm="table.executeConfirm"
        />
    </AdminLayout>
</template>
