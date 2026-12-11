<script setup lang="ts">
import { Link, usePage } from '@inertiajs/vue3';
import AppLogoIcon from '@/components/AppLogoIcon.vue';
import ThemeToggle from '@/components/ThemeToggle.vue';
import {
    Card,
    CardContent,
    CardDescription,
    CardHeader,
    CardTitle,
} from '@/components/ui/card';
import { home } from '@/routes';

const appName = usePage().props.name;

defineProps<{
    title?: string;
    description?: string;
}>();
</script>

<template>
    <div
        class="relative flex min-h-svh flex-col items-center justify-center gap-6 bg-background p-6 md:p-10"
    >
        <div class="absolute top-4 right-4">
            <ThemeToggle />
        </div>
        <div class="flex w-full max-w-md flex-col gap-6">
            <Link
                :href="home()"
                class="flex items-center gap-2.5 self-center font-semibold tracking-tight text-foreground"
            >
                <div
                    class="flex h-10 w-10 items-center justify-center rounded-xl bg-primary text-primary-foreground shadow-sm"
                >
                    <AppLogoIcon class="size-5 fill-current" />
                </div>
                <span class="text-lg">{{ appName }}</span>
            </Link>

            <Card class="rounded-xl border-border shadow-sm">
                <CardHeader class="px-8 pt-8 pb-0 text-center">
                    <CardTitle class="text-xl font-semibold tracking-tight">
                        {{ title }}
                    </CardTitle>
                    <CardDescription class="text-sm text-muted-foreground">
                        {{ description }}
                    </CardDescription>
                </CardHeader>
                <CardContent class="px-8 py-6">
                    <slot />
                </CardContent>
            </Card>
        </div>
    </div>
</template>
