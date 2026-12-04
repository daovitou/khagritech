<script setup lang="ts">
import { Head, Link, useForm } from '@inertiajs/vue3';
import { ArrowLeft, ImagePlus, Plus, Trash2, X } from 'lucide-vue-next';
import { computed, reactive, ref } from 'vue';
import BilingualTabs from '@/components/BilingualTabs.vue';
import FieldError from '@/components/FieldError.vue';
import RichTextEditor from '@/components/RichTextEditor.vue';
import { useI18n } from '@/composables/useI18n';
import { useValidation } from '@/composables/useValidation';
import AdminLayout from '@/layouts/AdminLayout.vue';
import type {
    CategoryDto,
    CropDto,
    LocaleCode,
    MediaAssetDto,
    ProductDto,
} from '@/types';

const props = defineProps<{
    product: ProductDto | null;
    categories: CategoryDto[];
    crops: CropDto[];
    mediaAssets: MediaAssetDto[];
}>();

const { t } = useI18n();
const { isRequired, isNonNegativeInt, slugify } = useValidation();
const activeTab = ref<LocaleCode>('km');
const isEdit = Boolean(props.product);

const form = useForm({
    _method: isEdit ? 'put' : 'post',
    row_no: props.product?.row_no ?? 0,
    category_id: props.product?.category_id ?? props.categories[0]?.id ?? '',
    sku: props.product?.sku ?? '',
    npk_formula: props.product?.npk_formula ?? '',
    formulation_type: props.product?.formulation_type ?? 'granular',
    crop_ids: props.product?.crops?.map((c) => c.id) ?? [],
    packaging_variants: props.product?.packaging_variants?.length
        ? props.product.packaging_variants
        : [{ size: '50', unit: 'kg', sku_suffix: '50KG', price_note: '' }],
    nutrients: props.product?.nutrients?.length
        ? props.product.nutrients
        : [
              {
                  symbol: 'N',
                  name_en: 'Nitrogen',
                  name_km: 'អាសូត',
                  percentage: '16%',
              },
          ],
    application_schedules: props.product?.application_schedules?.length
        ? props.product.application_schedules
        : [
              {
                  stage_en: 'Basal',
                  stage_km: 'ដាក់ទ្រាប់បាត',
                  dosage: '150 kg/ha',
                  method_en: 'Broadcast evenly',
                  method_km: 'បាចឱ្យស្មើ',
              },
          ],
    primary_image_id: props.product?.primary_image?.id ?? '',
    thumbnail: null as File | null,
    brochure_media_id: props.product?.brochure_media?.id ?? '',
    is_featured: props.product?.is_featured ?? false,
    is_active: props.product?.is_active ?? true,
    translations: {
        km: {
            name: props.product?.translations.km.name ?? '',
            slug: props.product?.translations.km.slug ?? '',
            short_description:
                props.product?.translations.km.short_description ?? '',
            description: props.product?.translations.km.description ?? '',
            usage_instructions:
                props.product?.translations.km.usage_instructions ?? '',
            safety_precautions:
                props.product?.translations.km.safety_precautions ?? '',
            meta_title: props.product?.translations.km.meta_title ?? '',
            meta_description:
                props.product?.translations.km.meta_description ?? '',
        },
        en: {
            name: props.product?.translations.en.name ?? '',
            slug: props.product?.translations.en.slug ?? '',
            short_description:
                props.product?.translations.en.short_description ?? '',
            description: props.product?.translations.en.description ?? '',
            usage_instructions:
                props.product?.translations.en.usage_instructions ?? '',
            safety_precautions:
                props.product?.translations.en.safety_precautions ?? '',
            meta_title: props.product?.translations.en.meta_title ?? '',
            meta_description:
                props.product?.translations.en.meta_description ?? '',
        },
    },
});

const clientErrors = reactive<Record<string, string | undefined>>({});
const localPreviewUrl = ref<string | null>(null);

const thumbnailPreviewUrl = computed(() => {
    if (localPreviewUrl.value) {
        return localPreviewUrl.value;
    }
    if (form.primary_image_id) {
        const asset = props.mediaAssets.find(
            (m) => m.id === form.primary_image_id,
        );
        if (asset?.url) {
            return asset.url;
        }
        if (props.product?.primary_image?.id === form.primary_image_id) {
            return props.product.primary_image.url;
        }
    }
    return null;
});

