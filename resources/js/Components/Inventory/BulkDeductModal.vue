<script setup>
import { useForm } from '@inertiajs/vue3';

/**
 * Modal component for bulk deduction operations
 * Allows deducting stock from multiple items simultaneously
 */
const props = defineProps({
    show: {
        type: Boolean,
        required: true
    },
    selectedItems: {
        type: Object,
        required: true
    },
    items: {
        type: Array,
        required: true
    }
});

const emit = defineEmits(['close', 'success']);

const bulkDeductForm = useForm({
    updates: []
});

const submitBulkDeduct = () => {
    const updates = Object.entries(props.selectedItems).map(([itemId, amount]) => ({
        item_id: parseInt(itemId),
        amount: parseFloat(amount),
        type: 'deduct'
    }));

    bulkDeductForm.updates = updates;
    bulkDeductForm.post(route('items.bulk.stock'), {
        onSuccess: () => {
            emit('success');
        },
    });
};

const findItem = (itemId) => {
    return props.items.find(i => i.id == itemId);
};
</script>

<template>
    <Teleport to="body">
        <Transition name="modal">
            <div 
                v-if="show" 
                class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50"
                @click.self="$emit('close')"
            >
                <div class="bg-white p-6 rounded-lg shadow-xl w-[500px] max-h-[80vh] overflow-y-auto">
                    <h3 class="text-lg font-bold mb-4 text-red-600">Deduct Multiple Items</h3>
                    
                    <form @submit.prevent="submitBulkDeduct">
                        <div class="space-y-3 mb-4">
                            <div 
                                v-for="(amount, itemId) in selectedItems" 
                                :key="itemId" 
                                class="flex gap-2 items-center pb-2 border-b"
                            >
                                <div class="flex-1">
                                    <span class="font-medium">{{ findItem(itemId)?.name }}</span>
                                    <span class="text-gray-400 text-sm ml-2">
                                        (Available: {{ findItem(itemId)?.quantity }} {{ findItem(itemId)?.unit }})
                                    </span>
                                </div>
                                <input 
                                    v-model="selectedItems[itemId]" 
                                    type="number" 
                                    step="0.01" 
                                    class="w-32 border rounded p-2" 
                                    placeholder="Amount" 
                                    required 
                                    min="0.01" 
                                />
                            </div>
                        </div>

                        <p v-if="bulkDeductForm.errors.amount" class="text-red-500 text-sm mb-4">
                            {{ bulkDeductForm.errors.amount }}
                        </p>

                        <div class="flex justify-end gap-2 pt-4 border-t">
                            <button 
                                type="button" 
                                @click="$emit('close')" 
                                class="px-4 py-2 text-gray-600 hover:bg-gray-100 rounded"
                            >
                                Cancel
                            </button>
                            <button 
                                type="submit" 
                                :disabled="bulkDeductForm.processing" 
                                class="px-4 py-2 bg-red-600 text-white rounded font-bold hover:bg-red-700"
                            >
                                Deduct All Items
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
