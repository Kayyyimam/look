<script setup>
import { ref, computed } from 'vue'
import { Head, Link, router } from '@inertiajs/vue3'
import AppLayout from '@/Layouts/AppLayout.vue'

const props = defineProps({
    services: Object,
    categories: Array,
    filters: Object,
})

const searchQuery = ref(props.filters.search || '')
const selectedCategory = ref(props.filters.category || '')
const minPrice = ref(props.filters.min_price || '')
const maxPrice = ref(props.filters.max_price || '')
const sortBy = ref(props.filters.sort || 'latest') // Changed from sort_by to sort

const formatCurrency = (amount) => {
    return new Intl.NumberFormat('en-NG', {
        style: 'currency',
        currency: 'NGN',
        minimumFractionDigits: 0,
    }).format(amount)
}

const applyFilters = () => {
    router.get(route('services.browse'), { // Changed from services.index
        search: searchQuery.value,
        category: selectedCategory.value,
        min_price: minPrice.value,
        max_price: maxPrice.value,
        sort: sortBy.value, // Changed from sort_by
    }, {
        preserveState: true,
        preserveScroll: true,
    })
}

const clearFilters = () => {
    searchQuery.value = ''
    selectedCategory.value = ''
    minPrice.value = ''
    maxPrice.value = ''
    sortBy.value = 'latest'
    applyFilters()
}
</script>

