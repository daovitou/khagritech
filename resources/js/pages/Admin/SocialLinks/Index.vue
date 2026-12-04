<script setup lang="ts">
import { Head, useForm } from '@inertiajs/vue3';
import {
    ChevronDown,
    ChevronUp,
    Edit,
    ExternalLink,
    Flame,
    ImagePlus,
    Plus,
    RotateCcw,
    Search,
    Trash2,
    X,
} from 'lucide-vue-next';
import { computed, reactive, ref } from 'vue';
import ConfirmModal from '@/components/ConfirmModal.vue';
import DataTableToolbar from '@/components/DataTableToolbar.vue';
import FieldError from '@/components/FieldError.vue';
import PaginationBar from '@/components/PaginationBar.vue';
import SocialIcon from '@/components/SocialIcon.vue';
import SortableHeader from '@/components/SortableHeader.vue';
import { useCrudTable } from '@/composables/useCrudTable';
import { useI18n } from '@/composables/useI18n';
import { usePermissions } from '@/composables/usePermissions';
import { useValidation } from '@/composables/useValidation';
import AdminLayout from '@/layouts/AdminLayout.vue';
import type { MediaAssetDto, Paginated, SocialLinkDto } from '@/types';

const props = defineProps<{
    socialLinks: Paginated<SocialLinkDto>;
    mediaAssets: MediaAssetDto[];
    platforms: string[];
    icons: string[];
    filters: { search: string; trashed: string; sort?: string; dir?: string };
    trashedCount: number;
}>();

const { t } = useI18n();
const { can } = usePermissions();
const { isRequired, isNonNegativeInt } = useValidation();
const table = useCrudTable(
    '/admin/social-links',
    () => props.socialLinks.data,
    props.filters,
);

const modalOpen = ref(false);
const editingId = ref<string | null>(null);
const iconSearch = ref('');
const localPreviewUrl = ref<string | null>(null);

const form = useForm({
    _method: 'post',
    row_no: 0,
    platform: props.platforms[0] ?? 'facebook',
    icon: props.icons[0] ?? 'facebook',
    icon_color: '',
    custom_icon_id: '',
    custom_icon: null as File | null,
    label: '',
    label_km: '',
    url: '',
    handle: '',
    is_active: true,
});

const clientErrors = reactive<Record<string, string | undefined>>({});

const filteredIcons = computed(() => {
    const q = iconSearch.value.trim().toLowerCase();
    if (!q) {
        return props.icons;
    }
    return props.icons.filter((ic) => ic.toLowerCase().includes(q));
});

