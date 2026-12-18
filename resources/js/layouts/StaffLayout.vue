<script setup lang="ts">
import AppLogo from '@/components/AppLogo.vue';
import Input from '@/components/ui/Input.vue';
import { Head, Link, usePage } from '@inertiajs/vue3';
import { computed, ref } from 'vue';

defineProps<{
    title?: string;
}>();

const page = usePage();
const search = ref('');
const mobileOpen = ref(false);

const nav = [
    { label: 'Dashboard', href: '/staff', icon: 'dashboard' },
    { label: 'Catalog', href: '/staff/catalog', icon: 'catalog' },
    { label: 'Circulation', href: '/staff/circulation', icon: 'circulation' },
    { label: 'Members', href: '/staff/members', icon: 'members' },
    { label: 'Reports', href: '/staff/reports', icon: 'reports' },
    { label: 'Settings', href: '/staff/settings', icon: 'settings' },
];

const currentPath = computed(() => page.url.split('?')[0] ?? '/');

function isActive(href: string) {
    if (href === '/staff') {
        return currentPath.value === '/staff';
    }

    return currentPath.value === href || currentPath.value.startsWith(`${href}/`);
}
</script>

<template>
    <div class="min-h-screen bg-surface lg:flex">
        <Head :title="title" />

        <aside
            class="fixed inset-y-0 left-0 z-40 w-64 -translate-x-full border-r border-teal-900/20 bg-brand text-white transition lg:static lg:translate-x-0"
            :class="{ 'translate-x-0': mobileOpen }"
        >
            <div class="flex h-16 items-center border-b border-white/10 px-5">
                <AppLogo href="/staff" inverted />
            </div>

            <nav class="space-y-1 p-3">
                <Link
                    v-for="item in nav"
                    :key="item.href"
                    :href="item.href"
                    class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium transition"
                    :class="
                        isActive(item.href)
                            ? 'bg-white/15 text-white'
                            : 'text-teal-50/80 hover:bg-white/10 hover:text-white'
                    "
                    @click="mobileOpen = false"
                >
                    <span
                        class="flex h-8 w-8 items-center justify-center rounded-lg bg-white/10 text-xs font-semibold uppercase"
                    >
                        {{ item.label.slice(0, 1) }}
                    </span>
                    {{ item.label }}
                </Link>
            </nav>
        </aside>

        <div
            v-if="mobileOpen"
            class="fixed inset-0 z-30 bg-ink/40 lg:hidden"
            @click="mobileOpen = false"
        />

        <div class="flex min-w-0 flex-1 flex-col">
            <header
                class="sticky top-0 z-20 flex h-16 items-center gap-3 border-b border-slate-200/80 bg-white/95 px-4 backdrop-blur sm:px-6"
            >
                <button
                    type="button"
                    class="inline-flex h-10 w-10 items-center justify-center rounded-xl border border-slate-200 text-muted lg:hidden"
                    @click="mobileOpen = true"
                >
                    <span class="sr-only">Open menu</span>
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

                <div class="relative max-w-xl flex-1">
                    <Input
                        v-model="search"
                        type="search"
                        placeholder="Search books, members, barcodes…"
                    />
                </div>

                <div class="ml-auto flex items-center gap-3">
                    <div class="hidden text-right sm:block">
                        <p class="text-sm font-medium text-ink">Staff preview</p>
                        <p class="text-xs text-muted">Phase 1 shell</p>
                    </div>
                    <div
                        class="flex h-10 w-10 items-center justify-center rounded-full bg-brand-light text-sm font-semibold text-brand"
                    >
                        S
                    </div>
                </div>
            </header>

            <main class="flex-1 px-4 py-6 sm:px-6 lg:px-8">
                <slot />
            </main>
        </div>
    </div>
</template>
