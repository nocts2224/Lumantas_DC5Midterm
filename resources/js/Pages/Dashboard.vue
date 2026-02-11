<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue'
import { Head, Link } from '@inertiajs/vue3'
</script>

<template>
  <Head title="Dashboard" />

  <AuthenticatedLayout>
    <template #header>
      <h2 class="text-xl font-semibold leading-tight text-gray-800">
        Dashboard
      </h2>
    </template>

    <div class="py-12">
      <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
        <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg">
          <div class="p-6 text-gray-900 space-y-4">

            <!-- User Info -->
            <p>
              Logged in as:
              <strong>{{ $page.props.auth.user.name }}</strong>
              ({{ $page.props.auth.user.email }})
            </p>

            <!-- Actions -->
            <div class="flex gap-4">
              <Link
                href="/products/create"
                class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700"
              >
                Create New Product
              </Link>

              <Link
                href="/products"
                class="bg-gray-600 text-white px-4 py-2 rounded hover:bg-gray-700"
              >
                View Products
              </Link>
            </div>

          </div>
        </div>
      </div>
    </div>
  </AuthenticatedLayout>
</template>
