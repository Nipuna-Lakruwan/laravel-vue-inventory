<script setup>
import { useForm } from '@inertiajs/vue3';

/**
 * Modal component for single stock update operations (add/deduct)
 * Implements validation and user-friendly feedback
 */
const props = defineProps({
    show: {
        type: Boolean,
        required: true
    },
    item: {
        type: Object,
        default: null
    },
    type: {
        type: String,
        validator: (value) => ['add', 'deduct'].includes(value),
        required: true
    }
});

const emit = defineEmits(['close']);

const stockForm = useForm({
    amount: '',
    type: ''
});

const submit = () => {
    if (!props.item) return;
    
    stockForm.type = props.type;
    stockForm.post(route('items.stock', props.item.id), {
        onSuccess: () => {
            emit('close');
            stockForm.reset();
        },
    });
};
</script>

<template>
    <Teleport to="body">
        <Transition name="modal">
            <div 
                v-if="show && item" 
                class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50"
                @click.self="$emit('close')"
            >
                <div class="bg-white p-6 rounded-lg shadow-xl w-96">
                    <h3 class="text-lg font-bold mb-4 capitalize">
                        {{ type }} Stock: <span class="text-indigo-600">{{ item.name }}</span>
                    </h3>
                    
                    <form @submit.prevent="submit">
                        <label class="block text-sm font-bold mb-2">
                            Amount to {{ type }}
                        </label>
                        <input 
                            v-model="stockForm.amount" 
                            type="number" 
                            step="0.01" 
                            class="border rounded w-full p-2 mb-4 focus:ring-2 focus:ring-indigo-500" 
                            required 
                            autofocus 
                        />
                        
                        <p v-if="stockForm.errors.amount" class="text-red-500 text-sm mb-4">
                            {{ stockForm.errors.amount }}
                        </p>

                        <div class="flex justify-end gap-2">
                            <button 
                                type="button" 
                                @click="$emit('close')" 
                                class="px-4 py-2 text-gray-600 hover:bg-gray-100 rounded"
                            >
                                Cancel
                            </button>
                            <button 
                                type="submit" 
                                class="px-4 py-2 text-white rounded font-bold"
                                :class="type === 'add' ? 'bg-green-600 hover:bg-green-700' : 'bg-red-600 hover:bg-red-700'"
                            >
                                Confirm {{ type }}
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
