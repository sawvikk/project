<template>
  <Head :title="`Edit Student: ${student.name}`" />

  <div class="p-6 max-w-4xl mx-auto bg-gray-50 min-h-screen">
    <div class="bg-white rounded-xl shadow-2xl p-8">
      
      <div class="flex justify-between items-center border-b pb-4 mb-6">
        <h1 class="text-3xl font-bold text-indigo-700">Edit Student: {{ student.name }}</h1>
        <Link :href="route('students.index')" 
              class="text-gray-600 hover:text-gray-900 font-medium transition duration-150">
            Cancel and Back to List
        </Link>
      </div>

      <form @submit.prevent="submit" class="space-y-8">
        
        <section class="p-4 border border-gray-200 rounded-lg bg-gray-50">
          <h2 class="text-xl font-semibold text-gray-800 mb-4 border-b pb-2">Personal & Birthplace Details</h2>
          
          <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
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

          <div class="mb-6 space-y-1">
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
          
          <h2 class="text-xl font-semibold text-gray-800 mb-4 border-b pb-2">Profile Details</h2>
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
        </section>

        <section class="p-4 border border-gray-200 rounded-lg bg-gray-50">
          <h2 class="text-xl font-semibold text-gray-800 mb-4 border-b pb-2">Course Enrollment</h2>

          <div class="mb-6">
            <label class="block text-sm font-medium text-gray-700 mb-2">Available Courses</label>
            <div class="grid grid-cols-2 md:grid-cols-3 gap-4 p-4 bg-white border border-gray-300 rounded-lg">
              <div v-for="course in availableCourses" :key="course.id" class="flex items-center">
                <input :id="`enroll-course-${course.id}`" type="checkbox" :value="course.id"
                  v-model="form.course_ids" class="h-5 w-5 text-blue-600 border-gray-300 rounded focus:ring-blue-500" />
                <label :for="`enroll-course-${course.id}`" class="ml-3 text-sm text-gray-700 cursor-pointer"
                  :class="{ 'font-semibold text-indigo-700': isEnrolled(course.id) }">
                  {{ course.display_name }}
                </label>
              </div>
            </div>
            <div v-if="form.errors.course_ids" class="text-red-500 text-sm mt-1">{{ form.errors.course_ids }}</div>
          </div>
        </section>

        <section class="p-4 border border-gray-200 rounded-lg bg-gray-50">
          <h2 class="text-xl font-semibold text-gray-800 mb-4 border-b pb-2">Ide Preference</h2>

          <div class="mb-6">
            <label class="block text-sm font-medium text-gray-700 mb-2">Available Ides</label>
            <div class="grid grid-cols-2 md:grid-cols-3 gap-4 p-4 bg-white border border-gray-300 rounded-lg">
              <div v-for="ide in availableIdes" :key="ide.id" class="flex items-center">
                <input :id="`enroll-ide-${ide.id}`" type="checkbox" :value="ide.id"
                  v-model="form.ide_ids" class="h-5 w-5 text-blue-600 border-gray-300 rounded focus:ring-blue-500" />
                <label :for="`enroll-ide-${ide.id}`" class="ml-3 text-sm text-gray-700 cursor-pointer"
                  :class="{ 'font-semibold text-indigo-700': isPrefered(ide.id) }">
                  {{ ide.display_name }}
                </label>
              </div>
            </div>
            <div v-if="form.errors.ide_ids" class="text-red-500 text-sm mt-1">{{ form.errors.ide_ids }}</div>
          </div>
        </section>

        <div class="flex justify-end pt-4 border-t">
          <button type="submit" :disabled="form.processing"
            class="bg-indigo-600 text-white px-6 py-3 rounded-lg font-semibold shadow-md hover:bg-indigo-700 transition duration-150 disabled:opacity-50">
            {{ form.processing ? 'Saving All Changes...' : 'Update Student' }}
          </button>
        </div>
      </form>
    </div>
  </div>
</template>

<script setup>
import { Head, Link, useForm } from '@inertiajs/vue3';
import { computed } from 'vue';
import { route } from 'ziggy-js';


const props = defineProps({
  student: {
    type: Object,
    required: true,
    default: () => ({ profile: null, courses: [], birthplace_id: null , ides: []}) 
  },
  availableCourses: Array,
  availableIdes: Array, 
  birthplaces: Array, // Added prop
});

const initialCourseIds = computed(() => 
    props.student.courses.map(c => c.id)
);

const initialIdeIds = computed(() => 
    props.student.ides.map(c => c.id)
);

const form = useForm({
  name: props.student.name,
  email: props.student.email,
  birthplace_id: props.student.birthplace_id, // Initialize with existing ID
  
  age: props.student.profile?.age ?? null,
  father_name: props.student.profile?.father_name ?? '',
  mother_name: props.student.profile?.mother_name ?? '',

  course_ids: initialCourseIds.value,
  ide_ids: initialIdeIds.value
});

const isEnrolled = (courseId) => {
  return initialCourseIds.value.includes(courseId);
}

const isPrefered = (ideId) => {
  return initialIdeIds.value.includes(ideId);
}

const submit = () => {
  form.patch(route('students.update', props.student.id));
};

</script>