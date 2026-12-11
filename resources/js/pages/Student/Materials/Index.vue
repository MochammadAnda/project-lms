<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import { Download, ExternalLink, FileText } from '@lucide/vue';
import Pagination, { type PaginationLink } from '@/components/Pagination.vue';
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card';
import { dashboard } from '@/routes';
import { download } from '@/routes/materials';
import student from '@/routes/student';

defineOptions({
    layout: {
        breadcrumbs: [
            { title: 'Dashboard', href: dashboard() },
            { title: 'Materi', href: student.materials.index() },
        ],
    },
});

defineProps<{
    materials: {
        data: {
            id: number;
            title: string;
            description: string | null;
            type: string;
            file_name: string | null;
            external_url: string | null;
            content: string | null;
            learning_class: { name: string };
            chapter: { title: string } | null;
        }[];
        links: PaginationLink[];
        from: number | null;
        to: number | null;
        total: number;
    };
}>();
</script>

<template>
    <Head title="Materi Pembelajaran" />

    <div class="flex flex-1 flex-col gap-6 p-4 md:p-6">
        <div>
            <h1 class="text-2xl font-semibold tracking-tight">Materi Pembelajaran</h1>
            <p class="text-sm text-muted-foreground">Materi kelas yang dibagikan untuk Anda.</p>
        </div>

        <div
            v-if="materials.data.length === 0"
            class="rounded-lg border border-dashed p-8 text-center text-sm text-muted-foreground"
        >
            Belum ada materi yang tersedia.
        </div>

        <div v-else class="grid gap-4 md:grid-cols-2 lg:grid-cols-3">
            <Card v-for="item in materials.data" :key="item.id" class="flex flex-col justify-between">
                <CardHeader>
                    <div class="flex items-start justify-between gap-2">
                        <CardTitle class="flex items-center gap-2 text-base">
                            <FileText class="h-4 w-4 shrink-0" />
                            <span>{{ item.title }}</span>
                        </CardTitle>
                        <Badge variant="info">{{ item.type }}</Badge>
                    </div>
                    <CardDescription>
                        {{ item.learning_class.name }}
                        <span v-if="item.chapter"> · {{ item.chapter.title }}</span>
                    </CardDescription>
                </CardHeader>
                <CardContent class="space-y-3 text-sm">
                    <p v-if="item.description" class="text-muted-foreground">{{ item.description }}</p>
                    <p v-if="item.content" class="prose-reading whitespace-pre-line rounded-lg bg-muted/60 p-4 text-sm">
                        {{ item.content }}
                    </p>
                    <Button v-if="item.type === 'file'" variant="outline" size="sm" as-child class="w-full">
                        <a :href="download(item.id).url">
                            <Download class="mr-2 h-4 w-4" />
                            Unduh {{ item.file_name ?? 'File' }}
                        </a>
                    </Button>
                    <Button
                        v-else-if="item.external_url"
                        variant="outline"
                        size="sm"
                        as-child
                        class="w-full"
                    >
                        <a :href="item.external_url" target="_blank" rel="noopener noreferrer">
                            <ExternalLink class="mr-2 h-4 w-4" />
                            Buka Tautan
                        </a>
                    </Button>
                </CardContent>
            </Card>
        </div>

        <Pagination
            :links="materials.links"
            :from="materials.from"
            :to="materials.to"
            :total="materials.total"
        />
    </div>
</template>
