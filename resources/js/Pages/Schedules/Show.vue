<script setup>
import { computed, ref } from 'vue'
import { Head, useForm, Link } from '@inertiajs/vue3'
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue'

const props = defineProps({
  schedule: {
    type: Object
  },
  seats: {
    type: Array
  },
  occupiedSeatIds: {
    type: Array
  },
  cartSeatIds: {
    type: Array
  }
})

const selectedSeatIds = ref([...props.cartSeatIds])

const groupedSeats = computed(() => {
  const byRow = {}

  for (const seat of props.seats) {
    const row = seat.row
    if (!byRow[row]) {
      byRow[row] = []
    }
    byRow[row].push(seat)
  }

  Object.keys(byRow).forEach((row) => {
    byRow[row].sort((a, b) => a.number - b.number)
  })

  return Object.keys(byRow)
    .sort()
    .map((row) => ({
      row,
      seats: byRow[row]
    }))
})

const isOccupied = (seatId) => props.occupiedSeatIds.includes(seatId)
const isSelected = (seatId) => selectedSeatIds.value.includes(seatId)

const toggleSeat = (seat) => {
  if (isOccupied(seat.id)) {
    return
  }

  if (isSelected(seat.id)) {
    selectedSeatIds.value = selectedSeatIds.value.filter((id) => id !== seat.id)
  } else {
    selectedSeatIds.value.push(seat.id)
  }
}

const formatDateTime = (value) => {
  if (!value) return ''
  return new Date(value).toLocaleString()
}

const form = useForm({
  schedule_id: props.schedule.id,
  seats: selectedSeatIds.value
})

const submit = () => {
  form.seats = selectedSeatIds.value
  form.post(route('cart.update'))
}
</script>

<template>
  <Head :title="schedule.movie?.title ?? 'Choose seats'" />

  <AuthenticatedLayout>
    <template #header>
      <div class="flex flex-col gap-1">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
          {{ schedule.movie?.title }}
        </h2>
        <p class="text-sm text-gray-500">
          Hall:
          <span class="font-medium">{{ schedule.hall?.name }}</span>
          <span class="mx-2">·</span>
          Starts at:
          <span class="font-medium">{{ formatDateTime(schedule.starts_at) }}</span>
        </p>
      </div>
    </template>

    <div class="py-12">
      <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
          <div class="p-6 text-gray-900">
            <div class="mb-4 flex flex-wrap gap-4 text-xs text-gray-600">
              <div class="flex items-center gap-1">
                <div class="h-5 w-5 rounded border border-gray-300 bg-gray-100" />
                <span>Available</span>
              </div>
              <div class="flex items-center gap-1">
                <div class="h-5 w-5 rounded border border-amber-500 bg-amber-500" />
                <span>Selected</span>
              </div>
              <div class="flex items-center gap-1">
                <div class="h-5 w-5 rounded border border-gray-400 bg-gray-400" />
                <span>Booked</span>
              </div>
            </div>

            <div class="mb-6">
              <div class="mx-auto h-1 w-40 rounded bg-gray-300" />
              <p class="mt-2 text-center text-xs text-gray-500 uppercase tracking-wide">
                Screen
              </p>
            </div>

            <div class="space-y-3">
              <div
                v-for="row in groupedSeats"
                :key="row.row"
                class="flex items-center gap-3"
              >
                <div class="w-8 text-right text-xs font-semibold text-gray-500">
                  {{ row.row }}
                </div>

                <div class="flex flex-wrap gap-2">
                  <button
                    v-for="seat in row.seats"
                    :key="seat.id"
                    type="button"
                    class="flex h-8 w-8 items-center justify-center rounded border text-xs font-medium transition"
                    :class="[
                      isOccupied(seat.id)
                        ? 'cursor-not-allowed border-gray-400 bg-gray-400 text-white'
                        : isSelected(seat.id)
                        ? 'border-amber-500 bg-amber-500 text-white hover:bg-amber-600'
                        : 'border-gray-300 bg-gray-100 text-gray-700 hover:bg-gray-200'
                    ]"
                    :aria-pressed = "isSelected(seat.id) ? true : false"
                    @click="toggleSeat(seat)"
                  >
                    {{ seat.number }}
                  </button>
                </div>
              </div>
            </div>

            <p v-if="form.errors.seats || form.errors.schedule_id" class="mt-4 text-sm text-red-600">
              {{ form.errors.seats || form.errors.schedule_id }}
            </p>
          </div>
        </div>

        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
          <div class="p-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div class="space-y-1 text-sm text-gray-700">
              <div>
                Selected seats:
                <span
                  v-if="selectedSeatIds.length === 0"
                  class="italic text-gray-500"
                >
                  none
                </span>
                <span
                  v-else
                  class="font-semibold"
                >
                  {{ selectedSeatIds.length }}
                </span>
              </div>
              <div>
                Price per seat:
                <span class="font-semibold">
                  {{ Number(schedule.base_price).toFixed(2) }} €
                </span>
              </div>
              <div v-if="selectedSeatIds.length > 0">
                Total:
                <span class="font-semibold">
                  {{ (selectedSeatIds.length * Number(schedule.base_price)).toFixed(2) }} €
                </span>
              </div>
            </div>

            <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-end">
              <Link
                :href="route('home')"
                class="inline-flex items-center justify-center rounded-md border border-gray-300 px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50"
              >
                Back to movies
              </Link>

              <button
                type="button"
                class="inline-flex items-center justify-center rounded-md bg-amber-500 px-4 py-2 text-sm font-medium text-white shadow hover:bg-amber-600 focus:outline-none focus:ring-2 focus:ring-amber-500 focus:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-60"
                :disabled="form.processing || selectedSeatIds.length === 0"
                @click="submit"
              >
                Go to checkout
              </button>
            </div>
          </div>
        </div>
      </div>
    </div>
  </AuthenticatedLayout>
</template>
