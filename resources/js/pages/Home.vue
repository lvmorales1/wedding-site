<script setup>
import { Head, usePage } from '@inertiajs/vue3';
import SiteLayout from '../layouts/SiteLayout.vue';

defineProps({
    goals: Array,
});

const money = new Intl.NumberFormat('pt-BR', { style: 'currency', currency: 'BRL', maximumFractionDigits: 0 });
const formatCents = (cents) => money.format(cents / 100);
const progress = (goal) => Math.min(100, (goal.raised_cents / goal.target_cents) * 100);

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
        <section class="mx-auto grid max-w-6xl gap-12 px-6 pt-24 md:grid-cols-12 md:px-10 md:pt-36">
            <div class="md:col-span-8">
                <p class="eyebrow text-olive">Vamos nos casar</p>
                <h1 class="mt-6 font-serif text-7xl leading-[0.9] font-medium md:text-[9rem]">
                    {{ firstName }}
                    <span class="block pl-[12%] italic text-clay">&amp; {{ secondName }}</span>
                </h1>
            </div>

            <aside class="self-end border-l border-line pl-6 md:col-span-4">
                <p class="font-serif text-6xl leading-none">{{ day }}</p>
                <p class="mt-2 font-serif text-2xl italic">de {{ month }} de {{ year }}</p>
                <p class="eyebrow mt-4 text-bark-soft">{{ weekday }} · {{ wedding.city }}</p>
                <p v-if="daysLeft > 0" class="mt-8 text-sm text-bark-soft">
                    Faltam <strong class="font-bold text-bark">{{ daysLeft }}</strong> dias.
                </p>
            </aside>
        </section>

        <section class="mx-auto mt-32 max-w-6xl px-6 md:px-10">
            <div class="flex flex-wrap items-baseline justify-between gap-4 border-b border-bark pb-3">
                <h2 class="font-serif text-4xl">A festa</h2>
                <a
                    :href="`https://maps.google.com/?q=${encodeURIComponent(wedding.venue.address)}`"
                    target="_blank"
                    rel="noopener"
                    class="text-bark-soft underline decoration-line underline-offset-4 hover:text-olive hover:decoration-olive"
                >{{ wedding.venue.place }} · {{ wedding.venue.address }}</a>
            </div>

            <dl class="divide-y divide-line">
                <div v-for="item in wedding.schedule" :key="item.time" class="grid items-baseline gap-2 py-8 md:grid-cols-12">
                    <dt class="font-serif text-5xl text-olive md:col-span-2">{{ item.time }}</dt>
                    <dd class="font-serif text-3xl md:col-span-10">{{ item.label }}</dd>
                </div>
            </dl>
        </section>

        <section id="presentes" class="mx-auto mt-32 max-w-6xl px-6 md:px-10">
            <div class="grid gap-6 border-b border-bark pb-3 md:grid-cols-12">
                <h2 class="font-serif text-4xl md:col-span-5">Presentes</h2>
                <p class="max-w-md text-bark-soft md:col-span-7 md:justify-self-end md:text-right">
                    Sério, ter vocês lá já é o presente. Mas se fizer questão, escolha uma das coisinhas abaixo e
                    contribua com o valor que quiser.
                </p>
            </div>

            <ul class="divide-y divide-line">
                <li v-for="goal in goals" :key="goal.id" class="grid gap-4 py-10 md:grid-cols-12 md:gap-8">
                    <div class="md:col-span-5">
                        <h3 class="font-serif text-3xl">{{ goal.title }}</h3>
                        <p v-if="goal.description" class="mt-2 text-bark-soft">{{ goal.description }}</p>
                    </div>

                    <div class="self-end md:col-span-7">
                        <div class="flex items-baseline justify-between gap-4 text-sm">
                            <span>
                                <strong class="font-serif text-2xl font-medium text-olive">{{ formatCents(goal.raised_cents) }}</strong>
                                <span class="text-bark-soft"> de {{ formatCents(goal.target_cents) }}</span>
                            </span>
                            <span v-if="goal.raised_cents >= goal.target_cents" class="eyebrow text-olive">Conseguimos!</span>
                        </div>
                        <div class="mt-3 h-[3px] bg-line">
                            <div class="h-full bg-olive" :style="{ width: `${progress(goal)}%` }" />
                        </div>
                    </div>
                </li>
            </ul>
        </section>
    </SiteLayout>
</template>
