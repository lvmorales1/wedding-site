<script setup>
import { Link, router } from '@inertiajs/vue3';

defineProps({
    current: String,
});

const links = [
    { key: 'donations', label: 'Contribuições', href: '/admin' },
    { key: 'goals', label: 'Presentes', href: '/admin/presentes' },
];
</script>

<template>
    <div class="flex flex-wrap items-baseline justify-between gap-4 border-b border-ink pb-4">
        <nav class="flex gap-8">
            <Link
                v-for="link in links"
                :key="link.key"
                :href="link.href"
                class="font-serif text-4xl md:text-5xl"
                :class="link.key === current ? 'text-ink' : 'text-ink-soft/60 hover:text-ink'"
            >{{ link.label }}</Link>
        </nav>
        <button type="button" class="eyebrow text-ink-soft hover:text-moss" @click="router.post('/admin/sair')">Sair</button>
    </div>
</template>
