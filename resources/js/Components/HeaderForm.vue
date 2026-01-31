<script setup>
defineProps({
  className: String,
  title: String,
  subtitle: String
});
</script>
<template>
  <div :class="['px-4 sm:px-0', className]">
    <div class="mx-auto flex flex-col gap-x-8 lg:mx-0">
      <h2 class="text-base font-semibold leading-relaxed text-foreground">{{ title }}</h2>
      <p class="mt-1 text-sm leading-6 text-muted-foreground">{{ subtitle }}</p>
    </div>
  </div>
</template>S