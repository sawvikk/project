<script setup>
import AppLayout from '@/layouts/AppLayout.vue';
import { Link, usePage } from '@inertiajs/vue3';
import { computed } from 'vue';
import { route } from 'ziggy-js';


const props = defineProps({
    post: {
        type: Object,
    },
});

const page = usePage();
const userRole = computed(() => page.props.auth.user.role);
</script>

<template>
    <AppLayout :title="post.title">

        <div class="flex justify-between items-center">
            <h2 class="pl-5 font-semibold text-xl text-gray-800 leading-tight">Viewing Post</h2>
            <Link :href="route('posts.index')" class="text-sm pr-5 text-blue-600 hover:underline">
                &larr; Back to Feed
            </Link>
        </div>

        <div class="py-12">
            <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white shadow-sm sm:rounded-lg p-8">
                    <div class="flex justify-between items-start mb-8 border-b pb-4">
                        <div>
                            <h1 class="text-3xl font-bold text-gray-900">{{ post.title }}</h1>
                            <p class="text-gray-500 mt-1">By {{ post.user.name }} • {{ new
                                Date(post.created_at).toLocaleDateString() }}</p>
                        </div>
                        <span class="px-3 py-1 text-xs font-bold uppercase rounded-full bg-gray-100">
                            Status : {{ post.status }}
                        </span>
                    </div>

                    <div class="prose max-w-none text-gray-800 leading-relaxed whitespace-pre-wrap">
                        {{ post.body }}
                    </div>

                    <div class="mt-10 pt-6 border-t flex gap-4">
                        <Link v-if="userRole === 'student' && post.status === 'draft'" :href="route('posts.edit', post)"
                            class="bg-yellow-500 text-white px-4 py-2 rounded shadow hover:bg-yellow-600">
                            Edit Draft
                        </Link>
                    </div>
                </div>
            </div>
        </div>
    </AppLayout>
</template>