<script setup>

import AuthenticatedLayout from "@/Layouts/AuthenticatedLayout.vue";
const items = [
    {
        Fecha_Matricula: '15/04/2025',
        Estado: 'Inscrito',
        Promedio_Final: '80',
        Estudiante: 'S001',

    },
    {
        Fecha_Matricula: '25/04/2025',
        Estado: 'Inscrito',
        Promedio_Final: '85',
        Estudiante: 'S002',

    },
    {
        Fecha_Matricula: '15/07/2025',
        Estado: 'Inscrito',
        Promedio_Final: '95',
        Estudiante: 'S003',

    },
    {
        Fecha_Matricula: '15/08/2025',
        Estado: 'Inscrito',
        Promedio_Final: '80',
        Estudiante: 'S004',

    },
    {
        Fecha_Matricula: '15/06/2025',
        Estado: 'Retirado',
        Promedio_Final: '20',
        Estudiante: 'S005',

    },
    {
        Fecha_Matricula: '15/04/2025',
        Estado: 'Finalizado',
        Promedio_Final: '84',
        Estudiante: 'S006',

    },
    {
        Fecha_Matricula: '15/04/2025',
        Estado: 'Inscrito',
        Promedio_Final: '63',
        Estudiante: 'S007',

    },
    {
        Fecha_Matricula: '15/04/2025',
        Estado: 'Finalizado',
        Promedio_Final: '98',
        Estudiante: 'S008',

    },
    {
        Fecha_Matricula: '15/08/2025',
        Estado: 'Inscrito',
        Promedio_Final: '80',
        Estudiante: 'S009',

    },
    {
        Fecha_Matricula: '15/04/2025',
        Estado: 'Inscrito',
        Promedio_Final: '80',
        Estudiante: 'S010',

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
            :href="route('enrrollment.create')"
            padding="extra-large"
        >
            Crear Curso
        </v-btn>
    </div>

    </AuthenticatedLayout>
</template>

<style scoped>

</style>
