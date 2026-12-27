<script setup>
import { Head, Link, usePage } from '@inertiajs/vue3';
import DressCodeTab from '../components/home/DressCodeTab.vue';
import GiftsTab from '../components/home/GiftsTab.vue';
import WeddingTab from '../components/home/WeddingTab.vue';
import SiteLayout from '../layouts/SiteLayout.vue';

const props = defineProps({
    tab: String,
    goals: Array,
    wall: Array,
    calendar: Object,
});

const tabs = [
    { key: 'wedding', label: 'O casamento', href: '/' },
    { key: 'gifts', label: 'Presentes', href: '/presentes' },
    { key: 'dress-code', label: 'Dress code', href: '/dress-code' },
];
const currentTab = tabs.find((tab) => tab.key === props.tab);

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
    <Head :title="tab === 'wedding' ? wedding.couple : `${currentTab.label} · ${wedding.couple}`" />

    <SiteLayout>
        <div class="bg-moss text-paper">
            <section class="mx-auto grid max-w-6xl gap-12 px-6 pt-16 pb-20 md:grid-cols-12 md:px-10 md:pt-28 md:pb-28">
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

            <nav class="mx-auto flex max-w-6xl gap-8 overflow-x-auto px-6 md:gap-12 md:px-10">
                <Link
                    v-for="item in tabs"
                    :key="item.key"
                    :href="item.href"
                    preserve-scroll
                    class="eyebrow shrink-0 border-b-2 pb-4 transition-colors"
                    :class="item.key === tab ? 'border-paper text-paper' : 'border-transparent text-paper/60 hover:text-paper'"
                    :aria-current="item.key === tab ? 'page' : undefined"
                >{{ item.label }}</Link>
            </nav>
        </div>

        <div :class="tab === 'gifts' ? 'pb-0' : 'py-20 md:py-24'">
            <WeddingTab v-if="tab === 'wedding'" :calendar="calendar" />
            <GiftsTab v-else-if="tab === 'gifts'" :goals="goals" :wall="wall" />
            <DressCodeTab v-else />
        </div>
    </SiteLayout>
</template>