function onThumbnailSelected(event: Event) {
    const input = event.target as HTMLInputElement;
    const file = input.files?.[0] ?? null;
    if (!file) {
        return;
    }

    const allowed = ['image/jpeg', 'image/png', 'image/webp'];
    if (!allowed.includes(file.type)) {
        clientErrors.thumbnail = t('validation.invalid_file_type');
        input.value = '';
        return;
    }
    if (file.size > 5 * 1024 * 1024) {
        clientErrors.thumbnail = t('validation.file_too_large');
        input.value = '';
        return;
    }

    clientErrors.thumbnail = undefined;
    form.thumbnail = file;
    if (localPreviewUrl.value) {
        URL.revokeObjectURL(localPreviewUrl.value);
    }
    localPreviewUrl.value = URL.createObjectURL(file);
}

function clearThumbnail() {
    form.thumbnail = null;
    form.primary_image_id = '';
    clientErrors.thumbnail = undefined;
    if (localPreviewUrl.value) {
        URL.revokeObjectURL(localPreviewUrl.value);
        localPreviewUrl.value = null;
    }
}

function autoSlug(loc: LocaleCode) {
    if (!form.translations[loc].slug && form.translations[loc].name) {
        form.translations[loc].slug = slugify(
            form.translations[loc].name,
            loc === 'km' ? 'km' : '',
        );
    }
}

function submit() {
    clientErrors.row_no = isNonNegativeInt(form.row_no) ?? undefined;
    clientErrors.sku = isRequired(form.sku) ?? undefined;
    clientErrors.category_id = isRequired(form.category_id) ?? undefined;
    clientErrors['translations.km.name'] =
        isRequired(form.translations.km.name) ?? undefined;
    clientErrors['translations.km.slug'] =
        isRequired(form.translations.km.slug) ?? undefined;
    clientErrors['translations.en.name'] =
        isRequired(form.translations.en.name) ?? undefined;
    clientErrors['translations.en.slug'] =
        isRequired(form.translations.en.slug) ?? undefined;

    if (Object.values(clientErrors).some(Boolean)) {
        if (
            clientErrors['translations.km.name'] ||
            clientErrors['translations.km.slug']
        ) {
            activeTab.value = 'km';
        } else if (
            clientErrors['translations.en.name'] ||
            clientErrors['translations.en.slug']
        ) {
            activeTab.value = 'en';
        }
        return;
    }

    if (isEdit && props.product) {
        form.post(`/admin/products/${props.product.id}`, {
            forceFormData: true,
        });
    } else {
        form.post('/admin/products', {
            forceFormData: true,
        });
    }
}
</script>

