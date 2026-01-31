<script setup>
import { defineProps } from 'vue';
import { router, useForm } from '@inertiajs/vue3';
import { Card, CardContent, CardFooter, CardHeader } from '@/Components/ui/card';
import CardTitle from '@/Components/ui/card/CardTitle.vue';
import { ref } from 'vue';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';

const props = defineProps({
  carts: Array,
});

const amount = ref(1);
const form = useForm({
  amount: amount.value,
});

const updateCart = (cart) => {
  form.amount = cart.amount;
  form.patch(route('carts.update', cart.id), {
    preserveScroll: true,
    onSuccess: () => {
      console.log('Cart updated successfully');
    },
    onError: (errors) => {
      console.error('Update cart failed:', errors);
    },
  });
};

const deleteCart = (cart) => {
  router.delete(route('carts.delete', cart.id));
};

const checkout = () => {
  router.post(route('orders.checkout'));
};

const imageUrl = (image) => `/storage/${image}`;
</script>

<template>
  <AuthenticatedLayout>
    <template #header>
      <h2 class="font-semibold text-xl text-gray-800 dark:text-white leading-tight">
        Carts
      </h2>
    </template>

    <div class="flex justify-center items-center min-h-screen px-4">
      <Card class="max-w-4xl w-full bg-white/80 dark:bg-black/60 shadow-lg rounded-lg">
        
        <CardHeader class="bg-gradient-to-r from-zinc-700 to-zinc-900 text-white text-center py-5 rounded-lg">
          <CardTitle class="text-2xl font-semibold tracking-wide">🛒 Shopping Cart</CardTitle>
        </CardHeader>

        <CardContent class="px-6 py-8 space-y-6">
          
          <div v-if="$page.props.errors && Object.keys($page.props.errors).length" class="mb-4">
            <p
              v-for="(error, index) in $page.props.errors"
              :key="index"
              class="text-red-600 text-sm font-medium"
            >
              {{ error }}
            </p>
          </div>

          <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            <div
              v-for="cart in carts"
              :key="cart.id"
              class="bg-white dark:bg-zinc-800 p-5 rounded-lg shadow-md flex flex-col"
            >
              <img
                class="w-full h-40 object-cover rounded-md"
                :src="imageUrl(cart.product.image)"
                :alt="cart.product.name"
              />
              <div class="mt-4 flex-1 flex flex-col justify-between">
                <h5 class="text-lg font-semibold text-gray-800 dark:text-gray-100">
                  {{ cart.product.name }}
                </h5>
                <p class="text-sm text-gray-500 dark:text-gray-400">
                  Rp{{ cart.product.price.toLocaleString() }}
                </p>

                <div class="mt-4 flex items-center gap-3">
                  <input
                    type="number"
                    v-model="cart.amount"
                    min="1"
                    class="w-20 px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm"
                  />
                  <button
                    @click="updateCart(cart)"
                    class="px-4 py-2 bg-indigo-600 text-white text-sm font-medium rounded-md hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2"
                  >
                    Update
                  </button>
                </div>

                <div class="mt-3">
                  <button
                    @click="deleteCart(cart)"
                    class="w-full px-4 py-2 bg-red-600 text-white text-sm font-medium rounded-md hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2"
                  >
                    Delete
                  </button>
                </div>
              </div>
            </div>
          </div>
        </CardContent>

        <CardFooter class="px-6 py-6 flex flex-col sm:flex-row justify-between items-center border-t border-gray-200 dark:border-zinc-700">
          <p class="text-xl font-bold text-gray-800 dark:text-gray-100">
            Total: Rp{{ carts.reduce((sum, cart) => sum + cart.product.price * cart.amount, 0).toLocaleString() }}
          </p>
          <button
            @click="checkout"
            class="mt-4 sm:mt-0 px-6 py-3 bg-green-600 text-white text-sm font-medium rounded-md hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2"
            :disabled="carts.length === 0"
          >
            Checkout
          </button>
        </CardFooter>
      </Card>
    </div>
  </AuthenticatedLayout>
</template>