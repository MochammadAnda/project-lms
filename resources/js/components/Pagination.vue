<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import { Button } from '@/components/ui/button';

export interface PaginationLink {
    url: string | null;
    label: string;
    active: boolean;
}

defineProps<{
    links: PaginationLink[];
    from?: number | null;
    to?: number | null;
    total?: number;
}>();
</script>

<template>
    <div v-if="links.length > 3" class="flex flex-wrap items-center justify-between gap-2 pt-4">
        <p class="text-xs text-muted-foreground">
            Menampilkan {{ from ?? 0 }} - {{ to ?? 0 }} dari {{ total ?? 0 }} data
        </p>
        <div class="flex flex-wrap items-center gap-1">
            <template v-for="(link, idx) in links" :key="idx">
                <Button
                    v-if="link.url"
                    :variant="link.active ? 'default' : 'outline'"
                    size="sm"
                    as-child
                >
                    <Link :href="link.url" preserve-scroll>
                        <span v-html="link.label" />
                    </Link>
                </Button>
                <Button v-else variant="outline" size="sm" disabled>
                    <span v-html="link.label" />
                </Button>
            </template>
        </div>
    </div>
</template>
