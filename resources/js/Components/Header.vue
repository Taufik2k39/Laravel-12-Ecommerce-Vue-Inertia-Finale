<script setup>
defineProps({
  className: String,
  title: String,
  subtitle: String
});
</script>
<template>
  <div :class="[className, 'mb-8']">
    <div class="mx-auto flex flex-col gap-x-8 lg:mx-0">
      <h3 class="text-2xl font-bold leading-relaxed tracking-tighter text-foreground">{{ title }}</h3>
      <p class="text-sm leading-relaxed tracking-tighter text-muted-foreground">{{ subtitle }}</p>
    </div>
  </div>
</template>