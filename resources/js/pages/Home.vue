<script setup>
import { Head, Link, usePage } from '@inertiajs/vue3';
import { computed, onBeforeUnmount, onMounted, ref, watch } from 'vue';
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
const tabIndex = (key) => tabs.findIndex((tab) => tab.key === key);
const currentTab = computed(() => tabs[tabIndex(props.tab)]);
const direction = ref(1);

watch(() => props.tab, (next, previous) => {
    direction.value = tabIndex(next) > tabIndex(previous) ? 1 : -1;
});

const tabLabels = {};
const underline = ref({ left: 0, width: 0 });
const underlineAnimates = ref(false);
const moveUnderline = () => {
    const label = tabLabels[props.tab];
    underline.value = { left: label.offsetLeft, width: label.offsetWidth };
};
const linksObserver = new ResizeObserver(moveUnderline);

onMounted(() => {
    moveUnderline();
    Object.values(tabLabels).forEach((label) => linksObserver.observe(label));
    requestAnimationFrame(() => {
        underlineAnimates.value = true;
    });
});
onBeforeUnmount(() => linksObserver.disconnect());
watch(() => props.tab, moveUnderline, { flush: 'post' });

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

            <nav class="relative mx-auto flex max-w-6xl justify-between px-6 md:justify-start md:gap-12 md:px-10">
                <Link
                    v-for="item in tabs"
                    :key="item.key"
                    :href="item.href"
                    preserve-scroll
                    preserve-state
                    class="eyebrow pb-[1.125rem] whitespace-nowrap transition-colors duration-300 max-md:tracking-[0.1em]"
                    :class="item.key === tab ? 'text-paper' : 'text-paper/60 hover:text-paper'"
                    :aria-current="item.key === tab ? 'page' : undefined"
                ><span :ref="(label) => { if (label) tabLabels[item.key] = label; }">{{ item.label }}</span></Link>
                <span
                    aria-hidden="true"
                    class="absolute bottom-0 left-0 h-0.5 bg-paper"
                    :class="{ 'transition-[transform,width] duration-400 ease-[cubic-bezier(0.2,0.7,0.2,1)] motion-reduce:transition-none': underlineAnimates }"
                    :style="{ width: `${underline.width}px`, transform: `translateX(${underline.left}px)` }"
                />
            </nav>
        </div>

        <div class="relative overflow-x-clip" :style="{ '--tab-shift': `${direction * 1.5}rem` }">
            <Transition name="tab">
                <div :key="tab" :class="tab === 'gifts' ? 'pb-0' : 'py-20 md:py-24'">
                    <WeddingTab v-if="tab === 'wedding'" :calendar="calendar" />
                    <GiftsTab v-else-if="tab === 'gifts'" :goals="goals" :wall="wall" />
                    <DressCodeTab v-else />
                </div>
            </Transition>
        </div>
    </SiteLayout>
</template>
