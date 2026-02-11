<template>
  <div class="min-h-screen flex items-center justify-center bg-gray-100">
    <div class="w-full max-w-md bg-white p-6 rounded shadow">
      <h2 class="text-2xl font-bold text-center mb-4">Products</h2>

      <!-- Form -->
      <form @submit.prevent="submit" class="space-y-3">
        <input
          v-model="form.name"
          type="text"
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
          type="text"
          placeholder="Description"
          class="w-full border rounded px-3 py-2"
        />

        <button
          class="w-full bg-blue-600 text-white py-2 rounded hover:bg-blue-700"
        >
          Add Product
        </button>
      </form>

      <!-- Product List -->
      <ul class="mt-6 space-y-2">
        <li
          v-for="p in products"
          :key="p.id"
          class="border p-2 rounded text-center"
        >
          <strong>{{ p.name }}</strong><br />
          ₱{{ p.price }}<br />
          <span class="text-sm text-gray-600">{{ p.description }}</span>
        </li>
      </ul>
    </div>
  </div>
</template>

<script setup>
import { useForm } from '@inertiajs/vue3'

defineProps({
  products: Array
})

const form = useForm({
  name: '',
  price: '',
  description: ''
})

function submit() {
  form.post('/products', {
    onSuccess: () => form.reset()
  })
}
</script>
