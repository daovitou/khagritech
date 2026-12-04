<script setup lang="ts">
import { Head, router, useForm } from '@inertiajs/vue3';
import {
    Check,
    Copy,
    KeyRound,
    Lock,
    RefreshCw,
    Save,
    ShieldAlert,
    ShieldCheck,
    ShieldOff,
    Smartphone,
    Upload,
    User as UserIcon,
    X,
} from 'lucide-vue-next';
import { ref } from 'vue';
import FieldError from '@/components/FieldError.vue';
import { useI18n } from '@/composables/useI18n';
import AdminLayout from '@/layouts/AdminLayout.vue';
import type { RoleSummary } from '@/types';

const props = defineProps<{
    profileUser: {
        id: string;
        name: string;
        email: string;
        phone: string | null;
        avatar_url?: string | null;
        two_factor_enabled: boolean;
        two_factor_confirmed_at: string | null;
        roles: RoleSummary[];
    };
    pendingTwoFactor: {
        secret: string;
        otpauth_url: string;
        qr_svg: string;
    } | null;
    recoveryCodes: string[] | null;
}>();

const { locale } = useI18n();
const copiedSecret = ref(false);
const copiedCodes = ref(false);
const avatarPreviewUrl = ref<string | null>(
    props.profileUser.avatar_url ?? null,
);

const profileForm = useForm({
    _method: 'put' as const,
    name: props.profileUser.name,
    email: props.profileUser.email,
    phone: props.profileUser.phone ?? '',
    avatar: null as File | null,
    remove_avatar: false,
});

const passwordForm = useForm({
    current_password: '',
    password: '',
    password_confirmation: '',
});

const confirm2faForm = useForm({
    code: '',
});

const recoveryForm = useForm({
    current_password: '',
});

const disable2faForm = useForm({
    current_password: '',
});

function onAvatarFileChange(event: Event): void {
    const input = event.target as HTMLInputElement;
    const file = input.files?.[0] ?? null;
    if (!file) {
        return;
    }
    profileForm.avatar = file;
    profileForm.remove_avatar = false;
    avatarPreviewUrl.value = URL.createObjectURL(file);
}

function removeAvatar(): void {
    profileForm.avatar = null;
    profileForm.remove_avatar = true;
    avatarPreviewUrl.value = null;
}

function saveProfile(): void {
    profileForm.post('/admin/profile', {
        forceFormData: true,
        preserveScroll: true,
        onSuccess: () => {
            profileForm.avatar = null;
            profileForm.remove_avatar = false;
            avatarPreviewUrl.value = props.profileUser.avatar_url ?? null;
        },
    });
}

function savePassword(): void {
    passwordForm.put('/admin/profile/password', {
        preserveScroll: true,
        onSuccess: () => passwordForm.reset(),
    });
}

function startEnable2fa(): void {
    router.post(
        '/admin/profile/two-factor/enable',
        {},
        { preserveScroll: true },
    );
}

function confirm2fa(): void {
    confirm2faForm.post('/admin/profile/two-factor/confirm', {
        preserveScroll: true,
        onSuccess: () => confirm2faForm.reset(),
    });
}

function cancelPending2fa(): void {
    router.delete('/admin/profile/two-factor', {
        preserveScroll: true,
    });
}

function regenerateRecoveryCodes(): void {
    recoveryForm.post('/admin/profile/two-factor/recovery-codes', {
        preserveScroll: true,
        onSuccess: () => recoveryForm.reset(),
    });
}

function disable2fa(): void {
    disable2faForm.delete('/admin/profile/two-factor', {
        preserveScroll: true,
        onSuccess: () => disable2faForm.reset(),
    });
}

async function copyText(
    text: string,
    target: 'secret' | 'codes',
): Promise<void> {
    await navigator.clipboard.writeText(text);
    if (target === 'secret') {
        copiedSecret.value = true;
        setTimeout(() => {
            copiedSecret.value = false;
        }, 2000);
    } else {
        copiedCodes.value = true;
        setTimeout(() => {
            copiedCodes.value = false;
        }, 2000);
    }
}
</script>

