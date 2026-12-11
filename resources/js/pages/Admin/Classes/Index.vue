<script setup lang="ts">
import { Head, Link, router, useForm } from '@inertiajs/vue3';
import { Eye, GraduationCap, Pencil, Plus, Search } from '@lucide/vue';
import { ref, watch } from 'vue';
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
            { title: 'Kelas', href: admin.classes.index() },
        ],
    },
});

interface ClassRow {
    id: number;
    program_id: number;
    name: string;
    code: string;
    start_date: string | null;
    end_date: string | null;
    status: string;
    notes: string | null;
    students_count: number;
    program: { id: number; name: string; subject: { id: number; name: string } };
}

const props = defineProps<{
    classes: {
        data: ClassRow[];
        links: PaginationLink[];
        from: number | null;
        to: number | null;
        total: number;
    };
    programs: { id: number; name: string; subject: { name: string } }[];
    filters: { search: string; status: string };
}>();

const search = ref(props.filters.search);
const status = ref(props.filters.status || 'all');
let timer: ReturnType<typeof setTimeout> | null = null;

function applyFilters() {
    router.get(
        admin.classes.index().url,
        {
            search: search.value || undefined,
            status: status.value === 'all' ? undefined : status.value,
        },
        { preserveState: true, replace: true },
    );
}

watch(search, () => {
    if (timer) clearTimeout(timer);
    timer = setTimeout(applyFilters, 300);
});
watch(status, applyFilters);

const dialogOpen = ref(false);
const editingClass = ref<ClassRow | null>(null);

const form = useForm({
    program_id: '',
    name: '',
    code: '',
    start_date: '',
    end_date: '',
    status: 'active',
    notes: '',
});

function openCreate() {
    editingClass.value = null;
    form.reset();
    form.program_id = props.programs[0]?.id ? String(props.programs[0].id) : '';
    form.status = 'active';
    form.clearErrors();
    dialogOpen.value = true;
}

function openEdit(item: ClassRow) {
    editingClass.value = item;
    form.program_id = String(item.program_id);
    form.name = item.name;
    form.code = item.code;
    form.start_date = item.start_date ? item.start_date.slice(0, 10) : '';
    form.end_date = item.end_date ? item.end_date.slice(0, 10) : '';
    form.status = item.status;
    form.notes = item.notes ?? '';
    form.clearErrors();
    dialogOpen.value = true;
}

function submit() {
    if (editingClass.value) {
        form.put(admin.classes.update(editingClass.value.id).url, {
            onSuccess: () => (dialogOpen.value = false),
        });
    } else {
        form.post(admin.classes.store().url, {
            onSuccess: () => (dialogOpen.value = false),
        });
    }
}
</script>

