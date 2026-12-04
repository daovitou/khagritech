<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { ShieldAlert } from 'lucide-vue-next';
import { computed } from 'vue';
import { useI18n } from '@/composables/useI18n';

const props = defineProps<{
    status: number;
}>();

const { locale, isKm } = useI18n();

const title = computed(() => {
    if (props.status === 403) {
        return isKm.value ? 'មិនមានសិទ្ធិចូលប្រើ (403)' : 'Access Forbidden (403)';
    }
    if (props.status === 404) {
        return isKm.value ? 'រកមិនឃើញទំព័រ (404)' : 'Page Not Found (404)';
    }
    return isKm.value ? 'មានបញ្ហាប្រព័ន្ធ' : 'Unexpected Error';
});

const message = computed(() => {
    if (props.status === 403) {
        return isKm.value
            ? 'គណនីរបស់អ្នកមិនមានសិទ្ធិអនុញ្ញាតសម្រាប់មុខងារនេះទេ។'
            : 'Your role or token does not have permission to access this resource.';
    }
    if (props.status === 404) {
        return isKm.value
            ? 'ទំព័រឬទិន្នន័យដែលអ្នកស្វែងរកមិនមាននៅក្នុងប្រព័ន្ធទេ។'
            : 'The page or record you requested could not be found.';
    }
    return isKm.value
        ? 'សូមព្យាយាមម្តងទៀតនៅពេលក្រោយ។'
        : 'Please try again in a moment.';
});
</script>

<template>
    <div
        class="flex min-h-screen flex-col items-center justify-center bg-[#FAF8F4] p-6 text-center"
    >
        <Head :title="title" />
        <div
            v-motion
            :initial="{ opacity: 0, y: 12 }"
            :enter="{ opacity: 1, y: 0, transition: { duration: 280 } }"
            class="max-w-md rounded-3xl border border-[#e3ded2] bg-white p-10 shadow-sm"
        >
            <div
                class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-[#e7f0ea] text-[#0f3d2e]"
            >
                <ShieldAlert class="h-7 w-7" />
            </div>
            <div class="mt-4 text-4xl font-extrabold text-[#0f3d2e]">
                {{ status }}
            </div>
            <h1 class="mt-2 text-lg font-bold text-[#162019]">{{ title }}</h1>
            <p class="mt-2 text-sm text-[#4e5d52]">{{ message }}</p>
            <div class="mt-6 flex justify-center gap-3">
                <Link
                    :href="`/${locale}`"
                    class="rounded-xl bg-[#0f3d2e] px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-[#14533c]"
                >
                    {{ isKm ? 'ទៅទំព័រដើម' : 'Back to Home' }}
                </Link>
            </div>
        </div>
    </div>
</template>
