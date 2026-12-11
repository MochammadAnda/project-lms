<script setup lang="ts">
import { Head, router, useForm } from '@inertiajs/vue3';
import { Download, Eye, EyeOff, FileText, FolderPlus, Plus, Trash2 } from '@lucide/vue';
import { ref, watch } from 'vue';
import InputError from '@/components/InputError.vue';
import CreateMaterialDialog from '@/components/lms/CreateMaterialDialog.vue';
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
import { download } from '@/routes/materials';

defineOptions({
    layout: {
        breadcrumbs: [
            { title: 'Dashboard', href: dashboard() },
            { title: 'Materi', href: admin.materials.index() },
        ],
    },
});

const props = defineProps<{
    materials: {
        data: {
            id: number;
            title: string;
            description: string | null;
            type: string;
            file_name: string | null;
            external_url: string | null;
            is_published: boolean;
            learning_class: { id: number; name: string; code: string };
            chapter: { id: number; title: string } | null;
        }[];
        links: PaginationLink[];
        from: number | null;
        to: number | null;
        total: number;
    };
    classes: { id: number; name: string; code: string }[];
    chapters: { id: number; class_id: number; title: string }[];
    filters: { class_id: string };
}>();

const classFilter = ref(props.filters.class_id || 'all');
watch(classFilter, (val) => {
    router.get(
        admin.materials.index().url,
        { class_id: val === 'all' ? undefined : val },
        { preserveState: true, replace: true },
    );
});

const materialDialog = ref(false);
const chapterDialog = ref(false);

const chapterForm = useForm({
    class_id: props.classes[0]?.id ? String(props.classes[0].id) : '',
    title: '',
    sort_order: 0,
});

function submitChapter() {
    chapterForm.post(admin.materials.chapters.store().url, {
        onSuccess: () => {
            chapterDialog.value = false;
            chapterForm.reset('title');
        },
    });
}

function togglePublish(id: number) {
    router.post(admin.materials.togglePublish(id).url);
}

function deleteMaterial(id: number, title: string) {
    if (confirm(`Hapus materi "${title}"?`)) {
        router.delete(admin.materials.destroy(id).url);
    }
}
</script>

<template>
    <Head title="Materi Pembelajaran" />

    <div class="flex flex-1 flex-col gap-6 p-4 md:p-6">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-semibold tracking-tight">Materi Pembelajaran</h1>
                <p class="text-sm text-muted-foreground">Upload dokumen, tautan video, atau catatan belajar untuk siswa.</p>
            </div>
            <div class="flex gap-2">
                <Button variant="outline" @click="chapterDialog = true">
                    <FolderPlus class="mr-2 h-4 w-4" />
                    Tambah Bab
                </Button>
                <Button @click="materialDialog = true">
                    <Plus class="mr-2 h-4 w-4" />
                    Tambah Materi
                </Button>
            </div>
        </div>

        <Card>
            <CardHeader>
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <CardTitle class="flex items-center gap-2 text-base">
                        <FileText class="h-4 w-4" />
                        Daftar Materi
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
                    v-if="materials.data.length === 0"
                    class="rounded-lg border border-dashed p-8 text-center text-sm text-muted-foreground"
                >
                    Belum ada materi yang dibagikan.
                </div>
                <div v-else class="divide-y">
                    <div
                        v-for="item in materials.data"
                        :key="item.id"
                        class="flex flex-wrap items-center justify-between gap-3 py-3 text-sm"
                    >
                        <div>
                            <div class="flex items-center gap-2">
                                <span class="font-medium">{{ item.title }}</span>
                                <Badge variant="outline">{{ item.type }}</Badge>
                                <Badge :variant="item.is_published ? 'default' : 'secondary'">
                                    {{ item.is_published ? 'Published' : 'Draft' }}
                                </Badge>
                            </div>
                            <p class="text-xs text-muted-foreground">
                                {{ item.learning_class.name }}
                                <span v-if="item.chapter"> · Bab: {{ item.chapter.title }}</span>
                            </p>
                        </div>
                        <div class="flex items-center gap-1">
                            <Button v-if="item.type === 'file'" variant="ghost" size="icon" as-child title="Unduh">
                                <a :href="download(item.id).url">
                                    <Download class="h-4 w-4" />
                                </a>
                            </Button>
                            <Button variant="ghost" size="icon" @click="togglePublish(item.id)" title="Ubah Status">
                                <Eye v-if="item.is_published" class="h-4 w-4" />
                                <EyeOff v-else class="h-4 w-4" />
                            </Button>
                            <Button variant="ghost" size="icon" @click="deleteMaterial(item.id, item.title)">
                                <Trash2 class="h-4 w-4 text-destructive" />
                            </Button>
                        </div>
                    </div>
                </div>

                <Pagination
                    :links="materials.links"
                    :from="materials.from"
                    :to="materials.to"
                    :total="materials.total"
                />
            </CardContent>
        </Card>

        <Dialog v-model:open="chapterDialog">
            <DialogContent>
                <DialogHeader>
                    <DialogTitle>Tambah Bab / Topik</DialogTitle>
                </DialogHeader>
                <form class="space-y-4" @submit.prevent="submitChapter">
                    <div class="space-y-1.5">
                        <Label>Kelas *</Label>
                        <Select v-model="chapterForm.class_id">
                            <SelectTrigger><SelectValue placeholder="Pilih kelas" /></SelectTrigger>
                            <SelectContent>
                                <SelectItem v-for="c in classes" :key="c.id" :value="String(c.id)">
                                    {{ c.name }}
                                </SelectItem>
                            </SelectContent>
                        </Select>
                        <InputError :message="chapterForm.errors.class_id" />
                    </div>
                    <div class="space-y-1.5">
                        <Label for="ch_title">Judul Bab / Topik *</Label>
                        <Input id="ch_title" v-model="chapterForm.title" required />
                        <InputError :message="chapterForm.errors.title" />
                    </div>
                    <DialogFooter>
                        <Button type="button" variant="outline" @click="chapterDialog = false">Batal</Button>
                        <Button type="submit" :disabled="chapterForm.processing">Simpan</Button>
                    </DialogFooter>
                </form>
            </DialogContent>
        </Dialog>

        <CreateMaterialDialog
            v-model:open="materialDialog"
            :classes="classes"
            :chapters="chapters"
        />
    </div>
</template>
