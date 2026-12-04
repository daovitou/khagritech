<script setup lang="ts">
import { Head, Link, useForm } from '@inertiajs/vue3';
import { ArrowLeft, Image as ImageIcon, Upload, X } from 'lucide-vue-next';
import { reactive, ref } from 'vue';
import BilingualTabs from '@/components/BilingualTabs.vue';
import FieldError from '@/components/FieldError.vue';
import RichTextEditor from '@/components/RichTextEditor.vue';
import { useI18n } from '@/composables/useI18n';
import { useValidation } from '@/composables/useValidation';
import AdminLayout from '@/layouts/AdminLayout.vue';
import type { CategoryDto, LocaleCode, MediaAssetDto, PostDto } from '@/types';

const props = defineProps<{
    post: PostDto | null;
    categories: CategoryDto[];
    mediaAssets: MediaAssetDto[];
}>();

const { t } = useI18n();
const { isRequired, isNonNegativeInt, slugify } = useValidation();
const activeTab = ref<LocaleCode>('km');
const isEdit = Boolean(props.post);
const mediaModalOpen = ref(false);
const thumbnailPreviewUrl = ref<string | null>(
    props.post?.featured_image?.url ?? null,
);

const form = useForm({
    _method: isEdit ? ('put' as const) : undefined,
    row_no: props.post?.row_no ?? 0,
    category_id: props.post?.category_id ?? '',
    featured_image_id: props.post?.featured_image?.id ?? '',
    featured_image: null as File | null,
    post_type: props.post?.post_type ?? 'news',
    status: props.post?.status ?? 'published',
    is_featured: props.post?.is_featured ?? false,
    published_at: props.post?.published_at
        ? props.post.published_at.slice(0, 10)
        : '',
    translations: {
        km: {
            title: props.post?.translations.km.title ?? '',
            slug: props.post?.translations.km.slug ?? '',
            excerpt: props.post?.translations.km.excerpt ?? '',
            content: props.post?.translations.km.content ?? '',
            meta_title: props.post?.translations.km.meta_title ?? '',
            meta_description:
                props.post?.translations.km.meta_description ?? '',
        },
        en: {
            title: props.post?.translations.en.title ?? '',
            slug: props.post?.translations.en.slug ?? '',
            excerpt: props.post?.translations.en.excerpt ?? '',
            content: props.post?.translations.en.content ?? '',
            meta_title: props.post?.translations.en.meta_title ?? '',
            meta_description:
                props.post?.translations.en.meta_description ?? '',
        },
    },
});

const clientErrors = reactive<Record<string, string | undefined>>({});

function autoSlug(loc: LocaleCode) {
    if (!form.translations[loc].slug && form.translations[loc].title) {
        form.translations[loc].slug = slugify(
            form.translations[loc].title,
            loc === 'km' ? 'km' : '',
        );
    }
}

function onThumbnailFileChange(event: Event): void {
    const input = event.target as HTMLInputElement;
    const file = input.files?.[0] ?? null;
    if (!file) {
        return;
    }
    form.featured_image = file;
    form.featured_image_id = '';
    thumbnailPreviewUrl.value = URL.createObjectURL(file);
}

function pickMediaThumbnail(asset: MediaAssetDto): void {
    form.featured_image = null;
    form.featured_image_id = asset.id;
    thumbnailPreviewUrl.value = asset.url;
    mediaModalOpen.value = false;
}

function clearThumbnail(): void {
    form.featured_image = null;
    form.featured_image_id = '';
    thumbnailPreviewUrl.value = null;
}

function submit() {
    clientErrors.row_no = isNonNegativeInt(form.row_no) ?? undefined;
    for (const loc of ['km', 'en'] as LocaleCode[]) {
        clientErrors[`translations.${loc}.title`] =
            isRequired(form.translations[loc].title) ?? undefined;
        clientErrors[`translations.${loc}.slug`] =
            isRequired(form.translations[loc].slug) ?? undefined;
        clientErrors[`translations.${loc}.content`] =
            isRequired(form.translations[loc].content) ?? undefined;
    }

    if (Object.values(clientErrors).some(Boolean)) {
        if (
            clientErrors['translations.km.title'] ||
            clientErrors['translations.km.slug'] ||
            clientErrors['translations.km.content']
        ) {
            activeTab.value = 'km';
        } else {
            activeTab.value = 'en';
        }
        return;
    }

    if (isEdit && props.post) {
        form.post(`/admin/posts/${props.post.id}`, { forceFormData: true });
    } else {
        form.post('/admin/posts', { forceFormData: true });
    }
}
</script>

