<script setup lang="ts">
import { Head, Link, useForm } from '@inertiajs/vue3';
import { ArrowLeft, ImagePlus, X } from 'lucide-vue-next';
import { computed, reactive, ref } from 'vue';
import BilingualTabs from '@/components/BilingualTabs.vue';
import FieldError from '@/components/FieldError.vue';
import { useI18n } from '@/composables/useI18n';
import { useValidation } from '@/composables/useValidation';
import AdminLayout from '@/layouts/AdminLayout.vue';
import type {
    HeroSlideDto,
    LocaleCode,
    MediaAssetDto,
    ProductDto,
} from '@/types';

const props = defineProps<{
    slide: HeroSlideDto | null;
    products: ProductDto[];
    mediaAssets: MediaAssetDto[];
}>();

const { t } = useI18n();
const { isRequired, isNonNegativeInt } = useValidation();
const activeTab = ref<LocaleCode>('km');
const isEdit = Boolean(props.slide);

const form = useForm({
    _method: isEdit ? 'put' : 'post',
    row_no: props.slide?.row_no ?? 0,
    slide_type: props.slide?.slide_type ?? 'custom',
    image_id: props.slide?.image?.id ?? '',
    image: null as File | null,
    product_id: props.slide?.product_id ?? '',
    cta_url: props.slide?.cta_url ?? '/products',
    is_active: props.slide?.is_active ?? true,
    translations: {
        km: {
            badge: props.slide?.translations.km.badge ?? '',
            title: props.slide?.translations.km.title ?? '',
            subtitle: props.slide?.translations.km.subtitle ?? '',
            cta_label: props.slide?.translations.km.cta_label ?? '',
            secondary_cta_label:
                props.slide?.translations.km.secondary_cta_label ?? '',
        },
        en: {
            badge: props.slide?.translations.en.badge ?? '',
            title: props.slide?.translations.en.title ?? '',
            subtitle: props.slide?.translations.en.subtitle ?? '',
            cta_label: props.slide?.translations.en.cta_label ?? '',
            secondary_cta_label:
                props.slide?.translations.en.secondary_cta_label ?? '',
        },
    },
});

const clientErrors = reactive<Record<string, string | undefined>>({});
const localPreviewUrl = ref<string | null>(null);

const imagePreviewUrl = computed(() => {
    if (localPreviewUrl.value) {
        return localPreviewUrl.value;
    }
    if (form.image_id) {
        const asset = props.mediaAssets.find((m) => m.id === form.image_id);
        if (asset?.url) {
            return asset.url;
        }
        if (props.slide?.image?.id === form.image_id) {
            return props.slide.image.url;
        }
    }
    return null;
});

function onImageSelected(event: Event) {
    const input = event.target as HTMLInputElement;
    const file = input.files?.[0] ?? null;
    if (!file) {
        return;
    }

    const allowed = ['image/jpeg', 'image/png', 'image/webp'];
    if (!allowed.includes(file.type)) {
        clientErrors.image = t('validation.invalid_file_type');
        input.value = '';
        return;
    }
    if (file.size > 5 * 1024 * 1024) {
        clientErrors.image = t('validation.file_too_large');
        input.value = '';
        return;
    }

    clientErrors.image = undefined;
    form.image = file;
    if (localPreviewUrl.value) {
        URL.revokeObjectURL(localPreviewUrl.value);
    }
    localPreviewUrl.value = URL.createObjectURL(file);
}

function clearImage() {
    form.image = null;
    form.image_id = '';
    clientErrors.image = undefined;
    if (localPreviewUrl.value) {
        URL.revokeObjectURL(localPreviewUrl.value);
        localPreviewUrl.value = null;
    }
}

function submit() {
    clientErrors.row_no = isNonNegativeInt(form.row_no) ?? undefined;
    for (const loc of ['km', 'en'] as LocaleCode[]) {
        clientErrors[`translations.${loc}.title`] =
            isRequired(form.translations[loc].title) ?? undefined;
    }

    if (Object.values(clientErrors).some(Boolean)) {
        if (clientErrors['translations.km.title']) {
            activeTab.value = 'km';
        } else if (clientErrors['translations.en.title']) {
            activeTab.value = 'en';
        }
        return;
    }

    if (isEdit && props.slide) {
        form.post(`/admin/slides/${props.slide.id}`, {
            forceFormData: true,
        });
    } else {
        form.post('/admin/slides', {
            forceFormData: true,
        });
    }
}
</script>

