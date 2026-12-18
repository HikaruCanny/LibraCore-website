<script setup lang="ts">
import AppLogo from '@/components/AppLogo.vue';
import Button from '@/components/ui/Button.vue';
import Input from '@/components/ui/Input.vue';
import { Head, Link } from '@inertiajs/vue3';
import { ref } from 'vue';

defineProps<{
    title?: string;
}>();

const query = ref('');
</script>

<template>
    <div class="min-h-screen bg-surface">
        <Head :title="title" />

        <header class="border-b border-slate-200/80 bg-white/90 backdrop-blur">
            <div
                class="mx-auto flex max-w-7xl flex-col gap-4 px-4 py-4 sm:px-6 lg:flex-row lg:items-center lg:justify-between lg:px-8"
            >
                <AppLogo href="/" />

                <form
                    class="flex w-full max-w-xl items-center gap-2"
                    @submit.prevent
                >
                    <Input
                        v-model="query"
                        type="search"
                        placeholder="Search books, authors, ISBN…"
                        class="flex-1"
                    />
                    <Button type="submit" variant="primary">Search</Button>
                </form>

                <nav class="flex items-center gap-2">
                    <Link
                        href="/catalog"
                        class="rounded-[var(--radius-control)] px-3 py-2 text-sm font-medium text-muted hover:bg-slate-100 hover:text-ink"
                    >
                        Catalog
                    </Link>
                    <Link href="/member">
                        <Button variant="secondary" size="sm">Member</Button>
                    </Link>
                    <Link href="/staff">
                        <Button variant="primary" size="sm">Staff</Button>
                    </Link>
                </nav>
            </div>
        </header>

        <main class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
            <slot />
        </main>

        <footer class="border-t border-slate-200/80 bg-white">
            <div
                class="mx-auto flex max-w-7xl flex-col gap-2 px-4 py-6 text-sm text-muted sm:flex-row sm:items-center sm:justify-between sm:px-6 lg:px-8"
            >
                <p>&copy; {{ new Date().getFullYear() }} LibraCore</p>
                <p>Browse the catalog · Borrow · Discover</p>
            </div>
        </footer>
    </div>
</template>
