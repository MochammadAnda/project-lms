<script setup lang="ts">
import { Head, Link, router, useForm } from '@inertiajs/vue3';
import { CalendarDays, CalendarPlus, ClipboardCheck, Pencil, Plus, Trash2, XCircle } from '@lucide/vue';
import { computed, ref, watch } from 'vue';
import InputError from '@/components/InputError.vue';
import Pagination, { type PaginationLink } from '@/components/Pagination.vue';
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card';
import {
    Dialog,
    DialogContent,
    DialogFooter,
    DialogHeader,
    DialogTitle,
} from '@/components/ui/dialog';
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

defineOptions({
    layout: {
        breadcrumbs: [
            { title: 'Dashboard', href: dashboard() },
            { title: 'Jadwal & Pertemuan', href: admin.meetings.index() },
        ],
    },
});

interface StudentOption {
    id: number;
    full_name: string;
}

interface ClassOption {
    id: number;
    name: string;
    code: string;
    students: StudentOption[];
}

interface MeetingRow {
    id: number;
    class_id: number;
    student_id: number | null;
    meeting_date: string;
    start_time: string;
    end_time: string;
    method: string;
    location_or_link: string | null;
    status: string;
    notes: string | null;
    attendances_count: number;
    student: { id: number; full_name: string } | null;
    learning_class: { id: number; name: string; code: string; program: { subject: { name: string } } };
}

const props = defineProps<{
    meetings: {
        data: MeetingRow[];
        links: PaginationLink[];
        from: number | null;
        to: number | null;
        total: number;
    };
    classes: ClassOption[];
    filters: { class_id: string; status: string; date: string };
}>();

const classId = ref(props.filters.class_id || 'all');
const status = ref(props.filters.status || 'all');
const date = ref(props.filters.date);

watch([classId, status, date], () => {
    router.get(
        admin.meetings.index().url,
        {
            class_id: classId.value === 'all' ? undefined : classId.value,
            status: status.value === 'all' ? undefined : status.value,
            date: date.value || undefined,
        },
        { preserveState: true, replace: true },
    );
});

const dialogOpen = ref(false);
const batchDialogOpen = ref(false);
const editingMeeting = ref<MeetingRow | null>(null);

const form = useForm({
    class_id: '',
    student_id: 'all',
    meeting_date: '',
    start_time: '15:00',
    end_time: '16:30',
    method: 'online',
    location_or_link: '',
    status: 'scheduled',
    notes: '',
});

const singleClassStudents = computed(() => {
    return props.classes.find((c) => String(c.id) === form.class_id)?.students ?? [];
});

watch(
    () => form.class_id,
    () => {
        if (
            form.student_id !== 'all' &&
            !singleClassStudents.value.some((s) => String(s.id) === form.student_id)
        ) {
            form.student_id = 'all';
        }
    },
);

const dayOptions = [
    { value: 1, label: 'Senin' },
    { value: 2, label: 'Selasa' },
    { value: 3, label: 'Rabu' },
    { value: 4, label: 'Kamis' },
    { value: 5, label: 'Jumat' },
    { value: 6, label: 'Sabtu' },
    { value: 7, label: 'Minggu' },
];

const batchForm = useForm({
    class_id: props.classes[0]?.id ? String(props.classes[0].id) : '',
    student_id: 'all',
    mode: 'weekly' as 'weekly' | 'custom',
    start_date: new Date().toISOString().slice(0, 10),
    total_meetings: 8,
    day_schedules: [
        { day: 1, start_time: '15:00', end_time: '16:30' },
        { day: 4, start_time: '15:00', end_time: '16:30' },
    ] as { day: number; start_time: string; end_time: string }[],
    custom_slots: [
        { meeting_date: new Date().toISOString().slice(0, 10), start_time: '15:00', end_time: '16:30' },
    ] as { meeting_date: string; start_time: string; end_time: string }[],
    method: 'online',
    location_or_link: '',
});

const batchClassStudents = computed(() => {
    return props.classes.find((c) => String(c.id) === batchForm.class_id)?.students ?? [];
});

const batchConflictError = computed(
    () => (batchForm.errors as Record<string, string | undefined>).start_time,
);

watch(
    () => batchForm.class_id,
    () => {
        if (
            batchForm.student_id !== 'all' &&
            !batchClassStudents.value.some((s) => String(s.id) === batchForm.student_id)
        ) {
            batchForm.student_id = 'all';
        }
    },
);

function hasDay(day: number): boolean {
    return batchForm.day_schedules.some((d) => d.day === day);
}

