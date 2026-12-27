<script setup>
import { Link } from '@inertiajs/vue3';
import GoalProgress from '../GoalProgress.vue';

defineProps({
    goals: Array,
});
</script>

<template>
    <div class="bg-wine text-paper">
        <section class="mx-auto max-w-6xl px-6 py-20 md:px-10 md:py-24">
            <div class="grid gap-6 border-b border-paper pb-3 md:grid-cols-12">
                <h2 class="font-serif text-4xl md:col-span-5">Presentes</h2>
                <p class="max-w-md text-paper/80 md:col-span-7 md:justify-self-end md:text-right">
                    Sério, ter vocês lá já é o presente. Mas se fizer questão, escolha uma das coisinhas abaixo e
                    contribua com o valor que quiser, no Pix ou no cartão.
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
</template>
