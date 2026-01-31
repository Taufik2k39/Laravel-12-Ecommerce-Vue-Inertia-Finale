<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue'
import { Card, CardContent, CardHeader, CardTitle } from '@/Components/ui/card'
import { Input } from '@/Components/ui/input'
import { Link, useForm, usePage } from '@inertiajs/vue3' 
import { computed } from 'vue'
import { Button } from '@/Components/ui/button'

const props = defineProps({
  product: Object,
  edit_url: String,
})

const imageUrl = (image) => `/storage/${image}`

const form = useForm({
  amount: 1,
})

const submit = () => {
  form.post(route('carts.addcart', props.product.id))
}

const page = usePage()
const isAdmin = computed(() => {
  const role = page.props.auth.user?.role
  return role === 'is_admin' || role === 'admin' || role === 'Admin' || role === 1
})
</script>

<template>
  <AuthenticatedLayout>
    <template #header>
      <h2 class="font-semibold text-xl text-gray-800 dark:text-white leading-tight">
        Product Detail
      </h2>
    </template>

    <div class="container mx-auto px-4 py-6 flex justify-center">
      <div class="w-full max-w-4xl">
        <Card class="rounded-lg shadow-md bg-white/70 dark:bg-black/60">
          <CardHeader class="bg-gradient-to-r from-zinc-600 to-zinc-800 text-white text-center rounded-t-lg">
            <CardTitle class="text-2xl font-semibold">Product Detail</CardTitle>
          </CardHeader>

          <CardContent class="px-6 py-8">
            
            <div class="flex flex-col md:flex-row gap-8 items-start">
              <div class="flex-shrink-0">
              <img
               class="w-96 h-96 object-cover rounded-xl"
               :src="imageUrl(props.product.image)"
               :alt="props.product.name"
               />
              </div>

              
              <div class="flex flex-col justify-start space-y-4 w-full">
                <h1 class="text-2xl font-bold">{{ props.product.name }}</h1>
                <p class="text-gray-700 dark:text-white">{{ props.product.description }}</p>
                <h3 class="text-xl font-semibold text-indigo-600">
                  Rp{{ props.product.price }}
                </h3>
                <p class="text-gray-600">{{ props.product.stock }} left</p>

                <div class="mt-6 flex flex-col gap-4 w-full">
                  <Link v-if="page.props.auth.user?.role === 'is_admin'" :href="props.edit_url" class="w-full">
                    <Button
                      variant="default"
                      class="w-full bg-blue-600 hover:bg-blue-700 text-white rounded-lg"
                    >
                      Edit Product
                    </Button>
                  </Link>

                  <form class="w-full" @submit.prevent="submit">
                    <div class="flex items-center border rounded-md overflow-hidden">
                      <Input
                        type="number"
                        v-model="form.amount"
                        min="1"
                        class="w-1/3 px-2 py-2 border-none focus:outline-none rounded-none"
                      />
                      <Button
                        type="submit"
                        class="w-2/3 bg-indigo-600 text-white px-4 py-2 hover:bg-indigo-700 rounded-none"
                        :disabled="form.processing"
                      >
                        Add to cart
                      </Button>
                    </div>
                  </form>
                </div>

                <div v-if="form.errors.amount" class="mt-4">
                  <p class="text-red-500 text-sm">
                    {{ form.errors.amount }}
                  </p>
                </div>
              </div>
            </div>
          </CardContent>
        </Card>
      </div>
    </div>
  </AuthenticatedLayout>
</template>
