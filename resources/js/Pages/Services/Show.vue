<script setup>
import { ref, computed } from 'vue'
import { Head, Link, router, usePage } from '@inertiajs/vue3'
import AppLayout from '@/Layouts/AppLayout.vue'

const props = defineProps({
    service: Object,
    similarServices: Array,
    reviews: Object,
    ratingBreakdown: Object,
    ratingPercentages: Object,
    detailedRatings: Object,
})

const page = usePage()
const selectedImageIndex = ref(0)

const formatCurrency = (amount) => {
    return new Intl.NumberFormat('en-NG', {
        style: 'currency',
        currency: 'NGN',
        minimumFractionDigits: 0,
    }).format(amount)
}

const currentImage = computed(() => {
    if (props.service.images && props.service.images.length > 0) {
        return `/storage/${props.service.images[selectedImageIndex.value]}`
    }
    return null
})

const freelancer = computed(() => props.service.user)
const profile = computed(() => props.service.user.freelancer_profile)

const isAuthenticated = computed(() => page.props.auth?.user !== null)

const placeOrder = () => {
    if (!isAuthenticated.value) {
        router.visit(route('login'))
        return
    }

     router.visit(route('orders.create', { service: props.service.id }))
}


const contactFreelancer = () => {
    if (!isAuthenticated.value) {
        router.visit(route('login'))
        return
    }

     router.visit(route('messages.show', props.service.user.id))
}

const markReviewHelpful = (reviewId) => {
    if (!isAuthenticated.value) {
        router.visit(route('login'))
        return
    }

    router.post(route('reviews.helpful', reviewId), {}, {
        preserveScroll: true,
        preserveState: true,
    })
}

</script>

