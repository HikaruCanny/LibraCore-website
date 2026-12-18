<script setup lang="ts">
import Badge from '@/components/ui/Badge.vue';
import Button from '@/components/ui/Button.vue';
import Card from '@/components/ui/Card.vue';
import EmptyState from '@/components/ui/EmptyState.vue';
import GuestLayout from '@/layouts/GuestLayout.vue';
</script>

<template>
    <GuestLayout title="Catalog">
        <div class="mb-8">
            <p class="text-sm font-medium text-brand">Public catalog</p>
            <h1 class="mt-1 text-3xl font-semibold tracking-tight text-ink">
                Discover books across branches
            </h1>
            <p class="mt-2 max-w-2xl text-muted">
                Guest shell for Phase 1. Search, filters, and book cards will
                connect to live catalog data in Phase 4.
            </p>
        </div>

        <div class="mb-6 flex flex-wrap gap-2">
            <Badge tone="brand">All formats</Badge>
            <Badge tone="success">Available</Badge>
            <Badge tone="info">Reserved</Badge>
            <Badge tone="warning">Issued</Badge>
            <Badge tone="accent">eBook</Badge>
        </div>

        <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-3">
            <Card
                v-for="book in [
                    {
                        title: 'The Design of Everyday Things',
                        author: 'Don Norman',
                        status: 'Available',
                        tone: 'success' as const,
                    },
                    {
                        title: 'Clean Code',
                        author: 'Robert C. Martin',
                        status: 'Issued',
                        tone: 'warning' as const,
                    },
                    {
                        title: 'Thinking, Fast and Slow',
                        author: 'Daniel Kahneman',
                        status: 'Reserved',
                        tone: 'info' as const,
                    },
                ]"
                :key="book.title"
            >
                <div
                    class="mb-4 flex aspect-[3/4] max-h-48 items-center justify-center rounded-xl bg-gradient-to-br from-brand-light to-accent-light text-sm font-medium text-brand"
                >
                    Cover
                </div>
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <h2 class="font-semibold text-ink">{{ book.title }}</h2>
                        <p class="mt-1 text-sm text-muted">{{ book.author }}</p>
                    </div>
                    <Badge :tone="book.tone">{{ book.status }}</Badge>
                </div>
                <div class="mt-4">
                    <Button variant="secondary" size="sm" class="w-full">
                        View details
                    </Button>
                </div>
            </Card>
        </div>

        <div class="mt-8">
            <EmptyState
                title="More titles coming soon"
                description="Bulk import and branch filters land with catalog management."
            >
                <template #action>
                    <Button variant="accent">Browse all branches</Button>
                </template>
            </EmptyState>
        </div>
    </GuestLayout>
</template>
