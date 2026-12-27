<script setup>
import { formatCents } from '../money';

const props = defineProps({
    goal: Object,
});

const progress = Math.min(100, (props.goal.raised_cents / props.goal.target_cents) * 100);
</script>

<template>
    <div>
        <div class="flex items-baseline justify-between gap-4 text-sm">
            <span>
                <strong class="font-serif text-2xl font-medium text-olive">{{ formatCents(goal.raised_cents) }}</strong>
                <span class="text-bark-soft"> de {{ formatCents(goal.target_cents) }}</span>
            </span>
            <span v-if="goal.raised_cents >= goal.target_cents" class="eyebrow text-olive">Conseguimos!</span>
        </div>
        <div class="mt-3 h-[3px] bg-line">
            <div class="h-full bg-olive" :style="{ width: `${progress}%` }" />
        </div>
    </div>
</template>
