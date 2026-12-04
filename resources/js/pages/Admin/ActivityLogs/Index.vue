<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import { Flame, RotateCcw, Trash2 } from 'lucide-vue-next';
import ConfirmModal from '@/components/ConfirmModal.vue';
import DataTableToolbar from '@/components/DataTableToolbar.vue';
import PaginationBar from '@/components/PaginationBar.vue';
import SortableHeader from '@/components/SortableHeader.vue';
import { useCrudTable } from '@/composables/useCrudTable';
import { useI18n } from '@/composables/useI18n';
import { usePermissions } from '@/composables/usePermissions';
import AdminLayout from '@/layouts/AdminLayout.vue';
import type { ActivityLogDto, Paginated } from '@/types';

const props = defineProps<{
    logs: Paginated<ActivityLogDto>;
    filters: { search: string; trashed: string; sort?: string; dir?: string };
    trashedCount: number;
}>();

const { t, formatDate } = useI18n();
const { can } = usePermissions();
const table = useCrudTable(
    '/admin/activity-logs',
    () => props.logs.data,
    props.filters,
);
</script>

<template>
    <AdminLayout>
        <Head :title="t('admin.activity_logs')" />
        <template #header>
            <h1 class="text-lg font-bold text-[#0f3d2e]">
                {{ t('admin.activity_logs') }}
            </h1>
        </template>

        <DataTableToolbar
            v-model:search="table.search.value"
            :trashed="table.trashed.value"
            :trashed-count="trashedCount"
            :selected-count="table.selectedIds.value.length"
            :can-bulk-delete="can('activity_logs.bulk-delete')"
            :can-bulk-destroy="can('activity_logs.bulk-destroy')"
            @update:trashed="table.setTrashed"
            @search="table.applyFilter"
            @bulk-delete="table.openConfirm('bulk-delete')"
            @bulk-destroy="table.openConfirm('bulk-destroy')"
        />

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
                        <th class="px-4 py-3">
                            <SortableHeader
                                label="Action"
                                column="action"
                                :sort="table.sort.value"
                                :dir="table.dir.value"
                                @sort="table.toggleSort"
                            />
                        </th>
                        <th class="px-4 py-3">
                            <SortableHeader
                                label="Subject"
                                column="subject_type"
                                :sort="table.sort.value"
                                :dir="table.dir.value"
                                @sort="table.toggleSort"
                            />
                        </th>
                        <th class="px-4 py-3">Actor</th>
                        <th class="px-4 py-3">
                            <SortableHeader
                                label="Channel / IP"
                                column="channel"
                                :sort="table.sort.value"
                                :dir="table.dir.value"
                                @sort="table.toggleSort"
                            />
                        </th>
                        <th class="px-4 py-3">
                            <SortableHeader
                                label="Date"
                                column="created_at"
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
                    <tr v-if="logs.data.length === 0">
                        <td
                            colspan="7"
                            class="px-4 py-10 text-center text-sm text-[#6d7c71]"
                        >
                            {{ t('common.no_records') }}
                        </td>
                    </tr>
                    <tr v-for="item in logs.data" :key="item.id">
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
                            <span
                                class="rounded-lg bg-[#e7f0ea] px-2.5 py-1 text-xs font-bold text-[#0f3d2e]"
                                >{{ item.action }}</span
                            >
                        </td>
                        <td class="px-4 py-3 text-xs font-medium">
                            {{ item.subject_type }}
                        </td>
                        <td class="px-4 py-3 text-xs">
                            {{ item.user?.name || 'System / Guest' }}
                        </td>
                        <td class="px-4 py-3 text-xs text-[#55665a]">
                            {{ item.channel }} • {{ item.ip_address }}
                        </td>
                        <td class="px-4 py-3 text-xs">
                            {{ formatDate(item.created_at) }}
                        </td>
                        <td class="px-4 py-3 text-right">
                            <div class="inline-flex items-center gap-1.5">
                                <button
                                    v-if="
                                        !item.deleted_at &&
                                        can('activity_logs.delete')
                                    "
                                    type="button"
                                    :title="t('common.delete')"
                                    class="rounded-lg border border-amber-200 p-1.5 text-amber-700"
                                    @click="
                                        table.openConfirm('delete', item.id)
                                    "
                                >
                                    <Trash2 class="h-4 w-4" />
                                </button>
                                <button
                                    v-if="
                                        item.deleted_at &&
                                        can('activity_logs.restore')
                                    "
                                    type="button"
                                    :title="t('common.restore')"
                                    class="rounded-lg border border-emerald-200 p-1.5 text-emerald-700"
                                    @click="
                                        table.openConfirm('restore', item.id)
                                    "
                                >
                                    <RotateCcw class="h-4 w-4" />
                                </button>
                                <button
                                    v-if="can('activity_logs.destroy')"
                                    type="button"
                                    :title="t('common.destroy')"
                                    class="rounded-lg border border-red-200 p-1.5 text-red-700"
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

        <PaginationBar :links="logs.links" />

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
