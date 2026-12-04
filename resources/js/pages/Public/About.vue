<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { Award, Building2, CheckCircle2, ShieldCheck } from 'lucide-vue-next';
import { computed } from 'vue';
import RichContent from '@/components/RichContent.vue';
import { useI18n } from '@/composables/useI18n';
import PublicLayout from '@/layouts/PublicLayout.vue';
import type { SitePageDto } from '@/types';

const props = defineProps<{
    page: SitePageDto | null;
    metrics: {
        products: number;
        dealers: number;
    };
}>();

const { t, isKm, locale } = useI18n();

const pageTitle = computed(
    () =>
        props.page?.title ||
        (isKm.value
            ? 'អំពីក្រុមហ៊ុន បងដី អាហ្គ្រោ និងបេសកកម្មកសិកម្មកម្ពុជា'
            : 'About Bong Din Agro & Our Mission for Cambodian Soils'),
);

const pageSubtitle = computed(
    () =>
        props.page?.subtitle ||
        (isKm.value
            ? 'យើងប្តេជ្ញាផ្តល់ជីកសិកម្មដែលមានគុណភាពត្រឹមត្រូវតាមស្តង់ដារបច្ចេកទេស និងការប្រឹក្សាអាហារូបត្ថម្ភដំណាំដោយផ្ទាល់ដល់កសិករ។'
            : 'We formulate, import, and distribute precision NPK compounds, bio-organic soil conditioners, and micronutrient solutions engineered specifically for tropical Cambodian soils.'),
);
</script>

<template>
    <PublicLayout>
        <Head :title="page?.meta_title || pageTitle" />

        <section class="bg-[#0f3d2e] py-16 text-white">
            <div class="mx-auto max-w-5xl px-4 sm:px-6 lg:px-8">
                <span
                    class="rounded-full bg-white/10 px-3.5 py-1 text-xs font-semibold text-[#d99b26]"
                >
                    {{ t('app.name') }}
                </span>
                <h1 class="mt-4 text-3xl font-extrabold sm:text-4xl">
                    {{ pageTitle }}
                </h1>
                <p class="mt-4 max-w-3xl text-base text-[#cfe2d6]">
                    {{ pageSubtitle }}
                </p>
            </div>
        </section>

        <section
            v-if="page?.content"
            class="mx-auto mt-10 max-w-5xl px-4 sm:px-6 lg:px-8"
        >
            <div
                class="rounded-3xl border border-[#e3ded2] bg-white p-8 dark:border-slate-800 dark:bg-slate-900"
            >
                <RichContent :content="page.content" />
            </div>
        </section>

        <section
            class="mx-auto mt-10 grid max-w-5xl gap-6 px-4 sm:px-6 md:grid-cols-2 lg:px-8"
        >
            <div
                v-for="(sec, index) in page?.sections ?? []"
                :key="index"
                class="rounded-3xl border border-[#e3ded2] bg-white p-6 dark:border-slate-800 dark:bg-slate-900"
            >
                <component
                    :is="
                        index % 3 === 0
                            ? Building2
                            : index % 3 === 1
                              ? ShieldCheck
                              : Award
                    "
                    class="h-7 w-7 text-[#1b6b4d] dark:text-emerald-400"
                />
                <h2
                    class="mt-4 text-lg font-bold text-[#0f3d2e] dark:text-[#e6f3eb]"
                >
                    {{ sec.title }}
                </h2>
                <p
                    class="mt-2 text-sm leading-relaxed text-[#4e5d52] dark:text-slate-300"
                >
                    {{ sec.body }}
                </p>
            </div>
        </section>

        <section class="mx-auto mt-10 max-w-5xl px-4 pb-12 sm:px-6 lg:px-8">
            <div
                class="rounded-3xl border border-[#e3ded2] bg-white p-8 dark:border-slate-800 dark:bg-slate-900"
            >
                <h2
                    class="text-xl font-bold text-[#0f3d2e] dark:text-[#e6f3eb]"
                >
                    {{ isKm ? 'បណ្តាញ និងសមិទ្ធផលបច្ចុប្បន្ន' : 'Nationwide Footprint' }}
                </h2>
                <ul
                    class="mt-4 space-y-3 text-sm text-[#2c3a30] dark:text-slate-300"
                >
                    <li class="flex items-start gap-2.5">
                        <CheckCircle2
                            class="mt-0.5 h-4 w-4 shrink-0 text-[#1b6b4d] dark:text-emerald-400"
                        />
                        <span>
                            {{ metrics.products }}
                            {{
                                isKm
                                    ? 'រូបមន្តផលិតផល និង'
                                    : 'active nutrition formulas across'
                            }}
                            {{ metrics.dealers }}+
                            {{
                                isKm
                                    ? 'ដេប៉ូចែកចាយផ្លូវការ។'
                                    : 'authorized provincial hubs.'
                            }}
                        </span>
                    </li>
                </ul>

                <div class="mt-6">
                    <Link
                        :href="`/${locale}/contact`"
                        class="inline-flex rounded-xl bg-[#0f3d2e] px-5 py-2.5 text-sm font-semibold text-white hover:bg-[#14533c]"
                    >
                        {{ t('hero.cta_secondary') }}
                    </Link>
                </div>
            </div>
        </section>
    </PublicLayout>
</template>
