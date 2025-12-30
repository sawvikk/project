<script setup>
import AppLayout from '@/layouts/AppLayout.vue';
import { Link } from '@inertiajs/vue3';
import { route } from 'ziggy-js';

defineProps({ posts: Array });
</script>

<template>
    <AppLayout title="Community Feed">

        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Community Stories</h2>

            <Link :href="route('posts.index')"
                class="bg-gray-800 text-white px-4 py-2 rounded-md hover:bg-gray-700 flex items-center text-sm">
                Manage Posts
            </Link>
        </div>

        <div class="py-12">
            <div class="max-w-3xl mx-auto sm:px-6 lg:px-8 space-y-6">
                <div v-for="post in posts" :key="post.id" class="bg-white p-6 rounded-lg shadow">
                    <h2 class="text-2xl font-bold text-gray-900">
                        <Link :href="route('posts.show', post)" class="hover:text-blue-600">
                            {{ post.title }}
                        </Link>
                    </h2>
                    <p class="text-sm text-gray-500 mt-1">By {{ post.user.name }} on {{ new
                        Date(post.created_at).toLocaleDateString() }}</p>
                    <p class="mt-4 text-gray-700 line-clamp-3 italic">
                        {{ post.body.substring(0, 150) }}...
                    </p>
                    <Link :href="route('posts.show', post)" class="mt-4 inline-block text-blue-500 font-semibold">
                        Read More &rarr;
                    </Link>
                </div>

                <div v-if="posts.length === 0" class="text-center text-gray-500">
                    No stories have been published yet.
                </div>
            </div>
        </div>
    </AppLayout>
</template>