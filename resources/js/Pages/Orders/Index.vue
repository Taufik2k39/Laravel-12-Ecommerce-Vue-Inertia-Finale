<script setup>
import { defineProps } from 'vue'
import { Link } from '@inertiajs/vue3'
import { Button } from '@/Components/ui/button';
import { Card, CardContent, CardHeader, CardTitle } from '@/Components/ui/card'
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue'
const props = defineProps({
  orders: Array,
})
</script>
<template>
 <AuthenticatedLayout>
  <template #header>
      <h2 class="font-semibold text-xl text-gray-800 dark:text-white leading-tight">Orders</h2>
    </template>
  <div class="container mx-auto px-4 py-6">
    <div class="flex justify-center">
      <div class="max-w-2xl w-full">
        
        <Card class="bg-white/70 dark:bg-black/60">
          <CardHeader class="bg-gradient-to-r from-zinc-600 to-zinc-800 py-4 rounded-xl">
            <CardTitle class="text-2xl font-semibold text-center text-white">
              Orders
            </CardTitle>
          </CardHeader>
          <CardContent class="space-y-4 p-6 ">
            <div
              v-for="order in orders"
              :key="order.id"
              class="bg-white dark:bg-black/60 shadow-md rounded-lg p-4"
            >
              <Link
                :href="order.show_url"
                class="block text-xl font-semibold text-indigo-600"
              >
                Order ID {{ order.id }}
              </Link>
              <p class="text-gray-900 dark:text-white">User ID: {{ order.user_id }}</p>
              <p class="text-gray-900 dark:text-white">Created: {{ order.created_at }}</p>
              <div class="mt-2">
                <div class="mb-4">
                <p :class="order.is_paid ? 'text-green-600' : 'text-red-600'">
                {{ order.is_paid ? 'Paid' : 'Unpaid' }}
                </p>
              </div>
              </div>
              <div class="mt-4 flex justify-center" v-if="order.status !== 'paid'">
                <Link :href="route('orders.confirm', order.id)" method="post" as="button">
                  <Button class="bg-green-500 hover:bg-green-600 text-white">
                    Confirm Pay
                  </Button>
                </Link>
              </div>
            </div>
          </CardContent>
        </Card>
      </div>
    </div>
  </div>
 </AuthenticatedLayout>
</template>