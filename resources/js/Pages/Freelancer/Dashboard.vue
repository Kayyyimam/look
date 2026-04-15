<script setup>
import { Head, Link } from '@inertiajs/vue3'
import { computed } from 'vue'
import AppLayout from '@/Layouts/AppLayout.vue'
import { usePage } from '@inertiajs/vue3'

const props = defineProps({
    profile: Object,
    stats: Object,
    recentOrders: Array,
    pendingWithdrawals: Number,
})

// Verification status badge color
const verificationBadge = computed(() => {
    const status = props.profile?.verification_status
    const colors = {
        unverified: { bg: 'bg-gray-100', text: 'text-gray-700', label: 'Not Verified' },
        pending: { bg: 'bg-yellow-100', text: 'text-yellow-700', label: 'Pending Review' },
        verified: { bg: 'bg-green-100', text: 'text-green-700', label: 'Verified ✓' },
        rejected: { bg: 'bg-red-100', text: 'text-red-700', label: 'Rejected' },
    }
    return colors[status] || colors.unverified
})

// Format currency
const formatCurrency = (amount) => {
    return new Intl.NumberFormat('en-NG', {
        style: 'currency',
        currency: 'NGN',
        minimumFractionDigits: 0,
    }).format(amount)
}

// Calculate profile completion percentage
const profileCompletion = computed(() => {
    const profile = props.profile
    let completed = 0
    const total = 7

    if (profile?.professional_title) completed++
    if (profile?.description) completed++
    if (profile?.location) completed++
    if (profile?.skills?.length >= 1) completed++
    if (profile?.languages?.length) completed++
     if (profile?.verification_status === 'verified') completed++
    if (profile?.profile_image) completed++ // ← Fixed this line

    return Math.round((completed / total) * 100)
})


const page = usePage()
const flash = computed(() => page.props.flash || {})

</script>




