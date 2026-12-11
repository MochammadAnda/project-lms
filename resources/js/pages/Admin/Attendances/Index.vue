<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { ClipboardCheck } from '@lucide/vue';
import Pagination, { type PaginationLink } from '@/components/Pagination.vue';
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card';
import { dashboard } from '@/routes';
import admin from '@/routes/admin';

defineOptions({
    layout: {
        breadcrumbs: [
            { title: 'Dashboard', href: dashboard() },
            { title: 'Presensi', href: admin.attendances.index() },
        ],
    },
});

defineProps<{
    meetings: {
        data: {
            id: number;
            meeting_date: string;
            start_time: string;
            end_time: string;
            status: string;
            attendances_count: number;
            learning_class: { name: string; program: { subject: { name: string } } };
        }[];
        links: PaginationLink[];
        from: number | null;
        to: number | null;
        total: number;
    };
}>();
</script>

<template>
    <Head title="Presensi Pertemuan" />

    <div class="flex flex-1 flex-col gap-6 p-4 md:p-6">
        <div>
            <h1 class="text-2xl font-semibold tracking-tight">Presensi Pertemuan</h1>
            <p class="text-sm text-muted-foreground">Pilih pertemuan untuk mencatat atau memperbarui kehadiran siswa.</p>
        </div>

        <Card>
            <CardHeader>
                <CardTitle class="flex items-center gap-2 text-base">
                    <ClipboardCheck class="h-4 w-4" />
                    Daftar Pertemuan
                </CardTitle>
            </CardHeader>
            <CardContent>
                <div
                    v-if="meetings.data.length === 0"
                    class="rounded-lg border border-dashed p-8 text-center text-sm text-muted-foreground"
                >
                    Belum ada pertemuan aktif.
                </div>
                <div v-else class="divide-y">
                    <div
                        v-for="m in meetings.data"
                        :key="m.id"
                        class="flex flex-wrap items-center justify-between gap-3 py-3 text-sm"
                    >
                        <div>
                            <p class="font-medium">{{ m.learning_class.name }}</p>
                            <p class="text-xs text-muted-foreground">
                                {{ m.learning_class.program.subject.name }} · {{ m.meeting_date.slice(0, 10) }}
                                ({{ m.start_time.slice(0, 5) }} - {{ m.end_time.slice(0, 5) }})
                            </p>
                        </div>
                        <div class="flex items-center gap-2">
                            <Badge :variant="m.attendances_count > 0 ? 'default' : 'outline'">
                                {{ m.attendances_count > 0 ? `${m.attendances_count} tercatat` : 'Belum dicatat' }}
                            </Badge>
                            <Button size="sm" as-child>
                                <Link :href="admin.attendances.show(m.id)">Catat Presensi</Link>
                            </Button>
                        </div>
                    </div>
                </div>

                <Pagination
                    :links="meetings.links"
                    :from="meetings.from"
                    :to="meetings.to"
                    :total="meetings.total"
                />
            </CardContent>
        </Card>
    </div>
</template>