<template>
    <Head :title="`${service.title} - Look.Tech`" />

    <AppLayout>
        <div class="min-h-screen bg-gray-50 py-8">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <!-- Breadcrumb -->
                <nav class="flex items-center space-x-2 text-sm text-gray-600 mb-6">
                    <Link :href="route('home')" class="hover:text-blue-600">Home</Link>
                    <span>/</span>
                    <Link :href="route('services.browse')" class="hover:text-blue-600">Services</Link>
                    <span>/</span>
                    <Link :href="route('services.browse', { category: service.category.id })" class="hover:text-blue-600">
                        {{ service.category.name }}
                    </Link>
                    <span>/</span>
                    <span class="text-gray-900 font-medium">{{ service.title }}</span>
                </nav>

                <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                    <!-- Main Content -->
                    <div class="lg:col-span-2 space-y-6">
                        <!-- Service Images -->
                        <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                            <!-- Main Image -->
                            <div class="relative h-96 bg-gray-200">
                                <img
                                    v-if="currentImage"
                                    :src="currentImage"
                                    :alt="service.title"
                                    class="w-full h-full object-cover"
                                />
                                <div v-else class="w-full h-full flex items-center justify-center text-gray-400">
                                    <svg class="w-24 h-24" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                    </svg>
                                </div>

                                <!-- Image Navigation -->
                                <div v-if="service.images && service.images.length > 1" class="absolute bottom-4 left-1/2 -translate-x-1/2 flex gap-2">
                                    <button
                                        v-for="(image, index) in service.images"
                                        :key="index"
                                        @click="selectedImageIndex = index"
                                        :class="[
                                            'w-3 h-3 rounded-full transition',
                                            selectedImageIndex === index ? 'bg-white' : 'bg-white/50 hover:bg-white/75'
                                        ]"
                                    />
                                </div>
                            </div>

                            <!-- Thumbnail Gallery -->
                            <div v-if="service.images && service.images.length > 1" class="p-4 flex gap-2 overflow-x-auto">
                                <button
                                    v-for="(image, index) in service.images"
                                    :key="index"
                                    @click="selectedImageIndex = index"
                                    :class="[
                                        'flex-shrink-0 w-20 h-20 rounded-lg overflow-hidden border-2 transition',
                                        selectedImageIndex === index ? 'border-blue-600' : 'border-gray-200 hover:border-gray-300'
                                    ]"
                                >
                                    <img
                                        :src="`/storage/${image}`"
                                        :alt="`Image ${index + 1}`"
                                        class="w-full h-full object-cover"
                                    />
                                </button>
                            </div>
                        </div>

                        <!-- Service Details -->
                        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                            <div class="flex items-start justify-between mb-4">
                                <div>
                                    <span class="inline-block px-3 py-1 bg-blue-100 text-blue-700 rounded-full text-sm font-medium mb-3">
                                        {{ service.category.icon }} {{ service.category.name }}
                                    </span>
                                    <h1 class="text-3xl font-bold text-gray-900 mb-2">{{ service.title }}</h1>
                                </div>
                            </div>

                            <!-- Stats -->
                            <div class="flex items-center gap-6 pb-6 border-b border-gray-200">
                                <div class="flex items-center">
                                    <svg class="w-5 h-5 text-yellow-400 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                                    </svg>
                                    <span class="font-bold text-gray-900 mr-1">{{ service.rating || '0.0' }}</span>
                                    <span class="text-gray-600">({{ service.total_reviews }} reviews)</span>
                                </div>
                                <div class="text-gray-600">
                                    <span class="font-semibold text-gray-900">{{ service.total_orders }}</span> orders
                                </div>
                                <div class="text-gray-600">
                                    <span class="font-semibold text-gray-900">{{ service.views }}</span> views
                                </div>
                            </div>

                            <!-- Description -->
                            <div class="py-6">
                                <h2 class="text-xl font-bold text-gray-900 mb-4">About This Service</h2>
                                <p class="text-gray-700 leading-relaxed whitespace-pre-line">{{ service.description }}</p>
                            </div>

                            <!-- What's Included -->
                            <div v-if="service.features && service.features.length > 0" class="py-6 border-t border-gray-200">
                                <h2 class="text-xl font-bold text-gray-900 mb-4">What's Included</h2>
                                <ul class="space-y-3">
                                    <li v-for="feature in service.features" :key="feature" class="flex items-start">
                                        <svg class="w-5 h-5 text-green-500 mr-3 mt-0.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                                        </svg>
                                        <span class="text-gray-700">{{ feature }}</span>
                                    </li>
                                </ul>
                            </div>

                            <!-- Requirements -->
                            <div v-if="service.requirements && service.requirements.length > 0" class="py-6 border-t border-gray-200">
                                <h2 class="text-xl font-bold text-gray-900 mb-4">What I Need From You</h2>
                                <ul class="space-y-3">
                                    <li v-for="requirement in service.requirements" :key="requirement" class="flex items-start">
                                        <svg class="w-5 h-5 text-blue-500 mr-3 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                                        </svg>
                                        <span class="text-gray-700">{{ requirement }}</span>
                                    </li>
                                </ul>
                            </div>

                            <!-- Tags -->
                            <div v-if="service.tags && service.tags.length > 0" class="py-6 border-t border-gray-200">
                                <h2 class="text-xl font-bold text-gray-900 mb-4">Tags</h2>
                                <div class="flex flex-wrap gap-2">
                                    <Link
                                        v-for="tag in service.tags"
                                        :key="tag"
                                        :href="route('services.browse', { search: tag })"
                                        class="px-4 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-blue-100 hover:text-blue-700 transition text-sm font-medium"
                                    >
                                        #{{ tag }}
                                    </Link>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- Reviews Section -->
