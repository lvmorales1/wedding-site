<script setup>
import { Head, router } from '@inertiajs/vue3';
import { computed } from 'vue';
import AdminNav from '../../components/admin/AdminNav.vue';
import SiteLayout from '../../layouts/SiteLayout.vue';
import { formatCents } from '../../money';

const props = defineProps({
    donations: Array,
});

const sum = (items) => items.reduce((total, donation) => total + donation.amount_cents, 0);
const received = computed(() => sum(props.donations.filter((donation) => donation.paid_at)));
const pendingPix = computed(() => props.donations.filter((donation) => !donation.paid_at && donation.payment_method === 'pix'));

const formatDate = (iso) => new Date(iso).toLocaleString('pt-BR', { day: '2-digit', month: '2-digit', hour: '2-digit', minute: '2-digit' });

const toggle = (donation) => {
    if (donation.paid_at && !confirm(`Desfazer a confirmação de ${donation.donor_name}?`)) {
        return;
    }

    router.post(`/admin/contribuicoes/${donation.id}/confirmar`, {}, { preserveScroll: true });
};

const destroy = (donation) => {
    const warning = donation.paid_at && donation.payment_method === 'card'
        ? '\n\nIsso não devolve o dinheiro: o estorno é feito no painel do Mercado Pago.'
        : '';

    if (confirm(`Excluir a contribuição de ${donation.donor_name} (${formatCents(donation.amount_cents)})?${warning}`)) {
        router.delete(`/admin/contribuicoes/${donation.id}`, { preserveScroll: true });
    }
};

const toggleWall = (donation) => router.post(`/admin/contribuicoes/${donation.id}/mural`, {}, { preserveScroll: true });
</script>

<template>
    <Head title="Contribuições" />

    <SiteLayout>
        <section class="mx-auto max-w-6xl px-6 pt-20 md:px-10 pb-32">
            <AdminNav current="donations" />

            <dl class="mt-10 grid gap-8 border-y border-ink py-8 sm:grid-cols-3">
                <div>
                    <dt class="eyebrow text-ink-soft">Recebido</dt>
                    <dd class="mt-1 font-serif text-4xl text-moss">{{ formatCents(received) }}</dd>
                </div>
                <div>
                    <dt class="eyebrow text-ink-soft">Pix a conferir</dt>
                    <dd class="mt-1 font-serif text-4xl">{{ pendingPix.length }}</dd>
                </div>
                <div>
                    <dt class="eyebrow text-ink-soft">Valor a conferir</dt>
                    <dd class="mt-1 font-serif text-4xl">{{ formatCents(sum(pendingPix)) }}</dd>
                </div>
            </dl>

            <p v-if="!donations.length" class="mt-16 font-serif text-2xl italic text-ink-soft">Nenhuma contribuição ainda.</p>

            <ul class="divide-y divide-line">
                <li
                    v-for="donation in donations"
                    :key="donation.id"
                    class="grid gap-3 py-6 md:grid-cols-12 md:items-baseline md:gap-6"
                    :class="{ 'opacity-60': !donation.paid_at && donation.payment_method === 'card' }"
                >
                    <div class="md:col-span-4">
                        <p class="font-serif text-2xl">{{ donation.donor_name }}</p>
                        <p class="text-sm text-ink-soft">{{ donation.goal_title }}</p>
                        <p v-if="donation.message" class="mt-3 border-l-2 border-line pl-3 font-serif text-lg italic">
                            “{{ donation.message }}”
                        </p>
                        <button
                            v-if="donation.message"
                            type="button"
                            class="mt-2 text-sm text-ink-soft underline underline-offset-4 hover:text-wine"
                            @click="toggleWall(donation)"
                        >{{ donation.show_on_wall ? 'No mural · ocultar' : 'Fora do mural · mostrar' }}</button>
                    </div>
                    <div class="text-sm text-ink-soft md:col-span-3">
                        <p class="eyebrow">{{ donation.payment_method === 'pix' ? 'Pix' : 'Cartão' }} · {{ donation.reference }}</p>
                        <p class="mt-1">{{ formatDate(donation.created_at) }}</p>
                    </div>
                    <p class="font-serif text-3xl md:col-span-2 md:text-right">{{ formatCents(donation.amount_cents) }}</p>
                    <div class="md:col-span-3 md:text-right">
                        <button
                            v-if="donation.payment_method === 'pix'"
                            type="button"
                            class="eyebrow px-4 py-3 transition-colors"
                            :class="donation.paid_at
                                ? 'text-moss hover:text-wine'
                                : 'bg-moss text-paper hover:bg-ink'"
                            @click="toggle(donation)"
                        >{{ donation.paid_at ? 'Recebido ✓' : 'Confirmar recebimento' }}</button>
                        <span v-else class="eyebrow" :class="donation.paid_at ? 'text-moss' : 'text-ink-soft'">
                            {{ donation.paid_at ? 'Aprovado' : 'Não concluído' }}
                        </span>
                        <button
                            type="button"
                            class="mt-2 block text-sm text-ink-soft underline underline-offset-4 hover:text-wine md:ml-auto"
                            @click="destroy(donation)"
                        >Excluir</button>
                    </div>
                </li>
            </ul>
        </section>
    </SiteLayout>
</template>
