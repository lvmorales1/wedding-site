<script setup>
import { Head, Link } from '@inertiajs/vue3';
import QRCode from 'qrcode';
import { onMounted, ref } from 'vue';
import SiteLayout from '../layouts/SiteLayout.vue';
import { formatCents } from '../money';

const props = defineProps({
    goalTitle: String,
    donorName: String,
    amountCents: Number,
    payload: String,
});

const qrCode = ref('');
const copied = ref(false);

onMounted(async () => {
    qrCode.value = await QRCode.toString(props.payload, {
        type: 'svg',
        margin: 0,
        color: { dark: '#3b2a1e', light: '#00000000' },
    });
});

const copy = async () => {
    await navigator.clipboard.writeText(props.payload);
    copied.value = true;
    setTimeout(() => (copied.value = false), 2500);
};
</script>

<template>
    <Head title="Pix" />

    <SiteLayout>
        <section class="mx-auto grid max-w-6xl gap-16 px-6 pt-20 md:grid-cols-12 md:px-10 md:pt-28">
            <div class="md:col-span-5">
                <p class="eyebrow text-olive">{{ goalTitle }}</p>
                <h1 class="mt-6 font-serif text-5xl leading-tight md:text-6xl">
                    Obrigado, <span class="italic text-clay">{{ donorName.split(' ')[0] }}</span>.
                </h1>
                <p class="mt-6 text-lg text-bark-soft">
                    Abra o app do seu banco, escolha pagar com Pix e use o copia e cola ou leia o QR code.
                    O valor de <strong class="text-bark">{{ formatCents(amountCents) }}</strong> já vem preenchido.
                </p>
                <p class="mt-4 text-bark-soft">
                    Depois de pagar, pode fechar esta página. A gente confere e marca aqui no site.
                </p>
                <Link href="/#presentes" class="eyebrow mt-10 inline-block border-b border-bark pb-1 hover:border-olive hover:text-olive">
                    Voltar aos presentes
                </Link>
            </div>

            <div class="flex flex-col md:col-span-6 md:col-start-7">
                <div class="order-2 mx-auto mt-10 aspect-square w-full max-w-xs border border-line p-6 md:order-none md:mx-0 md:mt-0">
                    <div class="h-full w-full" v-html="qrCode" />
                </div>

                <p class="eyebrow text-olive md:mt-10">Pix copia e cola</p>
                <div class="mt-3 flex border border-line">
                    <input
                        :value="payload"
                        readonly
                        class="min-w-0 flex-1 bg-transparent px-4 py-3 font-mono text-xs text-bark-soft outline-none"
                        @focus="$event.target.select()"
                    >
                    <button type="button" class="eyebrow shrink-0 bg-bark px-5 text-paper hover:bg-olive" @click="copy">
                        {{ copied ? 'Copiado' : 'Copiar' }}
                    </button>
                </div>
            </div>
        </section>
    </SiteLayout>
</template>
