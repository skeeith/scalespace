<script setup>
    import { computed, reactive, ref, watch, provide } from 'vue';
    import { onBeforeRouteUpdate, useRouter, useRoute } from 'vue-router';
    import { useForm } from 'laravel-precognition-vue';

    import Header from '@/components/new/Header.vue';
    import InputSearch from '@/components/new/InputSearch.vue';

    const route = useRoute();

    const apiPath         = ref('/api/users');
    const routeName       = ref('users.index');
    const routePrefixName = ref('users');

    const moduleName    = ref('Management');
    const action        = ref('Create');
    const singularName  = ref('User');
    const pluralName    = ref('Users');
    const title         = ref('Create User');

    const locationOptions = [
        { value: 'warehouse', label: 'Warehouse' },
        { value: 'branch', label: 'Branch' },
        { value: 'all', label: 'All Location' },
    ];

    const branches = ref([]);
    const warehouses = ref([]);

    const fieldNames = reactive({
        userable_from_type: 'warehouse',
        userable_from_id: null,
        name: 'Darleen Cupang',
        email: 'testing@gmail.com',
        password: 'Abc1234567*',
        password_confirmation: 'Abc1234567*',
        security_pin: '123456',
        security_pin_confirmation: '123456',

        mobile_number: '',
        telephone_number: '',
        address: '',
        city: '',
        province: '',
        zip_code: '',
    });

    // function handleFieldUpdate({ field, value }) {
    //     if (field && field in fieldNames) {
    //         fieldNames[field] = value ?? '';
    //     }
    // }

    const form = useForm('post', '/api/users', { ...fieldNames });

    const submitting = ref(false);
    const serverErrors = reactive({});
    const locationSearch = ref('');
    const showDropdown = ref(false);
    const clientErrors = reactive({});

    const locationSourceList = computed(() =>
        form.location_type === 'warehouse' ? warehouses : branches
    );

    const filteredLocations = computed(() => {
        const q = locationSearch.value.trim().toLowerCase();
        if (!q) return locationSourceList.value;

        return locationSourceList.value.filter((item) => {
            const label = (item.name ?? item.label ?? '').toLowerCase();
            const code = (item.code ?? '').toLowerCase();
            return label.includes(q) || code.includes(q);
        });
    });

    function validateField(field) {
        if (!field) return;

        delete clientErrors[field];

        if (typeof form.validate === 'function') {
            form.validate(field);
        }
    }

    function handleFieldInput(field) {
        if (!field) return;

        if (clientErrors[field]) {
            delete clientErrors[field];
        }

        if (form.errors?.[field]) {
            form.forgetError?.(field);
        }
    }

    // Reset location selection & search whenever "From" radio changes
    watch(
        () => form.location_type,
        (newType) => {
            form.location_id = null;
            locationSearch.value = '';
            showDropdown.value = false;
            delete clientErrors.location_id;

            if (newType === 'all') {
                form.location_id = 'all';
            }
        },
        { immediate: true }
    );

    function selectLocation(item) {
        form.location_id = item.id;
        locationSearch.value = item.code ? `${item.name} (${item.code})` : item.name;
        showDropdown.value = false;
        delete clientErrors.location_id;
        validateField('location_id');
    }

    function handleLocationInput() {
        form.location_id = null;
        showDropdown.value = true;
        handleFieldInput('location_id');
    }

    function firstMessage(err) {
        if (!err) return '';
        if (Array.isArray(err)) return err[0] ?? '';
        if (typeof err === 'string') return err;
        return '';
    }

    function getError(field) {
        return (
            firstMessage(form.errors?.[field]) ||
            firstMessage(serverErrors?.[field]) ||
            firstMessage(clientErrors?.[field]) ||
            ''
        );
    }

    function validateForm() {
        Object.keys(clientErrors).forEach((key) => delete clientErrors[key]);

        if (requiresLocationSearch.value && !form.location_id) {
            clientErrors.location_id = `Please select a ${form.location_type}.`;
        }
        if (!form.name.trim()) {
            clientErrors.name = 'Name is required.';
        }
        if (!form.email.trim()) {
            clientErrors.email = 'Email address is required.';
        } else if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(form.email.trim())) {
            clientErrors.email = 'Please enter a valid email address.';
        }
        if (!form.password) {
            clientErrors.password = 'Password is required.';
        } else if (form.password.length < 8) {
            clientErrors.password = 'Password must be at least 8 characters.';
        }
        if (!form.password_confirmation) {
            clientErrors.password_confirmation = 'Please confirm your password.';
        } else if (form.password !== form.password_confirmation) {
            clientErrors.password_confirmation = 'Passwords do not match.';
        }
        if (!form.security_pin.trim()) {
            clientErrors.security_pin = 'Security PIN is required.';
        } else if (!/^\d{4,6}$/.test(form.security_pin.trim())) {
            clientErrors.security_pin = 'Security PIN must be 4 to 6 digits.';
        }
        if (!form.security_pin_confirmation.trim()) {
            clientErrors.security_pin_confirmation = 'Please confirm your security PIN.';
        } else if (form.security_pin !== form.security_pin_confirmation) {
            clientErrors.security_pin_confirmation = 'Security PINs do not match.';
        }

        return Object.keys(clientErrors).length === 0;
    }

    function handleSubmit() {
        if (!validateForm()) return;

        emit('submit', {
            ...form,
            location_id: form.location_type === 'all' ? null : form.location_id,
        });
    }

    const highlightedIndex = ref(0);

    // Reset highlight whenever filtered results or location type change
    watch([filteredLocations, () => form.location_type], () => {
        highlightedIndex.value = filteredLocations.value.length > 0 ? 0 : -1;
    });

    function handleLocationKeydown(event) {
        const list = filteredLocations.value;

        if (event.key === 'ArrowDown') {
            event.preventDefault();
            if (!showDropdown.value) {
                showDropdown.value = true;
            }
            if (list.length > 0) {
                highlightedIndex.value = (highlightedIndex.value + 1) % list.length;
            }
        } else if (event.key === 'ArrowUp') {
            event.preventDefault();
            if (!showDropdown.value) {
                showDropdown.value = true;
            }
            if (list.length > 0) {
                highlightedIndex.value =
                (highlightedIndex.value - 1 + list.length) % list.length;
            }
        } else if (event.key === 'Enter' && showDropdown.value && list.length > 0) {
            event.preventDefault();
            const chosen = list[highlightedIndex.value] ?? list[0];
            if (chosen) {
                selectLocation(chosen);
            }
        } else if (event.key === 'Escape') {
            showDropdown.value = false;
        }
    }

    const submit = () => form.submit()
    .then(response => {
        form.reset();

        alert('User created.');
    })
    .catch(error => {
        alert('An error occurred.');
    });

    provide('routeName', routeName);
    provide('routePrefixName', routePrefixName);

    provide('moduleName', moduleName);
    provide('singularName', singularName);
    provide('pluralName', pluralName);
    provide('title', title);

    watch(
        fieldNames,
        (updated) => {
            Object.keys(updated).forEach((key) => {
                if (key in form) {
                    form[key] = updated[key];
                }
            });
        },
        { deep: true }
    );

    const MODEL_MAP = {
        warehouse: 'App\\Models\\Warehouse',
        branch: 'App\\Models\\Branch',
        all: null,
    };

    const selectedLocationMode = ref('warehouse');

    function syncUserableFromType(mode) {
        const modelClass = MODEL_MAP[mode] ?? null;
        fieldNames.userable_from_type = modelClass;
        form.userable_from_type = modelClass;
    }

    syncUserableFromType(selectedLocationMode.value);

    const requiresLocationSearch = computed(
        () => selectedLocationMode.value === 'warehouse' || selectedLocationMode.value === 'branch'
    );

    const locationSearchConfig = computed(() => {
        if (selectedLocationMode.value === 'warehouse') {
            return {
                label: 'Search Warehouse',
                placeholder: 'Type to search warehouse..',
                apiPath: '/api/warehouses/search',
                dataSelector: 'warehouses',
                errorKey: 'userable_from_id',
            };
        }

        return {
            label: 'Search Branch',
            placeholder: 'Type to search branch..',
            apiPath: '/api/branches/search',
            dataSelector: 'branches',
            errorKey: 'userable_from_id',
        };
    });

    function handleFromTypeChange() {
        syncUserableFromType(selectedLocationMode.value);

        fieldNames.userable_from_id = null;
        form.userable_from_id = null;

        delete clientErrors.userable_from_id;
        form.forgetError?.('userable_from_id');

        validateField('userable_from_type');
    }