<template>
    <Head title="Freelancer Dashboard - Look.Tech" />

    <AppLayout>
        <div class="min-h-screen bg-gray-50 py-8">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <!-- Header -->
                <div class="mb-8">
                    <h1 class="text-3xl font-bold text-gray-900">
                        Welcome back, {{ $page.props.auth.user.name }}! 👋
                    </h1>
                    <p class="text-gray-600 mt-1">Here's what's happening with your account</p>
                </div>

            <!-- Add this at the top of your dashboard -->
                <div v-if="flash.error" class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                    {{ flash.error }}
                </div>
                <div v-if="flash.success" class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                    {{ flash.success }}
                </div>

                <!-- Verification Alert (if not verified) -->
                <div
                    v-if="profile?.verification_status !== 'verified'"
                    class="mb-6 bg-gradient-to-r from-yellow-50 to-orange-50 border-l-4 border-yellow-400 p-6 rounded-lg"
                >
                    <div class="flex items-start">
                        <svg class="w-6 h-6 text-yellow-600 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
                        </svg>
                        <div class="ml-4 flex-1">
                            <h3 class="text-lg font-semibold text-gray-900">
                                {{ profile?.verification_status === 'pending' ? 'Verification in Progress' : 'Account Not Verified' }}
                            </h3>
                            <p class="text-gray-700 mt-1">
                                <span v-if="profile?.verification_status === 'pending'">
                                    We're reviewing your documents. This usually takes 24-48 hours. We'll notify you once completed.
                                </span>
                                <span v-else-if="profile?.verification_status === 'rejected'">
                                    Your verification was rejected. {{ profile?.verification_notes }}
                                </span>
                                <span v-else>
                                    Complete your profile and submit verification documents to start receiving orders.
                                </span>
                            </p>
                            <Link
                                v-if="profile?.verification_status === 'unverified'"
                                href="/freelancer/onboarding"
                                class="inline-block mt-3 px-5 py-2 bg-yellow-600 text-white rounded-lg hover:bg-yellow-700 transition font-semibold"
                            >
                                Complete Verification
                            </Link>
                        </div>
                    </div>
                </div>

                <!-- Stats Grid -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                    <!-- Total Earnings -->
                    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 hover:shadow-md transition">
                        <div class="flex items-center justify-between mb-4">
                            <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center">
                                <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </div>

                        </div>
                        <h3 class="text-gray-600 text-sm font-medium">Total Earnings</h3>
                        <p class="text-3xl font-bold text-gray-900 mt-1">
                            {{ formatCurrency(profile?.total_earnings || 0) }}
                        </p>
                    </div>

                    <!-- Available Balance -->
                    <!-- <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 hover:shadow-md transition">
                        <div class="flex items-center justify-between mb-4">
                            <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center">
                                <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z" />
                                </svg>
                            </div>
                        </div>
                        <h3 class="text-gray-600 text-sm font-medium">Available Balance</h3>
                        <p class="text-3xl font-bold text-gray-900 mt-1">
                            {{ formatCurrency(profile?.available_balance || 0) }}
                        </p>
                        <Link
                            href="/freelancer/withdraw"
                            class="inline-block mt-3 text-blue-600 text-sm font-semibold hover:text-blue-700"
                        >
                            Withdraw →
                        </Link>
                    </div> -->

                    <!-- Active Orders -->
                    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 hover:shadow-md transition">
                        <div class="flex items-center justify-between mb-4">
                            <div class="w-12 h-12 bg-purple-100 rounded-lg flex items-center justify-center">
                                <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                </svg>
                            </div>
                        </div>
                        <h3 class="text-gray-600 text-sm font-medium">Active Orders</h3>
                        <p class="text-3xl font-bold text-gray-900 mt-1">
                            {{ stats?.active_orders || 0 }}
                        </p>
                        <Link
                            href="/freelancer/orders"
                            class="inline-block mt-3 text-purple-600 text-sm font-semibold hover:text-purple-700"
                        >
                            View Orders →
                        </Link>
                    </div>

                    <!-- Rating -->
                    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 hover:shadow-md transition">
                        <div class="flex items-center justify-between mb-4">
                            <div class="w-12 h-12 bg-yellow-100 rounded-lg flex items-center justify-center">
                                <svg class="w-6 h-6 text-yellow-600" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                                </svg>
                            </div>
                        </div>
                        <h3 class="text-gray-600 text-sm font-medium">Average Rating</h3>
                        <div class="flex items-baseline mt-1">
                            <p class="text-3xl font-bold text-gray-900">
                                {{ profile?.rating || '0.00' }}
                            </p>
                            <span class="ml-2 text-gray-500 text-sm">
                                / 5.0 ({{ profile?.total_reviews || 0 }} reviews)
                            </span>
                        </div>
                    </div>
                </div>

                <!-- Main Content Grid -->
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                    <!-- Left Column -->
                    <div class="lg:col-span-2 space-y-6">

                            <!-- Quick Actions -->
                        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                            <h2 class="text-xl font-bold text-gray-900 mb-4">Quick Actions</h2>
                            <div class="grid grid-cols-2 gap-4">
                                <Link
                                    :href="route('freelancer.services.create')"
                                    class="flex items-center p-4 border-2 border-gray-200 rounded-lg hover:border-blue-400 hover:bg-blue-50 transition group"
                                >
                                    <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center mr-3 group-hover:bg-blue-200">
                                        <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                                        </svg>
                                    </div>
                                    <span class="font-semibold text-gray-700 group-hover:text-blue-600">Create Service</span>
                                </Link>



                                <Link
                                    href="/freelancer/messages"
                                    class="flex items-center p-4 border-2 border-gray-200 rounded-lg hover:border-green-400 hover:bg-green-50 transition group"
                                >
                                    <div class="w-10 h-10 bg-green-100 rounded-lg flex items-center justify-center mr-3 group-hover:bg-green-200">
                                        <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z" />
                                        </svg>
                                    </div>
                                    <span class="font-semibold text-gray-700 group-hover:text-green-600">Messages</span>
                                </Link>

                                </div>
                            </div>
                     <!-- My Services -->
                    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                        <h3 class="text-lg font-bold text-gray-900 mb-3">Your Services</h3>

                        <p class="text-gray-600 text-sm mb-4">
                            Manage your active services, pricing, and packages.
                        </p>

                        <Link
                            :href="route('freelancer.services.index')"
                            class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition font-semibold"
                        >
                            Go to My Services
                            <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                            </svg>
                        </Link>
                    </div>


                      <!-- Recent Orders Section -->
     <div class="flex items-center justify-between mb-6">
        <h3 class="text-lg font-bold text-gray-900">Recent Orders</h3>
        <Link
            :href="route('orders.index')"
            class="text-blue-600 hover:text-blue-700 text-sm font-semibold"
        >
            View All
        </Link>
    </div>

    <div v-if="recentOrders && recentOrders.length > 0" class="space-y-4">
        <div
            v-for="order in recentOrders"
            :key="order.id"
            class="border border-gray-200 rounded-lg p-4 hover:border-blue-300 transition"
        >
            <div class="flex items-start justify-between">
                <div class="flex-1">
                    <Link
                        :href="route('orders.show', order.id)"
                        class="font-semibold text-gray-900 hover:text-blue-600"
                    >
                        {{ order.service?.title || 'Service' }}
                    </Link>
                    <p class="text-sm text-gray-600 mt-1">
                        Order #{{ order.order_number }}
                    </p>
                    <p class="text-sm text-gray-500 mt-1">
                        Client: {{ order.client?.name }}
                    </p>
                </div>
                <span
                    :class="[
                        'px-3 py-1 rounded-full text-xs font-semibold',
                        order.status === 'pending' ? 'bg-yellow-100 text-yellow-700' :
                        order.status === 'active' ? 'bg-blue-100 text-blue-700' :
                        order.status === 'delivered' ? 'bg-purple-100 text-purple-700' :
                        order.status === 'completed' ? 'bg-green-100 text-green-700' :
                        'bg-gray-100 text-gray-700'
                    ]"
                >
                    {{ order.status }}
                </span>
            </div>
        </div>
    </div>


    <div v-else class="text-center py-8">
        <p class="text-gray-500">No orders yet</p>
    </div>
