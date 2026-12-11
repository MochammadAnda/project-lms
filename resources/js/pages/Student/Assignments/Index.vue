<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { CheckSquare } from '@lucide/vue';
import Pagination, { type PaginationLink } from '@/components/Pagination.vue';
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card';
import { dashboard } from '@/routes';
import student from '@/routes/student';

defineOptions({
    layout: {
        breadcrumbs: [
            { title: 'Dashboard', href: dashboard() },
            { title: 'Tugas & Nilai', href: student.assignments.index() },
        ],
    },
});

defineProps<{
    assignments: {
        data: {
            id: number;
            title: string;
            due_at: string | null;
            max_score: number;
            status: string;
            learning_class: { name: string };
            submissions: { status: string; score: number | null }[];
        }[];
        links: PaginationLink[];
        from: number | null;
        to: number | null;
        total: number;
    };
}>();
</script>

<template>
    <Head title="Tugas & Nilai" />

    <div class="flex flex-1 flex-col gap-6 p-4 md:p-6">
        <div>
            <h1 class="text-2xl font-semibold tracking-tight">Tugas & Nilai Saya</h1>
            <p class="text-sm text-muted-foreground">Daftar tugas dari kelas yang Anda ikuti.</p>
        </div>

        <Card>
            <CardHeader>
                <CardTitle class="flex items-center gap-2 text-base">
                    <CheckSquare class="h-4 w-4" />
                    Daftar Tugas
                </CardTitle>
            </CardHeader>
            <CardContent>
                <div
                    v-if="assignments.data.length === 0"
                    class="rounded-lg border border-dashed p-8 text-center text-sm text-muted-foreground"
                >
                    Belum ada tugas untuk Anda.
                </div>
                <div v-else class="divide-y">
                    <div
                        v-for="item in assignments.data"
                        :key="item.id"
                        class="flex flex-wrap items-center justify-between gap-3 py-3 text-sm"
                    >
                        <div>
                            <Link :href="student.assignments.show(item.id)" class="font-medium hover:underline">
                                {{ item.title }}
                            </Link>
                            <p class="text-xs text-muted-foreground">
                                {{ item.learning_class.name }} · Tenggat: {{ item.due_at ? item.due_at.slice(0, 16).replace('T', ' ') : 'Tanpa tenggat' }}
                            </p>
                        </div>
                        <div class="flex items-center gap-2">
                            <template v-if="item.submissions.length > 0">
                                <Badge v-if="item.submissions[0].status === 'graded'">
                                    Nilai: {{ item.submissions[0].score }} / {{ item.max_score }}
                                </Badge>
                                <Badge v-else variant="secondary">Sudah Dikumpulkan</Badge>
                            </template>
                            <Badge v-else variant="outline">Belum Dikumpulkan</Badge>
                            <Button size="sm" variant="outline" as-child>
                                <Link :href="student.assignments.show(item.id)">Buka</Link>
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
    </div>
</template>
