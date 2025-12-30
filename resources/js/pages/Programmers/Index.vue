<script setup>
import { defineProps } from 'vue';
import { Head, Link, useForm } from '@inertiajs/vue3'; 
import { route } from 'ziggy-js';

const props = defineProps({
    programmers: {
        type: Array,
        required: true,
    },
});

const form = useForm({});

const destroyProgrammer = (id) => {
    if (confirm('Are you sure you want to delete this programmer? This action cannot be undone.')) {
        form.delete(route('programmers.destroy', id), {
            preserveScroll: true,
            onSuccess: () => {
                console.log("Deleted Successfully by Sawvik");
            },
            onError: (errors) => {
                // This captures errors like foreign key constraints
                console.error("Deletion Failed:", errors);
            }
        });
    }
};
</script>

<template>

    <Head title="Programmers List" />
    
    <div class="container mx-auto p-6 bg-gray-50 min-h-screen">
        <div class="max-w-4xl mx-auto">
            
            <div v-if="form.errors && Object.keys(form.errors).length" 
                 class="mb-4 p-3 bg-red-100 border border-red-400 text-red-700 rounded-lg">
                <p v-for="(error, key) in form.errors" :key="key" class="text-sm font-medium">
                    {{ Array.isArray(error) ? error[0] : error }}
                </p>
            </div>
            <div class="flex justify-between items-center mb-6">
                 <h1 class="text-3xl font-bold text-indigo-700">Programmers List</h1>
                 <Link :href="route('programmers.create')"
                    class="px-4 py-2 bg-indigo-600 text-white font-semibold rounded-lg hover:bg-indigo-700 transition duration-150 shadow-md">
                    Add New Programmer
                 </Link>
            </div>


            <div v-if="props.programmers.length > 0" class="overflow-x-auto bg-white rounded-lg shadow-xl">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-indigo-50">
                        <tr>
                            <th scope="col"
                                class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Name
                            </th>
                            <th scope="col"
                                class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Email
                            </th>
                            <th scope="col"
                                class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                District
                            </th>
                            <th scope="col"
                                class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Country
                            </th>
                            <th scope="col"
                                class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Actions
                            </th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        <tr v-for="programmer in programmers" :key="programmer.id" class="hover:bg-gray-50">
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                {{ programmer.name }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                {{ programmer.email }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-semibold text-gray-800">
                                {{ programmer.birthplace?.district ?? 'N/A' }} 
                            </td>
                             <td class="px-6 py-4 whitespace-nowrap text-sm font-semibold text-gray-800">
                                {{ programmer.birthplace?.country ?? 'N/A' }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-center">
                                <div class="flex justify-center space-x-2">

                                    <Link :href="route('programmers.show', programmer.id)"
                                        class="text-indigo-600 hover:text-indigo-900 transition duration-150"
                                        title="View Details">
                                        View
                                    </Link>

                                    <Link :href="route('programmers.edit', programmer.id)"
                                        class="text-yellow-600 hover:text-yellow-900 transition duration-150"
                                        title="Edit Programmer">
                                        Update
                                    </Link>

                                    <button @click="destroyProgrammer(programmer.id)" :disabled="form.processing"
                                        class="text-red-600 hover:text-red-900 transition duration-150 disabled:opacity-50"
                                        title="Delete Programmer">
                                        Delete
                                    </button>

                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div v-else class="mt-8 p-4 bg-white border border-gray-300 rounded-lg text-center text-gray-500">
                No programmers found. Click "Add New Programmer" to get started!
                <div class="mt-4">
                     <Link :href="route('programmers.create')"
                        class="inline-block px-4 py-2 bg-indigo-600 text-white font-semibold rounded-lg hover:bg-indigo-700 transition duration-150 shadow-md">
                        Add New Programmer
                     </Link>
                 </div>
            </div>
        </div>
    </div>
</template>