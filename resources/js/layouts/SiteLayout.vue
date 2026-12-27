<script setup>
import { Link, usePage } from '@inertiajs/vue3';

const wedding = usePage().props.wedding;
</script>

<template>
    <div class="flex min-h-screen flex-col">
        <div class="bg-moss text-paper">
            <header class="mx-auto flex max-w-6xl items-baseline justify-between px-6 py-8 md:px-10">
                <Link href="/" class="font-serif text-2xl whitespace-nowrap italic">{{ wedding.couple }}</Link>
                <nav class="eyebrow hidden gap-6 text-paper/70 sm:flex">
                    <Link href="/" preserve-state class="hover:text-paper">O casamento</Link>
                    <Link href="/presentes" preserve-state class="hover:text-paper">Presentes</Link>
                    <Link href="/dress-code" preserve-state class="hover:text-paper">Dress code</Link>
                </nav>
            </header>
        </div>

        <main class="flex-1">
            <slot />
        </main>

        <footer class="mx-auto w-full max-w-6xl px-6 md:px-10">
            <p class="border-t border-line py-10 font-serif text-lg italic text-ink-soft">Com carinho, {{ wedding.couple }}.</p>
        </footer>
    </div>
</template>
