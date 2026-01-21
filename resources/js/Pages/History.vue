<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link } from '@inertiajs/vue3';

defineProps({
    item: Object,
    transactions: Array
});
</script>

<template>
    <Head title="Item History" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex items-center gap-4">
                <Link :href="route('dashboard')" class="text-indigo-600 hover:text-indigo-800">
                    ← Back to Dashboard
                </Link>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    History for: <span class="text-indigo-600">{{ item.name }}</span>
                </h2>
            </div>
        </template>

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-gray-100 border-b">
                                <th class="p-3">Date & Time</th>
                                <th class="p-3">Type</th>
                                <th class="p-3">Amount</th>
                                <th class="p-3">Reason</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr v-for="t in transactions" :key="t.id" class="border-b">
                                <td class="p-3 text-gray-600">
                                    {{ new Date(t.created_at).toLocaleString() }}
                                </td>
                                <td class="p-3 font-bold uppercase text-sm" 
                                    :class="t.type === 'add' ? 'text-green-600' : 'text-red-600'">
                                    {{ t.type }}
                                </td>
                                <td class="p-3 font-mono text-lg">
                                    {{ t.type === 'add' ? '+' : '-' }}{{ t.amount }}
                                </td>
                                <td class="p-3 text-gray-500 italic">
                                    {{ t.reason }}
                                </td>
                            </tr>
                            <tr v-if="transactions.length === 0">
                                <td colspan="4" class="p-6 text-center text-gray-400">No history available.</td>
                            </tr>
                        </tbody>
                    </table>

                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>