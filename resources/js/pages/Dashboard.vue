<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import {
    BookOpen,
    CalendarDays,
    CheckSquare,
    ClipboardCheck,
    GraduationCap,
    Users,
} from '@lucide/vue';
import { Badge } from '@/components/ui/badge';
import {
    Card,
    CardContent,
    CardDescription,
    CardHeader,
    CardTitle,
} from '@/components/ui/card';
import { dashboard } from '@/routes';

defineOptions({
    layout: {
        breadcrumbs: [
            {
                title: 'Dashboard',
                href: dashboard(),
            },
        ],
    },
});

interface AdminStats {
    activeStudents: number;
    activeClasses: number;
    unrecordedMeetings: number;
    ungradedSubmissions: number;
}

interface StudentStats {
    enrolledClasses: number;
    activeAssignments: number;
    attendanceRate: number | null;
    averageScore: number | null;
}

interface MeetingItem {
    id: number;
    class_name: string;
    subject_name: string;
    meeting_date: string;
    start_time: string;
    end_time: string;
    method: string;
    status: string;
}

interface Props {
    role: 'admin' | 'tutor' | 'student' | 'parent';
    adminStats?: AdminStats;
    todayMeetings?: MeetingItem[];
    studentProfile?: {
        id: number;
        full_name: string;
        education_level: string;
        grade_level: string;
    } | null;
    studentStats?: StudentStats;
    upcomingMeetings?: MeetingItem[];
    enrolledClasses?: { id: number; name: string; program_name: string; subject_name: string }[];
    recentMaterials?: { id: number; title: string; class_name: string; type: string }[];
    activeAssignments?: { id: number; title: string; class_name: string; due_at: string | null }[];
    recentGrades?: { id: number; title: string; score: number; feedback: string | null }[];
}

defineProps<Props>();
</script>

