<script setup>
import { Head, usePage } from '@inertiajs/vue3';
import { computed } from 'vue';
import AdminNav from '../../components/admin/AdminNav.vue';
import GoalForm from '../../components/admin/GoalForm.vue';
import SiteLayout from '../../layouts/SiteLayout.vue';

const props = defineProps({
    goals: Array,
});

const page = usePage();
const nextPosition = computed(() => Math.max(-1, ...props.goals.map((goal) => goal.position)) + 1);
</script>

<template>
    <Head title="Presentes" />

    <SiteLayout>
        <section class="mx-auto max-w-6xl px-6 pt-20 pb-32 md:px-10">
            <AdminNav current="goals" />

            <p v-if="page.props.errors.goal" class="mt-6 text-wine">{{ page.props.errors.goal }}</p>

            <div class="mt-10 bg-moss/5 p-6 md:p-8">
                <h2 class="eyebrow text-moss">Novo presente</h2>
                <GoalForm :key="goals.length" :next-position="nextPosition" class="mt-4" />
            </div>

            <ul class="mt-6 divide-y divide-line">
                <li v-for="goal in goals" :key="goal.id" class="py-8">
                    <GoalForm :key="`${goal.id}-${goal.title}-${goal.target_cents}-${goal.position}`" :goal="goal" />
                </li>
            </ul>
        </section>
    </SiteLayout>
</template>
