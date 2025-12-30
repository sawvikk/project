<template>

    <Head title="Students" />

    <div class="p-6 bg-gray-50 min-h-screen">
        <div class="max-w-7xl mx-auto">
            <h1 class="text-3xl font-bold text-indigo-700 mb-6 border-b pb-2">Student List By Sawvik</h1>

            <div class="mb-6 flex space-x-4">
                <Link :href="route('students.create')"
                    class="bg-indigo-600 text-white px-4 py-2 rounded-lg font-medium hover:bg-indigo-700 transition duration-150 shadow-md">
                    Add New Student
                </Link>

                <Link :href="route('courses.index')"
                    class="bg-green-600 text-white px-4 py-2 rounded-lg font-medium hover:bg-green-700 transition duration-150 shadow-md">
                    Go to Courses
                </Link>

                <Link :href="route('ides.index')"
                    class="bg-green-600 text-white px-4 py-2 rounded-lg font-medium hover:bg-green-700 transition duration-150 shadow-md">
                    Go to Ides
                </Link>
            </div>

            <div v-if="students.length" class="overflow-x-auto bg-white rounded-lg shadow-xl">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-100">
                        <tr
                            class="w-full text-left text-xs font-semibold text-gray-700 uppercase tracking-wider border-b">
                            <th class="py-3 px-4">Name</th>
                            <th class="py-3 px-4">Email</th>
                            <th class="py-3 px-4">Birthplace</th>
                            <th class="py-3 px-4">Age</th>
                            <th class="py-3 px-4">Parents</th>
                            <th class="py-3 px-4">Enrolled Courses</th>
                            <th class="py-3 px-4">Prefered Ides</th>
                            <th class="py-3 px-4 text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        <tr v-for="student in students" :key="student.id" class="hover:bg-gray-50">
                            <td class="py-3 px-4 whitespace-nowrap text-sm font-medium text-gray-900">{{ student.name }}
                            </td>
                            <td class="py-3 px-4 whitespace-nowrap text-sm text-gray-500">{{ student.email }}</td>

                            <td class="py-3 px-4 whitespace-nowrap text-sm text-gray-700">
                                <div v-if="student.birthplace" class="flex flex-col">
                                    <span class="font-medium">{{ student.birthplace.district }}</span>
                                    <span class="text-xs text-gray-400">{{ student.birthplace.country }}</span>
                                </div>
                                <span v-else class="text-gray-400 italic">Unknown</span>
                            </td>

                            <td class="py-3 px-4 whitespace-nowrap text-sm text-gray-700">
                                {{ student.profile?.age ?? 'N/A' }}
                            </td>

                            <td class="py-3 px-4 text-sm text-gray-700">
                                <div class="text-xs">
                                    <div><span class="text-gray-400">F:</span> {{ student.profile?.father_name ?? 'N/A'
                                        }}</div>
                                    <div><span class="text-gray-400">M:</span> {{ student.profile?.mother_name ?? 'N/A'
                                        }}</div>
                                </div>
                            </td>

                            <td class="py-3 px-4 text-sm text-gray-500">
                                <div class="flex flex-wrap gap-1">
                                    <span v-for="course in student.courses" :key="course.id"
                                        class="bg-indigo-100 text-indigo-700 px-2 py-0.5 rounded text-xs font-semibold">
                                        {{ course.code }}
                                    </span>
                                    <span v-if="!student.courses.length" class="text-gray-400">None</span>
                                </div>
                            </td>

                            <td class="py-3 px-4 text-sm text-gray-500">
                                <div class="flex flex-wrap gap-1">
                                    <span v-for="ide in student.ides" :key="ide.id"
                                        class="bg-indigo-100 text-indigo-700 px-2 py-0.5 rounded text-xs font-semibold">
                                        {{ ide.name }}
                                    </span>
                                    <span v-if="!student.ides.length" class="text-gray-400">None</span>
                                </div>
                            </td>

                            <td class="py-3 px-4 whitespace-nowrap text-sm text-center">
                                <div class="flex justify-center space-x-3">
                                    <Link :href="route('students.show', student.id)"
                                        class="text-indigo-600 hover:text-indigo-800 font-medium" title="View Details">
                                        View
                                    </Link>
                                    <Link :href="route('students.edit', student.id)"
                                        class="text-yellow-600 hover:text-yellow-800 font-medium"
                                        title="Edit Student & Profile">
                                        Edit
                                    </Link>
                                    <button @click="destroy(student.id)"
                                        class="text-red-600 hover:text-red-800 font-medium disabled:opacity-50"
                                        title="Delete Student & Profile">
                                        Delete
                                    </button>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <div v-else class="mt-8 p-4 bg-white border border-gray-300 rounded-lg text-center text-gray-500 shadow-md">
                No students found. Click "Add New Student" to get started!
            </div>
        </div>
    </div>
</template>

<script setup>
import { Head, Link, router } from '@inertiajs/vue3';
import { route } from 'ziggy-js';

const props = defineProps({
    students: {
        type: Array,
        required: true,
    },
    sawvik:{
        type:Array
    }
});
console.log(props.students);

const destroy = (id) => {
    if (confirm('Are you sure you want to delete this student and their associated profile? This cannot be undone.')) {
        router.delete(route('students.destroy', id), {
            onSuccess: () => {
                console.log('Student, profile, and enrollments removed successfully.');
            }
        });
    }
};
</script>