<template>
    <AdminLayout>
        <Head :title="isEdit ? 'Edit Product' : 'Create Product'" />
        <template #header>
            <div class="flex items-center gap-3">
                <Link
                    href="/admin/products"
                    class="rounded-lg border border-[#e3ded2] p-1.5 text-[#0f3d2e] hover:bg-[#e7f0ea]"
                >
                    <ArrowLeft class="h-4 w-4" />
                </Link>
                <h1 class="text-lg font-bold text-[#0f3d2e]">
                    {{
                        isEdit
                            ? `Edit: ${product?.name}`
                            : 'Create Fertilizer Product'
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
                        >SKU *</label
                    >
                    <input
                        v-model="form.sku"
                        type="text"
                        class="w-full rounded-xl border border-[#e3ded2] px-3 py-2 text-sm"
                        placeholder="BDA-NPK-16168"
                    />
                    <FieldError
                        :message="clientErrors.sku || form.errors.sku"
                    />
                </div>

                <div>
                    <label class="mb-1.5 block text-xs font-semibold"
                        >NPK Formula</label
                    >
                    <input
                        v-model="form.npk_formula"
                        type="text"
                        class="w-full rounded-xl border border-[#e3ded2] px-3 py-2 text-sm"
                        placeholder="16-16-8+TE"
                    />
                    <FieldError :message="form.errors.npk_formula" />
                </div>

                <div>
                    <label class="mb-1.5 block text-xs font-semibold"
                        >Category *</label
                    >
                    <select
                        v-model="form.category_id"
                        class="w-full rounded-xl border border-[#e3ded2] px-3 py-2 text-sm"
                    >
                        <option
                            v-for="cat in categories"
                            :key="cat.id"
                            :value="cat.id"
                        >
                            {{ cat.name }}
                        </option>
                    </select>
                    <FieldError
                        :message="
                            clientErrors.category_id || form.errors.category_id
                        "
                    />
                </div>

                <div>
                    <label class="mb-1.5 block text-xs font-semibold"
                        >Formulation Type *</label
                    >
                    <select
                        v-model="form.formulation_type"
                        class="w-full rounded-xl border border-[#e3ded2] px-3 py-2 text-sm"
                    >
                        <option value="granular">Granular</option>
                        <option value="water_soluble">Water Soluble</option>
                        <option value="liquid">Liquid</option>
                        <option value="organic_pellet">Organic Pellet</option>
                        <option value="foliar">Foliar</option>
                    </select>
                    <FieldError :message="form.errors.formulation_type" />
                </div>

                <div class="sm:col-span-2">
                    <label class="mb-1.5 block text-xs font-semibold"
                        >Product Thumbnail (JPG / PNG / WebP)</label
                    >
                    <div
                        class="flex flex-wrap items-center gap-4 rounded-xl border border-[#e3ded2] bg-[#faf8f4] p-3 dark:border-slate-700 dark:bg-slate-800/50"
                    >
                        <div
                            class="relative flex h-20 w-20 shrink-0 items-center justify-center overflow-hidden rounded-xl border border-[#e3ded2] bg-white dark:border-slate-700 dark:bg-slate-900"
                        >
                            <img
                                v-if="thumbnailPreviewUrl"
                                :src="thumbnailPreviewUrl"
                                alt="Product Thumbnail"
                                class="h-full w-full object-cover"
                            />
                            <ImagePlus v-else class="h-6 w-6 text-[#6d7c71]" />
                        </div>

                        <div class="min-w-0 flex-1 space-y-2">
                            <div class="flex flex-wrap items-center gap-2">
                                <label
                                    title="Upload Thumbnail Image"
                                    class="inline-flex cursor-pointer items-center gap-1.5 rounded-lg bg-[#0f3d2e] px-3 py-1.5 text-xs font-bold text-white hover:bg-[#14533c]"
                                >
                                    <ImagePlus class="h-3.5 w-3.5" />
                                    <span>Upload Thumb</span>
                                    <input
                                        type="file"
                                        accept="image/jpeg,image/png,image/webp"
                                        class="hidden"
                                        @change="onThumbnailSelected"
                                    />
                                </label>
                                <button
                                    v-if="thumbnailPreviewUrl"
                                    type="button"
                                    title="Remove Thumbnail"
                                    class="inline-flex items-center gap-1 rounded-lg border border-red-200 px-2.5 py-1.5 text-xs font-semibold text-red-700 hover:bg-red-50"
                                    @click="clearThumbnail"
                                >
                                    <X class="h-3.5 w-3.5" />
                                    <span>Remove</span>
                                </button>
                            </div>
                            <select
                                v-model="form.primary_image_id"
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
                                    clientErrors.thumbnail ||
                                    form.errors.thumbnail ||
                                    form.errors.primary_image_id
                                "
                            />
                        </div>
                    </div>
                </div>

                <div>
                    <label class="mb-1.5 block text-xs font-semibold"
                        >Brochure PDF</label
                    >
                    <select
                        v-model="form.brochure_media_id"
                        class="w-full rounded-xl border border-[#e3ded2] px-3 py-2 text-sm"
                    >
                        <option value="">None</option>
                        <option
                            v-for="m in mediaAssets.filter((a) => !a.is_image)"
                            :key="m.id"
                            :value="m.id"
                        >
                            {{ m.original_name }}
                        </option>
                    </select>
                </div>

                <div class="flex items-center gap-6 sm:col-span-2">
                    <label class="flex items-center gap-2 text-sm font-medium">
                        <input
                            v-model="form.is_active"
                            type="checkbox"
                            class="h-4 w-4 rounded"
                        />
                        <span>Active (Public)</span>
                    </label>
                    <label class="flex items-center gap-2 text-sm font-medium">
                        <input
                            v-model="form.is_featured"
                            type="checkbox"
                            class="h-4 w-4 rounded"
                        />
                        <span>Featured</span>
                    </label>
                </div>

                <div class="sm:col-span-3">
                    <label class="mb-2 block text-xs font-semibold"
                        >Recommended Crops</label
                    >
                    <div class="flex flex-wrap gap-2">
                        <label
                            v-for="crop in crops"
                            :key="crop.id"
                            class="inline-flex items-center gap-2 rounded-xl border border-[#e3ded2] bg-[#faf8f4] px-3 py-1.5 text-xs font-medium"
                        >
                            <input
                                v-model="form.crop_ids"
                                type="checkbox"
                                :value="crop.id"
                                class="h-3.5 w-3.5 rounded"
                            />
                            <span>{{ crop.name }}</span>
                        </label>
                    </div>
                </div>
            </div>

            <!-- Bilingual Editor -->
            <div class="rounded-2xl border border-[#e3ded2] bg-white p-6">
                <div
                    class="mb-4 flex flex-wrap items-center justify-between gap-3"
                >
                    <h2 class="text-base font-bold text-[#0f3d2e]">
                        Bilingual Product Content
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
                            >Name ({{ loc.toUpperCase() }}) *</label
                        >
                        <input
                            v-model="form.translations[loc].name"
                            type="text"
                            class="w-full rounded-xl border border-[#e3ded2] px-3 py-2 text-sm"
                            @blur="autoSlug(loc)"
                        />
                        <FieldError
                            :message="
                                clientErrors[`translations.${loc}.name`] ||
                                form.errors[`translations.${loc}.name`]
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
                            >Short Description ({{ loc.toUpperCase() }})</label
                        >
                        <textarea
                            v-model="form.translations[loc].short_description"
                            rows="2"
                            class="w-full rounded-xl border border-[#e3ded2] px-3 py-2 text-sm"
                        />
                    </div>
                    <div class="sm:col-span-2">
                        <label class="mb-1.5 block text-xs font-semibold"
                            >Full Description ({{ loc.toUpperCase() }})</label
                        >
                        <RichTextEditor
                            v-model="form.translations[loc].description"
                            min-height="200px"
                        />
                    </div>
                    <div class="sm:col-span-2">
                        <label class="mb-1.5 block text-xs font-semibold"
                            >Usage Instructions ({{ loc.toUpperCase() }})</label
                        >
                        <RichTextEditor
                            v-model="form.translations[loc].usage_instructions"
                            min-height="180px"
                        />
                    </div>
                    <div class="sm:col-span-2">
                        <label class="mb-1.5 block text-xs font-semibold"
                            >Safety Precautions ({{ loc.toUpperCase() }})</label
                        >
                        <RichTextEditor
                            v-model="form.translations[loc].safety_precautions"
                            min-height="180px"
                        />
                    </div>
                    <div>
                        <label class="mb-1.5 block text-xs font-semibold"
                            >SEO Meta Title</label
                        >
                        <input
                            v-model="form.translations[loc].meta_title"
                            type="text"
                            class="w-full rounded-xl border border-[#e3ded2] px-3 py-2 text-sm"
                        />
                    </div>
                    <div>
                        <label class="mb-1.5 block text-xs font-semibold"
                            >SEO Meta Description</label
                        >
                        <input
                            v-model="form.translations[loc].meta_description"
                            type="text"
                            class="w-full rounded-xl border border-[#e3ded2] px-3 py-2 text-sm"
                        />
                    </div>
                </div>
            </div>

            <!-- Packaging Variants -->
            <div class="rounded-2xl border border-[#e3ded2] bg-white p-6">
                <div class="mb-3 flex items-center justify-between">
                    <h2 class="text-sm font-bold text-[#0f3d2e]">
                        Packaging Variants
                    </h2>
                    <button
                        type="button"
                        class="inline-flex items-center gap-1 rounded-lg bg-[#e7f0ea] px-3 py-1.5 text-xs font-bold text-[#0f3d2e]"
                        @click="
                            form.packaging_variants.push({
                                size: '',
                                unit: 'kg',
                                sku_suffix: '',
                                price_note: '',
                            })
                        "
                    >
                        <Plus class="h-3.5 w-3.5" /> Add Variant
                    </button>
                </div>
                <div
                    v-for="(v, idx) in form.packaging_variants"
                    :key="idx"
                    class="mb-2 grid gap-2 sm:grid-cols-5"
                >
                    <input
                        v-model="v.size"
                        placeholder="Size (50)"
                        class="rounded-xl border border-[#e3ded2] px-3 py-2 text-xs"
                    />
                    <input
                        v-model="v.unit"
                        placeholder="Unit (kg / L)"
                        class="rounded-xl border border-[#e3ded2] px-3 py-2 text-xs"
                    />
                    <input
                        v-model="v.sku_suffix"
                        placeholder="Suffix"
                        class="rounded-xl border border-[#e3ded2] px-3 py-2 text-xs"
                    />
                    <input
                        v-model="v.price_note"
                        placeholder="Note"
                        class="rounded-xl border border-[#e3ded2] px-3 py-2 text-xs"
                    />
                    <button
                        type="button"
                        class="inline-flex items-center justify-center rounded-xl border border-red-200 text-red-600"
                        @click="form.packaging_variants.splice(idx, 1)"
                    >
                        <Trash2 class="h-4 w-4" />
                    </button>
                </div>
            </div>

            <!-- Nutrients -->
            <div class="rounded-2xl border border-[#e3ded2] bg-white p-6">
                <div class="mb-3 flex items-center justify-between">
                    <h2 class="text-sm font-bold text-[#0f3d2e]">
                        Guaranteed Nutrient Analysis
                    </h2>
                    <button
                        type="button"
                        class="inline-flex items-center gap-1 rounded-lg bg-[#e7f0ea] px-3 py-1.5 text-xs font-bold text-[#0f3d2e]"
                        @click="
                            form.nutrients.push({
                                symbol: '',
                                name_en: '',
                                name_km: '',
                                percentage: '',
                            })
                        "
                    >
                        <Plus class="h-3.5 w-3.5" /> Add Nutrient
                    </button>
                </div>
                <div
                    v-for="(n, idx) in form.nutrients"
                    :key="idx"
                    class="mb-2 grid gap-2 sm:grid-cols-5"
                >
                    <input
                        v-model="n.symbol"
                        placeholder="Symbol (N)"
                        class="rounded-xl border border-[#e3ded2] px-3 py-2 text-xs"
                    />
                    <input
                        v-model="n.name_en"
                        placeholder="Name EN"
                        class="rounded-xl border border-[#e3ded2] px-3 py-2 text-xs"
                    />
                    <input
                        v-model="n.name_km"
                        placeholder="Name KM"
                        class="rounded-xl border border-[#e3ded2] px-3 py-2 text-xs"
                    />
                    <input
                        v-model="n.percentage"
                        placeholder="16.0%"
                        class="rounded-xl border border-[#e3ded2] px-3 py-2 text-xs"
                    />
                    <button
                        type="button"
                        class="inline-flex items-center justify-center rounded-xl border border-red-200 text-red-600"
                        @click="form.nutrients.splice(idx, 1)"
                    >
                        <Trash2 class="h-4 w-4" />
                    </button>
                </div>
            </div>

            <!-- Application Schedules -->
            <div class="rounded-2xl border border-[#e3ded2] bg-white p-6">
                <div class="mb-3 flex items-center justify-between">
                    <h2 class="text-sm font-bold text-[#0f3d2e]">
                        Crop-Stage Application Schedule
                    </h2>
                    <button
                        type="button"
                        class="inline-flex items-center gap-1 rounded-lg bg-[#e7f0ea] px-3 py-1.5 text-xs font-bold text-[#0f3d2e]"
                        @click="
                            form.application_schedules.push({
                                stage_en: '',
                                stage_km: '',
                                dosage: '',
                                method_en: '',
                                method_km: '',
                            })
                        "
                    >
                        <Plus class="h-3.5 w-3.5" /> Add Stage
                    </button>
                </div>
                <div
                    v-for="(s, idx) in form.application_schedules"
                    :key="idx"
                    class="mb-3 grid gap-2 rounded-xl bg-[#faf8f4] p-3 sm:grid-cols-6"
                >
                    <input
                        v-model="s.stage_en"
                        placeholder="Stage EN"
                        class="rounded-lg border border-[#e3ded2] bg-white px-2.5 py-2 text-xs"
                    />
                    <input
                        v-model="s.stage_km"
                        placeholder="Stage KM"
                        class="rounded-lg border border-[#e3ded2] bg-white px-2.5 py-2 text-xs"
                    />
                    <input
                        v-model="s.dosage"
                        placeholder="Dosage"
                        class="rounded-lg border border-[#e3ded2] bg-white px-2.5 py-2 text-xs"
                    />
                    <input
                        v-model="s.method_en"
                        placeholder="Method EN"
                        class="rounded-lg border border-[#e3ded2] bg-white px-2.5 py-2 text-xs"
                    />
                    <input
                        v-model="s.method_km"
                        placeholder="Method KM"
                        class="rounded-lg border border-[#e3ded2] bg-white px-2.5 py-2 text-xs"
                    />
                    <button
                        type="button"
                        class="inline-flex items-center justify-center rounded-lg border border-red-200 bg-white text-red-600"
                        @click="form.application_schedules.splice(idx, 1)"
                    >
                        <Trash2 class="h-4 w-4" />
                    </button>
                </div>
            </div>

            <div class="flex justify-end gap-3">
                <Link
                    href="/admin/products"
                    class="rounded-xl border border-[#e3ded2] bg-white px-5 py-2.5 text-sm font-semibold"
                >
                    {{ t('common.cancel') }}
                </Link>
                <button
                    type="submit"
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
