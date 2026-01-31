<script setup>
import { Button } from '@/Components/ui/button';
import { Card, CardContent, CardFooter, CardHeader, CardTitle } from "@/Components/ui/card"
import { Input } from "@/Components/ui/input"
import { Textarea } from "@/Components/ui/textarea"
import AuthenticatedLayout from "@/Layouts/AuthenticatedLayout.vue"
import axios from "axios"
import { ref } from "vue"

const props = defineProps({
  product: {
    type: Object,
    required: true,
  },
})

const form = ref({
  name: props.product.name,
  description: props.product.description,
  price: props.product.price,
  stock: props.product.stock,
  image: null,
})

function handleFileUpload(event) {
  form.value.image = event.target.files[0]
}

async function submitForm() {
  const formData = new FormData()
  formData.append("name", form.value.name)
  formData.append("description", form.value.description)
  formData.append("price", form.value.price)
  formData.append("stock", form.value.stock)
  if (form.value.image) {
    formData.append("image", form.value.image)
  }

  try {
    formData.append("_method", "PUT")
    await axios.post(`/products/${props.product.id}`, formData, {
      headers: { "Content-Type": "multipart/form-data" },
    })

    alert("Product updated successfully!")
  } catch (error) {
    console.error(error.response?.data || error)
    alert("Failed to update product.")
  }
}
</script>
<template>
  <AuthenticatedLayout>
    <template #header>
        <h2 class="font-semibold text-xl text-gray-800 dark:text-white leading-tight">Edit Products</h2>
      </template>
  <div class="flex justify-center items-center min-h-screen px-4">
    <Card class="w-full max-w-2xl bg-white/70 dark:bg-black/60">
      <CardHeader class="bg-gradient-to-r from-zinc-600 to-zinc-800 text-white rounded-t-lg">
        <CardTitle class="text-center text-2xl font-semibold">Update Product</CardTitle>
      </CardHeader>
      <div>
      <CardContent class="px-4 py-6 space-y-4">
        <Input
          v-model="form.name"
          type="text"
          placeholder="Product Name"
          class="w-full rounded-md border border-zinc-300 px-3 py-2 text-sm shadow-sm focus:outline-none focus:ring-2 focus:ring-zinc-500"
        />
        <Textarea
          v-model="form.description"
          placeholder="Description"
          class="w-full rounded-md border border-zinc-300 px-3 py-2 text-sm shadow-sm focus:outline-none focus:ring-2 focus:ring-zinc-500"
        ></Textarea>
        <Input
          v-model="form.price"
          type="number"
          placeholder="Price"
          class="w-full rounded-md border border-zinc-300 px-3 py-2 text-sm shadow-sm focus:outline-none focus:ring-2 focus:ring-zinc-500"
        />
        <Input
          v-model="form.stock"
          type="number"
          placeholder="Stock"
          class="w-full rounded-md border border-zinc-300 px-3 py-2 text-sm shadow-sm focus:outline-none focus:ring-2 focus:ring-zinc-500"
        />
        <Input
          type="file"
          @change="handleFileUpload"
          class="w-full rounded-md border border-zinc-300 px-3 py-2 text-sm shadow-sm focus:outline-none focus:ring-2 focus:ring-zinc-500"
        />
      </CardContent>
      </div>
      <CardFooter class="flex justify-center">
        <Button
          @click="submitForm"
          class="cursor-pointer px-4 py-2 bg-zinc-800 text-white text-sm font-medium rounded-md hover:bg-zinc-900 focus:outline-none focus:ring-2 focus:ring-zinc-500 focus:ring-offset-2"
        >
          Submit Data
      </Button>
      </CardFooter>
    </Card>
  </div>
  <Toaster />
 </AuthenticatedLayout>
</template>
