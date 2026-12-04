<script setup lang="ts">
import { Head, useForm } from '@inertiajs/vue3';
import {
    Award,
    ChevronDown,
    ChevronUp,
    Edit,
    Flame,
    ImagePlus,
    Plus,
    RotateCcw,
    Trash2,
    X,
} from 'lucide-vue-next';
import { computed, reactive, ref } from 'vue';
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
import type { MediaAssetDto, Paginated, SponsorDto } from '@/types';

const props = defineProps<{
    sponsors: Paginated<SponsorDto>;
    mediaAssets: MediaAssetDto[];
    filters: { search: string; trashed: string; sort?: string; dir?: string };
    trashedCount: number;
}>();

const { t } = useI18n();
const { can } = usePermissions();
const { isRequired, isNonNegativeInt } = useValidation();
const table = useCrudTable(
    '/admin/sponsors',
    () => props.sponsors.data,
    props.filters,
);

const modalOpen = ref(false);
const editingId = ref<string | null>(null);
const localPreviewUrl = ref<string | null>(null);

const form = useForm({
    _method: 'post',
    row_no: 0,
    name: '',
    name_km: '',
    logo_id: '',
    logo: null as File | null,
    website_url: '',
    is_active: true,
});

const clientErrors = reactive<Record<string, string | undefined>>({});

const logoPreviewUrl = computed(() => {
    if (localPreviewUrl.value) {
        return localPreviewUrl.value;
    }
    if (form.logo_id) {
        const asset = props.mediaAssets.find((m) => m.id === form.logo_id);
        if (asset?.url) {
            return asset.url;
        }
        const current = props.sponsors.data.find(
            (s) => s.id === editingId.value,
        );
        if (current?.logo?.id === form.logo_id) {
            return current.logo.url;
        }
    }
    return null;
});

function clearLocalPreview() {
    if (localPreviewUrl.value) {
        URL.revokeObjectURL(localPreviewUrl.value);
        localPreviewUrl.value = null;
    }
}

function openCreate() {
    editingId.value = null;
    clearLocalPreview();
    form.reset();
    form._method = 'post';
    form.is_active = true;
    modalOpen.value = true;
}

function openEdit(item: SponsorDto) {
    editingId.value = item.id;
    clearLocalPreview();
    form._method = 'put';
    form.row_no = item.row_no;
    form.name = item.name;
    form.name_km = item.name_km ?? '';
    form.logo_id = item.logo_id ?? '';
    form.logo = null;
    form.website_url = item.website_url ?? '';
    form.is_active = item.is_active;
    modalOpen.value = true;
}

function onLogoSelected(event: Event) {
    const input = event.target as HTMLInputElement;
    const file = input.files?.[0] ?? null;
    if (!file) {
        return;
    }
    const allowed = ['image/jpeg', 'image/png', 'image/webp'];
    if (!allowed.includes(file.type)) {
        clientErrors.logo = t('validation.invalid_file_type');
        input.value = '';
        return;
    }
    if (file.size > 5 * 1024 * 1024) {
        clientErrors.logo = t('validation.file_too_large');
        input.value = '';
        return;
    }

    clientErrors.logo = undefined;
    form.logo = file;
    clearLocalPreview();
    localPreviewUrl.value = URL.createObjectURL(file);
}

function submit() {
    clientErrors.row_no = isNonNegativeInt(form.row_no) ?? undefined;
    clientErrors.name = isRequired(form.name) ?? undefined;
    if (clientErrors.row_no || clientErrors.name || clientErrors.logo) {
        return;
    }

    if (editingId.value) {
        form.post(`/admin/sponsors/${editingId.value}`, {
            forceFormData: true,
            onSuccess: () => {
                modalOpen.value = false;
                clearLocalPreview();
            },
        });
    } else {
        form.post('/admin/sponsors', {
            forceFormData: true,
            onSuccess: () => {
                modalOpen.value = false;
                clearLocalPreview();
            },
        });
    }
}
</script>

