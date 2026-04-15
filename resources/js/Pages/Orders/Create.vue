<script setup>
import { ref } from 'vue'
import { Head, useForm, Link } from '@inertiajs/vue3'
import AppLayout from '@/Layouts/AppLayout.vue'

const props = defineProps({
    service: Object,
})

const form = useForm({
    service_id: props.service.id,
    requirements: '',
    attachments: [],
})

const attachmentPreviews = ref([])

const formatCurrency = (amount) => {
    return new Intl.NumberFormat('en-NG', {
        style: 'currency',
        currency: 'NGN',
        minimumFractionDigits: 0,
    }).format(amount)
}

const handleFileChange = (event) => {
    const files = Array.from(event.target.files)

    if (files.length + form.attachments.length > 5) {
        alert('Maximum 5 files allowed')
        return
    }

    files.forEach(file => {
        if (file.size > 10 * 1024 * 1024) { // 10MB
            alert(`${file.name} is too large. Maximum 10MB per file.`)
            return
        }

        form.attachments.push(file)

        // Create preview for images
        if (file.type.startsWith('image/')) {
            const reader = new FileReader()
            reader.onload = (e) => {
                attachmentPreviews.value.push({
                    name: file.name,
                    url: e.target.result,
                    type: 'image'
                })
            }
            reader.readAsDataURL(file)
        } else {
            attachmentPreviews.value.push({
                name: file.name,
                url: null,
                type: 'file'
            })
        }
    })
}

const removeAttachment = (index) => {
    form.attachments.splice(index, 1)
    attachmentPreviews.value.splice(index, 1)
}

const submitOrder = () => {
    form.post(route('orders.store'), {
        forceFormData: true,
    })
}
</script>

