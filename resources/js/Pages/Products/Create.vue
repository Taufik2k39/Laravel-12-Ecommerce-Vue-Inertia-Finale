<script setup>
import { Card, CardHeader, CardTitle, CardFooter, CardContent } from '@/Components/ui/card'
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { useForm } from '@inertiajs/vue3'
import { Input } from '@/Components/ui/input'
import { Label } from '@/Components/ui/label'
import { Button } from '@/Components/ui/button';

const form = useForm({
  name: '',
  description: '',
  price: '',
  stock: '',
  image: null,
})

const submit = () => {
  form.post(route('products.store'), {
    forceFormData: true, 
  })
}
</script>

<template>
<AuthenticatedLayout>
  <template #header>
      <h2 class="font-semibold text-xl text-gray-800 dark:text-white leading-tight">Product Input</h2>
    </template>
  <div class="flex justify-center items-center min-h-screen">
    
    <Card class="w-full max-w-lg bg-white/70 dark:bg-black/60">
      
      <CardHeader class="bg-gradient-to-r from-zinc-600 to-zinc-800 text-white rounded-t-lg">
        <CardTitle class="text-center text-2xl font-semibold">
          Create Product
        </CardTitle>
      </CardHeader>
      
      <CardContent class="px-6 py-6 space-y-4">
        <div>
          <Label for="name" class="block text-sm font-medium text-zinc-700">Name</Label>
          <Input v-model="form.name" type="text" id="name" placeholder="Name"
            class="mt-1 block w-full px-3 py-2 border border-zinc-300 rounded-md shadow-sm focus:outline-none focus:ring-zinc-600 focus:border-zinc-600 sm:text-sm" />
        </div>
        <div>
          <Label for="description" class="block text-sm font-medium text-zinc-700">Description</Label>
          <Input v-model="form.description" type="text" id="description" placeholder="Description"
            class="mt-1 block w-full px-3 py-2 border border-zinc-300 rounded-md shadow-sm focus:outline-none focus:ring-zinc-600 focus:border-zinc-600 sm:text-sm" />
        </div>
        <div>
          <Label for="price" class="block text-sm font-medium text-zinc-700">Price</Label>
          <Input v-model="form.price" type="number" id="price" placeholder="Price"
            class="mt-1 block w-full px-3 py-2 border border-zinc-300 rounded-md shadow-sm focus:outline-none focus:ring-zinc-600 focus:border-zinc-600 sm:text-sm" />
        </div>
        <div>
          <Label for="stock" class="block text-sm font-medium text-zinc-700">Stock</Label>
          <Input v-model="form.stock" type="number" id="stock" placeholder="Stock"
            class="mt-1 block w-full px-3 py-2 border border-zinc-300 rounded-md shadow-sm focus:outline-none focus:ring-zinc-600 focus:border-zinc-600 sm:text-sm" />
        </div>
        <div>
          <Label for="image" class="block text-sm font-medium text-zinc-700">Image</Label>
          <Input type="file" id="image" @change="form.image = $event.target.files[0]"
            class="mt-1 block w-full px-3 py-2 border border-zinc-300 rounded-md shadow-sm focus:outline-none focus:ring-zinc-600 focus:border-zinc-600 sm:text-sm" />
        </div>
      </CardContent>
      
      <CardFooter>
        <Button @click.prevent="submit" type="submit"
          class="w-full px-4 py-2 bg-zinc-700 text-white text-sm font-medium rounded-md hover:bg-zinc-800 focus:outline-none focus:ring-2 focus:ring-zinc-600 focus:ring-offset-2 mt-3">
          Submit data
        </Button>
      </CardFooter>
    </Card>
  </div>
</AuthenticatedLayout>
</template>
