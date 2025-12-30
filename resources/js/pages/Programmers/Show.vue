<script setup>
import { Head, Link } from '@inertiajs/vue3';
import { defineProps } from 'vue';
import {route} from 'ziggy-js';

const props = defineProps({
    programmer: {
        type: Object,
        required: true,
    }, 
});

const { id, name, email, birthplace } = props.programmer;

const district = birthplace?.district ?? 'Not Set';
const country = birthplace?.country ?? 'Not Set';

</script>

<template>
    <Head :title="`Programmer: ${name}`" />

    <div class="container mx-auto p-6 bg-gray-50 min-h-screen">
        <div class="max-w-xl mx-auto bg-white p-8 rounded-lg shadow-xl">
            <h1 class="text-4xl font-bold text-indigo-700 mb-6 border-b pb-3">
                Programmer Details
            </h1>

            <div class="space-y-4">
                <div class="flex justify-between items-center border-b pb-2">
                    <span class="text-lg font-semibold text-gray-600">ID:</span>
                    <span class="text-lg text-gray-900">{{ id }}</span>
                </div>
                
                <div class="flex justify-between items-center border-b pb-2">
                    <span class="text-lg font-semibold text-gray-600">Name:</span>
                    <span class="text-lg text-gray-900">{{ name }}</span>
                </div>

                <div class="flex justify-between items-center border-b pb-2">
                    <span class="text-lg font-semibold text-gray-600">Email:</span>
                    <span class="text-lg text-gray-900">{{ email }}</span>
                </div>

                <div class="pt-4 mt-4 border-t border-indigo-200">
                    <h2 class="text-2xl font-semibold text-indigo-600 mb-3">Birthplace Information</h2>
                    
                    <div class="flex justify-between items-center border-b pb-2 pl-4">
                        <span class="font-medium text-gray-700">District:</span>
                        <span class="text-lg font-mono text-gray-900">{{ district }}</span>
                    </div>

                    <div class="flex justify-between items-center border-b pb-2 pl-4">
                        <span class="font-medium text-gray-700">Country:</span>
                        <span class="text-lg font-mono text-gray-900">{{ country }}</span>
                    </div>
                </div>
            </div>

            <div class="mt-8 flex space-x-4">
                <Link :href="route('programmers.edit', id)" class="px-4 py-2 bg-yellow-500 text-white font-medium rounded-lg hover:bg-yellow-600 transition duration-150">
                    Edit Programmer
                </Link>
                <Link :href="route('programmers.index')" class="px-4 py-2 bg-gray-200 text-gray-700 font-medium rounded-lg hover:bg-gray-300 transition duration-150">
                    Back to List
                </Link>
            </div>
        </div>
    </div>
</template>