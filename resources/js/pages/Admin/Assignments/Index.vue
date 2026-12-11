<script setup lang="ts">
import { Head, Link, router, useForm } from '@inertiajs/vue3';
import { CheckSquare, Eye, Plus, Trash2 } from '@lucide/vue';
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
            { title: 'Tugas & Nilai', href: admin.assignments.index() },
        ],
    },
});

const props = defineProps<{
    assignments: {
        data: {
            id: number;
            title: string;
            due_at: string | null;
            max_score: number;
            status: string;
            submissions_count: number;
            learning_class: { id: number; name: string };
        }[];
        links: PaginationLink[];
        from: number | null;
        to: number | null;
        total: number;
    };
    classes: { id: number; name: string; code: string }[];
    filters: { class_id: string };
}>();

const classFilter = ref(props.filters.class_id || 'all');
watch(classFilter, (val) => {
    router.get(
        admin.assignments.index().url,
        { class_id: val === 'all' ? undefined : val },
        { preserveState: true, replace: true },
    );
});

const dialogOpen = ref(false);
const form = useForm({
    class_id: props.classes[0]?.id ? String(props.classes[0].id) : '',
    title: '',
    instructions: '',
    due_at: '',
    max_score: 100,
    status: 'published',
    attachment: null as File | null,
});

function onAttachmentChange(e: Event) {
    form.attachment = (e.target as HTMLInputElement).files?.[0] ?? null;
}

function submit() {
    form.post(admin.assignments.store().url, {
        forceFormData: true,
        onSuccess: () => {
            dialogOpen.value = false;
            form.reset('title', 'instructions', 'due_at', 'attachment');
        },
    });
}

function destroyAssignment(id: number, title: string) {
    if (confirm(`Hapus tugas "${title}"?`)) {
        router.delete(admin.assignments.destroy(id).url);
    }
}
</script>