<template>
    <AdminLayout>
        <Head :title="isEdit ? t('common.edit') : t('common.create')" />
        <template #header>
            <div class="flex items-center gap-3">
                <Link
                    href="/admin/slides"
                    :title="t('common.back')"
                    class="rounded-lg border border-[#d6d0c4] p-1.5 text-[#0f3d2e] hover:bg-[#f4f7f5] dark:border-slate-700 dark:text-emerald-300 dark:hover:bg-slate-800"
                >
                    <ArrowLeft class="h-4 w-4" />
                </Link>
                <h1
                    class="text-lg font-bold text-[#0f3d2e] dark:text-[#e6f3eb]"
                >
                    {{ isEdit ? 'Edit Hero Slide' : 'Create Hero Slide' }}
                </h1>
            </div>
        </template>

        <form class="space-y-6" @submit.prevent="submit">
            <div
                class="grid gap-4 rounded-2xl border border-[#e3ded2] bg-white p-6 shadow-xs sm:grid-cols-3 dark:border-slate-800 dark:bg-slate-900"
            >
                <div>
                    <label class="mb-1.5 block text-xs font-semibold">
                        {{ t('common.row_no') }} *
                    </label>
                    <input
                        v-model.number="form.row_no"
                        type="number"
                        min="0"
                        class="w-full rounded-xl border border-[#d6d0c4] px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-800 dark:text-slate-100"
                    />
                    <FieldError
                        :message="clientErrors.row_no || form.errors.row_no"
                    />
                </div>

                <div>
                    <label class="mb-1.5 block text-xs font-semibold">
                        Slide Layout Type *
                    </label>
                    <select
                        v-model="form.slide_type"
                        class="w-full rounded-xl border border-[#d6d0c4] px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-800 dark:text-slate-100"
                    >
                        <option value="hero">Hero + Bento Stats Card</option>
                        <option value="product">Product Showcase</option>
                        <option value="custom">Custom Banner + Image</option>
                    </select>
                    <FieldError :message="form.errors.slide_type" />
                </div>

                <div>
                    <label class="mb-1.5 block text-xs font-semibold">
                        Primary CTA URL (relative, e.g. /products)
                    </label>
                    <input
                        v-model="form.cta_url"
                        type="text"
                        placeholder="/products"
                        class="w-full rounded-xl border border-[#d6d0c4] px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-800 dark:text-slate-100"
                    />
                    <FieldError :message="form.errors.cta_url" />
                </div>

                <div v-if="form.slide_type === 'product'">
                    <label class="mb-1.5 block text-xs font-semibold">
                        Linked Product (Optional)
                    </label>
                    <select
                        v-model="form.product_id"
                        class="w-full rounded-xl border border-[#d6d0c4] px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-800 dark:text-slate-100"
                    >
                        <option value="">None</option>
                        <option v-for="p in products" :key="p.id" :value="p.id">
                            {{ p.translations.en.name }} ({{ p.sku }})
                        </option>
                    </select>
                </div>

                <div class="sm:col-span-2">
                    <label class="mb-1.5 block text-xs font-semibold">
                        Slide Image (JPG / PNG / WebP)
                    </label>
                    <div
                        class="flex flex-wrap items-center gap-4 rounded-xl border border-[#e3ded2] bg-[#faf8f4] p-3 dark:border-slate-700 dark:bg-slate-800/50"
                    >
                        <div
                            class="flex h-20 w-28 shrink-0 items-center justify-center overflow-hidden rounded-xl border border-[#e3ded2] bg-white dark:border-slate-700 dark:bg-slate-900"
                        >
                            <img
                                v-if="imagePreviewUrl"
                                :src="imagePreviewUrl"
                                alt="Slide Preview"
                                class="h-full w-full object-cover"
                            />
                            <ImagePlus v-else class="h-6 w-6 text-[#6d7c71]" />
                        </div>

                        <div class="min-w-0 flex-1 space-y-2">
                            <div class="flex flex-wrap items-center gap-2">
                                <label
                                    title="Upload Slide Image"
                                    class="inline-flex cursor-pointer items-center gap-1.5 rounded-lg bg-[#0f3d2e] px-3 py-1.5 text-xs font-bold text-white hover:bg-[#14533c]"
                                >
                                    <ImagePlus class="h-3.5 w-3.5" />
                                    <span>Upload Image</span>
                                    <input
                                        type="file"
                                        accept="image/jpeg,image/png,image/webp"
                                        class="hidden"
                                        @change="onImageSelected"
                                    />
                                </label>
                                <button
                                    v-if="imagePreviewUrl"
                                    type="button"
                                    title="Remove Image"
                                    class="inline-flex items-center gap-1 rounded-lg border border-red-200 px-2.5 py-1.5 text-xs font-semibold text-red-700 hover:bg-red-50"
                                    @click="clearImage"
                                >
                                    <X class="h-3.5 w-3.5" />
                                    <span>Remove</span>
                                </button>
                            </div>
                            <select
                                v-model="form.image_id"
                                title="Or choose from Media Library"
                                class="w-full rounded-xl border border-[#e3ded2] bg-white px-3 py-1.5 text-xs dark:border-slate-700 dark:bg-slate-900"
                            >
                                <option value="">
                                    Or choose existing from Media Library...
                                </option>
                                <option
                                    v-for="m in mediaAssets.filter(
                                        (a) => a.is_image,
                                    )"
                                    :key="m.id"
                                    :value="m.id"
                                >
                                    {{ m.original_name }}
                                </option>
                            </select>
                            <FieldError
                                :message="
                                    clientErrors.image ||
                                    form.errors.image ||
                                    form.errors.image_id
                                "
                            />
                        </div>
                    </div>
                </div>

                <div class="flex items-center pt-4">
                    <label class="flex items-center gap-2 text-sm font-medium">
                        <input
                            v-model="form.is_active"
                            type="checkbox"
                            class="h-4 w-4 rounded"
                        />
                        <span>Active on Home Slideshow</span>
                    </label>
                </div>
            </div>

            <div
                class="rounded-2xl border border-[#e3ded2] bg-white p-6 shadow-xs dark:border-slate-800 dark:bg-slate-900"
            >
                <BilingualTabs
                    v-model="activeTab"
                    :errors="form.errors"
                    class="mb-5"
                />

                <div
                    v-for="loc in ['km', 'en'] as LocaleCode[]"
                    v-show="activeTab === loc"
                    :key="loc"
                    class="grid gap-4 sm:grid-cols-2"
                >
                    <div>
                        <label class="mb-1.5 block text-xs font-semibold">
                            Badge ({{ loc.toUpperCase() }})
                        </label>
                        <input
                            v-model="form.translations[loc].badge"
                            type="text"
                            class="w-full rounded-xl border border-[#d6d0c4] px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-800 dark:text-slate-100"
                        />
                    </div>
                    <div>
                        <label class="mb-1.5 block text-xs font-semibold">
                            Headline Title ({{ loc.toUpperCase() }}) *
                        </label>
                        <input
                            v-model="form.translations[loc].title"
                            type="text"
                            class="w-full rounded-xl border border-[#d6d0c4] px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-800 dark:text-slate-100"
                        />
                        <FieldError
                            :message="
                                clientErrors[`translations.${loc}.title`] ||
                                form.errors[`translations.${loc}.title`]
                            "
                        />
                    </div>
                    <div class="sm:col-span-2">
                        <label class="mb-1.5 block text-xs font-semibold">
                            Subtitle ({{ loc.toUpperCase() }})
                        </label>
                        <textarea
                            v-model="form.translations[loc].subtitle"
                            rows="3"
                            class="w-full rounded-xl border border-[#d6d0c4] px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-800 dark:text-slate-100"
                        />
                    </div>
                    <div>
                        <label class="mb-1.5 block text-xs font-semibold">
                            Primary CTA Label ({{ loc.toUpperCase() }})
                        </label>
                        <input
                            v-model="form.translations[loc].cta_label"
                            type="text"
                            class="w-full rounded-xl border border-[#d6d0c4] px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-800 dark:text-slate-100"
                        />
                    </div>
                    <div>
                        <label class="mb-1.5 block text-xs font-semibold">
                            Secondary CTA Label ({{ loc.toUpperCase() }})
                        </label>
                        <input
                            v-model="form.translations[loc].secondary_cta_label"
                            type="text"
                            class="w-full rounded-xl border border-[#d6d0c4] px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-800 dark:text-slate-100"
                        />
                    </div>
                </div>
            </div>

            <div class="flex justify-end gap-3">
                <Link
                    href="/admin/slides"
                    :title="t('common.cancel')"
                    class="rounded-xl border border-[#d6d0c4] px-5 py-2.5 text-sm font-semibold text-[#3c4b41] hover:bg-[#f4f7f5] dark:border-slate-700 dark:text-slate-200 dark:hover:bg-slate-800"
                >
                    {{ t('common.cancel') }}
                </Link>
                <button
                    type="submit"
                    :title="t('common.save')"
                    :disabled="form.processing"
                    class="rounded-xl bg-[#0f3d2e] px-6 py-2.5 text-sm font-bold text-white hover:bg-[#14533c] disabled:opacity-50"
                >
                    {{
                        form.processing ? t('common.loading') : t('common.save')
                    }}
                </button>
            </div>
        </form>
    </AdminLayout>
</template>
