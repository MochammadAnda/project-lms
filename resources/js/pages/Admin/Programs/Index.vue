<script setup lang="ts">
import { Head, router, useForm } from '@inertiajs/vue3';
import { Layers, Pencil, Plus, Search, Trash2 } from '@lucide/vue';
import { ref, watch } from 'vue';
import InputError from '@/components/InputError.vue';
import Pagination, { type PaginationLink } from '@/components/Pagination.vue';
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card';
import { Checkbox } from '@/components/ui/checkbox';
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
            { title: 'Program', href: admin.programs.index() },
        ],
    },
});

interface ProgramRow {
    id: number;
    subject_id: number;
    name: string;
    education_level: string;
    grade_level: string | null;
    description: string | null;
    learning_target: string | null;
    is_active: boolean;
    classes_count: number;
    subject: { id: number; name: string };
}

const props = defineProps<{
    programs: {
        data: ProgramRow[];
        links: PaginationLink[];
        from: number | null;
        to: number | null;
        total: number;
    };
    subjects: { id: number; name: string }[];
    filters: { search: string; subject_id: string };
}>();

const search = ref(props.filters.search);
const subjectId = ref(props.filters.subject_id || 'all');
let timer: ReturnType<typeof setTimeout> | null = null;

function applyFilters() {
    router.get(
        admin.programs.index().url,
        {
            search: search.value || undefined,
            subject_id: subjectId.value === 'all' ? undefined : subjectId.value,
        },
        { preserveState: true, replace: true },
    );
}

watch(search, () => {
    if (timer) clearTimeout(timer);
    timer = setTimeout(applyFilters, 300);
});
watch(subjectId, applyFilters);

const dialogOpen = ref(false);
const editingProgram = ref<ProgramRow | null>(null);

const form = useForm({
    subject_id: '',
    name: '',
    education_level: 'SMP',
    grade_level: '',
    description: '',
    learning_target: '',
    is_active: true,
});

function openCreate() {
    editingProgram.value = null;
    form.reset();
    form.subject_id = props.subjects[0]?.id ? String(props.subjects[0].id) : '';
    form.education_level = 'SMP';
    form.is_active = true;
    form.clearErrors();
    dialogOpen.value = true;
}

function openEdit(item: ProgramRow) {
    editingProgram.value = item;
    form.subject_id = String(item.subject_id);
    form.name = item.name;
    form.education_level = item.education_level;
    form.grade_level = item.grade_level ?? '';
    form.description = item.description ?? '';
    form.learning_target = item.learning_target ?? '';
    form.is_active = item.is_active;
    form.clearErrors();
    dialogOpen.value = true;
}

function submit() {
    if (editingProgram.value) {
        form.put(admin.programs.update(editingProgram.value.id).url, {
            onSuccess: () => (dialogOpen.value = false),
        });
    } else {
        form.post(admin.programs.store().url, {
            onSuccess: () => (dialogOpen.value = false),
        });
    }
}

function destroyProgram(item: ProgramRow) {
    if (confirm(`Hapus program "${item.name}"?`)) {
        router.delete(admin.programs.destroy(item.id).url);
    }
}
</script>