<template>
    <Head title="Place Order - Look.Tech" />

    <AppLayout>
        <div class="min-h-screen bg-gray-50 py-8">
            <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
                <!-- Header -->
                <div class="mb-8">
                    <Link :href="route('services.show', service.slug)" class="text-blue-600 hover:text-blue-700 mb-4 inline-flex items-center">
                        <svg class="w-5 h-5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                        </svg>
                        Back to Service
                    </Link>
                    <h1 class="text-3xl font-bold text-gray-900 mt-2">Place Your Order</h1>
                    <p class="text-gray-600 mt-1">Provide your requirements and complete payment</p>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                    <!-- Main Form -->
                    <div class="lg:col-span-2">
                        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                            <h2 class="text-xl font-bold text-gray-900 mb-6">Order Details</h2>

                            <form @submit.prevent="submitOrder" class="space-y-6">
                                <!-- Requirements -->
                                <div>
                                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                                        Describe Your Requirements *
                                    </label>
                                    <textarea
                                        v-model="form.requirements"
                                        rows="8"
                                        required
                                        minlength="10"
                                        placeholder="Provide detailed information about what you need. Be as specific as possible to help the freelancer deliver exactly what you want..."
                                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                    ></textarea>
                                    <p class="text-xs text-gray-500 mt-1">
                                        {{ form.requirements.length }} characters (minimum 10)
                                    </p>
                                    <p v-if="form.errors.requirements" class="mt-1 text-sm text-red-600">
                                        {{ form.errors.requirements }}
                                    </p>
                                </div>

                                <!-- What the seller needs -->
                                <div v-if="service.requirements && service.requirements.length > 0" class="bg-blue-50 border border-blue-200 rounded-lg p-4">
                                    <h3 class="font-semibold text-blue-900 mb-3 flex items-center">
                                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                        </svg>
                                        The seller needs from you:
                                    </h3>
                                    <ul class="space-y-2">
                                        <li v-for="requirement in service.requirements" :key="requirement" class="flex items-start text-sm text-blue-800">
                                            <svg class="w-5 h-5 mr-2 flex-shrink-0 text-blue-600" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                                            </svg>
                                            {{ requirement }}
                                        </li>
                                    </ul>
                                </div>

                                <!-- Attachments -->
                                <div>
                                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                                        Attachments (Optional)
                                    </label>
                                    <p class="text-sm text-gray-600 mb-3">
                                        Upload any files that will help the freelancer understand your requirements (max 5 files, 10MB each)
                                    </p>

                                    <!-- File Previews -->
                                    <div v-if="attachmentPreviews.length > 0" class="grid grid-cols-2 md:grid-cols-3 gap-4 mb-4">
                                        <div
                                            v-for="(preview, index) in attachmentPreviews"
                                            :key="index"
                                            class="relative group"
                                        >
                                            <div class="aspect-square bg-gray-100 rounded-lg border-2 border-gray-200 overflow-hidden">
                                                <img
                                                    v-if="preview.type === 'image'"
                                                    :src="preview.url"
                                                    :alt="preview.name"
                                                    class="w-full h-full object-cover"
                                                />
                                                <div v-else class="w-full h-full flex flex-col items-center justify-center p-4">
                                                    <svg class="w-12 h-12 text-gray-400 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z" />
                                                    </svg>
                                                    <p class="text-xs text-gray-600 text-center line-clamp-2">{{ preview.name }}</p>
                                                </div>
                                            </div>
                                            <button
                                                type="button"
                                                @click="removeAttachment(index)"
                                                class="absolute top-2 right-2 w-8 h-8 bg-red-600 text-white rounded-full opacity-0 group-hover:opacity-100 transition flex items-center justify-center"
                                            >
                                                ×
                                            </button>
                                        </div>
                                    </div>

                                    <!-- Upload Button -->
                                    <div v-if="form.attachments.length < 5">
                                        <input
                                            @change="handleFileChange"
                                            type="file"
                                            multiple
                                            accept="*/*"
                                            class="hidden"
                                            id="attachment-upload"
                                        />
                                        <label
                                            for="attachment-upload"
                                            class="cursor-pointer flex items-center justify-center w-full px-4 py-8 border-2 border-dashed border-gray-300 rounded-lg hover:border-blue-400 transition"
                                        >
                                            <div class="text-center">
                                                <svg class="w-12 h-12 text-gray-400 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12" />
                                                </svg>
                                                <p class="text-gray-600 font-medium">Click to upload files</p>
                                                <p class="text-xs text-gray-500 mt-1">Any file type, up to 10MB each</p>
                                            </div>
                                        </label>
                                    </div>
                                    <p v-if="form.errors.attachments" class="mt-1 text-sm text-red-600">
                                        {{ form.errors.attachments }}
                                    </p>
                                </div>

                                <!-- Submit Button -->
                                <div class="pt-6 border-t border-gray-200">
                                    <button
                                        type="submit"
                                        :disabled="form.processing"
                                        class="w-full py-4 bg-gradient-to-r from-blue-600 to-purple-600 text-white rounded-lg font-bold text-lg hover:from-blue-700 hover:to-purple-700 transition-all shadow-lg hover:shadow-xl disabled:opacity-50 disabled:cursor-not-allowed"
                                    >
                                        <span v-if="form.processing">Processing...</span>
                                        <span v-else>Continue to Payment</span>
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>

                    <!-- Order Summary Sidebar -->
                    <div class="lg:col-span-1">
                        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 sticky top-4">
                            <h3 class="text-lg font-bold text-gray-900 mb-4">Order Summary</h3>

                            <!-- Service Info -->
                            <div class="mb-6">
                                <div class="flex gap-3 mb-4">
                                    <div class="w-20 h-20 bg-gray-200 rounded-lg overflow-hidden flex-shrink-0">
                                        <img
                                            v-if="service.images && service.images[0]"
                                            :src="`/storage/${service.images[0]}`"
                                            :alt="service.title"
                                            class="w-full h-full object-cover"
                                        />
                                    </div>
                                    <div class="flex-1">
                                        <h4 class="font-semibold text-gray-900 line-clamp-2 text-sm">
                                            {{ service.title }}
                                        </h4>
                                        <p class="text-xs text-gray-600 mt-1">
                                            by {{ service.user.name }}
                                        </p>
                                    </div>
                                </div>
                            </div>

                            <!-- Order Details -->
                            <div class="space-y-4 mb-6 pb-6 border-b border-gray-200">
                                <div class="flex justify-between text-sm">
                                    <span class="text-gray-600">Service Price</span>
                                    <span class="font-semibold text-gray-900">{{ formatCurrency(service.price) }}</span>
                                </div>
                                
                            </div>

                            <!-- Total -->
                            <div class="flex justify-between items-center mb-6">
                                <span class="text-lg font-bold text-gray-900">Total</span>
                                <span class="text-2xl font-bold text-gray-900">{{ formatCurrency(service.price) }}</span>
                            </div>

                            <!-- What's Included -->
                            <div v-if="service.features && service.features.length > 0" class="mb-6">
                                <h4 class="text-sm font-semibold text-gray-700 mb-3">What's Included:</h4>
                                <ul class="space-y-2">
                                    <li
                                        v-for="feature in service.features.slice(0, 5)"
                                        :key="feature"
                                        class="flex items-start text-sm text-gray-600"
                                    >
                                        <svg class="w-4 h-4 text-green-500 mr-2 mt-0.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                                        </svg>
                                        {{ feature }}
                                    </li>
                                </ul>
                            </div>

                            <!-- Security Badges -->
                            <div class="space-y-2 text-xs text-gray-600">
                                <div class="flex items-center">
                                    <svg class="w-4 h-4 text-green-500 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M2.166 4.999A11.954 11.954 0 0010 1.944 11.954 11.954 0 0017.834 5c.11.65.166 1.32.166 2.001 0 5.225-3.34 9.67-8 11.317C5.34 16.67 2 12.225 2 7c0-.682.057-1.35.166-2.001zm11.541 3.708a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                                    </svg>
                                    <span>Secure payment</span>
                                </div>
                                <div class="flex items-center">
                                    <svg class="w-4 h-4 text-green-500 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M2.166 4.999A11.954 11.954 0 0010 1.944 11.954 11.954 0 0017.834 5c.11.65.166 1.32.166 2.001 0 5.225-3.34 9.67-8 11.317C5.34 16.67 2 12.225 2 7c0-.682.057-1.35.166-2.001zm11.541 3.708a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                                    </svg>
                                    <span>Money-back guarantee</span>
                                </div>
                                <div class="flex items-center">
                                    <svg class="w-4 h-4 text-green-500 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M2.166 4.999A11.954 11.954 0 0010 1.944 11.954 11.954 0 0017.834 5c.11.65.166 1.32.166 2.001 0 5.225-3.34 9.67-8 11.317C5.34 16.67 2 12.225 2 7c0-.682.057-1.35.166-2.001zm11.541 3.708a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                                    </svg>
                                    <span>Verified freelancer</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AppLayout>
</template>
