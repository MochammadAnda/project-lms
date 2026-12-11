<script setup lang="ts">
import { Head, router, useForm } from '@inertiajs/vue3';
import { BookOpen, Pencil, Plus, Search, Trash2 } from '@lucide/vue';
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
import { dashboard } from '@/routes';
import admin from '@/routes/admin';

defineOptions({
    layout: {
        breadcrumbs: [
            { title: 'Dashboard', href: dashboard() },
            { title: 'Mata Pelajaran', href: admin.subjects.index() },
        ],
    },
});

interface SubjectRow {
    id: number;
    name: string;
    code: string | null;
    description: string | null;
    is_active: boolean;
    programs_count: number;
}

const props = defineProps<{
    subjects: {
        data: SubjectRow[];
        links: PaginationLink[];
        from: number | null;
        to: number | null;
        total: number;
    };
    filters: { search: string };
}>();

const search = ref(props.filters.search);
let timer: ReturnType<typeof setTimeout> | null = null;

watch(search, (val) => {
    if (timer) clearTimeout(timer);
    timer = setTimeout(() => {
        router.get(
            admin.subjects.index().url,
            { search: val || undefined },
            { preserveState: true, replace: true },
        );
    }, 300);
});

const dialogOpen = ref(false);
const editingSubject = ref<SubjectRow | null>(null);

const form = useForm({
    name: '',
    code: '',
    description: '',
    is_active: true,
});

function openCreate() {
    editingSubject.value = null;
    form.reset();
    form.is_active = true;
    form.clearErrors();
    dialogOpen.value = true;
}

function openEdit(item: SubjectRow) {
    editingSubject.value = item;
    form.name = item.name;
    form.code = item.code ?? '';
    form.description = item.description ?? '';
    form.is_active = item.is_active;
    form.clearErrors();
    dialogOpen.value = true;
}

function submit() {
    if (editingSubject.value) {
        form.put(admin.subjects.update(editingSubject.value.id).url, {
            onSuccess: () => {
                dialogOpen.value = false;
            },
        });
    } else {
        form.post(admin.subjects.store().url, {
            onSuccess: () => {
                dialogOpen.value = false;
            },
        });
    }
}

function destroySubject(item: SubjectRow) {
    if (confirm(`Hapus mata pelajaran "${item.name}"?`)) {
        router.delete(admin.subjects.destroy(item.id).url);
    }
}
</script>

<template>
    <Head title="Mata Pelajaran" />

    <div class="flex flex-1 flex-col gap-6 p-4 md:p-6">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-semibold tracking-tight">Mata Pelajaran</h1>
                <p class="text-sm text-muted-foreground">Kelola daftar bidang studi akademik.</p>
            </div>
            <Button @click="openCreate">
                <Plus class="mr-2 h-4 w-4" />
                Tambah Mata Pelajaran
            </Button>
        </div>

        <Card>
            <CardHeader>
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <CardTitle class="flex items-center gap-2 text-base">
                        <BookOpen class="h-4 w-4" />
                        Daftar Mata Pelajaran
                    </CardTitle>
                    <div class="relative w-full sm:w-64">
                        <Search class="absolute top-2.5 left-2.5 h-4 w-4 text-muted-foreground" />
                        <Input v-model="search" placeholder="Cari nama atau kode..." class="pl-8" />
                    </div>
                </div>
            </CardHeader>
            <CardContent>
                <div
                    v-if="subjects.data.length === 0"
                    class="rounded-lg border border-dashed p-8 text-center text-sm text-muted-foreground"
                >
                    Belum ada mata pelajaran.
                </div>
                <div v-else class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead>
                            <tr class="border-b text-left text-muted-foreground">
                                <th class="pb-3 font-medium">Nama</th>
                                <th class="pb-3 font-medium">Kode</th>
                                <th class="pb-3 font-medium">Program</th>
                                <th class="pb-3 font-medium">Status</th>
                                <th class="pb-3 text-right font-medium">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y">
                            <tr v-for="item in subjects.data" :key="item.id">
                                <td class="py-3">
                                    <div class="font-medium">{{ item.name }}</div>
                                    <div v-if="item.description" class="text-xs text-muted-foreground">
                                        {{ item.description }}
                                    </div>
                                </td>
                                <td class="py-3">{{ item.code ?? '-' }}</td>
                                <td class="py-3">{{ item.programs_count }} program</td>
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
                                        <Button variant="ghost" size="icon" @click="destroySubject(item)">
                                            <Trash2 class="h-4 w-4 text-destructive" />
                                        </Button>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <Pagination
                    :links="subjects.links"
                    :from="subjects.from"
                    :to="subjects.to"
                    :total="subjects.total"
                />
            </CardContent>
        </Card>

        <Dialog v-model:open="dialogOpen">
            <DialogContent>
                <DialogHeader>
                    <DialogTitle>
                        {{ editingSubject ? 'Edit Mata Pelajaran' : 'Tambah Mata Pelajaran' }}
                    </DialogTitle>
                </DialogHeader>
                <form class="space-y-4" @submit.prevent="submit">
                    <div class="space-y-1.5">
                        <Label for="subject_name">Nama Mata Pelajaran *</Label>
                        <Input id="subject_name" v-model="form.name" required />
                        <InputError :message="form.errors.name" />
                    </div>
                    <div class="space-y-1.5">
                        <Label for="subject_code">Kode (Opsional)</Label>
                        <Input id="subject_code" v-model="form.code" placeholder="Contoh: MTK" />
                        <InputError :message="form.errors.code" />
                    </div>
                    <div class="space-y-1.5">
                        <Label for="subject_desc">Deskripsi</Label>
                        <textarea
                            id="subject_desc"
                            v-model="form.description"
                            rows="2"
                            class="w-full rounded-md border border-input bg-transparent px-3 py-2 text-sm shadow-xs"
                        />
                        <InputError :message="form.errors.description" />
                    </div>
                    <div class="flex items-center space-x-2">
                        <Checkbox
                            id="subject_active"
                            :model-value="form.is_active"
                            @update:model-value="(val) => (form.is_active = Boolean(val))"
                        />
                        <Label for="subject_active">Aktif</Label>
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
