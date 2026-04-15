<script setup>
import { ref, computed } from 'vue'
import { Head, Link, useForm } from '@inertiajs/vue3'
import AppLayout from '@/Layouts/AppLayout.vue'

const props = defineProps({
    order: Object,
    isClient: Boolean,
    isFreelancer: Boolean,
})

const showDeliverModal = ref(false)
 const showCancelModal = ref(false)

// Delivery form (freelancer)
const deliveryForm = useForm({
    delivery_note: '',
    delivery_files: [],
})



// Cancel form
const cancelForm = useForm({
    reason: '',
})

// Message form
const messageForm = useForm({
    message: '',
    attachments: [],
})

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
        day: 'numeric',
        hour: '2-digit',
        minute: '2-digit'
    })
}

const getStatusColor = (status) => {
    const colors = {
        pending: 'bg-yellow-100 text-yellow-700 border-yellow-200',
        active: 'bg-blue-100 text-blue-700 border-blue-200',
        delivered: 'bg-purple-100 text-purple-700 border-purple-200',
         completed: 'bg-green-100 text-green-700 border-green-200',
        cancelled: 'bg-red-100 text-red-700 border-red-200',
        disputed: 'bg-gray-100 text-gray-700 border-gray-200',
    }
    return colors[status] || colors.pending
}

const getStatusText = (status) => {
    const texts = {
        pending: 'Pending Payment',
        active: 'In Progress',
        delivered: 'Delivered',
         completed: 'Completed',
        cancelled: 'Cancelled',
        disputed: 'Disputed',
    }
    return texts[status] || status
}

// Handle delivery file upload
const handleDeliveryFiles = (event) => {
    deliveryForm.delivery_files = Array.from(event.target.files)
}

// Submit delivery
const submitDelivery = () => {
    deliveryForm.post(route('orders.deliver', props.order.id), {
        forceFormData: true,
        onSuccess: () => {
            showDeliverModal.value = false
            deliveryForm.reset()
        }
    })
}


// Accept order
const acceptOrder = () => {
    if (confirm('Are you sure you want to accept this delivery? Payment will be released to the freelancer.')) {
        useForm({}).post(route('orders.accept', props.order.id))
    }
}

// Cancel order
const cancelOrder = () => {
    cancelForm.post(route('orders.cancel', props.order.id), {
        onSuccess: () => {
            showCancelModal.value = false
            cancelForm.reset()
        }
    })
}

// Days until deadline

</script>