<template>
    <AdminLayout>
        <Head :title="isEdit ? 'Edit Post' : 'Create Post'" />
        <template #header>
            <div class="flex items-center gap-3">
                <Link
                    href="/admin/posts"
                    class="rounded-lg border border-[#e3ded2] p-1.5 text-[#0f3d2e]"
                    ><ArrowLeft class="h-4 w-4"
                /></Link>
                <h1 class="text-lg font-bold text-[#0f3d2e]">
                    {{
                        isEdit ? 'Edit News / Article' : 'Create News / Article'
                    }}
                </h1>
            </div>
        </template>

        <form class="space-y-6" @submit.prevent="submit" novalidate>
            <div
                class="grid gap-4 rounded-2xl border border-[#e3ded2] bg-white p-6 sm:grid-cols-3"
            >
                <div>
                    <label class="mb-1.5 block text-xs font-semibold"
                        >{{ t('common.row_no') }} *</label
                    >
                    <input
                        v-model.number="form.row_no"
                        type="number"
                        min="0"
                        class="w-full rounded-xl border border-[#e3ded2] px-3 py-2 text-sm"
                    />
                    <FieldError
                        :message="clientErrors.row_no || form.errors.row_no"
                    />
                </div>
                <div>
                    <label class="mb-1.5 block text-xs font-semibold"
                        >Post Type *</label
                    >
                    <select
                        v-model="form.post_type"
                        class="w-full rounded-xl border border-[#e3ded2] px-3 py-2 text-sm"
                    >
                        <option value="news">News</option>
                        <option value="agronomy_tip">Agronomy Tip</option>
                        <option value="field_visit">Field Visit</option>
                        <option value="announcement">Announcement</option>
                    </select>
                </div>
                <div>
                    <label class="mb-1.5 block text-xs font-semibold"
                        >Status *</label
                    >
                    <select
                        v-model="form.status"
                        class="w-full rounded-xl border border-[#e3ded2] px-3 py-2 text-sm"
                    >
                        <option value="published">Published</option>
                        <option value="draft">Draft</option>
                        <option value="archived">Archived</option>
                    </select>
                </div>
                <div>
                    <label class="mb-1.5 block text-xs font-semibold"
                        >Category</label
                    >
                    <select
                        v-model="form.category_id"
                        class="w-full rounded-xl border border-[#e3ded2] px-3 py-2 text-sm"
                    >
                        <option value="">None</option>
                        <option
                            v-for="cat in categories"
                            :key="cat.id"
                            :value="cat.id"
                        >
                            {{ cat.name }}
                        </option>
                    </select>
                </div>
                <div>
                    <label class="mb-1.5 block text-xs font-semibold"
                        >Publish Date</label
                    >
                    <input
                        v-model="form.published_at"
                        type="date"
                        class="w-full rounded-xl border border-[#e3ded2] px-3 py-2 text-sm"
                    />
                </div>
                <div class="sm:col-span-3">
                    <label class="mb-1.5 block text-xs font-semibold"
                        >Article Thumbnail / Featured Image</label
                    >
                    <div
                        class="flex flex-wrap items-center gap-4 rounded-2xl border border-[#e3ded2] bg-[#faf8f4] p-4"
                    >
                        <div
                            class="flex h-24 w-40 shrink-0 items-center justify-center overflow-hidden rounded-xl border border-[#e3ded2] bg-white"
                        >
                            <img
                                v-if="thumbnailPreviewUrl"
                                :src="thumbnailPreviewUrl"
                                alt="Article thumbnail"
                                class="h-full w-full object-cover"
                            />
                            <ImageIcon v-else class="h-6 w-6 text-[#8aa192]" />
                        </div>

                        <div class="flex flex-wrap items-center gap-2.5">
                            <label
                                title="Upload thumbnail image"
                                class="inline-flex cursor-pointer items-center gap-2 rounded-xl border border-[#e3ded2] bg-white px-4 py-2 text-xs font-semibold text-[#162019] transition hover:bg-[#f2efe8]"
                            >
                                <Upload class="h-4 w-4" />
                                <span>Upload Thumbnail</span>
                                <input
                                    type="file"
                                    accept="image/png,image/jpeg,image/webp"
                                    class="hidden"
                                    @change="onThumbnailFileChange"
                                />
                            </label>

                            <button
                                type="button"
                                title="Choose thumbnail from Media Library"
                                class="inline-flex items-center gap-2 rounded-xl border border-[#e3ded2] bg-white px-4 py-2 text-xs font-semibold text-[#162019] transition hover:bg-[#f2efe8]"
                                @click="mediaModalOpen = true"
                            >
                                <ImageIcon class="h-4 w-4" />
                                <span>Choose from Media</span>
                            </button>

                            <button
                                v-if="thumbnailPreviewUrl"
                                type="button"
                                title="Remove thumbnail"
                                class="inline-flex items-center gap-1.5 rounded-xl border border-red-200 bg-red-50 px-3 py-2 text-xs font-semibold text-red-700 hover:bg-red-100"
                                @click="clearThumbnail"
                            >
                                <X class="h-3.5 w-3.5" />
                                <span>Remove</span>
                            </button>
                        </div>
                    </div>
                    <FieldError
                        :message="
                            form.errors.featured_image ||
                            form.errors.featured_image_id
                        "
                    />
                </div>
            </div>

            <div class="rounded-2xl border border-[#e3ded2] bg-white p-6">
                <div class="mb-4 flex items-center justify-between">
                    <h2 class="text-base font-bold text-[#0f3d2e]">
                        Bilingual Article Content
                    </h2>
                    <BilingualTabs
                        v-model="activeTab"
                        :errors="{
                            ...form.errors,
                            ...(clientErrors as Record<string, string>),
                        }"
                    />
                </div>

                <div
                    v-for="loc in ['km', 'en'] as LocaleCode[]"
                    v-show="activeTab === loc"
                    :key="loc"
                    class="grid gap-4 sm:grid-cols-2"
                >
                    <div>
                        <label class="mb-1.5 block text-xs font-semibold"
                            >Title ({{ loc.toUpperCase() }}) *</label
                        >
                        <input
                            v-model="form.translations[loc].title"
                            type="text"
                            class="w-full rounded-xl border border-[#e3ded2] px-3 py-2 text-sm"
                            @blur="autoSlug(loc)"
                        />
                        <FieldError
                            :message="
                                clientErrors[`translations.${loc}.title`] ||
                                form.errors[`translations.${loc}.title`]
                            "
                        />
                    </div>
                    <div>
                        <label class="mb-1.5 block text-xs font-semibold"
                            >Slug ({{ loc.toUpperCase() }}) *</label
                        >
                        <input
                            v-model="form.translations[loc].slug"
                            type="text"
                            class="w-full rounded-xl border border-[#e3ded2] px-3 py-2 text-sm"
                        />
                        <FieldError
                            :message="
                                clientErrors[`translations.${loc}.slug`] ||
                                form.errors[`translations.${loc}.slug`]
                            "
                        />
                    </div>
                    <div class="sm:col-span-2">
                        <label class="mb-1.5 block text-xs font-semibold"
                            >Excerpt</label
                        >
                        <textarea
                            v-model="form.translations[loc].excerpt"
                            rows="2"
                            class="w-full rounded-xl border border-[#e3ded2] px-3 py-2 text-sm"
                        />
                    </div>
                    <div class="sm:col-span-2">
                        <label class="mb-1.5 block text-xs font-semibold"
                            >Content ({{ loc.toUpperCase() }}) *</label
                        >
                        <RichTextEditor
                            v-model="form.translations[loc].content"
                            min-height="280px"
                        />
                        <FieldError
                            :message="
                                clientErrors[`translations.${loc}.content`] ||
                                form.errors[`translations.${loc}.content`]
                            "
                        />
                    </div>
                    <div>
                        <label class="mb-1.5 block text-xs font-semibold"
                            >Meta Title</label
                        >
                        <input
                            v-model="form.translations[loc].meta_title"
                            type="text"
                            class="w-full rounded-xl border border-[#e3ded2] px-3 py-2 text-sm"
                        />
                    </div>
                    <div>
                        <label class="mb-1.5 block text-xs font-semibold"
                            >Meta Description</label
                        >
                        <input
                            v-model="form.translations[loc].meta_description"
                            type="text"
                            class="w-full rounded-xl border border-[#e3ded2] px-3 py-2 text-sm"
                        />
                    </div>
                </div>
            </div>

            <div class="flex justify-end gap-3">
                <Link
                    href="/admin/posts"
                    class="rounded-xl border border-[#e3ded2] bg-white px-5 py-2.5 text-sm font-semibold"
                    >{{ t('common.cancel') }}</Link
                >
                <button
                    type="submit"
                    :disabled="form.processing"
                    class="rounded-xl bg-[#0f3d2e] px-6 py-2.5 text-sm font-bold text-white disabled:opacity-50"
                >
                    {{
                        form.processing ? t('common.loading') : t('common.save')
                    }}
                </button>
            </div>
        </form>

        <!-- Media Library Picker Modal -->
        <div
            v-if="mediaModalOpen"
            class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4 backdrop-blur-xs"
        >
            <div
                class="flex max-h-[85vh] w-full max-w-3xl flex-col overflow-hidden rounded-3xl border border-[#e3ded2] bg-white shadow-xl"
            >
                <div
                    class="flex items-center justify-between border-b border-[#e3ded2] px-6 py-4"
                >
                    <h3 class="text-base font-bold text-[#162019]">
                        Select Thumbnail from Media Library
                    </h3>
                    <button
                        type="button"
                        title="Close media picker"
                        class="rounded-lg p-1.5 text-[#55665a] hover:bg-[#f2efe8]"
                        @click="mediaModalOpen = false"
                    >
                        <X class="h-5 w-5" />
                    </button>
                </div>

                <div
                    class="grid grid-cols-3 gap-3 overflow-y-auto p-6 sm:grid-cols-4 md:grid-cols-5"
                >
                    <button
                        v-for="asset in mediaAssets.filter((a) => a.is_image)"
                        :key="asset.id"
                        type="button"
                        :title="asset.original_name"
                        class="group overflow-hidden rounded-2xl border border-[#e3ded2] bg-[#faf8f4] text-left transition hover:border-[#0f3d2e]"
                        @click="pickMediaThumbnail(asset)"
                    >
                        <img
                            :src="asset.url"
                            :alt="asset.original_name"
                            class="h-24 w-full object-cover transition group-hover:scale-105"
                        />
                        <div class="truncate px-2 py-1 text-[11px]">
                            {{ asset.original_name }}
                        </div>
                    </button>
                </div>
            </div>
        </div>
    </AdminLayout>
</template>
