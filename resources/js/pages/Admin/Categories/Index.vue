<script setup lang="ts">
import { Head, useForm } from '@inertiajs/vue3';
import {
    ChevronDown,
    ChevronUp,
    Edit,
    Flame,
    Plus,
    RotateCcw,
    Trash2,
    X,
} from 'lucide-vue-next';
import { reactive, ref } from 'vue';
import BilingualTabs from '@/components/BilingualTabs.vue';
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
import type {
    CategoryDto,
    LocaleCode,
    MediaAssetDto,
    Paginated,
} from '@/types';

const props = defineProps<{
    categories: Paginated<CategoryDto>;
    mediaAssets: MediaAssetDto[];
    filters: { search: string; trashed: string; sort?: string; dir?: string };
    trashedCount: number;
}>();

const { t } = useI18n();
const { can } = usePermissions();
const { isRequired, isNonNegativeInt, slugify } = useValidation();
const table = useCrudTable(
    '/admin/categories',
    () => props.categories.data,
    props.filters,
);

const modalOpen = ref(false);
const editingId = ref<string | null>(null);
const activeTab = ref<LocaleCode>('km');
const clientErrors = reactive<Record<string, string | undefined>>({});

const form = useForm({
    row_no: 0,
    code: '',
    icon: 'sprout',
    image_id: '',
    is_active: true,
    translations: {
        km: {
            name: '',
            slug: '',
            description: '',
            meta_title: '',
            meta_description: '',
        },
        en: {
            name: '',
            slug: '',
            description: '',
            meta_title: '',
            meta_description: '',
        },
    },
});

function openCreate() {
    editingId.value = null;
    form.reset();
    form.clearErrors();
    Object.keys(clientErrors).forEach((k) => delete clientErrors[k]);
    modalOpen.value = true;
}

function openEdit(item: CategoryDto) {
    editingId.value = item.id;
    form.row_no = item.row_no;
    form.code = item.code ?? '';
    form.icon = item.icon ?? 'sprout';
    form.image_id = item.image?.id ?? '';
    form.is_active = item.is_active;
    form.translations = {
        km: { ...item.translations.km },
        en: { ...item.translations.en },
    };
    form.clearErrors();
    Object.keys(clientErrors).forEach((k) => delete clientErrors[k]);
    modalOpen.value = true;
}

function autoSlug(loc: LocaleCode) {
    if (!form.translations[loc].slug && form.translations[loc].name) {
        form.translations[loc].slug = slugify(
            form.translations[loc].name,
            loc === 'km' ? 'km' : '',
        );
    }
}

function submit() {
    clientErrors.row_no = isNonNegativeInt(form.row_no) ?? undefined;
    for (const loc of ['km', 'en'] as LocaleCode[]) {
        clientErrors[`translations.${loc}.name`] =
            isRequired(form.translations[loc].name) ?? undefined;
        clientErrors[`translations.${loc}.slug`] =
            isRequired(form.translations[loc].slug) ?? undefined;
    }

    if (Object.values(clientErrors).some(Boolean)) {
        return;
    }

    if (editingId.value) {
        form.put(`/admin/categories/${editingId.value}`, {
            onSuccess: () => (modalOpen.value = false),
        });
    } else {
        form.post('/admin/categories', {
            onSuccess: () => (modalOpen.value = false),
        });
    }
}
</script>

