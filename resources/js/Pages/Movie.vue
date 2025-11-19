<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue'
import { Head, usePage, useForm } from '@inertiajs/vue3'
import { ref } from 'vue'
import { Link } from '@inertiajs/vue3'


const page = usePage()

const form = useForm({})

defineProps({
  movie: {
    type: Object
  }
})

const formatDateTime = (value) => {
  if (!value) return ''
  return new Date(value).toLocaleString()
}
</script>

<template>
  <Head :title="movie.title" />

  <AuthenticatedLayout>
    <template #header>
      <h2 class="font-semibold text-xl text-gray-800 leading-tight">
        {{ movie.title }}
      </h2>
    </template>

    <div class="py-12">
      <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
          <div class="p-6 text-gray-900 overflow-x-scroll flex flex-col gap-8">
            <div
              v-for="schedule in movie.schedules"
              :key="schedule.id"
              class="flex flex-col gap-4"
            >
              <div class="flex justify-between">
                <div class="">
                  <div class="text-2xl font-bold">Hall: <span class="font-medium">{{ schedule.hall?.name }}</span> </div>
                </div>
                <div class="">
                  <div class="text-2xl font-bold">Starts at: <span class="font-medium">{{ formatDateTime(schedule.starts_at) }}</span> </div>
                </div>
                <div class="">
                  <div class="text-2xl font-bold">Price: <span class="font-medium">{{ Number(schedule.base_price).toFixed(2) }}</span> </div>
                </div>
                <Link
                    :href="route('schedules.show', schedule.id)"
                    class="inline-flex items-center rounded-md bg-amber-500 px-4 py-2 text-sm font-medium text-white shadow hover:bg-amber-600 focus:outline-none focus:ring-2 focus:ring-amber-500 focus:ring-offset-2"
                >
                    Choose seats
                </Link>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </AuthenticatedLayout>
</template>