<template>
    <Head :title="`Order #${order.order_number}`" />

    <AppLayout>
        <div class="min-h-screen bg-gray-50 py-8">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <!-- Header -->
                <div class="mb-8">
                    <Link :href="route('orders.index')" class="text-blue-600 hover:text-blue-700 mb-4 inline-flex items-center">
                        <svg class="w-5 h-5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                        </svg>
                        Back to Orders
                    </Link>
                    <div class="flex flex-col md:flex-row md:items-center md:justify-between">
                        <div>
                            <h1 class="text-3xl font-bold text-gray-900">Order #{{ order.order_number }}</h1>
                            <p class="text-gray-600 mt-1">{{ order.service_title }}</p>
                        </div>
                        <div class="mt-4 md:mt-0">
                            <span :class="['inline-block px-4 py-2 rounded-full text-sm font-semibold border-2', getStatusColor(order.status)]">
                                {{ getStatusText(order.status) }}
                            </span>
                        </div>
                    </div>
                </div>

                <!-- Main Content -->
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                    <!-- Left Column -->
                    <div class="lg:col-span-2 space-y-6">
                        <!-- Order Info -->
                        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                            <h2 class="text-xl font-bold text-gray-900 mb-6">Order Details</h2>

                            <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">
                                <div>
                                    <p class="text-sm text-gray-600 mb-1">Amount</p>
                                    <p class="text-lg font-bold text-gray-900">{{ formatCurrency(order.total_amount) }}</p>
                                </div>


                                <div>
                                    <p class="text-sm text-gray-600 mb-1">Status</p>
                                    <p class="text-lg font-bold text-gray-900 capitalize">{{ order.payment_status }}</p>
                                </div>
                            </div>



                            <!-- Requirements -->
                            <div class="mb-6 pb-6 border-b border-gray-200">
                                <h3 class="font-semibold text-gray-900 mb-3">Requirements</h3>
                                <p class="text-gray-700 whitespace-pre-line bg-gray-50 p-4 rounded-lg">{{ order.requirements }}</p>
                            </div>

                            <!-- Attachments from client -->
                            <div v-if="order.attachments && order.attachments.length > 0" class="mb-6 pb-6 border-b border-gray-200">
                                <h3 class="font-semibold text-gray-900 mb-3">Attachments</h3>
                                <div class="grid grid-cols-2 md:grid-cols-4 gap-3">
                                    <a
                                        v-for="(attachment, index) in order.attachments"
                                        :key="index"
                                        :href="`/storage/${attachment}`"
                                        target="_blank"
                                        class="flex items-center p-3 bg-gray-50 rounded-lg hover:bg-gray-100 transition border border-gray-200"
                                    >
                                        <svg class="w-6 h-6 text-gray-400 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                        </svg>
                                        <span class="text-sm text-gray-700 truncate">File {{ index + 1 }}</span>
                                    </a>
                                </div>
                            </div>

                            <!-- Delivery -->
                            <div v-if="order.status === 'delivered' || order.status === 'completed' " class="bg-green-50 border-2 border-green-200 rounded-lg p-6">
                                <div class="flex items-start mb-4">
                                    <svg class="w-6 h-6 text-green-600 mr-3 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                                    </svg>
                                    <div class="flex-1">
                                        <h3 class="font-bold text-green-900 mb-2">Work Delivered</h3>
                                         <p class="text-gray-700 whitespace-pre-line">{{ order.delivery_note }}</p>
                                    </div>
                                </div>

                                <!-- Delivery Files -->
                                <div v-if="order.delivery_files && order.delivery_files.length > 0" class="mt-4 pt-4 border-t border-green-200">
                                    <h4 class="font-semibold text-green-900 mb-3">Delivered Files</h4>
                                    <div class="space-y-2">
                                        <a
                                            v-for="(file, index) in order.delivery_files"
                                            :key="index"
                                            :href="`/storage/${file.path}`"
                                            download
                                            class="flex items-center justify-between p-3 bg-white rounded-lg hover:bg-gray-50 transition border border-green-200"
                                        >
                                            <div class="flex items-center">
                                                <svg class="w-5 h-5 text-green-600 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z" />
                                                </svg>
                                                <div>
                                                    <p class="text-sm font-medium text-gray-900">{{ file.name }}</p>
                                                    <p class="text-xs text-gray-500">{{ (file.size / 1024 / 1024).toFixed(2) }} MB</p>
                                                </div>
                                            </div>
                                            <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                                            </svg>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Activity Timeline -->
                        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                            <h2 class="text-xl font-bold text-gray-900 mb-6">Order Timeline</h2>

                            <div v-if="order.activities && order.activities.length > 0" class="space-y-4">
                                <div
                                    v-for="activity in order.activities"
                                    :key="activity.id"
                                    class="flex items-start"
                                >
                                    <div class="flex-shrink-0 w-10 h-10 bg-blue-100 rounded-full flex items-center justify-center mr-4">
                                        <svg class="w-5 h-5 text-blue-600" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd" />
                                        </svg>
                                    </div>
                                    <div class="flex-1">
                                        <p class="text-sm font-semibold text-gray-900">{{ activity.description }}</p>
                                        <p class="text-xs text-gray-500 mt-1">{{ formatDate(activity.created_at) }}</p>
                                    </div>
                                </div>
                            </div>

                            <div v-else class="text-center py-8 text-gray-500">
                                No activity yet
                            </div>
                        </div>
                    </div>

                    <!-- Right Sidebar -->
                    <div class="lg:col-span-1">
                        <div class="sticky top-4 space-y-6">
                            <!-- Action Buttons -->
                            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                                <h3 class="font-bold text-gray-900 mb-4">Actions</h3>

                                <!-- Freelancer Actions -->
                                <div v-if="isFreelancer" class="space-y-3">
                                    <button
                                        v-if="order.status === 'active'  "
                                        @click="showDeliverModal = true"
                                        class="w-full py-3 bg-gradient-to-r from-green-600 to-blue-600 text-white rounded-lg font-semibold hover:from-green-700 hover:to-blue-700 transition shadow-md"
                                    >
                                        Deliver Work
                                    </button>
                                </div>

                                <!-- Client Actions -->
                                <div v-if="isClient" class="space-y-3">
                                    <button
                                        v-if="order.status === 'delivered'"
                                        @click="acceptOrder"
                                        class="w-full py-3 bg-gradient-to-r from-green-600 to-blue-600 text-white rounded-lg font-semibold hover:from-green-700 hover:to-blue-700 transition shadow-md"
                                    >
                                        Accept & Complete
                                    </button>

                                     

                                    <!-- In Show.vue, add this in the client actions section -->
                                <button
                                    v-if="order.status === 'completed' && !order.review"
                                    @click="$inertia.visit(route('reviews.create', order.id))"
                                    class="w-full py-3 bg-gradient-to-r from-yellow-600 to-orange-600 text-white rounded-lg font-semibold hover:from-yellow-700 hover:to-orange-700 transition shadow-md"
                                >
                                    ⭐ Leave a Review
                                </button>
                                </div>


                                <!-- Cancel Button (both) -->
                                <button
                                    v-if="order.status !== 'completed' && order.status !== 'cancelled'"
                                    @click="showCancelModal = true"
                                    class="w-full py-3 bg-red-100 text-red-700 rounded-lg font-semibold hover:bg-red-200 transition border-2 border-red-300"
                                >
                                    Cancel Order
                                </button>
                            </div>

                            <!-- Other Party Info -->
                            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                                <h3 class="font-bold text-gray-900 mb-4">
                                    {{ isFreelancer ? 'Client' : 'Freelancer' }}
                                </h3>

                                <div class="flex items-center mb-4">
                                    <div class="w-12 h-12 bg-gradient-to-br from-blue-500 to-purple-500 rounded-full flex items-center justify-center mr-3">
                                        <span class="text-white font-bold">
                                            {{ (isFreelancer ? order.client.name : order.freelancer.name).charAt(0).toUpperCase() }}
                                        </span>
                                    </div>
                                    <div>
                                        <p class="font-semibold text-gray-900">
                                            {{ isFreelancer ? order.client.name : order.freelancer.name }}
                                        </p>
                                        <p v-if="!isFreelancer && order.freelancer.freelancer_profile" class="text-sm text-gray-600">
                                            {{ order.freelancer.freelancer_profile.professional_title }}
                                        </p>
                                    </div>
                                </div>

                                <button class="w-full py-2 bg-blue-100 text-blue-700 rounded-lg font-medium hover:bg-blue-200 transition">
                                    Send Message
                                </button>
                            </div>

                            <!-- Service Info -->
                            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                                <h3 class="font-bold text-gray-900 mb-4">Service</h3>
                                <Link :href="route('services.show', order.service.slug)" class="block group">
                                    <div class="aspect-video bg-gray-200 rounded-lg overflow-hidden mb-3">
                                        <img
                                            v-if="order.service.images && order.service.images[0]"
                                            :src="`/storage/${order.service.images[0]}`"
                                            :alt="order.service_title"
                                            class="w-full h-full object-cover group-hover:scale-105 transition duration-300"
                                        />
                                    </div>
                                    <p class="font-semibold text-gray-900 group-hover:text-blue-600 transition line-clamp-2">
                                        {{ order.service_title }}
                                    </p>
                                </Link>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Deliver Work Modal -->
        <div v-if="showDeliverModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 p-4">
            <div class="bg-white rounded-xl max-w-2xl w-full max-h-[90vh] overflow-y-auto p-6">
                <div class="flex items-center justify-between mb-6">
                    <h3 class="text-2xl font-bold text-gray-900">Deliver Work</h3>
                    <button @click="showDeliverModal = false" class="text-gray-400 hover:text-gray-600">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <form @submit.prevent="submitDelivery" class="space-y-6">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            Delivery Note *
                        </label>
                        <textarea
                            v-model="deliveryForm.delivery_note"
                            rows="6"
                            required
                            minlength="20"
                            placeholder="Describe what you've delivered, any notes for the client..."
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                        ></textarea>
                        <p class="text-xs text-gray-500 mt-1">Minimum 20 characters</p>
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            Upload Files
                        </label>
                        <input
                            @change="handleDeliveryFiles"
                            type="file"
                            multiple
                            accept="*/*"
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                        />
                        <p class="text-xs text-gray-500 mt-1">Max 10 files, 50MB each</p>
                    </div>

                    <div class="flex gap-3">
                        <button
                            type="button"
                            @click="showDeliverModal = false"
                            class="flex-1 py-3 bg-gray-100 text-gray-700 rounded-lg font-semibold hover:bg-gray-200 transition"
                        >
                            Cancel
                        </button>
                        <button
                            type="submit"
                            :disabled="deliveryForm.processing"
                            class="flex-1 py-3 bg-gradient-to-r from-green-600 to-blue-600 text-white rounded-lg font-semibold hover:from-green-700 hover:to-blue-700 transition disabled:opacity-50"
                        >
                            {{ deliveryForm.processing ? 'Delivering...' : 'Deliver Work' }}
                        </button>
                    </div>
                </form>
            </div>
        </div>



        <!-- Cancel Order Modal -->
        <div v-if="showCancelModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 p-4">
            <div class="bg-white rounded-xl max-w-2xl w-full p-6">
                <div class="flex items-center justify-between mb-6">
                    <h3 class="text-2xl font-bold text-gray-900">Cancel Order</h3>
                    <button @click="showCancelModal = false" class="text-gray-400 hover:text-gray-600">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <form @submit.prevent="cancelOrder" class="space-y-6">
                    <div class="bg-red-50 border border-red-200 rounded-lg p-4 mb-4">
                        <p class="text-sm text-red-800">
                            <strong>Warning:</strong> Cancelling this order will refund the client and close the order permanently.
                        </p>
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            Reason for Cancellation *
                        </label>
                        <textarea
                            v-model="cancelForm.reason"
                            rows="4"
                            required
                            minlength="10"
                            placeholder="Please explain why you're cancelling this order..."
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                        ></textarea>
                        <p class="text-xs text-gray-500 mt-1">Minimum 10 characters</p>
                    </div>

                    <div class="flex gap-3">
                        <button
                            type="button"
                            @click="showCancelModal = false"
                            class="flex-1 py-3 bg-gray-100 text-gray-700 rounded-lg font-semibold hover:bg-gray-200 transition"
                        >
                            Keep Order
                        </button>
                        <button
                            type="submit"
                            :disabled="cancelForm.processing"
                            class="flex-1 py-3 bg-red-600 text-white rounded-lg font-semibold hover:bg-red-700 transition disabled:opacity-50"
                        >
                            {{ cancelForm.processing ? 'Cancelling...' : 'Cancel Order' }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </AppLayout>
</template>
