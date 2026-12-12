<script setup>
    import { computed, ref, watch, toRaw, inject } from 'vue';
    import { useRouter, useRoute } from 'vue-router';

    const routeName       = inject('routeName');
    const routePrefixName = inject('routePrefixName');
    const title           = inject('title');
    const columnNames     = inject('columnNames');
    const fieldNames      = inject('fieldNames');
    const data            = inject('data');
    const dataAttribute   = inject('dataAttribute');
    const pluralName      = inject('pluralName');

    const router = useRouter();
    const route = useRoute();

    const searchAllField = ref(null);
    const ignoreFields   = ref(['order_by', 'order_by_field_name','page','per_page', 'with_trashed', 'only_trashed', 'is_strict']);
    const pageNumbers    = ref([]);
    const per_page       = ref([]);

    watch(
        data,
        (newData) => {
            const items = newData?.[dataAttribute.value];

            if (! Array.isArray(items) || items.length === 0) {
                pageNumbers.value = [];
                return;
            }

            per_page.value = newData.meta?.per_page;

            const totalItems = Number(newData.meta?.total) || 0;
            const perPage = Number(newData.meta?.per_page) || 15;
            const lastPage = Number(newData.meta?.last_page) || Math.max(1, Math.ceil(totalItems / perPage));

            const rawPage = Number(route.query?.current_page ?? newData.meta?.current_page);
            const parsedPage = rawPage >= 1 ? Math.floor(rawPage) : 1;
            const currentPage = Math.min(Math.max(parsedPage, 1), lastPage);

            if (lastPage <= 5) {
                pageNumbers.value = Array.from({ length: lastPage }, (_, index) => index + 1);
            } else if (currentPage <= 3) {
                pageNumbers.value = [1, 2, 3, 4, 5];
            } else if (currentPage >= lastPage - 2) {
                pageNumbers.value = [
                    lastPage - 4,
                    lastPage - 3,
                    lastPage - 2,
                    lastPage - 1,
                    lastPage,
                ];
            } else {
                pageNumbers.value = [
                    currentPage - 2,
                    currentPage - 1,
                    currentPage,
                    currentPage + 1,
                    currentPage + 2,
                ];
            }
        }, { immediate: true }
    );

    // watch(
    //     () => route.query,
    //     (newQuery) => {
    //         sortedByLabel.value = newQuery.order_by_field_name ?? 'id';
    //         sortedByDirectionLabel.value = (newQuery.order_by === 'asc') ? 'Oldest' : 'Newest';

    //         let queryParams = {};

    //         for (const [key, value] of Object.entries(newQuery)) {
    //             if (value !== null && typeof value !== 'object') {
    //                 queryParams[key] = value;
    //             }
    //         }

    //         for (const key of ignoreFields.value) {
    //             delete queryParams[key];
    //         }

    //         for (const val of Object.values(queryParams)) {
    //             if (val !== "") {
    //                 break;
    //             }
    //         }
    //     },
    //     { immediate: true, deep: true }
    // );

    const isQueryTrue = (val) => {
        if (val === true || val === 'true' || val === '1' || val === 1) {
            return true;
        } else {
            return false;
        }
    };

    const goToPage = (page) => {
        fieldNames.value.with_trashed = isQueryTrue(route.query?.with_trashed);
        fieldNames.value.only_trashed = isQueryTrue(route.query?.only_trashed);

        for (const [key] of Object.entries(fieldNames.value)) {
            if (! ignoreFields.value.includes(key)) {
                fieldNames.value[key] = searchAllField.value;
            }
        }

        router.push({
            name: routeName.value,
            query: {
                page: page,
                per_page: data?.value.meta?.per_page,
                order_by: route.query?.order_by,
                order_by_field_name: route.query?.order_by_field_name,
                is_strict: route.query?.is_strict,
                ...fieldNames.value
            }
        });
    }

    const updatePerPage = () => {
        fieldNames.value.with_trashed = isQueryTrue(route.query?.with_trashed);
        fieldNames.value.only_trashed = isQueryTrue(route.query?.only_trashed);

        for (const [key] of Object.entries(fieldNames.value)) {
            if (! ignoreFields.value.includes(key)) {
                fieldNames.value[key] = searchAllField.value;
            }
        }

        router.push({
            name: routeName.value,
            query: {
                page: 1,
                per_page: per_page.value,
                order_by: route.query?.order_by,
                order_by_field_name: route.query?.order_by_field_name,
                is_strict: route.query?.is_strict,
                ...fieldNames.value
            }
        });
    }
