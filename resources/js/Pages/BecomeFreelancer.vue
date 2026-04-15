<script setup>
import { Head, Link } from '@inertiajs/vue3'
import AppLayout from '@/Layouts/AppLayout.vue'
</script>

<template>
    <AppLayout>
        <Head title="Become a Freelancer - Look.Tech" />

        <div class="min-h-screen bg-gray-50">
            <!-- Hero -->
            <section class="bg-gradient-to-r from-purple-600 to-pink-600 text-white py-20">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <div class="grid lg:grid-cols-2 gap-12 items-center">
                        <div>
                            <h1 class="text-5xl font-bold mb-6">Start Earning as a Freelancer</h1>
                            <p class="text-xl text-purple-100 mb-8">
                                Join Nigeria's growing community of verified freelancers and build your career on your own terms.
                            </p>
                            <Link
                                href="/register?type=freelancer"
                                class="inline-block px-8 py-4 bg-white text-purple-600 font-bold rounded-xl hover:bg-gray-100 shadow-lg"
                            >
                                Sign Up Now
                            </Link>
                        </div>
                        <div class="grid grid-cols-2 gap-4">
                            <div class="bg-white/10 backdrop-blur rounded-xl p-6">
                                <div class="text-3xl font-bold mb-2">10%</div>
                                <div class="text-purple-100 text-sm">Platform Fee</div>
                            </div>
                            <div class="bg-white/10 backdrop-blur rounded-xl p-6">
                                <div class="text-3xl font-bold mb-2">24-72h</div>
                                <div class="text-purple-100 text-sm">Verification Time</div>
                            </div>
                           
                        </div>
                    </div>
                </div>
            </section>

            <!-- Benefits -->
            <section class="py-16 bg-white">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <h2 class="text-3xl font-bold text-gray-900 mb-12 text-center">Why Choose Look.Tech?</h2>
                    <div class="grid md:grid-cols-3 gap-8">
                        <div class="text-center">
                            <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4">
                                <svg class="w-8 h-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </div>
                            <h3 class="text-xl font-bold mb-2">Fair Pricing</h3>
                            <p class="text-gray-600">Only 10% commission - keep 90% of what you earn</p>
                        </div>
                        <div class="text-center">
                            <div class="w-16 h-16 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-4">
                                <svg class="w-8 h-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                                </svg>
                            </div>
                            <h3 class="text-xl font-bold mb-2">Secure Payments</h3>
                            <p class="text-gray-600">Get paid on time with our escrow system</p>
                        </div>
                        <div class="text-center">
                            <div class="w-16 h-16 bg-purple-100 rounded-full flex items-center justify-center mx-auto mb-4">
                                <svg class="w-8 h-8 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                                </svg>
                            </div>
                            <h3 class="text-xl font-bold mb-2">Verified Badge</h3>
                            <p class="text-gray-600">Stand out with our verified freelancer badge</p>
                        </div>
                    </div>
                </div>
            </section>

            <!-- CTA -->

        </div>
    </AppLayout>
</template>
