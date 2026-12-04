<script setup lang="ts">
import { ArrowDown, ArrowUp, ArrowUpDown } from 'lucide-vue-next';

defineProps<{
    label: string;
    column: string;
    sort: string;
    dir: 'asc' | 'desc';
}>();

const emit = defineEmits<{
    (e: 'sort', column: string): void;
}>();
</script>

<template>
    <button
        type="button"
        :title="`Sort by ${label}`"
        class="inline-flex items-center gap-1.5 font-bold uppercase transition hover:text-[#0f3d2e] dark:hover:text-white"
        :class="
            sort === column
                ? 'text-[#0f3d2e] dark:text-emerald-300'
                : 'text-[#4e5d52] dark:text-[#a5cbb4]'
        "
        @click="emit('sort', column)"
    >
        <span>{{ label }}</span>
        <ArrowUp
            v-if="sort === column && dir === 'asc'"
            class="h-3.5 w-3.5 shrink-0"
        />
        <ArrowDown
            v-else-if="sort === column && dir === 'desc'"
            class="h-3.5 w-3.5 shrink-0"
        />
        <ArrowUpDown v-else class="h-3.5 w-3.5 shrink-0 opacity-50" />
    </button>
</template>
