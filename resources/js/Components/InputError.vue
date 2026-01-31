<script setup>
defineProps({
    message: {
        type: String,
    },
});
</script>
<template>
    <div v-show="message">
        <p class='mt-2  x.text-sm text-red-600 trackink tracking-tighter'>
            {{ message }}
        </p>
    </div>
</template>
