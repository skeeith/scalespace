<script setup>
    import { inject, onBeforeMount, onMounted } from 'vue';
    import { onBeforeRouteUpdate, useRouter, useRoute } from 'vue-router';

    const router = useRouter();
    const route = useRoute();

    // Provide for all child components
    const routeName       = inject('routeName');
    const routePrefixName = inject('routePrefixName');
    const title           = inject('title');
    const columnNames     = inject('columnNames');
    const fieldNames      = inject('fieldNames');
    const getData         = inject('getData');
    const data            = inject('data');
    const dataAttribute   = inject('dataAttribute');
    const singularName    = inject('singularName');
    const pluralName      = inject('pluralName');

    const overrideRequiredPermissionsForView   = inject('overrideRequiredPermissionsForView');
    const additionalRequiredPermissionsForView = inject('additionalRequiredPermissionsForView');
    const checkForPermissions                  = inject('checkForPermissions');
    const checkForCustomPermissions            = inject('checkForCustomPermissions');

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
</script>

<template>
    <main class="w-full px-4 py-5 sm:px-6 sm:py-6 lg:px-7 lg:py-7">
        <div class="mx-auto w-full max-w-[1800px] space-y-5 lg:space-y-6">
            <slot>
                <p class="text-slate-500">No content provided.</p>
            </slot>
        </div>
    </main>
</template>