</div>


                    <!-- Right Column -->
                    <div class="space-y-6">
                        <!-- Profile Completion -->
                        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                            <h3 class="text-lg font-bold text-gray-900 mb-4">Profile Completion</h3>
                            <div class="mb-4">
                                <div class="flex items-center justify-between mb-2">
                                    <span class="text-2xl font-bold text-gray-900">{{ profileCompletion }}%</span>
                                    <span
                                        :class="[
                                            'px-2 py-1 rounded-full text-xs font-semibold',
                                            verificationBadge.bg,
                                            verificationBadge.text
                                        ]"
                                    >
                                        {{ verificationBadge.label }}
                                    </span>
                                </div>
                                <div class="w-full bg-gray-200 rounded-full h-3">
                                    <div
                                        class="bg-gradient-to-r from-blue-600 to-purple-600 h-3 rounded-full transition-all duration-500"
                                        :style="{ width: `${profileCompletion}%` }"
                                    ></div>
                                </div>
                            </div>
                            <div class="space-y-3 text-sm">
                                <div class="flex items-center text-gray-700">
                                    <svg
                                        :class="[
                                            'w-5 h-5 mr-2',
                                            profile?.professional_title ? 'text-green-500' : 'text-gray-300'
                                        ]"
                                        fill="currentColor"
                                        viewBox="0 0 20 20"
                                    >
                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                                    </svg>
                                    Professional title
                                </div>
                                <div class="flex items-center text-gray-700">
                                    <svg
                                        :class="[
                                            'w-5 h-5 mr-2',
                                            profile?.profile_image ? 'text-green-500' : 'text-gray-300'
                                        ]"
                                        fill="currentColor"
                                        viewBox="0 0 20 20"
                                    >
                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                                    </svg>
                                    Profile image
                                </div>
                                <div class="flex items-center text-gray-700">
                                    <svg
                                        :class="[
                                            'w-5 h-5 mr-2',
                                            profile?.skills?.length >= 1 ? 'text-green-500' : 'text-gray-300'
                                        ]"
                                        fill="currentColor"
                                        viewBox="0 0 20 20"
                                    >
                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                                    </svg>
                                    At least 1 skills
                                </div>
                                <div class="flex items-center text-gray-700">
                                    <svg
                                        :class="[
                                            'w-5 h-5 mr-2',
                                            profile?.description ? 'text-green-500' : 'text-gray-300'
                                        ]"
                                        fill="currentColor"
                                        viewBox="0 0 20 20"
                                    >
                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                                    </svg>
                                    Profile description
                                </div>
                                <div class="flex items-center text-gray-700">
                                    <svg
                                        :class="[
                                            'w-5 h-5 mr-2',
                                            profile?.verification_status === 'verified' ? 'text-green-500' : 'text-gray-300'
                                        ]"
                                        fill="currentColor"
                                        viewBox="0 0 20 20"
                                    >
                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                                    </svg>
                                    Account verified
                                </div>
                            </div>
                            <Link
                                v-if="profileCompletion < 100"
                                href="/freelancer/profile"
                                class="mt-4 block w-full text-center px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition font-semibold"
                            >
                                Complete Profile
                            </Link>
                        </div>

                        <!-- Help & Resources -->
                        <div class="bg-gradient-to-br from-blue-500 to-purple-600 rounded-xl shadow-sm p-6 text-white">
                            <h3 class="text-lg font-bold mb-3">Need Help? 🤝</h3>
                            <p class="text-blue-100 text-sm mb-4">
                                Check out our resources to help you succeed on Look.Tech
                            </p>
                            <div class="space-y-2">
                                <Link
                                    href="/freelancer-guide"
                                    class="block px-4 py-2 bg-white/20 hover:bg-white/30 rounded-lg transition text-sm font-medium backdrop-blur-sm"
                                >
                                    📚 Freelancer Guide
                                </Link>
                                <Link
                                    href="/become-freelancer"
                                    class="block px-4 py-2 bg-white/20 hover:bg-white/30 rounded-lg transition text-sm font-medium backdrop-blur-sm"
                                >
                                    ✨ Success Guide
                                </Link>
                                <Link
                                    href="/contact"
                                    class="block px-4 py-2 bg-white/20 hover:bg-white/30 rounded-lg transition text-sm font-medium backdrop-blur-sm"
                                >
                                    💬 Contact Support
                                </Link>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AppLayout>
</template>
