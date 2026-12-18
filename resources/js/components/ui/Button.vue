<script setup lang="ts">
import { cn } from '@/lib/utils';
import { computed } from 'vue';

const props = withDefaults(
    defineProps<{
        variant?: 'primary' | 'secondary' | 'accent' | 'ghost' | 'danger';
        size?: 'sm' | 'md' | 'lg';
        type?: 'button' | 'submit' | 'reset';
        disabled?: boolean;
        class?: string;
    }>(),
    {
        variant: 'primary',
        size: 'md',
        type: 'button',
        disabled: false,
    },
);

const classes = computed(() =>
    cn(
        'inline-flex items-center justify-center gap-2 rounded-[var(--radius-control)] font-medium transition focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand/40 disabled:pointer-events-none disabled:opacity-50',
        {
            'bg-brand text-white hover:bg-brand-dark': props.variant === 'primary',
            'border border-slate-200 bg-white text-ink hover:bg-slate-50':
                props.variant === 'secondary',
            'bg-accent text-ink hover:bg-accent-dark hover:text-white':
                props.variant === 'accent',
            'text-muted hover:bg-slate-100 hover:text-ink': props.variant === 'ghost',
            'bg-danger text-white hover:bg-red-600': props.variant === 'danger',
            'h-9 px-3 text-sm': props.size === 'sm',
            'h-10 min-h-10 px-4 text-sm': props.size === 'md',
            'h-11 px-5 text-base': props.size === 'lg',
        },
        props.class,
    ),
);
</script>

<template>
    <button :type="type" :disabled="disabled" :class="classes">
        <slot />
    </button>
</template>
