<script setup lang="ts">
import { Head, Link, router } from '@inertiajs/vue3';
import { ArrowRight, FlaskConical } from 'lucide-vue-next';
import { ref, watch } from 'vue';
import PaginationBar from '@/components/PaginationBar.vue';
import { useI18n } from '@/composables/useI18n';
import PublicLayout from '@/layouts/PublicLayout.vue';
import type { CaseStudyDto, Paginated } from '@/types';

const props = defineProps<{
    caseStudies: Paginated<CaseStudyDto>;
    provinces: string[];
    filters: {
        province: string;
    };
}>();

const { t, locale } = useI18n();
const province = ref(props.filters.province);

watch(province, () => {
    router.get(
        `/${locale.value}/case-studies`,
        { province: province.value || undefined },
        { preserveState: true, replace: true },
    );
});
</script>

<template>
    <PublicLayout>
        <Head :title="t('trials.title')" />

        <section class="bg-[#0f3d2e] py-12 text-white">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <h1 class="text-2xl font-extrabold sm:text-4xl">
                    {{ t('trials.title') }}
                </h1>
                <p class="mt-2 text-sm text-[#cfe2d6]">
                    {{ t('home.trials_sub') }}
                </p>
            </div>
        </section>

        <section class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8">
            <div
                class="flex items-center justify-between rounded-2xl border border-[#e3ded2] bg-white p-4"
            >
                <div
                    class="flex items-center gap-2 text-sm font-semibold text-[#0f3d2e]"
                >
                    <FlaskConical class="h-4 w-4" />
                    <span
                        >{{ caseStudies.meta.total }}
                        {{ t('trials.title') }}</span
                    >
                </div>
                <select
                    v-model="province"
                    class="rounded-xl border border-[#e3ded2] bg-[#faf8f4] px-3 py-2 text-sm"
                >
                    <option value="">{{ t('dealers.all_provinces') }}</option>
                    <option v-for="prov in provinces" :key="prov" :value="prov">
                        {{ prov }}
                    </option>
                </select>
            </div>

            <div class="mt-8 grid gap-6 md:grid-cols-3">
                <article
                    v-for="study in caseStudies.data"
                    :key="study.id"
                    class="flex flex-col justify-between rounded-3xl border border-[#e3ded2] bg-white p-6 shadow-xs"
                >
                    <div>
                        <div class="flex items-center justify-between gap-2">
                            <span
                                class="rounded-full bg-[#e7f0ea] px-3 py-1 text-xs font-bold text-[#0f3d2e]"
                                >{{ study.province }}</span
                            >
                            <span
                                v-if="study.yield_increase_percent"
                                class="rounded-full bg-amber-100 px-3 py-1 text-xs font-extrabold text-amber-800"
                            >
                                +{{ study.yield_increase_percent }}%
                            </span>
                        </div>
                        <h2 class="mt-4 text-lg font-bold text-[#162019]">
                            {{ study.title }}
                        </h2>
                        <p class="mt-1 text-xs font-medium text-[#1b6b4d]">
                            {{ study.farmer_or_farm_name }}
                        </p>
                        <p class="mt-2 line-clamp-3 text-sm text-[#4e5d52]">
                            {{ study.summary }}
                        </p>
                    </div>
                    <Link
                        :href="`/${locale}/case-studies/${study.slug}`"
                        class="mt-5 inline-flex items-center gap-1 text-sm font-bold text-[#0f3d2e] hover:text-[#1b6b4d]"
                    >
                        <span>{{ t('common.view_details') }}</span>
                        <ArrowRight class="h-4 w-4" />
                    </Link>
                </article>
            </div>

            <PaginationBar :links="caseStudies.links" />
        </section>
    </PublicLayout>
</template>