function toggleBatchDay(day: number) {
    if (hasDay(day)) {
        batchForm.day_schedules = batchForm.day_schedules.filter((d) => d.day !== day);
    } else {
        batchForm.day_schedules = [
            ...batchForm.day_schedules,
            { day, start_time: '15:00', end_time: '16:30' },
        ].sort((a, b) => a.day - b.day);
    }
}

function addCustomSlot() {
    batchForm.custom_slots.push({
        meeting_date: new Date().toISOString().slice(0, 10),
        start_time: '15:00',
        end_time: '16:30',
    });
}

function removeCustomSlot(index: number) {
    if (batchForm.custom_slots.length > 1) {
        batchForm.custom_slots.splice(index, 1);
    }
}

function openCreate() {
    editingMeeting.value = null;
    form.reset();
    form.class_id = props.classes[0]?.id ? String(props.classes[0].id) : '';
    form.student_id = 'all';
    form.meeting_date = new Date().toISOString().slice(0, 10);
    form.start_time = '15:00';
    form.end_time = '16:30';
    form.method = 'online';
    form.status = 'scheduled';
    form.clearErrors();
    dialogOpen.value = true;
}

function openEdit(item: MeetingRow) {
    editingMeeting.value = item;
    form.class_id = String(item.class_id);
    form.student_id = item.student_id ? String(item.student_id) : 'all';
    form.meeting_date = item.meeting_date.slice(0, 10);
    form.start_time = item.start_time.slice(0, 5);
    form.end_time = item.end_time.slice(0, 5);
    form.method = item.method;
    form.location_or_link = item.location_or_link ?? '';
    form.status = item.status;
    form.notes = item.notes ?? '';
    form.clearErrors();
    dialogOpen.value = true;
}

function submit() {
    const transformed = form.transform((data) => ({
        ...data,
        student_id: data.student_id === 'all' ? null : data.student_id,
    }));

    if (editingMeeting.value) {
        transformed.put(admin.meetings.update(editingMeeting.value.id).url, {
            onSuccess: () => (dialogOpen.value = false),
        });
    } else {
        transformed.post(admin.meetings.store().url, {
            onSuccess: () => (dialogOpen.value = false),
        });
    }
}

function submitBatch() {
    batchForm
        .transform((data) => ({
            ...data,
            student_id: data.student_id === 'all' ? null : data.student_id,
        }))
        .post(admin.meetings.batch().url, {
            onSuccess: () => (batchDialogOpen.value = false),
        });
}

function cancelMeeting(item: MeetingRow) {
    if (confirm(`Batalkan pertemuan kelas "${item.learning_class.name}" pada ${item.meeting_date.slice(0, 10)}?`)) {
        router.delete(admin.meetings.destroy(item.id).url);
    }
}
</script>

