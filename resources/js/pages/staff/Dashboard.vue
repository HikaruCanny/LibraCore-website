<script setup lang="ts">
import Badge from '@/components/ui/Badge.vue';
import Button from '@/components/ui/Button.vue';
import Card from '@/components/ui/Card.vue';
import EmptyState from '@/components/ui/EmptyState.vue';
import StaffLayout from '@/layouts/StaffLayout.vue';

const metrics = [
    { label: 'Books issued today', value: '—', hint: 'Live in Phase 6' },
    { label: 'Overdue items', value: '—', hint: 'Live in Phase 6' },
    { label: 'Active members', value: '—', hint: 'Live in Phase 5' },
    { label: 'Fines collected', value: '—', hint: 'Live in Phase 8' },
];
</script>

<template>
    <StaffLayout title="Staff Dashboard">
        <div class="mb-8 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="text-sm font-medium text-brand">Staff workspace</p>
                <h1 class="mt-1 text-3xl font-semibold tracking-tight text-ink">
                    Dashboard
                </h1>
                <p class="mt-2 text-muted">
                    Sidebar + top search shell matching the UI/UX document.
                </p>
            </div>
            <div class="flex gap-2">
                <Button variant="secondary">Export</Button>
                <Button variant="accent">Issue book</Button>
            </div>
        </div>

        <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
            <Card v-for="metric in metrics" :key="metric.label">
                <p class="text-sm text-muted">{{ metric.label }}</p>
                <p class="mt-2 text-3xl font-semibold text-ink">
                    {{ metric.value }}
                </p>
                <p class="mt-2 text-xs text-muted">{{ metric.hint }}</p>
            </Card>
        </div>

        <div class="mt-6 grid gap-4 lg:grid-cols-5">
            <Card class="lg:col-span-3">
                <div class="mb-4 flex items-center justify-between">
                    <h2 class="font-semibold text-ink">Borrowing trend</h2>
                    <Badge tone="brand">Placeholder</Badge>
                </div>
                <div
                    class="flex h-56 items-end gap-2 rounded-xl bg-slate-50 px-4 pb-4 pt-8"
                >
                    <div
                        v-for="(height, index) in [40, 55, 35, 70, 48, 82, 60]"
                        :key="index"
                        class="flex-1 rounded-t-lg bg-brand/80"
                        :style="{ height: `${height}%` }"
                    />
                </div>
            </Card>

            <Card class="lg:col-span-2">
                <h2 class="mb-4 font-semibold text-ink">Recent activity</h2>
                <EmptyState
                    title="No activity yet"
                    description="Issue, return, and reservation events will appear here."
                />
            </Card>
        </div>
    </StaffLayout>
</template>
