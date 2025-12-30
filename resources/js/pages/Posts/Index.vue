<script setup>
import AppLayout from '@/layouts/AppLayout.vue';
import { Link, router, usePage } from '@inertiajs/vue3';
import { route } from 'ziggy-js';
import { ref } from 'vue';
import { onMounted } from 'vue';
import Toast from '@/components/Toast.vue';

const props = defineProps({
    posts: Array,
});

onMounted(() => {
    console.log("Posts", props.posts);
});

const page = usePage();
const userRole = page.props.auth.user.role;
console.log("Role", userRole);
const processingId = ref(null);

const updateStatus = (id, action, routed) => {
    if (confirm(`Are you sure you want to ${action} this post?`)) {
        processingId.value = id;

        router.put(route(`posts.${routed}`, id), {}, {
            preserveScroll: true,
            onFinish: () => {
                processingId.value = null;
            }
        });
    }
};

const deletePost = (id) => {
    if (confirm('Are you sure you want to delete this post?')) {
        processingId.value = id;
        router.delete(route('posts.destroy', id), {
            onFinish: () => processingId.value = null
        });
    }
};

</script>

<template>
    <AppLayout title="Post Dashboard">
        <Toast />
        <div class="flex justify-between items-center">
            <h2 class="pl-5 font-semibold text-xl text-gray-800 leading-tight">Post Feed</h2>
            <Link :href="route('posts.feed')" class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700">
                Go to Feed
            </Link>
            <Link v-if="userRole === 'student'" :href="route('posts.create')"
                class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700">
                Create New Post
            </Link>
        </div>


        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg p-6">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50 border-b border-gray-200">
                            <tr>
                                <th scope="col"
                                    class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">
                                    Post Title
                                </th>
                                <th v-if="userRole !== 'student'" scope="col"
                                    class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">
                                    Author
                                </th>
                                <th scope="col"
                                    class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">
                                    Status
                                </th>
                                <th scope="col"
                                    class="px-6 py-3 text-right text-xs font-semibold text-gray-500 uppercase tracking-wider">
                                    Actions
                                </th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            <template v-if="posts.length > 0">
                                <tr v-for="post in posts" :key="post.id"
                                    :class="{ 'opacity-50': processingId === post.id }">
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <Link :href="route('posts.show', post)"
                                            class="text-blue-600 hover:text-blue-800 font-medium hover:underline">
                                            {{ post.title }}
                                        </Link>
                                    </td>
                                    <td v-if="userRole !== 'student'"
                                        class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ post.user.name }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span :class="{
                                            'px-2 py-1 text-xs rounded-full font-bold uppercase': true,
                                            'bg-gray-200 text-gray-800': post.status === 'draft',
                                            'bg-yellow-200 text-yellow-800': post.status === 'review',
                                            'bg-blue-200 text-blue-800': post.status === 'ready',
                                            'bg-green-200 text-green-800': post.status === 'published'
                                        }">
                                            {{ post.status }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                        <button v-if="(userRole === 'student' && post.status === 'draft')"
                                            @click="updateStatus(post.id, 'submit', 'submit')"
                                            :disabled="processingId === post.id"
                                            class="text-indigo-600 hover:text-indigo-900 mr-3 disabled:opacity-50">
                                            {{ processingId === post.id ? 'Submitting...' : 'Submit for Review' }}
                                        </button>


                                        <Link
                                            v-if="(userRole === 'editor' || userRole === 'admin') && post.status === 'review'"
                                            :href="route('posts.edit', post.id)"
                                            class="text-amber-600 hover:text-amber-900 mr-3 disabled:opacity-50">
                                            Edit
                                        </Link>

                                        <button
                                            v-if="(userRole === 'editor' || userRole === 'admin') && post.status === 'review'"
                                            @click="updateStatus(post.id, 'approve', 'ready')"
                                            :disabled="processingId === post.id"
                                            class="text-blue-600 hover:text-blue-900 mr-3 disabled:opacity-50">
                                            {{ processingId === post.id ? '...' : 'Approve' }}
                                        </button>


                                        <button
                                            v-if="(userRole === 'moderator' && post.status === 'ready') || (userRole === 'admin' && post.status !== 'published')"
                                            @click="updateStatus(post.id, 'publish', 'publish')"
                                            :disabled="processingId === post.id"
                                            class="text-green-600 hover:text-green-900 mr-3 disabled:opacity-50">
                                            {{ processingId === post.id ? 'Publishing...' : 'Publish' }}
                                        </button>

                                        <button v-if="(userRole === 'moderator' || userRole === 'admin')"
                                            @click="deletePost(post.id)" :disabled="processingId === post.id"
                                            class="text-red-600 hover:text-red-900 disabled:opacity-50">
                                            Delete
                                        </button>

                                        <button v-if="(userRole === 'moderator' || userRole === 'admin')"
                                            @click="deletePost(post.id)" :disabled="processingId === post.id"
                                            class="text-red-600 hover:text-red-900 disabled:opacity-50">
                                            Delete
                                        </button>
                                    </td>
                                </tr>
                            </template>
                            <tr v-else>
                                <td colspan="4" class="px-6 py-12 text-center text-gray-500">
                                    <div class="flex flex-col items-center">

                                        <p class="text-lg font-medium">No posts available at this time.</p>
                                        <p class="text-sm">Check back later or create a new post.</p>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </AppLayout>
</template>