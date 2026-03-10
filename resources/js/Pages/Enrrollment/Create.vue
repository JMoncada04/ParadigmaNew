<script setup>

import {ref} from "vue";
import AuthenticatedLayout from "@/Layouts/AuthenticatedLayout.vue";

const Fecha_Matricula = ref('')
const Estado = ref('')
const Promedio_Final = ref('')
const Estudiante = ref('')

const estados = ref(['finalizado', 'retirado','inscrito'])
</script>

<template>
    <<AuthenticatedLayout>
    <v-container>
        <form @submit.prevent="submit">
            <v-text-field
                v-model="Fecha_Matricula"
                label="Nombre del Curso"
            ></v-text-field>

            <v-text-field
                v-model="Promedio_Final"
                label="Código"
            ></v-text-field>

            <v-text-field
                v-model="Estudiante"
                label="Descripción"
            ></v-text-field>

            <v-select
                v-model="Estado"
                :items="estados"
                label="Estado"
            ></v-select>


        </form>
    </v-container>
</AuthenticatedLayout>
</template>

<style scoped>

</style>
