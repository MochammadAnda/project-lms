<script setup lang="ts">
import { Link, usePage } from '@inertiajs/vue3';
import {
    Award,
    BookOpen,
    CalendarDays,
    CheckSquare,
    ClipboardCheck,
    FileText,
    GraduationCap,
    Layers,
    LayoutGrid,
    Users,
} from '@lucide/vue';
import { computed } from 'vue';
import AppLogo from '@/components/AppLogo.vue';
import NavMain from '@/components/NavMain.vue';
import NavUser from '@/components/NavUser.vue';
import {
    Sidebar,
    SidebarContent,
    SidebarFooter,
    SidebarHeader,
    SidebarMenu,
    SidebarMenuButton,
    SidebarMenuItem,
} from '@/components/ui/sidebar';
import { dashboard } from '@/routes';
import admin from '@/routes/admin';
import student from '@/routes/student';
import type { NavGroup } from '@/types';

const page = usePage();
const user = computed(() => page.props.auth.user);

const navGroups = computed<NavGroup[]>(() => {
    const role = user.value?.role;

    if (role === 'admin' || role === 'tutor') {
        return [
            {
                label: 'Utama',
                items: [
                    { title: 'Dashboard', href: dashboard(), icon: LayoutGrid },
                ],
            },
            {
                label: 'Master Data',
                items: [
                    { title: 'Data Siswa', href: admin.students.index(), icon: Users },
                    { title: 'Mata Pelajaran', href: admin.subjects.index(), icon: BookOpen },
                    { title: 'Program Belajar', href: admin.programs.index(), icon: Layers },
                    { title: 'Kelas', href: admin.classes.index(), icon: GraduationCap },
                ],
            },
            {
                label: 'Pembelajaran',
                items: [
                    { title: 'Jadwal & Pertemuan', href: admin.meetings.index(), icon: CalendarDays },
                    { title: 'Presensi', href: admin.attendances.index(), icon: ClipboardCheck },
                    { title: 'Materi Belajar', href: admin.materials.index(), icon: FileText },
                    { title: 'Tugas & Penilaian', href: admin.assignments.index(), icon: CheckSquare },
                ],
            },
        ];
    }

    return [
        {
            label: 'Utama',
            items: [
                { title: 'Dashboard', href: dashboard(), icon: LayoutGrid },
            ],
        },
        {
            label: 'Pembelajaran',
            items: [
                { title: 'Kelas Saya', href: student.classes.index(), icon: GraduationCap },
                { title: 'Jadwal Les', href: student.meetings.index(), icon: CalendarDays },
                { title: 'Materi Belajar', href: student.materials.index(), icon: FileText },
                { title: 'Tugas & Nilai', href: student.assignments.index(), icon: CheckSquare },
                { title: 'Nilai & Progress', href: student.progress.index(), icon: Award },
            ],
        },
    ];
});
</script>

<template>
    <Sidebar collapsible="icon" variant="inset">
        <SidebarHeader>
            <SidebarMenu>
                <SidebarMenuItem>
                    <SidebarMenuButton size="lg" as-child>
                        <Link :href="dashboard()">
                            <AppLogo />
                        </Link>
                    </SidebarMenuButton>
                </SidebarMenuItem>
            </SidebarMenu>
        </SidebarHeader>

        <SidebarContent>
            <NavMain :groups="navGroups" />
        </SidebarContent>

        <SidebarFooter>
            <NavUser />
        </SidebarFooter>
    </Sidebar>
    <slot />
</template>
