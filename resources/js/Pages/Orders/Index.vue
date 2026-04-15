<script setup>
import { ref } from 'vue'
import { Head, Link, router } from '@inertiajs/vue3'
import AppLayout from '@/Layouts/AppLayout.vue'

const props = defineProps({
    orders: Object,
    filters: Object,
})

const selectedStatus = ref(props.filters.status || '')

const formatCurrency = (amount) => {
    return new Intl.NumberFormat('en-NG', {
        style: 'currency',
        currency: 'NGN',
        minimumFractionDigits: 0,
    }).format(amount)
}

const formatDate = (date) => {
    return new Date(date).toLocaleDateString('en-US', {
        year: 'numeric',
        month: 'short',
        day: 'numeric'
    })
}

const getStatusColor = (status) => {
    const colors = {
        pending: 'bg-yellow-100 text-yellow-700',
        active: 'bg-blue-100 text-blue-700',
        delivered: 'bg-purple-100 text-purple-700',
         completed: 'bg-green-100 text-green-700',
        cancelled: 'bg-red-100 text-red-700',
    }
    return colors[status] || colors.pending
}

const filterByStatus = (status) => {
    selectedStatus.value = status
    router.get(route('orders.index'), { status }, {
        preserveState: true,
        preserveScroll: true,
    })
}
</script>

<template>
    <Head title="My Orders - Look.Tech" />

    <AppLayout>
        <div class="min-h-screen bg-gray-50 py-8">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <!-- Header -->
                <div class="mb-8">
                    <h1 class="text-3xl font-bold text-gray-900">My Orders</h1>
                    <p class="text-gray-600 mt-1">Track and manage your orders</p>
                </div>

                <!-- Filter Tabs -->
                <div class="mb-6 flex flex-wrap gap-2">
                    <button
                        @click="filterByStatus('')"
                        :class="[
                            'px-4 py-2 rounded-lg font-medium transition',
                            !selectedStatus
                                ? 'bg-blue-600 text-white shadow-md'
                                : 'bg-white text-gray-700 hover:bg-gray-100 border border-gray-200'
                        ]"
                    >
                        All Orders
                    </button>
                    <button
                        @click="filterByStatus('active')"
                        :class="[
                            'px-4 py-2 rounded-lg font-medium transition',
                            selectedStatus === 'active'
                                ? 'bg-blue-600 text-white shadow-md'
                                : 'bg-white text-gray-700 hover:bg-gray-100 border border-gray-200'
                        ]"
                    >
                        Active
                    </button>
                    <button
                        @click="filterByStatus('delivered')"
                        :class="[
                            'px-4 py-2 rounded-lg font-medium transition',
                            selectedStatus === 'delivered'
                                ? 'bg-blue-600 text-white shadow-md'
                                : 'bg-white text-gray-700 hover:bg-gray-100 border border-gray-200'
                        ]"
                    >
                        Delivered
                    </button>
                    <button
                        @click="filterByStatus('completed')"
                        :class="[
                            'px-4 py-2 rounded-lg font-medium transition',
                            selectedStatus === 'completed'
                                ? 'bg-blue-600 text-white shadow-md'
                                : 'bg-white text-gray-700 hover:bg-gray-100 border border-gray-200'
                        ]"
                    >
                        Completed
                    </button>
                </div>

                <!-- Orders List -->
                <div v-if="orders.data && orders.data.length > 0" class="space-y-4">
                    <Link
                        v-for="order in orders.data"
                        :key="order.id"
                        :href="route('orders.show', order.id)"
                        class="block bg-white rounded-xl shadow-sm border border-gray-200 p-6 hover:shadow-md transition"
                    >
                        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                            <div class="flex-1">
                                <div class="flex items-center gap-3 mb-2">
                                    <h3 class="text-lg font-bold text-gray-900">{{ order.service_title }}</h3>
                                    <span :class="['px-3 py-1 rounded-full text-xs font-semibold', getStatusColor(order.status)]">
                                        {{ order.status }}
                                    </span>
                                </div>
                                <p class="text-sm text-gray-600 mb-2">Order #{{ order.order_number }}</p>
                                <div class="flex items-center gap-4 text-sm text-gray-500">
                                    <span>{{ formatDate(order.created_at) }}</span>
                                    <span>•</span>
                                 </div>
                            </div>

                            <div class="flex items-center gap-6">
                                <div class="text-right">
                                    <p class="text-sm text-gray-600">Amount</p>
                                    <p class="text-xl font-bold text-gray-900">{{ formatCurrency(order.total_amount) }}</p>
                                </div>
                                <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                                </svg>
                            </div>
                        </div>
                    </Link>
                </div>

                <!-- Empty State -->
                <div v-else class="bg-white rounded-xl shadow-sm border border-gray-200 p-12 text-center">
                    <svg class="w-20 h-20 text-gray-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                    <h3 class="text-xl font-bold text-gray-900 mb-2">No orders yet</h3>
                    <p class="text-gray-600 mb-6">Start browsing services to place your first order</p>
                    <Link
                        :href="route('services.index')"
                        class="inline-block px-6 py-3 bg-gradient-to-r from-blue-600 to-purple-600 text-white rounded-lg font-semibold hover:from-blue-700 hover:to-purple-700 transition"
                    >
                        Browse Services
                    </Link>
                </div>

                <!-- Pagination -->
                <div v-if="orders.last_page > 1" class="mt-8 flex justify-center gap-2">
                    <Link
                        v-if="orders.prev_page_url"
                        :href="orders.prev_page_url"
                        class="px-4 py-2 bg-white text-gray-600 rounded-lg hover:bg-gray-100 transition border border-gray-200"
                    >
                        ← Previous
                    </Link>

                    <span class="px-4 py-2 bg-blue-600 text-white rounded-lg font-medium">
                        Page {{ orders.current_page }} of {{ orders.last_page }}
                    </span>

                    <Link
                        v-if="orders.next_page_url"
                        :href="orders.next_page_url"
                        class="px-4 py-2 bg-white text-gray-600 rounded-lg hover:bg-gray-100 transition border border-gray-200"
                    >
                        Next →
                    </Link>
                </div>
            </div>
        </div>
    </AppLayout>
</template>
