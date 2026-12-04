<script setup lang="ts">
import { Head, useForm } from '@inertiajs/vue3';
import { Edit, Flame, Plus, RotateCcw, Trash2, X } from 'lucide-vue-next';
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
import type { Paginated, PermissionDto, RoleDto } from '@/types';

const props = defineProps<{
    roles: Paginated<RoleDto>;
    permissions: PermissionDto[];
    filters: { search: string; trashed: string; sort?: string; dir?: string };
    trashedCount: number;
}>();

const { t } = useI18n();
const { can } = usePermissions();
const { isRequired, isNonNegativeInt, slugify } = useValidation();
const table = useCrudTable(
    '/admin/roles',
    () => props.roles.data,
    props.filters,
);

const modalOpen = ref(false);
const editingId = ref<string | null>(null);
const editingSystem = ref(false);
const clientErrors = reactive<Record<string, string | undefined>>({});

const form = useForm({
    row_no: 0,
    name: '',
    slug: '',
    description: '',
    permission_ids: [] as string[],
});

const groupedPermissions = computed(() => {
    const groups: Record<string, PermissionDto[]> = {};
    for (const perm of props.permissions) {
        if (!groups[perm.module]) {
            groups[perm.module] = [];
        }
        groups[perm.module].push(perm);
    }
    return groups;
});

const allPermissionsSelected = computed(
    () =>
        props.permissions.length > 0 &&
        props.permissions.every((p) => form.permission_ids.includes(p.id)),
);

function toggleAllPermissions(): void {
    if (allPermissionsSelected.value) {
        form.permission_ids = [];
    } else {
        form.permission_ids = props.permissions.map((p) => p.id);
    }
}

function isGroupSelected(perms: PermissionDto[]): boolean {
    return (
        perms.length > 0 &&
        perms.every((p) => form.permission_ids.includes(p.id))
    );
}

function toggleGroupPermissions(perms: PermissionDto[]): void {
    const groupIds = perms.map((p) => p.id);
    if (isGroupSelected(perms)) {
        form.permission_ids = form.permission_ids.filter(
            (id) => !groupIds.includes(id),
        );
    } else {
        const merged = new Set([...form.permission_ids, ...groupIds]);
        form.permission_ids = Array.from(merged);
    }
}

function openCreate() {
    editingId.value = null;
    editingSystem.value = false;
    form.reset();
    form.clearErrors();
    Object.keys(clientErrors).forEach((k) => delete clientErrors[k]);
    modalOpen.value = true;
}

function openEdit(item: RoleDto) {
    editingId.value = item.id;
    editingSystem.value = item.is_system;
    form.row_no = item.row_no;
    form.name = item.name;
    form.slug = item.slug;
    form.description = item.description ?? '';
    form.permission_ids = item.permissions.map((p) => p.id);
    form.clearErrors();
    Object.keys(clientErrors).forEach((k) => delete clientErrors[k]);
    modalOpen.value = true;
}

function submit() {
    clientErrors.row_no = isNonNegativeInt(form.row_no) ?? undefined;
    clientErrors.name = isRequired(form.name) ?? undefined;
    clientErrors.slug = isRequired(form.slug) ?? undefined;
    clientErrors.permission_ids =
        form.permission_ids.length === 0
            ? 'Select at least one permission.'
            : undefined;

    if (Object.values(clientErrors).some(Boolean)) {
        return;
    }

    if (editingId.value) {
        form.put(`/admin/roles/${editingId.value}`, {
            onSuccess: () => (modalOpen.value = false),
        });
    } else {
        form.post('/admin/roles', {
            onSuccess: () => (modalOpen.value = false),
        });
    }
}
</script>

