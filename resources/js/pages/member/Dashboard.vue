<script setup lang="ts">
import Badge from '@/components/ui/Badge.vue';
import Button from '@/components/ui/Button.vue';
import Card from '@/components/ui/Card.vue';
import EmptyState from '@/components/ui/EmptyState.vue';
import MemberLayout from '@/layouts/MemberLayout.vue';
</script>

<template>
    <MemberLayout title="My Dashboard">
        <div class="mb-8">
            <p class="text-sm font-medium text-brand">Member portal</p>
            <h1 class="mt-1 text-3xl font-semibold tracking-tight text-ink">
                Welcome back
            </h1>
            <p class="mt-2 text-muted">
                Borrowings, reservations, and fines will use live data after
                authentication and circulation phases.
            </p>
        </div>

        <div class="grid gap-4 lg:grid-cols-3">
            <Card class="lg:col-span-2">
                <div class="mb-4 flex items-center justify-between">
                    <h2 class="font-semibold text-ink">Current borrowings</h2>
                    <Badge tone="warning">Due soon</Badge>
                </div>
                <EmptyState
                    title="No active loans"
                    description="When you borrow a book, due dates will show here."
                >
                    <template #action>
                        <Button variant="primary">Search catalog</Button>
                    </template>
                </EmptyState>
            </Card>

            <Card>
                <div class="mb-4 flex items-center justify-between">
                    <h2 class="font-semibold text-ink">Outstanding fines</h2>
                    <Badge tone="danger">Pay now</Badge>
                </div>
                <p class="text-3xl font-semibold text-ink">$0.00</p>
                <p class="mt-2 text-sm text-muted">
                    Stripe Checkout connects in Phase 8.
                </p>
                <Button variant="accent" class="mt-5 w-full" disabled>
                    Pay now
                </Button>
            </Card>
        </div>

        <div class="mt-4 grid gap-4 md:grid-cols-2">
            <Card>
                <h2 class="mb-4 font-semibold text-ink">Reserved books</h2>
                <EmptyState
                    title="No reservations"
                    description="Holds and pickup notices will appear here."
                />
            </Card>
            <Card>
                <h2 class="mb-4 font-semibold text-ink">Recommendations</h2>
                <EmptyState
                    title="Personalized picks later"
                    description="Hybrid recommendations arrive in Phase 11."
                />
            </Card>
        </div>
    </MemberLayout>
</template>
