<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, router } from '@inertiajs/vue3';
import { ref, watch, computed } from 'vue';
import debounce from 'lodash/debounce';
import AddItemForm from '@/Components/Inventory/AddItemForm.vue';
import BulkAddModal from '@/Components/Inventory/BulkAddModal.vue';
import BulkDeductModal from '@/Components/Inventory/BulkDeductModal.vue';
import InventoryTable from '@/Components/Inventory/InventoryTable.vue';
import StockUpdateModal from '@/Components/Inventory/StockUpdateModal.vue';

/**
 * Component Props
 * Receives items collection and search filters from Laravel controller
 */
const props = defineProps({
    items: Array,
    filters: Object
});

/**
 * Search functionality with debouncing
 * Implements 300ms delay to optimize server requests
 */
const search = ref(props.filters.search || '');
watch(search, debounce((value) => {
    router.get(route('dashboard'), { search: value }, { preserveState: true, replace: true });
}, 300));

/**
 * Modal visibility state management
 */
const showBulkAddModal = ref(false);
const showBulkDeductModal = ref(false);
const showStockModal = ref(false);
const selectedItem = ref(null);
const stockActionType = ref('add');

/**
 * Bulk deduction functionality
 * Allows deducting multiple items at once (Assignment Requirement 3)
 */
const selectedItems = ref({});

const toggleItemSelection = (itemId) => {
    if (selectedItems.value[itemId]) {
        delete selectedItems.value[itemId];
    } else {
        selectedItems.value[itemId] = '';
    }
};

const selectedCount = computed(() => {
    return Object.keys(selectedItems.value).length;
});

const openBulkDeductModal = () => {
    if (selectedCount.value === 0) {
        alert('Please select items to deduct');
        return;
    }
    showBulkDeductModal.value = true;
};

const closeBulkDeduct = () => {
    showBulkDeductModal.value = false;
    selectedItems.value = {};
};

/**
 * Stock update modal handlers
 */
const openStockModal = (item, type) => {
    selectedItem.value = item;
    stockActionType.value = type;
    showStockModal.value = true;
};
</script>

<template>
    <Head title="Dashboard" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex justify-between items-center">
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">Inventory Dashboard</h2>
                <input v-model="search" type="text" placeholder="Search items..." class="border rounded-lg px-4 py-2 text-sm w-64" />
            </div>
        </template>

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                
                <!-- Single Item Creation Form Component -->
                <AddItemForm @bulk-add-clicked="showBulkAddModal = true" />

                <!-- Bulk Actions Bar -->
                <div v-if="selectedCount > 0" class="bg-yellow-50 border border-yellow-200 rounded-lg p-4 mb-6 flex justify-between items-center">
                    <div>
                        <span class="font-bold text-yellow-800">{{ selectedCount }} item(s) selected</span>
                    </div>
                    <button @click="openBulkDeductModal" class="bg-red-600 text-white px-4 py-2 rounded hover:bg-red-700 font-bold">
                        📤 Deduct Selected Items
                    </button>
                </div>

                <!-- Inventory Table Component -->
                <InventoryTable 
                    :items="items" 
                    :selected-items="selectedItems"
                    @toggle-selection="toggleItemSelection"
                    @add-stock="(item) => openStockModal(item, 'add')"
                    @deduct-stock="(item) => openStockModal(item, 'deduct')"
                />

            </div>
        </div>

        <!-- Modals -->
        <BulkAddModal 
            :show="showBulkAddModal" 
            @close="showBulkAddModal = false" 
        />

        <BulkDeductModal 
            :show="showBulkDeductModal" 
            :items="items"
            :selected-items="selectedItems"
            @close="closeBulkDeduct"
            @success="closeBulkDeduct"
        />

        <StockUpdateModal
            :show="showStockModal"
            :item="selectedItem"
            :type="stockActionType"
            @close="showStockModal = false"
        />

    </AuthenticatedLayout>
</template>