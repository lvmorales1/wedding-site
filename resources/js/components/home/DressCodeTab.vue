<script setup>
const palette = [
    { name: 'Vinho escuro', hex: '#340000' },
    { name: 'Vinho', hex: '#530000' },
    { name: 'Verde oliva', hex: '#233101' },
];

const wear = [
    'Social, mas sem formalidade: pense num almoço especial de fim de semana',
    'Vestidos leves, saias, macacões, linho',
    'Camisa de botão, polo, calça de alfaiataria ou chino',
    'Sapato confortável: a festa é de dia e vai longe',
];

const avoid = [
    'Traje de gala, vestido longo de festa, smoking',
    'Terno completo com gravata (pode deixar a gravata em casa)',
    'Branco ou off-white, pois essa cor já foi reservada para a noiva',
];
</script>

<template>
    <section class="mx-auto max-w-6xl px-6 md:px-10">
        <div class="grid gap-6 border-b border-ink pb-3 md:grid-cols-12">
            <h2 class="font-serif text-4xl md:col-span-5">Dress code</h2>
            <p class="max-w-md text-ink-soft md:col-span-7 md:justify-self-end md:text-right">
                Social casual. Venha bonito, mas confortável: é uma festa de dia, na beira do lago.
            </p>
        </div>

        <div class="pt-10">
            <p class="eyebrow text-moss">Nossas cores</p>
            <p class="mt-2 max-w-xl text-ink-soft">
                Não é obrigatório, mas se quiser combinar com a festa, essas são as cores da nossa paleta.
            </p>
            <ul class="mt-8 grid grid-cols-3 gap-3 md:gap-6">
                <li v-for="color in palette" :key="color.hex">
                    <div class="aspect-[3/4] w-full md:aspect-[4/3]" :style="{ backgroundColor: color.hex }" />
                    <p class="mt-3 font-serif text-xl md:text-2xl">{{ color.name }}</p>
                </li>
            </ul>
        </div>

        <div class="mt-20 grid gap-12 md:grid-cols-2">
            <div>
                <h3 class="font-serif text-3xl">Pode vir de</h3>
                <ul class="mt-6 divide-y divide-line border-t border-line">
                    <li v-for="item in wear" :key="item" class="py-4">{{ item }}</li>
                </ul>
            </div>
            <div>
                <h3 class="font-serif text-3xl">Melhor evitar</h3>
                <ul class="mt-6 divide-y divide-line border-t border-line">
                    <li v-for="item in avoid" :key="item" class="py-4">{{ item }}</li>
                </ul>
            </div>
        </div>
    </section>

    <div class="mt-24 bg-moss text-paper">
        <section class="mx-auto grid max-w-6xl gap-8 px-6 py-16 md:grid-cols-12 md:px-10 md:py-20">
            <h2 class="font-serif text-5xl md:col-span-5">Vai ter piscina!</h2>
            <div class="text-lg text-paper/80 md:col-span-7">
                <p>Se quiser dar um mergulho, traga roupa de banho, toalha e protetor solar.</p>
            </div>
        </section>
    </div>
</template>
