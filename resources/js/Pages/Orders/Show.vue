<script setup>
import { defineProps, computed } from 'vue'
import { Card, CardHeader, CardTitle, CardContent } from '@/Components/ui/card'
import { Separator } from '@/Components/ui/separator'
import { Input } from '@/Components/ui/input'
import { Label } from '@/Components/ui/label'
import { useForm } from '@inertiajs/vue3'
import { Button } from '@/Components/ui/button';
import { Badge } from '@/Components/ui/badge'
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue'
const props = defineProps({
  order: Object,
  items: Array,
  transaction: Object,
  pay_url: String,
})
const form = useForm({
  payment_receipt: null,
})
const submitPayment = () => {
  form.post(route('orders.pay', props.order.id))
}
const formatCurrency = (value) => {
  return new Intl.NumberFormat('id-ID', {
    style: 'currency',
    currency: 'IDR',
    minimumFractionDigits: 2,
  }).format(value)
}
const totalPrice = computed(() => {
  if (!props.order?.transactions) return 0
  return props.order.transactions.reduce(
    (sum, t) => sum + (t.product?.price || 0) * (t.amount || 0),
    0
  )
})
</script>
<template>
 <AuthenticatedLayout>
  <template #header>
            <h2 class="font-semibold text-xl text-gray-800 dark:text-white leading-tight">Order Detial</h2>
  </template>
  <div class="container mx-auto px-4 py-6 flex justify-center">
    <Card class="max-w-lg w-full shadow-md bg-white/70 dark:bg-black/60 rounded-xl">
      <CardHeader class="bg-gradient-to-r from-zinc-600 to-zinc-800 text-white text-center py-4 rounded-xl">
        <CardTitle class="text-2xl font-semibold">Order Detail</CardTitle>
      </CardHeader>
      <CardContent class="p-6">
        <!-- Order Info -->
        <Badge class="mb-4">
          <h5 class="text-xl font-semibold text-white dark:text-black">Order ID {{ props.order.id }}</h5>
          <p class="text-gray-100 dark:text-gray-500">By {{ props.order.user?.name }}</p>
          <p :class="props.order.is_paid ? 'text-green-600' : 'text-red-600'">
            {{ props.order.is_paid ? 'Paid' : 'Unpaid' }}
          </p>
        </Badge>
        <Separator class="my-4" />
        <!-- Transactions -->
        <div
          v-for="transaction in props.order.transactions"
          :key="transaction.id"
          class="flex justify-between mb-2"
        >
          <p>
            {{ transaction.product.name }} - {{ transaction.amount }} pcs
            <span class="text-gray-500 dark:text-white">
              ({{ formatCurrency(transaction.product.price) }})
            </span>
          </p>
        </div>
        <Separator class="my-4" />
         <span class="text-gray-500 dark:text-white">
            Harap Transfer ke nomor rekening bank berikut ini: 0862126253881731
          </span>
        <!-- ✅ Total dengan helper -->
        <div class="text-right">
          <p class="text-lg font-semibold">
            Total: {{ formatCurrency(totalPrice) }}
          </p>
        </div>
        <Separator class="my-4" />
        <!-- Upload Payment Receipt -->
        <div
          v-if="!props.order.is_paid && !props.order.payment_receipt"
        >
          <form @submit.prevent="submitPayment">
            <div class="mb-4">
              <Label for="payment_receipt">Upload your payment receipt</Label>
              <Input
                type="file"
                id="payment_receipt"
                @input="form.payment_receipt = $event.target.files[0]"
              />
            </div>
            <Button
              type="submit"
              class="w-full bg-indigo-600 hover:bg-indigo-700"
            >
              Submit payment
            </Button>
          </form>
        </div>
      </CardContent>
    </Card>
  </div>
 </AuthenticatedLayout>
</template>