<script setup>
import AppLayout from '@/layouts/AppLayout.vue';
import { useForm, Link } from '@inertiajs/vue3';
import { route } from 'ziggy-js';

// Initialize the Inertia form helper
const form = useForm({
    title: '',
    body: '',
});

// Function to submit the form
const submit = () => {
    form.post(route('posts.store'), {
        onSuccess: () => form.reset(),
    });
};
</script>

<template>
    <AppLayout title="Create Post">
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Create a New Post
            </h2>
        </template>

        <div class="py-12">
            <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg p-8">
                    
                    <form @submit.prevent="submit">
                        <div class="mb-6">
                            <label for="title" class="block text-sm font-medium text-gray-700">Post Title</label>
                            <input 
                                type="text" 
                                id="title" 
                                v-model="form.title"
                                class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500"
                                placeholder="Enter a catchy title..."
                            >
                            <div v-if="form.errors.title" class="text-red-500 text-xs mt-1">
                                {{ form.errors.title }}
                            </div>
                        </div>

                        <div class="mb-6">
                            <label for="body" class="block text-sm font-medium text-gray-700">Content</label>
                            <textarea 
                                id="body" 
                                v-model="form.body" 
                                rows="8"
                                class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500"
                                placeholder="What's on your mind? This will be saved as a draft..."
                            ></textarea>
                            <div v-if="form.errors.body" class="text-red-500 text-xs mt-1">
                                {{ form.errors.body }}
                            </div>
                        </div>

                        <div class="flex items-center justify-between border-t pt-6">
                            <Link 
                                :href="route('posts.index')" 
                                class="text-sm text-gray-600 hover:text-gray-900 underline"
                            >
                                Back to Feed (Discard Draft)
                            </Link>

                            <button 
                                type="submit" 
                                :disabled="form.processing"
                                :class="{ 'opacity-25': form.processing }"
                                class="bg-blue-600 text-white px-6 py-2 rounded-md font-semibold hover:bg-blue-700 transition"
                            >
                                Save as Draft
                            </button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </AppLayout>
</template>