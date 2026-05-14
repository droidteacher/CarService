<script setup lang="ts">

import ClientList from '@/components/ClientList.vue';
import SearchForm from '@/components/SearchForm.vue';

</script>


<template>

    <div
        class="flex w-full items-center justify-center opacity-100 transition-opacity duration-750 lg:grow starting:opacity-0">

        <main>
            <div class="bg-lime-50 p-4">
                <SearchForm />
            </div>


            <div class="flex flex-col items-center">
                <h1 class="pt-4">Welcome to Car Service</h1>
                <p class="text-base italic text-black pb-4">Click client names below to reveal cars and services.</p>
                <ClientList />
            </div>
        </main>
    </div>
</template>
