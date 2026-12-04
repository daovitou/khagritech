<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { ArrowLeft } from 'lucide-vue-next';
import RichContent from '@/components/RichContent.vue';
import { useI18n } from '@/composables/useI18n';
import PublicLayout from '@/layouts/PublicLayout.vue';
import type { CaseStudyDto } from '@/types';

defineProps<{
    caseStudy: CaseStudyDto;
}>();

const { t, locale } = useI18n();
</script>

<template>
    <PublicLayout>
        <Head :title="caseStudy.title" />
        <div class="mx-auto max-w-4xl px-4 py-12 sm:px-6 lg:px-8">
            <Link
                :href="`/${locale}/case-studies`"
                class="inline-flex items-center gap-1.5 text-sm font-semibold text-[#1b6b4d] hover:underline"
            >
                <ArrowLeft class="h-4 w-4" />
                <span>{{ t('trials.title') }}</span>
            </Link>

            <div
                class="mt-6 rounded-3xl border border-[#e3ded2] bg-white p-8 shadow-xs"
            >
                <div class="flex flex-wrap items-center gap-2">
                    <span
                        class="rounded-full bg-[#e7f0ea] px-3 py-1 text-xs font-bold text-[#0f3d2e]"
                        >{{ caseStudy.province }}</span
                    >
                    <span
                        v-if="caseStudy.crop"
                        class="rounded-full bg-[#f2efe8] px-3 py-1 text-xs font-semibold"
                        >{{ caseStudy.crop.name }}</span
                    >
                    <span
                        v-if="caseStudy.yield_increase_percent"
                        class="rounded-full bg-amber-100 px-3 py-1 text-xs font-extrabold text-amber-800"
                    >
                        +{{ caseStudy.yield_increase_percent }}%
                        {{ t('trials.yield_gain') }}
                    </span>
                </div>

                <h1
                    class="mt-4 text-2xl font-extrabold text-[#162019] sm:text-3xl"
                >
                    {{ caseStudy.title }}
                </h1>
                <p
                    v-if="caseStudy.farmer_or_farm_name"
                    class="mt-1 text-sm font-semibold text-[#1b6b4d]"
                >
                    {{ caseStudy.farmer_or_farm_name }}
                </p>

                <div class="mt-6 grid gap-5">
                    <div
                        v-if="caseStudy.challenge"
                        class="rounded-2xl bg-[#faf8f4] p-5"
                    >
                        <h2 class="text-sm font-bold text-[#0f3d2e]">
                            {{ t('trials.challenge') }}
                        </h2>
                        <RichContent
                            :content="caseStudy.challenge"
                            class="mt-2 text-sm"
                        />
                    </div>
                    <div
                        v-if="caseStudy.solution"
                        class="rounded-2xl bg-[#e7f0ea]/60 p-5"
                    >
                        <h2 class="text-sm font-bold text-[#0f3d2e]">
                            {{ t('trials.solution') }}
                        </h2>
                        <RichContent
                            :content="caseStudy.solution"
                            class="mt-2 text-sm"
                        />
                    </div>
                    <div
                        v-if="caseStudy.results"
                        class="rounded-2xl border border-amber-200 bg-amber-50/70 p-5"
                    >
                        <h2 class="text-sm font-bold text-amber-900">
                            {{ t('trials.results') }}
                        </h2>
                        <RichContent
                            :content="caseStudy.results"
                            class="mt-2 text-sm"
                        />
                    </div>
                </div>

                <div
                    v-if="caseStudy.product"
                    class="mt-6 flex items-center justify-between rounded-2xl border border-[#e3ded2] p-4"
                >
                    <div>
                        <div class="text-xs text-[#6d7c71]">
                            Recommended Product
                        </div>
                        <div class="font-bold text-[#0f3d2e]">
                            {{ caseStudy.product.name }}
                        </div>
                    </div>
                    <Link
                        :href="`/${locale}/products/${caseStudy.product.slug}`"
                        class="rounded-xl bg-[#0f3d2e] px-4 py-2 text-xs font-bold text-white"
                    >
                        {{ t('common.view_details') }}
                    </Link>
                </div>
            </div>
        </div>
    </PublicLayout>
</template>