<template>
    <Head title="Program Belajar" />

    <div class="flex flex-1 flex-col gap-6 p-4 md:p-6">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-semibold tracking-tight">Program Belajar</h1>
                <p class="text-sm text-muted-foreground">Kelola paket dan kurikulum program les.</p>
            </div>
            <Button @click="openCreate">
                <Plus class="mr-2 h-4 w-4" />
                Tambah Program
            </Button>
        </div>

        <Card>
            <CardHeader>
                <CardTitle class="flex items-center gap-2 text-base">
                    <Layers class="h-4 w-4" />
                    Daftar Program
                </CardTitle>
                <div class="mt-3 grid gap-3 sm:grid-cols-2">
                    <div class="relative">
                        <Search class="absolute top-2.5 left-2.5 h-4 w-4 text-muted-foreground" />
                        <Input v-model="search" placeholder="Cari nama program..." class="pl-8" />
                    </div>
                    <Select v-model="subjectId">
                        <SelectTrigger><SelectValue placeholder="Semua Mata Pelajaran" /></SelectTrigger>
                        <SelectContent>
                            <SelectItem value="all">Semua Mata Pelajaran</SelectItem>
                            <SelectItem v-for="s in subjects" :key="s.id" :value="String(s.id)">
                                {{ s.name }}
                            </SelectItem>
                        </SelectContent>
                    </Select>
                </div>
            </CardHeader>
            <CardContent>
                <div
                    v-if="programs.data.length === 0"
                    class="rounded-lg border border-dashed p-8 text-center text-sm text-muted-foreground"
                >
                    Belum ada program belajar.
                </div>
                <div v-else class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead>
                            <tr class="border-b text-left text-muted-foreground">
                                <th class="pb-3 font-medium">Nama Program</th>
                                <th class="pb-3 font-medium">Mata Pelajaran</th>
                                <th class="pb-3 font-medium">Jenjang</th>
                                <th class="pb-3 font-medium">Kelas</th>
                                <th class="pb-3 font-medium">Status</th>
                                <th class="pb-3 text-right font-medium">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y">
                            <tr v-for="item in programs.data" :key="item.id">
                                <td class="py-3">
                                    <div class="font-medium">{{ item.name }}</div>
                                    <div v-if="item.learning_target" class="text-xs text-muted-foreground">
                                        Target: {{ item.learning_target }}
                                    </div>
                                </td>
                                <td class="py-3">{{ item.subject.name }}</td>
                                <td class="py-3">
                                    {{ item.education_level }}
                                    <span v-if="item.grade_level"> · Kelas {{ item.grade_level }}</span>
                                </td>
                                <td class="py-3">{{ item.classes_count }} kelas</td>
                                <td class="py-3">
                                    <Badge :variant="item.is_active ? 'default' : 'outline'">
                                        {{ item.is_active ? 'Aktif' : 'Nonaktif' }}
                                    </Badge>
                                </td>
                                <td class="py-3 text-right">
                                    <div class="flex justify-end gap-1">
                                        <Button variant="ghost" size="icon" @click="openEdit(item)">
                                            <Pencil class="h-4 w-4" />
                                        </Button>
                                        <Button variant="ghost" size="icon" @click="destroyProgram(item)">
                                            <Trash2 class="h-4 w-4 text-destructive" />
                                        </Button>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <Pagination
                    :links="programs.links"
                    :from="programs.from"
                    :to="programs.to"
                    :total="programs.total"
                />
            </CardContent>
        </Card>

        <Dialog v-model:open="dialogOpen">
            <DialogContent>
                <DialogHeader>
                    <DialogTitle>{{ editingProgram ? 'Edit Program' : 'Tambah Program' }}</DialogTitle>
                </DialogHeader>
                <form class="space-y-4" @submit.prevent="submit">
                    <div class="space-y-1.5">
                        <Label>Mata Pelajaran *</Label>
                        <Select v-model="form.subject_id">
                            <SelectTrigger><SelectValue placeholder="Pilih mata pelajaran" /></SelectTrigger>
                            <SelectContent>
                                <SelectItem v-for="s in subjects" :key="s.id" :value="String(s.id)">
                                    {{ s.name }}
                                </SelectItem>
                            </SelectContent>
                        </Select>
                        <InputError :message="form.errors.subject_id" />
                    </div>
                    <div class="space-y-1.5">
                        <Label for="prog_name">Nama Program *</Label>
                        <Input id="prog_name" v-model="form.name" required />
                        <InputError :message="form.errors.name" />
                    </div>
                    <div class="grid gap-4 sm:grid-cols-2">
                        <div class="space-y-1.5">
                            <Label>Jenjang *</Label>
                            <Select v-model="form.education_level">
                                <SelectTrigger><SelectValue /></SelectTrigger>
                                <SelectContent>
                                    <SelectItem value="SD">SD</SelectItem>
                                    <SelectItem value="SMP">SMP</SelectItem>
                                    <SelectItem value="SMA">SMA</SelectItem>
                                    <SelectItem value="Lainnya">Lainnya</SelectItem>
                                </SelectContent>
                            </Select>
                            <InputError :message="form.errors.education_level" />
                        </div>
                        <div class="space-y-1.5">
                            <Label for="prog_grade">Tingkat / Kelas</Label>
                            <Input id="prog_grade" v-model="form.grade_level" placeholder="Contoh: 7-9" />
                            <InputError :message="form.errors.grade_level" />
                        </div>
                    </div>
                    <div class="space-y-1.5">
                        <Label for="prog_target">Target Pembelajaran</Label>
                        <Input id="prog_target" v-model="form.learning_target" />
                        <InputError :message="form.errors.learning_target" />
                    </div>
                    <div class="flex items-center space-x-2">
                        <Checkbox
                            id="prog_active"
                            :model-value="form.is_active"
                            @update:model-value="(val) => (form.is_active = Boolean(val))"
                        />
                        <Label for="prog_active">Aktif</Label>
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
