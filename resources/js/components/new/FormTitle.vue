<script setup>
    import { computed, ref, watch, toRaw, inject } from 'vue';
    import { useRouter, useRoute } from 'vue-router';
    import _ from 'lodash';

    const props = defineProps({
        showRightSide: {
            type: Boolean,
            required: false,
            default: true
        },
        showCreateNew: {
            type: Boolean,
            required: false,
            default: true
        },
        additionalIgnoreFields: {
            type: Array,
            required: false,
            default: []
        },
        overrideRequiredPermissionsForCreate: {
            type: [Array, String],
            required: false,
            default: []
        },
        checkForPermissions: {
            type: Boolean,
            required: false,
            default: true
        },
    });

    const routeName       = inject('routeName');
    const routePrefixName = inject('routePrefixName');
    const title           = inject('title');
    const columnNames     = inject('columnNames');
    const fieldNames      = inject('fieldNames');
    const data            = inject('data');
    const dataAttribute   = inject('dataAttribute');
    const singularName    = inject('singularName');
    const pluralName      = inject('pluralName');

    const router = useRouter();
    const route = useRoute();

    const showClearSearchButton        = ref(false);
    const searchAllField               = ref(null);
    const ignoreFields                 = ref(['order_by', 'order_by_field_name','page','per_page', 'with_trashed', 'only_trashed', 'is_strict']);
    const userPermissions              = ref([]);
    const showCreatePermission         = ref(true);
    const requiredPermissionsForCreate = ref(['full-access-and-permissions', 'create-' + routePrefixName.value]);

    const rangeStart = ref(0);
    const rangeEnd = ref(0);

    const sortedByLabel = ref('id');
    const sortedByDirectionLabel = ref('Newest');

    const isQueryTrue = (val) => val === true || val === 'true' || val === '1' || val === 1;

    watch(data, (newData) => {
        if (newData[dataAttribute.value].length == 0) {
            return;
        }

        rangeStart.value = computed(() => (data?.value[dataAttribute.value].length > 0) ? ((route.query?.page ?? 1) - 1) * (route.query?.per_page ?? 15) + 1 : 0);
        rangeEnd.value = computed(() => Math.min((route.query?.page ?? 1) * (route.query?.per_page ?? 15), data?.value[dataAttribute.value].length));
    });

    watch(
        () => route.query, (newQuery) => {
            showClearSearchButton.value = false;

            sortedByLabel.value = newQuery.order_by_field_name ?? 'id';
            sortedByDirectionLabel.value = (newQuery.order_by === 'asc') ? 'Oldest' : 'Newest';

            let queryParams = {};

            for (const [key, value] of Object.entries(newQuery)) {
                if (value !== null && typeof value !== 'object') {
                    queryParams[key] = value;
                }
            }

            for (const key of ignoreFields.value) {
                delete queryParams[key];
            }

            for (const val of Object.values(queryParams)) {
                if (val !== "") {
                    showClearSearchButton.value = true;
                    break;
                }
            }
        },
        { /*immediate: true,*/ deep: true }
    );

    const clearSearch = () => {
        // this.$parent.$refs.searchModal.clearParameters();

        searchAllField.value = '';

        fieldNames.value.with_trashed = false;
        fieldNames.value.only_trashed = false;

        for (const [key] of Object.entries(fieldNames.value)) {
            if (! ignoreFields.value.includes(key)) {
                fieldNames.value[key] = searchAllField.value;
            }
        }

        search(fieldNames.value);
    }

    const clearTrashFilters = () => {
        fieldNames.value.with_trashed = false;
        fieldNames.value.only_trashed = false;

        for (const [key] of Object.entries(fieldNames.value)) {
            if (! ignoreFields.value.includes(key)) {
                fieldNames.value[key] = searchAllField.value;
            }
        }

        search(fieldNames.value);
    }

    const searchWithTrashed = (value) => {
        for (const [key, value] of Object.entries(fieldNames.value)) {
            if (! ignoreFields.value.includes(key)) {
                fieldNames.value[key] = searchAllField.value;
            }
        }

        // this.$parent.showProgress = true;

        fieldNames.value.with_trashed = isQueryTrue(value) ? undefined : true;
        fieldNames.value.only_trashed = undefined;

        router.push({
            name: routeName.value,
            query: {
                page: 1,
                per_page: data?.value.meta?.per_page,
                order_by: route.query.order_by,
                order_by_field_name: route.query.order_by_field_name,
                is_strict: route.query.is_strict,
                ...fieldNames.value
            }
        });
    }

    const searchOnlyTrashed = (value) => {
        for (const [key, value] of Object.entries(fieldNames.value)) {
            if (! ignoreFields.value.includes(key)) {
                fieldNames.value[key] = searchAllField.value;
            }
        }

        // this.$parent.showProgress = true;
        
        fieldNames.value.with_trashed = undefined;
        fieldNames.value.only_trashed = isQueryTrue(value) ? undefined : true;

        router.push({
            name: routeName.value,
            query: {
                page: 1,
                per_page: data?.value.meta?.per_page,
                order_by: route.query.order_by,
                order_by_field_name: route.query.order_by_field_name,
                is_strict: route.query.is_strict,
                ...fieldNames.value
            }
        });
    }

    const search = _.debounce((fieldNames) => {
        router.push({
            name: routeName.value,
            query: {
                page: 1,
                per_page: 15,
                order_by: route.query.order_by,
                order_by_field_name: route.query.order_by_field_name,
                with_trashed: isQueryTrue(route.query.with_trashed) ? true : undefined,
                only_trashed: isQueryTrue(route.query.only_trashed) ? true : undefined,
                is_strict: route.query.is_strict,
                ...fieldNames
            }
        });
    }, 250);

    const onSearch = () => {
        for (const [key] of Object.entries(fieldNames.value)) {
            if (! ignoreFields.value.includes(key)) {
                fieldNames.value[key] = searchAllField.value;
            }
        }

        search(fieldNames.value);
    };
