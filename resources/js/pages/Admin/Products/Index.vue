<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import {
    ChevronDown,
    ChevronUp,
    Edit,
    Flame,
    Package,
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
import type { Paginated, ProductDto } from '@/types';

const props = defineProps<{
    products: Paginated<ProductDto>;
    filters: { search: string; trashed: string; sort?: string; dir?: string };
    trashedCount: number;
}>();

const { t } = useI18n();
const { can } = usePermissions();

const table = useCrudTable(
    '/admin/products',
    () => props.products.data,
    props.filters,
);
</script>

<template>
    <AdminLayout>
        <Head :title="t('admin.products')" />
        <template #header>
            <h1 class="text-lg font-bold text-[#0f3d2e]">
                {{ t('admin.products') }}
            </h1>
        </template>

        <DataTableToolbar
            v-model:search="table.search.value"
            :trashed="table.trashed.value"
            :trashed-count="trashedCount"
            :selected-count="table.selectedIds.value.length"
            :can-bulk-delete="can('products.bulk-delete')"
            :can-bulk-destroy="can('products.bulk-destroy')"
            :can-reorder="can('products.update')"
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
                    v-if="can('products.create')"
                    href="/admin/products/create"
                    class="inline-flex items-center gap-1.5 rounded-xl bg-[#0f3d2e] px-4 py-2 text-xs font-bold text-white hover:bg-[#14533c]"
                >
                    <Plus class="h-4 w-4" />
                    <span>{{ t('common.create') }}</span>
                </Link>
            </template>
        </DataTableToolbar>

        <div
            class="mt-4 overflow-x-auto rounded-2xl border border-[#e3ded2] bg-white shadow-xs"
        >
            <table class="w-full text-left text-sm">
                <thead>
                    <tr
                        class="border-b border-[#e3ded2] bg-[#faf8f4] text-xs font-bold text-[#4e5d52] uppercase"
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
                        <th class="px-4 py-3">Product</th>
                        <th class="px-4 py-3">
                            <SortableHeader
                                label="SKU / NPK"
                                column="sku"
                                :sort="table.sort.value"
                                :dir="table.dir.value"
                                @sort="table.toggleSort"
                            />
                        </th>
                        <th class="px-4 py-3">Category</th>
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
                <tbody class="divide-y divide-[#f2efe8]">
                    <tr v-if="products.data.length === 0">
                        <td
                            colspan="7"
                            class="px-4 py-10 text-center text-sm text-[#6d7c71]"
                        >
                            {{ t('common.no_records') }}
                        </td>
                    </tr>
                    <tr
                        v-for="item in products.data"
                        :key="item.id"
                        class="hover:bg-[#faf8f4]/70"
                    >
                        <td class="px-4 py-3">
                            <input
                                type="checkbox"
                                :checked="
                                    table.selectedIds.value.includes(item.id)
                                "
                                class="h-4 w-4 rounded"
                                @change="table.toggleSelect(item.id)"
                            />
                        </td>
                        <td class="px-4 py-3">
                            <div class="flex items-center gap-1">
                                <input
                                    v-model.number="table.rowOrders[item.id]"
                                    type="number"
                                    min="0"
                                    :disabled="!can('products.update')"
                                    class="w-16 rounded-lg border border-[#e3ded2] px-2 py-1 text-xs font-semibold"
                                />
                                <button
                                    v-if="can('products.update')"
                                    type="button"
                                    class="rounded p-1 hover:bg-[#f2efe8]"
                                    @click="table.bumpOrder(item.id, -1)"
                                >
                                    <ChevronUp class="h-3.5 w-3.5" />
                                </button>
                                <button
                                    v-if="can('products.update')"
                                    type="button"
                                    class="rounded p-1 hover:bg-[#f2efe8]"
                                    @click="table.bumpOrder(item.id, 1)"
                                >
                                    <ChevronDown class="h-3.5 w-3.5" />
                                </button>
                            </div>
                        </td>
                        <td class="px-4 py-3">
                            <div class="flex items-center gap-3">
                                <div
                                    class="flex h-11 w-11 shrink-0 items-center justify-center overflow-hidden rounded-xl border border-[#e3ded2] bg-[#faf8f4] dark:border-slate-700 dark:bg-slate-800"
                                >
                                    <img
                                        v-if="item.primary_image?.url"
                                        :src="item.primary_image.url"
                                        :alt="item.translations.en.name"
                                        class="h-full w-full object-cover"
                                    />
                                    <Package
                                        v-else
                                        class="h-5 w-5 text-[#6d7c71]"
                                    />
                                </div>
                                <div class="min-w-0">
                                    <div
                                        class="font-bold text-[#162019] dark:text-slate-100"
                                    >
                                        {{ item.translations.en.name }}
                                    </div>
                                    <div
                                        class="text-xs text-[#55665a] dark:text-slate-400"
                                    >
                                        {{ item.translations.km.name }}
                                    </div>
                                </div>
                            </div>
                        </td>
                        <td class="px-4 py-3">
                            <div class="text-xs font-bold text-[#0f3d2e]">
                                {{ item.sku }}
                            </div>
                            <div class="text-xs text-[#6d7c71]">
                                {{ item.npk_formula }}
                            </div>
                        </td>
                        <td class="px-4 py-3 text-xs">
                            {{ item.category?.name }}
                        </td>
                        <td class="px-4 py-3">
                            <span
                                :class="[
                                    'rounded-full px-2.5 py-0.5 text-[11px] font-bold',
                                    item.is_active
                                        ? 'bg-emerald-100 text-emerald-800'
                                        : 'bg-gray-100 text-gray-700',
                                ]"
                            >
                                {{ item.is_active ? 'Active' : 'Hidden' }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-right">
                            <div class="inline-flex items-center gap-1.5">
                                <Link
                                    v-if="can('products.update')"
                                    :href="`/admin/products/${item.id}/edit`"
                                    class="rounded-lg border border-[#e3ded2] p-1.5 text-[#0f3d2e] hover:bg-[#e7f0ea]"
                                    :title="t('common.edit')"
                                >
                                    <Edit class="h-4 w-4" />
                                </Link>

                                <button
                                    v-if="
                                        !item.deleted_at &&
                                        can('products.delete')
                                    "
                                    type="button"
                                    class="rounded-lg border border-amber-200 p-1.5 text-amber-700 hover:bg-amber-50"
                                    :title="t('common.delete')"
                                    @click="
                                        table.openConfirm('delete', item.id)
                                    "
                                >
                                    <Trash2 class="h-4 w-4" />
                                </button>

                                <button
                                    v-if="
                                        item.deleted_at &&
                                        can('products.restore')
                                    "
                                    type="button"
                                    class="rounded-lg border border-emerald-200 p-1.5 text-emerald-700 hover:bg-emerald-50"
                                    :title="t('common.restore')"
                                    @click="
                                        table.openConfirm('restore', item.id)
                                    "
                                >
                                    <RotateCcw class="h-4 w-4" />
                                </button>

                                <button
                                    v-if="can('products.destroy')"
                                    type="button"
                                    class="rounded-lg border border-red-200 p-1.5 text-red-700 hover:bg-red-50"
                                    :title="t('common.destroy')"
                                    @click="
                                        table.openConfirm('destroy', item.id)
                                    "
                                >
                                    <Flame class="h-4 w-4" />
                                </button>
                            </div>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <PaginationBar :links="products.links" />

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
