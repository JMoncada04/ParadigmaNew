<script setup>

import AuthenticatedLayout from "@/Layouts/AuthenticatedLayout.vue";
const items = [
    {
        Codigo_Empelado: 'African Elephant',
        Especialidad: 'Loxodonta africana',
        Fecha_Contrato: 'Herbivore',
        Estado: 'Savanna, Forests',

    },
]
</script>


<template>
    <AuthenticatedLayout>
    <v-data-table :items="items"></v-data-table>


</AuthenticatedLayout>
</template>

<style scoped>

</style>
