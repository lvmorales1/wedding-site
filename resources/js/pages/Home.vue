<script setup>
import { Head, Link, usePage } from '@inertiajs/vue3';
import GoalProgress from '../components/GoalProgress.vue';
import SiteLayout from '../layouts/SiteLayout.vue';

defineProps({
    goals: Array,
});

const wedding = usePage().props.wedding;
const date = new Date(wedding.date.replace(' ', 'T'));
const daysLeft = Math.ceil((date - new Date()) / 86_400_000);
const day = date.toLocaleDateString('pt-BR', { day: 'numeric' });
const month = date.toLocaleDateString('pt-BR', { month: 'long' });
const year = date.getFullYear();
const weekday = date.toLocaleDateString('pt-BR', { weekday: 'long' });
const [firstName, secondName] = wedding.couple.split('&').map((name) => name.trim());
</script>

<template>
    <Head :title="wedding.couple" />

    <SiteLayout>
        <div class="bg-moss text-paper">
            <section class="mx-auto grid max-w-6xl gap-12 px-6 pt-16 pb-28 md:grid-cols-12 md:px-10 md:pt-28 md:pb-36">
                <div class="md:col-span-8">
                    <p class="eyebrow text-paper/70">Vamos nos casar!</p>
                    <h1 class="mt-6 font-serif text-7xl leading-[0.9] font-medium md:text-[9rem]">
                        {{ firstName }}
                        <span class="block pl-[12%] italic"><span class="text-paper/60">&amp;</span> {{ secondName }}</span>
                    </h1>
                </div>

                <aside class="self-end border-l border-paper/25 pl-6 md:col-span-4">
                    <p class="font-serif text-6xl leading-none">{{ day }}</p>
                    <p class="mt-2 font-serif text-2xl italic">de {{ month }} de {{ year }}</p>
                    <p class="eyebrow mt-4 text-paper/70">{{ weekday }} · {{ wedding.city }}</p>
                    <p v-if="daysLeft > 0" class="mt-8 text-sm text-paper/70">
                        Faltam <strong class="font-bold text-paper">{{ daysLeft }}</strong> dias.
                    </p>
                </aside>
            </section>
        </div>

        <section class="mx-auto max-w-6xl px-6 py-24 md:px-10 md:py-32">
            <div class="flex flex-wrap items-baseline justify-between gap-4 border-b border-ink pb-3">
                <h2 class="font-serif text-4xl">A festa</h2>
                <a
                    :href="`https://maps.google.com/?q=${encodeURIComponent(wedding.venue.address)}`"
                    target="_blank"
                    rel="noopener"
                    class="text-wine underline decoration-line underline-offset-4 hover:text-moss hover:decoration-moss"
                >{{ wedding.venue.place }} · {{ wedding.venue.address }}</a>
            </div>

            <dl class="divide-y divide-line">
                <div v-for="item in wedding.schedule" :key="item.time" class="grid items-baseline gap-2 py-8 md:grid-cols-12">
                    <dt class="font-serif text-5xl text-moss md:col-span-2">{{ item.time }}</dt>
                    <dd class="font-serif text-3xl md:col-span-10">{{ item.label }}</dd>
                </div>
            </dl>
        </section>

        <div class="bg-wine text-paper">
            <section id="presentes" class="mx-auto max-w-6xl px-6 py-24 md:px-10 md:py-32">
                <div class="grid gap-6 border-b border-paper pb-3 md:grid-cols-12">
                    <h2 class="font-serif text-4xl md:col-span-5">Presentes</h2>
                    <p class="max-w-md text-paper/80 md:col-span-7 md:justify-self-end md:text-right">
                        Sério, ter vocês lá já é o presente. Mas se fizer questão, escolha uma das coisinhas abaixo e
                        contribua com o valor que quiser.
                    </p>
                </div>

                <ul class="divide-y divide-paper/20">
                    <li v-for="goal in goals" :key="goal.id" class="grid gap-4 py-10 md:grid-cols-12 md:gap-8">
                        <div class="md:col-span-5">
                            <h3 class="font-serif text-3xl">{{ goal.title }}</h3>
                            <p v-if="goal.description" class="mt-2 text-paper/75">{{ goal.description }}</p>
                        </div>

                        <div class="self-end md:col-span-5">
                            <GoalProgress :goal="goal" />
                        </div>

                        <div class="self-end md:col-span-2 md:text-right">
                            <Link
                                :href="`/presentes/${goal.id}`"
                                class="eyebrow inline-block border-b border-paper pb-1 hover:opacity-70"
                            >Presentear</Link>
                        </div>
                    </li>
                </ul>
            </section>
        </div>
    </SiteLayout>
</template>
