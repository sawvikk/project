<template>
  <Head :title="`Edit Course: ${course.title}`" />
  
  <div class="p-6 max-w-lg mx-auto bg-white rounded shadow">
    <h1 class="text-2xl font-bold mb-6">Edit Course: {{ course.title }}</h1>

    <form @submit.prevent="updateDetails">
      
      <div class="mb-4">
        <label for="title" class="block text-sm font-medium text-gray-700">Course Title</label>
        <input id="title" type="text" v-model="form.title" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2" />
        <div v-if="form.errors.title" class="text-red-500 text-sm mt-1">{{ form.errors.title }}</div>
      </div>

      <div class="mb-6">
        <label for="code" class="block text-sm font-medium text-gray-700">Course Code (e.g., CS101)</label>
        <input id="code" type="text" v-model="form.code" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2" />
        <div v-if="form.errors.code" class="text-red-500 text-sm mt-1">{{ form.errors.code }}</div>
      </div>

      <div class="flex items-center justify-end">
        <Link :href="route('courses.index')" class="text-gray-600 hover:text-gray-900 mr-4">Cancel</Link>
        <button type="submit" :disabled="form.processing" class="bg-indigo-600 text-white px-4 py-2 rounded hover:bg-indigo-700 transition duration-150 disabled:opacity-75">
          {{ form.processing ? 'Updating...' : 'Update Course' }}
        </button>
      </div>
    </form>
    
  </div>
</template>

<script setup>
import { Head, Link, useForm } from '@inertiajs/vue3';
import { route } from 'ziggy-js';

const props = defineProps({
  course: Object, 
});

const form = useForm({
  title: props.course.title,
  code: props.course.code,
});

const updateDetails = () => {
  form.patch(route('courses.update', props.course.id));
};
</script>