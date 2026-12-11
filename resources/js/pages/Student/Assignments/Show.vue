<script setup lang="ts">
import { Head, Link, useForm } from '@inertiajs/vue3';
import { Download } from '@lucide/vue';
import InputError from '@/components/InputError.vue';
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { dashboard } from '@/routes';
import { attachment } from '@/routes/assignments';
import student from '@/routes/student';

const props = defineProps<{
    assignment: {
        id: number;
        title: string;
        instructions: string | null;
        due_at: string | null;
        max_score: number;
        attachment_path: string | null;
        attachment_name: string | null;
        status: string;
        learning_class: { name: string; program: { subject: { name: string } } };
    };
    submission: {
        id: number;
        answer_text: string | null;
        file_name: string | null;
        submitted_at: string | null;
        status: string;
        score: number | null;
        feedback: string | null;
    } | null;
}>();

defineOptions({
    layout: {
        breadcrumbs: [
            { title: 'Dashboard', href: dashboard() },
            { title: 'Tugas & Nilai', href: student.assignments.index() },
            { title: 'Detail Tugas', href: '#' },
        ],
    },
});

const form = useForm({
    answer_text: props.submission?.answer_text ?? '',
    file: null as File | null,
});

function submit() {
    form.post(student.assignments.submit(props.assignment.id).url, {
        forceFormData: true,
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
                <Link :href="student.assignments.index()">Kembali</Link>
            </Button>
        </div>

        <div class="grid gap-6 lg:grid-cols-2">
            <Card>
                <CardHeader>
                    <CardTitle class="text-base">Instruksi</CardTitle>
                    <CardDescription>
                        Tenggat: {{ assignment.due_at ? assignment.due_at.slice(0, 16).replace('T', ' ') : 'Tanpa tenggat' }}
                        · Nilai Maksimal: {{ assignment.max_score }}
                    </CardDescription>
                </CardHeader>
                <CardContent class="space-y-4">
                    <div class="prose-reading whitespace-pre-line text-foreground">
                        {{ assignment.instructions ?? 'Tidak ada instruksi tambahan.' }}
                    </div>
                    <Button v-if="assignment.attachment_path" variant="outline" size="sm" as-child>
                        <a :href="attachment(assignment.id).url">
                            <Download class="mr-2 h-4 w-4" />
                            Unduh Lampiran ({{ assignment.attachment_name ?? 'File Soal' }})
                        </a>
                    </Button>
                </CardContent>
            </Card>

            <Card>
                <CardHeader>
                    <div class="flex items-center justify-between">
                        <CardTitle class="text-base">Pengumpulan & Nilai</CardTitle>
                        <Badge v-if="submission?.status === 'graded'" variant="success">
                            Nilai: {{ submission.score }} / {{ assignment.max_score }}
                        </Badge>
                        <Badge v-else-if="submission" variant="info">Sudah Dikumpulkan</Badge>
                    </div>
                </CardHeader>
                <CardContent class="space-y-4">
                    <div v-if="submission?.feedback" class="rounded-lg border bg-muted/50 p-3 text-sm">
                        <p class="font-medium">Feedback Tutor:</p>
                        <p class="mt-1 text-muted-foreground">{{ submission.feedback }}</p>
                    </div>

                    <form class="space-y-4" @submit.prevent="submit">
                        <div class="space-y-1.5">
                            <Label for="sub_text">Jawaban Teks</Label>
                            <textarea
                                id="sub_text"
                                v-model="form.answer_text"
                                rows="4"
                                class="w-full rounded-md border border-input bg-transparent px-3 py-2 text-sm shadow-xs"
                                placeholder="Tulis jawaban Anda di sini..."
                            />
                            <InputError :message="form.errors.answer_text" />
                        </div>

                        <div class="space-y-1.5">
                            <Label for="sub_file">Unggah File Jawaban (Opsional, maks 10MB)</Label>
                            <Input
                                id="sub_file"
                                type="file"
                                @change="(e: Event) => (form.file = (e.target as HTMLInputElement).files?.[0] ?? null)"
                            />
                            <p v-if="submission?.file_name" class="text-xs text-muted-foreground">
                                File saat ini: {{ submission.file_name }}
                            </p>
                            <InputError :message="form.errors.file" />
                        </div>

                        <Button type="submit" :disabled="form.processing || assignment.status === 'closed'" class="w-full">
                            {{ form.processing ? 'Mengirim...' : (submission ? 'Perbarui Jawaban' : 'Kumpulkan Tugas') }}
                        </Button>
                    </form>
                </CardContent>
            </Card>
        </div>
    </div>
</template>
