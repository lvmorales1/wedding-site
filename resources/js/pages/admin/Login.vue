<script setup>
import { Head, useForm } from '@inertiajs/vue3';
import SiteLayout from '../../layouts/SiteLayout.vue';

const form = useForm({ password: '' });
</script>

<template>
    <Head title="Entrar" />

    <SiteLayout>
        <section class="mx-auto max-w-md px-6 pt-24 md:pt-36 pb-32">
            <h1 class="font-serif text-5xl">Só os noivos.</h1>
            <form class="mt-10" @submit.prevent="form.post('/admin/entrar')">
                <label class="block">
                    <span class="eyebrow text-moss">Senha</span>
                    <input
                        v-model="form.password"
                        type="password"
                        required
                        autofocus
                        class="mt-2 block w-full border-b border-line bg-transparent py-2 font-serif text-2xl outline-none focus:border-ink"
                    >
                    <span v-if="form.errors.password" class="mt-2 block text-sm text-wine">{{ form.errors.password }}</span>
                </label>
                <button
                    type="submit"
                    :disabled="form.processing"
                    class="mt-10 bg-ink px-6 py-4 text-paper transition-colors hover:bg-moss disabled:opacity-50"
                >
                    <span class="eyebrow">Entrar</span>
                </button>
            </form>
        </section>
    </SiteLayout>
</template>
