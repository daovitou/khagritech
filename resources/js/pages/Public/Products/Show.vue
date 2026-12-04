<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import {
    ArrowLeft,
    Download,
    Package,
    ShieldAlert,
    Sprout,
} from 'lucide-vue-next';
import RichContent from '@/components/RichContent.vue';
import { useI18n } from '@/composables/useI18n';
import PublicLayout from '@/layouts/PublicLayout.vue';
import type { ProductDto } from '@/types';

defineProps<{
    product: ProductDto;
    galleryImages: Array<{ id: string; url: string; alt: string }>;
    relatedProducts: ProductDto[];
}>();

const { t, locale, isKm } = useI18n();
</script>

<template>
    <PublicLayout>
        <Head :title="product.meta_title || product.name" />

        <div class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8">
            <Link
                :href="`/${locale}/products`"
                class="inline-flex items-center gap-1.5 text-sm font-semibold text-[#1b6b4d] hover:underline"
            >
                <ArrowLeft class="h-4 w-4" />
                <span>{{ t('products.title') }}</span>
            </Link>

            <div class="mt-6 grid gap-8 lg:grid-cols-12">
                <div class="lg:col-span-5">
                    <div
                        class="overflow-hidden rounded-3xl border border-[#e3ded2] bg-white p-4"
                    >
                        <img
                            v-if="product.primary_image"
                            :src="product.primary_image.url"
                            :alt="product.name"
                            class="h-80 w-full rounded-2xl object-cover"
                        />
                        <div
                            v-else
                            class="flex h-80 flex-col items-center justify-center rounded-2xl bg-gradient-to-br from-[#e7f0ea] to-[#f2efe8] text-[#0f3d2e]"
                        >
                            <Sprout class="h-16 w-16 text-[#1b6b4d]" />
                            <div class="mt-3 text-lg font-extrabold">
                                {{ product.npk_formula }}
                            </div>
                            <div
                                class="mt-1 text-xs font-medium text-[#4e5d52]"
                            >
                                {{ product.sku }}
                            </div>
                        </div>

                        <div
                            v-if="galleryImages.length > 0"
                            class="mt-3 grid grid-cols-4 gap-2"
                        >
                            <img
                                v-for="img in galleryImages"
                                :key="img.id"
                                :src="img.url"
                                :alt="img.alt"
                                loading="lazy"
                                class="h-16 w-full rounded-xl border border-[#e3ded2] object-cover"
                            />
                        </div>
                    </div>
                </div>

                <div class="lg:col-span-7">
                    <div class="flex flex-wrap items-center gap-2">
                        <span
                            class="rounded-full bg-[#e7f0ea] px-3 py-1 text-xs font-bold text-[#0f3d2e]"
                        >
                            {{ product.category?.name }}
                        </span>
                        <span
                            v-if="product.npk_formula"
                            class="rounded-full bg-amber-100 px-3 py-1 text-xs font-bold text-amber-800"
                        >
                            {{ product.npk_formula }}
                        </span>
                        <span class="text-xs font-semibold text-[#6d7c71]"
                            >SKU: {{ product.sku }}</span
                        >
                    </div>

                    <h1
                        class="mt-4 text-2xl font-extrabold text-[#162019] sm:text-4xl"
                    >
                        {{ product.name }}
                    </h1>
                    <p class="mt-3 text-base text-[#4e5d52]">
                        {{ product.short_description }}
                    </p>

                    <RichContent
                        v-if="product.description"
                        :content="product.description"
                        class="mt-5 text-sm"
                    />

                    <!-- Packaging Variants -->
                    <div
                        v-if="product.packaging_variants.length > 0"
                        class="mt-6"
                    >
                        <h2
                            class="flex items-center gap-2 text-sm font-bold text-[#0f3d2e]"
                        >
                            <Package class="h-4 w-4" />
                            <span>{{ t('products.packaging') }}</span>
                        </h2>
                        <div class="mt-3 flex flex-wrap gap-2.5">
                            <div
                                v-for="(
                                    variant, idx
                                ) in product.packaging_variants"
                                :key="idx"
                                class="rounded-2xl border border-[#e3ded2] bg-white px-4 py-2.5"
                            >
                                <div class="text-sm font-bold text-[#0f3d2e]">
                                    {{ variant.size }} {{ variant.unit }}
                                </div>
                                <div
                                    v-if="variant.price_note"
                                    class="text-[11px] text-[#55665a]"
                                >
                                    {{ variant.price_note }}
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="mt-8 flex flex-wrap gap-3">
                        <Link
                            :href="`/${locale}/contact?product=${product.id}`"
                            class="rounded-2xl bg-[#0f3d2e] px-6 py-3.5 text-sm font-bold text-white shadow-sm transition hover:bg-[#14533c]"
                        >
                            {{ t('products.inquire_cta') }}
                        </Link>
                        <a
                            v-if="product.brochure_media"
                            :href="product.brochure_media.url"
                            target="_blank"
                            rel="noopener"
                            class="inline-flex items-center gap-2 rounded-2xl border border-[#cfe2d6] bg-white px-5 py-3.5 text-sm font-semibold text-[#0f3d2e] hover:bg-[#e7f0ea]"
                        >
                            <Download class="h-4 w-4" />
                            <span>{{ t('products.brochure') }}</span>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Nutrients & Application Schedule -->
            <div class="mt-12 grid gap-8 lg:grid-cols-2">
                <div
                    v-if="product.nutrients.length > 0"
                    class="rounded-3xl border border-[#e3ded2] bg-white p-6"
                >
                    <h2 class="text-lg font-bold text-[#0f3d2e]">
                        {{ t('products.nutrients') }}
                    </h2>
                    <div class="mt-4 overflow-x-auto">
                        <table class="w-full text-left text-sm">
                            <thead>
                                <tr
                                    class="border-b border-[#e3ded2] text-xs text-[#6d7c71] uppercase"
                                >
                                    <th class="py-2.5">Element</th>
                                    <th class="py-2.5">Nutrient</th>
                                    <th class="py-2.5 text-right">%</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr
                                    v-for="(nut, idx) in product.nutrients"
                                    :key="idx"
                                    class="border-b border-[#f2efe8] last:border-0"
                                >
                                    <td class="py-3 font-bold text-[#0f3d2e]">
                                        {{ nut.symbol }}
                                    </td>
                                    <td class="py-3 text-[#2c3a30]">
                                        {{ isKm ? nut.name_km : nut.name_en }}
                                    </td>
                                    <td
                                        class="py-3 text-right font-bold text-[#1b6b4d]"
                                    >
                                        {{ nut.percentage }}
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <div
                    v-if="product.application_schedules.length > 0"
                    class="rounded-3xl border border-[#e3ded2] bg-white p-6"
                >
                    <h2 class="text-lg font-bold text-[#0f3d2e]">
                        {{ t('products.schedule') }}
                    </h2>
                    <div class="mt-4 space-y-3">
                        <div
                            v-for="(
                                sched, idx
                            ) in product.application_schedules"
                            :key="idx"
                            class="rounded-2xl bg-[#faf8f4] p-4"
                        >
                            <div
                                class="flex items-center justify-between gap-2"
                            >
                                <span class="text-sm font-bold text-[#0f3d2e]">
                                    {{ isKm ? sched.stage_km : sched.stage_en }}
                                </span>
                                <span
                                    class="rounded-lg bg-[#e7f0ea] px-2.5 py-1 text-xs font-bold text-[#1b6b4d]"
                                >
                                    {{ sched.dosage }}
                                </span>
                            </div>
                            <p class="mt-1.5 text-xs text-[#4e5d52]">
                                {{ isKm ? sched.method_km : sched.method_en }}
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Usage & Safety -->
            <div class="mt-8 grid gap-6 md:grid-cols-2">
                <div
                    v-if="product.usage_instructions"
                    class="rounded-3xl border border-[#e3ded2] bg-white p-6"
                >
                    <h2 class="text-base font-bold text-[#0f3d2e]">
                        {{ t('products.usage') }}
                    </h2>
                    <RichContent
                        :content="product.usage_instructions"
                        class="mt-2 text-sm"
                    />
                </div>
                <div
                    v-if="product.safety_precautions"
                    class="rounded-3xl border border-amber-200 bg-amber-50/60 p-6"
                >
                    <h2
                        class="flex items-center gap-2 text-base font-bold text-amber-900"
                    >
                        <ShieldAlert class="h-4 w-4" />
                        <span>{{ t('products.safety') }}</span>
                    </h2>
                    <RichContent
                        :content="product.safety_precautions"
                        class="mt-2 text-sm"
                    />
                </div>
            </div>

            <!-- Related Products -->
            <div v-if="relatedProducts.length > 0" class="mt-14">
                <h2 class="text-xl font-bold text-[#0f3d2e]">
                    {{ t('products.related') }}
                </h2>
                <div class="mt-5 grid gap-5 sm:grid-cols-3">
                    <Link
                        v-for="rel in relatedProducts"
                        :key="rel.id"
                        :href="`/${locale}/products/${rel.slug}`"
                        class="rounded-2xl border border-[#e3ded2] bg-white p-5 transition hover:border-[#1b6b4d]"
                    >
                        <div class="text-xs font-bold text-[#1b6b4d]">
                            {{ rel.npk_formula }}
                        </div>
                        <div class="mt-1 text-base font-bold text-[#162019]">
                            {{ rel.name }}
                        </div>
                        <p class="mt-1 line-clamp-2 text-xs text-[#4e5d52]">
                            {{ rel.short_description }}
                        </p>
                    </Link>
                </div>
            </div>
        </div>
    </PublicLayout>
</template>