<template>
    <Head title="Manajemen Kelas" />

    <div class="flex flex-1 flex-col gap-6 p-4 md:p-6">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-semibold tracking-tight">Manajemen Kelas</h1>
                <p class="text-sm text-muted-foreground">Kelola kelas private maupun kelompok belajar.</p>
            </div>
            <Button @click="openCreate">
                <Plus class="mr-2 h-4 w-4" />
                Buat Kelas
            </Button>
        </div>

        <Card>
            <CardHeader>
                <CardTitle class="flex items-center gap-2 text-base">
                    <GraduationCap class="h-4 w-4" />
                    Daftar Kelas
                </CardTitle>
                <div class="mt-3 grid gap-3 sm:grid-cols-2">
                    <div class="relative">
                        <Search class="absolute top-2.5 left-2.5 h-4 w-4 text-muted-foreground" />
                        <Input v-model="search" placeholder="Cari nama atau kode kelas..." class="pl-8" />
                    </div>
                    <Select v-model="status">
                        <SelectTrigger><SelectValue placeholder="Semua Status" /></SelectTrigger>
                        <SelectContent>
                            <SelectItem value="all">Semua Status</SelectItem>
                            <SelectItem value="active">Aktif</SelectItem>
                            <SelectItem value="completed">Selesai</SelectItem>
                            <SelectItem value="inactive">Nonaktif</SelectItem>
                        </SelectContent>
                    </Select>
                </div>
            </CardHeader>
            <CardContent>
                <div
                    v-if="classes.data.length === 0"
                    class="rounded-lg border border-dashed p-8 text-center text-sm text-muted-foreground"
                >
                    Belum ada kelas yang dibuat.
                </div>
                <div v-else class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead>
                            <tr class="border-b text-left text-muted-foreground">
                                <th class="pb-3 font-medium">Kelas</th>
                                <th class="pb-3 font-medium">Program & Mapel</th>
                                <th class="pb-3 font-medium">Siswa</th>
                                <th class="pb-3 font-medium">Status</th>
                                <th class="pb-3 text-right font-medium">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y">
                            <tr v-for="item in classes.data" :key="item.id">
                                <td class="py-3">
                                    <Link :href="admin.classes.show(item.id)" class="font-medium hover:underline">
                                        {{ item.name }}
                                    </Link>
                                    <div class="text-xs text-muted-foreground">Kode: {{ item.code }}</div>
                                </td>
                                <td class="py-3">
                                    <div>{{ item.program.name }}</div>
                                    <div class="text-xs text-muted-foreground">{{ item.program.subject.name }}</div>
                                </td>
                                <td class="py-3">{{ item.students_count }} siswa</td>
                                <td class="py-3">
                                    <Badge :variant="item.status === 'active' ? 'default' : 'outline'">
                                        {{ item.status }}
                                    </Badge>
                                </td>
                                <td class="py-3 text-right">
                                    <div class="flex justify-end gap-1">
                                        <Button variant="ghost" size="icon" as-child>
                                            <Link :href="admin.classes.show(item.id)">
                                                <Eye class="h-4 w-4" />
                                            </Link>
                                        </Button>
                                        <Button variant="ghost" size="icon" @click="openEdit(item)">
                                            <Pencil class="h-4 w-4" />
                                        </Button>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <Pagination
                    :links="classes.links"
                    :from="classes.from"
                    :to="classes.to"
                    :total="classes.total"
                />
            </CardContent>
        </Card>

        <Dialog v-model:open="dialogOpen">
            <DialogContent>
                <DialogHeader>
                    <DialogTitle>{{ editingClass ? 'Edit Kelas' : 'Buat Kelas Baru' }}</DialogTitle>
                </DialogHeader>
                <form class="space-y-4" @submit.prevent="submit">
                    <div class="space-y-1.5">
                        <Label>Program Belajar *</Label>
                        <Select v-model="form.program_id">
                            <SelectTrigger><SelectValue placeholder="Pilih program" /></SelectTrigger>
                            <SelectContent>
                                <SelectItem v-for="p in programs" :key="p.id" :value="String(p.id)">
                                    {{ p.subject.name }} — {{ p.name }}
                                </SelectItem>
                            </SelectContent>
                        </Select>
                        <InputError :message="form.errors.program_id" />
                    </div>
                    <div class="grid gap-4 sm:grid-cols-2">
                        <div class="space-y-1.5">
                            <Label for="cls_name">Nama Kelas *</Label>
                            <Input id="cls_name" v-model="form.name" placeholder="Contoh: Private Budi - MTK" required />
                            <InputError :message="form.errors.name" />
                        </div>
                        <div class="space-y-1.5">
                            <Label for="cls_code">Kode Kelas *</Label>
                            <Input id="cls_code" v-model="form.code" placeholder="MTK-001" required />
                            <InputError :message="form.errors.code" />
                        </div>
                    </div>
                    <div class="grid gap-4 sm:grid-cols-2">
                        <div class="space-y-1.5">
                            <Label for="cls_start">Tanggal Mulai</Label>
                            <Input id="cls_start" v-model="form.start_date" type="date" />
                            <InputError :message="form.errors.start_date" />
                        </div>
                        <div class="space-y-1.5">
                            <Label for="cls_end">Tanggal Selesai</Label>
                            <Input id="cls_end" v-model="form.end_date" type="date" />
                            <InputError :message="form.errors.end_date" />
                        </div>
                    </div>
                    <div class="space-y-1.5">
                        <Label>Status *</Label>
                        <Select v-model="form.status">
                            <SelectTrigger><SelectValue /></SelectTrigger>
                            <SelectContent>
                                <SelectItem value="active">Aktif</SelectItem>
                                <SelectItem value="completed">Selesai</SelectItem>
                                <SelectItem value="inactive">Nonaktif</SelectItem>
                            </SelectContent>
                        </Select>
                        <InputError :message="form.errors.status" />
                    </div>
                    <DialogFooter>
                        <Button type="button" variant="outline" @click="dialogOpen = false">Batal</Button>
                        <Button type="submit" :disabled="form.processing">Simpan</Button>
                    </DialogFooter>
                </form>
            </DialogContent>
        </Dialog>
    </div>
</template>
