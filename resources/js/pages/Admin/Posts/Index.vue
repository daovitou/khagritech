<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import {
    ChevronDown,
    ChevronUp,
    Edit,
    Flame,
    Image as ImageIcon,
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
import type { Paginated, PostDto } from '@/types';

const props = defineProps<{
    posts: Paginated<PostDto>;
    filters: { search: string; trashed: string; sort?: string; dir?: string };
    trashedCount: number;
}>();

const { t, formatDate } = useI18n();
const { can } = usePermissions();
const table = useCrudTable(
    '/admin/posts',
    () => props.posts.data,
    props.filters,
);
</script>

<template>
    <AdminLayout>
        <Head :title="t('admin.posts')" />
        <template #header>
            <h1 class="text-lg font-bold text-[#0f3d2e]">
                {{ t('admin.posts') }}
            </h1>
        </template>

        <DataTableToolbar
            v-model:search="table.search.value"
            :trashed="table.trashed.value"
            :trashed-count="trashedCount"
            :selected-count="table.selectedIds.value.length"
            :can-bulk-delete="can('posts.bulk-delete')"
            :can-bulk-destroy="can('posts.bulk-destroy')"
            :can-reorder="can('posts.update')"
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
                    v-if="can('posts.create')"
                    href="/admin/posts/create"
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
                        <th class="px-4 py-3">Title</th>
                        <th class="px-4 py-3">
                            <SortableHeader
                                label="Type"
                                column="post_type"
                                :sort="table.sort.value"
                                :dir="table.dir.value"
                                @sort="table.toggleSort"
                            />
                        </th>
                        <th class="px-4 py-3">
                            <SortableHeader
                                :label="t('common.status')"
                                column="status"
                                :sort="table.sort.value"
                                :dir="table.dir.value"
                                @sort="table.toggleSort"
                            />
                        </th>
                        <th class="px-4 py-3">
                            <SortableHeader
                                label="Published"
                                column="published_at"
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
                    <tr v-if="posts.data.length === 0">
                        <td
                            colspan="7"
                            class="px-4 py-10 text-center text-sm text-[#6d7c71]"
                        >
                            {{ t('common.no_records') }}
                        </td>
                    </tr>
                    <tr
                        v-for="item in posts.data"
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
                                    :disabled="!can('posts.update')"
                                    class="w-16 rounded-lg border border-[#e3ded2] px-2 py-1 text-xs font-semibold"
                                />
                                <button
                                    v-if="can('posts.update')"
                                    type="button"
                                    class="rounded p-1 hover:bg-[#f2efe8]"
                                    @click="table.bumpOrder(item.id, -1)"
                                >
                                    <ChevronUp class="h-3.5 w-3.5" />
                                </button>
                                <button
                                    v-if="can('posts.update')"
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
                                    class="flex h-11 w-16 shrink-0 items-center justify-center overflow-hidden rounded-xl border border-[#e3ded2] bg-[#faf8f4]"
                                >
                                    <img
                                        v-if="item.featured_image"
                                        :src="item.featured_image.url"
                                        :alt="item.translations.en.title"
                                        class="h-full w-full object-cover"
                                    />
                                    <ImageIcon
                                        v-else
                                        class="h-4 w-4 text-[#8aa192]"
                                    />
                                </div>
                                <div>
                                    <div class="font-bold text-[#162019]">
                                        {{ item.translations.en.title }}
                                    </div>
                                    <div class="text-xs text-[#55665a]">
                                        {{ item.translations.km.title }}
                                    </div>
                                </div>
                            </div>
                        </td>
                        <td class="px-4 py-3 text-xs font-semibold">
                            {{ item.post_type }}
                        </td>
                        <td class="px-4 py-3">
                            <span
                                class="rounded-full bg-[#e7f0ea] px-2.5 py-0.5 text-[11px] font-bold text-[#0f3d2e]"
                                >{{ item.status }}</span
                            >
                        </td>
                        <td class="px-4 py-3 text-xs text-[#55665a]">
                            {{ formatDate(item.published_at) }}
                        </td>
                        <td class="px-4 py-3 text-right">
                            <div class="inline-flex items-center gap-1.5">
                                <Link
                                    v-if="can('posts.update')"
                                    :href="`/admin/posts/${item.id}/edit`"
                                    :title="t('common.edit')"
                                    class="rounded-lg border border-[#e3ded2] p-1.5 text-[#0f3d2e] hover:bg-[#e7f0ea]"
                                >
                                    <Edit class="h-4 w-4" />
                                </Link>
                                <button
                                    v-if="
                                        !item.deleted_at && can('posts.delete')
                                    "
                                    type="button"
                                    :title="t('common.delete')"
                                    class="rounded-lg border border-amber-200 p-1.5 text-amber-700 hover:bg-amber-50"
                                    @click="
                                        table.openConfirm('delete', item.id)
                                    "
                                >
                                    <Trash2 class="h-4 w-4" />
                                </button>
                                <button
                                    v-if="
                                        item.deleted_at && can('posts.restore')
                                    "
                                    type="button"
                                    :title="t('common.restore')"
                                    class="rounded-lg border border-emerald-200 p-1.5 text-emerald-700 hover:bg-emerald-50"
                                    @click="
                                        table.openConfirm('restore', item.id)
                                    "
                                >
                                    <RotateCcw class="h-4 w-4" />
                                </button>
                                <button
                                    v-if="can('posts.destroy')"
                                    type="button"
                                    :title="t('common.destroy')"
                                    class="rounded-lg border border-red-200 p-1.5 text-red-700 hover:bg-red-50"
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

        <PaginationBar :links="posts.links" />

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
