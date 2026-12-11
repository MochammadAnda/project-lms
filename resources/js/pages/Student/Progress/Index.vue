<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { Award, ClipboardCheck } from '@lucide/vue';
import { Badge } from '@/components/ui/badge';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card';
import { dashboard } from '@/routes';
import student from '@/routes/student';

defineOptions({
    layout: {
        breadcrumbs: [
            { title: 'Dashboard', href: dashboard() },
            { title: 'Nilai & Progress', href: student.progress.index() },
        ],
    },
});

defineProps<{
    attendanceSummary: {
        total: number;
        hadir: number;
        izin: number;
        sakit: number;
        alpha: number;
        rate: number | null;
    };
    recentAttendances: {
        id: number;
        status: string;
        notes: string | null;
        meeting_date: string;
        class_name: string;
        subject_name: string;
    }[];
    gradedSubmissions: {
        id: number;
        assignment_id: number;
        assignment_title: string;
        max_score: number;
        score: number;
        feedback: string | null;
        graded_at: string | null;
        class_name: string;
        subject_name: string;
    }[];
    averageScore: number | null;
}>();
</script>

<template>
    <Head title="Nilai & Progress Belajar" />

    <div class="flex flex-1 flex-col gap-6 p-4 md:p-6">
        <div>
            <h1 class="text-2xl font-semibold tracking-tight">Nilai & Progress Belajar</h1>
            <p class="text-sm text-muted-foreground">Rekap kehadiran pertemuan dan hasil penilaian tugas Anda.</p>
        </div>

        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
            <Card>
                <CardHeader class="pb-2">
                    <CardTitle class="text-sm font-medium text-muted-foreground">Tingkat Kehadiran</CardTitle>
                </CardHeader>
                <CardContent>
                    <div class="text-2xl font-bold">
                        {{ attendanceSummary.rate !== null ? `${attendanceSummary.rate}%` : '-' }}
                    </div>
                    <p class="text-xs text-muted-foreground">
                        {{ attendanceSummary.hadir }} hadir dari {{ attendanceSummary.total }} pertemuan
                    </p>
                </CardContent>
            </Card>
            <Card>
                <CardHeader class="pb-2">
                    <CardTitle class="text-sm font-medium text-muted-foreground">Rata-rata Nilai</CardTitle>
                </CardHeader>
                <CardContent>
                    <div class="text-2xl font-bold">{{ averageScore ?? '-' }}</div>
                    <p class="text-xs text-muted-foreground">{{ gradedSubmissions.length }} tugas dinilai</p>
                </CardContent>
            </Card>
            <Card>
                <CardHeader class="pb-2">
                    <CardTitle class="text-sm font-medium text-muted-foreground">Izin / Sakit</CardTitle>
                </CardHeader>
                <CardContent>
                    <div class="text-2xl font-bold">{{ attendanceSummary.izin + attendanceSummary.sakit }}</div>
                    <p class="text-xs text-muted-foreground">
                        {{ attendanceSummary.izin }} izin · {{ attendanceSummary.sakit }} sakit
                    </p>
                </CardContent>
            </Card>
            <Card>
                <CardHeader class="pb-2">
                    <CardTitle class="text-sm font-medium text-muted-foreground">Tanpa Keterangan</CardTitle>
                </CardHeader>
                <CardContent>
                    <div class="text-2xl font-bold">{{ attendanceSummary.alpha }}</div>
                    <p class="text-xs text-muted-foreground">Pertemuan alpha</p>
                </CardContent>
            </Card>
        </div>

        <div class="grid gap-6 lg:grid-cols-2">
            <Card>
                <CardHeader>
                    <CardTitle class="flex items-center gap-2 text-base">
                        <Award class="h-4 w-4 text-primary" />
                        Riwayat Nilai Tugas
                    </CardTitle>
                    <CardDescription>Daftar tugas yang sudah dinilai tutor.</CardDescription>
                </CardHeader>
                <CardContent>
                    <div
                        v-if="gradedSubmissions.length === 0"
                        class="rounded-lg border border-dashed p-6 text-center text-sm text-muted-foreground"
                    >
                        Belum ada nilai tugas.
                    </div>
                    <div v-else class="divide-y">
                        <div
                            v-for="item in gradedSubmissions"
                            :key="item.id"
                            class="flex items-start justify-between gap-3 py-3 text-sm"
                        >
                            <div>
                                <Link
                                    :href="student.assignments.show(item.assignment_id)"
                                    class="font-medium hover:underline"
                                >
                                    {{ item.assignment_title }}
                                </Link>
                                <p class="text-xs text-muted-foreground">
                                    {{ item.subject_name }} · {{ item.class_name }}
                                </p>
                                <p v-if="item.feedback" class="mt-1 text-xs text-muted-foreground">
                                    Feedback: {{ item.feedback }}
                                </p>
                            </div>
                            <Badge variant="success">{{ item.score }} / {{ item.max_score }}</Badge>
                        </div>
                    </div>
                </CardContent>
            </Card>

            <Card>
                <CardHeader>
                    <CardTitle class="flex items-center gap-2 text-base">
                        <ClipboardCheck class="h-4 w-4 text-primary" />
                        Riwayat Kehadiran
                    </CardTitle>
                    <CardDescription>15 pertemuan terakhir yang tercatat.</CardDescription>
                </CardHeader>
                <CardContent>
                    <div
                        v-if="recentAttendances.length === 0"
                        class="rounded-lg border border-dashed p-6 text-center text-sm text-muted-foreground"
                    >
                        Belum ada catatan kehadiran.
                    </div>
                    <div v-else class="divide-y">
                        <div
                            v-for="att in recentAttendances"
                            :key="att.id"
                            class="flex items-center justify-between gap-3 py-3 text-sm"
                        >
                            <div>
                                <p class="font-medium">{{ att.class_name }}</p>
                                <p class="text-xs text-muted-foreground">
                                    {{ att.meeting_date }} · {{ att.subject_name }}
                                </p>
                                <p v-if="att.notes" class="text-xs text-muted-foreground">{{ att.notes }}</p>
                            </div>
                            <Badge
                                :variant="
                                    att.status === 'hadir'
                                        ? 'success'
                                        : att.status === 'alpha'
                                          ? 'destructive'
                                          : 'warning'
                                "
                            >
                                {{ att.status }}
                            </Badge>
                        </div>
                    </div>
                </CardContent>
            </Card>
        </div>
    </div>
</template>
