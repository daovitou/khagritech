<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import RichContent from '@/components/RichContent.vue';
import { useI18n } from '@/composables/useI18n';
import PublicLayout from '@/layouts/PublicLayout.vue';
import type { SitePageDto } from '@/types';

defineProps<{
    page: SitePageDto | null;
}>();

const { t, isKm } = useI18n();
</script>

<template>
    <PublicLayout>
        <Head :title="page?.meta_title || page?.title || t('nav.privacy')" />
        <section class="mx-auto max-w-4xl px-4 py-14 sm:px-6 lg:px-8">
            <div
                class="rounded-3xl border border-[#e3ded2] bg-white p-8 shadow-xs dark:border-slate-800 dark:bg-slate-900"
            >
                <h1
                    class="text-2xl font-bold text-[#0f3d2e] dark:text-[#e6f3eb]"
                >
                    {{ page?.title || t('nav.privacy') }}
                </h1>
                <p
                    v-if="page?.subtitle"
                    class="mt-2 text-sm text-[#4e5d52] dark:text-slate-400"
                >
                    {{ page.subtitle }}
                </p>
                <div
                    class="mt-6 space-y-5 text-sm leading-relaxed text-[#2c3a30] dark:text-slate-300"
                >
                    <RichContent v-if="page?.content" :content="page.content" />
                    <p v-else>
                        {{
                            isKm
                                ? 'បងដី អាហ្គ្រោ គោរពភាពឯកជនរបស់អតិថិជន កសិករ និងតំណាងចែកចាយ។'
                                : 'Bong Din Agro respects the privacy of farmers, agronomists, and distribution partners.'
                        }}
                    </p>

                    <div
                        v-for="(sec, index) in page?.sections ?? []"
                        :key="index"
                        class="rounded-2xl border border-[#eee9de] bg-[#faf8f4] p-5 dark:border-slate-800 dark:bg-slate-800/50"
                    >
                        <h2
                            class="font-bold text-[#0f3d2e] dark:text-emerald-300"
                        >
                            {{ sec.title }}
                        </h2>
                        <p class="mt-2 whitespace-pre-line">{{ sec.body }}</p>
                    </div>
                </div>
            </div>
        </section>
    </PublicLayout>
</template>
