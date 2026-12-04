<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import {
    ArrowRight,
    Award,
    ChevronLeft,
    ChevronRight,
    FlaskConical,
    ImageOff,
    Leaf,
    MapPin,
    Package,
    ShieldCheck,
    Sprout,
} from 'lucide-vue-next';
import { computed, onBeforeUnmount, onMounted, ref } from 'vue';
import { useI18n } from '@/composables/useI18n';
import PublicLayout from '@/layouts/PublicLayout.vue';
import type {
    CaseStudyDto,
    CategoryDto,
    CropDto,
    DisplaySettingsDto,
    HeroSlideDto,
    PostDto,
    ProductDto,
    SponsorDto,
} from '@/types';

const props = defineProps<{
    displaySettings?: DisplaySettingsDto;
    heroSlides?: HeroSlideDto[];
    sponsors?: SponsorDto[];
    featuredProducts: ProductDto[];
    categories: CategoryDto[];
    crops: CropDto[];
    latestPosts: PostDto[];
    caseStudies: CaseStudyDto[];
    stats: {
        provinces: number;
        dealers: number;
        trials: number;
        yieldBoost: string;
    };
}>();

const { t, locale, isKm, formatDate } = useI18n();

type RenderSlide = {
    id: string;
    kind: 'hero' | 'product' | 'custom';
    badge: string;
    title: string;
    subtitle: string;
    ctaLabel: string;
    ctaHref: string;
    secondaryCtaLabel: string | null;
    imageUrl: string | null;
    product: ProductDto | null;
};

function resolveSlideHref(url: string | null | undefined): string {
    if (!url) {
        return `/${locale.value}/products`;
    }
    if (url.startsWith('http://') || url.startsWith('https://')) {
        return url;
    }
    const clean = url.startsWith('/') ? url : `/${url}`;
    if (clean.startsWith('/km/') || clean.startsWith('/en/')) {
        return clean;
    }
    return `/${locale.value}${clean}`;
}

const slides = computed<RenderSlide[]>(() => {
    if (props.heroSlides && props.heroSlides.length > 0) {
        return props.heroSlides.map((s) => ({
            id: s.id,
            kind: s.slide_type,
            badge: s.badge || t('hero.badge'),
            title: s.title,
            subtitle: s.subtitle || '',
            ctaLabel: s.cta_label || t('hero.cta_primary'),
            ctaHref:
                s.slide_type === 'product' && s.product
                    ? `/${locale.value}/products/${s.product.slug}`
                    : resolveSlideHref(s.cta_url),
            secondaryCtaLabel: s.secondary_cta_label,
            imageUrl: s.image?.url || s.product?.primary_image?.url || null,
            product: s.product ?? null,
        }));
    }

    return [
        {
            id: 'default-hero',
            kind: 'hero',
            badge: t('hero.badge'),
            title: t('hero.title'),
            subtitle: t('hero.subtitle'),
            ctaLabel: t('hero.cta_primary'),
            ctaHref: `/${locale.value}/products`,
            secondaryCtaLabel: t('hero.cta_secondary'),
            imageUrl: null,
            product: null,
        },
    ];
});

const activeSlide = ref(0);
const isPaused = ref(false);
let slideTimer: ReturnType<typeof setInterval> | null = null;

const currentSlide = computed(() => slides.value[activeSlide.value]);

function nextSlide() {
    if (slides.value.length <= 1) {
        return;
    }
    activeSlide.value = (activeSlide.value + 1) % slides.value.length;
}

function prevSlide() {
    if (slides.value.length <= 1) {
        return;
    }
    activeSlide.value =
        (activeSlide.value - 1 + slides.value.length) % slides.value.length;
}

function goToSlide(index: number) {
    activeSlide.value = index;
}

