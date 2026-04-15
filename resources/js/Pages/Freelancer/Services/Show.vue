<script setup>
import { Head, router } from '@inertiajs/vue3'
import AppLayout from '@/Layouts/AppLayout.vue'
import { computed } from 'vue'

// Props from controller
const props = defineProps({
    service: {
        type: Object,
        required: true,
    },
})

// Delete service
const deleteService = () => {
    if (confirm('Are you sure you want to delete this service?')) {
        router.delete(route('freelancer.services.destroy', props.service.id))
    }
}

</script>

<template>
    <AppLayout>
        <Head :title="service.title" />

        <div class="py-10 max-w-6xl mx-auto px-6">

            <!-- Header -->
            <div class="flex justify-between items-center mb-8">
                <h1 class="text-3xl font-bold text-gray-800">
                    {{ service.title }}
                </h1>

                <div class="flex gap-3">
                    <Link
                        :href="route('freelancer.services.edit', service.id)"
                        class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition"
                    >
                        Edit Service
                    </Link>

                    <button
                        @click="deleteService"
                        class="px-4 py-2 bg-red-100 text-red-600 rounded-lg hover:bg-red-200 transition"
                    >
                        Delete
                    </button>
                </div>
            </div>

            <!-- Service Info Card -->
            <div class="bg-white shadow rounded-xl p-6 mb-10 border border-gray-100">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                    <div>
                        <h2 class="text-lg font-semibold text-gray-700 mb-1">Category</h2>
                        <p class="text-gray-600">
                            {{ service.category?.name ?? 'No category assigned' }}
                        </p>
                    </div>

                    <div>
                        <h2 class="text-lg font-semibold text-gray-700 mb-1">Status</h2>
                        <span
                            class="inline-block px-3 py-1 rounded-full text-sm"
                            :class="service.is_active ? 'bg-green-100 text-green-700' : 'bg-gray-200 text-gray-600'"
                        >
                            {{ service.is_active ? 'Active' : 'Inactive' }}
                        </span>
                    </div>

                </div>

                <div class="mt-6">
                    <h2 class="text-lg font-semibold text-gray-700 mb-1">Description</h2>
                    <p class="text-gray-700 leading-relaxed whitespace-pre-line">
                        {{ service.description }}
                    </p>
                </div>
            </div>

            <!-- Packages -->
            <div>
                <h2 class="text-2xl font-semibold text-gray-800 mb-4">Packages</h2>

                <div v-if="service.packages.length" class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div
                        v-for="pkg in service.packages"
                        :key="pkg.id"
                        class="bg-white border rounded-xl shadow-sm p-6"
                    >
                        <h3 class="text-xl font-bold text-gray-800 mb-2">{{ pkg.name }}</h3>

                        <p class="text-gray-600 text-sm mb-3">{{ pkg.description }}</p>

                        <p class="text-2xl font-bold text-gray-900 mb-4">
                            ₦{{ pkg.price.toLocaleString() }}
                        </p>

                        <ul class="text-sm text-gray-700 space-y-1 mb-4">
                            <li v-for="line in pkg.features?.split('\n')" :key="line">
                                - {{ line }}
                            </li>
                        </ul>

                    </div>
                </div>

                <p v-else class="text-gray-500">No packages added yet.</p>
            </div>

        </div>
    </AppLayout>
</template>