<template>
    <Head title="Tugas & Penilaian" />

    <div class="flex flex-1 flex-col gap-6 p-4 md:p-6">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-semibold tracking-tight">Tugas & Penilaian</h1>
                <p class="text-sm text-muted-foreground">Buat tugas, periksa pengumpulan, dan berikan nilai.</p>
            </div>
            <Button @click="dialogOpen = true">
                <Plus class="mr-2 h-4 w-4" />
                Buat Tugas
            </Button>
        </div>

        <Card>
            <CardHeader>
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <CardTitle class="flex items-center gap-2 text-base">
                        <CheckSquare class="h-4 w-4" />
                        Daftar Tugas
                    </CardTitle>
                    <div class="w-full sm:w-64">
                        <Select v-model="classFilter">
                            <SelectTrigger><SelectValue placeholder="Semua Kelas" /></SelectTrigger>
                            <SelectContent>
                                <SelectItem value="all">Semua Kelas</SelectItem>
                                <SelectItem v-for="c in classes" :key="c.id" :value="String(c.id)">
                                    {{ c.name }}
                                </SelectItem>
                            </SelectContent>
                        </Select>
                    </div>
                </div>
            </CardHeader>
            <CardContent>
                <div
                    v-if="assignments.data.length === 0"
                    class="rounded-lg border border-dashed p-8 text-center text-sm text-muted-foreground"
                >
                    Belum ada tugas yang dibuat.
                </div>
                <div v-else class="divide-y">
                    <div
                        v-for="item in assignments.data"
                        :key="item.id"
                        class="flex flex-wrap items-center justify-between gap-3 py-3 text-sm"
                    >
                        <div>
                            <Link :href="admin.assignments.show(item.id)" class="font-medium hover:underline">
                                {{ item.title }}
                            </Link>
                            <p class="text-xs text-muted-foreground">
                                {{ item.learning_class.name }} · Tenggat: {{ item.due_at ? item.due_at.slice(0, 16).replace('T', ' ') : 'Tanpa tenggat' }}
                            </p>
                        </div>
                        <div class="flex items-center gap-2">
                            <Badge variant="outline">{{ item.submissions_count }} pengumpulan</Badge>
                            <Badge :variant="item.status === 'published' ? 'default' : 'secondary'">
                                {{ item.status }}
                            </Badge>
                            <Button variant="ghost" size="icon" as-child>
                                <Link :href="admin.assignments.show(item.id)">
                                    <Eye class="h-4 w-4" />
                                </Link>
                            </Button>
                            <Button variant="ghost" size="icon" @click="destroyAssignment(item.id, item.title)">
                                <Trash2 class="h-4 w-4 text-destructive" />
                            </Button>
                        </div>
                    </div>
                </div>

                <Pagination
                    :links="assignments.links"
                    :from="assignments.from"
                    :to="assignments.to"
                    :total="assignments.total"
                />
            </CardContent>
        </Card>

        <Dialog v-model:open="dialogOpen">
            <DialogContent>
                <DialogHeader>
                    <DialogTitle>Buat Tugas Baru</DialogTitle>
                </DialogHeader>
                <form class="space-y-4" @submit.prevent="submit">
                    <div class="space-y-1.5">
                        <Label>Kelas *</Label>
                        <Select v-model="form.class_id">
                            <SelectTrigger><SelectValue placeholder="Pilih kelas" /></SelectTrigger>
                            <SelectContent>
                                <SelectItem v-for="c in classes" :key="c.id" :value="String(c.id)">
                                    {{ c.name }}
                                </SelectItem>
                            </SelectContent>
                        </Select>
                        <InputError :message="form.errors.class_id" />
                    </div>
                    <div class="space-y-1.5">
                        <Label for="asg_title">Judul Tugas *</Label>
                        <Input id="asg_title" v-model="form.title" required />
                        <InputError :message="form.errors.title" />
                    </div>
                    <div class="space-y-1.5">
                        <Label for="asg_inst">Instruksi</Label>
                        <textarea
                            id="asg_inst"
                            v-model="form.instructions"
                            rows="3"
                            class="w-full rounded-md border border-input bg-transparent px-3 py-2 text-sm shadow-xs"
                        />
                    </div>
                    <div class="grid gap-4 sm:grid-cols-2">
                        <div class="space-y-1.5">
                            <Label for="asg_due">Tenggat Waktu</Label>
                            <Input id="asg_due" v-model="form.due_at" type="datetime-local" />
                            <InputError :message="form.errors.due_at" />
                        </div>
                        <div class="space-y-1.5">
                            <Label for="asg_max">Nilai Maksimal *</Label>
                            <Input id="asg_max" v-model.number="form.max_score" type="number" min="1" required />
                            <InputError :message="form.errors.max_score" />
                        </div>
                    </div>
                    <div class="space-y-1.5">
                        <Label for="asg_attachment">Lampiran Soal (Opsional, maks 10MB)</Label>
                        <input
                            id="asg_attachment"
                            type="file"
                            class="flex h-9 w-full rounded-md border border-input bg-transparent px-3 py-1 text-sm shadow-xs file:border-0 file:bg-transparent file:text-sm file:font-medium"
                            @change="onAttachmentChange"
                        />
                        <InputError :message="form.errors.attachment" />
                    </div>
                    <div class="space-y-1.5">
                        <Label>Status *</Label>
                        <Select v-model="form.status">
                            <SelectTrigger><SelectValue /></SelectTrigger>
                            <SelectContent>
                                <SelectItem value="published">Published</SelectItem>
                                <SelectItem value="draft">Draft</SelectItem>
                                <SelectItem value="closed">Ditutup</SelectItem>
                            </SelectContent>
                        </Select>
                    </div>
                    <DialogFooter>
                        <Button type="button" variant="outline" @click="dialogOpen = false">Batal</Button>
                        <Button type="submit" :disabled="form.processing">Simpan Tugas</Button>
                    </DialogFooter>
                </form>
            </DialogContent>
        </Dialog>
    </div>
</template>
