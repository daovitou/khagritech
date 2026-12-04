<script setup lang="ts">
import { Head, Link, router } from '@inertiajs/vue3';
import { ArrowRight, Filter, Search, Sprout } from 'lucide-vue-next';
import { ref, watch } from 'vue';
import PaginationBar from '@/components/PaginationBar.vue';
import { useI18n } from '@/composables/useI18n';
import PublicLayout from '@/layouts/PublicLayout.vue';
import type { CategoryDto, CropDto, Paginated, ProductDto } from '@/types';

const props = defineProps<{
    products: Paginated<ProductDto>;
    categories: CategoryDto[];
    crops: CropDto[];
    filters: {
        category: string;
        crop: string;
        search: string;
        sort: string;
    };
}>();

const { t, locale } = useI18n();
const search = ref(props.filters.search);
const category = ref(props.filters.category);
const crop = ref(props.filters.crop);
const sort = ref(props.filters.sort || 'row_no');

let timer: ReturnType<typeof setTimeout> | null = null;

function applyFilters() {
    router.get(
        `/${locale.value}/products`,
        {
            search: search.value || undefined,
            category: category.value || undefined,
            crop: crop.value || undefined,
            sort: sort.value !== 'row_no' ? sort.value : undefined,
        },
        { preserveState: true, replace: true },
    );
}

watch([category, crop, sort], () => applyFilters());
watch(search, () => {
    if (timer) {
        clearTimeout(timer);
    }
    timer = setTimeout(applyFilters, 300);
});
</script>

<template>
    <PublicLayout>
        <Head :title="t('products.title')" />

        <section class="bg-[#0f3d2e] py-12 text-white">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <h1 class="text-2xl font-extrabold sm:text-4xl">
                    {{ t('products.title') }}
                </h1>
                <p class="mt-2 text-sm text-[#cfe2d6]">
                    {{ t('home.featured_products_sub') }}
                </p>
            </div>
        </section>

        <section class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8">
            <div
                class="grid gap-3 rounded-2xl border border-[#e3ded2] bg-white p-4 shadow-xs md:grid-cols-4"
            >
                <div class="relative">
                    <Search
                        class="pointer-events-none absolute top-3 left-3.5 h-4 w-4 text-[#6d7c71]"
                    />
                    <input
                        v-model="search"
                        type="search"
                        :placeholder="t('products.search_placeholder')"
                        class="w-full rounded-xl border border-[#e3ded2] bg-[#faf8f4] py-2.5 pr-3 pl-10 text-sm outline-hidden focus:border-[#1b6b4d] focus:bg-white"
                    />
                </div>

                <select
                    v-model="category"
                    class="rounded-xl border border-[#e3ded2] bg-[#faf8f4] px-3 py-2.5 text-sm outline-hidden focus:border-[#1b6b4d]"
                >
                    <option value="">{{ t('products.all_categories') }}</option>
                    <option
                        v-for="cat in categories"
                        :key="cat.id"
                        :value="cat.slug"
                    >
                        {{ cat.name }}
                    </option>
                </select>

                <select
                    v-model="crop"
                    class="rounded-xl border border-[#e3ded2] bg-[#faf8f4] px-3 py-2.5 text-sm outline-hidden focus:border-[#1b6b4d]"
                >
                    <option value="">{{ t('products.all_crops') }}</option>
                    <option v-for="cr in crops" :key="cr.id" :value="cr.slug">
                        {{ cr.name }}
                    </option>
                </select>

                <div class="flex items-center gap-2">
                    <Filter class="h-4 w-4 shrink-0 text-[#6d7c71]" />
                    <select
                        v-model="sort"
                        class="w-full rounded-xl border border-[#e3ded2] bg-[#faf8f4] px-3 py-2.5 text-sm outline-hidden focus:border-[#1b6b4d]"
                    >
                        <option value="row_no">
                            {{ t('products.sort_default') }}
                        </option>
                        <option value="featured">
                            {{ t('products.sort_featured') }}
                        </option>
                        <option value="newest">
                            {{ t('products.sort_newest') }}
                        </option>
                    </select>
                </div>
            </div>

            <div
                v-if="products.data.length === 0"
                class="mt-10 rounded-3xl border border-[#e3ded2] bg-white p-12 text-center text-sm text-[#4e5d52]"
            >
                {{ t('products.empty') }}
            </div>

            <div v-else class="mt-8 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                <article
                    v-for="product in products.data"
                    :key="product.id"
                    class="flex flex-col justify-between rounded-3xl border border-[#e3ded2] bg-white p-6 shadow-xs transition hover:-translate-y-0.5 hover:shadow-md"
                >
                    <div>
                        <div class="flex items-center justify-between">
                            <span
                                class="rounded-full bg-[#e7f0ea] px-3 py-1 text-xs font-bold text-[#0f3d2e]"
                            >
                                {{
                                    product.npk_formula ||
                                    product.formulation_type
                                }}
                            </span>
                            <span class="text-xs font-medium text-[#6d7c71]">{{
                                product.sku
                            }}</span>
                        </div>

                        <div
                            v-if="product.primary_image"
                            class="mt-4 overflow-hidden rounded-2xl bg-[#f2efe8]"
                        >
                            <img
                                :src="product.primary_image.url"
                                :alt="product.name"
                                loading="lazy"
                                class="h-44 w-full object-cover"
                            />
                        </div>
                        <div
                            v-else
                            class="mt-4 flex h-44 items-center justify-center rounded-2xl bg-[#e7f0ea]/70 text-[#1b6b4d]"
                        >
                            <Sprout class="h-10 w-10" />
                        </div>

                        <div class="mt-4 text-xs font-semibold text-[#1b6b4d]">
                            {{ product.category?.name }}
                        </div>
                        <h2 class="mt-1 text-lg font-bold text-[#162019]">
                            {{ product.name }}
                        </h2>
                        <p class="mt-2 line-clamp-2 text-sm text-[#4e5d52]">
                            {{ product.short_description }}
                        </p>

                        <div
                            v-if="product.crops && product.crops.length > 0"
                            class="mt-3 flex flex-wrap gap-1"
                        >
                            <span
                                v-for="cr in product.crops"
                                :key="cr.id"
                                class="rounded-md bg-[#faf8f4] px-2 py-0.5 text-[11px] font-medium text-[#4e5d52]"
                            >
                                {{ cr.name }}
                            </span>
                        </div>
                    </div>

                    <div
                        class="mt-5 flex items-center justify-between border-t border-[#f2efe8] pt-4"
                    >
                        <div class="flex gap-1.5">
                            <span
                                v-for="(
                                    pack, idx
                                ) in product.packaging_variants.slice(0, 2)"
                                :key="idx"
                                class="rounded-lg bg-[#f2efe8] px-2.5 py-1 text-[11px] font-semibold"
                            >
                                {{ pack.size }}{{ pack.unit }}
                            </span>
                        </div>
                        <Link
                            :href="`/${locale}/products/${product.slug}`"
                            class="inline-flex items-center gap-1 text-sm font-bold text-[#0f3d2e] hover:text-[#1b6b4d]"
                        >
                            <span>{{ t('common.view_details') }}</span>
                            <ArrowRight class="h-4 w-4" />
                        </Link>
                    </div>
                </article>
            </div>

            <PaginationBar :links="products.links" />
        </section>
    </PublicLayout>
</template>
