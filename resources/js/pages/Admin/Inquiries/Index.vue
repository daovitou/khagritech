<script setup lang="ts">
import { Head, useForm } from '@inertiajs/vue3';
import {
    ChevronDown,
    ChevronUp,
    Edit,
    Flame,
    RotateCcw,
    Trash2,
    X,
} from 'lucide-vue-next';
import { reactive, ref } from 'vue';
import ConfirmModal from '@/components/ConfirmModal.vue';
import DataTableToolbar from '@/components/DataTableToolbar.vue';
import FieldError from '@/components/FieldError.vue';
import PaginationBar from '@/components/PaginationBar.vue';
import SortableHeader from '@/components/SortableHeader.vue';
import { useCrudTable } from '@/composables/useCrudTable';
import { useI18n } from '@/composables/useI18n';
import { usePermissions } from '@/composables/usePermissions';
import { useValidation } from '@/composables/useValidation';
import AdminLayout from '@/layouts/AdminLayout.vue';
import type { InquiryDto, Paginated } from '@/types';

const props = defineProps<{
    inquiries: Paginated<InquiryDto>;
    filters: {
        search: string;
        status: string;
        trashed: string;
        sort?: string;
        dir?: string;
    };
    trashedCount: number;
}>();

const { t, formatDate } = useI18n();
const { can } = usePermissions();
const { isNonNegativeInt } = useValidation();
const table = useCrudTable(
    '/admin/inquiries',
    () => props.inquiries.data,
    props.filters,
);

const modalOpen = ref(false);
const selectedInquiry = ref<InquiryDto | null>(null);
const clientErrors = reactive<{ row_no?: string }>({});

const form = useForm({
    row_no: 0,
    status: 'new',
    admin_notes: '',
});

function openEdit(item: InquiryDto) {
    selectedInquiry.value = item;
    form.row_no = item.row_no;
    form.status = item.status;
    form.admin_notes = item.admin_notes ?? '';
    form.clearErrors();
    clientErrors.row_no = undefined;
    modalOpen.value = true;
}

function submit() {
    clientErrors.row_no = isNonNegativeInt(form.row_no) ?? undefined;
    if (clientErrors.row_no || !selectedInquiry.value) {
        return;
    }

    form.put(`/admin/inquiries/${selectedInquiry.value.id}`, {
        onSuccess: () => (modalOpen.value = false),
    });
}
</script>

