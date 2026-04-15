<script setup>
import { Head, Link, useForm } from '@inertiajs/vue3'
import AppLayout from '@/Layouts/AppLayout.vue'
import { ref } from 'vue'

const props = defineProps({
    profile: Object,
})

const showRejectModal = ref(false)

const rejectForm = useForm({
    reason: '',
})

const approve = () => {
    if (confirm('Are you sure you want to approve this freelancer?')) {
        useForm({}).post(route('admin.verifications.approve', props.profile.id))
    }
}

const reject = () => {
    rejectForm.post(route('admin.verifications.reject', props.profile.id), {
        onSuccess: () => {
            showRejectModal.value = false
            rejectForm.reset()
        }
    })
}
</script>

<template>
    <Head title="Verification Details - Admin" />

    <AppLayout>
        <div class="min-h-screen bg-gray-50 py-8">
            <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
                <!-- Back Button -->
                <Link
                    href="/admin/verifications?status=pending"
                    class="inline-flex items-center text-sm text-gray-600 hover:text-gray-900 mb-6"
                >
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                    </svg>
                    Back to Verifications
                </Link>

                <!-- Header -->
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 mb-6">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center">
                            <div class="w-16 h-16 rounded-full bg-gradient-to-br from-blue-500 to-purple-500 flex items-center justify-center text-white text-2xl font-bold">
                                {{ profile.user?.name?.charAt(0) }}
                            </div>
                            <div class="ml-4">
                                <h1 class="text-2xl font-bold text-gray-900">{{ profile.user?.name }}</h1>
                                <p class="text-gray-600">{{ profile.professional_title }}</p>
                                <p class="text-sm text-gray-500">{{ profile.user?.email }}</p>
                            </div>
                        </div>
                        <div>
                            <span :class="[
                                'px-4 py-2 rounded-full text-sm font-semibold',
                                profile.verification_status === 'verified' ? 'bg-green-100 text-green-800' :
                                profile.verification_status === 'pending' ? 'bg-yellow-100 text-yellow-800' :
                                profile.verification_status === 'rejected' ? 'bg-red-100 text-red-800' :
                                'bg-gray-100 text-gray-800'
                            ]">
                                {{ profile.verification_status }}
                            </span>
                        </div>
                    </div>
                </div>

                <div class="grid lg:grid-cols-3 gap-6">
                    <!-- Profile Information -->
                    <div class="lg:col-span-2 space-y-6">
                        <!-- Basic Info -->
                        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                            <h2 class="text-lg font-bold text-gray-900 mb-4">Profile Information</h2>
                            <dl class="grid grid-cols-2 gap-4">
                                <div>
                                    <dt class="text-sm font-medium text-gray-500">Location</dt>
                                    <dd class="mt-1 text-sm text-gray-900">{{ profile.location || 'Not specified' }}</dd>
                                </div>
                                <div>
                                    <dt class="text-sm font-medium text-gray-500">Hourly Rate</dt>
                                    <dd class="mt-1 text-sm text-gray-900">{{ profile.hourly_rate ? `₦${profile.hourly_rate}` : 'Not specified' }}</dd>
                                </div>
                                <div class="col-span-2">
                                    <dt class="text-sm font-medium text-gray-500">Description</dt>
                                    <dd class="mt-1 text-sm text-gray-900">{{ profile.description || 'Not specified' }}</dd>
                                </div>
                            </dl>
                        </div>

                        <!-- Skills & Languages -->
                        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                            <h2 class="text-lg font-bold text-gray-900 mb-4">Skills & Languages</h2>

                            <div class="mb-4">
                                <dt class="text-sm font-medium text-gray-500 mb-2">Skills</dt>
                                <div class="flex flex-wrap gap-2">
                                    <span
                                        v-for="skill in profile.skills"
                                        :key="skill"
                                        class="px-3 py-1 bg-purple-100 text-purple-700 rounded-full text-sm font-medium"
                                    >
                                        {{ skill }}
                                    </span>
                                </div>
                            </div>

                            <div>
                                <dt class="text-sm font-medium text-gray-500 mb-2">Languages</dt>
                                <div class="flex flex-wrap gap-2">
                                    <span
                                        v-for="lang in profile.languages"
                                        :key="lang"
                                        class="px-3 py-1 bg-blue-100 text-blue-700 rounded-full text-sm font-medium"
                                    >
                                        {{ lang }}
                                    </span>
                                </div>
                            </div>
                        </div>

                        <!-- Bank Details -->
                        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                            <h2 class="text-lg font-bold text-gray-900 mb-4">Bank Details</h2>
                            <dl class="space-y-3">
                                <div>
                                    <dt class="text-sm font-medium text-gray-500">Bank Name</dt>
                                    <dd class="mt-1 text-sm text-gray-900">{{ profile.bank_name || 'Not provided' }}</dd>
                                </div>
                                <div>
                                    <dt class="text-sm font-medium text-gray-500">Account Number</dt>
                                    <dd class="mt-1 text-sm text-gray-900">{{ profile.account_number || 'Not provided' }}</dd>
                                </div>
                                <div>
                                    <dt class="text-sm font-medium text-gray-500">Account Name</dt>
                                    <dd class="mt-1 text-sm text-gray-900">{{ profile.account_name || 'Not provided' }}</dd>
                                </div>
                            </dl>
                        </div>
                    </div>

                    <!-- Documents & Actions -->
                    <div class="space-y-6">
                        <!-- Documents -->
                        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                            <h2 class="text-lg font-bold text-gray-900 mb-4">Verification Documents</h2>

                            <div class="space-y-4">
                                <div>
                                    <p class="text-sm font-medium text-gray-700 mb-2">ID Document</p>
                                    <a
                                        v-if="profile.id_document"
                                        :href="`/storage/${profile.id_document}`"
                                        target="_blank"
                                        class="flex items-center px-4 py-3 bg-blue-50 border border-blue-200 rounded-lg hover:bg-blue-100 transition"
                                    >
                                        <svg class="w-5 h-5 text-blue-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                        </svg>
                                        <span class="text-sm text-blue-700 font-medium">View ID Document</span>
                                    </a>
                                    <p v-else class="text-sm text-gray-500">Not uploaded</p>
                                </div>

                                <div>
                                    <p class="text-sm font-medium text-gray-700 mb-2">Proof of Address</p>
                                    <a
                                        v-if="profile.proof_of_address"
                                        :href="`/storage/${profile.proof_of_address}`"
                                        target="_blank"
                                        class="flex items-center px-4 py-3 bg-blue-50 border border-blue-200 rounded-lg hover:bg-blue-100 transition"
                                    >
                                        <svg class="w-5 h-5 text-blue-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                        </svg>
                                        <span class="text-sm text-blue-700 font-medium">View Proof of Address</span>
                                    </a>
                                    <p v-else class="text-sm text-gray-500">Not uploaded</p>
                                </div>
                            </div>
                        </div>

                        <!-- Actions -->
                        <div v-if="profile.verification_status === 'pending'" class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                            <h2 class="text-lg font-bold text-gray-900 mb-4">Actions</h2>

                            <div class="space-y-3">
                                <button
                                    @click="approve"
                                    class="w-full px-4 py-3 bg-green-600 text-white rounded-lg hover:bg-green-700 transition font-semibold"
                                >
                                    ✓ Approve Verification
                                </button>

                                <button
                                    @click="showRejectModal = true"
                                    class="w-full px-4 py-3 bg-red-600 text-white rounded-lg hover:bg-red-700 transition font-semibold"
                                >
                                    ✗ Reject Verification
                                </button>
                            </div>
                        </div>

                        <!-- Rejection Reason (if rejected) -->
                        <div v-if="profile.verification_status === 'rejected' && profile.rejection_reason" class="bg-red-50 border border-red-200 rounded-xl p-4">
                            <h3 class="text-sm font-semibold text-red-800 mb-2">Rejection Reason</h3>
                            <p class="text-sm text-red-700">{{ profile.rejection_reason }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Reject Modal -->
        <div v-if="showRejectModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 p-4">
            <div class="bg-white rounded-2xl max-w-md w-full p-6">
                <h2 class="text-xl font-bold text-gray-900 mb-4">Reject Verification</h2>
                <p class="text-gray-600 mb-4">Please provide a reason for rejecting this verification request.</p>

                <form @submit.prevent="reject">
                    <textarea
                        v-model="rejectForm.reason"
                        required
                        rows="4"
                        placeholder="Reason for rejection..."
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-transparent mb-4"
                    ></textarea>

                    <div class="flex space-x-3">
                        <button
                            type="button"
                            @click="showRejectModal = false"
                            class="flex-1 px-4 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition font-semibold"
                        >
                            Cancel
                        </button>
                        <button
                            type="submit"
                            :disabled="rejectForm.processing"
                            class="flex-1 px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition font-semibold disabled:opacity-50"
                        >
                            {{ rejectForm.processing ? 'Rejecting...' : 'Reject' }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </AppLayout>
</template>
