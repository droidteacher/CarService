<script setup lang="ts">
import { Client } from '../model/Client';

defineProps({
    client: Client!
})

defineEmits(['toggleClient']);

</script>

<template>
    <tr>
        <td>{{ client!.getId() }}</td>
        <td class="clientname" @click="$emit('toggleClient', client!.getId())">{{ client!.getName() }}</td>
        <td>{{ client!.getDocumentId() }}</td>
    </tr>
    <tr v-if="client!.getSelected() && client!.getCars().length > 0">
        <td colspan="3">
            <table class="nested w-full">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Type</th>
                        <th>Ownbrand</th>
                        <th>Client ID</th>
                        <th>Accidents</th>
                    </tr>
                </thead>
                <tbody>
                    <tr v-for="car in client!.getCars()" :key="car.getId()">
                        <td>{{ car.getId() }}</td>
                        <td>{{ car.getType() }}</td>
                        <td>{{ car.getOwnbrand() }}</td>
                        <td>{{ car.getClientId() }}</td>
                        <td>{{ car.getAccidents() }}</td>
                    </tr>
                </tbody>
            </table>
        </td>
    </tr>
</template>
