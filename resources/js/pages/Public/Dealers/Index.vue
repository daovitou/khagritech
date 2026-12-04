<script setup lang="ts">
import { Head, router } from '@inertiajs/vue3';
import {
    Clock,
    ExternalLink,
    MapPin,
    Phone,
    Search,
    Send,
} from 'lucide-vue-next';
import { ref, watch } from 'vue';
import PaginationBar from '@/components/PaginationBar.vue';
import { useI18n } from '@/composables/useI18n';
import PublicLayout from '@/layouts/PublicLayout.vue';
import type { DealerDto, Paginated } from '@/types';

const props = defineProps<{
    dealers: Paginated<DealerDto>;
    provinces: string[];
    filters: {
        province: string;
        search: string;
    };
}>();

const { t, locale } = useI18n();
const province = ref(props.filters.province);
const search = ref(props.filters.search);
let timer: ReturnType<typeof setTimeout> | null = null;

function applyFilters() {
    router.get(
        `/${locale.value}/dealers`,
        {
            province: province.value || undefined,
            search: search.value || undefined,
        },
        { preserveState: true, replace: true },
    );
}

watch(province, () => applyFilters());
watch(search, () => {
    if (timer) {
        clearTimeout(timer);
    }
    timer = setTimeout(applyFilters, 300);
});
</script>

<template>
    <PublicLayout>
        <Head :title="t('dealers.title')" />

        <section class="bg-[#0f3d2e] py-12 text-white">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <h1 class="text-2xl font-extrabold sm:text-4xl">
                    {{ t('dealers.title') }}
                </h1>
            </div>
        </section>

        <section class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8">
            <div
                class="flex flex-col gap-3 rounded-2xl border border-[#e3ded2] bg-white p-4 sm:flex-row"
            >
                <div class="relative flex-1">
                    <Search
                        class="pointer-events-none absolute top-3 left-3.5 h-4 w-4 text-[#6d7c71]"
                    />
                    <input
                        v-model="search"
                        type="search"
                        :placeholder="t('dealers.search_placeholder')"
                        class="w-full rounded-xl border border-[#e3ded2] bg-[#faf8f4] py-2.5 pr-3 pl-10 text-sm outline-hidden focus:border-[#1b6b4d]"
                    />
                </div>
                <select
                    v-model="province"
                    class="rounded-xl border border-[#e3ded2] bg-[#faf8f4] px-4 py-2.5 text-sm"
                >
                    <option value="">{{ t('dealers.all_provinces') }}</option>
                    <option v-for="prov in provinces" :key="prov" :value="prov">
                        {{ prov }}
                    </option>
                </select>
            </div>

            <div class="mt-8 grid gap-6 md:grid-cols-2">
                <article
                    v-for="dealer in dealers.data"
                    :key="dealer.id"
                    class="rounded-3xl border border-[#e3ded2] bg-white p-6 shadow-xs"
                >
                    <div class="flex items-start justify-between gap-2">
                        <div>
                            <span
                                class="rounded-full bg-[#e7f0ea] px-3 py-1 text-xs font-bold text-[#0f3d2e]"
                            >
                                {{ dealer.province }}
                                {{
                                    dealer.district
                                        ? `• ${dealer.district}`
                                        : ''
                                }}
                            </span>
                            <h2 class="mt-3 text-lg font-bold text-[#162019]">
                                {{ dealer.name }}
                            </h2>
                        </div>
                        <a
                            v-if="dealer.map_url"
                            :href="dealer.map_url"
                            target="_blank"
                            rel="noopener"
                            class="inline-flex items-center gap-1 rounded-xl border border-[#cfe2d6] px-3 py-1.5 text-xs font-semibold text-[#0f3d2e] hover:bg-[#e7f0ea]"
                        >
                            <span>{{ t('dealers.open_map') }}</span>
                            <ExternalLink class="h-3.5 w-3.5" />
                        </a>
                    </div>

                    <div class="mt-4 space-y-2 text-sm text-[#4e5d52]">
                        <div class="flex items-start gap-2">
                            <MapPin
                                class="mt-0.5 h-4 w-4 shrink-0 text-[#1b6b4d]"
                            />
                            <span>{{ dealer.address }}</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <Phone class="h-4 w-4 shrink-0 text-[#1b6b4d]" />
                            <span class="font-semibold text-[#162019]">{{
                                dealer.phone
                            }}</span>
                        </div>
                        <div
                            v-if="dealer.telegram"
                            class="flex items-center gap-2"
                        >
                            <Send class="h-4 w-4 shrink-0 text-[#1b6b4d]" />
                            <span>Telegram: {{ dealer.telegram }}</span>
                        </div>
                        <div
                            v-if="dealer.working_hours"
                            class="flex items-center gap-2"
                        >
                            <Clock class="h-4 w-4 shrink-0 text-[#1b6b4d]" />
                            <span>{{ dealer.working_hours }}</span>
                        </div>
                    </div>
                </article>
            </div>

            <PaginationBar :links="dealers.links" />
        </section>
    </PublicLayout>
</template>
