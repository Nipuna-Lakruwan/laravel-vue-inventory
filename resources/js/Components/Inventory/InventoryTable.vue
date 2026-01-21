<script setup>
import { Link } from '@inertiajs/vue3';

/**
 * Component for displaying inventory items in a table
 * Implements selection, color-coding, and action buttons
 */
const props = defineProps({
    items: {
        type: Array,
        required: true
    },
    selectedItems: {
        type: Object,
        required: true
    }
});

const emit = defineEmits([
    'toggle-selection',
    'add-stock',
    'deduct-stock'
]);

const isItemSelected = (itemId) => {
    return props.selectedItems.hasOwnProperty(itemId);
};
</script>

<template>
    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
        <table class="w-full text-left border-collapse">
            <thead class="bg-gray-50 border-b">
                <tr>
                    <th class="p-4 w-12">
                        <input 
                            type="checkbox" 
                            class="rounded" 
                            disabled 
                            title="Select all for bulk operations"
                        >
                    </th>
                    <th class="p-4 text-gray-500 text-sm font-bold uppercase">Item</th>
                    <th class="p-4 text-gray-500 text-sm font-bold uppercase">Current Stock</th>
                    <th class="p-4 text-gray-500 text-sm font-bold uppercase text-right">Actions</th>
                </tr>
            </thead>
            <tbody>
                <tr 
                    v-for="item in items" 
                    :key="item.id" 
                    class="border-b hover:bg-gray-50" 
                    :class="{ 'bg-blue-50': isItemSelected(item.id) }"
                >
                    <td class="p-4">
                        <input 
                            type="checkbox" 
                            :checked="isItemSelected(item.id)" 
                            @change="emit('toggle-selection', item.id)" 
                            class="rounded"
                        >
                    </td>
                    
                    <td class="p-4 font-medium text-gray-900">
                        {{ item.name }}
                    </td>
                    
                    <td class="p-4">
                        <span 
                            class="text-lg font-bold" 
                            :class="item.quantity < 5 ? 'text-red-600' : 'text-green-600'"
                        >
                            {{ item.quantity }}
                        </span>
                        <span class="text-gray-400 text-sm ml-1">{{ item.unit }}</span>
                    </td>
                    
                    <td class="p-4 text-right space-x-2">
                        <button 
                            @click="emit('add-stock', item)" 
                            class="bg-green-100 text-green-700 px-3 py-1 rounded hover:bg-green-200 text-sm font-bold"
                        >
                            + Add
                        </button>
                        <button 
                            @click="emit('deduct-stock', item)" 
                            class="bg-red-100 text-red-700 px-3 py-1 rounded hover:bg-red-200 text-sm font-bold"
                        >
                            - Deduct
                        </button>
                        <Link 
                            :href="route('items.history', item.id)" 
                            class="bg-gray-100 text-gray-600 px-3 py-1 rounded hover:bg-gray-200 text-sm font-bold inline-block"
                        >
                            History
                        </Link>
                    </td>
                </tr>
                
                <tr v-if="items.length === 0">
                    <td colspan="4" class="p-8 text-center text-gray-500">
                        No items found. Add your first item above!
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</template>
