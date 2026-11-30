<script setup>
    import { reactive, ref, watch, computed, provide, onBeforeMount, onMounted } from 'vue';
    import { onBeforeRouteUpdate, useRoute } from 'vue-router';
    import { index } from '@/composables/useIndex';

    import Header from '@/components/new/Header.vue';
    import FormTitle from '@/components/new/FormTitle.vue';
    import DataTable from '@/components/new/DataTable.vue';
    import DataTableHeader from '@/components/new/DataTableHeader.vue';
    import DataTableMobileRow from '@/components/new/DataTableMobileRow.vue';
    import DataTableRow from '@/components/new/DataTableRow.vue';
    import Pagination from '@/components/new/Pagination.vue';

    const composableUseIndex = index({
        overrideRequiredPermissionsForView: [],
        additionalRequiredPermissionsForView: [],
        checkForPermissions: false
    });

    const {
        apiPath,
        routeName,
        routePrefixName,
        data,
        fieldNames,
        showProgress,
        userPermissions,
        getData,
        clearParameters,
        hasCompany,
        convertDate,
        convertYearOnly,
        convertDateNoYear,
        convertDateTime
    } = composableUseIndex;

    apiPath.value = '/api/users';
    routeName.value = 'users.index';
    routePrefixName.value = 'users';

    const route = useRoute();

    const action        = ref('View');
    const singularName  = ref('User');
    const pluralName    = ref('Users');
    const title         = ref('Users');
    const dataAttribute = ref('users');

    /**
     * Column names are field from the table/model, BUT they have additional data for display
     */
    const columnNames = [
        // { key: 'name_from_userable_from', label: 'From', value: null },
        { key: 'name', label: 'Name', value: null, is_sticky: true },
        { key: 'email', label: 'Email', value: null },
        { key: 'mobile_number', label: 'Mobile Number', value: null },
    ];
    
    /**
     * Field names are fields from the table, extract them from the columnNames variable, to make it a key value pair
     */
    fieldNames.value = reactive(Object.fromEntries(columnNames.map(({ key, value }) => [key, value])));

    // Provide for all child components
    provide('routeName', routeName);
    provide('routePrefixName', routePrefixName);
    provide('singularName', singularName);
    provide('pluralName', pluralName);
    provide('title', title);
    provide('dataAttribute', dataAttribute);
    provide('columnNames', columnNames);
    provide('fieldNames', fieldNames);
    provide('data', data);

    const checkForCustomPermissions = ref(false);
    const showAssignRolesForUsersPermission = ref(false);

    const requiredPermissionsForAssignRolesForUsers = [
        'full-access-and-permissions',
        'assign-roles-users'
    ];

    const fetchData = (query, perPage) => {
        getData({
            page: query.page,
            per_page: perPage,
            order_by: query.order_by,
            order_by_field_name: query.order_by_field_name,
            only_trashed: query.only_trashed,
            with_trashed: query.with_trashed,
            is_strict: query.is_strict,
            ...query
        }, dataAttribute.value);
    };

    onMounted(() => {
        fetchData(
            route.query,
            route.query.per_page ?? 15
        );
    });

    onBeforeRouteUpdate((to, from) => {
        fetchData(
            to.query,
            data.value?.meta?.per_page ?? 15
        );
    });

    watch(data, (newData) => {
        if (newData[dataAttribute.value].length == 0) {
            return;
        }

        const authenticatedUser = JSON.parse(localStorage.getItem('user') || 'null');

        // if (Number(authenticatedUser?.id) !== 1) {
        //     newData[dataAttribute.value] = newData[dataAttribute.value].filter(user => user.name !== 'Super Administrator');
        // }

        // const userableFrom = {
        //     'App\\Models\\Branch': 'Branch',
        //     'App\\Models\\Warehouse': 'Warehouse'
        // };

        // newData[dataAttribute.value].forEach(user => {
        //     if (
        //         typeof user.userable_from_type === 'string' &&
        //         typeof user.userable_from_id === 'number' &&
        //         userableFrom[user.userable_from_type]
        //     ) {
        //         user.userable_from_type = userableFrom[user.userable_from_type];
        //     }
        // });
    });

    const hasData = computed(() => 
        data.value && data?.[dataAttribute]?.length > 0
    );

    onBeforeMount(() => {
        if (checkForCustomPermissions.value) {
            const requiredPermissions = (Array.isArray(requiredPermissionsForAssignRolesForUsers)) ? requiredPermissionsForAssignRolesForUsers : [requiredPermissionsForAssignRolesForUsers];

            const hasPermission = requiredPermissions.some(permission => userPermissions.value.includes(permission));

            if (! hasPermission) {
                showAssignRolesForUsersPermission.value = false;
            }
        }
    });
</script>

<template>
    <main class="w-full px-4 py-5 sm:px-6 sm:py-6 lg:px-7 lg:py-7">
        <div class="mx-auto w-full max-w-[1800px] space-y-5 lg:space-y-6">
            <Header />

            <section class="overflow-hidden rounded-lg border border-slate-200 bg-white shadow-sm dark:border-slate-800 dark:bg-slate-900">
                <FormTitle />

                <DataTable>
                    <template #thead>
                        <DataTableHeader />
                    </template>

                    <template #tbody>
                        <DataTableRow />
                    </template>

                    <template #mobile>
                        <DataTableMobileRow />
                    </template>
                </DataTable>

                <!-- <Pagination :current-page="currentPage" :per-page="perPage" :total-pages="totalPages" :page-numbers="pageNumbers" :range-start="rangeStart" :range-end="rangeEnd" @update:per-page="perPage = $event; resetPage()" @go-to-page="goToPage" /> -->
            </section>
        </div>
    </main>
</template>
