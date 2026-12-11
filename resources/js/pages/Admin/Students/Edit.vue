<script setup lang="ts">
import { Head, Link, useForm } from '@inertiajs/vue3';
import InputError from '@/components/InputError.vue';
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card';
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

const props = defineProps<{
    student: {
        id: number;
        full_name: string;
        email: string | null;
        phone: string;
        birth_date: string | null;
        gender: string | null;
        address: string | null;
        education_level: string;
        grade_level: string;
        school_name: string | null;
        status: string;
        notes: string | null;
        guardians: {
            id: number;
            name: string;
            phone: string;
            email: string | null;
            pivot: { relationship: string };
        }[];
    };
}>();

defineOptions({
    layout: {
        breadcrumbs: [
            { title: 'Dashboard', href: dashboard() },
            { title: 'Siswa', href: admin.students.index() },
            { title: 'Edit Siswa', href: '#' },
        ],
    },
});

const firstGuardian = props.student.guardians[0];

const form = useForm({
    full_name: props.student.full_name,
    email: props.student.email ?? '',
    phone: props.student.phone,
    birth_date: props.student.birth_date ? props.student.birth_date.slice(0, 10) : '',
    gender: props.student.gender ?? '',
    address: props.student.address ?? '',
    education_level: props.student.education_level,
    grade_level: props.student.grade_level,
    school_name: props.student.school_name ?? '',
    status: props.student.status,
    notes: props.student.notes ?? '',
    guardian_name: firstGuardian?.name ?? '',
    guardian_phone: firstGuardian?.phone ?? '',
    guardian_email: firstGuardian?.email ?? '',
    guardian_relationship: firstGuardian?.pivot?.relationship ?? 'Ibu',
});

function submit() {
    form.put(admin.students.update(props.student.id).url);
}
</script>

<template>
    <Head :title="`Edit ${student.full_name}`" />

    <div class="flex flex-1 flex-col gap-6 p-4 md:p-6">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-semibold tracking-tight">Edit Data Siswa</h1>
                <p class="text-sm text-muted-foreground">{{ student.full_name }}</p>
            </div>
            <Button variant="outline" as-child>
                <Link :href="admin.students.show(student.id)">Kembali</Link>
            </Button>
        </div>

        <form class="grid gap-6 lg:grid-cols-2" @submit.prevent="submit">
            <Card>
                <CardHeader>
                    <CardTitle class="text-base">Data Siswa</CardTitle>
                </CardHeader>
                <CardContent class="space-y-4">
                    <div class="space-y-1.5">
                        <Label for="full_name">Nama Lengkap *</Label>
                        <Input id="full_name" v-model="form.full_name" required />
                        <InputError :message="form.errors.full_name" />
                    </div>

                    <div class="grid gap-4 sm:grid-cols-2">
                        <div class="space-y-1.5">
                            <Label for="phone">Nomor Telepon *</Label>
                            <Input id="phone" v-model="form.phone" required />
                            <InputError :message="form.errors.phone" />
                        </div>
                        <div class="space-y-1.5">
                            <Label for="email">Email</Label>
                            <Input id="email" v-model="form.email" type="email" />
                            <InputError :message="form.errors.email" />
                        </div>
                    </div>

                    <div class="grid gap-4 sm:grid-cols-2">
                        <div class="space-y-1.5">
                            <Label>Jenjang Pendidikan *</Label>
                            <Select v-model="form.education_level">
                                <SelectTrigger><SelectValue /></SelectTrigger>
                                <SelectContent>
                                    <SelectItem value="SD">SD</SelectItem>
                                    <SelectItem value="SMP">SMP</SelectItem>
                                    <SelectItem value="SMA">SMA</SelectItem>
                                    <SelectItem value="Lainnya">Lainnya</SelectItem>
                                </SelectContent>
                            </Select>
                            <InputError :message="form.errors.education_level" />
                        </div>
                        <div class="space-y-1.5">
                            <Label for="grade_level">Tingkat / Kelas *</Label>
                            <Input id="grade_level" v-model="form.grade_level" required />
                            <InputError :message="form.errors.grade_level" />
                        </div>
                    </div>

                    <div class="grid gap-4 sm:grid-cols-2">
                        <div class="space-y-1.5">
                            <Label for="birth_date">Tanggal Lahir</Label>
                            <Input id="birth_date" v-model="form.birth_date" type="date" />
                            <InputError :message="form.errors.birth_date" />
                        </div>
                        <div class="space-y-1.5">
                            <Label>Jenis Kelamin</Label>
                            <Select v-model="form.gender">
                                <SelectTrigger><SelectValue placeholder="Pilih" /></SelectTrigger>
                                <SelectContent>
                                    <SelectItem value="L">Laki-laki</SelectItem>
                                    <SelectItem value="P">Perempuan</SelectItem>
                                </SelectContent>
                            </Select>
                            <InputError :message="form.errors.gender" />
                        </div>
                    </div>

                    <div class="grid gap-4 sm:grid-cols-2">
                        <div class="space-y-1.5">
                            <Label for="school_name">Asal Sekolah</Label>
                            <Input id="school_name" v-model="form.school_name" />
                            <InputError :message="form.errors.school_name" />
                        </div>
                        <div class="space-y-1.5">
                            <Label>Status *</Label>
                            <Select v-model="form.status">
                                <SelectTrigger><SelectValue /></SelectTrigger>
                                <SelectContent>
                                    <SelectItem value="active">Aktif</SelectItem>
                                    <SelectItem value="inactive">Nonaktif</SelectItem>
                                </SelectContent>
                            </Select>
                            <InputError :message="form.errors.status" />
                        </div>
                    </div>

                    <div class="space-y-1.5">
                        <Label for="address">Alamat</Label>
                        <textarea
                            id="address"
                            v-model="form.address"
                            rows="2"
                            class="w-full rounded-md border border-input bg-transparent px-3 py-2 text-sm shadow-xs"
                        />
                        <InputError :message="form.errors.address" />
                    </div>
                </CardContent>
            </Card>

            <Card class="h-fit">
                <CardHeader>
                    <CardTitle class="text-base">Data Orang Tua / Wali</CardTitle>
                </CardHeader>
                <CardContent class="space-y-4">
                    <div class="grid gap-4 sm:grid-cols-2">
                        <div class="space-y-1.5">
                            <Label for="guardian_name">Nama Wali</Label>
                            <Input id="guardian_name" v-model="form.guardian_name" />
                            <InputError :message="form.errors.guardian_name" />
                        </div>
                        <div class="space-y-1.5">
                            <Label for="guardian_relationship">Hubungan</Label>
                            <Input id="guardian_relationship" v-model="form.guardian_relationship" />
                            <InputError :message="form.errors.guardian_relationship" />
                        </div>
                    </div>
                    <div class="grid gap-4 sm:grid-cols-2">
                        <div class="space-y-1.5">
                            <Label for="guardian_phone">Nomor Telepon Wali</Label>
                            <Input id="guardian_phone" v-model="form.guardian_phone" />
                            <InputError :message="form.errors.guardian_phone" />
                        </div>
                        <div class="space-y-1.5">
                            <Label for="guardian_email">Email Wali</Label>
                            <Input id="guardian_email" v-model="form.guardian_email" type="email" />
                            <InputError :message="form.errors.guardian_email" />
                        </div>
                    </div>

                    <div class="pt-4">
                        <Button type="submit" :disabled="form.processing" class="w-full">
                            {{ form.processing ? 'Menyimpan...' : 'Simpan Perubahan' }}
                        </Button>
                    </div>
                </CardContent>
            </Card>
        </form>
    </div>
</template>
