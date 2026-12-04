<script setup lang="ts">
import { computed } from 'vue';

const props = defineProps<{
    content: string | null | undefined;
}>();

const hasHtml = computed(() =>
    Boolean(props.content && /<[a-z][\s\S]*>/i.test(props.content)),
);

const sanitizedHtml = computed(() => {
    if (!props.content) {
        return '';
    }

    return props.content
        .replace(/<script[\s\S]*?>[\s\S]*?<\/script>/gi, '')
        .replace(/<iframe[\s\S]*?>[\s\S]*?<\/iframe>/gi, '')
        .replace(/\son\w+\s*=\s*(['"]).*?\1/gi, '')
        .replace(/javascript:/gi, '');
});
</script>

<template>
    <div v-if="content">
        <div
            v-if="hasHtml"
            class="rich-content text-base leading-relaxed text-[#2c3a30] dark:text-slate-300"
            v-html="sanitizedHtml"
        />
        <div
            v-else
            class="text-base leading-relaxed whitespace-pre-line text-[#2c3a30] dark:text-slate-300"
        >
            {{ content }}
        </div>
    </div>
</template>
