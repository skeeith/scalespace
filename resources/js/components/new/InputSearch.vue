<script setup>
    import { ref, computed, watch, onMounted, onBeforeUnmount } from 'vue';
    import axios from 'axios';
    import _ from 'lodash';

    const props = defineProps({
        modelValue: {
            type: [String, Number, Object, null],
            default: null,
        },
        apiPath: {
            type: String,
            required: true,
        },
        placeholder: {
            type: String,
            default: 'Type to search...',
        },
        displayAttribute: {
            type: [String, Array],
            default: 'name',
        },
        selectedAttributeToSearch: {
            type: String,
            default: 'name',
        },
        dataSelector: {
            type: String,
            default: 'data',
        },
        queryParams: {
            type: Object,
            default: () => ({}),
        },
        fieldToUpdate: {
            type: String,
            default: '',
        },
        targetObject: {
            type: Object,
            default: null,
        },
        syncTarget: {
            type: Object,
            default: null,
        },
        selectedFieldToUseForUpdate: {
            type: String,
            default: 'id',
        },
        clearedValue: {
            type: [String, Number, Boolean, Object, null],
            default: '',
        },
        label: {
            type: String,
            default: '',
        },
        required: {
            type: Boolean,
            default: false,
        },
        error: {
            type: String,
            default: '',
        },
        itemKey: {
            type: String,
            default: 'id',
        },
        debounceMs: {
            type: Number,
            default: 300,
        },
        minChars: {
            type: Number,
            default: 0,
        },
        initialDisplayText: {
            type: String,
            default: '',
        },
        updateOnNavigate: {
            type: Boolean,
            default: false,
        },
    });

    const emit = defineEmits(['update:modelValue', 'update:field', 'select', 'clear']);

    const containerRef = ref(null);
    const listRef = ref(null);
    const inputId = `async-search-${Math.random().toString(36).slice(2, 9)}`;

    const searchQuery = ref(props.initialDisplayText);
    const items = ref([]);
    const showDropdown = ref(false);
    const highlightedIndex = ref(0);
    const isLoading = ref(false);
    const hasSearched = ref(false);
    const selectedItem = ref(null);

    let abortController = null;
    let suppressSearchOnUpdate = false;
    let lastSerializedQueryParams = JSON.stringify(props.queryParams ?? {});
    let lastSearchAttr = props.selectedAttributeToSearch;

    const hasClearableValue = computed(() => {
        const hasText = String(searchQuery.value ?? '').length > 0;
        const hasSelected = selectedItem.value !== null;
        return hasText || hasSelected;
    });

    function resolvePath(obj, path) {
        if (!obj || !path) {
            return '';
        }
        return path.split('.').reduce((acc, key) => {
            if (acc != null) {
                return acc[key];
            }
            return undefined;
        }, obj) ?? '';
    }

    function setByPath(obj, path, value) {
        if (!obj || !path) {
            return false;
        }

        let normalizedPath = path;
        if (path.startsWith('fieldNames.') && !('fieldNames' in obj)) {
            normalizedPath = path.slice('fieldNames.'.length);
        }

        const keys = normalizedPath.split('.');
        let current = obj;

        for (let i = 0; i < keys.length - 1; i++) {
            const key = keys[i];
            if (current[key] == null || typeof current[key] !== 'object') {
                return false;
            }
            current = current[key];
        }

        const lastKey = keys[keys.length - 1];
        current[lastKey] = value;
        return true;
    }

    const primaryDisplayKey = computed(() => {
        if (Array.isArray(props.displayAttribute)) {
            return props.displayAttribute[0];
        }
        return props.displayAttribute;
    });

    const secondaryDisplayKeys = computed(() => {
        if (Array.isArray(props.displayAttribute)) {
            return props.displayAttribute.slice(1);
        }
        return [];
    });

    function getItemKey(item, index) {
        const resolvedKey = resolvePath(item, props.itemKey);
        if (resolvedKey) {
            return resolvedKey;
        }
        return index;
    }

    function getPrimaryText(item) {
        return resolvePath(item, primaryDisplayKey.value);
    }

    function getSelectedText(item) {
        const attrText = resolvePath(item, props.selectedAttributeToSearch);
        if (attrText) {
            return String(attrText);
        }
        return String(getPrimaryText(item));
    }

    function resetInternalState() {
        debouncedFetch.cancel();
        if (abortController) {
            abortController.abort();
        }

        searchQuery.value = '';
        selectedItem.value = null;
        items.value = [];
        hasSearched.value = false;
        highlightedIndex.value = 0;
        showDropdown.value = false;
    }

    function emitFieldUpdate(value) {
        let nextValue = value;
        if (value === undefined || value === null) {
            nextValue = props.clearedValue;
        }

        emit('update:modelValue', nextValue);

        if (props.fieldToUpdate && props.targetObject) {
            setByPath(props.targetObject, props.fieldToUpdate, nextValue);
        }

        if (props.fieldToUpdate && props.syncTarget) {
            setByPath(props.syncTarget, props.fieldToUpdate, nextValue);
        }

        if (props.fieldToUpdate) {
            emit('update:field', {
                field: props.fieldToUpdate,
                value: nextValue,
            });
        }
    }

    function clearSelection() {
        resetInternalState();
        emitFieldUpdate(props.clearedValue);
        emit('clear', {
            field: props.fieldToUpdate,
            value: props.clearedValue,
        });
    }

    async function fetchResults(term) {
        if (suppressSearchOnUpdate) {
            return;
        }

        if (term.trim().length < props.minChars) {
            items.value = [];
            hasSearched.value = false;
            return;
        }

        if (abortController) {
            abortController.abort();
        }
        abortController = new AbortController();

        isLoading.value = true;

        try {
            const http = window.axios ?? axios;
            const response = await http.get(props.apiPath, {
                params: {
                    ...props.queryParams,
                    [props.selectedAttributeToSearch]: term,
                },
                signal: abortController.signal,
            });

            let rawData = response.data;
            if (props.dataSelector) {
                rawData = resolvePath(response.data, props.dataSelector);
            }

            if (Array.isArray(rawData)) {
                items.value = rawData;
            } else {
                items.value = [];
            }

            highlightedIndex.value = 0;
            hasSearched.value = true;
        } catch (err) {
            if (!axios.isCancel(err) && err.name !== 'CanceledError') {
                items.value = [];
                hasSearched.value = true;
            }
        } finally {
            isLoading.value = false;
        }
    }

    const debouncedFetch = _.debounce((term) => {
        fetchResults(term);
    }, props.debounceMs);

    function handleFocus() {
        showDropdown.value = true;
        if (!hasSearched.value && searchQuery.value.trim().length >= props.minChars) {
            fetchResults(searchQuery.value);
        }
    }

    function handleInput() {
        if (suppressSearchOnUpdate) {
            return;
        }

        showDropdown.value = true;
        highlightedIndex.value = 0;

        if (selectedItem.value && searchQuery.value !== getSelectedText(selectedItem.value)) {
            selectedItem.value = null;
            emitFieldUpdate(props.clearedValue);
            emit('clear', {
                field: props.fieldToUpdate,
                value: props.clearedValue,
            });
        }

        debouncedFetch(searchQuery.value);
    }

    function applySelectionState(item, { closeDropdown = false } = {}) {
        if (!item) {
            return;
        }

        debouncedFetch.cancel();
        suppressSearchOnUpdate = true;

        try {
            selectedItem.value = item;
            searchQuery.value = getSelectedText(item);

            if (closeDropdown) {
                showDropdown.value = false;
            }

            let emittedValue = item;
            if (props.selectedFieldToUseForUpdate) {
                emittedValue = resolvePath(item, props.selectedFieldToUseForUpdate);
            }

            emitFieldUpdate(emittedValue);
            emit('select', {
                item,
                field: props.fieldToUpdate,
                value: emittedValue,
            });
        } finally {
            queueMicrotask(() => {
                suppressSearchOnUpdate = false;
            });
        }
    }

    function selectItem(item) {
        applySelectionState(item, { closeDropdown: true });
    }

    function scrollHighlightedIntoView() {
        const listEl = listRef.value;
        if (!listEl) {
            return;
        }

        const activeEl = listEl.querySelector('[aria-selected="true"]');
        if (activeEl) {
            activeEl.scrollIntoView({ block: 'nearest' });
        }
    }

    function handleKeydown(event) {
        if (event.key === 'ArrowDown' || event.key === 'ArrowUp') {
            event.preventDefault();
            debouncedFetch.cancel();

            if (!showDropdown.value) {
                showDropdown.value = true;
                return;
            }

            if (items.value.length > 0) {
                highlightedIndex.value = event.key === 'ArrowDown'
                    ? (highlightedIndex.value + 1) % items.value.length
                    : (highlightedIndex.value - 1 + items.value.length) % items.value.length;

                scrollHighlightedIntoView();

                if (props.updateOnNavigate) {
                    applySelectionState(items.value[highlightedIndex.value], { closeDropdown: false });
                }
            }
            return;
        }

        if (!showDropdown.value) {
            return;
        }

        switch (event.key) {
        case 'Enter':
            if (items.value.length > 0 && items.value[highlightedIndex.value]) {
                event.preventDefault();
                selectItem(items.value[highlightedIndex.value]);
            }
            break;

        case 'Escape':
            event.preventDefault();
            showDropdown.value = false;
            break;

        case 'Tab':
            showDropdown.value = false;
            break;
        }
    }

    function handleClickOutside(event) {
        if (containerRef.value && !containerRef.value.contains(event.target)) {
            showDropdown.value = false;
        }
    }

    watch(
        () => props.modelValue,
        (newVal) => {
            const isCleared =
                newVal === null ||
                newVal === undefined ||
                newVal === '' ||
                newVal === props.clearedValue;

            if (isCleared) {
                resetInternalState();
            } else if (selectedItem.value) {
                const selectedVal = props.selectedFieldToUseForUpdate
                    ? resolvePath(selectedItem.value, props.selectedFieldToUseForUpdate)
                    : selectedItem.value;

                if (selectedVal !== newVal) {
                    selectedItem.value = null;
                    searchQuery.value = '';
                }
            }
        }
    );

    watch(
        () => props.initialDisplayText,
        (newVal) => {
            if (newVal && !searchQuery.value) {
                searchQuery.value = newVal;
            }
        }
    );

    watch(
        [() => props.queryParams, () => props.selectedAttributeToSearch],
        ([nextParams, nextAttr]) => {
            const serializedParams = JSON.stringify(nextParams ?? {});
            const paramsChanged = serializedParams !== lastSerializedQueryParams;
            const attrChanged = nextAttr !== lastSearchAttr;

            lastSerializedQueryParams = serializedParams;
            lastSearchAttr = nextAttr;

            if (!paramsChanged && !attrChanged) {
                return;
            }

            hasSearched.value = false;
            if (showDropdown.value && !suppressSearchOnUpdate) {
                fetchResults(searchQuery.value);
            }
        },
        { deep: true }
    );

    onMounted(() => {
        document.addEventListener('pointerdown', handleClickOutside);
    });

    onBeforeUnmount(() => {
        document.removeEventListener('pointerdown', handleClickOutside);
        debouncedFetch.cancel();
        if (abortController) {
            abortController.abort();
        }
    });
