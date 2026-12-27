<script setup>
import { Head, Link } from '@inertiajs/vue3';
import SiteLayout from '../layouts/SiteLayout.vue';

const props = defineProps({
    status: String,
    donorName: String,
    goalId: Number,
});

const firstName = props.donorName?.split(' ')[0];
const isPending = ['pending', 'in_process'].includes(props.status);
</script>

<template>
    <Head title="Presente" />

    <SiteLayout>
        <section class="mx-auto max-w-3xl px-6 pt-24 md:px-10 md:pt-36">
            <template v-if="status === 'approved'">
                <p class="eyebrow text-olive">Pagamento aprovado</p>
                <h1 class="mt-6 font-serif text-5xl leading-tight md:text-7xl">
                    Recebemos<span v-if="firstName">, <span class="italic text-clay">{{ firstName }}</span></span>.
                </h1>
                <p class="mt-6 text-lg text-bark-soft">Muito obrigado pelo carinho. Já está contando lá na meta.</p>
            </template>

            <template v-else-if="isPending">
                <p class="eyebrow text-olive">Pagamento em análise</p>
                <h1 class="mt-6 font-serif text-5xl leading-tight md:text-7xl">Quase lá.</h1>
                <p class="mt-6 text-lg text-bark-soft">
                    O Mercado Pago ainda está confirmando o pagamento. Assim que aprovar, ele aparece na meta. Não precisa
                    fazer nada.
                </p>
            </template>

            <template v-else>
                <p class="eyebrow text-clay">Pagamento não concluído</p>
                <h1 class="mt-6 font-serif text-5xl leading-tight md:text-7xl">Não deu certo dessa vez.</h1>
                <p class="mt-6 text-lg text-bark-soft">Nada foi cobrado. Você pode tentar de novo ou usar o Pix.</p>
            </template>

            <Link
                :href="goalId && status !== 'approved' && !isPending ? `/presentes/${goalId}` : '/#presentes'"
                class="eyebrow mt-12 inline-block border-b border-bark pb-1 hover:border-olive hover:text-olive"
            >
                {{ goalId && status !== 'approved' && !isPending ? 'Tentar de novo' : 'Voltar aos presentes' }}
            </Link>
        </section>
    </SiteLayout>
</template>
