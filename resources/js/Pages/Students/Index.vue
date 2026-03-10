<script setup>
import AuthenticatedLayout from "@/Layouts/AuthenticatedLayout.vue";

const items = [
    {
        Codigo_Estudiante: 'African Elephant',
        Nombre: 'Loxodonta africana',
        Correo: 'Herbivore',
        Semestre: 'Savanna, Forests',
        Estado: 'Savanna, Forests',
        Id_de_Facultad: 'Savanna, Forests',


    },
    // ... more items
]
</script>

<template>
    <AuthenticatedLayout>
        <v-data-table :items="items"></v-data-table>


    </AuthenticatedLayout>




</template>

<style scoped>

</style>
