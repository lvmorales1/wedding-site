<script setup>
import { useForm } from '@inertiajs/vue3';
import { ref } from 'vue';
import { formatCents } from '../../money';

const props = defineProps({
    goal: Object,
    nextPosition: Number,
});

const form = useForm({
    title: props.goal?.title ?? '',
    description: props.goal?.description ?? '',
    target_cents: props.goal?.target_cents ?? 10000,
    position: props.goal?.position ?? props.nextPosition,
});

const amountText = ref(String(form.target_cents / 100).replace('.', ','));

const typeAmount = () => {
    const cleaned = amountText.value.replace(/[^\d,]/g, '').replace(',', '.');
    form.target_cents = Math.round(Number(cleaned) * 100);
};

const submit = () => {
    if (props.goal) {
        form.put(`/admin/presentes/${props.goal.id}`, { preserveScroll: true });
        return;
    }

    form.post('/admin/presentes', {
        preserveScroll: true,
        onSuccess: () => {
            form.reset();
            amountText.value = String(form.target_cents / 100);
        },
    });
};

const destroy = () => {
    if (confirm(`Apagar "${props.goal.title}"?`)) {
        form.delete(`/admin/presentes/${props.goal.id}`, { preserveScroll: true });
    }
};

const inputClass = 'mt-1 block w-full border-b border-line bg-transparent py-2 outline-none focus:border-ink';
</script>

<template>
    <form class="grid gap-6 md:grid-cols-12 md:items-end" @submit.prevent="submit">
        <label class="md:col-span-4">
            <span class="eyebrow text-ink-soft">Nome</span>
            <input v-model="form.title" required maxlength="120" :class="[inputClass, 'font-serif text-2xl']">
            <span v-if="form.errors.title" class="mt-1 block text-sm text-wine">{{ form.errors.title }}</span>
        </label>

        <label class="md:col-span-4">
            <span class="eyebrow text-ink-soft">Descrição</span>
            <input v-model="form.description" maxlength="300" :class="inputClass">
        </label>

        <label class="md:col-span-2">
            <span class="eyebrow text-ink-soft">Meta (R$)</span>
            <input
                v-model="amountText"
                inputmode="decimal"
                required
                :class="[inputClass, 'font-serif text-2xl']"
                @input="typeAmount"
            >
            <span v-if="form.errors.target_cents" class="mt-1 block text-sm text-wine">Mínimo de R$ 1.</span>
        </label>

        <label class="md:col-span-1">
            <span class="eyebrow text-ink-soft">Ordem</span>
            <input v-model.number="form.position" type="number" min="0" max="1000" required :class="inputClass">
        </label>

        <div class="flex items-center gap-4 md:col-span-1 md:justify-end">
            <button
                type="submit"
                :disabled="form.processing || !form.isDirty"
                class="eyebrow bg-moss px-4 py-3 text-paper transition-colors hover:bg-ink disabled:opacity-40"
            >{{ goal ? 'Salvar' : 'Adicionar' }}</button>
        </div>

        <p v-if="goal" class="flex flex-wrap items-baseline gap-x-6 gap-y-1 text-sm text-ink-soft md:col-span-12">
            <span>{{ formatCents(goal.raised_cents) }} recebidos · {{ goal.donations_count }} contribuições</span>
            <button
                v-if="!goal.donations_count"
                type="button"
                class="underline decoration-line underline-offset-4 hover:text-wine"
                @click="destroy"
            >Apagar</button>
        </p>
    </form>
</template>
