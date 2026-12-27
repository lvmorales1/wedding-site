<script setup>
import { Link, usePage } from '@inertiajs/vue3';

const wedding = usePage().props.wedding;
</script>

<template>
    <div class="min-h-screen">
        <header class="mx-auto flex max-w-6xl items-baseline justify-between px-6 pt-8 md:px-10">
            <Link href="/" class="font-serif text-2xl whitespace-nowrap italic">{{ wedding.couple }}</Link>
            <nav class="eyebrow flex gap-6 text-bark-soft">
                <Link href="/" class="hidden hover:text-olive sm:inline">O casamento</Link>
                <a href="/#presentes" class="hover:text-olive">Presentes</a>
            </nav>
        </header>

        <main>
            <slot />
        </main>

        <footer class="mx-auto mt-32 max-w-6xl px-6 md:px-10">
            <p class="border-t border-line py-10 font-serif text-lg italic text-bark-soft">Com carinho, {{ wedding.couple }}.</p>
        </footer>
    </div>
</template>
