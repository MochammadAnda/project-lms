<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card';
import { dashboard } from '@/routes';
import student from '@/routes/student';

defineProps<{
    learningClass: {
        id: number;
        name: string;
        code: string;
        status: string;
        notes: string | null;
        program: { name: string; learning_target: string | null; subject: { name: string } };
    };
}>();

defineOptions({
    layout: {
        breadcrumbs: [
            { title: 'Dashboard', href: dashboard() },
            { title: 'Kelas Saya', href: student.classes.index() },
            { title: 'Detail Kelas', href: '#' },
        ],
    },
});
</script>

<template>
    <Head :title="learningClass.name" />

    <div class="flex flex-1 flex-col gap-6 p-4 md:p-6">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <div class="flex items-center gap-2">
                    <h1 class="text-2xl font-semibold tracking-tight">{{ learningClass.name }}</h1>
                    <Badge>{{ learningClass.status }}</Badge>
                </div>
                <p class="text-sm text-muted-foreground">
                    {{ learningClass.program.subject.name }} · {{ learningClass.program.name }}
                </p>
            </div>
            <Button variant="outline" as-child>
                <Link :href="student.classes.index()">Kembali</Link>
            </Button>
        </div>

        <Card>
            <CardHeader>
                <CardTitle class="text-base">Informasi Program</CardTitle>
            </CardHeader>
            <CardContent class="space-y-2 text-sm">
                <p><span class="text-muted-foreground">Kode Kelas:</span> {{ learningClass.code }}</p>
                <p v-if="learningClass.program.learning_target">
                    <span class="text-muted-foreground">Target Belajar:</span> {{ learningClass.program.learning_target }}
                </p>
                <p v-if="learningClass.notes">
                    <span class="text-muted-foreground">Catatan:</span> {{ learningClass.notes }}
                </p>
            </CardContent>
        </Card>
    </div>
</template>