</script>

<template>
    <div ref="containerRef" class="relative pt-1">
        <label v-if="label" :for="inputId" class="mb-1.5 block text-sm font-semibold text-slate-800 dark:text-slate-200">{{ label }} <span v-if="required" class="text-red-500">*</span></label>

        <div class="relative">
            <input :id="inputId" v-model="searchQuery" type="search" role="combobox" autocomplete="off" :placeholder="placeholder" :aria-expanded="showDropdown" aria-autocomplete="list" :aria-activedescendant="showDropdown && items[highlightedIndex] ? `${inputId}-option-${getItemKey(items[highlightedIndex], highlightedIndex)}` : undefined" :class="error ? 'border-red-500 focus:border-red-500 focus:ring-red-500/15' : 'border-slate-200 focus:border-blue-500 focus:ring-blue-500/10 dark:border-slate-700'" class="h-11 w-full rounded-xl border bg-slate-50 px-3.5 pr-9 text-base text-slate-900 outline-none transition placeholder:text-slate-400 focus:bg-white focus:ring-4 sm:text-sm dark:bg-slate-950 dark:text-white dark:placeholder:text-slate-500 dark:focus:bg-slate-950 [&::-webkit-search-cancel-button]:appearance-none" @focus="handleFocus" @input="handleInput" @keydown="handleKeydown" />

            <button v-if="!isLoading && hasClearableValue" type="button" aria-label="Clear selection" class="absolute inset-y-0 right-2.5 my-auto flex h-7 w-7 items-center justify-center rounded-lg text-slate-400 transition hover:bg-slate-200/70 hover:text-slate-700 dark:text-slate-500 dark:hover:bg-slate-800 dark:hover:text-slate-200" @click="clearSelection">
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M18 6L6 18M6 6l12 12" stroke-linecap="round" stroke-linejoin="round" /></svg>
            </button>

            <span v-if="isLoading" aria-hidden="true" class="pointer-events-none absolute inset-y-0 right-3 flex items-center">
                <span class="h-4 w-4 animate-spin rounded-full border-2 border-slate-300 border-t-blue-500 dark:border-slate-600 dark:border-t-blue-400" />
            </span>
        </div>

        <div v-if="showDropdown" ref="listRef" role="listbox" class="absolute z-20 mt-1.5 max-h-60 w-full overflow-y-auto overscroll-contain rounded-xl border border-slate-200 bg-white py-1 shadow-lg dark:border-slate-700 dark:bg-slate-900">
            <div v-if="isLoading && items.length === 0" class="px-3.5 py-3 text-sm text-slate-500 dark:text-slate-400">Searching...</div>

            <template v-else-if="items.length > 0">
                <button v-for="(item, index) in items" :id="`${inputId}-option-${getItemKey(item, index)}`" :key="getItemKey(item, index)" type="button" role="option" :aria-selected="index === highlightedIndex" :class="index === highlightedIndex ? 'bg-blue-50 text-blue-700 dark:bg-slate-800 dark:text-blue-300' : 'text-slate-700 hover:bg-blue-50 hover:text-blue-700 dark:text-slate-200 dark:hover:bg-slate-800 dark:hover:text-blue-300'" class="flex min-h-11 w-full items-center justify-between gap-2 px-3.5 py-2 text-left text-sm transition touch-manipulation" @pointerenter="highlightedIndex = index" @click="selectItem(item)">
                    <span class="truncate font-medium">{{ getPrimaryText(item) }}</span>

                    <div v-if="secondaryDisplayKeys.length" class="flex shrink-0 flex-wrap items-center gap-1.5">
                        <template v-for="attr in secondaryDisplayKeys" :key="attr">
                            <span v-if="resolvePath(item, attr) !== ''" class="rounded-md bg-slate-100 px-2 py-0.5 text-xs text-slate-500 dark:bg-slate-800 dark:text-slate-400">{{ resolvePath(item, attr) }}</span>
                        </template>
                    </div>
                </button>
            </template>

            <p v-else-if="hasSearched" class="px-3.5 py-3 text-sm text-slate-500 dark:text-slate-400">No matching results found.</p>
        </div>

        <p v-if="error" class="mt-1.5 text-xs font-medium text-red-600 dark:text-red-400">{{ error }}</p>
    </div>
</template>
