<script setup>
import { computed } from 'vue'
import { RouterLink } from 'vue-router'
import 'primeicons/primeicons.css';

defineProps({
  title: String,
  url: String,
  className: {
    type: String,
    default: ''
  }
})

const computedClass = computed(() => className)
</script>
<template>
  <RouterLink
    :to="url"
    :class="computedClass"
    class="relative block w-full rounded-lg border-2 border-dashed border-muted-foreground p-12 text-center hover:border-red-500 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2"
  >
    <i class="pi pi-database w-12 h-12 mx-auto text-muted-foreground"></i>
    <span class="mt-2 block text-sm font-medium leading-relaxed tracking-tighter">
      Create a new {{ title }}
    </span>
  </RouterLink>
</template>