<template>
    <AdminLayout>
        <Head :title="t('admin.categories')" />
        <template #header>
            <h1 class="text-lg font-bold text-[#0f3d2e]">
                {{ t('admin.categories') }}
            </h1>
        </template>

        <DataTableToolbar
            v-model:search="table.search.value"
            :trashed="table.trashed.value"
            :trashed-count="trashedCount"
            :selected-count="table.selectedIds.value.length"
            :can-bulk-delete="can('categories.bulk-delete')"
            :can-bulk-destroy="can('categories.bulk-destroy')"
            :can-reorder="can('categories.update')"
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
                    v-if="can('categories.create')"
                    type="button"
                    class="inline-flex items-center gap-1.5 rounded-xl bg-[#0f3d2e] px-4 py-2 text-xs font-bold text-white"
                    @click="openCreate"
                >
                    <Plus class="h-4 w-4" /><span>{{
                        t('common.create')
                    }}</span>
                </button>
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
                        <th class="px-4 py-3">Name (EN / KM)</th>
                        <th class="px-4 py-3">
                            <SortableHeader
                                label="Code"
                                column="code"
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
                <tbody class="divide-y divide-[#f2efe8]">
                    <tr v-if="categories.data.length === 0">
                        <td
                            colspan="6"
                            class="px-4 py-10 text-center text-sm text-[#6d7c71]"
                        >
                            {{ t('common.no_records') }}
                        </td>
                    </tr>
                    <tr v-for="item in categories.data" :key="item.id">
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
                                    :disabled="!can('categories.update')"
                                    class="w-16 rounded-lg border border-[#e3ded2] px-2 py-1 text-xs font-semibold"
                                />
                                <button
                                    v-if="can('categories.update')"
                                    type="button"
                                    class="rounded p-1 hover:bg-[#f2efe8]"
                                    @click="table.bumpOrder(item.id, -1)"
                                >
                                    <ChevronUp class="h-3.5 w-3.5" />
                                </button>
                                <button
                                    v-if="can('categories.update')"
                                    type="button"
                                    class="rounded p-1 hover:bg-[#f2efe8]"
                                    @click="table.bumpOrder(item.id, 1)"
                                >
                                    <ChevronDown class="h-3.5 w-3.5" />
                                </button>
                            </div>
                        </td>
                        <td class="px-4 py-3">
                            <div class="font-bold">
                                {{ item.translations.en.name }}
                            </div>
                            <div class="text-xs text-[#55665a]">
                                {{ item.translations.km.name }}
                            </div>
                        </td>
                        <td class="px-4 py-3 text-xs font-semibold">
                            {{ item.code || '-' }}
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
                                <button
                                    v-if="can('categories.update')"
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
                                        can('categories.delete')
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
                                        can('categories.restore')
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
                                    v-if="can('categories.destroy')"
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

        <PaginationBar :links="categories.links" />

        <!-- Category Modal -->
        <Teleport to="body">
            <div
                v-if="modalOpen"
                class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4"
            >
                <div
                    class="max-h-[90vh] w-full max-w-2xl overflow-y-auto rounded-3xl bg-white p-6 shadow-2xl"
                >
                    <div
                        class="flex items-center justify-between border-b border-[#e3ded2] pb-3"
                    >
                        <h2 class="text-base font-bold text-[#0f3d2e]">
                            {{
                                editingId ? 'Edit Category' : 'Create Category'
                            }}
                        </h2>
                        <button type="button" @click="modalOpen = false">
                            <X class="h-5 w-5" />
                        </button>
                    </div>
                    <form class="mt-4 space-y-4" @submit.prevent="submit">
                        <div class="grid gap-3 sm:grid-cols-3">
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
                                    >Code</label
                                >
                                <input
                                    v-model="form.code"
                                    type="text"
                                    class="w-full rounded-xl border border-[#e3ded2] px-3 py-2 text-sm"
                                />
                                <FieldError :message="form.errors.code" />
                            </div>
                            <div class="flex items-end pb-2">
                                <label
                                    class="flex items-center gap-2 text-sm font-medium"
                                    ><input
                                        v-model="form.is_active"
                                        type="checkbox"
                                        class="h-4 w-4 rounded"
                                    />
                                    Active</label
                                >
                            </div>
                        </div>

                        <BilingualTabs
                            v-model="activeTab"
                            :errors="{
                                ...form.errors,
                                ...(clientErrors as Record<string, string>),
                            }"
                        />

                        <div
                            v-for="loc in ['km', 'en'] as LocaleCode[]"
                            v-show="activeTab === loc"
                            :key="loc"
                            class="space-y-3"
                        >
                            <div>
                                <label class="mb-1 block text-xs font-semibold"
                                    >Name ({{ loc.toUpperCase() }}) *</label
                                >
                                <input
                                    v-model="form.translations[loc].name"
                                    type="text"
                                    class="w-full rounded-xl border border-[#e3ded2] px-3 py-2 text-sm"
                                    @blur="autoSlug(loc)"
                                />
                                <FieldError
                                    :message="
                                        clientErrors[
                                            `translations.${loc}.name`
                                        ] ||
                                        form.errors[`translations.${loc}.name`]
                                    "
                                />
                            </div>
                            <div>
                                <label class="mb-1 block text-xs font-semibold"
                                    >Slug ({{ loc.toUpperCase() }}) *</label
                                >
                                <input
                                    v-model="form.translations[loc].slug"
                                    type="text"
                                    class="w-full rounded-xl border border-[#e3ded2] px-3 py-2 text-sm"
                                />
                                <FieldError
                                    :message="
                                        clientErrors[
                                            `translations.${loc}.slug`
                                        ] ||
                                        form.errors[`translations.${loc}.slug`]
                                    "
                                />
                            </div>
                            <div>
                                <label class="mb-1 block text-xs font-semibold"
                                    >Description ({{
                                        loc.toUpperCase()
                                    }})</label
                                >
                                <textarea
                                    v-model="form.translations[loc].description"
                                    rows="3"
                                    class="w-full rounded-xl border border-[#e3ded2] px-3 py-2 text-sm"
                                />
                            </div>
                        </div>

                        <div class="flex justify-end gap-2 pt-3">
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
