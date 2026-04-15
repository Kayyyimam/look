<script setup>
import { ref, onMounted } from 'vue'
import { Head, Link, router } from '@inertiajs/vue3'
import AppLayout from '@/Layouts/AppLayout.vue'

const props = defineProps({
    order: Object,
})

const isProcessing = ref(false)

const formatCurrency = (amount) => {
    return new Intl.NumberFormat('en-NG', {
        style: 'currency',
        currency: 'NGN',
        minimumFractionDigits: 0,
    }).format(amount)
}

// Initialize Paystack
const initializePayment = () => {
    isProcessing.value = true

     const clientEmail = props.order.client?.email || props.order.client_email || 'client@example.com'

    const handler = PaystackPop.setup({
        key: 'pk_test_27e0b20b95a44d39dbcd9195d0763bec1bbb54d4',  
        email: clientEmail,
        amount: props.order.total_amount * 100, // Amount in kobo (multiply by 100)
        currency: 'NGN',
        ref: props.order.order_number,
        metadata: {
            order_id: props.order.id,
            order_number: props.order.order_number,
            service_title: props.order.service_title,
        },
        callback: function(response) {
            // Payment successful
            verifyPayment(response.reference)
        },
        onClose: function() {
            // User closed payment modal
            isProcessing.value = false
        }
    })

    handler.openIframe()
}

const verifyPayment = (reference) => {
    // Send to backend to verify
    router.post(route('orders.payment.callback'), {
        reference: reference,
        order_id: props.order.id,
    }, {
        onSuccess: () => {
            // Redirect handled by controller
        },
        onError: () => {
            alert('Payment verification failed. Please contact support.')
            isProcessing.value = false
        }
    })
}

// Load Paystack script
onMounted(() => {
    if (!document.getElementById('paystack-js')) {
        const script = document.createElement('script')
        script.id = 'paystack-js'
        script.src = 'https://js.paystack.co/v1/inline.js'
        document.head.appendChild(script)
    }
})
</script>

