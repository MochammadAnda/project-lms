<script setup lang="ts">
import { Head, Link, useForm } from '@inertiajs/vue3';
import { Download } from '@lucide/vue';
import { ref } from 'vue';
import InputError from '@/components/InputError.vue';
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card';
import {
    Dialog,
    DialogContent,
    DialogFooter,
    DialogHeader,
    DialogTitle,
} from '@/components/ui/dialog';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { dashboard } from '@/routes';
import admin from '@/routes/admin';

interface SubmissionRow {
    id: number;
    answer_text: string | null;
    file_path: string | null;
    file_name: string | null;
    submitted_at: string | null;
    status: string;
    score: number | null;
    feedback: string | null;
    student: { id: number; full_name: string; education_level: string; grade_level: string };
}

const props = defineProps<{
    assignment: {
        id: number;
        title: string;
        instructions: string | null;
        due_at: string | null;
        max_score: number;
        status: string;
        learning_class: { name: string; program: { subject: { name: string } } };
        submissions: SubmissionRow[];
    };
}>();

defineOptions({
    layout: {
        breadcrumbs: [
            { title: 'Dashboard', href: dashboard() },
            { title: 'Tugas & Nilai', href: admin.assignments.index() },
            { title: 'Detail Tugas', href: '#' },
        ],
    },
});

const gradeDialog = ref(false);
const activeSubmission = ref<SubmissionRow | null>(null);

const gradeForm = useForm({
    score: 0,
    feedback: '',
});

function openGrade(sub: SubmissionRow) {
    activeSubmission.value = sub;
    gradeForm.score = sub.score ?? props.assignment.max_score;
    gradeForm.feedback = sub.feedback ?? '';
    gradeForm.clearErrors();
    gradeDialog.value = true;
}

function submitGrade() {
    if (!activeSubmission.value) return;
    gradeForm.post(admin.submissions.grade(activeSubmission.value.id).url, {
        onSuccess: () => (gradeDialog.value = false),
    });
}
</script>

<template>
    <Head :title="assignment.title" />

    <div class="flex flex-1 flex-col gap-6 p-4 md:p-6">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-semibold tracking-tight">{{ assignment.title }}</h1>
                <p class="text-sm text-muted-foreground">
                    {{ assignment.learning_class.name }} · {{ assignment.learning_class.program.subject.name }}
                </p>
            </div>
            <Button variant="outline" as-child>
                <Link :href="admin.assignments.index()">Kembali</Link>
            </Button>
        </div>

        <Card v-if="assignment.instructions">
            <CardHeader>
                <CardTitle class="text-base">Instruksi Tugas</CardTitle>
            </CardHeader>
            <CardContent class="whitespace-pre-line text-sm">
                {{ assignment.instructions }}
            </CardContent>
        </Card>

        <Card>
            <CardHeader>
                <CardTitle class="text-base">Pengumpulan Siswa</CardTitle>
                <CardDescription>Nilai maksimal: {{ assignment.max_score }}</CardDescription>
            </CardHeader>
            <CardContent>
                <div
                    v-if="assignment.submissions.length === 0"
                    class="rounded-lg border border-dashed p-6 text-center text-sm text-muted-foreground"
                >
                    Belum ada siswa yang mengumpulkan tugas ini.
                </div>
                <div v-else class="divide-y">
                    <div
                        v-for="sub in assignment.submissions"
                        :key="sub.id"
                        class="flex flex-wrap items-start justify-between gap-4 py-4 text-sm"
                    >
                        <div class="space-y-1">
                            <div class="flex items-center gap-2">
                                <span class="font-medium">{{ sub.student.full_name }}</span>
                                <Badge :variant="sub.status === 'graded' ? 'default' : 'secondary'">
                                    {{ sub.status === 'graded' ? `Nilai: ${sub.score}` : 'Menunggu Nilai' }}
                                </Badge>
                            </div>
                            <p v-if="sub.answer_text" class="max-w-2xl whitespace-pre-line text-muted-foreground">
                                {{ sub.answer_text }}
                            </p>
                            <p v-if="sub.feedback" class="text-xs text-muted-foreground">
                                Feedback: {{ sub.feedback }}
                            </p>
                        </div>
                        <div class="flex items-center gap-2">
                            <Button v-if="sub.file_path" variant="outline" size="sm" as-child>
                                <a :href="admin.submissions.download(sub.id).url">
                                    <Download class="mr-1.5 h-4 w-4" />
                                    {{ sub.file_name ?? 'File' }}
                                </a>
                            </Button>
                            <Button size="sm" @click="openGrade(sub)">
                                {{ sub.status === 'graded' ? 'Edit Nilai' : 'Beri Nilai' }}
                            </Button>
                        </div>
                    </div>
                </div>
            </CardContent>
        </Card>

        <Dialog v-model:open="gradeDialog">
            <DialogContent>
                <DialogHeader>
                    <DialogTitle>Penilaian — {{ activeSubmission?.student.full_name }}</DialogTitle>
                </DialogHeader>
                <form class="space-y-4" @submit.prevent="submitGrade">
                    <div class="space-y-1.5">
                        <Label for="grade_score">Nilai (0 - {{ assignment.max_score }}) *</Label>
                        <Input
                            id="grade_score"
                            v-model.number="gradeForm.score"
                            type="number"
                            step="0.01"
                            min="0"
                            :max="assignment.max_score"
                            required
                        />
                        <InputError :message="gradeForm.errors.score" />
                    </div>
                    <div class="space-y-1.5">
                        <Label for="grade_feedback">Feedback Tutor</Label>
                        <textarea
                            id="grade_feedback"
                            v-model="gradeForm.feedback"
                            rows="3"
                            class="w-full rounded-md border border-input bg-transparent px-3 py-2 text-sm shadow-xs"
                        />
                        <InputError :message="gradeForm.errors.feedback" />
                    </div>
                    <DialogFooter>
                        <Button type="button" variant="outline" @click="gradeDialog = false">Batal</Button>
                        <Button type="submit" :disabled="gradeForm.processing">Simpan Nilai</Button>
                    </DialogFooter>
                </form>
            </DialogContent>
        </Dialog>
    </div>
</template>
