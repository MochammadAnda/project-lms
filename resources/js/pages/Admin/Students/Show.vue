<script setup lang="ts">
import { Head, Link, router, useForm } from '@inertiajs/vue3';
import { KeyRound, Pencil, Power, UserPlus } from '@lucide/vue';
import { ref } from 'vue';
import InputError from '@/components/InputError.vue';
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
        user: { id: number; email: string; is_active: boolean } | null;
        guardians: {
            id: number;
            name: string;
            phone: string;
            email: string | null;
            pivot: { relationship: string };
        }[];
        classes: {
            id: number;
            name: string;
            code: string;
            status: string;
            program: { name: string; subject: { name: string } };
        }[];
    };
}>();

defineOptions({
    layout: {
        breadcrumbs: [
            { title: 'Dashboard', href: dashboard() },
            { title: 'Siswa', href: admin.students.index() },
            { title: 'Detail Siswa', href: '#' },
        ],
    },
});

const createAccountOpen = ref(false);
const resetPasswordOpen = ref(false);

const createAccountForm = useForm({
    email: props.student.email ?? '',
    password: '',
});

const resetPasswordForm = useForm({
    password: '',
    password_confirmation: '',
});

function toggleAccount() {
    router.post(admin.students.toggleAccount(props.student.id).url);
}

function submitCreateAccount() {
    createAccountForm.post(admin.students.createAccount(props.student.id).url, {
        onSuccess: () => {
            createAccountOpen.value = false;
            createAccountForm.reset('password');
        },
    });
}

function submitResetPassword() {
    resetPasswordForm.post(admin.students.resetPassword(props.student.id).url, {
        onSuccess: () => {
            resetPasswordOpen.value = false;
            resetPasswordForm.reset();
        },
    });
}
</script>

