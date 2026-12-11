<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import { CalendarDays } from '@lucide/vue';
import Pagination, { type PaginationLink } from '@/components/Pagination.vue';
import { Badge } from '@/components/ui/badge';
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card';
import { dashboard } from '@/routes';
import student from '@/routes/student';

defineOptions({
    layout: {
        breadcrumbs: [
            { title: 'Dashboard', href: dashboard() },
            { title: 'Jadwal', href: student.meetings.index() },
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
            method: string;
            location_or_link: string | null;
            status: string;
            learning_class: { name: string; program: { subject: { name: string } } };
            attendances: { status: string }[];
        }[];
        links: PaginationLink[];
        from: number | null;
        to: number | null;
        total: number;
    };
}>();
</script>

<template>
    <Head title="Jadwal Les" />

    <div class="flex flex-1 flex-col gap-6 p-4 md:p-6">
        <div>
            <h1 class="text-2xl font-semibold tracking-tight">Jadwal Les Saya</h1>
            <p class="text-sm text-muted-foreground">Daftar pertemuan kelas yang Anda ikuti.</p>
        </div>

        <Card>
            <CardHeader>
                <CardTitle class="flex items-center gap-2 text-base">
                    <CalendarDays class="h-4 w-4" />
                    Pertemuan
                </CardTitle>
            </CardHeader>
            <CardContent>
                <div
                    v-if="meetings.data.length === 0"
                    class="rounded-lg border border-dashed p-8 text-center text-sm text-muted-foreground"
                >
                    Belum ada jadwal pertemuan.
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
                            <p v-if="m.location_or_link" class="mt-0.5 text-xs text-muted-foreground">
                                Lokasi/Link: {{ m.location_or_link }}
                            </p>
                        </div>
                        <div class="flex items-center gap-2">
                            <Badge variant="outline">{{ m.method }}</Badge>
                            <Badge v-if="m.attendances.length > 0" variant="secondary">
                                Presensi: {{ m.attendances[0].status }}
                            </Badge>
                            <Badge :variant="m.status === 'completed' ? 'default' : 'outline'">
                                {{ m.status }}
                            </Badge>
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
