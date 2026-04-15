<script setup>
import { ref, computed } from 'vue'
import { Link, usePage, router } from '@inertiajs/vue3'

const showMobileMenu = ref(false)
const page = usePage()

const user = computed(() => page.props.auth?.user)


</script>

<template>
  <nav class="sticky top-0 z-50 bg-white/95 backdrop-blur-md shadow-sm border-b border-gray-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="flex justify-between items-center h-20">
        <!-- Logo -->
        <div class="flex items-center">
          <Link :href="route('home')" class="flex items-center space-x-3 group">
            <div class="relative">
              <img
                src="/images/logo.jpg"
                alt="Look Logo"
                class="w-12 h-12 rounded-full object-cover transform group-hover:scale-105 transition-transform duration-300 shadow-lg"
              />
            </div>

            <div class="hidden sm:block">
              <div class="text-2xl font-bold">
                <span class="text-gray-900">Look</span><span class="bg-gradient-to-r from-blue-600 to-purple-600 bg-clip-text text-transparent">.Tech</span>
              </div>
            </div>
          </Link>
        </div>

        <!-- Desktop Navigation -->
        <div class="hidden lg:flex items-center space-x-1">
          <Link
            :href="route('services.browse')"
            class="px-4 py-2 text-gray-700 hover:text-blue-600 font-medium transition-colors rounded-lg hover:bg-blue-50"
          >
            Browse Services
          </Link>
           <Link
            :href="route('how-it-works')"
            class="px-4 py-2 text-gray-700 hover:text-blue-600 font-medium transition-colors rounded-lg hover:bg-blue-50"
          >
             How it Works
          </Link>



          <div class="h-6 w-px bg-gray-200 mx-2"></div>

          <template v-if="user">
            <!-- Logged In User Menu -->
            <Link
              v-if="user.role === 'freelancer'"
              :href="route('freelancer.dashboard')"
              class="px-4 py-2 text-gray-700 hover:text-blue-600 font-medium transition-colors rounded-lg hover:bg-blue-50"
            >
              Dashboard
            </Link>
            <Link
              v-else-if="user.role === 'client'"
              :href="route('client.dashboard')"
              class="px-4 py-2 text-gray-700 hover:text-blue-600 font-medium transition-colors rounded-lg hover:bg-blue-50"
            >
              Dashboard
            </Link>
            <Link
              v-else-if="user.role === 'admin'"
              :href="route('admin.dashboard')"
              class="px-4 py-2 text-gray-700 hover:text-blue-600 font-medium transition-colors rounded-lg hover:bg-blue-50"
            >
              Admin
            </Link>

            <Link
              :href="route('messages.index')"
              class="relative px-3 py-2 text-gray-700 hover:text-blue-600 transition-colors rounded-lg hover:bg-blue-50"
            >
              <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z" />
              </svg>
            </Link>

            <Link
              :href="user.role === 'freelancer' ? route('freelancer.profile') : route('profile.edit')"
              class="flex items-center space-x-2 px-3 py-2 hover:bg-gray-50 rounded-lg transition-colors ml-2"
            >
              <div class="w-10 h-10 bg-gradient-to-br from-blue-500 to-purple-500 rounded-full flex items-center justify-center shadow-sm">
                <span class="text-white font-bold text-sm">{{ user.name.charAt(0).toUpperCase() }}</span>
              </div>
              <div class="hidden xl:block text-left">
                <div class="text-sm font-semibold text-gray-900">{{ user.name }}</div>
                <div class="text-xs text-gray-500 capitalize">{{ user.role }}</div>
              </div>
            </Link>


          </template>

          <template v-else>
            <!-- Guest Menu -->
            <Link
              :href="route('login')"
              class="px-5 py-2.5 text-gray-700 hover:text-blue-600 font-semibold transition-colors rounded-lg hover:bg-blue-50"
            >
              Sign In
            </Link>
            <Link
              :href="route('register')"
              class="ml-2 px-6 py-2.5 bg-gradient-to-r from-blue-600 to-purple-600 text-white font-semibold rounded-lg hover:from-blue-700 hover:to-purple-700 transition-all duration-300 shadow-md hover:shadow-lg transform hover:-translate-y-0.5"
            >
              Get Started
            </Link>
          </template>
        </div>

        <!-- Mobile menu button -->
        <div class="lg:hidden flex items-center">
          <button
            @click="showMobileMenu = !showMobileMenu"
            class="p-2 text-gray-700 hover:text-blue-600 hover:bg-blue-50 rounded-lg transition-colors"
          >
            <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path v-if="!showMobileMenu" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
              <path v-else stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
            </svg>
          </button>
        </div>
      </div>
    </div>

    <!-- Mobile menu -->
    <div
      v-if="showMobileMenu"
      class="lg:hidden border-t border-gray-100 bg-white"
    >
      <div class="px-4 py-4 space-y-1">
        <Link
          :href="route('services.browse')"
          class="block px-4 py-3 text-gray-700 hover:text-blue-600 hover:bg-blue-50 rounded-lg font-medium transition-colors"
        >
          Browse Services
        </Link>

        <Link
            :href="route('how-it-works')"
            class="px-4 py-2 text-gray-700 hover:text-blue-600 font-medium transition-colors rounded-lg hover:bg-blue-50"
          >
             How it Works
          </Link>
          
        <div class="h-px bg-gray-200 my-2"></div>

        <template v-if="user">
          <Link
            v-if="user.role === 'freelancer'"
            :href="route('freelancer.dashboard')"
            class="block px-4 py-3 text-gray-700 hover:text-blue-600 hover:bg-blue-50 rounded-lg font-medium transition-colors"
          >
            Dashboard
          </Link>
          <Link
            v-else-if="user.role === 'client'"
            :href="route('client.dashboard')"
            class="block px-4 py-3 text-gray-700 hover:text-blue-600 hover:bg-blue-50 rounded-lg font-medium transition-colors"
          >
            Dashboard
          </Link>
          <Link
            v-else-if="user.role === 'admin'"
            :href="route('admin.dashboard')"
            class="block px-4 py-3 text-gray-700 hover:text-blue-600 hover:bg-blue-50 rounded-lg font-medium transition-colors"
          >
            Admin
          </Link>

          <Link
            :href="route('messages.index')"
            class="block px-4 py-3 text-gray-700 hover:text-blue-600 hover:bg-blue-50 rounded-lg font-medium transition-colors"
          >
            Messages
          </Link>

          <Link
            :href="user.role === 'freelancer' ? route('freelancer.profile') : route('profile.edit')"
            class="block px-4 py-3 text-gray-700 hover:text-blue-600 hover:bg-blue-50 rounded-lg font-medium transition-colors"
          >
            Profile
          </Link>

        </template>

        <template v-else>
          <Link
            :href="route('login')"
            class="block px-4 py-3 text-gray-700 hover:text-blue-600 hover:bg-blue-50 rounded-lg font-medium transition-colors"
          >
            Sign In
          </Link>
          <Link
            :href="route('register')"
            class="block px-4 py-3 bg-gradient-to-r from-blue-600 to-purple-600 text-white text-center rounded-lg font-semibold shadow-md"
          >
            Get Started
          </Link>
        </template>
      </div>
    </div>
  </nav>
</template>
