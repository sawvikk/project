<template>

  <Head title="Create Student" />

  <div class="p-6 max-w-3xl mx-auto bg-white rounded-xl shadow-2xl">
    <h1 class="text-3xl font-bold text-indigo-700 mb-8 border-b pb-4">Create New Student and Profile</h1>

    <form @submit.prevent="submit" class="space-y-6">

      <h2 class="text-xl font-semibold text-gray-800 border-b pb-2 mb-4">Personal Information</h2>

      <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div class="space-y-1">
          <label for="name" class="block text-sm font-medium text-gray-700">Name</label>
          <input id="name" type="text" v-model="form.name" required
            class="mt-1 block w-full border border-gray-300 rounded-lg shadow-sm p-3 focus:ring-indigo-500 focus:border-indigo-500" />
          <div v-if="form.errors.name" class="text-red-500 text-sm mt-1">{{ form.errors.name }}</div>
        </div>

        <div class="space-y-1">
          <label for="email" class="block text-sm font-medium text-gray-700">Email</label>
          <input id="email" type="email" v-model="form.email" required
            class="mt-1 block w-full border border-gray-300 rounded-lg shadow-sm p-3 focus:ring-indigo-500 focus:border-indigo-500" />
          <div v-if="form.errors.email" class="text-red-500 text-sm mt-1">{{ form.errors.email }}</div>
        </div>
      </div>

      <div class="space-y-1">
        <label for="birthplace_id" class="block text-sm font-medium text-gray-700">Birthplace</label>
        <select id="birthplace_id" v-model="form.birthplace_id" required
          class="mt-1 block w-full border border-gray-300 rounded-lg shadow-sm p-3 focus:ring-indigo-500 focus:border-indigo-500 bg-white">
          <option value="" disabled>Select a location</option>
          <option v-for="place in birthplaces" :key="place.id" :value="place.id">
            {{ place.district }}, {{ place.country }}
          </option>
        </select>
        <div v-if="form.errors.birthplace_id" class="text-red-500 text-sm mt-1">{{ form.errors.birthplace_id }}</div>
      </div>

      <h2 class="text-xl font-semibold text-gray-800 border-b pb-2 pt-4 mb-4">Profile Details</h2>

      <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="space-y-1">
          <label for="age" class="block text-sm font-medium text-gray-700">Age</label>
          <input id="age" type="number" v-model.number="form.age" required
            class="mt-1 block w-full border border-gray-300 rounded-lg shadow-sm p-3 focus:ring-indigo-500 focus:border-indigo-500" />
          <div v-if="form.errors.age" class="text-red-500 text-sm mt-1">{{ form.errors.age }}</div>
        </div>

        <div class="space-y-1">
          <label for="father_name" class="block text-sm font-medium text-gray-700">Father's Name</label>
          <input id="father_name" type="text" v-model="form.father_name" required
            class="mt-1 block w-full border border-gray-300 rounded-lg shadow-sm p-3 focus:ring-indigo-500 focus:border-indigo-500" />
          <div v-if="form.errors.father_name" class="text-red-500 text-sm mt-1">{{ form.errors.father_name }}</div>
        </div>

        <div class="space-y-1">
          <label for="mother_name" class="block text-sm font-medium text-gray-700">Mother's Name</label>
          <input id="mother_name" type="text" v-model="form.mother_name" required
            class="mt-1 block w-full border border-gray-300 rounded-lg shadow-sm p-3 focus:ring-indigo-500 focus:border-indigo-500" />
          <div v-if="form.errors.mother_name" class="text-red-500 text-sm mt-1">{{ form.errors.mother_name }}</div>
        </div>
      </div>

      <div class="pt-4 border-t border-gray-200">
        <label class="block text-lg font-medium text-gray-800 mb-3">Enroll Courses</label>
        <div class="grid grid-cols-2 sm:grid-cols-3 gap-4 p-4 bg-gray-50 border border-gray-200 rounded-lg">
          <div v-for="course in availableCourses" :key="course.id" class="flex items-center">
            <input :id="`course-${course.id}`" type="checkbox" :value="course.id" v-model="form.course_ids"
              class="h-5 w-5 text-indigo-600 border-gray-300 rounded focus:ring-indigo-500" />
            <label :for="`course-${course.id}`" class="ml-3 text-sm font-medium text-gray-700 cursor-pointer">
              {{ course.display_name }}
            </label>
          </div>
        </div>

        <label class="block text-lg font-medium text-gray-800 mb-3">Prefered Ides</label>
        <div v-if="!availableIdes || availableIdes.length === 0" class="p-4 bg-yellow-50 border border-yellow-200 rounded-lg text-yellow-700">
          No IDEs available. Please add IDEs first.
        </div>
        <div v-else class="grid grid-cols-2 sm:grid-cols-3 gap-4 p-4 bg-gray-50 border border-gray-200 rounded-lg">
          <div v-for="ide in availableIdes" :key="ide.id" class="flex items-center">
            <input :id="`ide-${ide.id}`" type="checkbox" :value="ide.id" v-model="form.ide_ids"
              class="h-5 w-5 text-indigo-600 border-gray-300 rounded focus:ring-indigo-500" />
            <label :for="`ide-${ide.id}`" class="ml-3 text-sm font-medium text-gray-700 cursor-pointer">
              {{ ide.display_name }}
            </label>
          </div>
        </div>

        <div v-if="form.errors.course_ids" class="text-red-500 text-sm mt-1">{{ form.errors.course_ids }}</div>
        <div v-for="error in courseErrors" :key="error" class="text-red-500 text-sm mt-1">
          {{ error }}
        </div>

        <div v-if="form.errors.ide_ids" class="text-red-500 text-sm mt-1">{{ form.errors.ide_ids }}</div>
        <div v-for="ideError in ideErrors" :key="ideError" class="text-red-500 text-sm mt-1">
          {{ ideError }}
        </div>
      </div>

      <div class="pt-6 flex items-center justify-end border-t border-gray-200">
        <Link :href="route('students.index')"
          class="text-gray-600 hover:text-gray-900 font-medium mr-6 transition duration-150">Cancel</Link>
        <button type="submit" :disabled="form.processing"
          class="bg-indigo-600 text-white px-6 py-3 rounded-lg font-semibold shadow-md hover:bg-indigo-700 transition duration-150 disabled:opacity-50">
          {{ form.processing ? 'Saving...' : 'Create Student' }}
        </button>
      </div>
    </form>
  </div>
</template>

<script setup>
import { Head, Link, useForm } from '@inertiajs/vue3';
import { route } from 'ziggy-js';
import { computed } from 'vue';

const props = defineProps({
  availableIdes: Array,
  availableCourses: Array,
  birthplaces: Array, // Added prop from Controller
});

console.log('Available IDEs:', props.availableIdes);
console.log('Available Courses:', props.availableCourses);

const form = useForm({
  name: '',
  email: '',
  birthplace_id: '',
  age: null,
  father_name: '',
  mother_name: '',
  course_ids: [],
  ide_ids: []
});

const courseErrors = computed(() => {
  return Object.entries(form.errors)
    .filter(([key]) => key.startsWith('course_ids.'))
    .map(([, value]) => value);
});

const ideErrors = computed(() => {
  return Object.entries(form.errors)
    .filter(([key]) => key.startsWith('ide_ids.'))
    .map(([, value]) => value);
});

const submit = () => {
  form.post(route('students.store'));
};
</script>