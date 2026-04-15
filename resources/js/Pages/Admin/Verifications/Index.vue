<script setup>
import { Head, Link, router } from '@inertiajs/vue3'
import AppLayout from '@/Layouts/AppLayout.vue'

defineProps({
    verifications: Object,
    counts: Object,
    currentStatus: String,
})

const changeStatus = (status) => {
    router.get(route('admin.verifications.index', { status }))
}
</script>

<template>
    <Head title="Freelancer Verifications - Admin" />

    <AppLayout>
        <div class="min-h-screen bg-gray-50 py-8">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <!-- Header -->
                <div class="mb-8">
                    <h1 class="text-3xl font-bold text-gray-900">Freelancer Verifications</h1>
                    <p class="text-gray-600 mt-1">Review and approve freelancer verification requests</p>
                </div>

                <!-- Status Tabs -->
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 mb-6">
                    <div class="flex border-b border-gray-200">
                        <button
                            @click="changeStatus('all')"
                            :class="[
                                'px-6 py-4 font-semibold transition-colors',
                                currentStatus === 'all'
                                    ? 'text-blue-600 border-b-2 border-blue-600'
                                    : 'text-gray-600 hover:text-gray-900'
                            ]"
                        >
                            All ({{ counts?.all || 0 }})
                        </button>
                        <button
                            @click="changeStatus('pending')"
                            :class="[
                                'px-6 py-4 font-semibold transition-colors',
                                currentStatus === 'pending'
                                    ? 'text-blue-600 border-b-2 border-blue-600'
                                    : 'text-gray-600 hover:text-gray-900'
                            ]"
                        >
                            Pending ({{ counts?.pending || 0 }})
                        </button>
                        <button
                            @click="changeStatus('verified')"
                            :class="[
                                'px-6 py-4 font-semibold transition-colors',
                                currentStatus === 'verified'
                                    ? 'text-blue-600 border-b-2 border-blue-600'
                                    : 'text-gray-600 hover:text-gray-900'
                            ]"
                        >
                            Verified ({{ counts?.verified || 0 }})
                        </button>
                        <button
                            @click="changeStatus('rejected')"
                            :class="[
                                'px-6 py-4 font-semibold transition-colors',
                                currentStatus === 'rejected'
                                    ? 'text-blue-600 border-b-2 border-blue-600'
                                    : 'text-gray-600 hover:text-gray-900'
                            ]"
                        >
                            Rejected ({{ counts?.rejected || 0 }})
                        </button>
                    </div>
                </div>

                <!-- Verifications List -->
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                    <div v-if="verifications.data && verifications.data.length > 0">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Freelancer
                                    </th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Professional Title
                                    </th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Location
                                    </th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Status
                                    </th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Submitted
                                    </th>
                                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Actions
                                    </th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                <tr v-for="verification in verifications.data" :key="verification.id" class="hover:bg-gray-50">
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="flex items-center">
                                            <div class="flex-shrink-0 h-10 w-10 rounded-full bg-gradient-to-br from-blue-500 to-purple-500 flex items-center justify-center text-white font-bold">
                                                {{ verification.user?.name?.charAt(0) }}
                                            </div>
                                            <div class="ml-4">
                                                <div class="text-sm font-medium text-gray-900">{{ verification.user?.name }}</div>
                                                <div class="text-sm text-gray-500">{{ verification.user?.email }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                        {{ verification.professional_title || 'Not specified' }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                        {{ verification.location || 'Not specified' }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span :class="[
                                            'px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded-full',
                                            verification.verification_status === 'verified' ? 'bg-green-100 text-green-800' :
                                            verification.verification_status === 'pending' ? 'bg-yellow-100 text-yellow-800' :
                                            verification.verification_status === 'rejected' ? 'bg-red-100 text-red-800' :
                                            'bg-gray-100 text-gray-800'
                                        ]">
                                            {{ verification.verification_status }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                        {{ new Date(verification.created_at).toLocaleDateString() }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                        <Link
                                            :href="`/admin/verifications/${verification.id}`"
                                            class="text-blue-600 hover:text-blue-900 font-semibold"
                                        >
                                            View Details
                                        </Link>
                                    </td>
                                </tr>
                            </tbody>
                        </table>

                        <!-- Pagination - Fixed to handle null URLs -->
                        <div v-if="verifications.links && verifications.links.length > 3" class="px-6 py-4 border-t border-gray-200">
                            <div class="flex justify-between items-center">
                                <div class="text-sm text-gray-700">
                                    Showing <span class="font-semibold">{{ verifications.from }}</span> to <span class="font-semibold">{{ verifications.to }}</span> of <span class="font-semibold">{{ verifications.total }}</span> results
                                </div>
                                <div class="flex space-x-2">
                                    <template v-for="(link, index) in verifications.links" :key="index">
                                        <!-- Only render Link if URL is not null -->
                                        <Link
                                            v-if="link.url"
                                            :href="link.url"
                                            :class="[
                                                'px-4 py-2 border rounded-lg text-sm font-medium transition-colors',
                                                link.active
                                                    ? 'bg-blue-600 text-white border-blue-600'
                                                    : 'bg-white text-gray-700 border-gray-300 hover:bg-gray-50',
                                                !link.url ? 'cursor-not-allowed opacity-50' : ''
                                            ]"
                                            v-html="link.label"
                                        />
                                        <!-- Show disabled button for null URLs -->
                                        <span
                                            v-else
                                            :class="[
                                                'px-4 py-2 border rounded-lg text-sm font-medium',
                                                'bg-gray-100 text-gray-400 border-gray-200 cursor-not-allowed'
                                            ]"
                                            v-html="link.label"
                                        />
                                    </template>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Empty State -->
                    <div v-else class="text-center py-12">
                        <svg class="w-16 h-16 text-gray-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <p class="text-gray-500 text-lg font-semibold mb-2">No verifications found</p>
                        <p class="text-gray-400 text-sm">
                            {{ currentStatus === 'pending' ? 'No pending verification requests at the moment.' : `No ${currentStatus} verifications.` }}
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </AppLayout>
</template>
