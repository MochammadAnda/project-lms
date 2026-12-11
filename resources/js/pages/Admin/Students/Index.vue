<script setup lang="ts">
import { Head, Link, router } from '@inertiajs/vue3';
import { Eye, Pencil, Plus, Search, Users } from '@lucide/vue';
import { ref, watch } from 'vue';
import Pagination, { type PaginationLink } from '@/components/Pagination.vue';
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card';
import { Input } from '@/components/ui/input';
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
            { title: 'Siswa', href: admin.students.index() },
        ],
    },
});

interface StudentRow {
    id: number;
    full_name: string;
    email: string | null;
    phone: string;
    education_level: string;
    grade_level: string;
    status: 'active' | 'inactive';
    user?: { id: number; email: string; is_active: boolean } | null;
    guardians?: { id: number; name: string; phone: string }[];
}

const props = defineProps<{
    students: {
        data: StudentRow[];
        links: PaginationLink[];
        from: number | null;
        to: number | null;
        total: number;
    };
    filters: {
        search: string;
        education_level: string;
        status: string;
    };
}>();

const search = ref(props.filters.search);
const educationLevel = ref(props.filters.education_level || 'all');
const status = ref(props.filters.status || 'all');

let debounceTimer: ReturnType<typeof setTimeout> | null = null;

function applyFilters() {
    router.get(
        admin.students.index().url,
        {
            search: search.value || undefined,
            education_level: educationLevel.value === 'all' ? undefined : educationLevel.value,
            status: status.value === 'all' ? undefined : status.value,
        },
        { preserveState: true, replace: true },
    );
}

watch(search, () => {
    if (debounceTimer) clearTimeout(debounceTimer);
    debounceTimer = setTimeout(applyFilters, 300);
});

watch([educationLevel, status], applyFilters);
</script>

<template>
    <Head title="Manajemen Siswa" />

    <div class="flex flex-1 flex-col gap-6 p-4 md:p-6">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-semibold tracking-tight">Manajemen Siswa</h1>
                <p class="text-sm text-muted-foreground">
                    Kelola data siswa, wali/orang tua, dan status akun belajar.
                </p>
            </div>
            <Button as-child>
                <Link :href="admin.students.create()">
                    <Plus class="mr-2 h-4 w-4" />
                    Tambah Siswa
                </Link>
            </Button>
        </div>

        <Card>
            <CardHeader>
                <CardTitle class="flex items-center gap-2 text-base">
                    <Users class="h-4 w-4" />
                    Daftar Siswa
                </CardTitle>
                <div class="mt-3 grid gap-3 sm:grid-cols-3">
                    <div class="relative">
                        <Search class="absolute top-2.5 left-2.5 h-4 w-4 text-muted-foreground" />
                        <Input
                            v-model="search"
                            placeholder="Cari nama, telepon, atau email..."
                            class="pl-8"
                        />
                    </div>
                    <Select v-model="educationLevel">
                        <SelectTrigger>
                            <SelectValue placeholder="Semua Jenjang" />
                        </SelectTrigger>
                        <SelectContent>
                            <SelectItem value="all">Semua Jenjang</SelectItem>
                            <SelectItem value="SD">SD</SelectItem>
                            <SelectItem value="SMP">SMP</SelectItem>
                            <SelectItem value="SMA">SMA</SelectItem>
                            <SelectItem value="Lainnya">Lainnya</SelectItem>
                        </SelectContent>
                    </Select>
                    <Select v-model="status">
                        <SelectTrigger>
                            <SelectValue placeholder="Semua Status" />
                        </SelectTrigger>
                        <SelectContent>
                            <SelectItem value="all">Semua Status</SelectItem>
                            <SelectItem value="active">Aktif</SelectItem>
                            <SelectItem value="inactive">Nonaktif</SelectItem>
                        </SelectContent>
                    </Select>
                </div>
            </CardHeader>
            <CardContent>
                <div
                    v-if="students.data.length === 0"
                    class="rounded-lg border border-dashed p-8 text-center text-sm text-muted-foreground"
                >
                    Belum ada data siswa yang sesuai filter.
                </div>

                <div v-else class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead>
                            <tr class="border-b text-left text-muted-foreground">
                                <th class="pb-3 font-medium">Nama Siswa</th>
                                <th class="pb-3 font-medium">Jenjang</th>
                                <th class="pb-3 font-medium">Telepon</th>
                                <th class="pb-3 font-medium">Wali</th>
                                <th class="pb-3 font-medium">Akun</th>
                                <th class="pb-3 font-medium">Status</th>
                                <th class="pb-3 text-right font-medium">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y">
                            <tr v-for="item in students.data" :key="item.id">
                                <td class="py-3">
                                    <div class="font-medium">{{ item.full_name }}</div>
                                    <div class="text-xs text-muted-foreground">{{ item.email ?? '-' }}</div>
                                </td>
                                <td class="py-3">
                                    {{ item.education_level }} · Kelas {{ item.grade_level }}
                                </td>
                                <td class="py-3">{{ item.phone }}</td>
                                <td class="py-3">
                                    <span v-if="item.guardians && item.guardians.length > 0">
                                        {{ item.guardians[0].name }}
                                    </span>
                                    <span v-else class="text-muted-foreground">-</span>
                                </td>
                                <td class="py-3">
                                    <Badge v-if="item.user" :variant="item.user.is_active ? 'default' : 'secondary'">
                                        {{ item.user.is_active ? 'Akun Aktif' : 'Akun Nonaktif' }}
                                    </Badge>
                                    <span v-else class="text-xs text-muted-foreground">Tanpa Akun</span>
                                </td>
                                <td class="py-3">
                                    <Badge :variant="item.status === 'active' ? 'default' : 'outline'">
                                        {{ item.status === 'active' ? 'Aktif' : 'Nonaktif' }}
                                    </Badge>
                                </td>
                                <td class="py-3 text-right">
                                    <div class="flex justify-end gap-1">
                                        <Button variant="ghost" size="icon" as-child title="Detail">
                                            <Link :href="admin.students.show(item.id)">
                                                <Eye class="h-4 w-4" />
                                            </Link>
                                        </Button>
                                        <Button variant="ghost" size="icon" as-child title="Edit">
                                            <Link :href="admin.students.edit(item.id)">
                                                <Pencil class="h-4 w-4" />
                                            </Link>
                                        </Button>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <Pagination
                    :links="students.links"
                    :from="students.from"
                    :to="students.to"
                    :total="students.total"
                />
            </CardContent>
        </Card>
    </div>
</template>
