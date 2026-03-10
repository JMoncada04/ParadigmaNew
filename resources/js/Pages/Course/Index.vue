<script setup>

import AuthenticatedLayout from "@/Layouts/AuthenticatedLayout.vue";

const items = [
    {
        Nombre: 'Desarrolo de Software',
        Codigo: '001',
        Descripcion: 'DesarrolLo de Programas',
        Creditos: '4',
        Docente: 'D03',
        Periodo: 'Tercero',
        Capacidad: '25',
        Estado: 'Activo',


    },
    {
        Nombre: 'Matematicas',
        Codigo: '002',
        Descripcion: 'Resolucion de problemas matematicos',
        Creditos: '3',
        Docente: 'D06',
        Periodo: 'Primero',
        Capacidad: '50',
        Estado: 'Activa',


    },
    {
        Nombre: 'Español',
        Codigo: '003',
        Descripcion: 'Interpretacion del Lenguaje',
        Creditos: '3',
        Docente: 'D07',
        Periodo: 'Primero',
        Capacidad: '50',
        Estado: 'Inactiva',


    },
    {
        Nombre: 'Filosofia',
        Codigo: '004',
        Descripcion: 'Por que?',
        Creditos: '3',
        Docente: 'D09',
        Periodo: 'Primero',
        Capacidad: '50',
        Estado: 'Activa',


    },
    {
        Nombre: 'Programacion Movil II',
        Codigo: '005',
        Descripcion: 'Desarrolo de aplicaciones moviles',
        Creditos: '3',
        Docente: 'D01',
        Periodo: 'Primero',
        Capacidad: '15',
        Estado: 'Activa',


    },
    {
        Nombre: 'Calculo I',
        Codigo: '006',
        Descripcion: 'Derivadas, Introduccion Antiderivada',
        Creditos: '3',
        Docente: 'D02',
        Periodo: 'Primero',
        Capacidad: '50',
        Estado: 'Activa',


    },
    {
        Nombre: 'Redes I',
        Codigo: '007',
        Descripcion: 'Conceptos de redes',
        Creditos: '4',
        Docente: 'D10',
        Periodo: 'Tercero',
        Capacidad: '20',
        Estado: 'Inactiva',


    },
    {
        Nombre: 'Historia de Honduras',
        Codigo: '008',
        Descripcion: 'Hechos Historicos de Honsuras',
        Creditos: '3',
        Docente: 'D07',
        Periodo: 'Primero',
        Capacidad: '50',
        Estado: 'Activa',


    },
    {
        Nombre: 'Sociologia',
        Codigo: '009',
        Descripcion: 'Conceptos Sociologicos',
        Creditos: '3',
        Docente: 'D07',
        Periodo: 'Segundo',
        Capacidad: '50',
        Estado: 'Activa',


    },
    {
        Nombre: 'Ecuaciones Diferenciales',
        Codigo: '010',
        Descripcion: 'Filtro de la Ingenieria',
        Creditos: '3',
        Docente: 'D02',
        Periodo: 'Tercero',
        Capacidad: '30',
        Estado: 'Activa',


    },

]
</script>

<template>
<AuthenticatedLayout>
    <v-data-table :items="items"></v-data-table>

    <div class="d-flex justify-center pa-6">
        <v-btn
            color="white"
            variant="elevated"
            :href="route('course.create')"
            padding="extra-large"
        >
            Crear Curso
        </v-btn>
    </div>

</AuthenticatedLayout>
</template>

<style scoped>

</style>