<template>
    <Head title="Jadwal & Pertemuan" />

    <div class="flex flex-1 flex-col gap-6 p-4 md:p-6">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-semibold tracking-tight">Jadwal & Pertemuan</h1>
                <p class="text-sm text-muted-foreground">
                    Kelola sesi kelas maupun privat 1 siswa dengan validasi bentrok otomatis.
                </p>
            </div>
            <div class="flex flex-wrap gap-2">
                <Button variant="outline" @click="batchDialogOpen = true">
                    <CalendarPlus class="mr-2 h-4 w-4" />
                    Jadwal Beragam / Berulang
                </Button>
                <Button @click="openCreate">
                    <Plus class="mr-2 h-4 w-4" />
                    Buat Pertemuan
                </Button>
            </div>
        </div>

        <Card>
            <CardHeader>
                <CardTitle class="flex items-center gap-2 text-base">
                    <CalendarDays class="h-4 w-4" />
                    Daftar Pertemuan
                </CardTitle>
                <div class="mt-3 grid gap-3 sm:grid-cols-3">
                    <Select v-model="classId">
                        <SelectTrigger><SelectValue placeholder="Semua Kelas" /></SelectTrigger>
                        <SelectContent>
                            <SelectItem value="all">Semua Kelas</SelectItem>
                            <SelectItem v-for="c in classes" :key="c.id" :value="String(c.id)">
                                {{ c.name }}
                            </SelectItem>
                        </SelectContent>
                    </Select>
                    <Select v-model="status">
                        <SelectTrigger><SelectValue placeholder="Semua Status" /></SelectTrigger>
                        <SelectContent>
                            <SelectItem value="all">Semua Status</SelectItem>
                            <SelectItem value="scheduled">Terjadwal</SelectItem>
                            <SelectItem value="completed">Selesai</SelectItem>
                            <SelectItem value="rescheduled">Dijadwalkan Ulang</SelectItem>
                            <SelectItem value="cancelled">Dibatalkan</SelectItem>
                        </SelectContent>
                    </Select>
                    <Input v-model="date" type="date" />
                </div>
            </CardHeader>
            <CardContent>
                <div
                    v-if="meetings.data.length === 0"
                    class="rounded-lg border border-dashed p-8 text-center text-sm text-muted-foreground"
                >
                    Belum ada jadwal pertemuan.
                </div>
                <div v-else class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead>
                            <tr class="border-b text-left text-muted-foreground">
                                <th class="pb-3 font-medium">Tanggal & Waktu</th>
                                <th class="pb-3 font-medium">Kelas / Target</th>
                                <th class="pb-3 font-medium">Metode / Lokasi</th>
                                <th class="pb-3 font-medium">Status</th>
                                <th class="pb-3 text-right font-medium">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y">
                            <tr v-for="item in meetings.data" :key="item.id">
                                <td class="py-3">
                                    <div class="font-medium">{{ item.meeting_date.slice(0, 10) }}</div>
                                    <div class="text-xs text-muted-foreground">
                                        {{ item.start_time.slice(0, 5) }} - {{ item.end_time.slice(0, 5) }}
                                    </div>
                                </td>
                                <td class="py-3">
                                    <div class="flex flex-wrap items-center gap-1.5">
                                        <span class="font-medium">{{ item.learning_class.name }}</span>
                                        <Badge v-if="item.student" variant="subtle">
                                            1 Siswa: {{ item.student.full_name }}
                                        </Badge>
                                    </div>
                                    <div class="text-xs text-muted-foreground">
                                        {{ item.learning_class.program.subject.name }}
                                    </div>
                                </td>
                                <td class="py-3">
                                    <Badge variant="outline" class="mr-1.5">{{ item.method }}</Badge>
                                    <span class="text-xs text-muted-foreground">{{ item.location_or_link ?? '-' }}</span>
                                </td>
                                <td class="py-3">
                                    <Badge :variant="item.status === 'completed' ? 'success' : 'secondary'">
                                        {{ item.status }}
                                    </Badge>
                                </td>
                                <td class="py-3 text-right">
                                    <div class="flex justify-end gap-1">
                                        <Button
                                            v-if="item.status !== 'cancelled'"
                                            variant="ghost"
                                            size="icon"
                                            as-child
                                            title="Isi Presensi"
                                        >
                                            <Link :href="admin.attendances.show(item.id)">
                                                <ClipboardCheck class="h-4 w-4" />
                                            </Link>
                                        </Button>
                                        <Button variant="ghost" size="icon" @click="openEdit(item)">
                                            <Pencil class="h-4 w-4" />
                                        </Button>
                                        <Button
                                            v-if="item.status !== 'cancelled'"
                                            variant="ghost"
                                            size="icon"
                                            @click="cancelMeeting(item)"
                                        >
                                            <XCircle class="h-4 w-4 text-destructive" />
                                        </Button>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <Pagination
                    :links="meetings.links"
                    :from="meetings.from"
                    :to="meetings.to"
                    :total="meetings.total"
                />
            </CardContent>
        </Card>

        <Dialog v-model:open="dialogOpen">
            <DialogContent>
                <DialogHeader>
                    <DialogTitle>{{ editingMeeting ? 'Edit Pertemuan' : 'Buat Pertemuan Baru' }}</DialogTitle>
                </DialogHeader>
                <form class="space-y-4" @submit.prevent="submit">
                    <div class="grid gap-4 sm:grid-cols-2">
                        <div class="space-y-1.5">
                            <Label>Kelas *</Label>
                            <Select v-model="form.class_id">
                                <SelectTrigger><SelectValue placeholder="Pilih kelas" /></SelectTrigger>
                                <SelectContent>
                                    <SelectItem v-for="c in classes" :key="c.id" :value="String(c.id)">
                                        {{ c.name }} ({{ c.code }})
                                    </SelectItem>
                                </SelectContent>
                            </Select>
                            <InputError :message="form.errors.class_id" />
                        </div>
                        <div class="space-y-1.5">
                            <Label>Target Peserta</Label>
                            <Select v-model="form.student_id">
                                <SelectTrigger><SelectValue /></SelectTrigger>
                                <SelectContent>
                                    <SelectItem value="all">Seluruh Siswa Kelas</SelectItem>
                                    <SelectItem
                                        v-for="s in singleClassStudents"
                                        :key="s.id"
                                        :value="String(s.id)"
                                    >
                                        1 Siswa: {{ s.full_name }}
                                    </SelectItem>
                                </SelectContent>
                            </Select>
                            <InputError :message="form.errors.student_id" />
                        </div>
                    </div>
                    <div class="grid gap-4 sm:grid-cols-3">
                        <div class="space-y-1.5">
                            <Label for="m_date">Tanggal *</Label>
                            <Input id="m_date" v-model="form.meeting_date" type="date" required />
                            <InputError :message="form.errors.meeting_date" />
                        </div>
                        <div class="space-y-1.5">
                            <Label for="m_start">Mulai *</Label>
                            <Input id="m_start" v-model="form.start_time" type="time" required />
                            <InputError :message="form.errors.start_time" />
                        </div>
                        <div class="space-y-1.5">
                            <Label for="m_end">Selesai *</Label>
                            <Input id="m_end" v-model="form.end_time" type="time" required />
                            <InputError :message="form.errors.end_time" />
                        </div>
                    </div>
                    <div class="grid gap-4 sm:grid-cols-2">
                        <div class="space-y-1.5">
                            <Label>Metode *</Label>
                            <Select v-model="form.method">
                                <SelectTrigger><SelectValue /></SelectTrigger>
                                <SelectContent>
                                    <SelectItem value="online">Online</SelectItem>
                                    <SelectItem value="offline">Offline</SelectItem>
                                </SelectContent>
                            </Select>
                            <InputError :message="form.errors.method" />
                        </div>
                        <div class="space-y-1.5">
                            <Label>Status *</Label>
                            <Select v-model="form.status">
                                <SelectTrigger><SelectValue /></SelectTrigger>
                                <SelectContent>
                                    <SelectItem value="scheduled">Terjadwal</SelectItem>
                                    <SelectItem value="completed">Selesai</SelectItem>
                                    <SelectItem value="rescheduled">Dijadwalkan Ulang</SelectItem>
                                    <SelectItem value="cancelled">Dibatalkan</SelectItem>
                                </SelectContent>
                            </Select>
                            <InputError :message="form.errors.status" />
                        </div>
                    </div>
                    <div class="space-y-1.5">
                        <Label for="m_loc">Lokasi / Link Meeting</Label>
                        <Input id="m_loc" v-model="form.location_or_link" placeholder="Link Zoom/Meet atau alamat" />
                        <InputError :message="form.errors.location_or_link" />
                    </div>
                    <DialogFooter>
                        <Button type="button" variant="outline" @click="dialogOpen = false">Batal</Button>
                        <Button type="submit" :disabled="form.processing">Simpan</Button>
                    </DialogFooter>
                </form>
            </DialogContent>
        </Dialog>

        <Dialog v-model:open="batchDialogOpen">
            <DialogContent class="max-h-[90vh] max-w-2xl overflow-y-auto">
                <DialogHeader>
                    <DialogTitle>Buat Jadwal Beragam / Berulang</DialogTitle>
                </DialogHeader>
                <form class="space-y-4" @submit.prevent="submitBatch">
                    <div class="grid gap-4 sm:grid-cols-2">
                        <div class="space-y-1.5">
                            <Label>Kelas *</Label>
                            <Select v-model="batchForm.class_id">
                                <SelectTrigger><SelectValue placeholder="Pilih kelas" /></SelectTrigger>
                                <SelectContent>
                                    <SelectItem v-for="c in classes" :key="c.id" :value="String(c.id)">
                                        {{ c.name }} ({{ c.code }})
                                    </SelectItem>
                                </SelectContent>
                            </Select>
                            <InputError :message="batchForm.errors.class_id" />
                        </div>
                        <div class="space-y-1.5">
                            <Label>Target Peserta</Label>
                            <Select v-model="batchForm.student_id">
                                <SelectTrigger><SelectValue /></SelectTrigger>
                                <SelectContent>
                                    <SelectItem value="all">Seluruh Siswa Kelas</SelectItem>
                                    <SelectItem
                                        v-for="s in batchClassStudents"
                                        :key="s.id"
                                        :value="String(s.id)"
                                    >
                                        1 Siswa: {{ s.full_name }}
                                    </SelectItem>
                                </SelectContent>
                            </Select>
                        </div>
                    </div>

                    <div class="space-y-1.5">
                        <Label>Mode Jadwal</Label>
                        <div class="flex gap-2">
                            <Button
                                type="button"
                                size="sm"
                                :variant="batchForm.mode === 'weekly' ? 'default' : 'outline'"
                                @click="batchForm.mode = 'weekly'"
                            >
                                Mingguan (Jam per Hari)
                            </Button>
                            <Button
                                type="button"
                                size="sm"
                                :variant="batchForm.mode === 'custom' ? 'default' : 'outline'"
                                @click="batchForm.mode = 'custom'"
                            >
                                Tanggal & Jam Kustom
                            </Button>
                        </div>
                    </div>

                    <template v-if="batchForm.mode === 'weekly'">
                        <div class="grid gap-4 sm:grid-cols-2">
                            <div class="space-y-1.5">
                                <Label for="b_start_date">Mulai Tanggal *</Label>
                                <Input id="b_start_date" v-model="batchForm.start_date" type="date" required />
                                <InputError :message="batchForm.errors.start_date" />
                            </div>
                            <div class="space-y-1.5">
                                <Label for="b_total">Jumlah Pertemuan (1-30) *</Label>
                                <Input
                                    id="b_total"
                                    v-model.number="batchForm.total_meetings"
                                    type="number"
                                    min="1"
                                    max="30"
                                    required
                                />
                                <InputError :message="batchForm.errors.total_meetings" />
                            </div>
                        </div>

                        <div class="space-y-2">
                            <Label>Pilih Hari & Atur Jam Masing-masing *</Label>
                            <div class="flex flex-wrap gap-1.5">
                                <Button
                                    v-for="d in dayOptions"
                                    :key="d.value"
                                    type="button"
                                    size="sm"
                                    :variant="hasDay(d.value) ? 'default' : 'outline'"
                                    @click="toggleBatchDay(d.value)"
                                >
                                    {{ d.label }}
                                </Button>
                            </div>
                            <div v-if="batchForm.day_schedules.length > 0" class="space-y-2 pt-2">
                                <div
                                    v-for="item in batchForm.day_schedules"
                                    :key="item.day"
                                    class="grid items-center gap-2 rounded-lg border p-2.5 sm:grid-cols-3"
                                >
                                    <span class="text-sm font-medium">
                                        {{ dayOptions.find((d) => d.value === item.day)?.label }}
                                    </span>
                                    <Input v-model="item.start_time" type="time" required />
                                    <Input v-model="item.end_time" type="time" required />
                                </div>
                            </div>
                            <InputError :message="batchForm.errors.day_schedules" />
                            <InputError :message="batchConflictError" />
                        </div>
                    </template>

                    <template v-else>
                        <div class="space-y-2">
                            <div class="flex items-center justify-between">
                                <Label>Daftar Tanggal & Jam Pertemuan *</Label>
                                <Button type="button" size="sm" variant="outline" @click="addCustomSlot">
                                    <Plus class="mr-1 h-3.5 w-3.5" />
                                    Tambah Tanggal
                                </Button>
                            </div>
                            <div class="space-y-2">
                                <div
                                    v-for="(slot, idx) in batchForm.custom_slots"
                                    :key="idx"
                                    class="grid items-center gap-2 rounded-lg border p-2.5 sm:grid-cols-10"
                                >
                                    <Input v-model="slot.meeting_date" type="date" class="sm:col-span-4" required />
                                    <Input v-model="slot.start_time" type="time" class="sm:col-span-2" required />
                                    <Input v-model="slot.end_time" type="time" class="sm:col-span-3" required />
                                    <Button
                                        type="button"
                                        variant="ghost"
                                        size="icon"
                                        :disabled="batchForm.custom_slots.length === 1"
                                        @click="removeCustomSlot(idx)"
                                    >
                                        <Trash2 class="h-4 w-4 text-destructive" />
                                    </Button>
                                </div>
                            </div>
                            <InputError :message="batchForm.errors.custom_slots" />
                            <InputError :message="batchConflictError" />
                        </div>
                    </template>

                    <div class="grid gap-4 sm:grid-cols-2">
                        <div class="space-y-1.5">
                            <Label>Metode *</Label>
                            <Select v-model="batchForm.method">
                                <SelectTrigger><SelectValue /></SelectTrigger>
                                <SelectContent>
                                    <SelectItem value="online">Online</SelectItem>
                                    <SelectItem value="offline">Offline</SelectItem>
                                </SelectContent>
                            </Select>
                        </div>
                        <div class="space-y-1.5">
                            <Label for="b_loc">Lokasi / Link Meeting</Label>
                            <Input id="b_loc" v-model="batchForm.location_or_link" placeholder="Link Zoom/Meet atau alamat" />
                        </div>
                    </div>

                    <DialogFooter>
                        <Button type="button" variant="outline" @click="batchDialogOpen = false">Batal</Button>
                        <Button type="submit" :disabled="batchForm.processing">Buat Jadwal</Button>
                    </DialogFooter>
                </form>
            </DialogContent>
        </Dialog>
    </div>
</template>
