<script setup>
import { Head, Link, useForm } from '@inertiajs/vue3';
import { route } from 'ziggy-js';
import { defineProps } from 'vue';


const props = defineProps({
    birthplaces: {
        type: Array,
        required: true,
    },
});
const form = useForm({
    name: '',
    email: '',
    birthplace_id: '', 
});

const submit = () => {
    form.post(route('programmers.store'), {
        onSuccess: (response) => {
            console.log('Programmer creation successful!');
            form.reset();
        },
        onError: (errors) => {
            console.error('Validation Errors:', errors);
        },
        onFinish: () => {
            console.log('Form submission cycle finished.');
        }
    });
};


</script>

<template>
    <Head title="Create New Programmer" />

    <div class="container mx-auto p-6 bg-gray-50 min-h-screen">
        <div class="max-w-lg mx-auto bg-white p-8 rounded-lg shadow-xl">
            <h1 class="text-3xl font-bold text-indigo-700 mb-6 border-b pb-3">
                Register New Programmer
            </h1>

            <form @submit.prevent="submit" class="space-y-4">
                <div class="space-y-2">
                    <label for="name" class="block text-sm font-medium text-gray-700">Name</label>
                    <input id="name" type="text" v-model="form.name" required
                        class="w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500" />
                    <div v-if="form.errors.name" class="text-red-500 text-sm">{{ form.errors.name }}</div>
                </div>

                <div class="space-y-2">
                    <label for="email" class="block text-sm font-medium text-gray-700">Email</label>
                    <input id="email" type="email" v-model="form.email" required
                        class="w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500" />
                    <div v-if="form.errors.email" class="text-red-500 text-sm">{{ form.errors.email }}</div>
                </div>

                <div class="space-y-2 pt-4 border-t">
                    <label for="birthplace_id" class="block text-sm font-medium text-gray-700">Birthplace</label>
                    <select id="birthplace_id" v-model="form.birthplace_id" required
                        class="w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                        <option value="" disabled>Select a District and Country</option>
                        <option v-for="birthplace in props.birthplaces" :key="birthplace.id" :value="birthplace.id">
                            {{ birthplace.display_name }}
                        </option>
                    </select>
                    <div v-if="form.errors.birthplace_id" class="text-red-500 text-sm">{{ form.errors.birthplace_id }}</div>
                </div>

                <div class="pt-4 flex justify-between">
                    <Link :href="route('programmers.index')"
                        class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50">
                        Cancel
                    </Link>
                    <button type="submit" :disabled="form.processing || !form.birthplace_id"
                        class="inline-flex items-center px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700 disabled:opacity-50 transition duration-150">
                        {{ form.processing ? 'Saving...' : 'Create Programmer' }}
                    </button>
                </div>
            </form>
        </div>
    </div>
</template>