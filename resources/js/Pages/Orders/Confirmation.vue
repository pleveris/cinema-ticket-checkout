<script setup>
import { Head, Link } from '@inertiajs/vue3'
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue'

const props = defineProps({
  order: {
    type: Object
  }
})

const formatDateTime = (value) => {
  if (!value) return ''
  return new Date(value).toLocaleString()
}
</script>

<template>
  <Head title="Order confirmation" />

  <AuthenticatedLayout>
    <template #header>
      <h2 class="font-semibold text-xl text-gray-800 leading-tight">
        Order confirmation
      </h2>
    </template>

    <div class="py-12">
      <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
          <div class="p-6 text-gray-900">
            <div class="mb-4">
              <h1 class="text-2xl font-semibold text-gray-900">
                Thank you for your order!
              </h1>
              <p class="mt-2 text-sm text-gray-600">
                We’ve sent your tickets to
                <span class="font-medium">{{ order.email }}</span>.
              </p>
            </div>

            <div class="grid gap-4 text-sm text-gray-700 sm:grid-cols-2">
              <div>
                <div class="text-gray-500 text-xs uppercase tracking-wide">
                  Order ID
                </div>
                <div class="mt-1 font-mono text-sm text-gray-900 break-all">
                  {{ order.uuid }}
                </div>
              </div>

              <div>
                <div class="text-gray-500 text-xs uppercase tracking-wide">
                  Total
                </div>
                <div class="mt-1 text-lg font-semibold text-gray-900">
                  {{ Number(order.total_price).toFixed(2) }} €
                </div>
              </div>
            </div>

            <div class="mt-8">
              <h2 class="text-lg font-medium text-gray-900 mb-3">
                Tickets:
              </h2>

              <div
                v-if="order.tickets && order.tickets.length"
                class="space-y-3"
              >
                <div
                  v-for="ticket in order.tickets"
                  :key="ticket.id"
                  class="border border-gray-200 rounded-md px-4 py-3 text-sm bg-gray-50"
                >
                  <div class="font-medium text-gray-900">
                    {{ ticket.schedule?.movie?.title ?? 'Movie' }}
                  </div>

                  <div class="mt-1 text-gray-700">
                    <span class="text-gray-500">Date &amp; time:</span>
                    <span class="ml-1">
                      {{
                        ticket.schedule?.starts_at
                          ? formatDateTime(ticket.schedule.starts_at)
                          : ''
                      }}
                    </span>
                  </div>

                  <div class="mt-1 text-gray-700">
                    <span class="text-gray-500">Hall:</span>
                    <span class="ml-1">
                      {{ ticket.schedule?.hall?.name ?? 'Hall' }}
                    </span>
                  </div>

                  <div class="mt-1 text-gray-700">
                    <span class="text-gray-500">Seat:</span>
                    <span class="ml-1 font-semibold">
                      {{ ticket.seat?.label ?? 'Seat' }}
                    </span>
                  </div>
                </div>
              </div>

              <p
                v-else
                class="text-sm text-gray-500"
              >
                No ticket details available.
              </p>
            </div>

            <p class="mt-6 text-sm text-gray-600">
              Your QR codes are inside the attached PDF we sent to your email.
              Please have them ready when you arrive at the cinema!
            </p>

            <div class="mt-6">
              <Link
                :href="route('home')"
                class="inline-flex items-center text-sm text-indigo-600 hover:text-indigo-800 underline"
              >
                Back to movies
              </Link>
            </div>
          </div>
        </div>
      </div>
    </div>
  </AuthenticatedLayout>
</template>
