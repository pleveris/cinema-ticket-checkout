<script setup>
import { computed } from 'vue'
import { Head, Link, useForm } from '@inertiajs/vue3'
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue'

const props = defineProps({
  cart: {
    type: Object,
    required: true
  },
  items: {
    type: Array,
    required: true
  }
})

const total = computed(() => {
  return props.items.reduce((sum, item) => sum + Number(item.price ?? 0), 0)
})

const formatDateTime = (value) => {
  if (!value) return ''
  return new Date(value).toLocaleString()
}

const form = useForm({
  email: props.cart.email || ''
})

const submit = () => {
  form.post(route('orders.store'))
}
</script>

<template>
  <Head title="Cart" />

  <AuthenticatedLayout>
    <template #header>
      <h2 class="font-semibold text-xl text-gray-800 leading-tight">
        Cart
      </h2>
    </template>

    <div class="py-12">
      <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
        <div
          v-if="items.length === 0"
          class="bg-white overflow-hidden shadow-sm sm:rounded-lg"
        >
          <div class="p-6 text-gray-900 text-sm">
            <p>Your cart is empty.</p>
            <p class="mt-3">
              <Link
                :href="route('home')"
                class="text-indigo-600 hover:text-indigo-800 underline"
              >
                Back to movies
              </Link>
            </p>
          </div>
        </div>

        <div
          v-else
          class="bg-white overflow-hidden shadow-sm sm:rounded-lg"
        >
          <div class="p-6 text-gray-900">
            <div class="overflow-x-auto">
              <table class="min-w-full divide-y divide-gray-200 text-sm">
                <thead class="bg-gray-50">
                  <tr>
                    <th
                      scope="col"
                      class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider"
                    >
                      Movie
                    </th>
                    <th
                      scope="col"
                      class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider"
                    >
                      Schedule
                    </th>
                    <th
                      scope="col"
                      class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider"
                    >
                      Seat
                    </th>
                    <th
                      scope="col"
                      class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider"
                    >
                      Price
                    </th>
                  </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 bg-white">
                  <tr
                    v-for="item in items"
                    :key="item.id"
                  >
                    <td class="px-4 py-3">
                      <div class="font-medium text-gray-900">
                        {{ item.schedule?.movie?.title }}
                      </div>
                    </td>
                    <td class="px-4 py-3 text-gray-700">
                      {{ formatDateTime(item.schedule?.starts_at) }}
                    </td>
                    <td class="px-4 py-3 text-gray-700">
                      {{ item.seat?.label }}
                    </td>
                    <td class="px-4 py-3 text-right text-gray-900">
                      {{ Number(item.price).toFixed(2) }} €
                    </td>
                  </tr>
                </tbody>
              </table>
            </div>

            <div class="mt-4 flex items-center justify-between text-sm">
              <div class="text-gray-600">
                Seats in cart:
                <span class="font-semibold text-gray-900">
                  {{ items.length }}
                </span>
              </div>
              <div class="text-gray-600">
                Total:
                <span class="text-lg font-semibold text-gray-900">
                  {{ total.toFixed(2) }} €
                </span>
              </div>
            </div>
          </div>
        </div>

        <div
          v-if="items.length > 0"
          class="bg-white overflow-hidden shadow-sm sm:rounded-lg"
        >
          <div class="p-6 text-gray-900">
            <form
              class="space-y-4"
              @submit.prevent="submit"
            >
              <div>
                <label
                  for="email"
                  class="block text-sm font-medium text-gray-700"
                >
                  Email for tickets
                </label>
                <input
                  id="email"
                  v-model="form.email"
                  type="email"
                  autocomplete="email"
                  required
                  class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm"
                  placeholder="you@example.com"
                />
                <p
                  v-if="form.errors.email"
                  class="mt-1 text-xs text-red-600"
                >
                  {{ form.errors.email }}
                </p>
              </div>

              <div class="flex items-center justify-between">
                <Link
                  :href="route('home')"
                  class="text-sm text-gray-600 hover:text-gray-800 underline"
                >
                  Continue shopping
                </Link>

                <button
                  type="submit"
                  class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 disabled:opacity-60 disabled:cursor-not-allowed"
                  :disabled="form.processing"
                >
                  Confirm order
                </button>
              </div>

              <p
                v-if="form.errors.cart"
                class="text-sm text-red-600"
              >
                {{ form.errors.cart }}
              </p>
            </form>
          </div>
        </div>
      </div>
    </div>
  </AuthenticatedLayout>
</template>