<template>
    <AdminLayout>
        <Head :title="t('admin.sponsors')" />
        <template #header>
            <h1 class="text-lg font-bold text-[#0f3d2e] dark:text-[#e6f3eb]">
                {{ t('admin.sponsors') }}
            </h1>
        </template>

        <DataTableToolbar
            v-model:search="table.search.value"
            :trashed="table.trashed.value"
            :trashed-count="trashedCount"
            :selected-count="table.selectedIds.value.length"
            :can-bulk-delete="can('sponsors.bulk-delete')"
            :can-bulk-destroy="can('sponsors.bulk-destroy')"
            :can-reorder="can('sponsors.update')"
            :has-order-changes="table.hasOrderChanges.value"
            :reorder-processing="table.reorderProcessing.value"
            @update:trashed="table.setTrashed"
            @search="table.applyFilter"
            @bulk-delete="table.openConfirm('bulk-delete')"
            @bulk-destroy="table.openConfirm('bulk-destroy')"
            @save-order="table.saveOrder"
        >
            <template #actions>
                <button
                    v-if="can('sponsors.create')"
                    type="button"
                    :title="t('common.create')"
                    class="inline-flex items-center gap-1.5 rounded-xl bg-[#0f3d2e] px-4 py-2 text-xs font-bold text-white hover:bg-[#14533c]"
                    @click="openCreate"
                >
                    <Plus class="h-4 w-4" />
                    <span>{{ t('common.create') }}</span>
                </button>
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
                        <th class="px-4 py-3">
                            <SortableHeader
                                label="Sponsor / Logo"
                                column="name"
                                :sort="table.sort.value"
                                :dir="table.dir.value"
                                @sort="table.toggleSort"
                            />
                        </th>
                        <th class="px-4 py-3">Website</th>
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
                <tbody class="divide-y divide-[#f2efe8] dark:divide-slate-800">
                    <tr
                        v-for="item in sponsors.data"
                        :key="item.id"
                        class="hover:bg-[#faf8f4]/70 dark:hover:bg-slate-800/40"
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
                                    :disabled="!can('sponsors.update')"
                                    class="w-16 rounded-lg border border-[#e3ded2] px-2 py-1 text-xs font-semibold dark:border-slate-700 dark:bg-slate-800"
                                />
                                <button
                                    v-if="can('sponsors.update')"
                                    type="button"
                                    title="Move Up"
                                    class="rounded p-1 hover:bg-[#f2efe8]"
                                    @click="table.bumpOrder(item.id, -1)"
                                >
                                    <ChevronUp class="h-3.5 w-3.5" />
                                </button>
                                <button
                                    v-if="can('sponsors.update')"
                                    type="button"
                                    title="Move Down"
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
                                    class="flex h-11 w-14 shrink-0 items-center justify-center overflow-hidden rounded-xl border border-[#e3ded2] bg-[#faf8f4] dark:border-slate-700 dark:bg-slate-800"
                                >
                                    <img
                                        v-if="item.logo?.url"
                                        :src="item.logo.url"
                                        :alt="item.name"
                                        class="h-full w-full object-contain p-1"
                                    />
                                    <Award
                                        v-else
                                        class="h-5 w-5 text-[#6d7c71]"
                                    />
                                </div>
                                <div class="min-w-0">
                                    <div class="font-bold text-[#162019]">
                                        {{ item.name }}
                                    </div>
                                    <div class="text-xs text-[#55665a]">
                                        {{ item.name_km }}
                                    </div>
                                </div>
                            </div>
                        </td>
                        <td class="px-4 py-3 text-xs text-[#4e5d52]">
                            {{ item.website_url || '—' }}
                        </td>
                        <td class="px-4 py-3">
                            <span
                                class="rounded-full px-2.5 py-0.5 text-xs font-semibold"
                                :class="
                                    item.is_active
                                        ? 'bg-emerald-100 text-emerald-800'
                                        : 'bg-gray-100 text-gray-700'
                                "
                            >
                                {{ item.is_active ? 'Active' : 'Hidden' }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-right">
                            <div class="inline-flex items-center gap-1.5">
                                <button
                                    v-if="can('sponsors.update')"
                                    type="button"
                                    :title="t('common.edit')"
                                    class="rounded-lg border border-[#e3ded2] p-1.5 text-[#0f3d2e]"
                                    @click="openEdit(item)"
                                >
                                    <Edit class="h-4 w-4" />
                                </button>
                                <button
                                    v-if="
                                        !item.deleted_at &&
                                        can('sponsors.delete')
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
                                        can('sponsors.restore')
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
                                    v-if="can('sponsors.destroy')"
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
                    <tr v-if="sponsors.data.length === 0">
                        <td
                            colspan="6"
                            class="px-4 py-10 text-center text-sm text-[#6d7c71]"
                        >
                            {{ t('common.no_records') }}
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <PaginationBar :links="sponsors.links" />

        <Teleport to="body">
            <div
                v-if="modalOpen"
                class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4 backdrop-blur-xs"
            >
                <div
                    class="max-h-[90vh] w-full max-w-lg overflow-y-auto rounded-3xl bg-white p-6 shadow-2xl dark:bg-slate-900"
                >
                    <div
                        class="flex items-center justify-between border-b border-[#e3ded2] pb-3"
                    >
                        <h2 class="text-base font-bold text-[#0f3d2e]">
                            {{ editingId ? 'Edit Sponsor' : 'Add Sponsor' }}
                        </h2>
                        <button
                            type="button"
                            title="Close"
                            @click="modalOpen = false"
                        >
                            <X class="h-5 w-5" />
                        </button>
                    </div>

                    <form class="mt-4 space-y-4" @submit.prevent="submit">
                        <div class="grid gap-3 sm:grid-cols-2">
                            <div>
                                <label class="mb-1 block text-xs font-semibold"
                                    >Name (EN) *</label
                                >
                                <input
                                    v-model="form.name"
                                    type="text"
                                    class="w-full rounded-xl border border-[#e3ded2] px-3 py-2 text-sm"
                                />
                                <FieldError
                                    :message="
                                        clientErrors.name || form.errors.name
                                    "
                                />
                            </div>
                            <div>
                                <label class="mb-1 block text-xs font-semibold"
                                    >Name (KM)</label
                                >
                                <input
                                    v-model="form.name_km"
                                    type="text"
                                    class="w-full rounded-xl border border-[#e3ded2] px-3 py-2 text-sm"
                                />
                            </div>
                        </div>

                        <div class="grid gap-3 sm:grid-cols-2">
                            <div>
                                <label class="mb-1 block text-xs font-semibold"
                                    >{{ t('common.row_no') }} *</label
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
                                    >Website URL</label
                                >
                                <input
                                    v-model="form.website_url"
                                    type="url"
                                    placeholder="https://..."
                                    class="w-full rounded-xl border border-[#e3ded2] px-3 py-2 text-sm"
                                />
                                <FieldError
                                    :message="form.errors.website_url"
                                />
                            </div>
                        </div>

                        <div>
                            <label class="mb-1.5 block text-xs font-semibold"
                                >Sponsor Logo (JPG / PNG / WebP)</label
                            >
                            <div
                                class="flex items-center gap-4 rounded-xl border border-[#e3ded2] bg-[#faf8f4] p-3"
                            >
                                <div
                                    class="flex h-16 w-20 shrink-0 items-center justify-center overflow-hidden rounded-xl border border-[#e3ded2] bg-white"
                                >
                                    <img
                                        v-if="logoPreviewUrl"
                                        :src="logoPreviewUrl"
                                        alt="Sponsor Logo"
                                        class="h-full w-full object-contain p-1"
                                    />
                                    <ImagePlus
                                        v-else
                                        class="h-5 w-5 text-[#6d7c71]"
                                    />
                                </div>
                                <div class="min-w-0 flex-1 space-y-2">
                                    <label
                                        title="Upload Logo"
                                        class="inline-flex cursor-pointer items-center gap-1.5 rounded-lg bg-[#0f3d2e] px-3 py-1.5 text-xs font-bold text-white hover:bg-[#14533c]"
                                    >
                                        <ImagePlus class="h-3.5 w-3.5" />
                                        <span>Upload Logo</span>
                                        <input
                                            type="file"
                                            accept="image/jpeg,image/png,image/webp"
                                            class="hidden"
                                            @change="onLogoSelected"
                                        />
                                    </label>
                                    <select
                                        v-model="form.logo_id"
                                        class="w-full rounded-xl border border-[#e3ded2] bg-white px-2.5 py-1.5 text-xs"
                                    >
                                        <option value="">
                                            Or choose from Media Library...
                                        </option>
                                        <option
                                            v-for="m in mediaAssets.filter(
                                                (a) => a.is_image,
                                            )"
                                            :key="m.id"
                                            :value="m.id"
                                        >
                                            {{ m.original_name }}
                                        </option>
                                    </select>
                                    <FieldError
                                        :message="
                                            clientErrors.logo ||
                                            form.errors.logo ||
                                            form.errors.logo_id
                                        "
                                    />
                                </div>
                            </div>
                        </div>

                        <label
                            class="flex items-center gap-2 text-sm font-medium"
                        >
                            <input
                                v-model="form.is_active"
                                type="checkbox"
                                class="h-4 w-4 rounded"
                            />
                            <span>Active on Home Page</span>
                        </label>

                        <div class="flex justify-end gap-2 pt-2">
                            <button
                                type="button"
                                :title="t('common.cancel')"
                                class="rounded-xl border border-[#e3ded2] px-4 py-2 text-sm font-semibold"
                                @click="modalOpen = false"
                            >
                                {{ t('common.cancel') }}
                            </button>
                            <button
                                type="submit"
                                :title="t('common.save')"
                                :disabled="form.processing"
                                class="rounded-xl bg-[#0f3d2e] px-5 py-2 text-sm font-bold text-white disabled:opacity-50"
                            >
                                {{
                                    form.processing
                                        ? t('common.loading')
                                        : t('common.save')
                                }}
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
