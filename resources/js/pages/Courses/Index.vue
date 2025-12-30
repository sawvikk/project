<template>
  <Head title="Courses" />
  
  <div class="p-6">
    <h1 class="text-2xl font-bold mb-6">Available Courses</h1>

    <div class="mb-4">
      <Link :href="route('courses.create')" class="bg-blue-600 text-white px-4 py-2 mr-5 rounded hover:bg-blue-700 transition duration-150">
        Add New Course
      </Link>
      <Link :href="route('students.index')" class="bg-blue-600 text-white px-4 py-2 mx-5 rounded hover:bg-blue-700 transition duration-150">
        Go to Students
      </Link>
    </div>

    <div v-if="$page.props.flash && $page.props.flash.success" class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-4">
        {{ $page.props.flash.success }}
    </div>

    <div v-if="courses.length" class="overflow-x-auto">
      <table class="min-w-full bg-white border border-gray-200">
        <thead>
          <tr class="w-full bg-gray-100 text-left text-sm font-semibold text-gray-700 border-b">
            <th class="py-3 px-4">Title</th>
            <th class="py-3 px-4">Code</th>
            <th class="py-3 px-4">Actions</th>
          </tr>
        </thead>
        <tbody>
          <tr v-for="course in courses" :key="course.id" class="border-b hover:bg-gray-50">
            <td class="py-3 px-4">{{ course.title }}</td>
            <td class="py-3 px-4 font-mono">{{ course.code }}</td>
            <td class="py-3 px-4 flex space-x-2">
              <Link :href="route('courses.edit', course.id)" class="text-indigo-600 hover:text-indigo-800 text-sm">Edit</Link>
              <button @click="destroy(course.id)" class="text-red-600 hover:text-red-800 text-sm">Delete</button>
            </td>
          </tr>
        </tbody>
      </table>
    </div>
    <div v-else class="p-4 bg-yellow-100 border border-yellow-300 rounded">
        No courses have been added yet.
    </div>
  </div>
</template>

<script setup>
import { Head, Link, router } from '@inertiajs/vue3';
import { route } from 'ziggy-js';

const props = defineProps({
  courses: Array,
});

const destroy = (id) => {
    if (confirm('Are you sure you want to delete this course? This will remove it from all enrolled students.')) {
        router.delete(route('courses.destroy', id));
    }
};
</script>