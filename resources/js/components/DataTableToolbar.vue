<script setup lang="ts">
import { ArrowUpDown, Flame, Search, Trash2 } from 'lucide-vue-next';
import { useI18n } from '@/composables/useI18n';

withDefaults(
    defineProps<{
        search: string;
        trashed: string;
        trashedCount: number;
        selectedCount: number;
        canBulkDelete?: boolean;
        canBulkDestroy?: boolean;
        canReorder?: boolean;
        hasOrderChanges?: boolean;
        reorderProcessing?: boolean;
    }>(),
    {
        canBulkDelete: false,
        canBulkDestroy: false,
        canReorder: false,
        hasOrderChanges: false,
        reorderProcessing: false,
    },
);

const emit = defineEmits<{
    (e: 'update:search', val: string): void;
    (e: 'update:trashed', val: string): void;
    (e: 'search'): void;
    (e: 'bulk-delete'): void;
    (e: 'bulk-destroy'): void;
    (e: 'save-order'): void;
}>();

const { t } = useI18n();
</script>

<template>
    <div
        class="flex flex-col gap-3 rounded-2xl border border-[#e3ded2] bg-white p-4 shadow-xs lg:flex-row lg:items-center lg:justify-between"
    >
        <div class="flex flex-wrap items-center gap-2">
            <div
                class="inline-flex rounded-xl border border-[#e3ded2] bg-[#f2efe8] p-1"
            >
                <button
                    type="button"
                    :title="t('common.active_items')"
                    :class="[
                        'rounded-lg px-3.5 py-1.5 text-xs font-semibold transition',
                        trashed !== 'only'
                            ? 'bg-white text-[#0f3d2e] shadow-xs'
                            : 'text-[#4e5d52]',
                    ]"
                    @click="emit('update:trashed', 'without')"
                >
                    {{ t('common.active_items') }}
                </button>
                <button
                    type="button"
                    :title="t('common.trash_items')"
                    :class="[
                        'flex items-center gap-1.5 rounded-lg px-3.5 py-1.5 text-xs font-semibold transition',
                        trashed === 'only'
                            ? 'bg-white text-red-700 shadow-xs'
                            : 'text-[#4e5d52]',
                    ]"
                    @click="emit('update:trashed', 'only')"
                >
                    <Trash2 class="h-3.5 w-3.5" />
                    <span>{{ t('common.trash_items') }}</span>
                    <span
                        class="rounded-full bg-[#e3ded2] px-1.5 py-0.5 text-[10px] font-bold text-[#162019]"
                    >
                        {{ trashedCount }}
                    </span>
                </button>
            </div>

            <form
                class="relative flex items-center"
                @submit.prevent="emit('search')"
            >
                <Search
                    class="pointer-events-none absolute left-3 h-4 w-4 text-[#6d7c71]"
                />
                <input
                    :value="search"
                    type="search"
                    :placeholder="t('common.search')"
                    class="w-56 rounded-xl border border-[#e3ded2] bg-[#faf8f4] py-2 pr-3 pl-9 text-sm text-[#162019] outline-hidden transition focus:border-[#1b6b4d] focus:bg-white sm:w-64"
                    @input="
                        emit(
                            'update:search',
                            ($event.target as HTMLInputElement).value,
                        )
                    "
                />
            </form>
        </div>

        <div class="flex flex-wrap items-center gap-2">
            <button
                v-if="canReorder && hasOrderChanges"
                type="button"
                title="Save row_no Order"
                :disabled="reorderProcessing"
                class="inline-flex items-center gap-1.5 rounded-xl bg-[#d99b26] px-3.5 py-2 text-xs font-semibold text-white transition hover:bg-[#b87e14] disabled:opacity-50"
                @click="emit('save-order')"
            >
                <ArrowUpDown class="h-3.5 w-3.5" />
                <span>{{
                    reorderProcessing
                        ? t('common.loading')
                        : 'Save row_no Order'
                }}</span>
            </button>

            <template v-if="selectedCount > 0">
                <span
                    class="rounded-lg bg-[#e7f0ea] px-2.5 py-1 text-xs font-semibold text-[#0f3d2e]"
                >
                    {{ selectedCount }} selected
                </span>

                <button
                    v-if="trashed !== 'only' && canBulkDelete"
                    type="button"
                    :title="t('common.bulk_delete')"
                    class="inline-flex items-center gap-1.5 rounded-xl bg-amber-600 px-3.5 py-2 text-xs font-semibold text-white transition hover:bg-amber-700"
                    @click="emit('bulk-delete')"
                >
                    <Trash2 class="h-3.5 w-3.5" />
                    <span>{{ t('common.bulk_delete') }}</span>
                </button>

                <button
                    v-if="canBulkDestroy"
                    type="button"
                    :title="t('common.bulk_destroy')"
                    class="inline-flex items-center gap-1.5 rounded-xl bg-red-600 px-3.5 py-2 text-xs font-semibold text-white transition hover:bg-red-700"
                    @click="emit('bulk-destroy')"
                >
                    <Flame class="h-3.5 w-3.5" />
                    <span>{{ t('common.bulk_destroy') }}</span>
                </button>
            </template>

            <slot name="actions" />
        </div>
    </div>
</template>