<template>
    <Head title="Dashboard" />

    <div class="flex h-full flex-1 flex-col gap-6 p-4 md:p-6">
        <template v-if="role === 'admin' || role === 'tutor'">
            <div class="flex flex-col gap-1">
                <h1 class="text-2xl font-semibold tracking-tight">Dashboard Operasional</h1>
                <p class="text-sm text-muted-foreground">
                    Ringkasan kegiatan les akademik private hari ini.
                </p>
            </div>

            <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                <Card>
                    <CardHeader class="flex flex-row items-center justify-between space-y-0 pb-2">
                        <CardTitle class="text-sm font-medium text-muted-foreground">Siswa Aktif</CardTitle>
                        <div class="rounded-lg bg-[#EEF2FF] p-2 text-[#4F46E5] dark:bg-indigo-950 dark:text-indigo-300">
                            <Users class="h-4 w-4" />
                        </div>
                    </CardHeader>
                    <CardContent>
                        <div class="text-2xl font-bold">{{ adminStats?.activeStudents ?? 0 }}</div>
                        <p class="text-xs text-muted-foreground">Siswa terdaftar aktif</p>
                    </CardContent>
                </Card>

                <Card>
                    <CardHeader class="flex flex-row items-center justify-between space-y-0 pb-2">
                        <CardTitle class="text-sm font-medium text-muted-foreground">Kelas Aktif</CardTitle>
                        <div class="rounded-lg bg-[#ECFDF5] p-2 text-[#10B981] dark:bg-emerald-950 dark:text-emerald-300">
                            <GraduationCap class="h-4 w-4" />
                        </div>
                    </CardHeader>
                    <CardContent>
                        <div class="text-2xl font-bold">{{ adminStats?.activeClasses ?? 0 }}</div>
                        <p class="text-xs text-muted-foreground">Kelas sedang berjalan</p>
                    </CardContent>
                </Card>

                <Card>
                    <CardHeader class="flex flex-row items-center justify-between space-y-0 pb-2">
                        <CardTitle class="text-sm font-medium text-muted-foreground">Belum Presensi</CardTitle>
                        <div class="rounded-lg bg-[#FFFBEB] p-2 text-[#F59E0B] dark:bg-amber-950 dark:text-amber-300">
                            <ClipboardCheck class="h-4 w-4" />
                        </div>
                    </CardHeader>
                    <CardContent>
                        <div class="text-2xl font-bold">{{ adminStats?.unrecordedMeetings ?? 0 }}</div>
                        <p class="text-xs text-muted-foreground">Pertemuan menunggu presensi</p>
                    </CardContent>
                </Card>

                <Card>
                    <CardHeader class="flex flex-row items-center justify-between space-y-0 pb-2">
                        <CardTitle class="text-sm font-medium text-muted-foreground">Tugas Perlu Dinilai</CardTitle>
                        <div class="rounded-lg bg-[#F0F9FF] p-2 text-[#0EA5E9] dark:bg-sky-950 dark:text-sky-300">
                            <CheckSquare class="h-4 w-4" />
                        </div>
                    </CardHeader>
                    <CardContent>
                        <div class="text-2xl font-bold">{{ adminStats?.ungradedSubmissions ?? 0 }}</div>
                        <p class="text-xs text-muted-foreground">Pengumpulan belum dinilai</p>
                    </CardContent>
                </Card>
            </div>

            <Card>
                <CardHeader>
                    <CardTitle class="flex items-center gap-2 text-base">
                        <CalendarDays class="h-4 w-4" />
                        Jadwal Pertemuan Hari Ini
                    </CardTitle>
                    <CardDescription>Daftar sesi belajar yang dijadwalkan hari ini.</CardDescription>
                </CardHeader>
                <CardContent>
                    <div
                        v-if="!todayMeetings || todayMeetings.length === 0"
                        class="rounded-lg border border-dashed p-6 text-center text-sm text-muted-foreground"
                    >
                        Belum ada jadwal pertemuan untuk hari ini.
                    </div>
                    <div v-else class="divide-y">
                        <div
                            v-for="meeting in todayMeetings"
                            :key="meeting.id"
                            class="flex flex-wrap items-center justify-between gap-2 py-3"
                        >
                            <div>
                                <p class="font-medium">{{ meeting.class_name }}</p>
                                <p class="text-xs text-muted-foreground">{{ meeting.subject_name }}</p>
                            </div>
                            <div class="flex items-center gap-2">
                                <span class="text-sm">{{ meeting.start_time }} - {{ meeting.end_time }}</span>
                                <Badge variant="outline">{{ meeting.method }}</Badge>
                            </div>
                        </div>
                    </div>
                </CardContent>
            </Card>
        </template>

        <template v-else>
            <div class="flex flex-col gap-1">
                <h1 class="text-2xl font-semibold tracking-tight">
                    Selamat Datang{{ studentProfile ? `, ${studentProfile.full_name}` : '' }}
                </h1>
                <p class="text-sm text-muted-foreground">
                    <template v-if="studentProfile">
                        {{ studentProfile.education_level }} Kelas {{ studentProfile.grade_level }} — Ringkasan belajar Anda.
                    </template>
                    <template v-else>
                        Ringkasan aktivitas belajar Anda.
                    </template>
                </p>
            </div>

            <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                <Card>
                    <CardHeader class="flex flex-row items-center justify-between space-y-0 pb-2">
                        <CardTitle class="text-sm font-medium">Kelas Diikuti</CardTitle>
                        <GraduationCap class="h-4 w-4 text-muted-foreground" />
                    </CardHeader>
                    <CardContent>
                        <div class="text-2xl font-bold">{{ studentStats?.enrolledClasses ?? 0 }}</div>
                        <p class="text-xs text-muted-foreground">Program aktif</p>
                    </CardContent>
                </Card>

                <Card>
                    <CardHeader class="flex flex-row items-center justify-between space-y-0 pb-2">
                        <CardTitle class="text-sm font-medium">Tugas Aktif</CardTitle>
                        <CheckSquare class="h-4 w-4 text-muted-foreground" />
                    </CardHeader>
                    <CardContent>
                        <div class="text-2xl font-bold">{{ studentStats?.activeAssignments ?? 0 }}</div>
                        <p class="text-xs text-muted-foreground">Belum dikumpulkan</p>
                    </CardContent>
                </Card>

                <Card>
                    <CardHeader class="flex flex-row items-center justify-between space-y-0 pb-2">
                        <CardTitle class="text-sm font-medium">Kehadiran</CardTitle>
                        <ClipboardCheck class="h-4 w-4 text-muted-foreground" />
                    </CardHeader>
                    <CardContent>
                        <div class="text-2xl font-bold">
                            {{ studentStats?.attendanceRate !== null && studentStats?.attendanceRate !== undefined ? `${studentStats.attendanceRate}%` : '-' }}
                        </div>
                        <p class="text-xs text-muted-foreground">Persentase hadir</p>
                    </CardContent>
                </Card>

                <Card>
                    <CardHeader class="flex flex-row items-center justify-between space-y-0 pb-2">
                        <CardTitle class="text-sm font-medium">Rata-rata Nilai</CardTitle>
                        <BookOpen class="h-4 w-4 text-muted-foreground" />
                    </CardHeader>
                    <CardContent>
                        <div class="text-2xl font-bold">
                            {{ studentStats?.averageScore !== null && studentStats?.averageScore !== undefined ? studentStats.averageScore : '-' }}
                        </div>
                        <p class="text-xs text-muted-foreground">Dari tugas yang dinilai</p>
                    </CardContent>
                </Card>
            </div>

            <div class="grid gap-4 lg:grid-cols-2">
                <Card>
                    <CardHeader>
                        <CardTitle class="flex items-center gap-2 text-base">
                            <CalendarDays class="h-4 w-4" />
                            Jadwal Les Berikutnya
                        </CardTitle>
                    </CardHeader>
                    <CardContent>
                        <div
                            v-if="!upcomingMeetings || upcomingMeetings.length === 0"
                            class="rounded-lg border border-dashed p-6 text-center text-sm text-muted-foreground"
                        >
                            Belum ada jadwal pertemuan mendatang.
                        </div>
                        <div v-else class="divide-y">
                            <div
                                v-for="meeting in upcomingMeetings"
                                :key="meeting.id"
                                class="flex items-center justify-between py-3"
                            >
                                <div>
                                    <p class="font-medium">{{ meeting.class_name }}</p>
                                    <p class="text-xs text-muted-foreground">
                                        {{ meeting.meeting_date }} · {{ meeting.start_time }} - {{ meeting.end_time }}
                                    </p>
                                </div>
                                <Badge variant="outline">{{ meeting.method }}</Badge>
                            </div>
                        </div>
                    </CardContent>
                </Card>

                <Card>
                    <CardHeader>
                        <CardTitle class="flex items-center gap-2 text-base">
                            <CheckSquare class="h-4 w-4" />
                            Tugas & Nilai Terbaru
                        </CardTitle>
                    </CardHeader>
                    <CardContent>
                        <div
                            v-if="(!activeAssignments || activeAssignments.length === 0) && (!recentGrades || recentGrades.length === 0)"
                            class="rounded-lg border border-dashed p-6 text-center text-sm text-muted-foreground"
                        >
                            Belum ada tugas aktif atau nilai terbaru.
                        </div>
                        <div v-else class="space-y-4">
                            <div v-if="activeAssignments && activeAssignments.length > 0" class="space-y-2">
                                <p class="text-xs font-medium uppercase text-muted-foreground">Tugas Aktif</p>
                                <div
                                    v-for="item in activeAssignments"
                                    :key="`a-${item.id}`"
                                    class="flex items-center justify-between rounded-md border p-2.5 text-sm"
                                >
                                    <div>
                                        <p class="font-medium">{{ item.title }}</p>
                                        <p class="text-xs text-muted-foreground">{{ item.class_name }}</p>
                                    </div>
                                    <span class="text-xs text-muted-foreground">{{ item.due_at ?? 'Tanpa tenggat' }}</span>
                                </div>
                            </div>
                            <div v-if="recentGrades && recentGrades.length > 0" class="space-y-2">
                                <p class="text-xs font-medium uppercase text-muted-foreground">Nilai Terbaru</p>
                                <div
                                    v-for="grade in recentGrades"
                                    :key="`g-${grade.id}`"
                                    class="flex items-center justify-between rounded-md border p-2.5 text-sm"
                                >
                                    <p class="font-medium">{{ grade.title }}</p>
                                    <Badge>{{ grade.score }}</Badge>
                                </div>
                            </div>
                        </div>
                    </CardContent>
                </Card>
            </div>
        </template>
    </div>
</template>