<template>
    <Head title="Browse Services - Look.Tech" />

    <AppLayout>
        <div class="min-h-screen bg-gray-50">

            <div class="bg-gradient-to-br from-blue-600 to-purple-600 py-12">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col md:flex-row items-center justify-between space-y-4 md:space-y-0 md:space-x-6">

                    <div class="text-left flex-1">
                        <h1 class="text-3xl md:text-4xl font-bold text-white">
                            Browse thousands of services from freelancers
                        </h1>
                    </div>


                    <div class="flex-1 max-w-md w-full">
                        <div class="relative">
                            <input
                                v-model="searchQuery"
                                @keypress.enter="applyFilters"
                                type="text"
                                placeholder="Search for services.."
                                class="w-full pl-12 pr-28 py-3 rounded-xl border-0 shadow-2xl text-lg focus:ring-4 focus:ring-blue-300"
                            />
                            <svg class="absolute left-4 top-1/2 -translate-y-1/2 w-6 h-6 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                            </svg>
                            <button
                                @click="applyFilters"
                                class="absolute right-2 top-1/2 -translate-y-1/2 bg-blue-600 text-white px-4 py-2 rounded-lg font-semibold hover:bg-blue-700 transition"
                            >
                                Search
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

                <div class="mb-8">
                    <h2 class="text-lg font-semibold text-gray-900 mb-4">Browse by Category</h2>
                    <div class="flex flex-wrap gap-3">
                        <button
                            @click="selectedCategory = ''; applyFilters()"
                            :class="[
                                'px-4 py-2 rounded-lg font-medium transition',
                                !selectedCategory
                                    ? 'bg-blue-600 text-white shadow-md'
                                    : 'bg-white text-gray-700 hover:bg-gray-100 border border-gray-200'
                            ]"
                        >
                            All Categories
                        </button>
                        <button
                            v-for="category in categories"
                            :key="category.id"
                            @click="selectedCategory = category.id; applyFilters()"
                            :class="[
                                'px-4 py-2 rounded-lg font-medium transition',
                                selectedCategory == category.id
                                    ? 'bg-blue-600 text-white shadow-md'
                                    : 'bg-white text-gray-700 hover:bg-gray-100 border border-gray-200'
                            ]"
                        >
                            {{ category.icon }} {{ category.name }}
                        </button>
                    </div>
                </div>


                <div>
                    <div class="flex items-center justify-between mb-6">
                        <p class="text-gray-600">
                            <span class="font-semibold">{{ services.total }}</span> services found
                        </p>

                        <select
                            v-model="sortBy"
                            @change="applyFilters"
                            class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500"
                        >
                            <option value="latest">Latest</option>
                            <option value="popular">Most Popular</option>
                            <option value="rating">Highest Rated</option>
                            <option value="price_low">Price: Low to High</option>
                            <option value="price_high">Price: High to Low</option>
                        </select>
                    </div>


                    <div v-if="services.data && services.data.length > 0" class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6">
                        <Link
                            v-for="service in services.data"
                            :key="service.id"
                            :href="route('services.show', service.id)"
                            class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden hover:shadow-lg transition group"
                        >
                             <div class="relative h-48 bg-gray-200 overflow-hidden">
                                <img
                                    v-if="service.images && service.images[0]"
                                    :src="`/storage/${service.images[0]}`"
                                    :alt="service.title"
                                    class="w-full h-full object-cover group-hover:scale-105 transition duration-300"
                                />
                                <div v-else class="w-full h-full flex items-center justify-center text-gray-400">
                                    <svg class="w-16 h-16" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                    </svg>
                                </div>
                            </div>


                            <div class="p-4">


                                <div class="flex items-center mb-3">
                                    <div class="w-8 h-8 bg-gradient-to-br from-blue-500 to-purple-500 rounded-full flex items-center justify-center mr-2">
                                        <span class="text-white text-xs font-bold">
                                            {{ service.user.name.charAt(0).toUpperCase() }}
                                        </span>
                                    </div>
                                    <div>
                                        <p class="text-sm font-medium text-gray-900">{{ service.user.name }}</p>
                                        <p class="text-xs text-gray-500">{{ service.category.name }}</p>
                                    </div>
                                </div>

                                <!-- Title -->
                                <h3 class="font-semibold text-gray-900 mb-2 line-clamp-2 group-hover:text-blue-600 transition">
                                    {{ service.title }}
                                </h3>

                                <!-- Rating & Stats -->
                                <div class="flex items-center text-sm text-gray-500 mb-3">
                                    <svg class="w-4 h-4 text-yellow-400 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                                    </svg>
                                    <span class="font-semibold mr-1">{{ service.rating || '0.0' }}</span>
                                    <span>({{ service.total_reviews }})</span>
                                </div>

                                <!-- Price -->
                                <div class="flex items-center justify-between pt-3 border-t border-gray-100">
                                    <div>
                                        <p class="text-xs text-gray-500">Starting at</p>
                                        <p class="text-lg font-bold text-gray-900">{{ formatCurrency(service.price) }}</p>
                                    </div>
                                </div>
                            </div>
                        </Link>
                    </div>

                    <!-- Empty State -->
                    <div v-else class="text-center py-20">
                        <svg class="w-20 h-20 text-gray-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                        <h3 class="text-xl font-bold text-gray-900 mb-2">No services found</h3>
                        <p class="text-gray-600 mb-6">Try adjusting your filters or search query</p>
                        <button
                            @click="clearFilters"
                            class="px-6 py-3 bg-blue-600 text-white rounded-lg font-semibold hover:bg-blue-700 transition"
                        >
                            Clear Filters
                        </button>
                    </div>

                    <!-- Pagination -->
                    <div v-if="services.last_page > 1" class="mt-8 flex justify-center gap-2">
                        <Link
                            v-if="services.prev_page_url"
                            :href="services.prev_page_url"
                            class="px-4 py-2 bg-white text-gray-600 rounded-lg hover:bg-gray-100 transition border border-gray-200"
                        >
                            ← Previous
                        </Link>

                        <span class="px-4 py-2 bg-blue-600 text-white rounded-lg font-medium">
                            Page {{ services.current_page }} of {{ services.last_page }}
                        </span>

                        <Link
                            v-if="services.next_page_url"
                            :href="services.next_page_url"
                            class="px-4 py-2 bg-white text-gray-600 rounded-lg hover:bg-gray-100 transition border border-gray-200"
                        >
                            Next →
                        </Link>
                    </div>
                </div>
            </div>
        </div>
    </AppLayout>
</template>
