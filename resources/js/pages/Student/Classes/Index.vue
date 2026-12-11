<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { GraduationCap } from '@lucide/vue';
import { Badge } from '@/components/ui/badge';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card';
import { dashboard } from '@/routes';
import student from '@/routes/student';

defineOptions({
    layout: {
        breadcrumbs: [
            { title: 'Dashboard', href: dashboard() },
            { title: 'Kelas Saya', href: student.classes.index() },
        ],
    },
});

defineProps<{
    classes: {
        id: number;
        name: string;
        code: string;
        status: string;
        program: { name: string; subject: { name: string } };
    }[];
}>();
</script>

<template>
    <Head title="Kelas Saya" />

    <div class="flex flex-1 flex-col gap-6 p-4 md:p-6">
        <div>
            <h1 class="text-2xl font-semibold tracking-tight">Kelas Saya</h1>
            <p class="text-sm text-muted-foreground">Daftar program dan kelas les yang Anda ikuti.</p>
        </div>

        <div
            v-if="classes.length === 0"
            class="rounded-lg border border-dashed p-8 text-center text-sm text-muted-foreground"
        >
            Anda belum terdaftar di kelas manapun.
        </div>

        <div v-else class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
            <Link
                v-for="cls in classes"
                :key="cls.id"
                :href="student.classes.show(cls.id)"
                class="group block transition-all hover:-translate-y-0.5"
            >
                <Card class="h-full transition-shadow group-hover:shadow-md">
                    <CardHeader class="space-y-2">
                        <div class="flex items-center justify-between gap-2">
                            <Badge variant="subtle">{{ cls.program.subject.name }}</Badge>
                            <Badge :variant="cls.status === 'active' ? 'success' : 'outline'">
                                {{ cls.status === 'active' ? 'Aktif' : cls.status }}
                            </Badge>
                        </div>
                        <CardTitle class="line-clamp-2 flex items-center gap-2 text-lg">
                            <GraduationCap class="h-4 w-4 shrink-0 text-primary" />
                            <span>{{ cls.name }}</span>
                        </CardTitle>
                        <CardDescription>{{ cls.program.name }}</CardDescription>
                    </CardHeader>
                    <CardContent class="text-xs text-muted-foreground">
                        Kode Kelas: <span class="font-mono font-medium">{{ cls.code }}</span>
                    </CardContent>
                </Card>
            </Link>
        </div>
    </div>
</template>
