<template>
  <Head title="Create IDE" />
  <div class="p-6 max-w-2xl mx-auto">
    <div class="bg-white p-8 rounded-xl shadow-md">
      <h1 class="text-2xl font-bold mb-6 text-indigo-700">Create New IDE</h1>
      <form @submit.prevent="form.post(route('ides.store'))">
        <div class="mb-4">
          <label class="block text-sm font-medium text-gray-700">IDE Name</label>
          <input v-model="form.name" type="text" class="w-full border rounded-lg p-2.5 mt-1" :class="{'border-red-500': form.errors.name}" />
          <div v-if="form.errors.name" class="text-red-500 text-sm mt-1">{{ form.errors.name }}</div>
        </div>
        <div class="flex justify-end space-x-3">
          <Link :href="route('ides.index')" class="px-4 py-2 text-gray-600">Cancel</Link>
          <button type="submit" :disabled="form.processing" class="bg-indigo-600 text-white px-6 py-2 rounded-lg">Save IDE</button>
        </div>
      </form>
    </div>
  </div>
</template>

<script setup>
import { Head, Link, useForm } from '@inertiajs/vue3';
import { route } from 'ziggy-js';

const form = useForm({ name: '' });
</script>