<script setup>
defineProps({
  icon: {
    type: [Object, Function],
    required: true,
  },
  label: String,
  value: [String, Number],
  color: String,
});
</script>

<template>
  <div class="flex flex-row items-center p-4 rounded-lg shadow gap-x-3" :class="color">
    <div
      class="flex items-center justify-center w-12 h-12 rounded-full bg-white/20 dark:bg-black/40"
      :class="`${color}/50`"
    >
      <component :is="icon" class="w-6 h-6 text-black dark:text-white" />
    </div>

    <div class="flex flex-col">
      <div class="text-sm font-medium text-gray-700 dark:text-gray-100">{{ label }}</div>
      <div class="text-lg font-bold text-gray-800 dark:text-white">{{ value }}</div>
    </div>
  </div>
</template>
