<script setup lang="ts">
import { useForm } from '@inertiajs/vue3';
import { computed } from 'vue';
import InputError from '@/components/InputError.vue';
import { Button } from '@/components/ui/button';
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
import admin from '@/routes/admin';

const props = defineProps<{
    open: boolean;
    classes: { id: number; name: string; code: string }[];
    chapters: { id: number; class_id: number; title: string }[];
}>();

const emit = defineEmits<{
    'update:open': [value: boolean];
}>();

const form = useForm({
    class_id: props.classes[0]?.id ? String(props.classes[0].id) : '',
    chapter_id: 'none',
    title: '',
    description: '',
    type: 'file',
    file: null as File | null,
    external_url: '',
    content: '',
    is_published: true,
});

const filteredChapters = computed(() =>
    props.chapters.filter((c) => String(c.class_id) === form.class_id),
);

const isProcessing = computed(() => form.processing);

function onFileChange(e: Event) {
    form.file = (e.target as HTMLInputElement).files?.[0] ?? null;
}

function submit() {
    form.transform((data) => ({
        ...data,
        chapter_id: data.chapter_id === 'none' ? '' : data.chapter_id,
    })).post(admin.materials.store().url, {
        forceFormData: true,
        onSuccess: () => {
            emit('update:open', false);
            form.reset('title', 'description', 'file', 'external_url', 'content');
        },
    });
}
</script>

<template>
    <Dialog :open="open" @update:open="(val) => emit('update:open', val)">
        <DialogContent>
            <DialogHeader>
                <DialogTitle>Tambah Materi Pembelajaran</DialogTitle>
            </DialogHeader>
            <form class="space-y-4" @submit.prevent="submit">
                <div class="grid gap-4 sm:grid-cols-2">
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
                        <Label>Bab / Topik</Label>
                        <Select v-model="form.chapter_id">
                            <SelectTrigger><SelectValue placeholder="Tanpa bab" /></SelectTrigger>
                            <SelectContent>
                                <SelectItem value="none">Tanpa bab</SelectItem>
                                <SelectItem v-for="ch in filteredChapters" :key="ch.id" :value="String(ch.id)">
                                    {{ ch.title }}
                                </SelectItem>
                            </SelectContent>
                        </Select>
                    </div>
                </div>

                <div class="space-y-1.5">
                    <Label for="mat_title">Judul Materi *</Label>
                    <Input id="mat_title" v-model="form.title" required />
                    <InputError :message="form.errors.title" />
                </div>

                <div class="space-y-1.5">
                    <Label>Jenis Materi *</Label>
                    <Select v-model="form.type">
                        <SelectTrigger><SelectValue /></SelectTrigger>
                        <SelectContent>
                            <SelectItem value="file">File Dokumen / Gambar (PDF, Office, Gambar)</SelectItem>
                            <SelectItem value="video_link">Tautan Video</SelectItem>
                            <SelectItem value="external_link">Tautan Eksternal</SelectItem>
                            <SelectItem value="text">Teks Penjelasan</SelectItem>
                        </SelectContent>
                    </Select>
                </div>

                <div v-if="form.type === 'text'" class="space-y-1.5">
                    <Label for="mat_content">Isi Materi *</Label>
                    <textarea
                        id="mat_content"
                        v-model="form.content"
                        rows="4"
                        class="w-full rounded-md border border-input bg-transparent px-3 py-2 text-sm shadow-xs"
                    ></textarea>
                    <InputError :message="form.errors.content" />
                </div>

                <div v-if="form.type === 'file'" class="space-y-1.5">
                    <Label for="mat_file">Pilih File (Maks 10MB) *</Label>
                    <input
                        id="mat_file"
                        type="file"
                        class="flex h-9 w-full rounded-md border border-input bg-transparent px-3 py-1 text-sm shadow-xs file:border-0 file:bg-transparent file:text-sm file:font-medium"
                        @change="onFileChange"
                    />
                    <InputError :message="form.errors.file" />
                </div>

                <div v-if="['video_link', 'external_link'].includes(form.type)" class="space-y-1.5">
                    <Label for="mat_url">URL Tautan *</Label>
                    <Input id="mat_url" v-model="form.external_url" type="url" placeholder="https://..." />
                    <InputError :message="form.errors.external_url" />
                </div>

                <DialogFooter>
                    <Button type="button" variant="outline" @click="emit('update:open', false)">Batal</Button>
                    <Button type="submit" :disabled="isProcessing">Simpan Materi</Button>
                </DialogFooter>
            </form>
        </DialogContent>
    </Dialog>
</template>
