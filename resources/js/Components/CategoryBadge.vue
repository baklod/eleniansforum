<template>
    <span 
        class="category-badge"
        :style="{ backgroundColor: bgColor, color: textColor }"
    >
        {{ category.name }}
    </span>
</template>

<script setup>
import { computed } from 'vue';

const props = defineProps({
    category: {
        type: Object,
        required: true
    }
});

const bgColor = computed(() => {
    return props.category.color ? props.category.color + '20' : '#e0e7ff';
});

const textColor = computed(() => {
    return props.category.color ? props.category.color : '#4338ca';
});
</script>

<style scoped>
.category-badge {
    display: inline-flex;
    align-items: center;
    padding: 4px 12px;
    border-radius: 9999px;
    font-size: 0.75rem;
    font-weight: 500;
    letter-spacing: 0.025em;
    white-space: nowrap;
}
</style>
