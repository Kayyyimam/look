<script setup>
import { Head, Link, router } from '@inertiajs/vue3'
import AppLayout from '@/Layouts/AppLayout.vue'

const props = defineProps({
    services: Object,
})

const formatCurrency = (amount) => {
    return new Intl.NumberFormat('en-NG', {
        style: 'currency',
        currency: 'NGN',
        minimumFractionDigits: 0,
    }).format(amount)
}

const deleteService = (serviceId) => {
    if (confirm('Are you sure you want to delete this service?')) {
        router.delete(route('freelancer.services.destroy', serviceId))
    }
}

 

const getStatusColor = (status) => {
    const colors = {
        active: 'bg-green-100 text-green-700',
        draft: 'bg-gray-100 text-gray-700',
        paused: 'bg-yellow-100 text-yellow-700',
        inactive: 'bg-red-100 text-red-700',
    }
    return colors[status] || colors.draft
}
</script>

<template>
    <Head title="My Services - Look.Tech" />

    <AppLayout>
        <div class="min-h-screen bg-gray-50 py-8">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <!-- Header -->
                <div class="flex justify-between items-center mb-8">
                    <div>
                        <h1 class="text-3xl font-bold text-gray-900">My Services</h1>
                        <p class="text-gray-600 mt-1">Manage your service offerings</p>
                    </div>
                    <Link
                        :href="route('freelancer.services.create')"
                        class="px-6 py-3 bg-gradient-to-r from-blue-600 to-purple-600 text-white rounded-lg font-semibold hover:from-blue-700 hover:to-purple-700 transition-all shadow-lg hover:shadow-xl"
                    >
                        + Create New Service
                    </Link>
                </div>

                <!-- Services List -->
                <div v-if="services.data && services.data.length > 0" class="space-y-4">
                    <div
                        v-for="service in services.data"
                        :key="service.id"
                        class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 hover:shadow-md transition"
                    >
                        <div class="flex flex-col md:flex-row gap-6">
                            <!-- Image -->
                            <div class="w-full md:w-48 h-32 bg-gray-200 rounded-lg overflow-hidden flex-shrink-0">
                                <img
                                    v-if="service.images && service.images[0]"
                                    :src="`/storage/${service.images[0]}`"
                                    :alt="service.title"
                                    class="w-full h-full object-cover"
                                />
                                <div v-else class="w-full h-full flex items-center justify-center text-gray-400">
                                    <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                    </svg>
                                </div>
                            </div>

                            <!-- Content -->
                            <div class="flex-1">
                                <div class="flex items-start justify-between mb-2">
                                    <div>
                                        <Link
                                            :href="route('freelancer.services.show', service.id)"
                                            class="text-xl font-bold text-gray-900 hover:text-blue-600 transition"
                                        >
                                            {{ service.title }}
                                        </Link>
                                        <p class="text-sm text-gray-600 mt-1">
                                            {{ service.category.icon }} {{ service.category.name }}
                                        </p>
                                    </div>
                                    <span
                                        :class="[
                                            'px-3 py-1 rounded-full text-xs font-semibold',
                                            getStatusColor(service.status)
                                        ]"
                                    >
                                        {{ service.status }}
                                    </span>
                                </div>

                                <p class="text-gray-600 text-sm mb-4 line-clamp-2">
                                    {{ service.description }}
                                </p>

                                <!-- Stats -->
                                <div class="flex flex-wrap items-center gap-4 text-sm text-gray-500 mb-4">
                                    <span class="flex items-center">
                                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                        </svg>
                                        {{ service.views }} views
                                    </span>
                                    <span class="flex items-center">
                                        <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                                        </svg>
                                        {{ service.rating || '0.0' }} ({{ service.total_reviews }} reviews)
                                    </span>
                                    <span class="flex items-center">
                                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                                        </svg>
                                        {{ service.total_orders }} orders
                                    </span>
                                    <span class="flex items-center font-semibold text-gray-900">
                                        Starting at {{ formatCurrency(service.price) }}
                                    </span>
                                </div>

                                <!-- Actions -->
                                <div class="flex flex-wrap gap-2">


                                    <Link
                                        :href="route('freelancer.services.show', service.id)"
                                        class="px-4 py-2 bg-gray-100 text-gray-600 rounded-lg hover:bg-gray-200 transition text-sm font-medium"
                                    >
                                        View
                                    </Link>
                                    <button
                                        @click="deleteService(service.id)"
                                        class="px-4 py-2 bg-red-100 text-red-600 rounded-lg hover:bg-red-200 transition text-sm font-medium"
                                    >
                                        Delete
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Empty State -->
                <div v-else class="bg-white rounded-xl shadow-sm border border-gray-200 p-12 text-center">
                    <svg class="w-20 h-20 text-gray-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                    </svg>
                    <h3 class="text-xl font-bold text-gray-900 mb-2">No services yet</h3>
                    <p class="text-gray-600 mb-6">Create your first service to start receiving orders</p>
                    <Link
                        :href="route('freelancer.services.create')"
                        class="inline-block px-6 py-3 bg-gradient-to-r from-blue-600 to-purple-600 text-white rounded-lg font-semibold hover:from-blue-700 hover:to-purple-700 transition-all shadow-lg"
                    >
                        Create Your First Service
                    </Link>
                </div>

                <!-- Pagination -->
                <div v-if="services.data && services.data.length > 0 && services.links" class="mt-8">
                    <div class="flex justify-center gap-2">
                        <component
                            v-for="(link, index) in services.links"
                            :key="index"
                            :is="link.url ? Link : 'span'"
                            :href="link.url"
                            :class="[
                                'px-4 py-2 rounded-lg text-sm font-medium transition',
                                link.active
                                    ? 'bg-blue-600 text-white'
                                    : link.url
                                        ? 'bg-white text-gray-600 hover:bg-gray-100 cursor-pointer'
                                        : 'bg-gray-100 text-gray-400 cursor-not-allowed'
                            ]"
                            v-html="link.label"
                        />
                    </div>
                </div>
            </div>
        </div>
    </AppLayout>
</template>
