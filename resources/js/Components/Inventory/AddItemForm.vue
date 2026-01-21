<script setup>
import { useForm } from '@inertiajs/vue3';

/**
 * Component for adding a single inventory item
 * Implements form validation and submission logic
 */
const emit = defineEmits(['bulk-add-clicked']);

const form = useForm({
    name: '',
    unit: 'kg',
    quantity: '',
});

const submitNewItem = () => {
    form.post(route('items.store'), {
        onSuccess: () => form.reset(),
    });
};
</script>

<template>
    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 mb-6">
        <div class="flex justify-between items-center mb-4">
            <h3 class="text-lg font-bold text-gray-700">Add New Product</h3>
            <button 
                @click="emit('bulk-add-clicked')" 
                class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 text-sm font-bold"
            >
                📦 Add Multiple Items
            </button>
        </div>
        
        <form @submit.prevent="submitNewItem" class="flex flex-wrap gap-4 items-end">
            <div class="flex-1">
                <label class="text-xs font-bold text-gray-500 uppercase">Name</label>
                <input 
                    v-model="form.name" 
                    class="w-full border rounded p-2" 
                    placeholder="Item Name" 
                    required 
                />
            </div>
            
            <div class="w-24">
                <label class="text-xs font-bold text-gray-500 uppercase">Unit</label>
                <select v-model="form.unit" class="w-full border rounded p-2">
                    <option value="kg">Kg</option>
                    <option value="pcs">Pcs</option>
                    <option value="m">M</option>
                    <option value="cm">Cm</option>
                </select>
            </div>
            
            <div class="w-32">
                <label class="text-xs font-bold text-gray-500 uppercase">Qty</label>
                <input 
                    v-model="form.quantity" 
                    type="number" 
                    step="0.01" 
                    class="w-full border rounded p-2" 
                    placeholder="0.00" 
                    required 
                />
            </div>
            
            <button 
                type="submit" 
                :disabled="form.processing" 
                class="bg-indigo-600 text-white px-6 py-2 rounded hover:bg-indigo-700 font-bold"
            >
                + Add Item
            </button>
        </form>
        
        <p v-if="form.errors.name" class="text-red-500 text-sm mt-2">
            {{ form.errors.name }}
        </p>
    </div>
</template>
