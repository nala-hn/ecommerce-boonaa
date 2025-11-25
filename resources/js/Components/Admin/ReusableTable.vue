<script setup>
import { defineProps, defineEmits, computed } from 'vue';
import { Link } from '@inertiajs/vue3';

const props = defineProps({
    items: {
        type: Object,
        required: true,
    },
    columns: {
        type: Array,
        required: true,
    },
    actions: {
        type: Array,
        default: () => ['edit', 'delete'],
    },
    editAction: {
        type: Function,
        default: () => {},
    },
    deleteAction: {
        type: Function,
        default: () => {},
    },
});

const emit = defineEmits(['edit', 'delete']);

const data = computed(() => props.items.data);
const links = computed(() => props.items.links);

const isActionAvailable = (action) => {
    return props.actions.includes(action);
};

const handleEdit = (item) => {
    emit('edit', item);
};

const handleDelete = (item) => {
    emit('delete', item);
};

const getNestedProperty = (obj, path) => {
    return path.split('.').reduce((acc, part) => acc && acc[part], obj);
};
</script>

<template>
    <div class="bg-white shadow-md rounded-lg p-4">
        <div class="overflow-x-auto">
            <table class="w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider whitespace-nowrap">
                            No.
                        </th>
                        <th v-for="column in columns" :key="column.key" scope="col"
                            class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider whitespace-nowrap">
                            {{ column.label }}
                        </th>
                        <th v-if="actions.length > 0" scope="col" class="relative px-6 py-3 whitespace-nowrap">
                            <span class="sr-only">Aksi</span>
                        </th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    <tr v-for="(item, index) in data" :key="item.id">
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm text-gray-900">{{ (items.from || 0) + index }}</div>
                        </td>
                        <td v-for="column in columns" :key="column.key" class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm text-gray-900">
                                <slot :name="`cell(${column.key})`" :item="item">
                                    {{ getNestedProperty(item, column.key) }}
                                </slot>
                            </div>
                        </td>
                        <td v-if="actions.length > 0" class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                            <slot name="actions" :item="item">
                                <button v-if="isActionAvailable('edit')" @click="handleEdit(item)"
                                    class="text-indigo-600 hover:text-indigo-900 mr-3">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20"
                                        fill="currentColor">
                                        <path
                                            d="M17.414 2.586a2 2 0 00-2.828 0L7 10.172V13h2.828l7.586-7.586a2 2 0 000-2.828z" />
                                        <path fill-rule="evenodd"
                                            d="M2 6a2 2 0 012-2h4a1 1 0 010 2H4v10h10v-4a1 1 0 112 0v4a2 2 0 01-2 2H4a2 2 0 01-2-2V6z"
                                            clip-rule="evenodd" />
                                    </svg>
                                </button>
                                <button v-if="isActionAvailable('delete')" @click="handleDelete(item)"
                                    class="text-red-600 hover:text-red-900">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20"
                                        fill="currentColor">
                                        <path fill-rule="evenodd"
                                            d="M9 2a1 1 0 00-.894.553L7.382 4H4a1 1 0 000 2v10a2 2 0 002 2h8a2 2 0 002-2V6a1 1 0 100-2h-3.382l-.724-1.447A1 1 0 0011 2H9zM7 8a1 1 0 012 0v6a1 1 0 11-2 0V8zm4 0a1 1 0 012 0v6a1 1 0 11-2 0V8z"
                                            clip-rule="evenodd" />
                                    </svg>
                                </button>
                            </slot>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
        <div v-if="links && links.length > 3" class="mt-4 flex justify-center">
            <nav class="relative z-0 inline-flex rounded-md shadow-sm -space-x-px" aria-label="Pagination">
                <template v-for="(link, index) in links" :key="index">
                    <component :is="link.url ? Link : 'div'" :href="link.url"
                        :class="['relative inline-flex items-center px-4 py-2 border text-sm font-medium', { 'bg-indigo-50 border-[#F3C0D0] text-indigo-600': link.active, 'bg-white border-gray-300 text-gray-500 hover:bg-gray-50': !link.active && link.url, 'bg-gray-100 border-gray-300 text-gray-400 cursor-not-allowed': !link.url }]"
                        v-html="link.label">
                    </component>
                </template>
            </nav>
        </div>
    </div>
</template>