</script>

<template>
    <div v-if="data?.[dataAttribute]?.length != 0" class="flex flex-col gap-3 border-t border-slate-200 px-4 py-4 dark:border-slate-800 sm:flex-row sm:items-center sm:justify-between sm:px-5">
        <div class="flex items-center gap-2">
            <label for="users-per-page" class="text-xs font-medium text-slate-500 dark:text-slate-400">Items per page</label>
            <select id="users-per-page" :value="per_page" @change="updatePerPage" class="h-10 rounded-lg border border-slate-200 bg-white px-2 text-sm font-semibold text-slate-700 outline-none focus:border-blue-500 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-200 touch-manipulation">
                <option :value="15">15</option>
                <option :value="25">25</option>
                <option :value="50">50</option>
                <option :value="75">75</option>
                <option :value="100">100</option>
            </select>
        </div>

        <nav class="flex items-center justify-center gap-1" aria-label="Users pagination">
            <button type="button" @click="goToPage(1)" :disabled="route.query?.current_page === 1" class="hidden min-h-10 min-w-10 items-center justify-center rounded-lg border border-slate-200 text-slate-600 transition hover:bg-slate-50 disabled:cursor-not-allowed disabled:opacity-40 sm:flex dark:border-slate-700 dark:text-slate-300 dark:hover:bg-slate-800 touch-manipulation" aria-label="First page">«</button>
            <button type="button" @click="goToPage(route.query?.current_page - 1)" :disabled="route.query?.current_page === 1" class="min-h-10 min-w-10 rounded-lg border border-slate-200 text-slate-600 transition hover:bg-slate-50 disabled:cursor-not-allowed disabled:opacity-40 dark:border-slate-700 dark:text-slate-300 dark:hover:bg-slate-800 touch-manipulation" aria-label="Previous page">‹</button>
            <button v-for="page in pageNumbers" :key="page" type="button" @click="goToPage(page)" :aria-current="page === route.query?.current_page ? 'page' : undefined" :class="page === route.query?.current_page ? 'bg-blue-600 text-white shadow-sm' : 'border border-slate-200 text-slate-600 hover:bg-slate-50 dark:border-slate-700 dark:text-slate-300 dark:hover:bg-slate-800'" class="min-h-10 min-w-10 rounded-lg px-2 text-sm font-semibold transition touch-manipulation">{{ page }}</button>
            <button type="button" @click="goToPage(route.query?.current_page + 1)" :disabled="route.query?.current_page === route.query?.last_page" class="min-h-10 min-w-10 rounded-lg border border-slate-200 text-slate-600 transition hover:bg-slate-50 disabled:cursor-not-allowed disabled:opacity-40 dark:border-slate-700 dark:text-slate-300 dark:hover:bg-slate-800 touch-manipulation" aria-label="Next page">›</button>
            <button type="button" @click="goToPage(route.query?.last_page)" :disabled="route.query?.current_page === route.query?.last_page" class="hidden min-h-10 min-w-10 items-center justify-center rounded-lg border border-slate-200 text-slate-600 transition hover:bg-slate-50 disabled:cursor-not-allowed disabled:opacity-40 sm:flex dark:border-slate-700 dark:text-slate-300 dark:hover:bg-slate-800 touch-manipulation" aria-label="Last page">»</button>
        </nav>
    </div>
</template>
