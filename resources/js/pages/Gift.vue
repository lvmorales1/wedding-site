<script setup>
import { Head, Link, useForm } from '@inertiajs/vue3';
import { ref } from 'vue';
import GoalProgress from '../components/GoalProgress.vue';
import SiteLayout from '../layouts/SiteLayout.vue';
import { formatCents } from '../money';

const props = defineProps({
    goal: Object,
});

const suggestions = [5000, 10000, 20000].filter((cents) => cents <= props.goal.target_cents);
const customAmount = ref('');

const form = useForm({
    donor_name: '',
    message: '',
    show_on_wall: true,
    amount_cents: suggestions[0] ?? 5000,
});

const pickSuggestion = (cents) => {
    form.amount_cents = cents;
    customAmount.value = '';
};

const typeCustomAmount = () => {
    const cleaned = customAmount.value.replace(/[^\d,]/g, '').replace(',', '.');
    form.amount_cents = Math.round(Number(cleaned) * 100);
};

const submit = (method) => form.post(`/presentes/${props.goal.id}/${method}`);
</script>

<template>
    <Head :title="goal.title" />

    <SiteLayout>
        <section class="mx-auto grid max-w-6xl gap-16 px-6 pt-20 md:grid-cols-12 md:px-10 md:pt-28 pb-32">
            <div class="md:col-span-5">
                <Link href="/presentes" class="eyebrow text-ink-soft hover:text-moss">Voltar aos presentes</Link>
                <h1 class="mt-6 font-serif text-5xl leading-tight md:text-6xl">{{ goal.title }}</h1>
                <p v-if="goal.description" class="mt-4 text-lg text-ink-soft">{{ goal.description }}</p>
                <GoalProgress :goal="goal" class="mt-10" />
            </div>

            <form class="md:col-span-6 md:col-start-7" @submit.prevent="submit('pix')">
                <fieldset>
                    <legend class="eyebrow text-moss">Quanto você quer dar</legend>
                    <div class="mt-4 flex flex-wrap gap-3">
                        <button
                            v-for="cents in suggestions"
                            :key="cents"
                            type="button"
                            class="border px-5 py-3 font-serif text-xl transition-colors"
                            :class="form.amount_cents === cents && !customAmount
                                ? 'border-wine bg-wine text-paper'
                                : 'border-line hover:border-ink'"
                            @click="pickSuggestion(cents)"
                        >{{ formatCents(cents) }}</button>
                        <label class="flex items-center border border-line px-4 focus-within:border-ink">
                            <span class="text-ink-soft">R$</span>
                            <input
                                v-model="customAmount"
                                inputmode="decimal"
                                placeholder="outro valor"
                                class="w-32 bg-transparent px-2 py-3 font-serif text-xl outline-none placeholder:font-sans placeholder:text-sm placeholder:text-ink-soft"
                                @input="typeCustomAmount"
                            >
                        </label>
                    </div>
                    <p v-if="form.errors.amount_cents" class="mt-2 text-sm text-wine">O valor mínimo é R$ 1.</p>
                </fieldset>

                <label class="mt-10 block">
                    <span class="eyebrow text-moss">Seu nome</span>
                    <input
                        v-model="form.donor_name"
                        required
                        maxlength="120"
                        class="mt-2 block w-full border-b border-line bg-transparent py-2 font-serif text-2xl outline-none focus:border-ink"
                    >
                    <span v-if="form.errors.donor_name" class="mt-2 block text-sm text-wine">{{ form.errors.donor_name }}</span>
                </label>

                <label class="mt-10 block">
                    <span class="eyebrow text-moss">Um recado pra gente <span class="text-ink-soft normal-case tracking-normal font-normal">(se quiser)</span></span>
                    <textarea
                        v-model="form.message"
                        rows="3"
                        maxlength="1000"
                        class="mt-2 block w-full resize-none border-b border-line bg-transparent py-2 text-lg outline-none focus:border-ink"
                    />
                </label>

                <label v-if="form.message.trim()" class="mt-4 flex items-center gap-3 text-sm text-ink-soft">
                    <input v-model="form.show_on_wall" type="checkbox" class="size-4 accent-moss">
                    Pode mostrar meu recado no mural do site
                </label>

                <div class="mt-12 flex flex-col gap-3 sm:flex-row">
                    <button
                        type="submit"
                        :disabled="form.processing || form.amount_cents < 100"
                        class="bg-moss px-6 py-4 text-paper transition-colors hover:bg-ink disabled:opacity-50"
                    >
                        <span class="eyebrow">Pix de {{ formatCents(form.amount_cents || 0) }}</span>
                    </button>
                    <button
                        type="button"
                        :disabled="form.processing || form.amount_cents < 100"
                        class="border border-wine px-6 py-4 text-wine transition-colors hover:bg-wine hover:text-paper disabled:opacity-50"
                        @click="submit('cartao')"
                    >
                        <span class="eyebrow">Cartão de crédito</span>
                    </button>
                </div>
                <p v-if="form.errors.payment" class="mt-4 text-sm text-wine">{{ form.errors.payment }}</p>
                <p class="mt-4 text-sm text-ink-soft">O pagamento com cartão é feito no site do Mercado Pago.</p>
            </form>
        </section>
    </SiteLayout>
</template>
