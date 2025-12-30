<template>
  <Head :title="course.title" />
  
  <div class="p-6 max-w-2xl mx-auto bg-white rounded shadow-lg">
    <header class="mb-6 pb-4 border-b border-gray-200 flex justify-between items-center">
      <h1 class="text-3xl font-bold text-gray-800">
        Course Details
      </h1>
      <Link :href="route('courses.index')" class="text-blue-600 hover:text-blue-800 transition duration-150 flex items-center">
        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
        Back to List
      </Link>
    </header>

    <div class="space-y-4">
      
      <div>
        <h2 class="text-xl font-semibold text-gray-700">Title</h2>
        <p class="text-gray-900 text-2xl mt-1">{{ course.title }}</p>
      </div>

      <div>
        <h2 class="text-xl font-semibold text-gray-700">Course Code</h2>
        <p class="text-gray-900 text-2xl font-mono mt-1 p-2 bg-gray-100 inline-block rounded">{{ course.code }}</p>
      </div>
      
      <div class="pt-4 border-t border-gray-100 text-sm text-gray-500 grid grid-cols-2 gap-4">
        <div>
          <strong>Created On:</strong> {{ formatDate(course.created_at) }}
        </div>
        <div>
          <strong>Last Updated:</strong> {{ formatDate(course.updated_at) }}
        </div>
      </div>
    </div>
    
    <footer class="mt-8 pt-4 border-t border-gray-200 flex justify-end space-x-3">
      <Link :href="route('courses.edit', course.id)" class="bg-indigo-500 text-white px-4 py-2 rounded hover:bg-indigo-600 transition duration-150">
        Edit Course
      </Link>
      <button @click="destroy" class="bg-red-500 text-white px-4 py-2 rounded hover:bg-red-600 transition duration-150">
        Delete Course
      </button>
    </footer>

  </div>
</template>

<script setup>
import { Head, Link, router } from '@inertiajs/vue3';
import { route } from 'ziggy-js';

const props = defineProps({
  course: Object, 
});

const formatDate = (dateString) => {
    if (!dateString) return 'N/A';
    return new Date(dateString).toLocaleDateString('en-US', {
        year: 'numeric',
        month: 'short',
        day: 'numeric',
        hour: '2-digit',
        minute: '2-digit'
    });
};

const destroy = () => {
    if (confirm(`Are you sure you want to permanently delete the course: ${props.course.title}?`)) {
        // DELETE request to CourseController@destroy
        router.delete(route('courses.destroy', props.course.id));
    }
};
</script>