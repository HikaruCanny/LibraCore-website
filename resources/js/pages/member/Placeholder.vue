<script setup lang="ts">
import EmptyState from '@/components/ui/EmptyState.vue';
import MemberLayout from '@/layouts/MemberLayout.vue';

defineProps<{
    heading: string;
    description: string;
}>();
</script>

<template>
    <MemberLayout :title="heading">
        <div class="mb-6">
            <p class="text-sm font-medium text-brand">Member portal</p>
            <h1 class="mt-1 text-3xl font-semibold tracking-tight text-ink">
                {{ heading }}
            </h1>
            <p class="mt-2 text-muted">{{ description }}</p>
        </div>

        <EmptyState
            :title="`${heading} coming next`"
            :description="description"
        />
    </MemberLayout>
</template>
