<script setup>
    import { inject } from 'vue';
    import DataTableRowAction from './DataTableRowAction.vue';

    const routeName       = inject('routeName');
    const routePrefixName = inject('routePrefixName');
    const columnNames     = inject('columnNames');
    const fieldNames      = inject('fieldNames');
    const data            = inject('data');
    const dataAttribute   = inject('dataAttribute');
</script>

<template>
    <article v-for="object in data?.[dataAttribute]" :key="object.id" class="p-4 sm:p-5" :class="object.deleted ? 'opacity-60' : ''">
        <div class="flex items-start gap-3">
            <!-- <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-gradient-to-br from-blue-600 to-cyan-500 text-xs font-bold text-white">{{ initials(object.name) }}</span> -->
            <div class="min-w-0 flex-1">
                <div class="flex flex-wrap items-center gap-2">
                    <h3 class="truncate text-sm font-bold text-slate-900 dark:text-white">{{ object.name }}</h3>
                    <span v-if="object.deleted" class="rounded-full bg-red-50 px-2 py-0.5 text-[10px] font-bold uppercase text-red-600 dark:bg-red-950/40 dark:text-red-400">Trashed</span>
                </div>
                <p class="mt-1 truncate text-xs text-slate-500 dark:text-slate-400">{{ object.email }}</p>
            </div>
        </div>

        <dl class="mt-4 grid grid-cols-1 gap-3 rounded-xl bg-slate-50 p-3 sm:grid-cols-2 dark:bg-slate-950 dark:group-hover:bg-slate-900/70">
            <div v-for="col in columnNames" :key="col.key">
                <dt class="text-[10px] font-bold uppercase tracking-wider text-slate-400 dark:text-slate-500">{{ col.label }}</dt>
                <dd class="mt-1 break-words text-sm font-medium text-slate-700 dark:text-slate-200">{{ object?.[col.key] ?? '' }}</dd>
            </div>

            <div class="sm:col-span-2">
                <dt class="text-[10px] font-bold uppercase tracking-wider text-slate-400 dark:text-slate-500">Roles</dt>
                <dd class="mt-1 flex flex-wrap gap-1.5">
                    <span v-for="role in object.roles" :key="role" class="rounded-full bg-blue-50 px-2.5 py-1 text-xs font-semibold text-blue-700 dark:bg-blue-950/50 dark:text-blue-300">{{ role }}</span>
                </dd>
            </div>
        </dl>

        <div class="mt-3 grid grid-cols-2 gap-2">
            <button type="button" class="inline-flex min-h-11 items-center justify-center gap-2 rounded-xl border border-slate-200 text-sm font-semibold text-slate-700 transition hover:bg-slate-50 dark:border-slate-700 dark:text-slate-200 dark:hover:bg-slate-800 touch-manipulation">
                <svg class="h-4.5 w-4.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M2 12s3.5-6 10-6 10 6 10 6-3.5 6-10 6S2 12 2 12Z" /><circle cx="12" cy="12" r="2.5" /></svg>
                View
            </button>
            <button type="button" class="inline-flex min-h-11 items-center justify-center gap-2 rounded-xl bg-blue-600 text-sm font-semibold text-white transition hover:bg-blue-700 touch-manipulation">
                <svg class="h-4.5 w-4.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M12 20h9M16.5 3.5a2.12 2.12 0 0 1 3 3L8 18l-4 1 1-4L16.5 3.5Z" stroke-linecap="round" stroke-linejoin="round" /></svg>
                Edit
            </button>
        </div>
    </article>

    <div v-if="data?.[dataAttribute]?.length == 0" class="px-4 py-14 text-center">
        <p class="text-sm font-semibold text-slate-700 dark:text-slate-200">No {{ dataAttribute }} found</p>
        <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">Try changing your search or trash filter.</p>
    </div>
</template>
