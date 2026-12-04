<script setup lang="ts">
import { Head, Link, useForm } from '@inertiajs/vue3';
import { Leaf, Lock, Mail, Moon, Sun } from 'lucide-vue-next';
import { reactive } from 'vue';
import FieldError from '@/components/FieldError.vue';
import { useI18n } from '@/composables/useI18n';
import { useTheme } from '@/composables/useTheme';
import { useValidation } from '@/composables/useValidation';

const { t, locale } = useI18n();
const { isDark, toggleTheme } = useTheme();
const { isEmail, isRequired } = useValidation();

const form = useForm({
    email: '',
    password: '',
    remember: false,
});

const clientErrors = reactive<{ email?: string; password?: string }>({});

function submit() {
    clientErrors.email = isEmail(form.email, true) ?? undefined;
    clientErrors.password = isRequired(form.password) ?? undefined;

    if (clientErrors.email || clientErrors.password) {
        return;
    }

    form.post('/login', {
        onFinish: () => form.reset('password'),
    });
}
</script>

<template>
    <div
        class="flex min-h-screen items-center justify-center bg-gradient-to-br from-[#0a291f] via-[#0f3d2e] to-[#14533c] p-4"
    >
        <Head :title="t('auth.login_title')" />

        <div
            v-motion
            :initial="{ opacity: 0, y: 16 }"
            :enter="{ opacity: 1, y: 0, transition: { duration: 300 } }"
            class="w-full max-w-md rounded-3xl border border-white/15 bg-white p-8 shadow-2xl"
        >
            <div class="mb-6 flex items-center justify-between">
                <Link :href="`/${locale}`" class="flex items-center gap-3">
                    <div
                        class="flex h-10 w-10 items-center justify-center rounded-2xl bg-[#0f3d2e] text-white"
                    >
                        <Leaf class="h-5 w-5" />
                    </div>
                    <div>
                        <div class="text-base font-bold text-[#0f3d2e]">
                            {{ t('app.name') }}
                        </div>
                        <div class="text-xs text-[#55665a]">CMS Portal</div>
                    </div>
                </Link>
                <div class="flex items-center gap-2">
                    <button
                        type="button"
                        class="inline-flex h-8 w-8 items-center justify-center rounded-lg border border-[#e3ded2] bg-white text-[#0f3d2e] dark:border-[#21382c] dark:bg-[#112119] dark:text-[#f7d58b]"
                        @click="toggleTheme"
                    >
                        <Sun v-if="isDark" class="h-3.5 w-3.5" />
                        <Moon v-else class="h-3.5 w-3.5" />
                    </button>
                    <Link
                        :href="`/${locale}`"
                        class="text-xs font-semibold text-[#1b6b4d] hover:underline"
                    >
                        {{ t('common.back') }}
                    </Link>
                </div>
            </div>

            <h1 class="text-xl font-bold text-[#162019]">
                {{ t('auth.login_title') }}
            </h1>
            <p class="mt-1 text-xs text-[#55665a]">
                Demo Super Admin: admin@bongdinagro.com / Password123!
            </p>

            <form class="mt-6 space-y-4" @submit.prevent="submit" novalidate>
                <div>
                    <label
                        class="mb-1.5 block text-xs font-semibold text-[#2c3a30]"
                        >{{ t('auth.email') }}</label
                    >
                    <div class="relative">
                        <Mail
                            class="pointer-events-none absolute top-3 left-3.5 h-4 w-4 text-[#6d7c71]"
                        />
                        <input
                            v-model="form.email"
                            type="email"
                            autocomplete="email"
                            class="w-full rounded-xl border border-[#e3ded2] bg-[#faf8f4] py-2.5 pr-4 pl-10 text-sm outline-hidden transition focus:border-[#1b6b4d] focus:bg-white"
                            placeholder="admin@bongdinagro.com"
                        />
                    </div>
                    <FieldError
                        :message="clientErrors.email || form.errors.email"
                    />
                </div>

                <div>
                    <label
                        class="mb-1.5 block text-xs font-semibold text-[#2c3a30]"
                        >{{ t('auth.password') }}</label
                    >
                    <div class="relative">
                        <Lock
                            class="pointer-events-none absolute top-3 left-3.5 h-4 w-4 text-[#6d7c71]"
                        />
                        <input
                            v-model="form.password"
                            type="password"
                            autocomplete="current-password"
                            class="w-full rounded-xl border border-[#e3ded2] bg-[#faf8f4] py-2.5 pr-4 pl-10 text-sm outline-hidden transition focus:border-[#1b6b4d] focus:bg-white"
                        />
                    </div>
                    <FieldError
                        :message="clientErrors.password || form.errors.password"
                    />
                </div>

                <label
                    class="flex items-center gap-2 text-xs font-medium text-[#4e5d52]"
                >
                    <input
                        v-model="form.remember"
                        type="checkbox"
                        class="h-4 w-4 rounded border-[#e3ded2] text-[#0f3d2e]"
                    />
                    <span>{{ t('auth.remember') }}</span>
                </label>

                <button
                    type="submit"
                    :disabled="form.processing"
                    class="w-full rounded-xl bg-[#0f3d2e] py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-[#14533c] disabled:opacity-50"
                >
                    {{
                        form.processing
                            ? t('common.loading')
                            : t('auth.sign_in')
                    }}
                </button>
            </form>
        </div>
    </div>
</template>
