<script setup>
import { ref } from 'vue'
import { Head, Link, router } from '@inertiajs/vue3'
import AppLayout from '@/Layouts/AppLayout.vue'

const props = defineProps({
    categories: Array,
 })

const searchQuery = ref('')

const handleSearch = () => {
    if (searchQuery.value.trim()) {
        router.get(route('services.browse', { search: searchQuery.value }))
    }
}

const searchByCategory = (categoryId) => {
    router.get(route('services.browse', { category: categoryId }))
}


</script>

<template>
  <Head title="Look.Tech - Find Nigeria's Top Digital Freelancers" />

  <AppLayout>
     <section class="relative bg-gradient-to-br from-blue-50 via-white to-purple-50 pt-20 pb-32 overflow-hidden">
       <div class="absolute top-0 left-0 w-96 h-96 bg-blue-100 rounded-full mix-blend-multiply filter blur-3xl opacity-30 animate-blob"></div>
      <div class="absolute top-0 right-0 w-96 h-96 bg-purple-100 rounded-full mix-blend-multiply filter blur-3xl opacity-30 animate-blob animation-delay-2000"></div>
      <div class="absolute bottom-0 left-1/2 w-96 h-96 bg-pink-100 rounded-full mix-blend-multiply filter blur-3xl opacity-30 animate-blob animation-delay-4000"></div>


      <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
         <div class="text-center mb-12">
          <h1 class="text-5xl md:text-6xl lg:text-7xl font-bold text-gray-900 mb-6 leading-tight">
            Who are you <span class="bg-gradient-to-r from-blue-600 to-purple-600 bg-clip-text text-transparent">looking for?</span>
          </h1>
          <p class="text-xl md:text-2xl text-gray-600 max-w-3xl mx-auto leading-relaxed">
            Connect with Nigeria's top digital freelancers. Get your project done right, every time.
          </p>
        </div>


         <div class="max-w-4xl mx-auto mb-8">
          <form @submit.prevent="handleSearch" class="relative">
            <div class="relative flex items-center bg-white rounded-2xl shadow-2xl border border-gray-200 hover:shadow-3xl transition-shadow duration-300">
              <div class="absolute left-6 pointer-events-none">
                <svg class="w-6 h-6 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                </svg>
              </div>
              <input
                v-model="searchQuery"
                type="text"
                placeholder="Search for a service... (e.g. logo design, web development)"
                class="w-full pl-16 pr-40 py-6 text-lg rounded-2xl border-0 focus:ring-0 focus:outline-none placeholder-gray-400"
              />
              <button
                type="submit"
                class="absolute right-3 bg-gradient-to-r from-blue-600 to-purple-600 text-white px-8 py-4 rounded-xl font-semibold hover:from-blue-700 hover:to-purple-700 transition-all duration-300 shadow-lg hover:shadow-xl transform hover:-translate-y-0.5"
              >
                Search
              </button>
            </div>
          </form>


          <div class="text-center mt-6">
            <span class="text-gray-500 text-sm mr-2">Popular:</span>
            <button
              @click="searchQuery = 'web development'; handleSearch()"
              class="text-blue-600 hover:underline text-sm mx-2"
            >
              Web Development
            </button>
            <button
              @click="searchQuery = 'logo design'; handleSearch()"
              class="text-blue-600 hover:underline text-sm mx-2"
            >
              Logo Design
            </button>
            <button
              @click="searchQuery = 'content writing'; handleSearch()"
              class="text-blue-600 hover:underline text-sm mx-2"
            >
              Content Writing
            </button>
          </div>
        </div>
      </div>
    </section>


     <section class="py-20 bg-gray-50">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
          <h2 class="text-4xl font-bold text-gray-900 mb-4">Explore Services by Category</h2>
          <p class="text-xl text-gray-600">Find the perfect freelancer for your needs.</p>
        </div>

        <div v-if="categories && categories.length > 0" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
          <button
            v-for="category in categories"
            :key="category.id"
            @click="searchByCategory(category.id)"
            class="group bg-white rounded-2xl p-8 shadow-sm hover:shadow-xl transition-all duration-300 border border-gray-100 hover:border-blue-200 transform hover:-translate-y-1 text-left cursor-pointer"
          >
            <div class="flex items-start justify-between mb-4">
              <div class="text-5xl">{{ category.icon }}</div>
              <svg class="w-6 h-6 text-gray-400 group-hover:text-blue-600 transition-colors transform group-hover:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
              </svg>
            </div>
            <h3 class="text-xl font-bold text-gray-900 mb-3 group-hover:text-blue-600 transition-colors">
              {{ category.name }}
            </h3>
            <p v-if="category.description" class="text-sm text-gray-600 mb-3">
              {{ category.description }}
            </p>
            <div class="flex items-center text-sm text-gray-500 mt-4">
              <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
              </svg>
              Browse services
            </div>
          </button>
        </div>

         <div class="text-center mt-12">
          <Link
            :href="route('services.browse')"
            class="inline-flex items-center px-8 py-4 bg-white text-gray-700 rounded-xl font-semibold hover:bg-gray-50 transition-all shadow-md hover:shadow-lg border border-gray-200"
          >
            View All Services
            <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3" />
            </svg>
          </Link>
        </div>
      </div>
    </section>



    <!-- How It Works -->
        <section id="how-it-works" class="py-20 bg-white">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h2 class="text-3xl font-bold text-gray-900 mb-4">Want to see how it works?</h2>
            <p class="text-lg text-gray-600 mb-6">
            Learn the simple process of getting your project done with Look.Tech
            </p>
            <Link
            href="/how-it-works"
            class="inline-block px-6 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition"
            >
            Check out how it works
            </Link>
        </div>
        </section>


    <!-- CTA Section -->
    <section class="py-20 bg-gradient-to-r from-blue-600 to-purple-600">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h2 class="text-4xl font-bold text-white mb-6">Ready to Get Started?</h2>
        <p class="text-xl text-blue-100 mb-10 max-w-2xl mx-auto">
          Join thousands of businesses finding top Nigerian talent for their projects
        </p>
        <div class="flex flex-col sm:flex-row gap-4 justify-center">
          <Link
            href="/register"
            class="inline-block bg-white text-blue-600 px-8 py-4 rounded-xl font-bold text-lg hover:bg-gray-50 transition-all duration-300 shadow-xl hover:shadow-2xl transform hover:-translate-y-1"
          >
            Get Started as Client
          </Link>
          <Link
            href="/register?type=freelancer"
            class="inline-block bg-transparent border-2 border-white text-white px-8 py-4 rounded-xl font-bold text-lg hover:bg-white hover:text-blue-600 transition-all duration-300 shadow-xl transform hover:-translate-y-1"
          >
            Become a Freelancer
          </Link>
        </div>
      </div>
    </section>
  </AppLayout>
</template>

<style scoped>
@keyframes blob {
  0% {
    transform: translate(0px, 0px) scale(1);
  }
  33% {
    transform: translate(30px, -50px) scale(1.1);
  }
  66% {
    transform: translate(-20px, 20px) scale(0.9);
  }
  100% {
    transform: translate(0px, 0px) scale(1);
  }
}

.animate-blob {
  animation: blob 7s infinite;
}

.animation-delay-2000 {
  animation-delay: 2s;
}

.animation-delay-4000 {
  animation-delay: 4s;
}
</style>
