<script setup lang="ts">
import { Head, Link, useForm } from '@inertiajs/vue3';
import InputError from '@/components/InputError.vue';
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card';
import { Checkbox } from '@/components/ui/checkbox';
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
            { title: 'Siswa', href: admin.students.index() },
            { title: 'Tambah Siswa', href: admin.students.create() },
        ],
    },
});

const form = useForm({
    full_name: '',
    email: '',
    phone: '',
    birth_date: '',
    gender: '',
    address: '',
    education_level: 'SMP',
    grade_level: '',
    school_name: '',
    status: 'active',
    notes: '',
    create_account: false,
    account_password: '',
    guardian_name: '',
    guardian_phone: '',
    guardian_email: '',
    guardian_relationship: 'Ibu',
});

function submit() {
    form.post(admin.students.store().url);
}
</script>

<template>
    <Head title="Tambah Siswa" />

    <div class="flex flex-1 flex-col gap-6 p-4 md:p-6">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-semibold tracking-tight">Tambah Siswa Baru</h1>
                <p class="text-sm text-muted-foreground">Lengkapi profil siswa, data wali, dan opsi akun login.</p>
            </div>
            <Button variant="outline" as-child>
                <Link :href="admin.students.index()">Kembali</Link>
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
                            <Input id="grade_level" v-model="form.grade_level" placeholder="Contoh: 8 atau 12 IPA" required />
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

            <div class="space-y-6">
                <Card>
                    <CardHeader>
                        <CardTitle class="text-base">Data Orang Tua / Wali (Opsional)</CardTitle>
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
                                <Input id="guardian_relationship" v-model="form.guardian_relationship" placeholder="Ayah / Ibu / Wali" />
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
                    </CardContent>
                </Card>

                <Card>
                    <CardHeader>
                        <CardTitle class="text-base">Akun Login Siswa</CardTitle>
                    </CardHeader>
                    <CardContent class="space-y-4">
                        <div class="flex items-center space-x-2">
                            <Checkbox
                                id="create_account"
                                :model-value="form.create_account"
                                @update:model-value="(val) => (form.create_account = Boolean(val))"
                            />
                            <Label for="create_account">Buatkan akun login LMS untuk siswa ini</Label>
                        </div>

                        <div v-if="form.create_account" class="space-y-1.5">
                            <Label for="account_password">Password Awal *</Label>
                            <Input id="account_password" v-model="form.account_password" type="password" />
                            <p class="text-xs text-muted-foreground">Minimal 8 karakter. Siswa login menggunakan email di atas.</p>
                            <InputError :message="form.errors.account_password" />
                        </div>

                        <div class="pt-2">
                            <Button type="submit" :disabled="form.processing" class="w-full">
                                {{ form.processing ? 'Menyimpan...' : 'Simpan Data Siswa' }}
                            </Button>
                        </div>
                    </CardContent>
                </Card>
            </div>
        </form>
    </div>
</template>
