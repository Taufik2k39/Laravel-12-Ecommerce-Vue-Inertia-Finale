<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { usePage } from '@inertiajs/vue3';
const { props } = usePage();
const recentTransactions = props.dataTransactions ?? [];
</script>

<template>
    <AuthenticatedLayout>
        <template #header>
           <h2 class="font-semibold text-xl text-gray-800 dark:text-white leading-tight">Transaction</h2>
        </template>
        <div class="mt-10">
          <div class="overflow-hidden bg-white/60 dark:bg-black/60 shadow-sm sm:rounded-lg p-6">
         <h3 class="text-lg font-bold mb-4">Recent Transactions</h3>
        <div class="overflow-auto max-h-96 rounded-lg border">
          <table class="w-full text-left border-collapse">
            <thead class="sticky top-0">
              <tr class="border-b text-white">
              <th class="p-2 bg-red-500">Date</th>
              <th class="p-2 bg-pink-500">User</th>
              <th class="p-2 bg-fuchsia-500">Product</th>
              <th class="p-2 bg-purple-500">Amount</th>
              <th class="p-2 bg-violet-500">Total</th>
            </tr>
            </thead>
              <tbody>
            <tr v-for="t in recentTransactions" :key="t.id" 
              class="border-b odd:bg-gray-50 even:bg-gray-100 dark:odd:bg-gray-800 dark:even:bg-gray-700">
            <td class="p-2">{{ new Date(t.created_at).toLocaleDateString() }}</td>
            <td class="p-2">{{ t.user.name }}</td>
            <td class="p-2">{{ t.product.name }}</td>
            <td class="p-2">{{ t.amount }}</td>
            <td class="p-2">
              {{ new Intl.NumberFormat('id-ID',{style:'currency',currency:'IDR'}).format(t.amount * t.product.price) }}
            </td>
            </tr>
              </tbody>
                </table>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>