<script setup lang="ts">
import { Head, useForm } from '@inertiajs/vue3';
import { Mail, MapPin, Phone, Send } from 'lucide-vue-next';
import { reactive } from 'vue';
import FieldError from '@/components/FieldError.vue';
import { useI18n } from '@/composables/useI18n';
import { useValidation } from '@/composables/useValidation';
import PublicLayout from '@/layouts/PublicLayout.vue';
import type { ProductDto } from '@/types';

const props = defineProps<{
    products: ProductDto[];
    selectedProductId: string;
}>();

const { t, locale } = useI18n();
const { isRequired, isPhone, isEmail } = useValidation();

const form = useForm({
    product_id: props.selectedProductId || '',
    inquiry_type: 'general',
    full_name: '',
    phone: '',
    email: '',
    company_or_farm: '',
    province: '',
    subject: '',
    message: '',
    locale: locale.value,
});

const clientErrors = reactive<Record<string, string | undefined>>({});

function submit() {
    clientErrors.full_name = isRequired(form.full_name) ?? undefined;
    clientErrors.phone = isPhone(form.phone, true) ?? undefined;
    clientErrors.email = isEmail(form.email, false) ?? undefined;
    clientErrors.subject = isRequired(form.subject) ?? undefined;
    clientErrors.message = isRequired(form.message) ?? undefined;

    if (Object.values(clientErrors).some(Boolean)) {
        return;
    }

    form.post(`/${locale.value}/contact`, {
        preserveScroll: true,
        onSuccess: () => {
            form.reset('subject', 'message');
        },
    });
}
</script>

