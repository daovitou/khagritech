<script setup lang="ts">
import { AlertTriangle, Flame, RotateCcw } from 'lucide-vue-next';

withDefaults(
    defineProps<{
        open: boolean;
        title: string;
        body: string;
        confirmLabel?: string;
        cancelLabel?: string;
        variant?: 'warning' | 'danger' | 'restore';
        processing?: boolean;
    }>(),
    {
        confirmLabel: 'Confirm',
        cancelLabel: 'Cancel',
        variant: 'danger',
        processing: false,
    },
);

const emit = defineEmits<{
    (e: 'confirm'): void;
    (e: 'close'): void;
}>();
</script>

<template>
    <Teleport to="body">
        <Transition name="fade-slide">
            <div
                v-if="open"
                class="fixed inset-0 z-50 flex items-center justify-center bg-[#0a291f]/50 p-4 backdrop-blur-xs"
                role="dialog"
                aria-modal="true"
                @click.self="!processing && emit('close')"
            >
                <div
                    class="w-full max-w-md rounded-2xl border border-[#e3ded2] bg-white p-6 shadow-2xl"
                >
                    <div class="flex items-start gap-4">
                        <div
                            :class="[
                                'flex h-11 w-11 shrink-0 items-center justify-center rounded-xl',
                                variant === 'restore'
                                    ? 'bg-emerald-100 text-emerald-700'
                                    : variant === 'warning'
                                      ? 'bg-amber-100 text-amber-700'
                                      : 'bg-red-100 text-red-700',
                            ]"
                        >
                            <RotateCcw
                                v-if="variant === 'restore'"
                                class="h-5 w-5"
                            />
                            <AlertTriangle
                                v-else-if="variant === 'warning'"
                                class="h-5 w-5"
                            />
                            <Flame v-else class="h-5 w-5" />
                        </div>
                        <div class="min-w-0 flex-1">
                            <h3 class="text-base font-semibold text-[#162019]">
                                {{ title }}
                            </h3>
                            <p class="mt-1.5 text-sm text-[#4e5d52]">
                                {{ body }}
                            </p>
                        </div>
                    </div>

                    <div class="mt-6 flex justify-end gap-3">
                        <button
                            type="button"
                            :title="cancelLabel"
                            :disabled="processing"
                            class="rounded-xl border border-[#e3ded2] bg-white px-4 py-2 text-sm font-medium text-[#2c3a30] transition hover:bg-[#f2efe8] disabled:opacity-50"
                            @click="emit('close')"
                        >
                            {{ cancelLabel }}
                        </button>
                        <button
                            type="button"
                            :title="confirmLabel"
                            :disabled="processing"
                            :class="[
                                'rounded-xl px-4 py-2 text-sm font-semibold text-white transition disabled:opacity-50',
                                variant === 'restore'
                                    ? 'bg-[#1b6b4d] hover:bg-[#14533c]'
                                    : variant === 'warning'
                                      ? 'bg-amber-600 hover:bg-amber-700'
                                      : 'bg-red-600 hover:bg-red-700',
                            ]"
                            @click="emit('confirm')"
                        >
                            {{ processing ? '...' : confirmLabel }}
                        </button>
                    </div>
                </div>
            </div>
        </Transition>
    </Teleport>
</template>
