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
                <strong class="font-serif text-2xl font-medium">{{ formatCents(goal.raised_cents) }}</strong>
                <span class="opacity-70"> de {{ formatCents(goal.target_cents) }}</span>
            </span>
            <span v-if="goal.raised_cents >= goal.target_cents" class="eyebrow">Conseguimos!</span>
        </div>
        <div class="mt-3 h-[3px] bg-current/15">
            <div class="h-full bg-current" :style="{ width: `${progress}%` }" />
        </div>
    </div>
</template>
