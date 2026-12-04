<script setup lang="ts">
import { Head, Link, useForm } from '@inertiajs/vue3';
import { KeyRound, Leaf, ShieldCheck } from 'lucide-vue-next';
import { ref } from 'vue';

const useRecoveryCode = ref(false);

const form = useForm({
    code: '',
    recovery_code: '',
});

function toggleMode(): void {
    useRecoveryCode.value = !useRecoveryCode.value;
    form.clearErrors();
    form.code = '';
    form.recovery_code = '';
}

function submit(): void {
    form.post('/two-factor-challenge');
}
</script>

<template>
    <div
        class="flex min-h-screen items-center justify-center bg-gradient-to-br from-[#08241a] via-[#0f3d2e] to-[#175943] px-4 py-12"
    >
        <Head title="Two-Factor Authentication" />

        <div
            class="w-full max-w-md rounded-3xl border border-white/15 bg-white p-8 shadow-2xl"
        >
            <div class="flex items-center gap-3">
                <div
                    class="flex h-11 w-11 items-center justify-center rounded-2xl bg-[#0f3d2e] text-white"
                >
                    <Leaf class="h-5 w-5" />
                </div>
                <div>
                    <h1 class="text-lg font-bold text-[#162019]">
                        Two-Factor Verification
                    </h1>
                    <p class="text-xs text-[#55665a]">
                        {{
                            useRecoveryCode
                                ? 'Enter one of your emergency recovery codes.'
                                : 'Enter the 6-digit code from your Authenticator app.'
                        }}
                    </p>
                </div>
            </div>

            <form class="mt-6 space-y-5" @submit.prevent="submit">
                <div v-if="!useRecoveryCode">
                    <label
                        class="mb-1.5 block text-xs font-bold text-[#39483e] uppercase"
                    >
                        Authenticator Code
                    </label>
                    <input
                        v-model="form.code"
                        type="text"
                        inputmode="numeric"
                        maxlength="6"
                        autofocus
                        placeholder="000000"
                        class="w-full rounded-xl border border-[#e3ded2] bg-[#FAF8F4] px-4 py-3 text-center font-mono text-xl tracking-[0.4em] text-[#162019]"
                    />
                    <p
                        v-if="form.errors.code"
                        class="mt-1.5 text-xs text-red-600"
                    >
                        {{ form.errors.code }}
                    </p>
                </div>

                <div v-else>
                    <label
                        class="mb-1.5 block text-xs font-bold text-[#39483e] uppercase"
                    >
                        Recovery Code
                    </label>
                    <input
                        v-model="form.recovery_code"
                        type="text"
                        autofocus
                        placeholder="XXXX-XXXX"
                        class="w-full rounded-xl border border-[#e3ded2] bg-[#FAF8F4] px-4 py-3 text-center font-mono text-base tracking-widest text-[#162019] uppercase"
                    />
                    <p
                        v-if="form.errors.recovery_code"
                        class="mt-1.5 text-xs text-red-600"
                    >
                        {{ form.errors.recovery_code }}
                    </p>
                </div>

                <button
                    type="submit"
                    title="Verify and sign in"
                    :disabled="form.processing"
                    class="flex w-full items-center justify-center gap-2 rounded-xl bg-[#0f3d2e] px-5 py-3 text-sm font-bold text-white transition hover:bg-[#15523e] disabled:opacity-50"
                >
                    <ShieldCheck class="h-4 w-4" />
                    <span>{{
                        form.processing ? 'Verifying...' : 'Verify & Sign In'
                    }}</span>
                </button>
            </form>

            <div
                class="mt-5 flex items-center justify-between border-t border-[#e3ded2] pt-4 text-xs"
            >
                <button
                    type="button"
                    title="Switch verification method"
                    class="inline-flex items-center gap-1.5 font-semibold text-[#0f3d2e] hover:underline"
                    @click="toggleMode"
                >
                    <KeyRound class="h-3.5 w-3.5" />
                    <span>{{
                        useRecoveryCode
                            ? 'Use authenticator code'
                            : 'Use a recovery code'
                    }}</span>
                </button>

                <Link href="/login" class="text-[#55665a] hover:underline">
                    Back to Login
                </Link>
            </div>
        </div>
    </div>
</template>
