<script setup lang="ts">
import { Monitor, Moon, Sun } from '@lucide/vue';
import { Button } from '@/components/ui/button';
import {
    DropdownMenu,
    DropdownMenuContent,
    DropdownMenuItem,
    DropdownMenuTrigger,
} from '@/components/ui/dropdown-menu';
import { useAppearance } from '@/composables/useAppearance';

const { appearance, resolvedAppearance, updateAppearance } = useAppearance();
</script>

<template>
    <DropdownMenu>
        <DropdownMenuTrigger as-child>
            <Button variant="ghost" size="icon" title="Ubah Tema Tampilan">
                <Sun v-if="resolvedAppearance === 'light'" class="h-4 w-4" />
                <Moon v-else class="h-4 w-4" />
                <span class="sr-only">Ubah Tema</span>
            </Button>
        </DropdownMenuTrigger>
        <DropdownMenuContent align="end">
            <DropdownMenuItem
                :class="{ 'bg-accent text-accent-foreground': appearance === 'light' }"
                @click="updateAppearance('light')"
            >
                <Sun class="mr-2 h-4 w-4" />
                <span>Mode Terang</span>
            </DropdownMenuItem>
            <DropdownMenuItem
                :class="{ 'bg-accent text-accent-foreground': appearance === 'dark' }"
                @click="updateAppearance('dark')"
            >
                <Moon class="mr-2 h-4 w-4" />
                <span>Mode Gelap</span>
            </DropdownMenuItem>
            <DropdownMenuItem
                :class="{ 'bg-accent text-accent-foreground': appearance === 'system' }"
                @click="updateAppearance('system')"
            >
                <Monitor class="mr-2 h-4 w-4" />
                <span>Ikuti Sistem</span>
            </DropdownMenuItem>
        </DropdownMenuContent>
    </DropdownMenu>
</template>