<template>
    <PublicLayout>
        <Head :title="t('contact.title')" />

        <section class="bg-[#0f3d2e] py-12 text-white">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <h1 class="text-2xl font-extrabold sm:text-4xl">
                    {{ t('contact.title') }}
                </h1>
                <p class="mt-2 max-w-2xl text-sm text-[#cfe2d6]">
                    {{ t('contact.subtitle') }}
                </p>
            </div>
        </section>

        <section class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8">
            <div class="grid gap-8 lg:grid-cols-12">
                <div class="space-y-4 lg:col-span-4">
                    <div
                        class="rounded-3xl border border-[#e3ded2] bg-white p-6"
                    >
                        <h2 class="text-base font-bold text-[#0f3d2e]">
                            {{ t('app.name') }}
                        </h2>
                        <div class="mt-4 space-y-3 text-sm text-[#4e5d52]">
                            <div class="flex items-start gap-2.5">
                                <MapPin
                                    class="mt-0.5 h-4 w-4 shrink-0 text-[#1b6b4d]"
                                />
                                <span
                                    >National Road 2, Chak Angre Kraom,
                                    Meanchey, Phnom Penh</span
                                >
                            </div>
                            <div class="flex items-center gap-2.5">
                                <Phone
                                    class="h-4 w-4 shrink-0 text-[#1b6b4d]"
                                />
                                <span class="font-semibold text-[#162019]"
                                    >+855 23 900 111</span
                                >
                            </div>
                            <div class="flex items-center gap-2.5">
                                <Send class="h-4 w-4 shrink-0 text-[#1b6b4d]" />
                                <span>Telegram: @bongdinagro_hq</span>
                            </div>
                            <div class="flex items-center gap-2.5">
                                <Mail class="h-4 w-4 shrink-0 text-[#1b6b4d]" />
                                <span>hq@bongdinagro.com</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div
                    class="rounded-3xl border border-[#e3ded2] bg-white p-6 shadow-xs sm:p-8 lg:col-span-8"
                >
                    <form
                        class="grid gap-4 sm:grid-cols-2"
                        @submit.prevent="submit"
                        novalidate
                    >
                        <div>
                            <label class="mb-1.5 block text-xs font-semibold"
                                >{{ t('contact.full_name') }} *</label
                            >
                            <input
                                v-model="form.full_name"
                                type="text"
                                class="w-full rounded-xl border border-[#e3ded2] bg-[#faf8f4] px-3.5 py-2.5 text-sm outline-hidden focus:border-[#1b6b4d]"
                            />
                            <FieldError
                                :message="
                                    clientErrors.full_name ||
                                    form.errors.full_name
                                "
                            />
                        </div>

                        <div>
                            <label class="mb-1.5 block text-xs font-semibold"
                                >{{ t('contact.phone') }} *</label
                            >
                            <input
                                v-model="form.phone"
                                type="tel"
                                class="w-full rounded-xl border border-[#e3ded2] bg-[#faf8f4] px-3.5 py-2.5 text-sm outline-hidden focus:border-[#1b6b4d]"
                            />
                            <FieldError
                                :message="
                                    clientErrors.phone || form.errors.phone
                                "
                            />
                        </div>

                        <div>
                            <label class="mb-1.5 block text-xs font-semibold">{{
                                t('contact.email')
                            }}</label>
                            <input
                                v-model="form.email"
                                type="email"
                                class="w-full rounded-xl border border-[#e3ded2] bg-[#faf8f4] px-3.5 py-2.5 text-sm outline-hidden focus:border-[#1b6b4d]"
                            />
                            <FieldError
                                :message="
                                    clientErrors.email || form.errors.email
                                "
                            />
                        </div>

                        <div>
                            <label class="mb-1.5 block text-xs font-semibold">{{
                                t('contact.province')
                            }}</label>
                            <input
                                v-model="form.province"
                                type="text"
                                class="w-full rounded-xl border border-[#e3ded2] bg-[#faf8f4] px-3.5 py-2.5 text-sm outline-hidden focus:border-[#1b6b4d]"
                            />
                            <FieldError :message="form.errors.province" />
                        </div>

                        <div>
                            <label class="mb-1.5 block text-xs font-semibold">{{
                                t('contact.inquiry_type')
                            }}</label>
                            <select
                                v-model="form.inquiry_type"
                                class="w-full rounded-xl border border-[#e3ded2] bg-[#faf8f4] px-3.5 py-2.5 text-sm outline-hidden focus:border-[#1b6b4d]"
                            >
                                <option value="general">
                                    {{ t('contact.type_general') }}
                                </option>
                                <option value="quotation">
                                    {{ t('contact.type_quotation') }}
                                </option>
                                <option value="agronomy">
                                    {{ t('contact.type_agronomy') }}
                                </option>
                                <option value="dealership">
                                    {{ t('contact.type_dealership') }}
                                </option>
                            </select>
                            <FieldError :message="form.errors.inquiry_type" />
                        </div>

                        <div>
                            <label class="mb-1.5 block text-xs font-semibold">{{
                                t('contact.product')
                            }}</label>
                            <select
                                v-model="form.product_id"
                                class="w-full rounded-xl border border-[#e3ded2] bg-[#faf8f4] px-3.5 py-2.5 text-sm outline-hidden focus:border-[#1b6b4d]"
                            >
                                <option value="">--</option>
                                <option
                                    v-for="prod in products"
                                    :key="prod.id"
                                    :value="prod.id"
                                >
                                    {{ prod.name }} ({{ prod.sku }})
                                </option>
                            </select>
                            <FieldError :message="form.errors.product_id" />
                        </div>

                        <div class="sm:col-span-2">
                            <label class="mb-1.5 block text-xs font-semibold">{{
                                t('contact.company_or_farm')
                            }}</label>
                            <input
                                v-model="form.company_or_farm"
                                type="text"
                                class="w-full rounded-xl border border-[#e3ded2] bg-[#faf8f4] px-3.5 py-2.5 text-sm outline-hidden focus:border-[#1b6b4d]"
                            />
                        </div>

                        <div class="sm:col-span-2">
                            <label class="mb-1.5 block text-xs font-semibold"
                                >{{ t('contact.subject') }} *</label
                            >
                            <input
                                v-model="form.subject"
                                type="text"
                                class="w-full rounded-xl border border-[#e3ded2] bg-[#faf8f4] px-3.5 py-2.5 text-sm outline-hidden focus:border-[#1b6b4d]"
                            />
                            <FieldError
                                :message="
                                    clientErrors.subject || form.errors.subject
                                "
                            />
                        </div>

                        <div class="sm:col-span-2">
                            <label class="mb-1.5 block text-xs font-semibold"
                                >{{ t('contact.message') }} *</label
                            >
                            <textarea
                                v-model="form.message"
                                rows="4"
                                class="w-full rounded-xl border border-[#e3ded2] bg-[#faf8f4] px-3.5 py-2.5 text-sm outline-hidden focus:border-[#1b6b4d]"
                            />
                            <FieldError
                                :message="
                                    clientErrors.message || form.errors.message
                                "
                            />
                        </div>

                        <div class="sm:col-span-2">
                            <button
                                type="submit"
                                :disabled="form.processing"
                                class="rounded-2xl bg-[#0f3d2e] px-7 py-3.5 text-sm font-bold text-white transition hover:bg-[#14533c] disabled:opacity-50"
                            >
                                {{
                                    form.processing
                                        ? t('common.loading')
                                        : t('contact.submit')
                                }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </section>
    </PublicLayout>
</template>
