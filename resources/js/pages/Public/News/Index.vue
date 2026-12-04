<script setup lang="ts">
import { Head, Link, router } from '@inertiajs/vue3';
import { ArrowRight, ImageOff, Search } from 'lucide-vue-next';
import { ref, watch } from 'vue';
import PaginationBar from '@/components/PaginationBar.vue';
import { useI18n } from '@/composables/useI18n';
import PublicLayout from '@/layouts/PublicLayout.vue';
import type { CategoryDto, Paginated, PostDto } from '@/types';

const props = defineProps<{
    posts: Paginated<PostDto>;
    categories: CategoryDto[];
    filters: {
        type: string;
        category: string;
        search: string;
    };
}>();

const { t, locale, formatDate } = useI18n();
const search = ref(props.filters.search);
const type = ref(props.filters.type);
let timer: ReturnType<typeof setTimeout> | null = null;

function applyFilters() {
    router.get(
        `/${locale.value}/news`,
        {
            search: search.value || undefined,
            type: type.value || undefined,
        },
        { preserveState: true, replace: true },
    );
}

watch(type, () => applyFilters());
watch(search, () => {
    if (timer) {
        clearTimeout(timer);
    }
    timer = setTimeout(applyFilters, 300);
});
</script>

<template>
    <PublicLayout>
        <Head :title="t('news.title')" />

        <section class="bg-[#0f3d2e] py-12 text-white">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <h1 class="text-2xl font-extrabold sm:text-4xl">
                    {{ t('news.title') }}
                </h1>
                <p class="mt-2 text-sm text-[#cfe2d6]">
                    {{ t('home.news_sub') }}
                </p>
            </div>
        </section>

        <section class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8">
            <div
                class="flex flex-col gap-3 rounded-2xl border border-[#e3ded2] bg-white p-4 sm:flex-row"
            >
                <div class="relative flex-1">
                    <Search
                        class="pointer-events-none absolute top-3 left-3.5 h-4 w-4 text-[#6d7c71]"
                    />
                    <input
                        v-model="search"
                        type="search"
                        :placeholder="t('news.search_placeholder')"
                        class="w-full rounded-xl border border-[#e3ded2] bg-[#faf8f4] py-2.5 pr-3 pl-10 text-sm outline-hidden focus:border-[#1b6b4d]"
                    />
                </div>
                <select
                    v-model="type"
                    class="rounded-xl border border-[#e3ded2] bg-[#faf8f4] px-4 py-2.5 text-sm outline-hidden focus:border-[#1b6b4d]"
                >
                    <option value="">{{ t('news.all_types') }}</option>
                    <option value="news">News</option>
                    <option value="agronomy_tip">Agronomy Tips</option>
                    <option value="field_visit">Field Visits</option>
                    <option value="announcement">Announcements</option>
                </select>
            </div>

            <div
                v-if="posts.data.length === 0"
                class="mt-10 rounded-3xl border border-[#e3ded2] bg-white p-12 text-center text-sm text-[#4e5d52]"
            >
                {{ t('news.empty') }}
            </div>

            <div v-else class="mt-8 grid gap-6 md:grid-cols-3">
                <article
                    v-for="post in posts.data"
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
                                class="rounded-lg bg-[#e7f0ea] px-2.5 py-1 font-semibold text-[#0f3d2e]"
                                >{{ post.post_type }}</span
                            >
                            <span>{{ formatDate(post.published_at) }}</span>
                        </div>
                        <h2 class="mt-3 text-lg font-bold text-[#162019]">
                            {{ post.title }}
                        </h2>
                        <p class="mt-2 line-clamp-3 text-sm text-[#4e5d52]">
                            {{ post.excerpt }}
                        </p>
                    </div>

                    <Link
                        :href="`/${locale}/news/${post.slug}`"
                        class="mt-5 inline-flex items-center gap-1 text-sm font-bold text-[#1b6b4d] hover:underline"
                    >
                        <span>{{ t('news.read_more') }}</span>
                        <ArrowRight class="h-4 w-4" />
                    </Link>
                </article>
            </div>

            <PaginationBar :links="posts.links" />
        </section>
    </PublicLayout>
</template>
