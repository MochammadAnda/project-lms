<script setup lang="ts">
import { Head, Link, useForm } from '@inertiajs/vue3';
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card';
import { Checkbox } from '@/components/ui/checkbox';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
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
    meeting: {
        id: number;
        meeting_date: string;
        start_time: string;
        end_time: string;
        status: string;
        learning_class: { name: string; program: { subject: { name: string } } };
    };
    students: {
        student_id: number;
        full_name: string;
        education_level: string;
        grade_level: string;
        status: string;
        notes: string;
    }[];
}>();

defineOptions({
    layout: {
        breadcrumbs: [
            { title: 'Dashboard', href: dashboard() },
            { title: 'Presensi', href: admin.attendances.index() },
            { title: 'Catat Presensi', href: '#' },
        ],
    },
});

const form = useForm({
    records: props.students.map((s) => ({
        student_id: s.student_id,
        full_name: s.full_name,
        education_level: s.education_level,
        grade_level: s.grade_level,
        status: s.status || 'hadir',
        notes: s.notes || '',
    })),
    mark_completed: true,
});

function submit() {
    form.post(admin.attendances.store(props.meeting.id).url);
}
</script>

<template>
    <Head title="Catat Presensi" />

    <div class="flex flex-1 flex-col gap-6 p-4 md:p-6">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-semibold tracking-tight">{{ meeting.learning_class.name }}</h1>
                <p class="text-sm text-muted-foreground">
                    {{ meeting.learning_class.program.subject.name }} · {{ meeting.meeting_date.slice(0, 10) }}
                    ({{ meeting.start_time.slice(0, 5) }} - {{ meeting.end_time.slice(0, 5) }})
                </p>
            </div>
            <Button variant="outline" as-child>
                <Link :href="admin.attendances.index()">Kembali</Link>
            </Button>
        </div>

        <Card>
            <CardHeader>
                <CardTitle class="text-base">Daftar Kehadiran Siswa</CardTitle>
            </CardHeader>
            <CardContent>
                <div
                    v-if="form.records.length === 0"
                    class="rounded-lg border border-dashed p-6 text-center text-sm text-muted-foreground"
                >
                    Belum ada siswa di kelas ini. Tambahkan siswa ke kelas terlebih dahulu.
                </div>
                <form v-else class="space-y-4" @submit.prevent="submit">
                    <div class="divide-y">
                        <div
                            v-for="record in form.records"
                            :key="record.student_id"
                            class="grid items-center gap-3 py-3 sm:grid-cols-12"
                        >
                            <div class="sm:col-span-4">
                                <p class="font-medium text-sm">{{ record.full_name }}</p>
                                <p class="text-xs text-muted-foreground">
                                    {{ record.education_level }} Kelas {{ record.grade_level }}
                                </p>
                            </div>
                            <div class="sm:col-span-3">
                                <Select v-model="record.status">
                                    <SelectTrigger><SelectValue /></SelectTrigger>
                                    <SelectContent>
                                        <SelectItem value="hadir">Hadir</SelectItem>
                                        <SelectItem value="izin">Izin</SelectItem>
                                        <SelectItem value="sakit">Sakit</SelectItem>
                                        <SelectItem value="alpha">Tanpa Keterangan</SelectItem>
                                    </SelectContent>
                                </Select>
                            </div>
                            <div class="sm:col-span-5">
                                <Input v-model="record.notes" placeholder="Catatan (opsional)" />
                            </div>
                        </div>
                    </div>

                    <div class="flex flex-wrap items-center justify-between gap-4 border-t pt-4">
                        <div class="flex items-center space-x-2">
                            <Checkbox
                                id="mark_completed"
                                :model-value="form.mark_completed"
                                @update:model-value="(val) => (form.mark_completed = Boolean(val))"
                            />
                            <Label for="mark_completed">Tandai pertemuan selesai</Label>
                        </div>
                        <Button type="submit" :disabled="form.processing">
                            {{ form.processing ? 'Menyimpan...' : 'Simpan Presensi' }}
                        </Button>
                    </div>
                </form>
            </CardContent>
        </Card>
    </div>
</template>