<template>
    <AdminLayout>
        <Head :title="t('admin.roles')" />
        <template #header>
            <h1 class="text-lg font-bold text-[#0f3d2e]">
                {{ t('admin.roles') }}
            </h1>
        </template>

        <DataTableToolbar
            v-model:search="table.search.value"
            :trashed="table.trashed.value"
            :trashed-count="trashedCount"
            :selected-count="table.selectedIds.value.length"
            :can-bulk-delete="can('roles.bulk-delete')"
            :can-bulk-destroy="can('roles.bulk-destroy')"
            :can-reorder="can('roles.update')"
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
                    v-if="can('roles.create')"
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
                        <th class="w-24 px-4 py-3">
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
                                label="Role"
                                column="name"
                                :sort="table.sort.value"
                                :dir="table.dir.value"
                                @sort="table.toggleSort"
                            />
                        </th>
                        <th class="px-4 py-3">Permissions</th>
                        <th class="px-4 py-3 text-right">
                            {{ t('common.actions') }}
                        </th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#f2efe8]">
                    <tr v-for="item in roles.data" :key="item.id">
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
                            <input
                                v-model.number="table.rowOrders[item.id]"
                                type="number"
                                min="0"
                                class="w-16 rounded-lg border border-[#e3ded2] px-2 py-1 text-xs"
                            />
                        </td>
                        <td class="px-4 py-3">
                            <div class="font-bold">{{ item.name }}</div>
                            <div class="text-xs text-[#55665a]">
                                {{ item.slug }}
                            </div>
                        </td>
                        <td
                            class="px-4 py-3 text-xs font-semibold text-[#1b6b4d]"
                        >
                            {{ item.permissions.length }} permissions
                        </td>
                        <td class="px-4 py-3 text-right">
                            <div class="inline-flex items-center gap-1.5">
                                <button
                                    v-if="can('roles.update')"
                                    type="button"
                                    :title="t('common.edit')"
                                    class="rounded-lg border border-[#e3ded2] p-1.5 text-[#0f3d2e]"
                                    @click="openEdit(item)"
                                >
                                    <Edit class="h-4 w-4" />
                                </button>
                                <button
                                    v-if="
                                        !item.is_system &&
                                        !item.deleted_at &&
                                        can('roles.delete')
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
                                        item.deleted_at && can('roles.restore')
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
                                    v-if="
                                        !item.is_system && can('roles.destroy')
                                    "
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

        <PaginationBar :links="roles.links" />

        <Teleport to="body">
            <div
                v-if="modalOpen"
                class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4"
            >
                <div
                    class="max-h-[90vh] w-full max-w-3xl overflow-y-auto rounded-3xl bg-white p-6 shadow-2xl"
                >
                    <div
                        class="flex items-center justify-between border-b border-[#e3ded2] pb-3"
                    >
                        <h2 class="text-base font-bold text-[#0f3d2e]">
                            {{
                                editingId
                                    ? 'Edit Role & Permissions'
                                    : 'Create Role'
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
                                    >Role Name *</label
                                >
                                <input
                                    v-model="form.name"
                                    type="text"
                                    class="w-full rounded-xl border border-[#e3ded2] px-3 py-2 text-sm"
                                    @blur="
                                        !form.slug &&
                                        (form.slug = slugify(form.name))
                                    "
                                />
                                <FieldError
                                    :message="
                                        clientErrors.name || form.errors.name
                                    "
                                />
                            </div>
                            <div>
                                <label class="mb-1 block text-xs font-semibold"
                                    >Slug *</label
                                >
                                <input
                                    v-model="form.slug"
                                    :disabled="editingSystem"
                                    type="text"
                                    class="w-full rounded-xl border border-[#e3ded2] px-3 py-2 text-sm disabled:bg-[#f2efe8]"
                                />
                                <FieldError
                                    :message="
                                        clientErrors.slug || form.errors.slug
                                    "
                                />
                            </div>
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
                            </div>
                        </div>

                        <div>
                            <div
                                class="mb-2 flex flex-wrap items-center justify-between gap-2"
                            >
                                <label class="text-xs font-semibold"
                                    >Granular 8-Action Matrix *</label
                                >
                                <label
                                    title="Select or deselect all permissions across all groups"
                                    class="inline-flex cursor-pointer items-center gap-1.5 rounded-xl border border-[#e3ded2] bg-[#faf8f4] px-3 py-1 text-xs font-semibold text-[#0f3d2e] transition hover:bg-[#e7f0ea]"
                                >
                                    <input
                                        type="checkbox"
                                        :checked="allPermissionsSelected"
                                        class="h-3.5 w-3.5 accent-[#0f3d2e]"
                                        @change="toggleAllPermissions"
                                    />
                                    <span>Select All Permissions</span>
                                    <span class="text-[11px] text-[#55665a]">
                                        ({{ form.permission_ids.length }}/{{
                                            permissions.length
                                        }})
                                    </span>
                                </label>
                            </div>
                            <div class="grid gap-3 sm:grid-cols-2">
                                <div
                                    v-for="(perms, mod) in groupedPermissions"
                                    :key="mod"
                                    class="rounded-2xl border border-[#e3ded2] bg-[#faf8f4] p-3"
                                >
                                    <div
                                        class="mb-2 flex items-center justify-between gap-2"
                                    >
                                        <span
                                            class="text-xs font-bold text-[#0f3d2e] uppercase"
                                        >
                                            {{ mod }}
                                        </span>
                                        <label
                                            :title="`Select all permissions for ${mod}`"
                                            class="inline-flex cursor-pointer items-center gap-1 rounded-lg bg-white px-2 py-0.5 text-[11px] font-semibold text-[#0f3d2e] ring-1 ring-[#e3ded2] hover:bg-[#e7f0ea]"
                                        >
                                            <input
                                                type="checkbox"
                                                :checked="
                                                    isGroupSelected(perms)
                                                "
                                                class="h-3 w-3 accent-[#0f3d2e]"
                                                @change="
                                                    toggleGroupPermissions(
                                                        perms,
                                                    )
                                                "
                                            />
                                            <span>Select All</span>
                                        </label>
                                    </div>
                                    <div class="flex flex-wrap gap-2">
                                        <label
                                            v-for="perm in perms"
                                            :key="perm.id"
                                            class="inline-flex items-center gap-1 rounded-lg bg-white px-2 py-1 text-[11px] font-medium"
                                        >
                                            <input
                                                v-model="form.permission_ids"
                                                type="checkbox"
                                                :value="perm.id"
                                            />
                                            <span>{{ perm.action }}</span>
                                        </label>
                                    </div>
                                </div>
                            </div>
                            <FieldError
                                :message="
                                    clientErrors.permission_ids ||
                                    form.errors.permission_ids
                                "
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
