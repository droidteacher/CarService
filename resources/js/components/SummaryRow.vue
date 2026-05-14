<script setup lang="ts">
import { computed } from 'vue';

const props = defineProps({
    name: String,
    id: Number,
    docId: String,
    services: Number,
    cars: Number

})

const pipe = " | "

const summaryText = computed(() => {
    if (props['name'] === null || props['name'] === undefined || props['name'].length === 0 ) {
        return ""
    } else {
        return props['id']! +
            pipe + props['name']! +
            pipe + props['docId']! +
            pipe + "Cars: " + props['cars']! +
            pipe + "Services: " + props['services']
    }
})

</script>

<template>
    <div class="flex flex-row  items-center content-start">
        {{ summaryText }}


    </div>
</template>
