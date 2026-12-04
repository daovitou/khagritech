<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import type { PaginationLink } from '@/types';

defineProps<{
    links: PaginationLink[];
}>();
</script>

<template>
    <nav
        v-if="links.length > 3"
        class="mt-6 flex flex-wrap items-center justify-center gap-1.5"
        aria-label="Pagination"
    >
        <template v-for="(link, idx) in links" :key="idx">
            <Link
                v-if="link.url"
                :href="link.url"
                preserve-scroll
                :class="[
                    'rounded-xl px-3.5 py-2 text-xs font-semibold transition',
                    link.active
                        ? 'bg-[#0f3d2e] text-white'
                        : 'border border-[#e3ded2] bg-white text-[#2c3a30] hover:bg-[#e7f0ea]',
                ]"
            >
                <span v-html="link.label" />
            </Link>
            <span
                v-else
                class="rounded-xl border border-transparent px-3.5 py-2 text-xs text-[#9aa89e]"
                v-html="link.label"
            />
        </template>
    </nav>
</template>
