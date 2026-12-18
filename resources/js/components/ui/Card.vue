<script setup lang="ts">
import { cn } from '@/lib/utils';

withDefaults(
    defineProps<{
        padding?: boolean;
        class?: string;
    }>(),
    {
        padding: true,
    },
);
</script>

<template>
    <div
        :class="
            cn(
                'rounded-[var(--radius-card)] border border-slate-200/80 bg-white shadow-sm shadow-slate-200/40',
                padding && 'p-5 md:p-6',
                $props.class,
            )
        "
    >
        <slot />
    </div>
</template>
