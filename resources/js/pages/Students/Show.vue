<template>

  <Head :title="`Student Details: ${student.name}`" />

  <div class="p-6 max-w-4xl mx-auto bg-gray-50 min-h-screen">
    <div class="bg-white rounded-xl shadow-2xl p-8">

      <div class="flex justify-between items-center border-b pb-4 mb-6">
        <h1 class="text-3xl font-bold text-indigo-700">
          {{ student.name }}'s Profile
        </h1>
        <Link :href="route('students.index')"
          class="text-indigo-600 hover:text-indigo-900 font-medium transition duration-150 flex items-center">
          <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"
            xmlns="http://www.w3.org/2000/svg">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18">
            </path>
          </svg>
          Back to List
        </Link>
      </div>

      <div class="space-y-8">

        <section>
          <h2 class="text-xl font-semibold text-gray-800 border-b pb-2 mb-4">Core Information</h2>
          <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div class="detail-box">
              <span class="label">Full Name:</span>
              <span class="value font-bold">{{ student.name }}</span>
            </div>
            <div class="detail-box">
              <span class="label">Email:</span>
              <span class="value">{{ student.email }}</span>
            </div>
            <div class="detail-box bg-indigo-50 border-indigo-100">
              <span class="label text-indigo-600">Birthplace:</span>
              <span class="value font-semibold text-indigo-900">
                {{ student.birthplace ? `${student.birthplace.district}, ${student.birthplace.country}` : 'Not Specified' }}
              </span>
            </div>
          </div>
        </section>

        <section>
          <h2 class="text-xl font-semibold text-gray-800 border-b pb-2 mb-4">Profile Details</h2>
          <div v-if="student.profile" class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div class="detail-box">
              <span class="label">Age:</span>
              <span class="value">{{ student.profile.age }} years</span>
            </div>
            <div class="detail-box">
              <span class="label">Father's Name:</span>
              <span class="value">{{ student.profile.father_name }}</span>
            </div>
            <div class="detail-box">
              <span class="label">Mother's Name:</span>
              <span class="value">{{ student.profile.mother_name }}</span>
            </div>
          </div>
          <div v-else class="p-4 bg-yellow-50 border border-yellow-200 rounded text-yellow-700">
            No profile details available for this student.
          </div>
        </section>

        <section>
          <h2 class="text-xl font-semibold text-gray-800 border-b pb-2 mb-4">Enrolled Courses</h2>
          <div v-if="student.courses && student.courses.length" class="flex flex-wrap gap-2">
            <span v-for="course in student.courses" :key="course.id"
              class="bg-indigo-100 text-indigo-800 text-sm font-medium px-4 py-1.5 rounded-full shadow-sm border border-indigo-200">
              {{ course.name }} <span class="text-indigo-400 font-normal">({{ course.code }})</span>
            </span>
          </div>
          <div v-else class="p-4 bg-gray-50 border border-gray-200 rounded text-gray-600 italic">
            This student is not currently enrolled in any courses.
          </div>
        </section>

        <section>
          <h2 class="text-xl font-semibold text-gray-800 border-b pb-2 mb-4">Prefered Ides</h2>
          <div v-if="student.ides && student.ides.length" class="flex flex-wrap gap-2">
            <span v-for="ide in student.ides" :key="ide.id"
              class="bg-indigo-100 text-indigo-800 text-sm font-medium px-4 py-1.5 rounded-full shadow-sm border border-indigo-200">
              {{ ide.name }} <span class="text-indigo-400 font-normal">({{ ide.code }})</span>
            </span>
          </div>
          <div v-else class="p-4 bg-gray-50 border border-gray-200 rounded text-gray-600 italic">
            This student has not currently prefered any ides.
          </div>
        </section>

        <div class="flex justify-end pt-4 border-t mt-6 space-x-3">
          <Link :href="route('students.edit', student.id)"
            class="bg-yellow-500 text-white px-5 py-2 rounded-lg font-medium hover:bg-yellow-600 transition duration-150 shadow-md">
            Edit Student & Profile
          </Link>
          <button @click="destroyStudent"
            class="bg-red-600 text-white px-5 py-2 rounded-lg font-medium hover:bg-red-700 transition duration-150 shadow-md">
            Delete Student & Profile
          </button>
        </div>

      </div>
    </div>
  </div>
</template>

<script setup>
import { Head, Link, router } from '@inertiajs/vue3';
import { route } from 'ziggy-js';

const props = defineProps({
  student: {
    type: Object,
    required: true,
    default: () => ({
      profile: null,
      courses: [],
      birthplace: null,
      ides: []
    })
  },
});

const destroyStudent = () => {
  if (confirm(`Are you sure you want to delete ${props.student.name} and their profile? This action cannot be undone.`)) {
    router.delete(route('students.destroy', props.student.id));
  }
};
</script>

<style scoped>
.detail-box {
  padding: 0.75rem;
  background-color: #f9fafb;
  border: 1px solid #e5e7eb;
  border-radius: 0.5rem;
}

.label {
  display: block;
  font-size: 0.75rem;
  font-weight: 500;
  color: #6b7280;
  margin-bottom: 0.25rem;
  text-transform: uppercase;
  letter-spacing: 0.025em;
}

.value {
  display: block;
  font-size: 1rem;
  color: #1f2937;
}
</style>