<template>
    <AdminLayout>
        <Head
            :title="
                locale === 'km'
                    ? 'ប្រវត្តិរូប ប្តូរពាក្យសម្ងាត់ & 2FA'
                    : 'My Profile, Password & 2FA Security'
            "
        />

        <div class="mx-auto max-w-5xl space-y-6">
            <!-- Header -->
            <div
                class="rounded-3xl border border-[#e3ded2] bg-white p-6 shadow-xs dark:border-[#1e3328] dark:bg-[#0f1f18]"
            >
                <div class="flex flex-wrap items-center justify-between gap-4">
                    <div>
                        <h1
                            class="text-2xl font-bold text-[#162019] dark:text-[#e8efe9]"
                        >
                            {{
                                locale === 'km'
                                    ? 'ការកំណត់គណនី និងសុវត្ថិភាព (2FA)'
                                    : 'Account Profile & Two-Factor Security'
                            }}
                        </h1>
                        <p
                            class="mt-1 text-sm text-[#55665a] dark:text-[#8aa192]"
                        >
                            {{
                                locale === 'km'
                                    ? 'កែប្រែព័ត៌មានផ្ទាល់ខ្លួន ប្តូរពាក្យសម្ងាត់ និងភ្ជាប់កម្មវិធី Authenticator (Google / Microsoft / Authy)។'
                                    : 'Update your personal profile, change your password, and manage TOTP 2FA with any Authenticator app.'
                            }}
                        </p>
                    </div>
                    <div class="flex flex-wrap gap-2">
                        <span
                            v-for="role in profileUser.roles"
                            :key="role.id"
                            class="rounded-full bg-[#e7f0ea] px-3 py-1 text-xs font-semibold text-[#0f3d2e] dark:bg-[#193527] dark:text-[#a5cbb4]"
                        >
                            {{ role.name }}
                        </span>
                    </div>
                </div>
            </div>

            <!-- 1. Profile Info -->
            <form
                class="space-y-5 rounded-3xl border border-[#e3ded2] bg-white p-6 shadow-xs dark:border-[#1e3328] dark:bg-[#0f1f18]"
                @submit.prevent="saveProfile"
            >
                <div class="flex items-center gap-2.5">
                    <div
                        class="flex h-9 w-9 items-center justify-center rounded-xl bg-[#e7f0ea] text-[#0f3d2e] dark:bg-[#193527] dark:text-[#a5cbb4]"
                    >
                        <UserIcon class="h-4 w-4" />
                    </div>
                    <div>
                        <h2 class="text-base font-bold">
                            {{
                                locale === 'km'
                                    ? 'ព័ត៌មានផ្ទាល់ខ្លួន'
                                    : 'Profile Information'
                            }}
                        </h2>
                        <p class="text-xs text-[#55665a] dark:text-[#8aa192]">
                            Avatar, name, email address, and contact phone
                            number.
                        </p>
                    </div>
                </div>

                <!-- User Avatar -->
                <div
                    class="flex flex-wrap items-center gap-4 rounded-2xl border border-[#e3ded2] bg-[#FAF8F4] p-4 dark:border-[#1e3328] dark:bg-[#0b1510]"
                >
                    <div
                        class="flex h-16 w-16 shrink-0 items-center justify-center overflow-hidden rounded-full border-2 border-[#0f3d2e]/20 bg-[#0f3d2e] text-lg font-bold text-white"
                    >
                        <img
                            v-if="avatarPreviewUrl"
                            :src="avatarPreviewUrl"
                            :alt="profileUser.name"
                            class="h-full w-full object-cover"
                        />
                        <span v-else>{{
                            profileUser.name.slice(0, 2).toUpperCase()
                        }}</span>
                    </div>

                    <div class="flex flex-wrap items-center gap-2.5">
                        <label
                            title="Upload a new profile avatar"
                            class="inline-flex cursor-pointer items-center gap-2 rounded-xl border border-[#e3ded2] bg-white px-4 py-2 text-xs font-semibold text-[#162019] transition hover:bg-[#f2efe8] dark:border-[#1e3328] dark:bg-[#13261d] dark:text-[#e8efe9]"
                        >
                            <Upload class="h-4 w-4" />
                            <span>{{
                                locale === 'km'
                                    ? 'ប្តូររូបភាព Avatar'
                                    : 'Upload Avatar'
                            }}</span>
                            <input
                                type="file"
                                accept="image/png,image/jpeg,image/webp"
                                class="hidden"
                                @change="onAvatarFileChange"
                            />
                        </label>

                        <button
                            v-if="avatarPreviewUrl"
                            type="button"
                            title="Remove current avatar"
                            class="inline-flex items-center gap-1.5 rounded-xl border border-red-200 bg-red-50 px-3 py-2 text-xs font-semibold text-red-700 hover:bg-red-100"
                            @click="removeAvatar"
                        >
                            <X class="h-3.5 w-3.5" />
                            <span>Remove</span>
                        </button>
                    </div>
                    <FieldError :message="profileForm.errors.avatar" />
                </div>

                <div class="grid gap-4 md:grid-cols-3">
                    <div>
                        <label class="mb-1 block text-xs font-semibold"
                            >Full Name *</label
                        >
                        <input
                            v-model="profileForm.name"
                            type="text"
                            class="w-full rounded-xl border border-[#e3ded2] bg-[#FAF8F4] px-3.5 py-2 text-sm dark:border-[#1e3328] dark:bg-[#0b1510]"
                        />
                        <FieldError :message="profileForm.errors.name" />
                    </div>
                    <div>
                        <label class="mb-1 block text-xs font-semibold"
                            >Email Address *</label
                        >
                        <input
                            v-model="profileForm.email"
                            type="email"
                            class="w-full rounded-xl border border-[#e3ded2] bg-[#FAF8F4] px-3.5 py-2 text-sm dark:border-[#1e3328] dark:bg-[#0b1510]"
                        />
                        <FieldError :message="profileForm.errors.email" />
                    </div>
                    <div>
                        <label class="mb-1 block text-xs font-semibold"
                            >Phone</label
                        >
                        <input
                            v-model="profileForm.phone"
                            type="text"
                            class="w-full rounded-xl border border-[#e3ded2] bg-[#FAF8F4] px-3.5 py-2 text-sm dark:border-[#1e3328] dark:bg-[#0b1510]"
                        />
                        <FieldError :message="profileForm.errors.phone" />
                    </div>
                </div>

                <div class="flex justify-end">
                    <button
                        type="submit"
                        title="Save profile changes"
                        :disabled="profileForm.processing"
                        class="inline-flex items-center gap-2 rounded-xl bg-[#0f3d2e] px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-[#15523e] disabled:opacity-50"
                    >
                        <Save class="h-4 w-4" />
                        <span>{{
                            profileForm.processing
                                ? 'Saving...'
                                : 'Save Profile'
                        }}</span>
                    </button>
                </div>
            </form>

            <!-- 2. Change Password -->
            <form
                class="space-y-5 rounded-3xl border border-[#e3ded2] bg-white p-6 shadow-xs dark:border-[#1e3328] dark:bg-[#0f1f18]"
                @submit.prevent="savePassword"
            >
                <div class="flex items-center gap-2.5">
                    <div
                        class="flex h-9 w-9 items-center justify-center rounded-xl bg-[#e7f0ea] text-[#0f3d2e] dark:bg-[#193527] dark:text-[#a5cbb4]"
                    >
                        <Lock class="h-4 w-4" />
                    </div>
                    <div>
                        <h2 class="text-base font-bold">
                            {{
                                locale === 'km'
                                    ? 'ផ្លាស់ប្តូរពាក្យសម្ងាត់'
                                    : 'Change Password'
                            }}
                        </h2>
                        <p class="text-xs text-[#55665a] dark:text-[#8aa192]">
                            Ensure your account uses a strong, unique password.
                        </p>
                    </div>
                </div>

                <div class="grid gap-4 md:grid-cols-3">
                    <div>
                        <label class="mb-1 block text-xs font-semibold"
                            >Current Password *</label
                        >
                        <input
                            v-model="passwordForm.current_password"
                            type="password"
                            autocomplete="current-password"
                            class="w-full rounded-xl border border-[#e3ded2] bg-[#FAF8F4] px-3.5 py-2 text-sm dark:border-[#1e3328] dark:bg-[#0b1510]"
                        />
                        <FieldError
                            :message="passwordForm.errors.current_password"
                        />
                    </div>
                    <div>
                        <label class="mb-1 block text-xs font-semibold"
                            >New Password *</label
                        >
                        <input
                            v-model="passwordForm.password"
                            type="password"
                            autocomplete="new-password"
                            class="w-full rounded-xl border border-[#e3ded2] bg-[#FAF8F4] px-3.5 py-2 text-sm dark:border-[#1e3328] dark:bg-[#0b1510]"
                        />
                        <FieldError :message="passwordForm.errors.password" />
                    </div>
                    <div>
                        <label class="mb-1 block text-xs font-semibold"
                            >Confirm New Password *</label
                        >
                        <input
                            v-model="passwordForm.password_confirmation"
                            type="password"
                            autocomplete="new-password"
                            class="w-full rounded-xl border border-[#e3ded2] bg-[#FAF8F4] px-3.5 py-2 text-sm dark:border-[#1e3328] dark:bg-[#0b1510]"
                        />
                    </div>
                </div>

                <div class="flex justify-end">
                    <button
                        type="submit"
                        title="Update account password"
                        :disabled="passwordForm.processing"
                        class="inline-flex items-center gap-2 rounded-xl bg-[#0f3d2e] px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-[#15523e] disabled:opacity-50"
                    >
                        <KeyRound class="h-4 w-4" />
                        <span>{{
                            passwordForm.processing
                                ? 'Updating...'
                                : 'Update Password'
                        }}</span>
                    </button>
                </div>
            </form>

            <!-- 3. Two-Factor Authentication (2FA) -->
            <div
                class="space-y-5 rounded-3xl border border-[#e3ded2] bg-white p-6 shadow-xs dark:border-[#1e3328] dark:bg-[#0f1f18]"
            >
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <div class="flex items-center gap-2.5">
                        <div
                            :class="[
                                'flex h-9 w-9 items-center justify-center rounded-xl',
                                profileUser.two_factor_enabled
                                    ? 'bg-emerald-100 text-emerald-700 dark:bg-emerald-950/60 dark:text-emerald-300'
                                    : 'bg-amber-100 text-amber-700 dark:bg-amber-950/60 dark:text-amber-300',
                            ]"
                        >
                            <ShieldCheck
                                v-if="profileUser.two_factor_enabled"
                                class="h-5 w-5"
                            />
                            <Smartphone v-else class="h-5 w-5" />
                        </div>
                        <div>
                            <h2 class="text-base font-bold">
                                {{
                                    locale === 'km'
                                        ? 'ការផ្ទៀងផ្ទាត់ ២ ជំហាន (2FA Authenticator)'
                                        : 'Two-Factor Authentication (2FA)'
                                }}
                            </h2>
                            <p
                                class="text-xs text-[#55665a] dark:text-[#8aa192]"
                            >
                                Works with Google Authenticator, Microsoft
                                Authenticator, Authy, 1Password &amp; Bitwarden.
                            </p>
                        </div>
                    </div>

                    <span
                        :class="[
                            'rounded-full px-3 py-1 text-xs font-bold',
                            profileUser.two_factor_enabled
                                ? 'bg-emerald-100 text-emerald-800 dark:bg-emerald-950/50 dark:text-emerald-300'
                                : 'bg-slate-100 text-slate-700 dark:bg-slate-800 dark:text-slate-300',
                        ]"
                    >
                        {{
                            profileUser.two_factor_enabled
                                ? 'Enabled'
                                : pendingTwoFactor
                                  ? 'Pending Verification'
                                  : 'Disabled'
                        }}
                    </span>
                </div>

                <!-- Case A: Not enabled & not pending -->
                <div
                    v-if="!profileUser.two_factor_enabled && !pendingTwoFactor"
                    class="flex flex-wrap items-center justify-between gap-4 rounded-2xl border border-[#e3ded2] bg-[#FAF8F4] p-4 dark:border-[#1e3328] dark:bg-[#0b1510]"
                >
                    <p
                        class="max-w-xl text-sm text-[#4e5d52] dark:text-[#b6c7bc]"
                    >
                        Add an extra layer of security to your account. When
                        enabled, you will enter a 6-digit code from your
                        authenticator app when signing in.
                    </p>
                    <button
                        type="button"
                        title="Enable two-factor authentication"
                        class="inline-flex items-center gap-2 rounded-xl bg-[#0f3d2e] px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-[#15523e]"
                        @click="startEnable2fa"
                    >
                        <ShieldCheck class="h-4 w-4" />
                        <span>Enable 2FA</span>
                    </button>
                </div>

                <!-- Case B: Pending QR Scan & Confirmation -->
                <div
                    v-else-if="
                        !profileUser.two_factor_enabled && pendingTwoFactor
                    "
                    class="grid gap-6 rounded-2xl border border-amber-200 bg-amber-50/60 p-5 md:grid-cols-12 dark:border-amber-900/40 dark:bg-amber-950/20"
                >
                    <div
                        class="flex flex-col items-center justify-center rounded-2xl border border-[#e3ded2] bg-white p-4 md:col-span-4"
                    >
                        <div
                            class="overflow-hidden rounded-xl"
                            v-html="pendingTwoFactor.qr_svg"
                        />
                        <p class="mt-2 text-center text-[11px] text-[#55665a]">
                            Scan with Google / Microsoft Authenticator or Authy
                        </p>
                    </div>

                    <div class="space-y-4 md:col-span-8">
                        <div>
                            <div class="text-xs font-bold uppercase">
                                Manual Setup Key (Base32)
                            </div>
                            <div class="mt-1.5 flex items-center gap-2">
                                <code
                                    class="flex-1 rounded-xl border border-[#e3ded2] bg-white px-3 py-2 font-mono text-xs font-bold tracking-wider break-all text-[#0f172a] dark:border-[#1e3328] dark:bg-[#0f1f18] dark:text-[#e8efe9]"
                                >
                                    {{ pendingTwoFactor.secret }}
                                </code>
                                <button
                                    type="button"
                                    title="Copy setup key"
                                    class="inline-flex items-center gap-1.5 rounded-xl border border-[#e3ded2] bg-white px-3 py-2 text-xs font-semibold hover:bg-[#f2efe8] dark:border-[#1e3328] dark:bg-[#0f1f18]"
                                    @click="
                                        copyText(
                                            pendingTwoFactor.secret,
                                            'secret',
                                        )
                                    "
                                >
                                    <Check
                                        v-if="copiedSecret"
                                        class="h-4 w-4 text-emerald-600"
                                    />
                                    <Copy v-else class="h-4 w-4" />
                                    <span>{{
                                        copiedSecret ? 'Copied' : 'Copy'
                                    }}</span>
                                </button>
                            </div>
                        </div>

                        <form class="space-y-3" @submit.prevent="confirm2fa">
                            <div>
                                <label class="mb-1 block text-xs font-semibold"
                                    >Enter 6-Digit Code from Authenticator App
                                    *</label
                                >
                                <input
                                    v-model="confirm2faForm.code"
                                    type="text"
                                    inputmode="numeric"
                                    maxlength="6"
                                    placeholder="123456"
                                    class="w-full max-w-xs rounded-xl border border-[#e3ded2] bg-white px-4 py-2.5 font-mono text-base tracking-widest dark:border-[#1e3328] dark:bg-[#0f1f18]"
                                />
                                <FieldError
                                    :message="confirm2faForm.errors.code"
                                />
                            </div>

                            <div class="flex flex-wrap gap-2">
                                <button
                                    type="submit"
                                    title="Verify code and activate 2FA"
                                    :disabled="confirm2faForm.processing"
                                    class="inline-flex items-center gap-2 rounded-xl bg-[#0f3d2e] px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-[#15523e] disabled:opacity-50"
                                >
                                    <ShieldCheck class="h-4 w-4" />
                                    <span>Confirm &amp; Activate 2FA</span>
                                </button>

                                <button
                                    type="button"
                                    title="Cancel 2FA setup"
                                    class="rounded-xl border border-[#e3ded2] bg-white px-4 py-2.5 text-sm font-semibold text-[#39483e] hover:bg-[#f2efe8] dark:border-[#1e3328] dark:bg-[#0f1f18] dark:text-[#cfe2d6]"
                                    @click="cancelPending2fa"
                                >
                                    Cancel
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Case C: 2FA Enabled -->
                <div v-else class="space-y-5">
                    <!-- Recovery Codes Banner (shown right after confirming or regenerating) -->
                    <div
                        v-if="recoveryCodes && recoveryCodes.length > 0"
                        class="rounded-2xl border border-emerald-200 bg-emerald-50/70 p-5 dark:border-emerald-900/50 dark:bg-emerald-950/25"
                    >
                        <div
                            class="flex flex-wrap items-center justify-between gap-2"
                        >
                            <div class="flex items-center gap-2 font-bold">
                                <ShieldAlert
                                    class="h-4 w-4 text-emerald-700 dark:text-emerald-300"
                                />
                                <span class="text-sm"
                                    >Save Your Recovery Codes</span
                                >
                            </div>
                            <button
                                type="button"
                                title="Copy all recovery codes"
                                class="inline-flex items-center gap-1.5 rounded-xl border border-emerald-300 bg-white px-3 py-1.5 text-xs font-semibold text-emerald-800"
                                @click="
                                    copyText(recoveryCodes.join('\n'), 'codes')
                                "
                            >
                                <Check v-if="copiedCodes" class="h-3.5 w-3.5" />
                                <Copy v-else class="h-3.5 w-3.5" />
                                <span>{{
                                    copiedCodes ? 'Copied' : 'Copy All'
                                }}</span>
                            </button>
                        </div>
                        <p
                            class="mt-1 text-xs text-[#4e5d52] dark:text-[#a5cbb4]"
                        >
                            Store these single-use recovery codes in a safe
                            place in case you lose access to your authenticator
                            device.
                        </p>
                        <div class="mt-3 grid grid-cols-2 gap-2 sm:grid-cols-4">
                            <code
                                v-for="rc in recoveryCodes"
                                :key="rc"
                                class="rounded-lg border border-emerald-200 bg-white px-3 py-1.5 text-center font-mono text-xs font-bold text-[#0f172a] dark:border-emerald-900/40 dark:bg-[#0f1f18] dark:text-[#e8efe9]"
                            >
                                {{ rc }}
                            </code>
                        </div>
                    </div>

                    <div class="grid gap-4 md:grid-cols-2">
                        <!-- Regenerate Recovery Codes -->
                        <form
                            class="space-y-3 rounded-2xl border border-[#e3ded2] bg-[#FAF8F4] p-4 dark:border-[#1e3328] dark:bg-[#0b1510]"
                            @submit.prevent="regenerateRecoveryCodes"
                        >
                            <div class="text-sm font-bold">
                                Regenerate Recovery Codes
                            </div>
                            <input
                                v-model="recoveryForm.current_password"
                                type="password"
                                placeholder="Current password to confirm"
                                class="w-full rounded-xl border border-[#e3ded2] bg-white px-3.5 py-2 text-sm dark:border-[#1e3328] dark:bg-[#0f1f18]"
                            />
                            <FieldError
                                :message="recoveryForm.errors.current_password"
                            />
                            <button
                                type="submit"
                                title="Generate new recovery codes"
                                :disabled="recoveryForm.processing"
                                class="inline-flex items-center gap-2 rounded-xl border border-[#e3ded2] bg-white px-4 py-2 text-xs font-semibold text-[#162019] hover:bg-[#f2efe8] dark:border-[#1e3328] dark:bg-[#13261d] dark:text-[#e8efe9]"
                            >
                                <RefreshCw class="h-3.5 w-3.5" />
                                <span>Regenerate Codes</span>
                            </button>
                        </form>

                        <!-- Disable 2FA -->
                        <form
                            class="space-y-3 rounded-2xl border border-red-200 bg-red-50/50 p-4 dark:border-red-900/40 dark:bg-red-950/20"
                            @submit.prevent="disable2fa"
                        >
                            <div
                                class="text-sm font-bold text-red-800 dark:text-red-300"
                            >
                                Disable Two-Factor Authentication
                            </div>
                            <input
                                v-model="disable2faForm.current_password"
                                type="password"
                                placeholder="Current password to disable 2FA"
                                class="w-full rounded-xl border border-red-200 bg-white px-3.5 py-2 text-sm dark:border-red-900/40 dark:bg-[#0f1f18]"
                            />
                            <FieldError
                                :message="
                                    disable2faForm.errors.current_password
                                "
                            />
                            <button
                                type="submit"
                                title="Disable two-factor authentication"
                                :disabled="disable2faForm.processing"
                                class="inline-flex items-center gap-2 rounded-xl bg-red-600 px-4 py-2 text-xs font-semibold text-white transition hover:bg-red-700 disabled:opacity-50"
                            >
                                <ShieldOff class="h-3.5 w-3.5" />
                                <span>Disable 2FA</span>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </AdminLayout>
</template>
