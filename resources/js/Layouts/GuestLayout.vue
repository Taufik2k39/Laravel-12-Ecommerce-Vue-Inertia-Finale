<script setup>
import { Link } from '@inertiajs/vue3';
import { ShoppingBasket } from 'lucide-vue-next';
</script>
<template>
  <div class="flex min-h-screen flex-col items-center bg-gradient-to-r from-purple-200 via-pink-200 to-red-200 dark:from-violet-700 dark:via-purple-700 dark:to-pink-700 pt-6 sm:justify-center sm:pt-0">
    <div class="p-4">
      <Link href="/" class="flex items-center space-x-2">
        <ShoppingBasket class="h-20 w-20 fill-current text-pink-500 dark:text-pink-400" />
        <span class="text-4xl font-semibold text-gray-700 dark:text-white">Storify</span>
      </Link>
    </div>
    <div class="mt-6 w-full max-w-md overflow-hidden rounded-lg bg-white dark:bg-black px-6 py-4 shadow-md">
      <slot />
    </div>
  </div>
</template>