<div v-if="reviews && reviews.data.length > 0" class="py-6 border-t border-gray-200">
    <h2 class="text-xl font-bold text-gray-900 mb-6">Reviews ({{ reviews.total }})</h2>

    <!-- Rating Overview -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-8">
        <!-- Overall Rating -->
        <div class="flex items-start space-x-6">
            <div class="text-center">
                <div class="text-5xl font-bold text-gray-900 mb-2">
                    {{ service.rating || '0.0' }}
                </div>
                <div class="flex items-center justify-center mb-2">
                    <svg v-for="i in 5" :key="i"
                        :class="[
                            'w-5 h-5',
                            i <= Math.round(service.rating) ? 'text-yellow-400' : 'text-gray-300'
                        ]"
                        fill="currentColor"
                        viewBox="0 0 20 20">
                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                    </svg>
                </div>
                <div class="text-sm text-gray-600">{{ reviews.total }} reviews</div>
            </div>

            <!-- Rating Breakdown -->
            <div class="flex-1 space-y-2">
                <div v-for="star in [5, 4, 3, 2, 1]" :key="star" class="flex items-center space-x-3">
                    <div class="flex items-center space-x-1 w-12">
                        <span class="text-sm font-medium text-gray-700">{{ star }}</span>
                        <svg class="w-4 h-4 text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                        </svg>
                    </div>
                    <div class="flex-1 h-2 bg-gray-200 rounded-full overflow-hidden">
                        <div
                            class="h-full bg-yellow-400 transition-all duration-500"
                            :style="{ width: `${ratingPercentages[star]}%` }"
                        ></div>
                    </div>
                    <span class="text-sm text-gray-600 w-12 text-right">{{ ratingPercentages[star] }}%</span>
                </div>
            </div>
        </div>

        <!-- Detailed Ratings -->
        <div v-if="detailedRatings" class="space-y-3">
            <h3 class="text-sm font-semibold text-gray-700 mb-3">Rating Breakdown</h3>

            <div v-if="detailedRatings.communication" class="flex items-center justify-between">
                <span class="text-sm text-gray-700">Communication</span>
                <div class="flex items-center space-x-2">
                    <div class="flex items-center">
                        <svg v-for="i in 5" :key="i"
                            :class="[
                                'w-4 h-4',
                                i <= Math.round(detailedRatings.communication) ? 'text-yellow-400' : 'text-gray-300'
                            ]"
                            fill="currentColor"
                            viewBox="0 0 20 20">
                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                        </svg>
                    </div>
                    <span class="text-sm font-semibold text-gray-900">{{ detailedRatings.communication }}</span>
                </div>
            </div>

            <div v-if="detailedRatings.quality" class="flex items-center justify-between">
                <span class="text-sm text-gray-700">Service Quality</span>
                <div class="flex items-center space-x-2">
                    <div class="flex items-center">
                        <svg v-for="i in 5" :key="i"
                            :class="[
                                'w-4 h-4',
                                i <= Math.round(detailedRatings.quality) ? 'text-yellow-400' : 'text-gray-300'
                            ]"
                            fill="currentColor"
                            viewBox="0 0 20 20">
                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                        </svg>
                    </div>
                    <span class="text-sm font-semibold text-gray-900">{{ detailedRatings.quality }}</span>
                </div>
            </div>



            <div v-if="detailedRatings.value" class="flex items-center justify-between">
                <span class="text-sm text-gray-700">Value for Money</span>
                <div class="flex items-center space-x-2">
                    <div class="flex items-center">
                        <svg v-for="i in 5" :key="i"
                            :class="[
                                'w-4 h-4',
                                i <= Math.round(detailedRatings.value) ? 'text-yellow-400' : 'text-gray-300'
                            ]"
                            fill="currentColor"
                            viewBox="0 0 20 20">
                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                        </svg>
                    </div>
                    <span class="text-sm font-semibold text-gray-900">{{ detailedRatings.value }}</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Individual Reviews -->
    <div class="space-y-6">
        <div v-for="review in reviews.data" :key="review.id" class="border-b border-gray-200 pb-6 last:border-0">
            <!-- Review Header -->
            <div class="flex items-start justify-between mb-3">
                <div class="flex items-center space-x-3">
                    <div class="w-10 h-10 bg-gradient-to-br from-blue-500 to-purple-500 rounded-full flex items-center justify-center">
                        <span class="text-white text-sm font-bold">
                            {{ review.client.name.charAt(0).toUpperCase() }}
                        </span>
                    </div>
                    <div>
                        <div class="font-semibold text-gray-900">{{ review.client.name }}</div>
                        <div class="flex items-center space-x-2 text-sm text-gray-600">
                            <span>{{ new Date(review.created_at).toLocaleDateString('en-US', { year: 'numeric', month: 'long', day: 'numeric' }) }}</span>
                            <span v-if="review.is_verified" class="inline-flex items-center text-green-600">
                                <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                                </svg>
                                Verified Purchase
                            </span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Overall Rating -->
            <div class="flex items-center space-x-2 mb-3">
                <div class="flex items-center">
                    <svg v-for="i in 5" :key="i"
                        :class="[
                            'w-5 h-5',
                            i <= review.rating ? 'text-yellow-400' : 'text-gray-300'
                        ]"
                        fill="currentColor"
                        viewBox="0 0 20 20">
                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                    </svg>
                </div>
                <span class="text-sm font-semibold text-gray-900">{{ review.rating }}.0</span>
            </div>

            <!-- Review Comment -->
            <p v-if="review.comment" class="text-gray-700 mb-4 leading-relaxed">{{ review.comment }}</p>

            <!-- Recommendation Badge -->
            <div v-if="review.would_recommend" class="inline-flex items-center px-3 py-1 bg-green-50 text-green-700 rounded-full text-sm font-medium mb-4">
                <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                </svg>
                Recommends this service
            </div>

            <!-- Freelancer Response -->
            <div v-if="review.freelancer_response" class="mt-4 ml-8 p-4 bg-gray-50 rounded-lg border-l-4 border-blue-500">
                <div class="flex items-center space-x-2 mb-2">
                    <div class="w-8 h-8 bg-gradient-to-br from-blue-500 to-purple-500 rounded-full flex items-center justify-center">
                        <span class="text-white text-xs font-bold">
                            {{ freelancer.name.charAt(0).toUpperCase() }}
                        </span>
                    </div>
                    <div>
                        <div class="font-semibold text-gray-900 text-sm">{{ freelancer.name }}</div>
                        <div class="text-xs text-gray-600">Freelancer Response</div>
                    </div>
                </div>
                <p class="text-gray-700 text-sm leading-relaxed">{{ review.freelancer_response }}</p>
            </div>

            <!-- Helpful Button -->
            <div class="mt-4 flex items-center space-x-4">
                <button
                    @click="markReviewHelpful(review.id)"
                    :disabled="!isAuthenticated"
                    class="flex items-center space-x-2 text-sm text-gray-600 hover:text-blue-600 transition disabled:opacity-50 disabled:cursor-not-allowed"
                >
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 10h4.764a2 2 0 011.789 2.894l-3.5 7A2 2 0 0115.263 21h-4.017c-.163 0-.326-.02-.485-.06L7 20m7-10V5a2 2 0 00-2-2h-.095c-.5 0-.905.405-.905.905 0 .714-.211 1.412-.608 2.006L7 11v9m7-10h-2M7 20H5a2 2 0 01-2-2v-6a2 2 0 012-2h2.5" />
                    </svg>
                    <span>Helpful {{ review.helpful_count > 0 ? `(${review.helpful_count})` : '' }}</span>
                </button>
            </div>
        </div>
    </div>

                    <!-- Pagination -->
                    <div v-if="reviews.last_page > 1" class="mt-8 flex justify-center">
                        <nav class="flex items-center space-x-2">
                            <Link
                                v-for="page in reviews.links"
                                :key="page.label"
                                :href="page.url"
                                :class="[
                                    'px-4 py-2 text-sm font-medium rounded-lg transition',
                                    page.active
                                        ? 'bg-blue-600 text-white'
                                        : page.url
                                            ? 'bg-white text-gray-700 border border-gray-300 hover:bg-gray-50'
                                            : 'bg-gray-100 text-gray-400 cursor-not-allowed'
                                ]"
                                :preserve-scroll="true"
                                v-html="page.label"
                            />
                        </nav>
                    </div>
                </div>

                <!-- No Reviews Message -->
                <div v-else class="py-6 border-t border-gray-200">
                    <div class="text-center py-12 bg-gray-50 rounded-lg">
                        <svg class="w-16 h-16 text-gray-400 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z" />
                        </svg>
                        <h3 class="text-lg font-semibold text-gray-900 mb-2">No reviews yet</h3>
                        <p class="text-gray-600">Be the first to review this service!</p>
                    </div>
                </div>
                    <!-- Sidebar -->
                    <div class="lg:col-span-1">
                        <div class="sticky top-4 space-y-6">
                            <!-- Order Card -->
                            <div class="bg-white rounded-xl shadow-lg border border-gray-200 p-6">
                                <div class="mb-6">
                                    <div class="flex items-baseline mb-2">
                                        <span class="text-4xl font-bold text-gray-900">{{ formatCurrency(service.price) }}</span>
                                    </div>
                                    <p class="text-sm text-gray-600">Starting price</p>
                                </div>


                                <!-- CTA Buttons -->
                                <div class="space-y-3">
                                    <button
                                        @click="placeOrder"
                                        class="w-full py-4 bg-gradient-to-r from-blue-600 to-purple-600 text-white rounded-lg font-bold text-lg hover:from-blue-700 hover:to-purple-700 transition-all shadow-lg hover:shadow-xl transform hover:-translate-y-0.5"
                                    >
                                        Continue ({{ formatCurrency(service.price) }})
                                    </button>
                                    <button
                                        @click="contactFreelancer"
                                        class="w-full py-3 bg-white border-2 border-gray-300 text-gray-700 rounded-lg font-semibold hover:bg-gray-50 transition"
                                    >
                                        Contact Freelancer
                                    </button>
                                </div>

                                <!-- Guarantees -->
                                <div class="mt-6 mb-4 pt-6 border-t border-gray-200 space-y-3 text-sm text-gray-600">

                                    <div class="flex items-center">
                                        <svg class="w-5 h-5 text-green-500 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                                        </svg>
                                        Secure payments
                                    </div>
                                    <div class="flex items-center">
                                        <svg class="w-5 h-5 text-green-500 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                                        </svg>
                                        Verified freelancer
                                    </div>
                                </div>
                            </div>

                            <!-- Freelancer Card -->
                            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                                <h3 class="text-lg font-bold text-gray-900 mb-4">About the Freelancer</h3>

                                <div class="flex items-center mb-4">
                                    <div class="w-16 h-16 bg-gradient-to-br from-blue-500 to-purple-500 rounded-full flex items-center justify-center mr-4">
                                        <img
                                            v-if="freelancer.profile_image"
                                            :src="`/storage/${freelancer.profile_image}`"
                                            :alt="freelancer.name"
                                            class="w-16 h-16 rounded-full object-cover"
                                        />
                                        <span v-else class="text-white text-2xl font-bold">
                                            {{ freelancer.name.charAt(0).toUpperCase() }}
                                        </span>
                                    </div>
                                    <div>
                                        <h4 class="font-bold text-gray-900">{{ freelancer.name }}</h4>
                                        <p class="text-sm text-gray-600">{{ profile.professional_title }}</p>
                                        <div class="flex items-center mt-1">
                                            <svg class="w-4 h-4 text-yellow-400 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                                <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                                            </svg>
                                            <span class="text-sm font-semibold">{{ profile.rating || '0.0' }}</span>
                                        </div>
                                    </div>
                                </div>

                                <p v-if="profile.description" class="text-sm text-gray-700 mb-4 line-clamp-3">
                                    {{ profile.description }}
                                </p>

                                <!-- Stats -->
                                <div class="grid grid-cols-2 gap-4 mb-4">
                                    <div class="text-center p-3 bg-gray-50 rounded-lg">
                                        <div class="text-2xl font-bold text-gray-900">{{ profile.total_orders }}</div>
                                        <div class="text-xs text-gray-600">Orders</div>
                                    </div>
                                    <div class="text-center p-3 bg-gray-50 rounded-lg">
                                        <div class="text-2xl font-bold text-gray-900">{{ profile.total_reviews }}</div>
                                        <div class="text-xs text-gray-600">Reviews</div>
                                    </div>
                                </div>

                                <!-- Skills -->
                                <div v-if="profile.skills && profile.skills.length > 0" class="mb-4">
                                    <h4 class="text-sm font-semibold text-gray-700 mb-2">Skills</h4>
                                    <div class="flex flex-wrap gap-2">
                                        <span
                                            v-for="skill in profile.skills.slice(0, 5)"
                                            :key="skill"
                                            class="text-xs px-2 py-1 bg-blue-100 text-blue-700 rounded"
                                        >
                                            {{ skill }}
                                        </span>
                                    </div>
                                </div>

                                <Link
                                    :href="`/freelancers/${freelancer.id}`"
                                    class="block w-full text-center py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 transition font-medium text-sm"
                                >
                                    View Profile
                                </Link>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Similar Services -->
                <div v-if="similarServices && similarServices.length > 0" class="mt-16">
                    <h2 class="text-2xl font-bold text-gray-900 mb-6">Similar Services</h2>
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                        <Link
                            v-for="similar in similarServices"
                            :key="similar.id"
                            :href="route('services.show', similar.slug)"
                            class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden hover:shadow-lg transition group"
                        >
                            <div class="relative h-40 bg-gray-200">
                                <img
                                    v-if="similar.images && similar.images[0]"
                                    :src="`/storage/${similar.images[0]}`"
                                    :alt="similar.title"
                                    class="w-full h-full object-cover group-hover:scale-105 transition duration-300"
                                />
                            </div>
                            <div class="p-4">
                                <h3 class="font-semibold text-gray-900 line-clamp-2 mb-2 group-hover:text-blue-600 transition">
                                    {{ similar.title }}
                                </h3>
                                <div class="flex items-center justify-between">
                                    <span class="text-sm text-gray-600">
                                        <svg class="w-4 h-4 inline text-yellow-400 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                                        </svg>
                                        {{ similar.rating || '0.0' }}
                                    </span>
                                    <span class="font-bold text-gray-900">{{ formatCurrency(similar.price) }}</span>
                                </div>
                            </div>
                        </Link>
                    </div>
                </div>
            </div>
        </div>
    </AppLayout>
</template>