</script>

<template>
    <main class="w-full px-4 py-5 sm:px-6 sm:py-6 lg:px-7 lg:py-7">
        <div class="mx-auto w-full max-w-[1800px] space-y-5 lg:space-y-6">
            <Header />

            <form @submit.prevent="submit" class="space-y-6 rounded-2xl border border-slate-200 bg-white p-4 shadow-sm sm:p-6 dark:border-slate-800 dark:bg-slate-900">
                <!-- Required Section -->
                <div class="space-y-5">
                    <div class="border-b border-slate-200 pb-3 dark:border-slate-800">
                        <h2 class="text-base font-bold text-slate-900 dark:text-white">Account & Assignment Details</h2>
                        <p class="mt-0.5 text-xs text-slate-500 dark:text-slate-400">Fields marked with <span class="font-semibold text-red-500">*</span> are required.</p>
                    </div>

                    <!-- "From" Radio Group -->
                    <div class="space-y-2.5">
                        <fieldset>
                            <legend class="block text-sm font-semibold text-slate-800 dark:text-slate-200">
                                From <span class="text-red-500">*</span>
                            </legend>
                            <div class="mt-2 grid grid-cols-1 gap-2.5 sm:grid-cols-3">
                                <label v-for="option in locationOptions" :key="option.value" :class="selectedLocationMode === option.value ? 'border-blue-600 bg-blue-50/70 text-blue-900 ring-2 ring-blue-600/20 dark:border-blue-500 dark:bg-blue-950/40 dark:text-blue-200' : 'border-slate-200 bg-slate-50 text-slate-700 hover:border-slate-300 hover:bg-white dark:border-slate-700 dark:bg-slate-950 dark:text-slate-300 dark:hover:border-slate-600'" class="flex min-h-11 cursor-pointer select-none items-center gap-3 rounded-xl border px-3.5 py-2.5 text-sm font-medium transition touch-manipulation">
                                    <input v-model="selectedLocationMode" @change="handleFromTypeChange" type="radio" name="from_location_mode" :value="option.value" class="h-4 w-4 accent-blue-600" />
                                    <span>{{ option.label }}</span>
                                </label>
                            </div>
                            <p v-if="getError('userable_from_type')" class="mt-1.5 text-xs font-medium text-red-600 dark:text-red-400">{{ getError('userable_from_type') }}</p>
                        </fieldset>

                        <InputSearch v-if="requiresLocationSearch" :key="selectedLocationMode" v-model="fieldNames.userable_from_id" :target-object="fieldNames" :sync-target="form" field-to-update="userable_from_id" selected-field-to-use-for-update="id" :cleared-value="null" :label="locationSearchConfig.label" :required="true" :api-path="locationSearchConfig.apiPath" :placeholder="locationSearchConfig.placeholder" :display-attribute="['name', 'code']" selected-attribute-to-search="name" :data-selector="locationSearchConfig.dataSelector" :query-params="{ active: 1 }" :error="getError(locationSearchConfig.errorKey)" @update:field="({ field }) => validateField(field)" />
                        </div>

                        <!-- Name & Email -->
                        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                            <div>
                                <label for="name" class="mb-1.5 block text-sm font-semibold text-slate-800 dark:text-slate-200">
                                    Name <span class="text-red-500">*</span>
                                </label>
                                <input id="name" v-model="form.name" @input="handleFieldInput('name')" @blur="validateField('name')" type="text" autocomplete="name" placeholder="Enter full name" :class="getError('name') ? 'border-red-500 focus:border-red-500 focus:ring-red-500/15' : 'border-slate-200 focus:border-blue-500 focus:ring-blue-500/10 dark:border-slate-700'" class="h-11 w-full rounded-xl border bg-slate-50 px-3.5 text-base text-slate-900 outline-none transition placeholder:text-slate-400 focus:bg-white focus:ring-4 sm:text-sm dark:bg-slate-950 dark:text-white dark:placeholder:text-slate-500 dark:focus:bg-slate-950" />
                                <p v-if="getError('name')" class="mt-1.5 text-xs font-medium text-red-600 dark:text-red-400">{{ getError('name') }}</p>
                            </div>

                            <div>
                                <label for="email" class="mb-1.5 block text-sm font-semibold text-slate-800 dark:text-slate-200">
                                    Email Address <span class="text-red-500">*</span>
                                </label>
                                <input id="email" v-model="form.email" @input="handleFieldInput('email')" @blur="validateField('email')" type="email" autocomplete="email" inputmode="email" placeholder="name@example.com" :class="getError('email') ? 'border-red-500 focus:border-red-500 focus:ring-red-500/15' : 'border-slate-200 focus:border-blue-500 focus:ring-blue-500/10 dark:border-slate-700'" class="h-11 w-full rounded-xl border bg-slate-50 px-3.5 text-base text-slate-900 outline-none transition placeholder:text-slate-400 focus:bg-white focus:ring-4 sm:text-sm dark:bg-slate-950 dark:text-white dark:placeholder:text-slate-500 dark:focus:bg-slate-950" />
                                <p v-if="getError('email')" class="mt-1.5 text-xs font-medium text-red-600 dark:text-red-400">{{ getError('email') }}</p>
                            </div>
                        </div>

                        <!-- Password & Password Confirmation -->
                        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                            <div>
                                <label for="password" class="mb-1.5 block text-sm font-semibold text-slate-800 dark:text-slate-200">
                                    Password <span class="text-red-500">*</span>
                                </label>
                                <input id="password" v-model="form.password" @input="handleFieldInput('password')" @blur="validateField('password')" type="password" autocomplete="new-password" placeholder="Enter password" :class="getError('password') ? 'border-red-500 focus:border-red-500 focus:ring-red-500/15' : 'border-slate-200 focus:border-blue-500 focus:ring-blue-500/10 dark:border-slate-700'" class="h-11 w-full rounded-xl border bg-slate-50 px-3.5 text-base text-slate-900 outline-none transition placeholder:text-slate-400 focus:bg-white focus:ring-4 sm:text-sm dark:bg-slate-950 dark:text-white dark:placeholder:text-slate-500 dark:focus:bg-slate-950" />
                                <p v-if="getError('password')" class="mt-1.5 text-xs font-medium text-red-600 dark:text-red-400">{{ getError('password') }}</p>
                            </div>

                            <div>
                                <label for="password_confirmation" class="mb-1.5 block text-sm font-semibold text-slate-800 dark:text-slate-200">
                                    Password Confirmation <span class="text-red-500">*</span>
                                </label>
                                <input id="password_confirmation" v-model="form.password_confirmation" @input="handleFieldInput('password_confirmation')" @blur="validateField('password_confirmation')" type="password" autocomplete="new-password" placeholder="Re-enter password" :class="getError('password_confirmation') ? 'border-red-500 focus:border-red-500 focus:ring-red-500/15' : 'border-slate-200 focus:border-blue-500 focus:ring-blue-500/10 dark:border-slate-700'" class="h-11 w-full rounded-xl border bg-slate-50 px-3.5 text-base text-slate-900 outline-none transition placeholder:text-slate-400 focus:bg-white focus:ring-4 sm:text-sm dark:bg-slate-950 dark:text-white dark:placeholder:text-slate-500 dark:focus:bg-slate-950" />
                                <p v-if="getError('password_confirmation')" class="mt-1.5 text-xs font-medium text-red-600 dark:text-red-400">{{ getError('password_confirmation') }}</p>
                            </div>
                        </div>

                        <!-- Security Pin & Security Pin Confirmation -->
                        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                            <div>
                                <label for="security_pin" class="mb-1.5 block text-sm font-semibold text-slate-800 dark:text-slate-200">
                                    Security Pin <span class="text-red-500">*</span>
                                </label>
                                <input id="security_pin" v-model="form.security_pin" @input="handleFieldInput('security_pin')" @blur="validateField('security_pin')" type="password" inputmode="numeric" autocomplete="off" maxlength="6" placeholder="Enter security PIN" :class="getError('security_pin') ? 'border-red-500 focus:border-red-500 focus:ring-red-500/15' : 'border-slate-200 focus:border-blue-500 focus:ring-blue-500/10 dark:border-slate-700'" class="h-11 w-full rounded-xl border bg-slate-50 px-3.5 text-base text-slate-900 outline-none transition placeholder:text-slate-400 focus:bg-white focus:ring-4 sm:text-sm dark:bg-slate-950 dark:text-white dark:placeholder:text-slate-500 dark:focus:bg-slate-950" />
                                <p v-if="getError('security_pin')" class="mt-1.5 text-xs font-medium text-red-600 dark:text-red-400">{{ getError('security_pin') }}</p>
                            </div>

                            <div>
                                <label for="security_pin_confirmation" class="mb-1.5 block text-sm font-semibold text-slate-800 dark:text-slate-200">
                                    Security Pin Confirmation <span class="text-red-500">*</span>
                                </label>
                                <input id="security_pin_confirmation" v-model="form.security_pin_confirmation" @input="handleFieldInput('security_pin_confirmation')" @blur="validateField('security_pin_confirmation')" type="password" inputmode="numeric" autocomplete="off" maxlength="6" placeholder="Re-enter security PIN" :class="getError('security_pin_confirmation') ? 'border-red-500 focus:border-red-500 focus:ring-red-500/15' : 'border-slate-200 focus:border-blue-500 focus:ring-blue-500/10 dark:border-slate-700'" class="h-11 w-full rounded-xl border bg-slate-50 px-3.5 text-base text-slate-900 outline-none transition placeholder:text-slate-400 focus:bg-white focus:ring-4 sm:text-sm dark:bg-slate-950 dark:text-white dark:placeholder:text-slate-500 dark:focus:bg-slate-950" />
                                <p v-if="getError('security_pin_confirmation')" class="mt-1.5 text-xs font-medium text-red-600 dark:text-red-400">{{ getError('security_pin_confirmation') }}</p>
                            </div>
                        </div>
                    </div>

                    <!-- Optional Section -->
                    <div class="space-y-4">
                        <div class="border-b border-slate-200 pb-3 dark:border-slate-800">
                            <h2 class="text-base font-bold text-slate-900 dark:text-white">Contact & Address Details</h2>
                            <p class="mt-0.5 text-xs text-slate-500 dark:text-slate-400">All fields in this section are optional.</p>
                        </div>

                        <!-- Mobile Number & Telephone Number -->
                        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                            <div>
                                <label for="mobile_number" class="mb-1.5 block text-sm font-semibold text-slate-800 dark:text-slate-200">
                                    Mobile Number
                                </label>
                                <input id="mobile_number" v-model="form.mobile_number" @input="handleFieldInput('mobile_number')" @blur="validateField('mobile_number')" type="tel" inputmode="tel" autocomplete="tel" placeholder="e.g. +63 917 123 4567" class="h-11 w-full rounded-xl border border-slate-200 bg-slate-50 px-3.5 text-base text-slate-900 outline-none transition placeholder:text-slate-400 focus:border-blue-500 focus:bg-white focus:ring-4 focus:ring-blue-500/10 sm:text-sm dark:border-slate-700 dark:bg-slate-950 dark:text-white dark:placeholder:text-slate-500 dark:focus:bg-slate-950" />
                                <p v-if="getError('mobile_number')" class="mt-1.5 text-xs font-medium text-red-600 dark:text-red-400">{{ getError('mobile_number') }}</p>
                            </div>

                            <div>
                                <label for="telephone_number" class="mb-1.5 block text-sm font-semibold text-slate-800 dark:text-slate-200">
                                    Telephone Number
                                </label>
                                <input id="telephone_number" v-model="form.telephone_number" @input="handleFieldInput('telephone_number')" @blur="validateField('telephone_number')" type="tel" inputmode="tel" autocomplete="tel" placeholder="e.g. (034) 123-4567" class="h-11 w-full rounded-xl border border-slate-200 bg-slate-50 px-3.5 text-base text-slate-900 outline-none transition placeholder:text-slate-400 focus:border-blue-500 focus:bg-white focus:ring-4 focus:ring-blue-500/10 sm:text-sm dark:border-slate-700 dark:bg-slate-950 dark:text-white dark:placeholder:text-slate-500 dark:focus:bg-slate-950" />
                                <p v-if="getError('telephone_number')" class="mt-1.5 text-xs font-medium text-red-600 dark:text-red-400">{{ getError('telephone_number') }}</p>
                            </div>
                        </div>

                        <!-- Address -->
                        <div>
                            <label for="address" class="mb-1.5 block text-sm font-semibold text-slate-800 dark:text-slate-200">
                                Address
                            </label>
                            <textarea id="address" v-model="form.address" @input="handleFieldInput('address')" @blur="validateField('address')" rows="3" autocomplete="street-address" placeholder="Street, building, or subdivision" class="min-h-24 w-full resize-y rounded-xl border border-slate-200 bg-slate-50 px-3.5 py-2.5 text-base text-slate-900 outline-none transition placeholder:text-slate-400 focus:border-blue-500 focus:bg-white focus:ring-4 focus:ring-blue-500/10 sm:text-sm dark:border-slate-700 dark:bg-slate-950 dark:text-white dark:placeholder:text-slate-500 dark:focus:bg-slate-950"></textarea>
                            <p v-if="getError('address')" class="mt-1.5 text-xs font-medium text-red-600 dark:text-red-400">{{ getError('address') }}</p>
                        </div>

                        <!-- City, Province & Zip Code -->
                        <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
                            <div>
                                <label for="city" class="mb-1.5 block text-sm font-semibold text-slate-800 dark:text-slate-200">
                                    City
                                </label>
                                <input id="city" v-model="form.city" @input="handleFieldInput('city')" @blur="validateField('city')" type="text" autocomplete="address-level2" placeholder="City / Municipality" class="h-11 w-full rounded-xl border border-slate-200 bg-slate-50 px-3.5 text-base text-slate-900 outline-none transition placeholder:text-slate-400 focus:border-blue-500 focus:bg-white focus:ring-4 focus:ring-blue-500/10 sm:text-sm dark:border-slate-700 dark:bg-slate-950 dark:text-white dark:placeholder:text-slate-500 dark:focus:bg-slate-950" />
                                <p v-if="getError('city')" class="mt-1.5 text-xs font-medium text-red-600 dark:text-red-400">{{ getError('city') }}</p>
                            </div>

                            <div>
                                <label for="province" class="mb-1.5 block text-sm font-semibold text-slate-800 dark:text-slate-200">
                                    Province
                                </label>
                                <input id="province" v-model="form.province" @input="handleFieldInput('province')" @blur="validateField('province')" type="text" autocomplete="address-level1" placeholder="Province / State" class="h-11 w-full rounded-xl border border-slate-200 bg-slate-50 px-3.5 text-base text-slate-900 outline-none transition placeholder:text-slate-400 focus:border-blue-500 focus:bg-white focus:ring-4 focus:ring-blue-500/10 sm:text-sm dark:border-slate-700 dark:bg-slate-950 dark:text-white dark:placeholder:text-slate-500 dark:focus:bg-slate-950" />
                                <p v-if="getError('province')" class="mt-1.5 text-xs font-medium text-red-600 dark:text-red-400">{{ getError('province') }}</p>
                            </div>

                            <div>
                                <label for="zip_code" class="mb-1.5 block text-sm font-semibold text-slate-800 dark:text-slate-200">
                                    Zip Code
                                </label>
                                <input id="zip_code" v-model="form.zip_code" @input="handleFieldInput('zip_code')" @blur="validateField('zip_code')" type="text" inputmode="numeric" autocomplete="postal-code" placeholder="Zip / Postal code" class="h-11 w-full rounded-xl border border-slate-200 bg-slate-50 px-3.5 text-base text-slate-900 outline-none transition placeholder:text-slate-400 focus:border-blue-500 focus:bg-white focus:ring-4 focus:ring-blue-500/10 sm:text-sm dark:border-slate-700 dark:bg-slate-950 dark:text-white dark:placeholder:text-slate-500 dark:focus:bg-slate-950" />
                                <p v-if="getError('zip_code')" class="mt-1.5 text-xs font-medium text-red-600 dark:text-red-400">{{ getError('zip_code') }}</p>
                            </div>
                        </div>
                    </div>

                    <!-- Form Actions -->
                    <div class="flex flex-col-reverse gap-2.5 border-t border-slate-200 pt-4 sm:flex-row sm:justify-end dark:border-slate-800">
                        <button type="button" @click="$router.back()" class="inline-flex min-h-11 w-full select-none items-center justify-center gap-2 rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-slate-50 active:scale-[0.99] focus:outline-none focus-visible:ring-4 focus-visible:ring-blue-500/10 sm:w-auto touch-manipulation dark:border-slate-700 dark:bg-slate-900 dark:text-slate-300 dark:hover:bg-slate-800">
                            <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M19 12H5M12 19l-7-7 7-7" stroke-linecap="round" stroke-linejoin="round" /></svg>
                            <span>Back</span>
                        </button>
                        <button type="submit" :disabled="form.processing" class="inline-flex min-h-11 w-full select-none items-center justify-center gap-2 rounded-xl bg-blue-600 px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-700 active:scale-[0.99] focus:outline-none focus-visible:ring-4 focus-visible:ring-blue-500/30 disabled:cursor-not-allowed disabled:opacity-60 sm:w-auto touch-manipulation">
                            <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M12 5v14M5 12h14" stroke-linecap="round" stroke-linejoin="round" /></svg>
                            <span>{{ form.processing ? 'Saving...' : 'Create User' }}</span>
                        </button>
                    </div>
                </form>
            </div>
        </main>
    </template>
