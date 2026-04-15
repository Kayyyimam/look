<script setup>
import { Head, Link } from '@inertiajs/vue3'
import AppLayout from '@/Layouts/AppLayout.vue'

defineProps({
    stats: Object,
    recentOrders: Array,
    recommendedServices: Array,
})
</script>

<template>
    <Head title="Dashboard - Look.Tech" />

    <AppLayout>
        <div class="min-h-screen bg-gray-50">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
                <!-- Header -->
                <div class="mb-8">
                    <h1 class="text-3xl font-bold text-gray-900">Welcome Back! 👋</h1>
                    <p class="text-gray-600 mt-1">Here's what's happening with your projects</p>
                </div>

                <!-- Stats Cards -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                    <!-- Active Orders -->
                    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                        <div class="flex items-center justify-between mb-4">
                            <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center">
                                <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                                </svg>
                            </div>
                        </div>
                        <h3 class="text-2xl font-bold text-gray-900">{{ stats?.activeOrders || 0 }}</h3>
                        <p class="text-sm text-gray-600 mt-1">Active Orders</p>
                    </div>

                    <!-- Completed Orders -->
                    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                        <div class="flex items-center justify-between mb-4">
                            <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center">
                                <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </div>
                        </div>
                        <h3 class="text-2xl font-bold text-gray-900">{{ stats?.completedOrders || 0 }}</h3>
                        <p class="text-sm text-gray-600 mt-1">Completed Orders</p>
                    </div>

                    <!-- Total Spent -->
                    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                        <div class="flex items-center justify-between mb-4">
                            <div class="w-12 h-12 bg-purple-100 rounded-lg flex items-center justify-center">
                                <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </div>
                        </div>
                        <h3 class="text-2xl font-bold text-gray-900">₦{{ stats?.totalSpent?.toLocaleString() || 0 }}</h3>
                        <p class="text-sm text-gray-600 mt-1">Total Spent</p>
                    </div>

                    <!-- Pending Reviews -->
                    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                        <div class="flex items-center justify-between mb-4">
                            <div class="w-12 h-12 bg-orange-100 rounded-lg flex items-center justify-center">
                                <svg class="w-6 h-6 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z" />
                                </svg>
                            </div>
                        </div>
                        <h3 class="text-2xl font-bold text-gray-900">{{ stats?.pendingReviews || 0 }}</h3>
                        <p class="text-sm text-gray-600 mt-1">Pending Reviews</p>
                    </div>
                </div>

                <div class="grid lg:grid-cols-3 gap-8">
                    <!-- Recent Orders -->
                    <div class="lg:col-span-2">
                        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                            <div class="flex items-center justify-between mb-6">
                                <h2 class="text-xl font-bold text-gray-900">Recent Orders</h2>
                                <Link
                                    href="/orders"
                                    class="text-sm text-blue-600 hover:text-blue-700 font-semibold"
                                >
                                    View All →
                                </Link>
                            </div>

                            <div v-if="recentOrders && recentOrders.length > 0" class="space-y-4">
                                <div
                                    v-for="order in recentOrders"
                                    :key="order.id"
                                    class="flex items-center justify-between p-4 border border-gray-200 rounded-lg hover:border-blue-300 transition"
                                >
                                    <div class="flex-1">
                                        <h3 class="font-semibold text-gray-900">{{ order.service?.title }}</h3>
                                        <p class="text-sm text-gray-600 mt-1">
                                            Order #{{ order.order_number }}
                                        </p>
                                        <div class="flex items-center mt-2 space-x-4">
                                            <span
                                                :class="[
                                                    'text-xs font-semibold px-2 py-1 rounded-full',
                                                    order.status === 'completed' ? 'bg-green-100 text-green-700' :
                                                    order.status === 'active' ? 'bg-blue-100 text-blue-700' :
                                                    order.status === 'delivered' ? 'bg-purple-100 text-purple-700' :
                                                    'bg-gray-100 text-gray-700'
                                                ]"
                                            >
                                                {{ order.status }}
                                            </span>
                                            <span class="text-xs text-gray-500">
                                                {{ new Date(order.created_at).toLocaleDateString() }}
                                            </span>
                                        </div>
                                    </div>
                                    <div class="text-right ml-4">
                                        <p class="text-lg font-bold text-gray-900">₦{{ order.total_amount?.toLocaleString() }}</p>
                                        <Link
                                            :href="`/orders/${order.id}`"
                                            class="text-sm text-blue-600 hover:text-blue-700 font-semibold mt-2 inline-block"
                                        >
                                            View Details
                                        </Link>
                                    </div>
                                </div>
                            </div>

                            <div v-else class="text-center py-12">
                                <svg class="w-16 h-16 text-gray-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4" />
                                </svg>
                                <p class="text-gray-500 mb-4">No orders yet</p>
                                <Link
                                    href="/services"
                                    class="inline-block px-6 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition font-semibold"
                                >
                                    Browse Services
                                </Link>
                            </div>
                        </div>
                    </div>

                    <!-- Quick Actions & Recommended -->
                    <div class="space-y-6">
                        <!-- Quick Actions -->
                        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                            <h2 class="text-xl font-bold text-gray-900 mb-4">Quick Actions</h2>
                            <div class="space-y-3">
                                <Link
                                    href="/services"
                                    class="flex items-center p-3 border-2 border-gray-200 rounded-lg hover:border-blue-400 hover:bg-blue-50 transition group"
                                >
                                    <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center mr-3 group-hover:bg-blue-200">
                                        <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                                        </svg>
                                    </div>
                                    <span class="font-semibold text-gray-700 group-hover:text-blue-600">Browse Services</span>
                                </Link>

                                <Link
                                    href="/orders"
                                    class="flex items-center p-3 border-2 border-gray-200 rounded-lg hover:border-green-400 hover:bg-green-50 transition group"
                                >
                                    <div class="w-10 h-10 bg-green-100 rounded-lg flex items-center justify-center mr-3 group-hover:bg-green-200">
                                        <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                                        </svg>
                                    </div>
                                    <span class="font-semibold text-gray-700 group-hover:text-green-600">My Orders</span>
                                </Link>

                                <Link
                                    href="/messages"
                                    class="flex items-center p-3 border-2 border-gray-200 rounded-lg hover:border-purple-400 hover:bg-purple-50 transition group"
                                >
                                    <div class="w-10 h-10 bg-purple-100 rounded-lg flex items-center justify-center mr-3 group-hover:bg-purple-200">
                                        <svg class="w-5 h-5 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
                                        </svg>
                                    </div>
                                    <span class="font-semibold text-gray-700 group-hover:text-purple-600">Messages</span>
                                </Link>
                            </div>
                        </div>

                        <!-- Recommended Services -->
                        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                            <h2 class="text-xl font-bold text-gray-900 mb-4">Recommended for You</h2>

                            <div v-if="recommendedServices && recommendedServices.length > 0" class="space-y-3">
                                <Link
                                    v-for="service in recommendedServices"
                                    :key="service.id"
                                    :href="`/services/${service.slug}`"
                                    class="block border border-gray-200 rounded-lg p-3 hover:border-blue-300 hover:bg-blue-50 transition"
                                >
                                    <div class="flex items-start">
                                        <img
                                            v-if="service.images && service.images[0]"
                                            :src="`/storage/${service.images[0]}`"
                                            :alt="service.title"
                                            class="w-16 h-16 rounded-lg object-cover"
                                        />
                                        <div
                                            v-else
                                            class="w-16 h-16 rounded-lg bg-gradient-to-br from-blue-400 to-purple-400 flex items-center justify-center"
                                        >
                                            <span class="text-white text-xs font-bold">{{ service.category?.icon }}</span>
                                        </div>
                                        <div class="ml-3 flex-1">
                                            <h3 class="font-semibold text-gray-900 text-sm line-clamp-1">{{ service.title }}</h3>
                                            <p class="text-xs text-gray-600 mt-1">by {{ service.user?.name }}</p>
                                            <div class="flex items-center justify-between mt-2">
                                                <span class="text-sm font-bold text-blue-600">₦{{ service.price?.toLocaleString() }}</span>
                                                <span class="text-xs text-gray-500">⭐ {{ service.rating || 'New' }}</span>
                                            </div>
                                        </div>
                                    </div>
                                </Link>
                            </div>

                            <div v-else class="text-center py-6">
                                <p class="text-sm text-gray-500">No recommendations yet</p>
                            </div>
                        </div>

                        <!-- Help & Support -->
                        <div class="bg-gradient-to-br from-blue-600 to-purple-600 rounded-xl shadow-lg p-6 text-white">
                            <h3 class="text-lg font-bold mb-2">Need Help?</h3>
                            <p class="text-blue-100 text-sm mb-4">Our support team is here to assist you</p>
                            <Link
                                href="/help"
                                class="inline-block px-4 py-2 bg-white text-blue-600 rounded-lg hover:bg-blue-50 transition font-semibold text-sm"
                            >
                                Contact Support
                            </Link>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AppLayout>
</template>