<template>
    <Head :title="`Payment - Order ${order.order_number}`" />

    <AppLayout>
        <div class="min-h-screen bg-gray-50 py-8">
            <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
                <!-- Header -->
                <div class="text-center mb-8">
                    <div class="inline-flex items-center justify-center w-16 h-16 bg-blue-100 rounded-full mb-4">
                        <svg class="w-8 h-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z" />
                        </svg>
                    </div>
                    <h1 class="text-3xl font-bold text-gray-900 mb-2">Complete Your Payment</h1>
                    <p class="text-gray-600">Order #{{ order.order_number }}</p>
                </div>

                <!-- Main Content -->
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                    <!-- Payment Info -->
                    <div class="lg:col-span-2">
                        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 mb-6">
                            <h2 class="text-xl font-bold text-gray-900 mb-6">Order Details</h2>

                            <!-- Service Info -->
                            <div class="flex gap-4 pb-6 border-b border-gray-200">
                                <div class="w-24 h-24 bg-gray-200 rounded-lg overflow-hidden flex-shrink-0">
                                    <img
                                        v-if="order.service.images && order.service.images[0]"
                                        :src="`/storage/${order.service.images[0]}`"
                                        :alt="order.service_title"
                                        class="w-full h-full object-cover"
                                    />
                                </div>
                                <div class="flex-1">
                                    <h3 class="font-semibold text-gray-900 mb-1">{{ order.service_title }}</h3>
                                    <p class="text-sm text-gray-600 mb-2">by {{ order.freelancer.name }}</p>
                                    <div class="flex items-center text-sm text-gray-500">
                                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                        </svg>

                                    </div>
                                </div>
                            </div>

                            <!-- Requirements Preview -->
                            <div class="pt-6">
                                <h3 class="font-semibold text-gray-700 mb-3">Your Requirements</h3>
                                <p class="text-gray-600 text-sm bg-gray-50 p-4 rounded-lg">
                                    {{ order.requirements }}
                                </p>
                            </div>
                        </div>

                        <!-- Payment Security -->
                        <div class="bg-gradient-to-r from-blue-50 to-purple-50 rounded-xl p-6 border border-blue-100">
                            <div class="flex items-start">
                                <div class="flex-shrink-0">
                                    <svg class="w-6 h-6 text-blue-600" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M2.166 4.999A11.954 11.954 0 0010 1.944 11.954 11.954 0 0017.834 5c.11.65.166 1.32.166 2.001 0 5.225-3.34 9.67-8 11.317C5.34 16.67 2 12.225 2 7c0-.682.057-1.35.166-2.001zm11.541 3.708a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                                    </svg>
                                </div>
                                <div class="ml-4">
                                    <h3 class="text-lg font-semibold text-gray-900 mb-2">Secure Payment</h3>
                                    <ul class="space-y-2 text-sm text-gray-700">
                                        <li class="flex items-center">
                                            <svg class="w-4 h-4 text-green-500 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />
                                            </svg>
                                            Your payment is held in escrow
                                        </li>
                                        <li class="flex items-center">
                                            <svg class="w-4 h-4 text-green-500 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />
                                            </svg>
                                            Released only when you approve the work
                                        </li>
                                        <li class="flex items-center">
                                            <svg class="w-4 h-4 text-green-500 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />
                                            </svg>
                                            Full refund if work is not delivered
                                        </li>
                                        <li class="flex items-center">
                                            <svg class="w-4 h-4 text-green-500 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />
                                            </svg>
                                            256-bit SSL encryption
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Payment Summary Sidebar -->
                    <div class="lg:col-span-1">
                        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 sticky top-4">
                            <h3 class="text-lg font-bold text-gray-900 mb-6">Payment Summary</h3>

                            <!-- Pricing Breakdown -->
                            <div class="space-y-4 mb-6 pb-6 border-b border-gray-200">
                                <div class="flex justify-between text-sm">
                                    <span class="text-gray-600">Service Price</span>
                                    <span class="font-semibold text-gray-900">{{ formatCurrency(order.service_price) }}</span>
                                </div>
                                <div class="flex justify-between text-sm">
                                    <span class="text-gray-600">Platform Fee</span>
                                    <span class="font-semibold text-gray-900">{{ formatCurrency(0) }}</span>
                                </div>
                            </div>

                            <!-- Total -->
                            <div class="flex justify-between items-center mb-6 pb-6 border-b border-gray-200">
                                <span class="text-lg font-bold text-gray-900">Total Amount</span>
                                <span class="text-2xl font-bold text-gray-900">{{ formatCurrency(order.total_amount) }}</span>
                            </div>

                            <!-- Payment Button -->
                            <button
                                @click="initializePayment"
                                :disabled="isProcessing"
                                class="w-full py-4 bg-gradient-to-r from-green-600 to-blue-600 text-white rounded-lg font-bold text-lg hover:from-green-700 hover:to-blue-700 transition-all shadow-lg hover:shadow-xl disabled:opacity-50 disabled:cursor-not-allowed mb-4"
                            >
                                <span v-if="isProcessing">Processing...</span>
                                <span v-else>Pay {{ formatCurrency(order.total_amount) }}</span>
                            </button>

                            <p class="text-xs text-gray-500 text-center">
                                Powered by Paystack - Secure payment gateway
                            </p>

                            <!-- Cancel Order -->
                            <div class="mt-6 pt-6 border-t border-gray-200">
                                <Link
                                    :href="route('orders.show', order.id)"
                                    class="block w-full text-center py-3 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 transition font-medium text-sm"
                                >
                                    Cancel Payment
                                </Link>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Payment Methods -->
                <div class="mt-8 text-center">
                    <p class="text-sm text-gray-600 mb-4">We accept</p>
                    <div class="flex justify-center items-center space-x-6 flex-wrap gap-4">
                        <div class="text-gray-400 font-semibold">VISA</div>
                        <div class="text-gray-400 font-semibold">Mastercard</div>
                        <div class="text-gray-400 font-semibold">Verve</div>
                        <div class="text-gray-400 font-semibold">Bank Transfer</div>
                        <div class="text-gray-400 font-semibold">USSD</div>
                    </div>
                </div>
            </div>
        </div>
    </AppLayout>
</template>
