<script setup lang="ts">
import { Head, router, useForm } from '@inertiajs/vue3';
import {
    Edit,
    Flame,
    Plus,
    RotateCcw,
    ShieldOff,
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
import type { Paginated, RoleDto, User } from '@/types';

type UserRow = User & { row_no: number };

const props = defineProps<{
    users: Paginated<UserRow>;
    roles: RoleDto[];
    filters: { search: string; trashed: string; sort?: string; dir?: string };
    trashedCount: number;
}>();

const { t } = useI18n();
const { can, isSuperAdmin, user: currentUser } = usePermissions();
const { isRequired, isEmail, isNonNegativeInt } = useValidation();
const table = useCrudTable(
    '/admin/users',
    () => props.users.data,
    props.filters,
);

const modalOpen = ref(false);
const editingId = ref<string | null>(null);
const editingTwoFactorEnabled = ref(false);
const clientErrors = reactive<Record<string, string | undefined>>({});

const form = useForm({
    row_no: 0,
    name: '',
    email: '',
    phone: '',
    password: '',
    password_confirmation: '',
    is_active: true,
    role_ids: [] as string[],
});

function openCreate() {
    editingId.value = null;
    editingTwoFactorEnabled.value = false;
    form.reset();
    form.clearErrors();
    Object.keys(clientErrors).forEach((k) => delete clientErrors[k]);
    modalOpen.value = true;
}

function openEdit(item: UserRow) {
    editingId.value = item.id;
    editingTwoFactorEnabled.value = Boolean(item.two_factor_enabled);
    form.row_no = item.row_no ?? 0;
    form.name = item.name;
    form.email = item.email;
    form.phone = item.phone ?? '';
    form.password = '';
    form.password_confirmation = '';
    form.is_active = item.is_active;
    form.role_ids = item.roles.map((r) => r.id);
    form.clearErrors();
    Object.keys(clientErrors).forEach((k) => delete clientErrors[k]);
    modalOpen.value = true;
}

function submit() {
    clientErrors.row_no = isNonNegativeInt(form.row_no) ?? undefined;
    clientErrors.name = isRequired(form.name) ?? undefined;
    clientErrors.email = isEmail(form.email, true) ?? undefined;
    clientErrors.password = !editingId.value
        ? (isRequired(form.password) ?? undefined)
        : undefined;
    clientErrors.role_ids =
        form.role_ids.length === 0 ? 'Select at least one role.' : undefined;

    if (Object.values(clientErrors).some(Boolean)) {
        return;
    }

    if (editingId.value) {
        form.put(`/admin/users/${editingId.value}`, {
            onSuccess: () => (modalOpen.value = false),
        });
    } else {
        form.post('/admin/users', {
            onSuccess: () => (modalOpen.value = false),
        });
    }
}

function resetUserTwoFactor(userId: string): void {
    router.post(
        `/admin/users/${userId}/reset-two-factor`,
        {},
        {
            preserveScroll: true,
            onSuccess: () => {
                if (editingId.value === userId) {
                    editingTwoFactorEnabled.value = false;
                }
            },
        },
    );
}
</script>

<template>
    <AdminLayout>
        <Head :title="t('admin.users')" />
        <template #header>
            <h1 class="text-lg font-bold text-[#0f3d2e]">
                {{ t('admin.users') }}
            </h1>
        </template>

        <DataTableToolbar
            v-model:search="table.search.value"
            :trashed="table.trashed.value"
            :trashed-count="trashedCount"
            :selected-count="table.selectedIds.value.length"
            :can-bulk-delete="can('users.bulk-delete')"
            :can-bulk-destroy="can('users.bulk-destroy')"
            :can-reorder="can('users.update')"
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
                    v-if="can('users.create')"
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
                                label="User"
                                column="name"
                                :sort="table.sort.value"
                                :dir="table.dir.value"
                                @sort="table.toggleSort"
                            />
                        </th>
                        <th class="px-4 py-3">Roles</th>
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
                    <tr v-for="item in users.data" :key="item.id">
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
                            <div class="flex items-center gap-3">
                                <div
                                    class="flex h-9 w-9 shrink-0 items-center justify-center overflow-hidden rounded-full bg-[#e7f0ea] text-xs font-bold text-[#0f3d2e]"
                                >
                                    <img
                                        v-if="item.avatar_url"
                                        :src="item.avatar_url"
                                        :alt="item.name"
                                        class="h-full w-full object-cover"
                                    />
                                    <span v-else>{{
                                        item.name.slice(0, 2).toUpperCase()
                                    }}</span>
                                </div>
                                <div>
                                    <div class="font-bold">{{ item.name }}</div>
                                    <div class="text-xs text-[#55665a]">
                                        {{ item.email }}
                                    </div>
                                </div>
                            </div>
                        </td>
                        <td class="px-4 py-3">
                            <div class="flex flex-wrap gap-1">
                                <span
                                    v-for="r in item.roles"
                                    :key="r.id"
                                    class="rounded-full bg-[#e7f0ea] px-2.5 py-0.5 text-[11px] font-bold text-[#0f3d2e]"
                                    >{{ r.name }}</span
                                >
                            </div>
                        </td>
                        <td class="px-4 py-3">
                            <div class="flex flex-wrap items-center gap-1.5">
                                <span
                                    :class="[
                                        'rounded-full px-2.5 py-0.5 text-[11px] font-bold',
                                        item.is_active
                                            ? 'bg-emerald-100 text-emerald-800'
                                            : 'bg-red-100 text-red-700',
                                    ]"
                                >
                                    {{ item.is_active ? 'Active' : 'Inactive' }}
                                </span>
                                <span
                                    :class="[
                                        'rounded-full px-2 py-0.5 text-[10px] font-bold',
                                        item.two_factor_enabled
                                            ? 'bg-blue-100 text-blue-800'
                                            : 'bg-slate-100 text-slate-600',
                                    ]"
                                >
                                    {{
                                        item.two_factor_enabled
                                            ? '2FA: On'
                                            : '2FA: Off'
                                    }}
                                </span>
                            </div>
                        </td>
                        <td class="px-4 py-3 text-right">
                            <div class="inline-flex items-center gap-1.5">
                                <button
                                    v-if="isSuperAdmin()"
                                    type="button"
                                    :disabled="!item.two_factor_enabled"
                                    :title="
                                        item.two_factor_enabled
                                            ? 'Reset 2FA for this user'
                                            : '2FA is not enabled for this user'
                                    "
                                    class="inline-flex items-center gap-1 rounded-lg border border-blue-200 px-2 py-1 text-xs font-semibold text-blue-700 transition hover:bg-blue-50 disabled:cursor-not-allowed disabled:opacity-40"
                                    @click="resetUserTwoFactor(item.id)"
                                >
                                    <ShieldOff class="h-3.5 w-3.5" />
                                    <span>Reset 2FA</span>
                                </button>
                                <button
                                    v-if="can('users.update')"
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
                                        can('users.delete') &&
                                        item.id !== currentUser?.id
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
                                        item.deleted_at && can('users.restore')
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
                                        can('users.destroy') &&
                                        item.id !== currentUser?.id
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

        <PaginationBar :links="users.links" />

        <Teleport to="body">
            <div
                v-if="modalOpen"
                class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4"
            >
                <div
                    class="max-h-[90vh] w-full max-w-xl overflow-y-auto rounded-3xl bg-white p-6 shadow-2xl"
                >
                    <div
                        class="flex items-center justify-between border-b border-[#e3ded2] pb-3"
                    >
                        <h2 class="text-base font-bold text-[#0f3d2e]">
                            {{ editingId ? 'Edit User' : 'Create User' }}
                        </h2>
                        <button type="button" @click="modalOpen = false">
                            <X class="h-5 w-5" />
                        </button>
                    </div>
                    <form class="mt-4 space-y-3" @submit.prevent="submit">
                        <div class="grid gap-3 sm:grid-cols-2">
                            <div>
                                <label class="mb-1 block text-xs font-semibold"
                                    >Name *</label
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
                                    >Email *</label
                                >
                                <input
                                    v-model="form.email"
                                    type="email"
                                    class="w-full rounded-xl border border-[#e3ded2] px-3 py-2 text-sm"
                                />
                                <FieldError
                                    :message="
                                        clientErrors.email || form.errors.email
                                    "
                                />
                            </div>
                            <div>
                                <label class="mb-1 block text-xs font-semibold"
                                    >Phone</label
                                >
                                <input
                                    v-model="form.phone"
                                    type="text"
                                    class="w-full rounded-xl border border-[#e3ded2] px-3 py-2 text-sm"
                                />
                                <FieldError :message="form.errors.phone" />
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
                            <div>
                                <label class="mb-1 block text-xs font-semibold"
                                    >Password
                                    {{ editingId ? '(Optional)' : '*' }}</label
                                >
                                <input
                                    v-model="form.password"
                                    type="password"
                                    class="w-full rounded-xl border border-[#e3ded2] px-3 py-2 text-sm"
                                />
                                <FieldError
                                    :message="
                                        clientErrors.password ||
                                        form.errors.password
                                    "
                                />
                            </div>
                            <div>
                                <label class="mb-1 block text-xs font-semibold"
                                    >Confirm Password</label
                                >
                                <input
                                    v-model="form.password_confirmation"
                                    type="password"
                                    class="w-full rounded-xl border border-[#e3ded2] px-3 py-2 text-sm"
                                />
                            </div>
                        </div>

                        <div>
                            <label class="mb-1.5 block text-xs font-semibold"
                                >Roles *</label
                            >
                            <div class="flex flex-wrap gap-2">
                                <label
                                    v-for="r in roles"
                                    :key="r.id"
                                    class="inline-flex items-center gap-2 rounded-xl border border-[#e3ded2] px-3 py-1.5 text-xs font-semibold"
                                >
                                    <input
                                        v-model="form.role_ids"
                                        type="checkbox"
                                        :value="r.id"
                                    />
                                    <span>{{ r.name }}</span>
                                </label>
                            </div>
                            <FieldError
                                :message="
                                    clientErrors.role_ids ||
                                    form.errors.role_ids
                                "
                            />
                        </div>

                        <label
                            class="flex items-center gap-2 text-xs font-semibold"
                        >
                            <input v-model="form.is_active" type="checkbox" />
                            Active User
                        </label>
                        <FieldError :message="form.errors.is_active" />

                        <div
                            v-if="editingId && isSuperAdmin()"
                            class="flex flex-wrap items-center justify-between gap-3 rounded-2xl border border-[#e3ded2] bg-[#FAF8F4] p-3.5"
                        >
                            <div>
                                <div class="text-xs font-bold text-[#162019]">
                                    Two-Factor Authentication (2FA)
                                </div>
                                <div class="text-[11px] text-[#55665a]">
                                    Status:
                                    <span class="font-semibold">{{
                                        editingTwoFactorEnabled
                                            ? 'Enabled'
                                            : 'Disabled'
                                    }}</span>
                                </div>
                            </div>
                            <button
                                type="button"
                                :disabled="!editingTwoFactorEnabled"
                                title="Reset 2FA for this user (Super Admin)"
                                class="inline-flex items-center gap-1.5 rounded-xl border border-blue-200 bg-white px-3 py-1.5 text-xs font-semibold text-blue-700 hover:bg-blue-50 disabled:cursor-not-allowed disabled:opacity-40"
                                @click="resetUserTwoFactor(editingId)"
                            >
                                <ShieldOff class="h-3.5 w-3.5" />
                                <span>Reset 2FA</span>
                            </button>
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
