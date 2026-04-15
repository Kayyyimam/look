<!-- resources/js/Pages/Reviews/Create.vue -->
<script setup>
import { ref } from 'vue'
import { Head, useForm, Link } from '@inertiajs/vue3'
import AppLayout from '@/Layouts/AppLayout.vue'

const props = defineProps({
    order: Object,
})

const form = useForm({
    order_id: props.order.id,
    rating: 0,
    comment: '',
    communication_rating: 0,
    service_quality_rating: 0,
    delivery_time_rating: 0,
    value_for_money_rating: 0,
    would_recommend: true,
})

const hoveredRating = ref(0)
const hoveredDetailRating = ref({
    communication: 0,
    quality: 0,
    delivery: 0,
    value: 0,
})

const setRating = (rating) => {
    form.rating = rating
}

const setDetailRating = (type, rating) => {
    if (type === 'communication') form.communication_rating = rating
    if (type === 'quality') form.service_quality_rating = rating
    if (type === 'delivery') form.delivery_time_rating = rating
    if (type === 'value') form.value_for_money_rating = rating
}

const submit = () => {
    form.post(route('reviews.store'), {
        onSuccess: () => {
            // Redirect handled by controller
        }
    })
}
</script>

<template>
    <Head title="Leave a Review - Look.Tech" />

    <AppLayout>
        <div class="min-h-screen bg-gray-50 py-8">
            <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
                <!-- Header -->
                <div class="mb-6">
                    <Link
                        :href="route('orders.show', order.id)"
                        class="inline-flex items-center text-gray-600 hover:text-gray-900 mb-4"
                    >
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                        </svg>
                        Back to Order
                    </Link>
                    <h1 class="text-3xl font-bold text-gray-900">Leave a Review</h1>
                    <p class="text-gray-600 mt-2">Share your experience with {{ order.freelancer.name }}</p>
                </div>

                <!-- Order Info -->
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 mb-6">
                    <div class="flex items-start gap-4">
                        <div class="w-16 h-16 rounded-full bg-gradient-to-br from-blue-500 to-purple-500 flex items-center justify-center text-white text-xl font-bold flex-shrink-0">
                            {{ order.freelancer.name.charAt(0).toUpperCase() }}
                        </div>
                        <div>
                            <h3 class="font-bold text-gray-900">{{ order.service.title }}</h3>
                            <p class="text-gray-600 text-sm mt-1">Order #{{ order.order_number }}</p>
                            <p class="text-gray-600 text-sm">Freelancer: {{ order.freelancer.name }}</p>
                        </div>
                    </div>
                </div>

                <!-- Review Form -->
                <form @submit.prevent="submit" class="bg-white rounded-xl shadow-sm border border-gray-200 p-8">
                    <!-- Overall Rating -->
                    <div class="mb-8">
                        <label class="block text-lg font-bold text-gray-900 mb-3">
                            Overall Rating <span class="text-red-500">*</span>
                        </label>
                        <div class="flex items-center gap-2">
                            <button
                                v-for="star in 5"
                                :key="star"
                                type="button"
                                @click="setRating(star)"
                                @mouseenter="hoveredRating = star"
                                @mouseleave="hoveredRating = 0"
                                class="focus:outline-none transition-transform hover:scale-110"
                            >
                                <svg
                                    :class="[
                                        'w-12 h-12',
                                        (hoveredRating >= star || form.rating >= star)
                                            ? 'text-yellow-400'
                                            : 'text-gray-300'
                                    ]"
                                    fill="currentColor"
                                    viewBox="0 0 20 20"
                                >
                                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                                </svg>
                            </button>
                            <span v-if="form.rating > 0" class="ml-3 text-lg font-semibold text-gray-700">
                                {{ form.rating }}/5
                            </span>
                        </div>
                        <p v-if="form.errors.rating" class="text-red-500 text-sm mt-2">{{ form.errors.rating }}</p>
                    </div>

                    <!-- Written Review -->
                    <div class="mb-8">
                        <label class="block text-lg font-bold text-gray-900 mb-3">
                            Your Review (Optional)
                        </label>
                        <textarea
                            v-model="form.comment"
                            rows="5"
                            placeholder="Share details of your experience..."
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                        ></textarea>
                        <p class="text-sm text-gray-500 mt-2">{{ form.comment.length }}/1000 characters</p>
                    </div>

                    <!-- Detailed Ratings (Optional) -->
                    <div class="mb-8">
                        <h3 class="text-lg font-bold text-gray-900 mb-4">Detailed Ratings (Optional)</h3>
                        <div class="space-y-4">
                            <!-- Communication -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Communication</label>
                                <div class="flex gap-1">
                                    <button
                                        v-for="star in 5"
                                        :key="star"
                                        type="button"
                                        @click="setDetailRating('communication', star)"
                                        class="focus:outline-none"
                                    >
                                        <svg
                                            :class="[
                                                'w-8 h-8',
                                                form.communication_rating >= star ? 'text-yellow-400' : 'text-gray-300'
                                            ]"
                                            fill="currentColor"
                                            viewBox="0 0 20 20"
                                        >
                                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                                        </svg>
                                    </button>
                                </div>
                            </div>

                            <!-- Service Quality -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Service Quality</label>
                                <div class="flex gap-1">
                                    <button
                                        v-for="star in 5"
                                        :key="star"
                                        type="button"
                                        @click="setDetailRating('quality', star)"
                                        class="focus:outline-none"
                                    >
                                        <svg
                                            :class="[
                                                'w-8 h-8',
                                                form.service_quality_rating >= star ? 'text-yellow-400' : 'text-gray-300'
                                            ]"
                                            fill="currentColor"
                                            viewBox="0 0 20 20"
                                        >
                                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                                        </svg>
                                    </button>
                                </div>
                            </div>

                            <!-- Delivery Time -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Delivery Time</label>
                                <div class="flex gap-1">
                                    <button
                                        v-for="star in 5"
                                        :key="star"
                                        type="button"
                                        @click="setDetailRating('delivery', star)"
                                        class="focus:outline-none"
                                    >
                                        <svg
                                            :class="[
                                                'w-8 h-8',
                                                form.delivery_time_rating >= star ? 'text-yellow-400' : 'text-gray-300'
                                            ]"
                                            fill="currentColor"
                                            viewBox="0 0 20 20"
                                        >
                                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                                        </svg>
                                    </button>
                                </div>
                            </div>

                            <!-- Value for Money -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Value for Money</label>
                                <div class="flex gap-1">
                                    <button
                                        v-for="star in 5"
                                        :key="star"
                                        type="button"
                                        @click="setDetailRating('value', star)"
                                        class="focus:outline-none"
                                    >
                                        <svg
                                            :class="[
                                                'w-8 h-8',
                                                form.value_for_money_rating >= star ? 'text-yellow-400' : 'text-gray-300'
                                            ]"
                                            fill="currentColor"
                                            viewBox="0 0 20 20"
                                        >
                                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                                        </svg>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Recommendation -->
                    <div class="mb-8">
                        <label class="flex items-center">
                            <input
                                v-model="form.would_recommend"
                                type="checkbox"
                                class="w-5 h-5 text-blue-600 border-gray-300 rounded focus:ring-blue-500"
                            />
                            <span class="ml-3 text-gray-700">I would recommend this freelancer</span>
                        </label>
                    </div>

                    <!-- Submit Button -->
                    <div class="flex gap-4">
                        <button
                            type="submit"
                            :disabled="form.processing || form.rating === 0"
                            class="flex-1 px-6 py-3 bg-gradient-to-r from-blue-600 to-purple-600 text-white rounded-lg font-semibold hover:from-blue-700 hover:to-purple-700 transition-all shadow-lg hover:shadow-xl disabled:opacity-50 disabled:cursor-not-allowed"
                        >
                            {{ form.processing ? 'Submitting...' : 'Submit Review' }}
                        </button>
                        <Link
                            :href="route('orders.show', order.id)"
                            class="px-6 py-3 bg-gray-100 text-gray-700 rounded-lg font-semibold hover:bg-gray-200 transition"
                        >
                            Cancel
                        </Link>
                    </div>
                </form>
            </div>
        </div>
    </AppLayout>
</template>
