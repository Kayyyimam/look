<script setup>
import { Head, Link } from '@inertiajs/vue3'
import AppLayout from '@/Layouts/AppLayout.vue'
</script>

<template>
    <AppLayout>
        <Head title="How It Works - Look.Tech" />

        <div class="min-h-screen bg-gray-50">
            <!-- Hero -->
            <section class="bg-gradient-to-r from-blue-600 to-indigo-700 text-white py-12">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
                    <h1 class="text-4xl font-semibold mb-4">How Look.Tech Works</h1>
                    <p class="text-lg text-blue-100 max-w-3xl mx-auto">
                        A simple, secure, and transparent platform for hiring freelancers
                    </p>
                </div>
            </section>


            <!-- For Clients -->
            <section class="py-16 bg-white">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <h2 class="text-3xl font-bold text-gray-900 mb-12 text-center">For Clients</h2>
                    <div class="grid md:grid-cols-4 gap-8">
                        <div class="text-center">
                            <div class="w-16 h-16 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-4">
                                <span class="text-2xl font-bold text-blue-600">1</span>
                            </div>
                            <h3 class="font-bold text-gray-900 mb-2">Browse Services</h3>
                            <p class="text-gray-600 text-sm">Search for services from verified freelancers</p>
                        </div>
                        <div class="text-center">
                            <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4">
                                <span class="text-2xl font-bold text-green-600">2</span>
                            </div>
                            <h3 class="font-bold text-gray-900 mb-2">Place Order</h3>
                            <p class="text-gray-600 text-sm">Provide requirements and make secure payment</p>
                        </div>
                        <div class="text-center">
                            <div class="w-16 h-16 bg-purple-100 rounded-full flex items-center justify-center mx-auto mb-4">
                                <span class="text-2xl font-bold text-purple-600">3</span>
                            </div>
                            <h3 class="font-bold text-gray-900 mb-2">Receive Work</h3>
                            <p class="text-gray-600 text-sm">Freelancer delivers within agreed timeline</p>
                        </div>
                        <div class="text-center">
                            <div class="w-16 h-16 bg-orange-100 rounded-full flex items-center justify-center mx-auto mb-4">
                                <span class="text-2xl font-bold text-orange-600">4</span>
                            </div>
                            <h3 class="font-bold text-gray-900 mb-2">Accept & Review</h3>
                            <p class="text-gray-600 text-sm">Approve work and leave feedback</p>
                        </div>
                    </div>
                </div>
            </section>

            <!-- For Freelancers -->
            <section class="py-16 bg-gray-50">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <h2 class="text-3xl font-bold text-gray-900 mb-12 text-center">For Freelancers</h2>
                    <div class="grid md:grid-cols-4 gap-8">
                        <div class="text-center">
                            <div class="w-16 h-16 bg-indigo-100 rounded-full flex items-center justify-center mx-auto mb-4">
                                <span class="text-2xl font-bold text-indigo-600">1</span>
                            </div>
                            <h3 class="font-bold text-gray-900 mb-2">Sign Up & Verify</h3>
                            <p class="text-gray-600 text-sm">Complete onboarding and get verified</p>
                        </div>
                        <div class="text-center">
                            <div class="w-16 h-16 bg-pink-100 rounded-full flex items-center justify-center mx-auto mb-4">
                                <span class="text-2xl font-bold text-pink-600">2</span>
                            </div>
                            <h3 class="font-bold text-gray-900 mb-2">Create Services</h3>
                            <p class="text-gray-600 text-sm">List your skills and set your prices</p>
                        </div>
                        <div class="text-center">
                            <div class="w-16 h-16 bg-teal-100 rounded-full flex items-center justify-center mx-auto mb-4">
                                <span class="text-2xl font-bold text-teal-600">3</span>
                            </div>
                            <h3 class="font-bold text-gray-900 mb-2">Get Orders</h3>
                            <p class="text-gray-600 text-sm">Receive orders from clients</p>
                        </div>
                        <div class="text-center">
                            <div class="w-16 h-16 bg-red-100 rounded-full flex items-center justify-center mx-auto mb-4">
                                <span class="text-2xl font-bold text-red-600">4</span>
                            </div>
                            <h3 class="font-bold text-gray-900 mb-2">Deliver & Earn</h3>
                            <p class="text-gray-600 text-sm">Complete work and receive payment</p>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Security Features -->
            <section class="py-16 bg-white">
                <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
                    <h2 class="text-3xl font-bold text-gray-900 mb-8">Your Security is Our Priority</h2>
                    <div class="grid md:grid-cols-3 gap-6">
                    <div class="bg-gray-50 rounded-xl p-8 text-center">
                        <div class="text-4xl mb-4">✅</div>
                        <h3 class="font-bold text-xl mb-2">Verified Freelancers</h3>
                        <p class="text-sm text-gray-600">All freelancers pass our verification process</p>
                    </div>

                    <div class="bg-gray-50 rounded-xl p-8 text-center">
                        <div class="text-4xl mb-4">🏆</div>
                        <h3 class="font-bold text-xl mb-2">Top Quality</h3>
                        <p class="text-sm text-gray-600">Work done by experienced and skilled freelancers</p>
                    </div>

                    <div class="bg-gray-50 rounded-xl p-8 text-center">
                        <div class="text-4xl mb-4">🤝</div>
                        <h3 class="font-bold text-xl mb-2">Trusted Platform</h3>
                        <p class="text-sm text-gray-600">Thousands of happy clients and freelancers</p>
                    </div>
                </div>

                </div>
            </section>

            <!-- CTA -->
            <section class="py-16 bg-gradient-to-r from-blue-600 to-indigo-700 text-white">
                <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
                    <h2 class="text-3xl font-bold mb-6">Ready to Get Started?</h2>
                    <div class="flex flex-col sm:flex-row gap-4 justify-center">
                        <Link href="/register?type=client" class="px-8 py-4 bg-white text-blue-600 font-semibold rounded-xl hover:bg-gray-100">
                            Hire a Freelancer
                        </Link>
                        <Link href="/register?type=freelancer" class="px-8 py-4 bg-blue-800 text-white font-semibold rounded-xl hover:bg-blue-900">
                            Start Freelancing
                        </Link>
                    </div>
                </div>
            </section>
        </div>
    </AppLayout>
</template>
