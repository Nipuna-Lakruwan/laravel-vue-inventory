<script setup>
import { ref } from 'vue';
import { useForm } from '@inertiajs/vue3';

/**
 * Modal component for adding multiple inventory items simultaneously
 * Implements dynamic form rows with add/remove functionality
 */
const props = defineProps({
    show: {
        type: Boolean,
        required: true
    }
});

const emit = defineEmits(['close']);

const bulkItems = ref([
    { name: '', unit: 'kg', quantity: '' }
]);

const bulkForm = useForm({
    items: []
});

const addBulkItemRow = () => {
    bulkItems.value.push({ name: '', unit: 'kg', quantity: '' });
};

const removeBulkItemRow = (index) => {
    if (bulkItems.value.length > 1) {
        bulkItems.value.splice(index, 1);
    }
};

const submitBulkItems = () => {
    bulkForm.items = bulkItems.value;
    bulkForm.post(route('items.bulk.store'), {
        onSuccess: () => {
            emit('close');
            bulkItems.value = [{ name: '', unit: 'kg', quantity: '' }];
        },
    });
};

const close = () => {
    emit('close');
    bulkItems.value = [{ name: '', unit: 'kg', quantity: '' }];
    bulkForm.reset();
};
</script>

<template>
    <Teleport to="body">
        <Transition name="modal">
            <div 
                v-if="show" 
                class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50"
                @click.self="close"
            >
                <div class="bg-white p-6 rounded-lg shadow-xl w-[600px] max-h-[80vh] overflow-y-auto">
                    <h3 class="text-lg font-bold mb-4">Add Multiple Items</h3>
                    
                    <form @submit.prevent="submitBulkItems">
                        <div class="space-y-3 mb-4">
                            <div 
                                v-for="(item, index) in bulkItems" 
                                :key="index" 
                                class="flex gap-2 items-end"
                            >
                                <div class="flex-1">
                                    <label class="text-xs font-bold text-gray-500 uppercase">Name</label>
                                    <input 
                                        v-model="item.name" 
                                        class="w-full border rounded p-2" 
                                        placeholder="Item Name" 
                                        required 
                                    />
                                </div>
                                
                                <div class="w-24">
                                    <label class="text-xs font-bold text-gray-500 uppercase">Unit</label>
                                    <select v-model="item.unit" class="w-full border rounded p-2">
                                        <option value="kg">Kg</option>
                                        <option value="pcs">Pcs</option>
                                        <option value="m">M</option>
                                        <option value="cm">Cm</option>
                                    </select>
                                </div>
                                
                                <div class="w-28">
                                    <label class="text-xs font-bold text-gray-500 uppercase">Qty</label>
                                    <input 
                                        v-model="item.quantity" 
                                        type="number" 
                                        step="0.01" 
                                        class="w-full border rounded p-2" 
                                        placeholder="0.00" 
                                        required 
                                    />
                                </div>
                                
                                <button 
                                    type="button" 
                                    @click="removeBulkItemRow(index)" 
                                    class="bg-red-100 text-red-600 px-3 py-2 rounded hover:bg-red-200" 
                                    :disabled="bulkItems.length === 1"
                                >
                                    ✕
                                </button>
                            </div>
                        </div>

                        <button 
                            type="button" 
                            @click="addBulkItemRow" 
                            class="text-blue-600 hover:text-blue-800 font-bold mb-4"
                        >
                            + Add Another Item
                        </button>

                        <div class="flex justify-end gap-2 pt-4 border-t">
                            <button 
                                type="button" 
                                @click="close" 
                                class="px-4 py-2 text-gray-600 hover:bg-gray-100 rounded"
                            >
                                Cancel
                            </button>
                            <button 
                                type="submit" 
                                :disabled="bulkForm.processing" 
                                class="px-4 py-2 bg-blue-600 text-white rounded font-bold hover:bg-blue-700"
                            >
                                Add All Items
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </Transition>
    </Teleport>
</template>

<style scoped>
.modal-enter-active,
.modal-leave-active {
    transition: opacity 0.3s ease;
}

.modal-enter-from,
.modal-leave-to {
    opacity: 0;
}
</style>
