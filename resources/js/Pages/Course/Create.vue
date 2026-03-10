<script setup>

import AuthenticatedLayout from "@/Layouts/AuthenticatedLayout.vue";
import { ref } from 'vue'



const Nombre = ref('')
const Codigo = ref('')
const Descripcion = ref('')
const Creditos = ref('')
const Docente = ref('')
const Periodo = ref(null)
const Capacidad = ref('')
const Estado = ref('Activo')

const periodos = ref(['Primero', 'Segundo', 'Tercero'])
const estados = ref(['Activo', 'Inactivo'])




</script>

<template>
<<AuthenticatedLayout>
    <v-container>
        <form @submit.prevent="submit">
            <v-text-field
                v-model="Nombre"
                label="Nombre del Curso"
            ></v-text-field>

            <v-text-field
                v-model="Codigo"
                label="Código"
            ></v-text-field>

            <v-text-field
                v-model="Descripcion"
                label="Descripción"
            ></v-text-field>

            <v-text-field
                v-model="Docente"
                label="Docente"
            ></v-text-field>

            <v-row>
                <v-col cols="12" md="4">
                    <v-text-field
                        v-model="Creditos"
                        label="Créditos"
                        type="number"
                    ></v-text-field>
                </v-col>
                <v-col cols="12" md="4">
                    <v-select
                        v-model="Periodo"
                        :items="periodos"
                        label="Periodo"
                    ></v-select>
                </v-col>
                <v-col cols="12" md="4">
                    <v-text-field
                        v-model="Capacidad"
                        label="Capacidad"
                        type="number"
                    ></v-text-field>
                </v-col>
            </v-row>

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
