<script setup lang="ts">

import ClientList from '@/components/ClientList.vue';
import SearchForm from '@/components/SearchForm.vue';

</script>


<template>

    <div
        class="flex w-full items-center justify-center opacity-100 transition-opacity duration-750 lg:grow starting:opacity-0">

        <main>
            <SearchForm />
            <h1>Welcome to Car Service</h1>
            <h3>Click client names below to reveal cars and services.</h3>
            <ClientList />
        </main>
    </div>
</template>
