<template>
  <Head title="IDE Management" />

  <div class="p-6 bg-gray-50 min-h-screen">
    <div class="max-w-4xl mx-auto">
      <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold text-indigo-700">IDEs</h1>
        <div class="space-x-3">
            <Link :href="route('students.index')" class="text-gray-600 hover:text-gray-800 font-medium">
              &larr; Students
            </Link>
            <Link :href="route('ides.create')" 
                  class="bg-indigo-600 text-white px-4 py-2 rounded-lg font-semibold hover:bg-indigo-700 transition shadow-md">
              + Add New IDE
            </Link>
        </div>
      </div>

      <div class="bg-white rounded-xl shadow-xl overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200">
          <thead class="bg-gray-100">
            <tr>
              <th class="px-6 py-4 text-left text-xs font-bold text-gray-600 uppercase">ID</th>
              <th class="px-6 py-4 text-left text-xs font-bold text-gray-600 uppercase">IDE Name</th>
              <th class="px-6 py-4 text-right text-xs font-bold text-gray-600 uppercase">Actions</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-gray-200">
            <tr v-for="ide in ides" :key="ide.id" class="hover:bg-gray-50 transition">
              <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">#{{ ide.id }}</td>
              <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">{{ ide.name }}</td>
              <td class="px-6 py-4 whitespace-nowrap text-sm text-right space-x-4">
                <Link :href="route('ides.show', ide.id)" class="text-blue-600 hover:text-blue-900 font-medium">View</Link>
                <Link :href="route('ides.edit', ide.id)" class="text-amber-600 hover:text-amber-900 font-medium">Edit</Link>
                <button v-if="canDelete" @click="deleteIde(ide.id)" class="text-red-600 hover:text-red-900 font-medium">Delete</button>
              </td>
            </tr>
            <tr v-if="ides.length === 0">
              <td colspan="3" class="px-6 py-10 text-center text-gray-500 italic">No IDEs found.</td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</template>

<script setup>
import { Head, Link, router } from '@inertiajs/vue3';
import { route } from 'ziggy-js';

const props = defineProps({ ides: Array , canDelete: Boolean});

const deleteIde = (id) => {
  if (confirm('Are you sure? This will remove this IDE from all students.')) {
    router.delete(route('ides.destroy', id));
  }
};
</script>