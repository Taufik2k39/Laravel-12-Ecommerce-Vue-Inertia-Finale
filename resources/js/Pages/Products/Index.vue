<script setup lang="ts">
import { ref, computed } from 'vue'
import { Button } from '@/Components/ui/button';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Card, CardContent, CardFooter, CardHeader, CardTitle } from '@/Components/ui/card'
import { Link } from '@inertiajs/vue3'
import { Dialog, DialogContent, DialogHeader, DialogTitle, DialogDescription, DialogTrigger} from '@/Components/ui/dialog'

interface Product {
  id: number
  name: string
  price: number
  image: string
  show_url: string
}
const imageUrl = (image: string) => `/storage/${image}`

const props = defineProps<{
  products: Product[]
  create_url: string
  auth: {
    user: {
      id: number
      name: string
      email: string
      is_admin: boolean
    }
  }
}>()
const searchQuery = ref('')
const filteredProducts = computed(() =>
  props.products.filter(p =>
    p.name.toLowerCase().includes(searchQuery.value.toLowerCase())
  )
)
</script>

<template>
  <AuthenticatedLayout>
    <template #header>
      <h2 class="font-semibold text-xl text-gray-800 dark:text-white leading-tight">
        Products
      </h2>
    </template>
    <div class="container mx-auto px-4 py-6">
      <div class="flex justify-center">
        <Card class="max-w-5xl w-full rounded-xl shadow-lg overflow-hidden bg-white/70 dark:bg-black/60">
          <CardHeader class="bg-gradient-to-r from-zinc-600 to-zinc-800 text-white text-center rounded-t-xl">
            <CardTitle class="text-2xl font-semibold">Products</CardTitle>
          </CardHeader>
          <div class="px-4 py-4 flex justify-center">
            <input
              v-model="searchQuery"
              type="text"
              placeholder="Cari produk..."
              class="w-full max-w-md border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-500"
            />
          </div>
          <CardContent class="px-4 py-6 space-y-4">
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-4">
              <Card
                v-for="product in filteredProducts"
                :key="product.id"
                class="overflow-hidden rounded-lg shadow-md"
              >
                <img
                  :src="imageUrl(product.image)"
                  :alt="product.name"
                  class="w-80 h-48 object-cover rounded-t-lg"
                />
                <CardHeader>
                  <CardTitle class="text-lg font-semibold">{{ product.name }}</CardTitle>
                </CardHeader>
                <CardContent>
                  <p class="text-gray-600 dark:text-white">Harga: {{ product.price }}</p>
                </CardContent>
                <CardFooter class="flex flex-col gap-2">
                  <Link :href="product.show_url" class="w-full">
                    <Button
                      variant="default"
                      class="w-full bg-indigo-500 hover:bg-indigo-400 text-white rounded-lg"
                    >
                    Show Detail
                    </Button>
                      </Link>
                    <Link
                    v-if="props.auth.user.is_admin"
                    :href="route('products.destroy', product.id)"
                    method="delete"
                    as="button"
                    class="w-full"
                    >
                    <Button
                    variant="default"
                    class="w-full bg-red-500 hover:bg-red-400 text-white rounded-lg"
                    >
                    Delete
                   </Button>
                  </Link>

                <Dialog>
                  <DialogTrigger asChild>
                    <Button class="bg-green-600 hover:bg-green-700 text-white rounded-lg w-full">
                      Show More Info
                    </Button>
                  </DialogTrigger>
                <DialogContent>
              <DialogHeader>
                <DialogTitle>Extra Product Information</DialogTitle>
              <DialogDescription>
                Detail tambahan mengenai produk ini.
              </DialogDescription>
            </DialogHeader>
          <div class="space-y-4">
            
          <img
          :src="imageUrl(product.image)"
          :alt="product.name"
          class="w-full h-48 object-cover rounded-lg"
          />
          
        <p class="text-gray-700 dark:text-white">
          <strong>Nama:</strong> {{ product.name }} <br />
          <strong>Harga:</strong> Rp{{ product.price }} <br />
        </p>
        
        <Link :href="product.show_url" class="text-indigo-600 hover:underline">
          Lihat detail produk
        </Link>
       </div>
         </DialogContent>
            </Dialog>
               </CardFooter>
              </Card>
            </div>
          </CardContent>
          <CardFooter class="justify-center">
            <Link 
            v-if="props.auth.user.is_admin"
            :href="create_url">
              <Button
                variant="default"
                class="bg-green-600 hover:bg-green-700 text-white rounded-lg px-6 py-2"
              >
                Tambah Produk
              </Button>
            </Link>
          </CardFooter>
        </Card>
      </div>
    </div>
  </AuthenticatedLayout>
</template>