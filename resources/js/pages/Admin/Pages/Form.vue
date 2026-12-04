<script setup lang="ts">
import { Head, Link, useForm } from '@inertiajs/vue3';
import { ArrowLeft, Plus, Trash2 } from 'lucide-vue-next';
import { reactive, ref } from 'vue';
import BilingualTabs from '@/components/BilingualTabs.vue';
import FieldError from '@/components/FieldError.vue';
import RichTextEditor from '@/components/RichTextEditor.vue';
import { useI18n } from '@/composables/useI18n';
import { useValidation } from '@/composables/useValidation';
import AdminLayout from '@/layouts/AdminLayout.vue';
import type { LocaleCode, SitePageDto, SitePageSection } from '@/types';

const props = defineProps<{
    page: SitePageDto | null;
}>();

const { t } = useI18n();
const { isRequired, isNonNegativeInt, slugify } = useValidation();
const activeTab = ref<LocaleCode>('km');
const isEdit = Boolean(props.page);

function cloneSections(sections?: SitePageSection[]): SitePageSection[] {
    return (sections ?? []).map((item) => ({
        title: item.title ?? '',
        body: item.body ?? '',
    }));
}

const form = useForm({
    row_no: props.page?.row_no ?? 0,
    page_key: props.page?.page_key ?? '',
    is_active: props.page?.is_active ?? true,
    extra_data: { ...props.page?.extra_data },
    translations: {
        km: {
            title: props.page?.translations.km.title ?? '',
            slug: props.page?.translations.km.slug ?? '',
            subtitle: props.page?.translations.km.subtitle ?? '',
            content: props.page?.translations.km.content ?? '',
            sections: cloneSections(props.page?.translations.km.sections),
            meta_title: props.page?.translations.km.meta_title ?? '',
            meta_description:
                props.page?.translations.km.meta_description ?? '',
        },
        en: {
            title: props.page?.translations.en.title ?? '',
            slug: props.page?.translations.en.slug ?? '',
            subtitle: props.page?.translations.en.subtitle ?? '',
            content: props.page?.translations.en.content ?? '',
            sections: cloneSections(props.page?.translations.en.sections),
            meta_title: props.page?.translations.en.meta_title ?? '',
            meta_description:
                props.page?.translations.en.meta_description ?? '',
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

function addSection(loc: LocaleCode) {
    form.translations[loc].sections.push({ title: '', body: '' });
}

function removeSection(loc: LocaleCode, index: number) {
    form.translations[loc].sections.splice(index, 1);
}

function submit() {
    clientErrors.row_no = isNonNegativeInt(form.row_no) ?? undefined;
    clientErrors.page_key = isRequired(form.page_key) ?? undefined;

    for (const loc of ['km', 'en'] as LocaleCode[]) {
        clientErrors[`translations.${loc}.title`] =
            isRequired(form.translations[loc].title) ?? undefined;
        clientErrors[`translations.${loc}.slug`] =
            isRequired(form.translations[loc].slug) ?? undefined;
    }

    if (Object.values(clientErrors).some(Boolean)) {
        if (
            clientErrors['translations.km.title'] ||
            clientErrors['translations.km.slug']
        ) {
            activeTab.value = 'km';
        } else if (
            clientErrors['translations.en.title'] ||
            clientErrors['translations.en.slug']
        ) {
            activeTab.value = 'en';
        }
        return;
    }

    if (isEdit && props.page) {
        form.put(`/admin/pages/${props.page.id}`);
    } else {
        form.post('/admin/pages');
    }
}
</script>

<template>
    <AdminLayout>
        <Head :title="isEdit ? t('common.edit') : t('common.create')" />
        <template #header>
            <div class="flex items-center gap-3">
                <Link
                    href="/admin/pages"
                    class="rounded-lg border border-[#d6d0c4] p-1.5 text-[#0f3d2e] hover:bg-[#f4f7f5] dark:border-slate-700 dark:text-emerald-300 dark:hover:bg-slate-800"
                >
                    <ArrowLeft class="h-4 w-4" />
                </Link>
                <h1
                    class="text-lg font-bold text-[#0f3d2e] dark:text-[#e6f3eb]"
                >
                    {{
                        isEdit ? `Edit: ${page?.page_key}` : t('common.create')
                    }}
                </h1>
            </div>
        </template>

        <form class="space-y-6" @submit.prevent="submit">
            <div
                class="grid gap-4 rounded-2xl border border-[#e3ded2] bg-white p-6 shadow-xs sm:grid-cols-3 dark:border-slate-800 dark:bg-slate-900"
            >
                <div>
                    <label
                        class="mb-1.5 block text-xs font-bold text-[#3c4b41] dark:text-slate-300"
                    >
                        Page Key * (slug ID, e.g. about, privacy, terms)
                    </label>
                    <input
                        v-model="form.page_key"
                        type="text"
                        :readonly="Boolean(page?.is_system)"
                        class="w-full rounded-xl border border-[#d6d0c4] px-3 py-2 text-sm read-only:bg-[#f6f4ee] read-only:text-[#617066] dark:border-slate-700 dark:bg-slate-800 dark:text-slate-100 dark:read-only:bg-slate-800/60"
                    />
                    <FieldError
                        :message="clientErrors.page_key || form.errors.page_key"
                    />
                </div>
                <div>
                    <label
                        class="mb-1.5 block text-xs font-bold text-[#3c4b41] dark:text-slate-300"
                    >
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
                <div class="flex items-end pb-2">
                    <label
                        class="flex items-center gap-2 text-sm font-medium text-[#16271c] dark:text-slate-200"
                    >
                        <input
                            v-model="form.is_active"
                            type="checkbox"
                            class="h-4 w-4 rounded"
                        />
                        <span>Published / Active on Public Site</span>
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
                    class="space-y-5"
                >
                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label
                                class="mb-1.5 block text-xs font-bold text-[#3c4b41] dark:text-slate-300"
                            >
                                Title ({{ loc.toUpperCase() }}) *
                            </label>
                            <input
                                v-model="form.translations[loc].title"
                                type="text"
                                class="w-full rounded-xl border border-[#d6d0c4] px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-800 dark:text-slate-100"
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
                            <label
                                class="mb-1.5 block text-xs font-bold text-[#3c4b41] dark:text-slate-300"
                            >
                                Slug ({{ loc.toUpperCase() }}) *
                            </label>
                            <input
                                v-model="form.translations[loc].slug"
                                type="text"
                                class="w-full rounded-xl border border-[#d6d0c4] px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-800 dark:text-slate-100"
                            />
                            <FieldError
                                :message="
                                    clientErrors[`translations.${loc}.slug`] ||
                                    form.errors[`translations.${loc}.slug`]
                                "
                            />
                        </div>
                    </div>

                    <div>
                        <label
                            class="mb-1.5 block text-xs font-bold text-[#3c4b41] dark:text-slate-300"
                        >
                            Subtitle / Hero Lead ({{ loc.toUpperCase() }})
                        </label>
                        <textarea
                            v-model="form.translations[loc].subtitle"
                            rows="2"
                            class="w-full rounded-xl border border-[#d6d0c4] px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-800 dark:text-slate-100"
                        />
                        <FieldError
                            :message="
                                form.errors[`translations.${loc}.subtitle`]
                            "
                        />
                    </div>

                    <div>
                        <label
                            class="mb-1.5 block text-xs font-bold text-[#3c4b41] dark:text-slate-300"
                        >
                            Main Content ({{ loc.toUpperCase() }})
                        </label>
                        <RichTextEditor
                            v-model="form.translations[loc].content"
                            min-height="240px"
                        />
                        <FieldError
                            :message="
                                form.errors[`translations.${loc}.content`]
                            "
                        />
                    </div>

                    <div
                        class="rounded-2xl border border-[#e3ded2] bg-[#faf8f4] p-4 dark:border-slate-800 dark:bg-slate-800/50"
                    >
                        <div class="mb-3 flex items-center justify-between">
                            <h3
                                class="text-xs font-bold tracking-wider text-[#3c4b41] uppercase dark:text-slate-200"
                            >
                                Content Sections / Cards ({{
                                    loc.toUpperCase()
                                }})
                            </h3>
                            <button
                                type="button"
                                class="inline-flex items-center gap-1 rounded-lg bg-[#0f3d2e] px-3 py-1.5 text-xs font-bold text-white hover:bg-[#14533c]"
                                @click="addSection(loc)"
                            >
                                <Plus class="h-3.5 w-3.5" />
                                <span>Add Section</span>
                            </button>
                        </div>

                        <div
                            v-if="form.translations[loc].sections.length === 0"
                            class="rounded-xl border border-dashed border-[#d6d0c4] p-4 text-center text-xs text-[#617066] dark:border-slate-700 dark:text-slate-400"
                        >
                            No sections added yet. Click "Add Section" to add
                            structured cards or policy clauses.
                        </div>

                        <div class="space-y-3">
                            <div
                                v-for="(sec, idx) in form.translations[loc]
                                    .sections"
                                :key="idx"
                                class="rounded-xl border border-[#e3ded2] bg-white p-4 dark:border-slate-700 dark:bg-slate-900"
                            >
                                <div
                                    class="mb-2 flex items-center justify-between"
                                >
                                    <span
                                        class="text-xs font-bold text-[#0f3d2e] dark:text-emerald-300"
                                    >
                                        Section #{{ idx + 1 }}
                                    </span>
                                    <button
                                        type="button"
                                        class="rounded-lg p-1 text-[#b42318] hover:bg-[#fff1ef] dark:text-red-400 dark:hover:bg-red-950/40"
                                        @click="removeSection(loc, idx)"
                                    >
                                        <Trash2 class="h-4 w-4" />
                                    </button>
                                </div>
                                <div class="space-y-2">
                                    <input
                                        v-model="sec.title"
                                        type="text"
                                        placeholder="Section title"
                                        class="w-full rounded-xl border border-[#d6d0c4] px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-800 dark:text-slate-100"
                                    />
                                    <FieldError
                                        :message="
                                            form.errors[
                                                `translations.${loc}.sections.${idx}.title`
                                            ]
                                        "
                                    />
                                    <textarea
                                        v-model="sec.body"
                                        rows="3"
                                        placeholder="Section body"
                                        class="w-full rounded-xl border border-[#d6d0c4] px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-800 dark:text-slate-100"
                                    />
                                    <FieldError
                                        :message="
                                            form.errors[
                                                `translations.${loc}.sections.${idx}.body`
                                            ]
                                        "
                                    />
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label
                                class="mb-1.5 block text-xs font-bold text-[#3c4b41] dark:text-slate-300"
                            >
                                Meta Title ({{ loc.toUpperCase() }})
                            </label>
                            <input
                                v-model="form.translations[loc].meta_title"
                                type="text"
                                class="w-full rounded-xl border border-[#d6d0c4] px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-800 dark:text-slate-100"
                            />
                        </div>
                        <div>
                            <label
                                class="mb-1.5 block text-xs font-bold text-[#3c4b41] dark:text-slate-300"
                            >
                                Meta Description ({{ loc.toUpperCase() }})
                            </label>
                            <input
                                v-model="
                                    form.translations[loc].meta_description
                                "
                                type="text"
                                class="w-full rounded-xl border border-[#d6d0c4] px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-800 dark:text-slate-100"
                            />
                        </div>
                    </div>
                </div>
            </div>

            <div class="flex items-center justify-end gap-3">
                <Link
                    href="/admin/pages"
                    class="rounded-xl border border-[#d6d0c4] px-5 py-2.5 text-sm font-semibold text-[#3c4b41] hover:bg-[#f4f7f5] dark:border-slate-700 dark:text-slate-200 dark:hover:bg-slate-800"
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
