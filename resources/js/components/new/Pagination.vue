<script setup>
    import { computed, ref, watch, toRaw, inject } from 'vue';
    import { useRouter, useRoute } from 'vue-router';

    // defineProps({
    //     currentPage: { type: Number, required: true },
    //     perPage: { type: Number, required: true },
    //     totalPages: { type: Number, required: true },
    //     pageNumbers: { type: Array, required: true },
    //     rangeStart: { type: Number, required: true },
    //     rangeEnd: { type: Number, required: true }
    // })
    
    // const emit = defineEmits(['update:per-page', 'go-to-page'])
    // const updatePerPage = (event) => emit('update:per-page', Number(event.target.value))
    // const goToPage = (page) => emit('go-to-page', page)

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

    const pageNumbers = ref([]);

    watch(data, (newData) => {
        if (newData[dataAttribute.value].length == 0) {
            return;
        }

        const total = Number(data.total.value) || 0;
        const rawPage = Number(route.query?.current_page);
        const currentPage = rawPage >= 1 ? Math.floor(rawPage) : 1;

        let pages = [];

        if (total <= 5) {
            pages = Array.from({ length: total }, (_, index) => index + 1);
        } else if (currentPage <= 3) {
            pages = [1, 2, 3, 4, 5];
        } else if (currentPage >= total - 2) {
            pages = [total - 4, total - 3, total - 2, total - 1, total];
        } else {
            pages = [
                currentPage - 2,
                currentPage - 1,
                currentPage,
                currentPage + 1,
                currentPage + 2,
            ];
        }

        return pages;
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

    // const pageNumbers = computed(() => {
    //     const total = Number(data.total.value) || 0;
    //     const rawPage = Number(route.query?.current_page);
    //     const currentPage = rawPage >= 1 ? Math.floor(rawPage) : 1;

    //     let pages = [];

    //     if (total <= 5) {
    //         pages = Array.from({ length: total }, (_, index) => index + 1);
    //     } else if (currentPage <= 3) {
    //         pages = [1, 2, 3, 4, 5];
    //     } else if (currentPage >= total - 2) {
    //         pages = [total - 4, total - 3, total - 2, total - 1, total];
    //     } else {
    //         pages = [
    //             currentPage - 2,
    //             currentPage - 1,
    //             currentPage,
    //             currentPage + 1,
    //             currentPage + 2,
    //         ];
    //     }

    //     return pages;
    // });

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
</script>

<template>
    <div v-if="data?.[dataAttribute]?.length == 0" class="flex flex-col gap-3 border-t border-slate-200 px-4 py-4 dark:border-slate-800 sm:flex-row sm:items-center sm:justify-between sm:px-5">
        <div class="flex items-center gap-2">
            <label for="users-per-page" class="text-xs font-medium text-slate-500 dark:text-slate-400">Items per page</label>
            <select id="users-per-page" :value="perPage" @change="updatePerPage" class="h-10 rounded-lg border border-slate-200 bg-white px-2 text-sm font-semibold text-slate-700 outline-none focus:border-blue-500 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-200 touch-manipulation">
                <option v-for="page in pageNumbers" :key="page" :value="page">{{ page }}</option>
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
