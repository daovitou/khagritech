<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { ArrowLeft, Calendar, ImageOff } from 'lucide-vue-next';
import RichContent from '@/components/RichContent.vue';
import { useI18n } from '@/composables/useI18n';
import PublicLayout from '@/layouts/PublicLayout.vue';
import type { PostDto } from '@/types';

defineProps<{
    post: PostDto;
    recentPosts: PostDto[];
}>();

const { t, locale, formatDate } = useI18n();
</script>

<template>
    <PublicLayout>
        <Head :title="post.title" />

        <article class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8">
            <Link
                :href="`/${locale}/news`"
                class="inline-flex items-center gap-1.5 text-sm font-semibold text-[#1b6b4d] hover:underline"
            >
                <ArrowLeft class="h-4 w-4" />
                <span>{{ t('news.title') }}</span>
            </Link>

            <div
                class="mt-6 rounded-3xl border border-[#e3ded2] bg-white p-6 shadow-xs sm:p-10"
            >
                <div
                    class="flex flex-wrap items-center gap-3 text-xs text-[#55665a]"
                >
                    <span
                        class="rounded-full bg-[#e7f0ea] px-3 py-1 font-bold text-[#0f3d2e]"
                        >{{ post.post_type }}</span
                    >
                    <span class="inline-flex items-center gap-1">
                        <Calendar class="h-3.5 w-3.5" />
                        {{ formatDate(post.published_at) }}
                    </span>
                    <span v-if="post.author">• {{ post.author.name }}</span>
                </div>

                <h1
                    class="mt-4 text-2xl font-extrabold text-[#162019] sm:text-4xl"
                >
                    {{ post.title }}
                </h1>

                <img
                    v-if="post.featured_image"
                    :src="post.featured_image.url"
                    :alt="post.title"
                    class="mt-6 max-h-96 w-full rounded-2xl object-cover"
                />

                <p
                    v-if="post.excerpt"
                    class="mt-6 rounded-2xl bg-[#faf8f4] p-4 text-sm font-medium text-[#2c3a30]"
                >
                    {{ post.excerpt }}
                </p>

                <RichContent :content="post.content" class="mt-6" />
            </div>

            <div v-if="recentPosts.length > 0" class="mt-12">
                <h2 class="text-lg font-bold text-[#0f3d2e]">
                    {{ t('home.news_title') }}
                </h2>
                <div class="mt-4 grid gap-4 sm:grid-cols-3">
                    <Link
                        v-for="item in recentPosts"
                        :key="item.id"
                        :href="`/${locale}/news/${item.slug}`"
                        class="rounded-2xl border border-[#e3ded2] bg-white p-3 hover:border-[#1b6b4d]"
                    >
                        <img
                            v-if="item.featured_image"
                            :src="item.featured_image.url"
                            :alt="item.title"
                            loading="lazy"
                            class="mb-3 h-32 w-full rounded-xl object-cover"
                        />
                        <div
                            v-else
                            class="mb-3 flex h-32 w-full flex-col items-center justify-center gap-1.5 rounded-xl border border-dashed border-[#d9d3c5] bg-[#f6f3ec] text-[#7c8c80] dark:border-[#1e3328] dark:bg-[#13261d] dark:text-[#8aa192]"
                        >
                            <ImageOff class="h-5 w-5 opacity-70" />
                            <span class="text-[11px] font-medium">{{
                                locale === 'km' ? 'មិនមានរូបភាព' : 'No Thumbnail'
                            }}</span>
                        </div>
                        <div class="text-xs text-[#6d7c71]">
                            {{ formatDate(item.published_at) }}
                        </div>
                        <div class="mt-1 font-bold text-[#162019]">
                            {{ item.title }}
                        </div>
                    </Link>
                </div>
            </div>
        </article>
    </PublicLayout>
</template>
