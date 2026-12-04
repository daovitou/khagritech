<script setup lang="ts">
defineProps<{
    message?: string | null;
}>();
</script>

<template>
    <p
        v-if="message"
        class="mt-1.5 text-xs font-medium text-red-600"
        role="alert"
    >
        {{ message }}
    </p>
</template>
