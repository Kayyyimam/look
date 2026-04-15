<script setup>
import { Head, Link } from '@inertiajs/vue3'
import AppLayout from '@/Layouts/AppLayout.vue'
import { computed } from 'vue'

const props = defineProps({
    stats: Object,
    recentOrders: Array,
    pendingVerifications: Array,
    recentUsers: Array,
})

const totalRevenue = computed(() => {
    return props.stats?.totalRevenue?.toLocaleString() || '0'
})

const platformCommission = computed(() => {
    return props.stats?.platformCommission?.toLocaleString() || '0'
})
</script>

<template>
    <Head title="Admin Dashboard - Look.Tech" />

    <AppLayout>
        <div class="min-h-screen bg-gray-50">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
                <!-- Header -->
                <div class="mb-8">
                    <h1 class="text-3xl font-bold text-gray-900">Admin Dashboard</h1>
                    <p class="text-gray-600 mt-1">Platform overview and management</p>
                </div>

                <!-- Stats Cards -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                    <!-- Total Revenue -->
                    <div class="bg-gradient-to-br from-green-500 to-green-600 rounded-xl shadow-lg p-6 text-white">
                        <div class="flex items-center justify-between mb-4">
                            <div class="w-12 h-12 bg-white/20 rounded-lg flex items-center justify-center">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </div>
                        </div>
                        <h3 class="text-3xl font-bold">₦{{ totalRevenue }}</h3>
                        <p class="text-green-100 mt-1 text-sm">Total Revenue</p>
                    </div>

                    <!-- Platform Commission -->
                    <div class="bg-gradient-to-br from-blue-500 to-blue-600 rounded-xl shadow-lg p-6 text-white">
                        <div class="flex items-center justify-between mb-4">
                            <div class="w-12 h-12 bg-white/20 rounded-lg flex items-center justify-center">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z" />
                                </svg>
                            </div>
                        </div>
                        <h3 class="text-3xl font-bold">₦{{ platformCommission }}</h3>
                        <p class="text-blue-100 mt-1 text-sm">Platform Commission</p>
                    </div>

                    <!-- Total Orders -->
                    <div class="bg-gradient-to-br from-purple-500 to-purple-600 rounded-xl shadow-lg p-6 text-white">
                        <div class="flex items-center justify-between mb-4">
                            <div class="w-12 h-12 bg-white/20 rounded-lg flex items-center justify-center">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                                </svg>
                            </div>
                        </div>
                        <h3 class="text-3xl font-bold">{{ stats?.totalOrders || 0 }}</h3>
                        <p class="text-purple-100 mt-1 text-sm">Total Orders</p>
                        <div class="mt-2 text-xs text-purple-100">
                            {{ stats?.activeOrders || 0 }} active • {{ stats?.completedOrders || 0 }} completed
                        </div>
                    </div>

                    <!-- Total Users -->
                    <div class="bg-gradient-to-br from-orange-500 to-orange-600 rounded-xl shadow-lg p-6 text-white">
                        <div class="flex items-center justify-between mb-4">
                            <div class="w-12 h-12 bg-white/20 rounded-lg flex items-center justify-center">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                                </svg>
                            </div>
                        </div>
                        <h3 class="text-3xl font-bold">{{ stats?.totalUsers || 0 }}</h3>
                        <p class="text-orange-100 mt-1 text-sm">Total Users</p>
                        <div class="mt-2 text-xs text-orange-100">
                            {{ stats?.totalFreelancers || 0 }} freelancers • {{ stats?.totalClients || 0 }} clients
                        </div>
                    </div>
                </div>

                <!-- Quick Actions -->
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 mb-8">
                    <h2 class="text-xl font-bold text-gray-900 mb-4">Quick Actions</h2>
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                        <Link
                            href="/admin/verifications?status=pending"
                            class="flex flex-col items-center p-4 border-2 border-gray-200 rounded-lg hover:border-blue-400 hover:bg-blue-50 transition group"
                        >
                            <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center mb-3 group-hover:bg-blue-200">
                                <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </div>
                            <span class="font-semibold text-gray-700 group-hover:text-blue-600 text-center text-sm">Verify Freelancers</span>
                            <span v-if="stats?.pendingVerifications" class="mt-1 text-xs text-gray-500">
                                {{ stats.pendingVerifications }} pending
                            </span>
                        </Link>

                        <Link
                            href="/admin/users"
                            class="flex flex-col items-center p-4 border-2 border-gray-200 rounded-lg hover:border-green-400 hover:bg-green-50 transition group"
                        >
                            <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center mb-3 group-hover:bg-green-200">
                                <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                                </svg>
                            </div>
                            <span class="font-semibold text-gray-700 group-hover:text-green-600 text-center text-sm">Manage Users</span>
                        </Link>

                        <Link
                            href="/admin/orders"
                            class="flex flex-col items-center p-4 border-2 border-gray-200 rounded-lg hover:border-purple-400 hover:bg-purple-50 transition group"
                        >
                            <div class="w-12 h-12 bg-purple-100 rounded-lg flex items-center justify-center mb-3 group-hover:bg-purple-200">
                                <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                                </svg>
                            </div>
                            <span class="font-semibold text-gray-700 group-hover:text-purple-600 text-center text-sm">View Orders</span>
                        </Link>

                        <Link
                            href="/admin/analytics"
                            class="flex flex-col items-center p-4 border-2 border-gray-200 rounded-lg hover:border-orange-400 hover:bg-orange-50 transition group"
                        >
                            <div class="w-12 h-12 bg-orange-100 rounded-lg flex items-center justify-center mb-3 group-hover:bg-orange-200">
                                <svg class="w-6 h-6 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                                </svg>
                            </div>
                            <span class="font-semibold text-gray-700 group-hover:text-orange-600 text-center text-sm">Analytics</span>
                        </Link>
                    </div>
                </div>

                <div class="grid lg:grid-cols-2 gap-8">
                    <!-- Recent Orders -->
                    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                        <div class="flex items-center justify-between mb-6">
                            <h2 class="text-xl font-bold text-gray-900">Recent Orders</h2>
                            <Link href="/admin/orders" class="text-sm text-blue-600 hover:text-blue-700 font-semibold">
                                View All →
                            </Link>
                        </div>

                        <div v-if="recentOrders && recentOrders.length > 0" class="space-y-3">
                            <div
                                v-for="order in recentOrders"
                                :key="order.id"
                                class="flex items-center justify-between p-3 border border-gray-200 rounded-lg hover:border-blue-300 transition"
                            >
                                <div class="flex-1">
                                    <h3 class="font-semibold text-gray-900 text-sm">{{ order.service?.title }}</h3>
                                    <p class="text-xs text-gray-600 mt-1">
                                        #{{ order.order_number }} • {{ order.client?.name }}
                                    </p>
                                </div>
                                <div class="text-right ml-4">
                                    <p class="text-sm font-bold text-gray-900">₦{{ order.total_amount?.toLocaleString() }}</p>
                                    <span
                                        :class="[
                                            'text-xs font-semibold px-2 py-1 rounded-full',
                                            order.status === 'completed' ? 'bg-green-100 text-green-700' :
                                            order.status === 'active' ? 'bg-blue-100 text-blue-700' :
                                            'bg-gray-100 text-gray-700'
                                        ]"
                                    >
                                        {{ order.status }}
                                    </span>
                                </div>
                            </div>
                        </div>

                        <div v-else class="text-center py-8 text-gray-500 text-sm">
                            No recent orders
                        </div>
                    </div>

                    <!-- Pending Verifications -->
                    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                        <div class="flex items-center justify-between mb-6">
                            <h2 class="text-xl font-bold text-gray-900">Pending Verifications</h2>
                            <Link href="/admin/verifications?status=pending" class="text-sm text-blue-600 hover:text-blue-700 font-semibold">
                                View All →
                            </Link>
                        </div>

                        <div v-if="pendingVerifications && pendingVerifications.length > 0" class="space-y-3">
                            <div
                                v-for="profile in pendingVerifications"
                                :key="profile.id"
                                class="flex items-center justify-between p-3 border border-gray-200 rounded-lg hover:border-blue-300 transition"
                            >
                                <div class="flex items-center flex-1">
                                    <div class="w-10 h-10 rounded-full bg-gradient-to-br from-blue-500 to-purple-500 flex items-center justify-center text-white font-bold">
                                        {{ profile.user?.name?.charAt(0) }}
                                    </div>
                                    <div class="ml-3">
                                        <h3 class="font-semibold text-gray-900 text-sm">{{ profile.user?.name }}</h3>
                                        <p class="text-xs text-gray-600">{{ profile.professional_title }}</p>
                                    </div>
                                </div>
                                <Link
                                    :href="`/admin/verifications/${profile.id}`"
                                    class="text-xs text-blue-600 hover:text-blue-700 font-semibold"
                                >
                                    Review
                                </Link>
                            </div>
                        </div>

                        <div v-else class="text-center py-8 text-gray-500 text-sm">
                            No pending verifications
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AppLayout>
</template>
