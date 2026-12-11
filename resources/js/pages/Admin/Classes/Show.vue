<script setup lang="ts">
import { Head, Link, router, useForm } from '@inertiajs/vue3';
import { UserMinus, UserPlus } from '@lucide/vue';
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card';
import {
    Select,
    SelectContent,
    SelectItem,
    SelectTrigger,
    SelectValue,
} from '@/components/ui/select';
import { dashboard } from '@/routes';
import admin from '@/routes/admin';

const props = defineProps<{
    learningClass: {
        id: number;
        name: string;
        code: string;
        status: string;
        start_date: string | null;
        end_date: string | null;
        notes: string | null;
        program: { id: number; name: string; subject: { id: number; name: string } };
        students: {
            id: number;
            full_name: string;
            education_level: string;
            grade_level: string;
            pivot: { joined_at: string | null; status: string };
        }[];
    };
    availableStudents: {
        id: number;
        full_name: string;
        education_level: string;
        grade_level: string;
    }[];
}>();

defineOptions({
    layout: {
        breadcrumbs: [
            { title: 'Dashboard', href: dashboard() },
            { title: 'Kelas', href: admin.classes.index() },
            { title: 'Detail Kelas', href: '#' },
        ],
    },
});

const attachForm = useForm({
    student_id: '',
});

function addStudent() {
    if (!attachForm.student_id) return;
    attachForm.post(admin.classes.students.attach(props.learningClass.id).url, {
        onSuccess: () => attachForm.reset(),
    });
}

function removeStudent(studentId: number, studentName: string) {
    if (confirm(`Keluarkan ${studentName} dari kelas ini?`)) {
        router.delete(admin.classes.students.detach([props.learningClass.id, studentId]).url);
    }
}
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
                    {{ learningClass.program.subject.name }} · {{ learningClass.program.name }} · Kode: {{ learningClass.code }}
                </p>
            </div>
            <Button variant="outline" as-child>
                <Link :href="admin.classes.index()">Kembali ke Daftar</Link>
            </Button>
        </div>

        <Card>
            <CardHeader>
                <CardTitle class="text-base">Daftar Siswa di Kelas</CardTitle>
                <CardDescription>
                    Tambahkan atau keluarkan siswa (mendukung kelas one-on-one maupun kelompok).
                </CardDescription>
            </CardHeader>
            <CardContent class="space-y-4">
                <form v-if="availableStudents.length > 0" class="flex flex-wrap gap-2" @submit.prevent="addStudent">
                    <div class="min-w-64 flex-1">
                        <Select v-model="attachForm.student_id">
                            <SelectTrigger>
                                <SelectValue placeholder="Pilih siswa untuk ditambahkan..." />
                            </SelectTrigger>
                            <SelectContent>
                                <SelectItem v-for="s in availableStudents" :key="s.id" :value="String(s.id)">
                                    {{ s.full_name }} ({{ s.education_level }} {{ s.grade_level }})
                                </SelectItem>
                            </SelectContent>
                        </Select>
                    </div>
                    <Button type="submit" :disabled="!attachForm.student_id || attachForm.processing">
                        <UserPlus class="mr-2 h-4 w-4" />
                        Tambah Siswa
                    </Button>
                </form>

                <div
                    v-if="learningClass.students.length === 0"
                    class="rounded-lg border border-dashed p-6 text-center text-sm text-muted-foreground"
                >
                    Belum ada siswa di kelas ini.
                </div>

                <div v-else class="divide-y">
                    <div
                        v-for="s in learningClass.students"
                        :key="s.id"
                        class="flex items-center justify-between py-3 text-sm"
                    >
                        <div>
                            <Link :href="admin.students.show(s.id)" class="font-medium hover:underline">
                                {{ s.full_name }}
                            </Link>
                            <p class="text-xs text-muted-foreground">
                                {{ s.education_level }} Kelas {{ s.grade_level }}
                            </p>
                        </div>
                        <Button
                            variant="ghost"
                            size="sm"
                            @click="removeStudent(s.id, s.full_name)"
                        >
                            <UserMinus class="mr-1.5 h-4 w-4 text-destructive" />
                            Keluarkan
                        </Button>
                    </div>
                </div>
            </CardContent>
        </Card>
    </div>
</template>
