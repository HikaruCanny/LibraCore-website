<script setup lang="ts">
import { cn } from '@/lib/utils';
import { computed } from 'vue';

const props = withDefaults(
    defineProps<{
        tone?:
            | 'neutral'
            | 'brand'
            | 'accent'
            | 'success'
            | 'info'
            | 'warning'
            | 'danger';
        class?: string;
    }>(),
    {
        tone: 'neutral',
    },
);

const classes = computed(() =>
    cn(
        'inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium',
        {
            'bg-slate-100 text-slate-700': props.tone === 'neutral',
            'bg-brand-light text-brand': props.tone === 'brand',
            'bg-accent-light text-accent-dark': props.tone === 'accent',
            'bg-emerald-50 text-success': props.tone === 'success',
            'bg-blue-50 text-info': props.tone === 'info',
            'bg-orange-50 text-warning': props.tone === 'warning',
            'bg-red-50 text-danger': props.tone === 'danger',
        },
        props.class,
    ),
);
</script>

<template>
    <span :class="classes">
        <slot />
    </span>
</template>
