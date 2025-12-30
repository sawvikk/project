<template>
  <Head :title="`IDE: ${ide.name}`" />
  <div class="p-6 max-w-2xl mx-auto">
    <div class="bg-white p-8 rounded-xl shadow-md text-center">
      <h1 class="text-sm font-bold uppercase text-gray-400">IDE Details</h1>
      <p class="text-4xl font-extrabold text-indigo-800 mb-6">{{ ide.name }}</p>
      
      <div class="border-t pt-4">
          <Link :href="route('ides.index')" class="text-indigo-600 hover:underline">Back to List</Link>
      </div>
    </div>
  </div>
</template>

<script setup>
import { Head, Link } from '@inertiajs/vue3';
import { route } from 'ziggy-js';

const props = defineProps({ ide: Object });
</script>