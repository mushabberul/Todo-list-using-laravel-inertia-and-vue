<script setup>
import { Head, useForm } from '@inertiajs/vue3';

const form = useForm({
    name: null,
    email: null,
    password: null,
    password_confirmation: null
});
</script>

<template>

    <Head title="Register Page" />
    <form @submit.prevent="form.post('/register', {
        onError: () => form.reset('password', 'password_confirmation')
    })">
        <div>
            <label>Name</label>
            <input type="text" v-model="form.name">
            <div v-if="form.errors.name">{{ form.errors.name }}</div>
        </div>
        <div>
            <label>Email</label>
            <input type="email" v-model="form.email">
            <div v-if="form.errors.email">{{ form.errors.email }}</div>
        </div>
        <div>
            <label for="name">Password</label>
            <input type="text" v-model="form.password">
            <div v-if="form.errors.password">{{ form.errors.password }}</div>
        </div>
        <div>
            <label for="name">Confirm Password</label>
            <input type="text" v-model="form.password_confirmation">
        </div>

        <button type="submit">Submit</button>
    </form>
</template>
