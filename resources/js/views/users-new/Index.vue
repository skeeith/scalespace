<script setup>
    import { reactive, ref, watch, computed, provide, onBeforeMount, onMounted } from 'vue';
    import { onBeforeRouteUpdate, useRouter, useRoute } from 'vue-router';
    import { index } from '@/composables/useIndex';

    import FormIndex from '@/components/new/FormIndex.vue';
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
        convertDateTime,
        overrideRequiredPermissionsForView,
        additionalRequiredPermissionsForView,
        checkForPermissions,
    } = composableUseIndex;

    apiPath.value = '/api/users';
    routeName.value = 'users.index';
    routePrefixName.value = 'users';

    const route = useRoute();

    const action        = ref('View');
    const moduleName    = ref('Management');
    const singularName  = ref('User');
    const pluralName    = ref('Users');
    const title         = ref('Users');
    const dataAttribute = ref('users');

    const checkForCustomPermissions = ref(false);
    const showAssignRolesForUsersPermission = ref(false);
    const requiredPermissionsForAssignRolesForUsers = ref([
        'full-access-and-permissions',
        'assign-roles-users'
    ]);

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
    provide('moduleName', moduleName);
    provide('singularName', singularName);
    provide('pluralName', pluralName);
    provide('title', title);
    provide('dataAttribute', dataAttribute);
    provide('columnNames', columnNames);
    provide('fieldNames', fieldNames);
    provide('getData', getData);
    provide('data', data);
    provide('overrideRequiredPermissionsForView', overrideRequiredPermissionsForView);
    provide('additionalRequiredPermissionsForView', additionalRequiredPermissionsForView);
    provide('checkForPermissions', checkForPermissions);

    provide('checkForCustomPermissions', checkForCustomPermissions);
    provide('showAssignRolesForUsersPermission', showAssignRolesForUsersPermission);
    provide('requiredPermissionsForAssignRolesForUsers', requiredPermissionsForAssignRolesForUsers);

    onBeforeMount(() => {
        if (checkForCustomPermissions.value) {
            const requiredPermissions = (Array.isArray(requiredPermissionsForAssignRolesForUsers)) ? requiredPermissionsForAssignRolesForUsers : [requiredPermissionsForAssignRolesForUsers];

            const hasPermission = requiredPermissions.some(permission => userPermissions.value.includes(permission));

            if (! hasPermission) {
                showAssignRolesForUsersPermission.value = false;
            }
        }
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
</script>

<template>
    <FormIndex>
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

            <Pagination />
        </section>
    </FormIndex>
</template>
