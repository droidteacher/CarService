<script setup lang="ts">
import axios from "axios";
import { ref, onMounted } from 'vue';
import { Car } from "@/model/Car";
import { Client } from '../model/Client';
import ClientWithCars from './ClientWithCars.vue';

const clients = ref<Client[]>([]);

const fetchClients = () => {
    axios.get('/api/clients')
    .then(response => {
        console.log("Clients fetched: ", response)
        response.data.forEach((c: { id: number; name: string; idcard: string; }) => {
            clients.value.push(new Client(c.id, c.name, c.idcard))
        });

    })
    .catch(error => console.log("Naaa!", error))
}


const onSelectClient = (clientId: number) => {
    const selectedClient = clients.value.filter(c =>
        c.getId() === clientId
    )[0];

    console.log("::onSelectClient >> ", clientId, selectedClient);


    axios.get("/api/clientcars/" + clientId)
    .then(response => {
        console.log("CARS fetched: ", response)
        const tmpArray: Car[] = [];
        response.data.forEach((c: { id: number; type: string; client_id: number; registered: string; ownbrand: boolean; accident: number; }) => {
            tmpArray.push(new Car(c.id, c.type, c.client_id, c.registered, c.ownbrand, c.accident))
        });

        selectedClient.setCars(tmpArray)
        selectedClient.toggle()

    })
    .catch(error => console.log("Naaa!", error))

    // clients.value.forEach(function (c) {
    //     if(c.getId() == clientId) {
    //         c.toggle();
    //         c.setCars(tmpArray)
    //     }
    // })
}

onMounted(() => fetchClients())

</script>

<template>
    <table class="w-full">
        <thead>
            <tr>
                <th>Client ID</th>
                <th>Name</th>
                <th>Document ID</th>
            </tr>
        </thead>
        <tbody>
            <ClientWithCars v-for="someClient in clients" :key="someClient.getId()" :client="someClient" @toggle-client="onSelectClient(someClient.getId())"/>
        </tbody>
    </table>
</template>