onMounted(() => {
    const reduced =
        typeof window !== 'undefined' &&
        window.matchMedia?.('(prefers-reduced-motion: reduce)').matches;
    const autoplay = props.displaySettings?.slideshow_autoplay ?? true;
    const intervalMs = Math.max(
        1500,
        props.displaySettings?.slideshow_interval_ms ?? 5500,
    );
    if (reduced || !autoplay || slides.value.length <= 1) {
        return;
    }
    slideTimer = setInterval(() => {
        const pauseOnHover =
            props.displaySettings?.slideshow_pause_on_hover ?? true;
        if (!pauseOnHover || !isPaused.value) {
            nextSlide();
        }
    }, intervalMs);
});

onBeforeUnmount(() => {
    if (slideTimer) {
        clearInterval(slideTimer);
        slideTimer = null;
    }
});
</script>

<template>
    <PublicLayout>
        <Head :title="t('nav.home')" />

        <!-- Hero & Slideshow Section -->
        <section
            class="relative z-0 overflow-hidden bg-gradient-to-br from-[#0a291f] via-[#0f3d2e] to-[#1b6b4d] text-white"
            @mouseenter="isPaused = true"
            @mouseleave="isPaused = false"
        >
            <div
                class="absolute -top-24 -right-24 h-96 w-96 rounded-full bg-[#d99b26]/20 blur-3xl"
            />
            <div
                class="absolute -bottom-24 -left-24 h-80 w-80 rounded-full bg-[#a5cbb4]/15 blur-3xl"
            />

            <div
                class="relative mx-auto max-w-7xl px-4 pt-10 pb-24 sm:px-6 lg:px-8 lg:pt-14 lg:pb-24"
            >
                <div
                    class="flex min-h-[460px] items-center lg:h-[350px] lg:min-h-0"
                >
                    <Transition name="hero-slide" mode="out-in">
                        <div
                            v-if="currentSlide"
                            :key="currentSlide.id"
                            class="grid w-full items-center gap-10 lg:grid-cols-12"
                        >
                            <div class="lg:col-span-7">
                                <span
                                    class="inline-flex items-center gap-2 rounded-full border border-white/20 bg-white/10 px-4 py-1.5 text-xs font-semibold text-[#e7f0ea] backdrop-blur-sm"
                                >
                                    <Sprout
                                        class="h-3.5 w-3.5 text-[#d99b26]"
                                    />
                                    {{ currentSlide.badge }}
                                </span>

                                <h1
                                    class="mt-5 line-clamp-3 text-3xl leading-snug font-extrabold tracking-tight text-white sm:text-5xl sm:leading-[1.25]"
                                >
                                    {{ currentSlide.title }}
                                </h1>

                                <p
                                    class="mt-4 line-clamp-3 max-w-2xl text-base leading-relaxed text-[#cfe2d6] sm:text-lg"
                                >
                                    {{ currentSlide.subtitle }}
                                </p>

                                <div class="mt-8 flex flex-wrap gap-3.5">
                                    <Link
                                        :href="currentSlide.ctaHref"
                                        class="inline-flex items-center gap-2 rounded-2xl bg-[#d99b26] px-6 py-3.5 text-sm font-bold text-[#0a291f] shadow-lg transition hover:bg-[#e8ab36]"
                                    >
                                        <span>{{ currentSlide.ctaLabel }}</span>
                                        <ArrowRight class="h-4 w-4" />
                                    </Link>
                                    <Link
                                        v-if="currentSlide.secondaryCtaLabel"
                                        :href="`/${locale}/contact`"
                                        class="inline-flex items-center gap-2 rounded-2xl border border-white/25 bg-white/10 px-6 py-3.5 text-sm font-semibold text-white backdrop-blur-sm transition hover:bg-white/20"
                                    >
                                        <span>{{
                                            currentSlide.secondaryCtaLabel
                                        }}</span>
                                    </Link>
                                </div>
                            </div>

                            <!-- Right Visual: Bento Stats for 'hero', Image/Product Card for others -->
                            <div
                                v-if="currentSlide.kind === 'hero'"
                                class="grid h-full grid-cols-2 gap-4 lg:col-span-5 lg:h-[300px]"
                            >
                                <div
                                    class="rounded-3xl border border-white/15 bg-white/10 p-6 backdrop-blur-md"
                                >
                                    <MapPin class="h-6 w-6 text-[#d99b26]" />
                                    <div class="mt-4 text-3xl font-extrabold">
                                        {{ stats.provinces }}
                                    </div>
                                    <div
                                        class="mt-1 text-xs font-medium text-[#cfe2d6]"
                                    >
                                        {{ t('metrics.provinces') }}
                                    </div>
                                </div>
                                <div
                                    class="rounded-3xl border border-white/15 bg-white/10 p-6 backdrop-blur-md"
                                >
                                    <Award class="h-6 w-6 text-[#d99b26]" />
                                    <div class="mt-4 text-3xl font-extrabold">
                                        {{ stats.dealers }}+
                                    </div>
                                    <div
                                        class="mt-1 text-xs font-medium text-[#cfe2d6]"
                                    >
                                        {{ t('metrics.dealers') }}
                                    </div>
                                </div>
                                <div
                                    class="rounded-3xl border border-white/15 bg-white/10 p-6 backdrop-blur-md"
                                >
                                    <FlaskConical
                                        class="h-6 w-6 text-[#d99b26]"
                                    />
                                    <div class="mt-4 text-3xl font-extrabold">
                                        {{ stats.trials }}+
                                    </div>
                                    <div
                                        class="mt-1 text-xs font-medium text-[#cfe2d6]"
                                    >
                                        {{ t('metrics.trials') }}
                                    </div>
                                </div>
                                <div
                                    class="rounded-3xl border border-white/15 bg-[#d99b26]/20 p-6 backdrop-blur-md"
                                >
                                    <ShieldCheck
                                        class="h-6 w-6 text-[#d99b26]"
                                    />
                                    <div
                                        class="mt-4 text-3xl font-extrabold text-[#f7d58b]"
                                    >
                                        {{ stats.yieldBoost }}
                                    </div>
                                    <div
                                        class="mt-1 text-xs font-medium text-[#e7f0ea]"
                                    >
                                        {{ t('metrics.yield') }}
                                    </div>
                                </div>
                            </div>

                            <div v-else class="lg:col-span-5">
                                <div
                                    class="flex h-[260px] flex-col justify-between overflow-hidden rounded-3xl border border-white/15 bg-white/10 p-4 backdrop-blur-md lg:h-[300px]"
                                >
                                    <div
                                        class="flex min-h-0 flex-1 items-center justify-center overflow-hidden rounded-2xl bg-[#0a291f]/50"
                                    >
                                        <img
                                            v-if="currentSlide.imageUrl"
                                            :src="currentSlide.imageUrl"
                                            :alt="currentSlide.title"
                                            class="h-full w-full object-cover"
                                        />
                                        <Package
                                            v-else-if="
                                                currentSlide.kind === 'product'
                                            "
                                            class="h-16 w-16 text-[#d99b26]/80"
                                        />
                                        <div v-else class="p-6 text-center">
                                            <FlaskConical
                                                class="mx-auto h-10 w-10 text-[#d99b26]"
                                            />
                                            <div
                                                class="mt-3 text-3xl font-extrabold text-[#f7d58b]"
                                            >
                                                {{ stats.yieldBoost }}
                                            </div>
                                            <div
                                                class="mt-1 text-xs text-[#cfe2d6]"
                                            >
                                                {{ t('metrics.yield') }}
                                            </div>
                                        </div>
                                    </div>
                                    <div
                                        v-if="currentSlide.product"
                                        class="mt-3 flex items-center justify-between px-1 text-xs text-[#cfe2d6]"
                                    >
                                        <span class="font-semibold">
                                            SKU: {{ currentSlide.product.sku }}
                                        </span>
                                        <span
                                            v-if="
                                                currentSlide.product
                                                    .packaging_variants.length >
                                                0
                                            "
                                            class="rounded-full bg-white/15 px-2.5 py-0.5 font-semibold text-white"
                                        >
                                            {{
                                                currentSlide.product.packaging_variants
                                                    .map(
                                                        (v) =>
                                                            `${v.size}${v.unit}`,
                                                    )
                                                    .join(' · ')
                                            }}
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </Transition>
                </div>

                <!-- Slideshow Controls -->
                <div
                    v-if="
                        slides.length > 1 &&
                        (displaySettings?.slideshow_show_controls ?? true)
                    "
                    class="mt-8 flex items-center justify-between gap-4"
                >
                    <div class="flex items-center gap-2">
                        <button
                            v-for="(slide, idx) in slides"
                            :key="idx"
                            type="button"
                            :title="`Slide ${idx + 1}`"
                            :class="[
                                'h-2.5 rounded-full transition-all',
                                activeSlide === idx
                                    ? 'w-8 bg-[#d99b26]'
                                    : 'w-2.5 bg-white/30 hover:bg-white/60',
                            ]"
                            @click="goToSlide(idx)"
                        />
                        <span class="ml-2 text-xs font-medium text-[#cfe2d6]">
                            {{ activeSlide + 1 }} / {{ slides.length }}
                        </span>
                    </div>

                    <div class="flex items-center gap-2">
                        <button
                            type="button"
                            title="Previous Slide"
                            class="flex h-9 w-9 items-center justify-center rounded-xl border border-white/20 bg-white/10 text-white transition hover:bg-white/20"
                            @click="prevSlide"
                        >
                            <ChevronLeft class="h-4 w-4" />
                        </button>
                        <button
                            type="button"
                            title="Next Slide"
                            class="flex h-9 w-9 items-center justify-center rounded-xl border border-white/20 bg-white/10 text-white transition hover:bg-white/20"
                            @click="nextSlide"
                        >
                            <ChevronRight class="h-4 w-4" />
                        </button>
                    </div>
                </div>
            </div>
        </section>

        <!-- Categories Strip -->
        <section
            v-if="displaySettings?.home_show_categories ?? true"
            class="relative z-10 mx-auto -mt-12 max-w-7xl px-4 sm:px-6 lg:px-8"
        >
            <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                <Link
                    v-for="cat in categories"
                    :key="cat.id"
                    :href="`/${locale}/products?category=${cat.slug}`"
                    class="group rounded-2xl border border-[#e3ded2] bg-white p-5 shadow-md transition hover:-translate-y-1 hover:border-[#1b6b4d] hover:shadow-lg"
                >
                    <div class="flex items-center justify-between">
                        <span
                            class="inline-flex h-10 w-10 items-center justify-center rounded-xl bg-[#e7f0ea] text-[#0f3d2e]"
                        >
                            <Leaf class="h-5 w-5" />
                        </span>
                        <ArrowRight
                            class="h-4 w-4 text-[#6d7c71] transition group-hover:translate-x-1 group-hover:text-[#0f3d2e]"
                        />
                    </div>
                    <h3 class="mt-3.5 text-base font-bold text-[#162019]">
                        {{ cat.name }}
                    </h3>
                    <p class="mt-1 line-clamp-2 text-xs text-[#4e5d52]">
                        {{ cat.description }}
                    </p>
                </Link>
            </div>
        </section>

        <!-- Featured Products -->
        <section class="mx-auto mt-16 max-w-7xl px-4 sm:px-6 lg:px-8">
            <div
                class="flex flex-col justify-between gap-4 sm:flex-row sm:items-end"
            >
                <div>
                    <h2 class="text-2xl font-bold text-[#0f3d2e] sm:text-3xl">
                        {{ t('home.featured_products') }}
                    </h2>
                    <p class="mt-1.5 text-sm text-[#4e5d52]">
                        {{ t('home.featured_products_sub') }}
                    </p>
                </div>
                <Link
                    :href="`/${locale}/products`"
                    class="inline-flex items-center gap-1.5 text-sm font-bold text-[#1b6b4d] hover:underline"
                >
                    <span>{{ t('common.view_all') }}</span>
                    <ArrowRight class="h-4 w-4" />
                </Link>
            </div>

            <div class="mt-8 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                <article
                    v-for="product in featuredProducts"
                    :key="product.id"
                    class="flex flex-col justify-between rounded-3xl border border-[#e3ded2] bg-white p-6 shadow-xs transition hover:-translate-y-1 hover:shadow-lg"
                >
                    <div>
                        <div class="flex items-center justify-between gap-2">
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
                            class="mt-4 flex h-44 items-center justify-center rounded-2xl bg-gradient-to-br from-[#e7f0ea] to-[#f2efe8] text-[#1b6b4d]"
                        >
                            <div class="text-center">
                                <Sprout class="mx-auto h-10 w-10" />
                                <div
                                    class="mt-2 text-xs font-bold tracking-wider uppercase"
                                >
                                    {{ product.npk_formula }}
                                </div>
                            </div>
                        </div>

                        <div class="mt-4 text-xs font-semibold text-[#1b6b4d]">
                            {{ product.category?.name }}
                        </div>
                        <h3 class="mt-1 text-lg font-bold text-[#162019]">
                            {{ product.name }}
                        </h3>
                        <p class="mt-2 line-clamp-2 text-sm text-[#4e5d52]">
                            {{ product.short_description }}
                        </p>
                    </div>

                    <div
                        class="mt-5 flex items-center justify-between border-t border-[#f2efe8] pt-4"
                    >
                        <div class="flex flex-wrap gap-1.5">
                            <span
                                v-for="(
                                    pack, idx
                                ) in product.packaging_variants.slice(0, 2)"
                                :key="idx"
                                class="rounded-lg bg-[#f2efe8] px-2.5 py-1 text-[11px] font-semibold text-[#2c3a30]"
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
        </section>

        <!-- Crops Highlight -->
        <section class="mt-18 bg-[#f2efe8] py-16">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <h2 class="text-2xl font-bold text-[#0f3d2e] sm:text-3xl">
                    {{ t('home.crops_title') }}
                </h2>
                <p class="mt-1.5 text-sm text-[#4e5d52]">
                    {{ t('home.crops_sub') }}
                </p>

                <div class="mt-8 grid gap-4 sm:grid-cols-2 lg:grid-cols-5">
                    <Link
                        v-for="crop in crops"
                        :key="crop.id"
                        :href="`/${locale}/products?crop=${crop.slug}`"
                        class="rounded-2xl border border-[#e3ded2] bg-white p-5 transition hover:border-[#1b6b4d] hover:shadow-md"
                    >
                        <div
                            class="inline-flex rounded-xl bg-[#e7f0ea] px-2.5 py-1 text-[11px] font-bold text-[#0f3d2e]"
                        >
                            {{ crop.season_type || 'All Seasons' }}
                        </div>
                        <h3 class="mt-3 text-base font-bold text-[#162019]">
                            {{ crop.name }}
                        </h3>
                        <p class="mt-1.5 line-clamp-3 text-xs text-[#4e5d52]">
                            {{ crop.summary }}
                        </p>
                    </Link>
                </div>
            </div>
        </section>

        <!-- Case Studies Preview -->
        <section class="mx-auto mt-16 max-w-7xl px-4 sm:px-6 lg:px-8">
            <div
                class="flex flex-col justify-between gap-4 sm:flex-row sm:items-end"
            >
                <div>
                    <h2 class="text-2xl font-bold text-[#0f3d2e] sm:text-3xl">
                        {{ t('home.trials_title') }}
                    </h2>
                    <p class="mt-1.5 text-sm text-[#4e5d52]">
                        {{ t('home.trials_sub') }}
                    </p>
                </div>
                <Link
                    :href="`/${locale}/case-studies`"
                    class="inline-flex items-center gap-1.5 text-sm font-bold text-[#1b6b4d] hover:underline"
                >
                    <span>{{ t('common.view_all') }}</span>
                    <ArrowRight class="h-4 w-4" />
                </Link>
            </div>

            <div class="mt-8 grid gap-6 md:grid-cols-3">
                <Link
                    v-for="study in caseStudies"
                    :key="study.id"
                    :href="`/${locale}/case-studies/${study.slug}`"
                    class="rounded-3xl border border-[#e3ded2] bg-white p-6 shadow-xs transition hover:-translate-y-0.5 hover:shadow-md"
                >
                    <div class="flex items-center justify-between">
                        <span
                            class="rounded-full bg-[#e7f0ea] px-3 py-1 text-xs font-bold text-[#0f3d2e]"
                        >
                            {{ study.province }}
                        </span>
                        <span
                            v-if="study.yield_increase_percent"
                            class="rounded-full bg-amber-100 px-3 py-1 text-xs font-extrabold text-amber-800"
                        >
                            +{{ study.yield_increase_percent }}%
                            {{ t('trials.yield_gain') }}
                        </span>
                    </div>
                    <h3 class="mt-4 text-base font-bold text-[#162019]">
                        {{ study.title }}
                    </h3>
                    <p class="mt-2 line-clamp-3 text-sm text-[#4e5d52]">
                        {{ study.summary }}
                    </p>
                </Link>
            </div>
        </section>

        <!-- Daily News & Agronomic Tips -->
        <section class="mx-auto mt-16 max-w-7xl px-4 sm:px-6 lg:px-8">
            <div
                class="flex flex-col justify-between gap-4 sm:flex-row sm:items-end"
            >
                <div>
                    <h2 class="text-2xl font-bold text-[#0f3d2e] sm:text-3xl">
                        {{ t('home.news_title') }}
                    </h2>
                    <p class="mt-1.5 text-sm text-[#4e5d52]">
                        {{ t('home.news_sub') }}
                    </p>
                </div>
                <Link
                    :href="`/${locale}/news`"
                    class="inline-flex items-center gap-1.5 text-sm font-bold text-[#1b6b4d] hover:underline"
                >
                    <span>{{ t('common.view_all') }}</span>
                    <ArrowRight class="h-4 w-4" />
                </Link>
            </div>

            <div class="mt-8 grid gap-6 md:grid-cols-3">
                <article
                    v-for="post in latestPosts"
                    :key="post.id"
                    class="flex flex-col justify-between rounded-2xl border border-[#e3ded2] bg-white p-3.5 shadow-xs transition hover:shadow-md sm:p-4"
                >
                    <div>
                        <img
                            v-if="post.featured_image"
                            :src="post.featured_image.url"
                            :alt="post.title"
                            loading="lazy"
                            class="mb-3 h-44 w-full rounded-xl object-cover"
                        />
                        <div
                            v-else
                            class="mb-3 flex h-44 w-full flex-col items-center justify-center gap-2 rounded-xl border border-dashed border-[#d9d3c5] bg-[#f6f3ec] text-[#7c8c80] dark:border-[#1e3328] dark:bg-[#13261d] dark:text-[#8aa192]"
                        >
                            <ImageOff class="h-7 w-7 opacity-70" />
                            <span class="text-xs font-medium">{{
                                locale === 'km' ? 'មិនមានរូបភាព' : 'No Thumbnail'
                            }}</span>
                        </div>
                        <div
                            class="flex items-center justify-between text-xs text-[#6d7c71]"
                        >
                            <span
                                class="rounded-lg bg-[#f2efe8] px-2.5 py-1 font-semibold text-[#0f3d2e]"
                            >
                                {{ post.post_type }}
                            </span>
                            <span>{{ formatDate(post.published_at) }}</span>
                        </div>
                        <h3 class="mt-3 text-lg font-bold text-[#162019]">
                            {{ post.title }}
                        </h3>
                        <p class="mt-2 line-clamp-3 text-sm text-[#4e5d52]">
                            {{ post.excerpt }}
                        </p>
                    </div>
                    <Link
                        :href="`/${locale}/news/${post.slug}`"
                        class="mt-4 inline-flex items-center gap-1 text-sm font-bold text-[#1b6b4d] hover:underline"
                    >
                        <span>{{ t('news.read_more') }}</span>
                        <ArrowRight class="h-4 w-4" />
                    </Link>
                </article>
            </div>
        </section>

        <!-- Sponsors Infinite Marquee -->
        <section
            v-if="
                (displaySettings?.sponsors_enabled ?? true) &&
                sponsors &&
                sponsors.length > 0
            "
            class="mx-auto mt-18 max-w-7xl px-4 sm:px-6 lg:px-8"
        >
            <div class="mb-6 text-center">
                <h2 class="text-2xl font-bold text-[#0f3d2e] sm:text-3xl">
                    {{ t('home.sponsors_title') }}
                </h2>
                <p class="mt-1.5 text-sm text-[#4e5d52]">
                    {{ t('home.sponsors_subtitle') }}
                </p>
            </div>

            <div
                :class="[
                    'sponsor-marquee-wrapper relative overflow-hidden rounded-3xl border border-[#e3ded2] bg-white py-6 shadow-xs',
                    (displaySettings?.sponsors_pause_on_hover ?? true)
                        ? 'pause-on-hover'
                        : '',
                ]"
                :style="{
                    '--sponsor-speed': `${displaySettings?.sponsors_speed_seconds ?? 32}s`,
                }"
            >
                <div
                    :class="[
                        'sponsor-marquee-track',
                        displaySettings?.sponsors_direction === 'rtl'
                            ? 'is-rtl'
                            : '',
                    ]"
                >
                    <div
                        v-for="repeat in 2"
                        :key="repeat"
                        class="flex shrink-0 items-center gap-5 px-2.5"
                    >
                        <component
                            :is="s.website_url ? 'a' : 'div'"
                            v-for="s in sponsors"
                            :key="`${repeat}-${s.id}`"
                            :href="s.website_url || undefined"
                            :target="s.website_url ? '_blank' : undefined"
                            :rel="
                                s.website_url
                                    ? 'noopener noreferrer'
                                    : undefined
                            "
                            :title="isKm && s.name_km ? s.name_km : s.name"
                            class="flex h-20 min-w-[200px] items-center gap-3 rounded-2xl border border-[#e3ded2] bg-[#faf8f4] px-5 py-3 transition hover:border-[#1b6b4d] hover:shadow-sm"
                        >
                            <div
                                class="flex h-12 w-12 shrink-0 items-center justify-center overflow-hidden rounded-xl bg-white p-1.5 shadow-2xs"
                            >
                                <img
                                    v-if="s.logo?.url"
                                    :src="s.logo.url"
                                    :alt="s.name"
                                    class="h-full w-full object-contain"
                                />
                                <Award v-else class="h-6 w-6 text-[#1b6b4d]" />
                            </div>
                            <span
                                class="text-sm font-bold whitespace-nowrap text-[#162019]"
                            >
                                {{ isKm && s.name_km ? s.name_km : s.name }}
                            </span>
                        </component>
                    </div>
                </div>
            </div>
        </section>

        <!-- Bottom CTA Banner -->
        <section class="mx-auto mt-18 max-w-7xl px-4 sm:px-6 lg:px-8">
            <div
                class="rounded-3xl bg-gradient-to-r from-[#0f3d2e] to-[#1b6b4d] p-8 text-white shadow-xl sm:p-12"
            >
                <div
                    class="flex flex-col items-start justify-between gap-6 lg:flex-row lg:items-center"
                >
                    <div>
                        <h2 class="text-2xl font-bold sm:text-3xl">
                            {{ t('home.cta_title') }}
                        </h2>
                        <p class="mt-2 max-w-2xl text-sm text-[#cfe2d6]">
                            {{ t('home.cta_subtitle') }}
                        </p>
                    </div>
                    <Link
                        :href="`/${locale}/contact`"
                        class="shrink-0 rounded-2xl bg-[#d99b26] px-6 py-3.5 text-sm font-bold text-[#0a291f] shadow-md transition hover:bg-[#e8ab36]"
                    >
                        {{ t('hero.cta_secondary') }}
                    </Link>
                </div>
            </div>
        </section>
    </PublicLayout>
</template>
