<script setup>
import AppLayout from '@/layouts/AppLayout.vue';
import { useForm, Link } from '@inertiajs/vue3';
import { route } from 'ziggy-js';

const props = defineProps({
    post: {
        type: Object,
    },
});

const form = useForm({
    title: props.post.title,
    body: props.post.body,
});

const submit = () => {
    form.put(route('posts.update', props.post.id), {
        preserveScroll: true,
        onSuccess: () => {
        },
    });
};
</script>

<template>
    <AppLayout :title="'Editing: ' + post.title">
        <template #header>
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <Link :href="route('posts.index')" class="p-2 hover:bg-gray-100 rounded-full transition">
                        <ArrowLeft class="w-5 h-5 text-gray-600" />
                    </Link>
                    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                        Edit Post
                    </h2>
                </div>

                <span
                    class="px-3 py-1 text-xs font-bold uppercase rounded-full bg-amber-100 text-amber-800 border border-amber-200">
                    Mode: Editing {{ post.status }}
                </span>
            </div>
        </template>

        <div class="py-12">
            <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <form @submit.prevent="submit" class="p-8">

                        <div class="mb-6">
                            <label for="title" class="block text-sm font-medium text-gray-700 mb-2">
                                Post Title
                            </label>
                            <input id="title" type="text" v-model="form.title"
                                class="w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm transition"
                                :class="{ 'border-red-500': form.errors.title }"
                                placeholder="Enter a catchy title..." />
                            <p v-if="form.errors.title" class="mt-2 text-sm text-red-600">
                                {{ form.errors.title }}
                            </p>
                        </div>

                        <div class="mb-8">
                            <label for="body" class="block text-sm font-medium text-gray-700 mb-2">
                                Content
                            </label>
                            <textarea id="body" v-model="form.body" rows="12"
                                class="w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm transition"
                                :class="{ 'border-red-500': form.errors.body }"
                                placeholder="Write your story here..."></textarea>
                            <p v-if="form.errors.body" class="mt-2 text-sm text-red-600">
                                {{ form.errors.body }}
                            </p>
                        </div>

                        <div class="flex items-center justify-end gap-4 border-t pt-6">
                            <Link :href="route('posts.index')"
                                class="text-sm font-medium text-gray-600 hover:text-gray-900 px-4 py-2">
                                Cancel
                            </Link>

                            <button type="submit" :disabled="form.processing"
                                class="inline-flex items-center px-6 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700 active:bg-indigo-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150 disabled:opacity-50">
                                <Save v-if="!form.processing" class="w-4 h-4 mr-2" />
                                <span v-if="form.processing">Saving Changes...</span>
                                <span v-else>Update Post</span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </AppLayout>
</template>