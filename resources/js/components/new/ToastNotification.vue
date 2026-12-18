<script setup>
    import { ref, onMounted, onBeforeUnmount } from 'vue';

    const props = defineProps({
        duration: {
            type: Number,
            default: 4500,
        },
    });

    const show = ref(false);
    const title = ref('');
    const message = ref('');
    const type = ref('success');

    let timerId = null;

    function clearTimer() {
        if (timerId) {
            clearTimeout(timerId);
            timerId = null;
        }
    }

    function dismiss() {
        clearTimer();
        show.value = false;
    }

    function handleToastMessage(event = {}) {
        title.value = event.toastTitle ?? event.title ?? '';
        message.value = event.toastMessage ?? event.message ?? '';
        type.value = event.toastType ?? event.type ?? 'success';

        const millisecond = event.duration ?? props.duration;

        show.value = false;

        requestAnimationFrame(() => {
            show.value = true;

            clearTimer();

            if (millisecond > 0) {
                timerId = setTimeout(() => {
                    dismiss();
                }, millisecond);
            }
        });
    }

    onMounted(() => {
        window.Broadcast.$on('ToastMessage', handleToastMessage);
    });

    onBeforeUnmount(() => {
        window.Broadcast.off('ToastMessage', handleToastMessage);
        clearTimer();
    });
</script>

<template>
    <Teleport to="body">
        <Transition enter-active-class="transition duration-200 ease-out" enter-from-class="translate-y-3 opacity-0 md:translate-y-0 md:translate-x-3" enter-to-class="translate-y-0 opacity-100 md:translate-x-0" leave-active-class="transition duration-150 ease-in" leave-from-class="translate-y-0 opacity-100 md:translate-x-0" leave-to-class="translate-y-3 opacity-0 md:translate-y-0 md:translate-x-3">
            <div v-if="show && (title || message)" role="status" aria-live="polite" class="fixed bottom-4 right-4 z-50 flex w-[calc(100vw-2rem)] max-w-sm items-start gap-3 rounded-xl border p-4 shadow-lg backdrop-blur-sm sm:max-w-md md:bottom-6 md:right-6" :class="type === 'error' ? 'border-red-200 bg-white/95 text-red-950 dark:border-red-900/70 dark:bg-gray-900/95 dark:text-red-100' : type === 'info' ? 'border-blue-200 bg-white/95 text-blue-950 dark:border-blue-900/70 dark:bg-gray-900/95 dark:text-blue-100' : 'border-emerald-200 bg-white/95 text-gray-900 dark:border-emerald-800/70 dark:bg-gray-900/95 dark:text-gray-100'">
                <span class="mt-0.5 flex h-7 w-7 shrink-0 items-center justify-center rounded-full" :class="type === 'error' ? 'bg-red-100 text-red-600 dark:bg-red-950 dark:text-red-400' : type === 'info' ? 'bg-blue-100 text-blue-600 dark:bg-blue-950 dark:text-blue-400' : 'bg-emerald-100 text-emerald-600 dark:bg-emerald-950 dark:text-emerald-400'">
                    <svg v-if="type === 'error'" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><circle cx="12" cy="12" r="10" /><path d="M12 8v4M12 16h.01" stroke-linecap="round" /></svg>
                    <svg v-else-if="type === 'info'" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><circle cx="12" cy="12" r="10" /><path d="M12 16v-4M12 8h.01" stroke-linecap="round" /></svg>
                    <svg v-else class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><path d="M20 6L9 17l-5-5" stroke-linecap="round" stroke-linejoin="round" /></svg>
                </span>

                <div class="min-w-0 flex-1">
                    <p v-if="title" class="text-sm font-semibold leading-5">{{ title }}</p>
                    <p v-if="message" class="text-xs leading-relaxed text-gray-600 dark:text-gray-300 sm:text-sm" :class="{ 'mt-0.5': Boolean(title) }">{{ message }}</p>
                </div>

                <button type="button" aria-label="Close notification" class="-mr-1 -mt-1 flex h-8 w-8 shrink-0 items-center justify-center rounded-lg text-gray-500 transition hover:bg-gray-100 hover:text-gray-800 dark:text-gray-400 dark:hover:bg-gray-800 dark:hover:text-gray-200" @click="dismiss">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M18 6L6 18M6 6l12 12" stroke-linecap="round" stroke-linejoin="round" /></svg>
                </button>
            </div>
        </Transition>
    </Teleport>
</template>
