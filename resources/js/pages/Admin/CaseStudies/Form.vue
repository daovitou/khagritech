<script setup lang="ts">
import { Head, Link, useForm } from '@inertiajs/vue3';
import { ArrowLeft } from 'lucide-vue-next';
import { reactive, ref } from 'vue';
import BilingualTabs from '@/components/BilingualTabs.vue';
import FieldError from '@/components/FieldError.vue';
import RichTextEditor from '@/components/RichTextEditor.vue';
import { useI18n } from '@/composables/useI18n';
import { useValidation } from '@/composables/useValidation';
import AdminLayout from '@/layouts/AdminLayout.vue';
import type {
    CaseStudyDto,
    CropDto,
    LocaleCode,
    MediaAssetDto,
    ProductDto,
} from '@/types';

const props = defineProps<{
    caseStudy: CaseStudyDto | null;
    crops: CropDto[];
    products: ProductDto[];
    mediaAssets: MediaAssetDto[];
}>();

const { t } = useI18n();
const { isRequired, isNonNegativeInt, slugify } = useValidation();
const activeTab = ref<LocaleCode>('km');
const isEdit = Boolean(props.caseStudy);

const form = useForm({
    row_no: props.caseStudy?.row_no ?? 0,
    crop_id: props.caseStudy?.crop_id ?? '',
    product_id: props.caseStudy?.product_id ?? '',
    featured_image_id: props.caseStudy?.featured_image?.id ?? '',
    province: props.caseStudy?.province ?? '',
    yield_increase_percent: props.caseStudy?.yield_increase_percent ?? '',
    trial_date: props.caseStudy?.trial_date ?? '',
    is_featured: props.caseStudy?.is_featured ?? false,
    is_active: props.caseStudy?.is_active ?? true,
    translations: {
        km: {
            title: props.caseStudy?.translations.km.title ?? '',
            slug: props.caseStudy?.translations.km.slug ?? '',
            farmer_or_farm_name:
                props.caseStudy?.translations.km.farmer_or_farm_name ?? '',
            summary: props.caseStudy?.translations.km.summary ?? '',
            challenge: props.caseStudy?.translations.km.challenge ?? '',
            solution: props.caseStudy?.translations.km.solution ?? '',
            results: props.caseStudy?.translations.km.results ?? '',
            meta_title: props.caseStudy?.translations.km.meta_title ?? '',
            meta_description:
                props.caseStudy?.translations.km.meta_description ?? '',
        },
        en: {
            title: props.caseStudy?.translations.en.title ?? '',
            slug: props.caseStudy?.translations.en.slug ?? '',
            farmer_or_farm_name:
                props.caseStudy?.translations.en.farmer_or_farm_name ?? '',
            summary: props.caseStudy?.translations.en.summary ?? '',
            challenge: props.caseStudy?.translations.en.challenge ?? '',
            solution: props.caseStudy?.translations.en.solution ?? '',
            results: props.caseStudy?.translations.en.results ?? '',
            meta_title: props.caseStudy?.translations.en.meta_title ?? '',
            meta_description:
                props.caseStudy?.translations.en.meta_description ?? '',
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

function submit() {
    clientErrors.row_no = isNonNegativeInt(form.row_no) ?? undefined;
    clientErrors.province = isRequired(form.province) ?? undefined;
    for (const loc of ['km', 'en'] as LocaleCode[]) {
        clientErrors[`translations.${loc}.title`] =
            isRequired(form.translations[loc].title) ?? undefined;
        clientErrors[`translations.${loc}.slug`] =
            isRequired(form.translations[loc].slug) ?? undefined;
    }

    if (Object.values(clientErrors).some(Boolean)) {
        return;
    }

    if (isEdit && props.caseStudy) {
        form.put(`/admin/case-studies/${props.caseStudy.id}`);
    } else {
        form.post('/admin/case-studies');
    }
}
</script>

<template>
    <AdminLayout>
        <Head :title="isEdit ? 'Edit Case Study' : 'Create Case Study'" />
        <template #header>
            <div class="flex items-center gap-3">
                <Link
                    href="/admin/case-studies"
                    class="rounded-lg border border-[#e3ded2] p-1.5 text-[#0f3d2e]"
                    ><ArrowLeft class="h-4 w-4"
                /></Link>
                <h1 class="text-lg font-bold text-[#0f3d2e]">
                    {{ isEdit ? 'Edit Field Trial' : 'Create Field Trial' }}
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
                        >Province *</label
                    >
                    <input
                        v-model="form.province"
                        type="text"
                        class="w-full rounded-xl border border-[#e3ded2] px-3 py-2 text-sm"
                        placeholder="Battambang"
                    />
                    <FieldError
                        :message="clientErrors.province || form.errors.province"
                    />
                </div>
                <div>
                    <label class="mb-1.5 block text-xs font-semibold"
                        >Yield Increase (%)</label
                    >
                    <input
                        v-model="form.yield_increase_percent"
                        type="number"
                        step="0.01"
                        min="0"
                        class="w-full rounded-xl border border-[#e3ded2] px-3 py-2 text-sm"
                    />
                </div>
                <div>
                    <label class="mb-1.5 block text-xs font-semibold"
                        >Crop</label
                    >
                    <select
                        v-model="form.crop_id"
                        class="w-full rounded-xl border border-[#e3ded2] px-3 py-2 text-sm"
                    >
                        <option value="">None</option>
                        <option v-for="c in crops" :key="c.id" :value="c.id">
                            {{ c.name }}
                        </option>
                    </select>
                </div>
                <div>
                    <label class="mb-1.5 block text-xs font-semibold"
                        >Product</label
                    >
                    <select
                        v-model="form.product_id"
                        class="w-full rounded-xl border border-[#e3ded2] px-3 py-2 text-sm"
                    >
                        <option value="">None</option>
                        <option v-for="p in products" :key="p.id" :value="p.id">
                            {{ p.name }}
                        </option>
                    </select>
                </div>
                <div>
                    <label class="mb-1.5 block text-xs font-semibold"
                        >Trial Date</label
                    >
                    <input
                        v-model="form.trial_date"
                        type="date"
                        class="w-full rounded-xl border border-[#e3ded2] px-3 py-2 text-sm"
                    />
                </div>
                <div>
                    <label class="mb-1.5 block text-xs font-semibold"
                        >Image</label
                    >
                    <select
                        v-model="form.featured_image_id"
                        class="w-full rounded-xl border border-[#e3ded2] px-3 py-2 text-sm"
                    >
                        <option value="">None</option>
                        <option
                            v-for="m in mediaAssets.filter((a) => a.is_image)"
                            :key="m.id"
                            :value="m.id"
                        >
                            {{ m.original_name }}
                        </option>
                    </select>
                </div>
                <div class="flex items-center gap-6 sm:col-span-2">
                    <label class="flex items-center gap-2 text-sm"
                        ><input
                            v-model="form.is_active"
                            type="checkbox"
                            class="h-4 w-4 rounded"
                        />
                        Active</label
                    >
                    <label class="flex items-center gap-2 text-sm"
                        ><input
                            v-model="form.is_featured"
                            type="checkbox"
                            class="h-4 w-4 rounded"
                        />
                        Featured</label
                    >
                </div>
            </div>

            <div class="rounded-2xl border border-[#e3ded2] bg-white p-6">
                <div class="mb-4 flex items-center justify-between">
                    <h2 class="text-base font-bold text-[#0f3d2e]">
                        Bilingual Trial Details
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
                            >Farmer / Cooperative Name</label
                        >
                        <input
                            v-model="form.translations[loc].farmer_or_farm_name"
                            type="text"
                            class="w-full rounded-xl border border-[#e3ded2] px-3 py-2 text-sm"
                        />
                    </div>
                    <div class="sm:col-span-2">
                        <label class="mb-1.5 block text-xs font-semibold"
                            >Summary</label
                        >
                        <textarea
                            v-model="form.translations[loc].summary"
                            rows="2"
                            class="w-full rounded-xl border border-[#e3ded2] px-3 py-2 text-sm"
                        />
                    </div>
                    <div class="sm:col-span-2">
                        <label class="mb-1.5 block text-xs font-semibold"
                            >Challenge</label
                        >
                        <RichTextEditor
                            v-model="form.translations[loc].challenge"
                            min-height="180px"
                        />
                    </div>
                    <div class="sm:col-span-2">
                        <label class="mb-1.5 block text-xs font-semibold"
                            >Solution</label
                        >
                        <RichTextEditor
                            v-model="form.translations[loc].solution"
                            min-height="180px"
                        />
                    </div>
                    <div class="sm:col-span-2">
                        <label class="mb-1.5 block text-xs font-semibold"
                            >Measured Results</label
                        >
                        <RichTextEditor
                            v-model="form.translations[loc].results"
                            min-height="180px"
                        />
                    </div>
                </div>
            </div>

            <div class="flex justify-end gap-3">
                <Link
                    href="/admin/case-studies"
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
    </AdminLayout>
</template>