</script>

<template>
    <div class="border-b border-slate-200 p-4 dark:border-slate-800 sm:p-5">
        <div class="flex flex-col gap-3 lg:flex-row lg:items-center lg:justify-between">
            <div class="flex w-full min-w-0 flex-col gap-2 sm:flex-row sm:items-center lg:w-auto">
                <div class="relative w-full min-w-0 sm:w-[22rem] md:w-[26rem] lg:w-[30rem]">
                    <span class="pointer-events-none absolute left-3 top-1/2 h-5 w-5 -translate-y-1/2" aria-hidden="true">
                        <svg class="absolute inset-0 h-5 w-5 text-slate-400 dark:text-slate-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <circle cx="11" cy="11" r="7" />
                            <path d="m20 20-4-4" stroke-linecap="round" />
                        </svg>
                        <svg class="absolute left-[47%] top-[47%] h-4.5 w-4.5 -translate-x-1/2 -translate-y-1/2 drop-shadow-sm" viewBox="0 0 24 24" aria-hidden="true">
                            <defs>
                                <linearGradient id="searchLightningGradient" x1="4" y1="4" x2="19" y2="20" gradientUnits="userSpaceOnUse">
                                    <stop offset="0" stop-color="#ef4444" />
                                    <stop offset="1" stop-color="#facc15" />
                                </linearGradient>
                            </defs>
                            <path d="M13.1 2 7.2 13h4.3L10.6 22 16.8 11h-4.3L13.1 2Z" fill="url(#searchLightningGradient)" />
                        </svg>
                    </span>
                    <input v-model="searchAllField" @input="onSearch()" @search="onSearch()" type="search" enterkeyhint="search" autocomplete="off" placeholder="Search Users" class="h-11 w-full rounded-xl border border-slate-200 bg-slate-50 pl-10 pr-4 text-base text-slate-900 outline-none transition placeholder:text-slate-400 focus:border-blue-500 focus:bg-white focus:ring-4 focus:ring-blue-500/10 sm:text-sm dark:border-slate-700 dark:bg-slate-950 dark:text-white dark:placeholder:text-slate-500 dark:focus:border-blue-500 dark:focus:bg-slate-950" :aria-label="'Search ' + singularName" />
                </div>

                <button v-if="searchAllField" type="button" @click="clearSearch()" class="inline-flex min-h-11 w-full shrink-0 select-none items-center justify-center gap-1.5 whitespace-nowrap rounded-xl border border-slate-200 bg-white px-3.5 text-sm font-medium text-slate-600 transition hover:bg-slate-50 hover:text-slate-900 active:scale-[0.99] focus:outline-none focus-visible:ring-4 focus-visible:ring-blue-500/10 sm:w-auto touch-manipulation dark:border-slate-700 dark:bg-slate-900 dark:text-slate-300 dark:hover:bg-slate-800 dark:hover:text-white">
                    <svg class="h-4.5 w-4.5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                        <path d="M4 4v6h6M20 20v-6h-6M5.2 15a8 8 0 0 0 13.6 2.2L20 15M4 9l1.2-2.2A8 8 0 0 1 18.8 9" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                    <span>Clear Search</span>
                </button>
            </div>

            <div class="grid grid-cols-1 gap-2 sm:grid-cols-2 md:flex md:flex-wrap md:items-center">
                <button type="button" @click="searchOnlyTrashed(route.query.only_trashed)" :aria-pressed="isQueryTrue(route.query.only_trashed)" :class="isQueryTrue(route.query.only_trashed) ? 'border-red-500 bg-red-500 text-white dark:border-red-600 dark:bg-red-600 dark:text-white' : 'border-slate-200 bg-white text-slate-700 hover:border-red-200 hover:bg-red-50 hover:text-red-700 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-300 dark:hover:border-red-900 dark:hover:bg-red-950/30 dark:hover:text-red-300'" class="inline-flex min-h-11 select-none items-center justify-center gap-2 whitespace-nowrap rounded-xl border px-3.5 text-sm font-semibold transition active:scale-[0.99] focus:outline-none focus-visible:ring-4 focus-visible:ring-blue-500/10 touch-manipulation">
                    <span class="relative inline-flex h-5 w-5 shrink-0">
                        <svg :class="isQueryTrue(route.query.only_trashed) ? 'absolute left-0 top-1 h-4.5 w-4.5 text-white dark:text-white' : 'absolute left-0 top-1 h-4.5 w-4.5 text-red-500 dark:text-red-400'" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                            <path d="M8 7V5.5A1.5 1.5 0 0 1 9.5 4h5A1.5 1.5 0 0 1 16 5.5V7M5 7h14M7 7l.7 12.2a1.5 1.5 0 0 0 1.5 1.3h5.6a1.5 1.5 0 0 0 1.5-1.3L17 7" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                        <svg class="absolute left-2.5 top-0 h-3 w-3 text-slate-500 dark:text-slate-400" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                            <path d="M4 5h16l-6.5 7.5V18l-3 1.5v-7L4 5Z" />
                        </svg>
                    </span>
                    <span>Trash Items Only</span>
                </button>

                <button type="button" @click="searchWithTrashed(route.query.with_trashed)" :aria-pressed="isQueryTrue(route.query.with_trashed) && ! isQueryTrue(route.query.only_trashed)" :class="isQueryTrue(route.query.with_trashed) && ! isQueryTrue(route.query.only_trashed) ? 'border-red-200 bg-red-200 text-red-800 dark:border-red-800 dark:bg-red-900/40 dark:text-red-200' : 'border-slate-200 bg-white text-slate-700 hover:border-red-400 hover:bg-red-50 hover:text-red-700 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-300 dark:hover:border-red-700 dark:hover:bg-red-950/30 dark:hover:text-red-300'" class="inline-flex min-h-11 select-none items-center justify-center gap-2 whitespace-nowrap rounded-xl border px-3.5 text-sm font-semibold transition active:scale-[0.99] focus:outline-none focus-visible:ring-4 focus-visible:ring-blue-500/10 touch-manipulation">
                    <span class="relative inline-flex h-5 w-5 shrink-0">
                        <svg :class="isQueryTrue(route.query.with_trashed) && ! isQueryTrue(route.query.only_trashed) ? 'absolute left-0 top-1 h-4.5 w-4.5 text-red-700 dark:text-red-300' : 'absolute left-0 top-1 h-4.5 w-4.5 text-red-500 dark:text-red-400'" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                            <path d="M8 7V5.5A1.5 1.5 0 0 1 9.5 4h5A1.5 1.5 0 0 1 16 5.5V7M5 7h14M7 7l.7 12.2a1.5 1.5 0 0 0 1.5 1.3h5.6a1.5 1.5 0 0 0 1.5-1.3L17 7" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                        <svg class="absolute left-2.5 top-0 h-3 w-3 text-slate-500 dark:text-slate-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true">
                            <path d="M12 5v14M5 12h14" stroke-linecap="round" />
                        </svg>
                    </span>
                    <span>Include Trash Items</span>
                </button>

                <router-link v-if="showCreateNew" :to="{ name: `${routePrefixName}.create` }" class="inline-flex min-h-11 select-none items-center justify-center gap-2 whitespace-nowrap rounded-xl bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-700 active:scale-[0.99] focus:outline-none focus-visible:ring-4 focus-visible:ring-blue-500/30 sm:col-span-2 md:col-span-1 touch-manipulation">
                    <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M12 5v14M5 12h14" stroke-linecap="round" stroke-linejoin="round" /></svg>
                    <span>Add New {{ singularName }}</span>
                </router-link>
            </div>
        </div>

        <div class="mt-3 flex flex-col gap-3 text-xs text-slate-500 sm:flex-row sm:flex-wrap sm:items-center sm:justify-between dark:text-slate-400">
            <div class="flex flex-wrap items-center gap-2">
                <span>
                    Showing
                    <strong class="font-semibold text-slate-700 dark:text-slate-200">{{ rangeStart }}–{{ rangeEnd }}</strong>
                    of
                    <strong class="font-semibold text-slate-700 dark:text-slate-200">{{ data?.meta?.total ?? 0 }}</strong>
                    {{ dataAttribute }}
                </span>
                <span class="hidden h-4 w-px bg-slate-200 sm:block dark:bg-slate-700" aria-hidden="true"></span>
                <span class="inline-flex w-fit max-w-full items-center gap-1.5 rounded-full border border-blue-100 bg-blue-50/80 px-2.5 py-1.5 font-medium text-blue-700 dark:border-blue-900/60 dark:bg-blue-950/40 dark:text-blue-300">
                    <svg class="h-3.5 w-3.5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path v-if="route.query?.order_by === 'asc'" d="M12 18V6M7.5 10.5 12 6l4.5 4.5" stroke-linecap="round" stroke-linejoin="round" />
                        <path v-else d="M12 6v12M7.5 13.5 12 18l4.5-4.5" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                    <span>Sorted by</span>
                    <strong class="font-bold">{{ sortedByLabel }}</strong>
                    <span class="text-blue-400 dark:text-blue-500">·</span>
                    <strong class="font-bold">{{ sortedByDirectionLabel }}</strong>
                </span>
            </div>

            <button v-if="isQueryTrue(route.query?.with_trashed) || isQueryTrue(route.query?.only_trashed)" type="button" @click="clearTrashFilters()" class="inline-flex min-h-11 w-fit select-none items-center py-2 font-semibold text-blue-600 hover:text-blue-700 focus:outline-none focus-visible:ring-4 focus-visible:ring-blue-500/10 touch-manipulation dark:text-blue-400 dark:hover:text-blue-300">
                Show active {{ pluralName.toLowerCase() }} only
            </button>
        </div>
    </div>
</template>
