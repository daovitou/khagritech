<script setup lang="ts">
import { Head, useForm } from '@inertiajs/vue3';
import { FileText, Flame, RotateCcw, Trash2, Upload } from 'lucide-vue-next';
import { reactive } from 'vue';
import ConfirmModal from '@/components/ConfirmModal.vue';
import DataTableToolbar from '@/components/DataTableToolbar.vue';
import FieldError from '@/components/FieldError.vue';
import PaginationBar from '@/components/PaginationBar.vue';
import { useCrudTable } from '@/composables/useCrudTable';
import { useI18n } from '@/composables/useI18n';
import { usePermissions } from '@/composables/usePermissions';
import { useValidation } from '@/composables/useValidation';
import AdminLayout from '@/layouts/AdminLayout.vue';
import type { MediaAssetDto, Paginated } from '@/types';

const props = defineProps<{
    mediaAssets: Paginated<MediaAssetDto>;
    filters: { search: string; collection: string; trashed: string };
    trashedCount: number;
}>();

const { t } = useI18n();
const { can } = usePermissions();
const { validateMediaFile } = useValidation();
const table = useCrudTable(
    '/admin/media',
    () => props.mediaAssets.data,
    props.filters,
);

const uploadForm = useForm<{
    file: File | null;
    collection: string;
    alt_km: string;
    alt_en: string;
    row_no: number;
}>({
    file: null,
    collection: 'general',
    alt_km: '',
    alt_en: '',
    row_no: 0,
});

const clientErrors = reactive<{ file?: string }>({});

function onFileChange(event: Event) {
    const input = event.target as HTMLInputElement;
    const file = input.files?.[0] ?? null;
    uploadForm.file = file;
    clientErrors.file = validateMediaFile(file) ?? undefined;
}

function submitUpload() {
    clientErrors.file = validateMediaFile(uploadForm.file) ?? undefined;
    if (clientErrors.file) {
        return;
    }

    uploadForm.post('/admin/media', {
        forceFormData: true,
        onSuccess: () => {
            uploadForm.reset('file', 'alt_km', 'alt_en');
        },
    });
}
</script>

<template>
    <AdminLayout>
        <Head :title="t('admin.media')" />
        <template #header>
            <h1 class="text-lg font-bold text-[#0f3d2e]">
                {{ t('admin.media') }}
            </h1>
        </template>

        <form
            v-if="can('media.create')"
            class="mb-6 rounded-2xl border border-[#e3ded2] bg-white p-5 shadow-xs"
            @submit.prevent="submitUpload"
        >
            <h2 class="text-sm font-bold text-[#0f3d2e]">
                Upload Image or PDF Brochure (Max 5 MB)
            </h2>
            <div class="mt-3 grid gap-3 sm:grid-cols-5">
                <div class="sm:col-span-2">
                    <input
                        type="file"
                        accept=".jpg,.jpeg,.png,.webp,.pdf"
                        class="w-full rounded-xl border border-[#e3ded2] px-3 py-2 text-xs"
                        @change="onFileChange"
                    />
                    <FieldError
                        :message="clientErrors.file || uploadForm.errors.file"
                    />
                </div>
                <select
                    v-model="uploadForm.collection"
                    class="rounded-xl border border-[#e3ded2] px-3 py-2 text-xs"
                >
                    <option value="general">General</option>
                    <option value="products">Products</option>
                    <option value="categories">Categories</option>
                    <option value="crops">Crops</option>
                    <option value="posts">Posts</option>
                    <option value="case_studies">Case Studies</option>
                    <option value="brochures">Brochures</option>
                </select>
                <input
                    v-model="uploadForm.alt_en"
                    placeholder="Alt text (EN)"
                    class="rounded-xl border border-[#e3ded2] px-3 py-2 text-xs"
                />
                <button
                    type="submit"
                    :disabled="uploadForm.processing"
                    class="inline-flex items-center justify-center gap-1.5 rounded-xl bg-[#0f3d2e] px-4 py-2 text-xs font-bold text-white disabled:opacity-50"
                >
                    <Upload class="h-4 w-4" /><span>{{
                        uploadForm.processing ? t('common.loading') : 'Upload'
                    }}</span>
                </button>
            </div>
        </form>

        <DataTableToolbar
            v-model:search="table.search.value"
            :trashed="table.trashed.value"
            :trashed-count="trashedCount"
            :selected-count="table.selectedIds.value.length"
            :can-bulk-delete="can('media.bulk-delete')"
            :can-bulk-destroy="can('media.bulk-destroy')"
            :can-reorder="can('media.update')"
            :has-order-changes="table.hasOrderChanges.value"
            :reorder-processing="table.reorderProcessing.value"
            @update:trashed="table.setTrashed"
            @search="table.applyFilter"
            @bulk-delete="table.openConfirm('bulk-delete')"
            @bulk-destroy="table.openConfirm('bulk-destroy')"
            @save-order="table.saveOrder"
        />

        <div class="mt-4 grid gap-4 sm:grid-cols-3 lg:grid-cols-6">
            <div
                v-for="asset in mediaAssets.data"
                :key="asset.id"
                class="flex flex-col justify-between rounded-2xl border border-[#e3ded2] bg-white p-3 shadow-xs"
            >
                <div>
                    <div class="mb-2 flex items-center justify-between">
                        <input
                            type="checkbox"
                            :checked="
                                table.selectedIds.value.includes(asset.id)
                            "
                            class="h-4 w-4 rounded"
                            @change="table.toggleSelect(asset.id)"
                        />
                        <input
                            v-model.number="table.rowOrders[asset.id]"
                            type="number"
                            min="0"
                            class="w-14 rounded border border-[#e3ded2] px-1.5 py-0.5 text-[11px]"
                        />
                    </div>
                    <img
                        v-if="asset.is_image"
                        :src="asset.url"
                        :alt="asset.original_name"
                        loading="lazy"
                        class="h-28 w-full rounded-xl object-cover"
                    />
                    <div
                        v-else
                        class="flex h-28 flex-col items-center justify-center rounded-xl bg-[#faf8f4] text-[#0f3d2e]"
                    >
                        <FileText class="h-8 w-8" />
                        <span class="mt-1 text-[10px] font-bold uppercase"
                            >PDF</span
                        >
                    </div>
                    <div class="mt-2 truncate text-xs font-semibold">
                        {{ asset.original_name }}
                    </div>
                    <div class="text-[11px] text-[#6d7c71]">
                        {{ asset.collection }}
                    </div>
                </div>
                <div class="mt-3 flex justify-end gap-1">
                    <button
                        v-if="!asset.deleted_at && can('media.delete')"
                        type="button"
                        :title="t('common.delete')"
                        class="rounded-lg border border-amber-200 p-1 text-amber-700"
                        @click="table.openConfirm('delete', asset.id)"
                    >
                        <Trash2 class="h-3.5 w-3.5" />
                    </button>
                    <button
                        v-if="asset.deleted_at && can('media.restore')"
                        type="button"
                        :title="t('common.restore')"
                        class="rounded-lg border border-emerald-200 p-1 text-emerald-700"
                        @click="table.openConfirm('restore', asset.id)"
                    >
                        <RotateCcw class="h-3.5 w-3.5" />
                    </button>
                    <button
                        v-if="can('media.destroy')"
                        type="button"
                        :title="t('common.destroy')"
                        class="rounded-lg border border-red-200 p-1 text-red-700"
                        @click="table.openConfirm('destroy', asset.id)"
                    >
                        <Flame class="h-3.5 w-3.5" />
                    </button>
                </div>
            </div>
        </div>

        <PaginationBar :links="mediaAssets.links" />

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
