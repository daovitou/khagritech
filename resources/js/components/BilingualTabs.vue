<script setup lang="ts">
import { computed } from 'vue';
import type { LocaleCode } from '@/types';

const props = defineProps<{
    modelValue: LocaleCode;
    errors?: Record<string, string>;
}>();

const emit = defineEmits<{
    (e: 'update:modelValue', val: LocaleCode): void;
}>();

const kmErrorCount = computed(() => {
    if (!props.errors) {
        return 0;
    }
    return Object.keys(props.errors).filter((key) =>
        key.startsWith('translations.km.'),
    ).length;
});

const enErrorCount = computed(() => {
    if (!props.errors) {
        return 0;
    }
    return Object.keys(props.errors).filter((key) =>
        key.startsWith('translations.en.'),
    ).length;
});
</script>

<template>
    <div
        class="inline-flex rounded-xl border border-[#e3ded2] bg-[#f2efe8] p-1"
    >
        <button
            type="button"
            :class="[
                'flex items-center gap-2 rounded-lg px-4 py-1.5 text-sm font-semibold transition',
                modelValue === 'km'
                    ? 'bg-white text-[#0f3d2e] shadow-xs'
                    : 'text-[#4e5d52] hover:text-[#0f3d2e]',
            ]"
            @click="emit('update:modelValue', 'km')"
        >
            <span>ភាសាខ្មែរ (KM)</span>
            <span
                v-if="kmErrorCount > 0"
                class="inline-flex h-5 min-w-5 items-center justify-center rounded-full bg-red-600 px-1.5 text-[11px] font-bold text-white"
            >
                {{ kmErrorCount }}
            </span>
        </button>

        <button
            type="button"
            :class="[
                'flex items-center gap-2 rounded-lg px-4 py-1.5 text-sm font-semibold transition',
                modelValue === 'en'
                    ? 'bg-white text-[#0f3d2e] shadow-xs'
                    : 'text-[#4e5d52] hover:text-[#0f3d2e]',
            ]"
            @click="emit('update:modelValue', 'en')"
        >
            <span>English (EN)</span>
            <span
                v-if="enErrorCount > 0"
                class="inline-flex h-5 min-w-5 items-center justify-center rounded-full bg-red-600 px-1.5 text-[11px] font-bold text-white"
            >
                {{ enErrorCount }}
            </span>
        </button>
    </div>
</template>