<template>
    <AdminLayout>
        <Head :title="t('admin.inquiries')" />
        <template #header>
            <h1 class="text-lg font-bold text-[#0f3d2e]">
                {{ t('admin.inquiries') }}
            </h1>
        </template>

        <DataTableToolbar
            v-model:search="table.search.value"
            :trashed="table.trashed.value"
            :trashed-count="trashedCount"
            :selected-count="table.selectedIds.value.length"
            :can-bulk-delete="can('inquiries.bulk-delete')"
            :can-bulk-destroy="can('inquiries.bulk-destroy')"
            :can-reorder="can('inquiries.update')"
            :has-order-changes="table.hasOrderChanges.value"
            :reorder-processing="table.reorderProcessing.value"
            @update:trashed="table.setTrashed"
            @search="table.applyFilter"
            @bulk-delete="table.openConfirm('bulk-delete')"
            @bulk-destroy="table.openConfirm('bulk-destroy')"
            @save-order="table.saveOrder"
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
                        <th class="w-32 px-4 py-3">
                            <SortableHeader
                                :label="t('common.row_no')"
                                column="row_no"
                                :sort="table.sort.value"
                                :dir="table.dir.value"
                                @sort="table.toggleSort"
                            />
                        </th>
                        <th class="px-4 py-3">
                            <SortableHeader
                                label="Sender"
                                column="full_name"
                                :sort="table.sort.value"
                                :dir="table.dir.value"
                                @sort="table.toggleSort"
                            />
                        </th>
                        <th class="px-4 py-3">
                            <SortableHeader
                                label="Subject"
                                column="inquiry_type"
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
                    <tr v-if="inquiries.data.length === 0">
                        <td
                            colspan="7"
                            class="px-4 py-10 text-center text-sm text-[#6d7c71]"
                        >
                            {{ t('common.no_records') }}
                        </td>
                    </tr>
                    <tr v-for="item in inquiries.data" :key="item.id">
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
                                    :disabled="!can('inquiries.update')"
                                    class="w-16 rounded-lg border border-[#e3ded2] px-2 py-1 text-xs font-semibold"
                                />
                                <button
                                    v-if="can('inquiries.update')"
                                    type="button"
                                    class="rounded p-1 hover:bg-[#f2efe8]"
                                    @click="table.bumpOrder(item.id, -1)"
                                >
                                    <ChevronUp class="h-3.5 w-3.5" />
                                </button>
                                <button
                                    v-if="can('inquiries.update')"
                                    type="button"
                                    class="rounded p-1 hover:bg-[#f2efe8]"
                                    @click="table.bumpOrder(item.id, 1)"
                                >
                                    <ChevronDown class="h-3.5 w-3.5" />
                                </button>
                            </div>
                        </td>
                        <td class="px-4 py-3">
                            <div class="font-bold">{{ item.full_name }}</div>
                            <div class="text-xs text-[#55665a]">
                                {{ item.phone }} • {{ item.province || '-' }}
                            </div>
                        </td>
                        <td class="px-4 py-3">
                            <div class="font-medium">{{ item.subject }}</div>
                            <div class="text-xs text-[#6d7c71]">
                                {{ item.inquiry_type }}
                            </div>
                        </td>
                        <td class="px-4 py-3">
                            <span
                                class="rounded-full bg-[#e7f0ea] px-2.5 py-0.5 text-[11px] font-bold text-[#0f3d2e]"
                                >{{ item.status }}</span
                            >
                        </td>
                        <td class="px-4 py-3 text-xs">
                            {{ formatDate(item.created_at) }}
                        </td>
                        <td class="px-4 py-3 text-right">
                            <div class="inline-flex items-center gap-1.5">
                                <button
                                    v-if="can('inquiries.update')"
                                    type="button"
                                    class="rounded-lg border border-[#e3ded2] p-1.5 text-[#0f3d2e]"
                                    @click="openEdit(item)"
                                >
                                    <Edit class="h-4 w-4" />
                                </button>
                                <button
                                    v-if="
                                        !item.deleted_at &&
                                        can('inquiries.delete')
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
                                        can('inquiries.restore')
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
                                    v-if="can('inquiries.destroy')"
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

        <PaginationBar :links="inquiries.links" />

        <Teleport to="body">
            <div
                v-if="modalOpen && selectedInquiry"
                class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4"
            >
                <div
                    class="w-full max-w-lg rounded-3xl bg-white p-6 shadow-2xl"
                >
                    <div
                        class="flex items-center justify-between border-b border-[#e3ded2] pb-3"
                    >
                        <h2 class="text-base font-bold text-[#0f3d2e]">
                            Inquiry Details
                        </h2>
                        <button type="button" @click="modalOpen = false">
                            <X class="h-5 w-5" />
                        </button>
                    </div>
                    <div
                        class="mt-4 space-y-2 rounded-2xl bg-[#faf8f4] p-4 text-xs"
                    >
                        <div>
                            <strong>From:</strong>
                            {{ selectedInquiry.full_name }} ({{
                                selectedInquiry.phone
                            }})
                        </div>
                        <div>
                            <strong>Subject:</strong>
                            {{ selectedInquiry.subject }}
                        </div>
                        <div class="whitespace-pre-line text-[#2c3a30]">
                            {{ selectedInquiry.message }}
                        </div>
                    </div>
                    <form class="mt-4 space-y-3" @submit.prevent="submit">
                        <div class="grid gap-3 sm:grid-cols-2">
                            <div>
                                <label
                                    class="mb-1 block text-xs font-semibold"
                                    >{{ t('common.row_no') }}</label
                                >
                                <input
                                    v-model.number="form.row_no"
                                    type="number"
                                    min="0"
                                    class="w-full rounded-xl border border-[#e3ded2] px-3 py-2 text-sm"
                                />
                                <FieldError
                                    :message="
                                        clientErrors.row_no ||
                                        form.errors.row_no
                                    "
                                />
                            </div>
                            <div>
                                <label class="mb-1 block text-xs font-semibold"
                                    >Workflow Status</label
                                >
                                <select
                                    v-model="form.status"
                                    class="w-full rounded-xl border border-[#e3ded2] px-3 py-2 text-sm"
                                >
                                    <option value="new">New</option>
                                    <option value="in_progress">
                                        In Progress
                                    </option>
                                    <option value="resolved">Resolved</option>
                                    <option value="closed">Closed</option>
                                </select>
                            </div>
                        </div>
                        <div>
                            <label class="mb-1 block text-xs font-semibold"
                                >Admin Notes</label
                            >
                            <textarea
                                v-model="form.admin_notes"
                                rows="3"
                                class="w-full rounded-xl border border-[#e3ded2] px-3 py-2 text-sm"
                            />
                        </div>
                        <div class="flex justify-end gap-2 pt-2">
                            <button
                                type="button"
                                class="rounded-xl border border-[#e3ded2] px-4 py-2 text-sm"
                                @click="modalOpen = false"
                            >
                                {{ t('common.cancel') }}
                            </button>
                            <button
                                type="submit"
                                :disabled="form.processing"
                                class="rounded-xl bg-[#0f3d2e] px-5 py-2 text-sm font-bold text-white disabled:opacity-50"
                            >
                                {{ t('common.save') }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </Teleport>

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
