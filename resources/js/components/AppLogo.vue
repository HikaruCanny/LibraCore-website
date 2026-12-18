<script setup lang="ts">
import { Link } from '@inertiajs/vue3';

withDefaults(
    defineProps<{
        href?: string;
        compact?: boolean;
        inverted?: boolean;
    }>(),
    {
        href: '/',
        compact: false,
        inverted: false,
    },
);
</script>

<template>
    <Link :href="href" class="inline-flex items-center gap-2.5">
        <span
            class="flex h-9 w-9 items-center justify-center rounded-xl text-sm font-bold"
            :class="
                inverted
                    ? 'bg-white/15 text-white'
                    : 'bg-brand text-white shadow-sm shadow-brand/30'
            "
        >
            LC
        </span>
        <span v-if="!compact" class="leading-tight">
            <span
                class="block text-base font-semibold tracking-tight"
                :class="inverted ? 'text-white' : 'text-ink'"
            >
                LibraCore
            </span>
            <span
                class="block text-[11px] font-medium"
                :class="inverted ? 'text-teal-100' : 'text-muted'"
            >
                Library Management
            </span>
        </span>
    </Link>
</template>
