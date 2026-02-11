<template>
  <div class="min-h-screen flex items-center justify-center bg-gray-100">
    <div class="w-full max-w-md bg-white p-6 rounded shadow">
      <h2 class="text-2xl font-bold text-center mb-4">
        Create New Product
      </h2>

      <form @submit.prevent="submit" class="space-y-3">
        <input
          v-model="form.name"
          placeholder="Name"
          class="w-full border rounded px-3 py-2"
        />

        <input
          v-model="form.price"
          type="number"
          placeholder="Price"
          class="w-full border rounded px-3 py-2"
        />

        <input
          v-model="form.description"
          placeholder="Description"
          class="w-full border rounded px-3 py-2"
        />

        <button
          class="w-full bg-green-600 text-white py-2 rounded hover:bg-green-700"
        >
          Save
        </button>
      </form>
    </div>
  </div>
</template>

<script setup>
import { useForm } from '@inertiajs/vue3'

const form = useForm({
  name: '',
  price: '',
  description: ''
})

function submit() {
  form.post('/products')
}
</script>
