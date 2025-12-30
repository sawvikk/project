<template>
  <Head title="Edit IDE" />
  <div class="p-6 max-w-2xl mx-auto">
    <div class="bg-white p-8 rounded-xl shadow-md">
      <h1 class="text-2xl font-bold mb-6 text-amber-600">Edit IDE</h1>
      <form @submit.prevent="form.put(route('ides.update', ide.id))">
        <div class="mb-4">
          <label class="block text-sm font-medium text-gray-700">IDE Name</label>
          <input v-model="form.name" type="text" class="w-full border rounded-lg p-2.5 mt-1" :class="{'border-red-500': form.errors.name}" />
          <div v-if="form.errors.name" class="text-red-500 text-sm mt-1">{{ form.errors.name }}</div>
        </div>
        <div class="flex justify-end space-x-3">
          <Link :href="route('ides.index')" class="px-4 py-2 text-gray-600">Cancel</Link>
          <button type="submit" :disabled="form.processing" class="bg-amber-600 text-white px-6 py-2 rounded-lg">Update IDE</button>
        </div>
      </form>
    </div>
  </div>
</template>

<script setup>
import { Head, Link, useForm } from '@inertiajs/vue3';
import { route } from 'ziggy-js';


const props = defineProps({ ide: Object });
const form = useForm({ name: props.ide.name });
</script>