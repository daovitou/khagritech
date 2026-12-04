<script setup lang="ts">
defineProps<{
    locale: 'km' | 'en';
}>();
</script>

<template>
    <svg
        v-if="locale === 'km'"
        viewBox="0 0 24 16"
        class="h-3.5 w-5 shrink-0 rounded-[3px] shadow-2xs ring-1 ring-black/10"
        aria-hidden="true"
    >
        <rect width="24" height="16" fill="#032EA1" />
        <rect y="3.5" width="24" height="9" fill="#E00025" />
        <!-- Simplified Angkor Wat 3-tower silhouette -->
        <path
            d="M7.5 11.2h9v-1h-.8V8.4h-.8V7.1l-.7-.8-.7.8v1.3h-.6V6.2l-.9-1.1-.9 1.1v2.2h-.6V7.1l-.7-.8-.7.8v1.3h-.8v1.8h-.8v1z"
            fill="#FFFFFF"
        />
    </svg>
    <svg
        v-else
        viewBox="0 0 24 16"
        class="h-3.5 w-5 shrink-0 rounded-[3px] shadow-2xs ring-1 ring-black/10"
        aria-hidden="true"
    >
        <rect width="24" height="16" fill="#012169" />
        <path d="M0 0L24 16M24 0L0 16" stroke="#FFFFFF" stroke-width="2.8" />
        <path d="M0 0L24 16M24 0L0 16" stroke="#C8102E" stroke-width="1.4" />
        <path d="M12 0V16M0 8H24" stroke="#FFFFFF" stroke-width="4.4" />
        <path d="M12 0V16M0 8H24" stroke="#C8102E" stroke-width="2.4" />
    </svg>
</template>
