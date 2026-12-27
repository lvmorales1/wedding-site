<script setup>
import { usePage } from '@inertiajs/vue3';

defineProps({
    calendar: Object,
});

const wedding = usePage().props.wedding;
const mapQuery = encodeURIComponent(`${wedding.venue.place}, ${wedding.venue.address}`);
</script>

<template>
    <section class="mx-auto max-w-6xl px-6 md:px-10">
        <div class="flex flex-wrap items-baseline justify-between gap-4 border-b border-ink pb-3">
            <h2 class="font-serif text-4xl">Programação</h2>
            <p class="flex flex-wrap items-baseline gap-x-6 gap-y-2">
                <span class="eyebrow text-ink-soft">Salvar na agenda</span>
                <a :href="calendar.google" target="_blank" rel="noopener" class="eyebrow border-b border-ink pb-1 hover:border-moss hover:text-moss">Google</a>
                <a :href="calendar.ics" class="eyebrow border-b border-ink pb-1 hover:border-moss hover:text-moss">iPhone e Outlook</a>
            </p>
        </div>

        <dl class="divide-y divide-line">
            <div v-for="item in wedding.schedule" :key="item.time" class="grid items-baseline gap-2 py-8 md:grid-cols-12">
                <dt class="font-serif text-5xl text-moss md:col-span-2">{{ item.time }}</dt>
                <dd class="font-serif text-3xl md:col-span-10">{{ item.label }}</dd>
            </div>
        </dl>
    </section>

    <section class="mx-auto mt-24 max-w-6xl px-6 md:px-10">
        <h2 class="border-b border-ink pb-3 font-serif text-4xl">O que vai ter pra comer</h2>

        <div class="grid gap-10 pt-10 md:grid-cols-3">
            <div v-for="course in wedding.menu" :key="course.title">
                <p class="eyebrow text-moss">{{ course.time }}</p>
                <h3 class="mt-2 font-serif text-3xl">{{ course.title }}</h3>
                <ul class="mt-4 space-y-1 text-ink-soft">
                    <li v-for="item in course.items" :key="item">{{ item }}</li>
                </ul>
            </div>
        </div>
    </section>

    <section class="mx-auto mt-24 max-w-6xl px-6 md:px-10">
        <h2 class="border-b border-ink pb-3 font-serif text-4xl">Como chegar</h2>

        <div class="grid gap-10 pt-10 md:grid-cols-12">
            <div class="md:col-span-4">
                <p class="font-serif text-3xl">{{ wedding.venue.place }}</p>
                <p class="mt-2 text-ink-soft">{{ wedding.venue.address }}</p>
                <p class="mt-6 flex flex-wrap gap-x-6 gap-y-3">
                    <a
                        :href="`https://www.google.com/maps/search/?api=1&query=${mapQuery}`"
                        target="_blank"
                        rel="noopener"
                        class="eyebrow border-b border-ink pb-1 hover:border-moss hover:text-moss"
                    >Abrir no Google Maps</a>
                    <a
                        :href="`https://waze.com/ul?q=${mapQuery}&navigate=yes`"
                        target="_blank"
                        rel="noopener"
                        class="eyebrow border-b border-ink pb-1 hover:border-moss hover:text-moss"
                    >Abrir no Waze</a>
                </p>
            </div>
            <iframe
                :src="`https://www.google.com/maps?q=${mapQuery}&output=embed`"
                title="Mapa do local da festa"
                loading="lazy"
                referrerpolicy="no-referrer-when-downgrade"
                class="aspect-[4/3] w-full border border-line md:col-span-8 md:aspect-[16/9]"
            />
        </div>
    </section>
</template>