const customIconPreviewUrl = computed(() => {
    if (localPreviewUrl.value) {
        return localPreviewUrl.value;
    }
    if (form.custom_icon_id) {
        const asset = props.mediaAssets.find(
            (m) => m.id === form.custom_icon_id,
        );
        if (asset?.url) {
            return asset.url;
        }
        const current = props.socialLinks.data.find(
            (s) => s.id === editingId.value,
        );
        if (current?.custom_icon?.id === form.custom_icon_id) {
            return current.custom_icon.url;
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

function clearCustomIcon() {
    form.custom_icon = null;
    form.custom_icon_id = '';
    clientErrors.custom_icon = undefined;
    clearLocalPreview();
}

function onCustomIconSelected(event: Event) {
    const input = event.target as HTMLInputElement;
    const file = input.files?.[0] ?? null;
    if (!file) {
        return;
    }
    const allowed = ['image/jpeg', 'image/png', 'image/webp'];
    if (!allowed.includes(file.type)) {
        clientErrors.custom_icon = t('validation.invalid_file_type');
        input.value = '';
        return;
    }
    if (file.size > 5 * 1024 * 1024) {
        clientErrors.custom_icon = t('validation.file_too_large');
        input.value = '';
        return;
    }

    clientErrors.custom_icon = undefined;
    form.custom_icon = file;
    clearLocalPreview();
    localPreviewUrl.value = URL.createObjectURL(file);
}

function openCreate() {
    editingId.value = null;
    iconSearch.value = '';
    clearLocalPreview();
    form.reset();
    form._method = 'post';
    form.platform = props.platforms[0] ?? 'facebook';
    form.icon = props.icons[0] ?? 'facebook';
    form.icon_color = '';
    form.is_active = true;
    modalOpen.value = true;
}

function openEdit(item: SocialLinkDto) {
    editingId.value = item.id;
    iconSearch.value = '';
    clearLocalPreview();
    form._method = 'put';
    form.row_no = item.row_no;
    form.platform = item.platform;
    form.icon = item.icon || item.platform;
    form.icon_color = item.icon_color ?? '';
    form.custom_icon_id = item.custom_icon_id ?? '';
    form.custom_icon = null;
    form.label = item.label;
    form.label_km = item.label_km ?? '';
    form.url = item.url;
    form.handle = item.handle ?? '';
    form.is_active = item.is_active;
    modalOpen.value = true;
}

function submit() {
    clientErrors.row_no = isNonNegativeInt(form.row_no) ?? undefined;
    clientErrors.label = isRequired(form.label) ?? undefined;
    clientErrors.url = isRequired(form.url) ?? undefined;
    if (
        clientErrors.row_no ||
        clientErrors.label ||
        clientErrors.url ||
        clientErrors.custom_icon
    ) {
        return;
    }

    if (editingId.value) {
        form.post(`/admin/social-links/${editingId.value}`, {
            forceFormData: true,
            onSuccess: () => {
                modalOpen.value = false;
                clearLocalPreview();
            },
        });
    } else {
        form.post('/admin/social-links', {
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
        <Head :title="t('admin.social_links')" />
        <template #header>
            <h1 class="text-lg font-bold text-[#0f3d2e] dark:text-[#e6f3eb]">
                {{ t('admin.social_links') }}
            </h1>
        </template>

        <DataTableToolbar
            v-model:search="table.search.value"
            :trashed="table.trashed.value"
            :trashed-count="trashedCount"
            :selected-count="table.selectedIds.value.length"
            :can-bulk-delete="can('social_links.bulk-delete')"
            :can-bulk-destroy="can('social_links.bulk-destroy')"
            :can-reorder="can('social_links.update')"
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
                    v-if="can('social_links.create')"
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
                                label="Platform"
                                column="platform"
                                :sort="table.sort.value"
                                :dir="table.dir.value"
                                @sort="table.toggleSort"
                            />
                        </th>
                        <th class="px-4 py-3">
                            <SortableHeader
                                label="Label & Handle"
                                column="label"
                                :sort="table.sort.value"
                                :dir="table.dir.value"
                                @sort="table.toggleSort"
                            />
                        </th>
                        <th class="px-4 py-3">URL</th>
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
                        v-for="item in socialLinks.data"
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
                                    :disabled="!can('social_links.update')"
                                    class="w-16 rounded-lg border border-[#e3ded2] px-2 py-1 text-xs font-semibold dark:border-slate-700 dark:bg-slate-800"
                                />
                                <button
                                    v-if="can('social_links.update')"
                                    type="button"
                                    title="Move Up"
                                    class="rounded p-1 hover:bg-[#f2efe8]"
                                    @click="table.bumpOrder(item.id, -1)"
                                >
                                    <ChevronUp class="h-3.5 w-3.5" />
                                </button>
                                <button
                                    v-if="can('social_links.update')"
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
                            <span
                                class="inline-flex items-center gap-1.5 rounded-full bg-[#e7f0ea] px-2.5 py-1 text-xs font-bold text-[#0f3d2e] uppercase dark:bg-slate-800 dark:text-emerald-300"
                            >
                                <img
                                    v-if="item.custom_icon?.url"
                                    :src="item.custom_icon.url"
                                    :alt="item.label"
                                    class="h-3.5 w-3.5 rounded-xs object-contain"
                                />
                                <SocialIcon
                                    v-else
                                    :name="item.icon || item.platform"
                                    size-class="h-3.5 w-3.5"
                                    :style="
                                        item.icon_color
                                            ? { color: item.icon_color }
                                            : undefined
                                    "
                                />
                                {{ item.platform }}
                            </span>
                        </td>
                        <td class="px-4 py-3">
                            <div class="font-bold text-[#162019]">
                                {{ item.label }}
                            </div>
                            <div class="text-xs text-[#55665a]">
                                {{ item.label_km || item.handle || '—' }}
                            </div>
                        </td>
                        <td class="px-4 py-3 text-xs">
                            <a
                                :href="item.url"
                                target="_blank"
                                rel="noopener noreferrer"
                                :title="item.url"
                                class="inline-flex items-center gap-1 text-[#1b6b4d] hover:underline"
                            >
                                <span class="max-w-[220px] truncate">{{
                                    item.url
                                }}</span>
                                <ExternalLink class="h-3 w-3 shrink-0" />
                            </a>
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
                                    v-if="can('social_links.update')"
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
                                        can('social_links.delete')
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
                                        can('social_links.restore')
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
                                    v-if="can('social_links.destroy')"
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
                    <tr v-if="socialLinks.data.length === 0">
                        <td
                            colspan="7"
                            class="px-4 py-10 text-center text-sm text-[#6d7c71]"
                        >
                            {{ t('common.no_records') }}
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <PaginationBar :links="socialLinks.links" />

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
                            {{
                                editingId
                                    ? 'Edit Social Media Link'
                                    : 'Add Social Media Link'
                            }}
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
                                    >Platform *</label
                                >
                                <select
                                    v-model="form.platform"
                                    class="w-full rounded-xl border border-[#e3ded2] px-3 py-2 text-sm uppercase"
                                >
                                    <option
                                        v-for="p in platforms"
                                        :key="p"
                                        :value="p"
                                    >
                                        {{ p }}
                                    </option>
                                </select>
                                <FieldError :message="form.errors.platform" />
                            </div>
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
                        </div>

                        <div>
                            <div
                                class="mb-2 flex flex-wrap items-center justify-between gap-2"
                            >
                                <label class="text-xs font-semibold"
                                    >Select Icon ({{
                                        filteredIcons.length
                                    }})</label
                                >
                                <div class="relative">
                                    <Search
                                        class="pointer-events-none absolute top-1/2 left-2.5 h-3.5 w-3.5 -translate-y-1/2 text-[#6d7c71]"
                                    />
                                    <input
                                        v-model="iconSearch"
                                        type="search"
                                        placeholder="Search icon..."
                                        class="w-44 rounded-lg border border-[#e3ded2] bg-[#faf8f4] py-1 pr-2.5 pl-8 text-xs"
                                    />
                                </div>
                            </div>
                            <div
                                class="grid max-h-40 grid-cols-5 gap-2 overflow-y-auto rounded-xl border border-[#eee9de] p-2 sm:grid-cols-8"
                            >
                                <button
                                    v-for="ic in filteredIcons"
                                    :key="ic"
                                    type="button"
                                    :title="ic"
                                    :class="[
                                        'flex h-10 items-center justify-center rounded-xl border transition',
                                        form.icon === ic &&
                                        !customIconPreviewUrl
                                            ? 'border-[#0f3d2e] bg-[#e7f0ea] text-[#0f3d2e] ring-2 ring-[#0f3d2e]/30 dark:border-emerald-400 dark:bg-emerald-950/60 dark:text-emerald-300'
                                            : 'border-[#e3ded2] bg-[#faf8f4] text-[#4e5d52] hover:border-[#1b6b4d] dark:border-slate-700 dark:bg-slate-800 dark:text-slate-300',
                                    ]"
                                    @click="
                                        form.icon = ic;
                                        clearCustomIcon();
                                    "
                                >
                                    <SocialIcon
                                        :name="ic"
                                        size-class="h-4 w-4"
                                    />
                                </button>
                            </div>
                            <FieldError :message="form.errors.icon" />
                        </div>

                        <!-- Icon Color Picker -->
                        <div>
                            <div
                                class="mb-1.5 flex items-center justify-between"
                            >
                                <label class="text-xs font-semibold"
                                    >Icon Color (Optional)</label
                                >
                                <span
                                    class="inline-flex items-center gap-1.5 rounded-lg bg-[#0f3d2e] px-2.5 py-1 text-[11px] font-semibold text-white"
                                >
                                    <SocialIcon
                                        :name="form.icon || form.platform"
                                        size-class="h-3.5 w-3.5"
                                        :style="{
                                            color: form.icon_color || '#d99b26',
                                        }"
                                    />
                                    <span>Preview</span>
                                </span>
                            </div>
                            <div class="flex flex-wrap items-center gap-2">
                                <input
                                    type="color"
                                    :value="form.icon_color || '#d99b26'"
                                    title="Pick icon color"
                                    class="h-9 w-11 cursor-pointer rounded-lg border border-[#e3ded2] bg-white p-0.5"
                                    @input="
                                        form.icon_color = (
                                            $event.target as HTMLInputElement
                                        ).value
                                    "
                                />
                                <input
                                    v-model="form.icon_color"
                                    type="text"
                                    placeholder="#d99b26 (Default)"
                                    class="w-36 rounded-xl border border-[#e3ded2] px-3 py-1.5 font-mono text-xs"
                                />
                                <button
                                    v-for="preset in [
                                        '#1877F2',
                                        '#229ED9',
                                        '#FF0000',
                                        '#E4405F',
                                        '#0A66C2',
                                        '#25D366',
                                        '#d99b26',
                                        '#ffffff',
                                    ]"
                                    :key="preset"
                                    type="button"
                                    :title="preset"
                                    :style="{ backgroundColor: preset }"
                                    class="h-6 w-6 rounded-full border border-[#d6d0c4] shadow-2xs transition hover:scale-110"
                                    @click="form.icon_color = preset"
                                />
                                <button
                                    v-if="form.icon_color"
                                    type="button"
                                    title="Reset to default color"
                                    class="rounded-lg border border-[#e3ded2] px-2.5 py-1 text-[11px] font-semibold text-[#55665a] hover:bg-[#f2efe8]"
                                    @click="form.icon_color = ''"
                                >
                                    Default
                                </button>
                            </div>
                            <FieldError :message="form.errors.icon_color" />
                        </div>

                        <div>
                            <label class="mb-1.5 block text-xs font-semibold"
                                >Or Upload Custom Icon Image (Optional)</label
                            >
                            <div
                                class="flex items-center gap-3 rounded-xl border border-[#e3ded2] bg-[#faf8f4] p-2.5"
                            >
                                <div
                                    class="flex h-12 w-12 shrink-0 items-center justify-center overflow-hidden rounded-xl border border-[#e3ded2] bg-white"
                                >
                                    <img
                                        v-if="customIconPreviewUrl"
                                        :src="customIconPreviewUrl"
                                        alt="Custom Icon"
                                        class="h-full w-full object-contain p-1"
                                    />
                                    <ImagePlus
                                        v-else
                                        class="h-4 w-4 text-[#6d7c71]"
                                    />
                                </div>
                                <div class="min-w-0 flex-1 space-y-1.5">
                                    <div class="flex flex-wrap gap-2">
                                        <label
                                            title="Upload Custom Icon"
                                            class="inline-flex cursor-pointer items-center gap-1.5 rounded-lg bg-[#0f3d2e] px-2.5 py-1 text-xs font-bold text-white hover:bg-[#14533c]"
                                        >
                                            <ImagePlus class="h-3.5 w-3.5" />
                                            <span>Upload Icon</span>
                                            <input
                                                type="file"
                                                accept="image/jpeg,image/png,image/webp"
                                                class="hidden"
                                                @change="onCustomIconSelected"
                                            />
                                        </label>
                                        <button
                                            v-if="customIconPreviewUrl"
                                            type="button"
                                            title="Remove Custom Icon"
                                            class="inline-flex items-center gap-1 rounded-lg border border-red-200 px-2 py-1 text-xs font-semibold text-red-700 hover:bg-red-50"
                                            @click="clearCustomIcon"
                                        >
                                            <X class="h-3 w-3" />
                                            <span>Remove</span>
                                        </button>
                                    </div>
                                    <select
                                        v-model="form.custom_icon_id"
                                        class="w-full rounded-lg border border-[#e3ded2] bg-white px-2 py-1 text-xs"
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
                                            clientErrors.custom_icon ||
                                            form.errors.custom_icon ||
                                            form.errors.custom_icon_id
                                        "
                                    />
                                </div>
                            </div>
                        </div>

                        <div class="grid gap-3 sm:grid-cols-2">
                            <div>
                                <label class="mb-1 block text-xs font-semibold"
                                    >Label (EN) *</label
                                >
                                <input
                                    v-model="form.label"
                                    type="text"
                                    placeholder="Facebook"
                                    class="w-full rounded-xl border border-[#e3ded2] px-3 py-2 text-sm"
                                />
                                <FieldError
                                    :message="
                                        clientErrors.label || form.errors.label
                                    "
                                />
                            </div>
                            <div>
                                <label class="mb-1 block text-xs font-semibold"
                                    >Label (KM)</label
                                >
                                <input
                                    v-model="form.label_km"
                                    type="text"
                                    placeholder="ហ្វេសប៊ុក"
                                    class="w-full rounded-xl border border-[#e3ded2] px-3 py-2 text-sm"
                                />
                            </div>
                        </div>

                        <div>
                            <label class="mb-1 block text-xs font-semibold"
                                >Profile / Channel URL *</label
                            >
                            <input
                                v-model="form.url"
                                type="url"
                                placeholder="https://facebook.com/bongdinagro"
                                class="w-full rounded-xl border border-[#e3ded2] px-3 py-2 text-sm"
                            />
                            <FieldError
                                :message="clientErrors.url || form.errors.url"
                            />
                        </div>

                        <div>
                            <label class="mb-1 block text-xs font-semibold"
                                >Handle / Username (Optional)</label
                            >
                            <input
                                v-model="form.handle"
                                type="text"
                                placeholder="@bongdinagro"
                                class="w-full rounded-xl border border-[#e3ded2] px-3 py-2 text-sm"
                            />
                        </div>

                        <label
                            class="flex items-center gap-2 text-sm font-medium"
                        >
                            <input
                                v-model="form.is_active"
                                type="checkbox"
                                class="h-4 w-4 rounded"
                            />
                            <span>Active on Public Website</span>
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
