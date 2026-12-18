<script setup lang="ts">
import AppLogo from '@/components/AppLogo.vue';
import { Head, Link, usePage } from '@inertiajs/vue3';
import { computed, ref } from 'vue';

defineProps<{
    title?: string;
}>();

const page = usePage();
const mobileOpen = ref(false);

const nav = [
    { label: 'Dashboard', href: '/member' },
    { label: 'My Account', href: '/member/account' },
    { label: 'Borrowings', href: '/member/borrowings' },
    { label: 'Reservations', href: '/member/reservations' },
    { label: 'Fines', href: '/member/fines' },
    { label: 'Search Catalog', href: '/catalog' },
];

const currentPath = computed(() => page.url.split('?')[0] ?? '/');

function isActive(href: string) {
    if (href === '/member') {
        return currentPath.value === '/member';
    }

    if (href === '/catalog') {
        return currentPath.value.startsWith('/catalog');
    }

    return currentPath.value === href || currentPath.value.startsWith(`${href}/`);
}
</script>

<template>
    <div class="min-h-screen bg-surface">
        <Head :title="title" />

        <header class="border-b border-slate-200/80 bg-white">
            <div
                class="mx-auto flex max-w-6xl items-center justify-between gap-4 px-4 py-4 sm:px-6 lg:px-8"
            >
                <AppLogo href="/member" />

                <nav class="hidden items-center gap-1 md:flex">
                    <Link
                        v-for="item in nav"
                        :key="item.href"
                        :href="item.href"
                        class="rounded-xl px-3 py-2 text-sm font-medium transition"
                        :class="
                            isActive(item.href)
                                ? 'bg-brand-light text-brand'
                                : 'text-muted hover:bg-slate-100 hover:text-ink'
                        "
                    >
                        {{ item.label }}
                    </Link>
                </nav>

                <div class="flex items-center gap-2">
                    <div
                        class="hidden text-right sm:block"
                    >
                        <p class="text-sm font-medium text-ink">Member preview</p>
                        <p class="text-xs text-muted">Phase 1 shell</p>
                    </div>
                    <button
                        type="button"
                        class="inline-flex h-10 w-10 items-center justify-center rounded-xl border border-slate-200 text-muted md:hidden"
                        @click="mobileOpen = !mobileOpen"
                    >
                        <span class="sr-only">Toggle menu</span>
                        <svg
                            class="h-5 w-5"
                            fill="none"
                            viewBox="0 0 24 24"
                            stroke="currentColor"
                            stroke-width="1.75"
                        >
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5"
                            />
                        </svg>
                    </button>
                    <div
                        class="flex h-10 w-10 items-center justify-center rounded-full bg-accent-light text-sm font-semibold text-accent-dark"
                    >
                        M
                    </div>
                </div>
            </div>

            <nav
                v-if="mobileOpen"
                class="border-t border-slate-100 px-4 py-3 md:hidden"
            >
                <div class="flex flex-col gap-1">
                    <Link
                        v-for="item in nav"
                        :key="item.href"
                        :href="item.href"
                        class="rounded-xl px-3 py-2.5 text-sm font-medium"
                        :class="
                            isActive(item.href)
                                ? 'bg-brand-light text-brand'
                                : 'text-muted hover:bg-slate-100'
                        "
                        @click="mobileOpen = false"
                    >
                        {{ item.label }}
                    </Link>
                </div>
            </nav>
        </header>

        <main class="mx-auto max-w-6xl px-4 py-8 sm:px-6 lg:px-8">
            <slot />
        </main>
    </div>
</template>
