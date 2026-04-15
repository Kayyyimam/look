<script setup>
import { Head, Link, useForm, usePage } from '@inertiajs/vue3'
import { ref, onMounted } from 'vue'

const page = usePage() // gives access to URL and props

const selectedRole = ref('client')
const showPassword = ref(false)

const form = useForm({
    name: '',
    email: '',
    phone: '',
    password: '',
    password_confirmation: '',
    role: 'client',
    terms: false,
})

const selectRole = (role) => {
    selectedRole.value = role
    form.role = role
}

const submit = () => {
    form.post(route('register'), {
        onFinish: () => form.reset('password', 'password_confirmation'),
    })
}

// Automatically set role based on URL query param
onMounted(() => {
    const urlParams = new URLSearchParams(window.location.search)
    const type = urlParams.get('type')
    if (type === 'freelancer' || type === 'client') {
        selectRole(type)
    }
})
</script>


<template>
    <Head title="Create Account - Look.Tech" />

    <div class="min-h-screen bg-gradient-to-br from-blue-50 via-white to-purple-50 flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8">
        <div class="w-full max-w-3xl">
            <!-- Header -->
            <div class="text-center mb-8">
                <Link href="/" class="inline-block mb-4">
                    <h1 class="text-5xl font-bold">
                        <span class="text-gray-900">Look</span><span class="text-blue-600">.Tech</span>
                    </h1>
                </Link>
                <h2 class="text-3xl font-bold text-gray-900 mb-3">Create Your Account</h2>
                <p class="text-gray-600 text-lg">Join Nigeria's leading freelance marketplace</p>
            </div>

            <!-- Registration Card -->
            <div class="bg-white rounded-3xl shadow-2xl p-10 border border-gray-100">
                <!-- Role Selection -->
                <div class="mb-10">
                    <label class="block text-base font-semibold text-gray-700 mb-4">
                        I want to:
                    </label>
                    <div class="grid grid-cols-2 gap-5">
                        <!-- Client Option -->
                        <button
                            type="button"
                            @click="selectRole('client')"
                            :class="[
                                'relative p-8 rounded-2xl border-2 transition-all duration-300 text-left',
                                selectedRole === 'client'
                                    ? 'border-blue-600 bg-blue-50 shadow-lg scale-105'
                                    : 'border-gray-200 hover:border-blue-300 hover:bg-gray-50 hover:scale-102'
                            ]"
                        >
                            <div class="flex items-start justify-between mb-4">
                                <div class="w-14 h-14 rounded-xl bg-blue-100 flex items-center justify-center">
                                    <svg class="w-7 h-7 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                                    </svg>
                                </div>
                                <div
                                    v-if="selectedRole === 'client'"
                                    class="w-7 h-7 bg-blue-600 rounded-full flex items-center justify-center"
                                >
                                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7" />
                                    </svg>
                                </div>
                            </div>
                            <h3 class="font-bold text-lg text-gray-900 mb-2">Find Services</h3>
                            <p class="text-sm text-gray-600">Browse and hire talented Nigerian freelancers</p>
                        </button>

                        <!-- Freelancer Option -->
                        <button
                            type="button"
                            @click="selectRole('freelancer')"
                            :class="[
                                'relative p-8 rounded-2xl border-2 transition-all duration-300 text-left',
                                selectedRole === 'freelancer'
                                    ? 'border-purple-600 bg-purple-50 shadow-lg scale-105'
                                    : 'border-gray-200 hover:border-purple-300 hover:bg-gray-50 hover:scale-102'
                            ]"
                        >
                            <div class="flex items-start justify-between mb-4">
                                <div class="w-14 h-14 rounded-xl bg-purple-100 flex items-center justify-center">
                                    <svg class="w-7 h-7 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                    </svg>
                                </div>
                                <div
                                    v-if="selectedRole === 'freelancer'"
                                    class="w-7 h-7 bg-purple-600 rounded-full flex items-center justify-center"
                                >
                                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7" />
                                    </svg>
                                </div>
                            </div>
                            <h3 class="font-bold text-lg text-gray-900 mb-2">Offer Services</h3>
                            <p class="text-sm text-gray-600">Earn money with your skills and expertise</p>
                        </button>
                    </div>
                </div>

                <!-- Registration Form -->
                <form @submit.prevent="submit" class="space-y-6">
                    <!-- Full Name -->
                    <div>
                        <label for="name" class="block text-sm font-semibold text-gray-700 mb-2">
                            Full Name
                        </label>
                        <input
                            id="name"
                            v-model="form.name"
                            type="text"
                            required
                            autofocus
                            class="w-full px-4 py-3.5 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all text-base"
                            placeholder="Enter your full name"
                        />
                        <p v-if="form.errors.name" class="mt-2 text-sm text-red-600">{{ form.errors.name }}</p>
                    </div>

                    <!-- Email -->
                    <div>
                        <label for="email" class="block text-sm font-semibold text-gray-700 mb-2">
                            Email Address
                        </label>
                        <input
                            id="email"
                            v-model="form.email"
                            type="email"
                            required
                            class="w-full px-4 py-3.5 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all text-base"
                            placeholder="your@email.com"
                        />
                        <p v-if="form.errors.email" class="mt-2 text-sm text-red-600">{{ form.errors.email }}</p>
                    </div>

                    <!-- Phone Number -->
                    <div>
                        <label for="phone" class="block text-sm font-semibold text-gray-700 mb-2">
                            Phone Number
                        </label>
                        <input
                            id="phone"
                            v-model="form.phone"
                            type="tel"
                            class="w-full px-4 py-3.5 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all text-base"
                            placeholder="080XXXXXXXX"
                        />
                        <p v-if="form.errors.phone" class="mt-2 text-sm text-red-600">{{ form.errors.phone }}</p>
                    </div>

                    <!-- Password -->
                    <div>
                        <label for="password" class="block text-sm font-semibold text-gray-700 mb-2">
                            Password
                        </label>
                        <div class="relative">
                            <input
                                id="password"
                                v-model="form.password"
                                :type="showPassword ? 'text' : 'password'"
                                required
                                class="w-full px-4 py-3.5 pr-12 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all text-base"
                                placeholder="Create a strong password"
                            />
                            <button
                                type="button"
                                @click="showPassword = !showPassword"
                                class="absolute right-4 top-1/2 -translate-y-1/2 text-gray-500 hover:text-gray-700"
                            >
                                <svg v-if="!showPassword" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                </svg>
                                <svg v-else class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21" />
                                </svg>
                            </button>
                        </div>
                        <p v-if="form.errors.password" class="mt-2 text-sm text-red-600">{{ form.errors.password }}</p>
                    </div>

                    <!-- Confirm Password -->
                    <div>
                        <label for="password_confirmation" class="block text-sm font-semibold text-gray-700 mb-2">
                            Confirm Password
                        </label>
                        <input
                            id="password_confirmation"
                            v-model="form.password_confirmation"
                            :type="showPassword ? 'text' : 'password'"
                            required
                            class="w-full px-4 py-3.5 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all text-base"
                            placeholder="Re-enter your password"
                        />
                        <p v-if="form.errors.password_confirmation" class="mt-2 text-sm text-red-600">{{ form.errors.password_confirmation }}</p>
                    </div>

                    <!-- Terms & Conditions -->
                    <div class="flex items-start pt-2">
                        <input
                            id="terms"
                            v-model="form.terms"
                            type="checkbox"
                            required
                            class="mt-1 w-5 h-5 text-blue-600 border-gray-300 rounded focus:ring-blue-500"
                        />
                        <label for="terms" class="ml-3 text-sm text-gray-600 leading-relaxed">
                            I agree to the
                            <Link href="/terms" class="text-blue-600 hover:text-blue-700 font-semibold underline">Terms of Service</Link>
                            and
                            <Link href="/privacy" class="text-blue-600 hover:text-blue-700 font-semibold underline">Privacy Policy</Link>
                        </label>
                    </div>
                    <p v-if="form.errors.terms" class="text-sm text-red-600">{{ form.errors.terms }}</p>

                    <!-- Submit Button -->
                    <button
                        type="submit"
                        :disabled="form.processing"
                        :class="[
                            'w-full py-4 rounded-xl font-bold text-white text-lg transition-all duration-300 shadow-lg hover:shadow-xl transform hover:-translate-y-0.5',
                            selectedRole === 'freelancer'
                                ? 'bg-gradient-to-r from-purple-600 to-pink-600 hover:from-purple-700 hover:to-pink-700'
                                : 'bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700',
                            form.processing ? 'opacity-50 cursor-not-allowed' : ''
                        ]"
                    >
                        <span v-if="form.processing">Creating Account...</span>
                        <span v-else>Create Account</span>
                    </button>
                </form>

                <!-- Sign In Link -->
                <div class="mt-8 text-center">
                    <p class="text-gray-600">
                        Already have an account?
                        <Link href="/login" class="text-blue-600 hover:text-blue-700 font-bold">
                            Sign In
                        </Link>
                    </p>
                </div>
            </div>

            <!-- Trust Badges -->
            <div class="mt-8 text-center">
                <div class="flex justify-center items-center space-x-6">
                    <div class="flex items-center space-x-2">
                        <svg class="w-6 h-6 text-green-500" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M2.166 4.999A11.954 11.954 0 0010 1.944 11.954 11.954 0 0017.834 5c.11.65.166 1.32.166 2.001 0 5.225-3.34 9.67-8 11.317C5.34 16.67 2 12.225 2 7c0-.682.057-1.35.166-2.001zm11.541 3.708a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                        </svg>
                        <span class="text-sm font-medium text-gray-600">Secure Platform</span>
                    </div>
                    <div class="flex items-center space-x-2">
                        <svg class="w-6 h-6 text-blue-500" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M6.267 3.455a3.066 3.066 0 001.745-.723 3.066 3.066 0 013.976 0 3.066 3.066 0 001.745.723 3.066 3.066 0 012.812 2.812c.051.643.304 1.254.723 1.745a3.066 3.066 0 010 3.976 3.066 3.066 0 00-.723 1.745 3.066 3.066 0 01-2.812 2.812 3.066 3.066 0 00-1.745.723 3.066 3.066 0 01-3.976 0 3.066 3.066 0 00-1.745-.723 3.066 3.066 0 01-2.812-2.812 3.066 3.066 0 00-.723-1.745 3.066 3.066 0 010-3.976 3.066 3.066 0 00.723-1.745 3.066 3.066 0 012.812-2.812zm7.44 5.252a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                        </svg>
                        <span class="text-sm font-medium text-gray-600">Verified Freelancers</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>