<template>
    <Head :title="`Detail ${student.full_name}`" />

    <div class="flex flex-1 flex-col gap-6 p-4 md:p-6">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-semibold tracking-tight">{{ student.full_name }}</h1>
                <p class="text-sm text-muted-foreground">
                    {{ student.education_level }} · Kelas {{ student.grade_level }}
                </p>
            </div>
            <div class="flex flex-wrap gap-2">
                <Button v-if="!student.user" variant="outline" @click="createAccountOpen = true">
                    <UserPlus class="mr-2 h-4 w-4" />
                    Buatkan Akun Login
                </Button>
                <template v-else>
                    <Button variant="outline" @click="resetPasswordOpen = true">
                        <KeyRound class="mr-2 h-4 w-4" />
                        Reset Password
                    </Button>
                    <Button variant="outline" @click="toggleAccount">
                        <Power class="mr-2 h-4 w-4" />
                        {{ student.user.is_active ? 'Nonaktifkan Akun' : 'Aktifkan Akun' }}
                    </Button>
                </template>
                <Button as-child>
                    <Link :href="admin.students.edit(student.id)">
                        <Pencil class="mr-2 h-4 w-4" />
                        Edit Data
                    </Link>
                </Button>
            </div>
        </div>

        <div class="grid gap-6 lg:grid-cols-2">
            <Card>
                <CardHeader>
                    <CardTitle class="text-base">Informasi Pribadi</CardTitle>
                </CardHeader>
                <CardContent class="space-y-3 text-sm">
                    <div class="flex justify-between">
                        <span class="text-muted-foreground">Status Siswa</span>
                        <Badge :variant="student.status === 'active' ? 'success' : 'outline'">
                            {{ student.status === 'active' ? 'Aktif' : 'Nonaktif' }}
                        </Badge>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-muted-foreground">Telepon</span>
                        <span>{{ student.phone }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-muted-foreground">Email</span>
                        <span>{{ student.email ?? '-' }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-muted-foreground">Asal Sekolah</span>
                        <span>{{ student.school_name ?? '-' }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-muted-foreground">Alamat</span>
                        <span class="max-w-xs text-right">{{ student.address ?? '-' }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-muted-foreground">Akun Login</span>
                        <Badge v-if="student.user" :variant="student.user.is_active ? 'success' : 'secondary'">
                            {{ student.user.email }} ({{ student.user.is_active ? 'Aktif' : 'Nonaktif' }})
                        </Badge>
                        <span v-else class="text-muted-foreground">Belum dibuat</span>
                    </div>
                </CardContent>
            </Card>

            <Card>
                <CardHeader>
                    <CardTitle class="text-base">Orang Tua / Wali</CardTitle>
                </CardHeader>
                <CardContent>
                    <div
                        v-if="student.guardians.length === 0"
                        class="rounded-lg border border-dashed p-6 text-center text-sm text-muted-foreground"
                    >
                        Belum ada data wali terhubung.
                    </div>
                    <div v-else class="space-y-3">
                        <div
                            v-for="guardian in student.guardians"
                            :key="guardian.id"
                            class="rounded-lg border p-3 text-sm"
                        >
                            <div class="flex items-center justify-between">
                                <span class="font-medium">{{ guardian.name }}</span>
                                <Badge variant="outline">{{ guardian.pivot.relationship }}</Badge>
                            </div>
                            <p class="mt-1 text-muted-foreground">{{ guardian.phone }}</p>
                            <p v-if="guardian.email" class="text-xs text-muted-foreground">{{ guardian.email }}</p>
                        </div>
                    </div>
                </CardContent>
            </Card>
        </div>

        <Card>
            <CardHeader>
                <CardTitle class="text-base">Kelas yang Diikuti</CardTitle>
            </CardHeader>
            <CardContent>
                <div
                    v-if="student.classes.length === 0"
                    class="rounded-lg border border-dashed p-6 text-center text-sm text-muted-foreground"
                >
                    Siswa belum terdaftar di kelas manapun.
                </div>
                <div v-else class="divide-y">
                    <div
                        v-for="cls in student.classes"
                        :key="cls.id"
                        class="flex items-center justify-between py-3 text-sm"
                    >
                        <div>
                            <Link :href="admin.classes.show(cls.id)" class="font-medium hover:underline">
                                {{ cls.name }} ({{ cls.code }})
                            </Link>
                            <p class="text-xs text-muted-foreground">
                                {{ cls.program.subject.name }} — {{ cls.program.name }}
                            </p>
                        </div>
                        <Badge variant="outline">{{ cls.status }}</Badge>
                    </div>
                </div>
            </CardContent>
        </Card>

        <Dialog v-model:open="createAccountOpen">
            <DialogContent>
                <DialogHeader>
                    <DialogTitle>Buatkan Akun Login Siswa</DialogTitle>
                </DialogHeader>
                <form class="space-y-4" @submit.prevent="submitCreateAccount">
                    <div class="space-y-1.5">
                        <Label for="acc_email">Email Login *</Label>
                        <Input id="acc_email" v-model="createAccountForm.email" type="email" required />
                        <InputError :message="createAccountForm.errors.email" />
                    </div>
                    <div class="space-y-1.5">
                        <Label for="acc_pass">Password Awal (Min. 8 karakter) *</Label>
                        <Input id="acc_pass" v-model="createAccountForm.password" type="password" required />
                        <InputError :message="createAccountForm.errors.password" />
                    </div>
                    <DialogFooter>
                        <Button type="button" variant="outline" @click="createAccountOpen = false">Batal</Button>
                        <Button type="submit" :disabled="createAccountForm.processing">Buat Akun</Button>
                    </DialogFooter>
                </form>
            </DialogContent>
        </Dialog>

        <Dialog v-model:open="resetPasswordOpen">
            <DialogContent>
                <DialogHeader>
                    <DialogTitle>Reset Password Akun Siswa</DialogTitle>
                </DialogHeader>
                <form class="space-y-4" @submit.prevent="submitResetPassword">
                    <div class="space-y-1.5">
                        <Label for="new_pass">Password Baru (Min. 8 karakter) *</Label>
                        <Input id="new_pass" v-model="resetPasswordForm.password" type="password" required />
                        <InputError :message="resetPasswordForm.errors.password" />
                    </div>
                    <div class="space-y-1.5">
                        <Label for="new_pass_conf">Konfirmasi Password Baru *</Label>
                        <Input
                            id="new_pass_conf"
                            v-model="resetPasswordForm.password_confirmation"
                            type="password"
                            required
                        />
                    </div>
                    <DialogFooter>
                        <Button type="button" variant="outline" @click="resetPasswordOpen = false">Batal</Button>
                        <Button type="submit" :disabled="resetPasswordForm.processing">Simpan Password</Button>
                    </DialogFooter>
                </form>
            </DialogContent>
        </Dialog>
    </div>
</template>
