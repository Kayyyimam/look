<script setup>
import { Head, Link } from '@inertiajs/vue3'
import AppLayout from '@/Layouts/AppLayout.vue'
</script>

<template>
    <AppLayout>
        <Head title="About Us - Look.Tech" />

        <div class="min-h-screen bg-gray-50">
            <!-- Hero Section -->
            <section class="bg-gradient-to-r from-blue-600 to-indigo-700 text-white py-20">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
                    <h1 class="text-5xl font-bold mb-6">About Look<span class="text-blue-200">.Tech</span></h1>
                    <p class="text-xl text-blue-100 max-w-3xl mx-auto leading-relaxed">
                        Nigeria's leading digital services marketplace, connecting talented freelancers with businesses that need their skills.
                    </p>
                </div>
            </section>

            <!-- Mission & Vision -->
            <section class="py-16 bg-white">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <div class="grid md:grid-cols-2 gap-12">
                        <div>
                            <div class="w-16 h-16 bg-blue-100 rounded-2xl flex items-center justify-center mb-6">
                                <svg class="w-8 h-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                                </svg>
                            </div>
                            <h2 class="text-3xl font-bold text-gray-900 mb-4">Our Mission</h2>
                            <p class="text-gray-600 leading-relaxed">
                                To empower Nigerian freelancers and businesses by creating a trusted platform where talent meets opportunity. We're building the future of work in Nigeria, one project at a time.
                            </p>
                        </div>
                        <div>
                            <div class="w-16 h-16 bg-purple-100 rounded-2xl flex items-center justify-center mb-6">
                                <svg class="w-8 h-8 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                </svg>
                            </div>
                            <h2 class="text-3xl font-bold text-gray-900 mb-4">Our Vision</h2>
                            <p class="text-gray-600 leading-relaxed">
                                To become Africa's most trusted freelance marketplace, expanding beyond tech to cover all service sectors - Look.Home, Look.Tutor, and beyond.
                            </p>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Our Story -->
            <section class="py-16 bg-gray-50">
                <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
                    <h2 class="text-3xl font-bold text-gray-900 mb-8 text-center">Our Story</h2>
                    <div class="bg-white rounded-2xl shadow-lg p-8 md:p-12">
                        <p class="text-gray-700 leading-relaxed mb-6">
                            Look.Tech was born from a simple observation: Nigeria has incredible tech talent, but connecting freelancers with clients remained challenging. Payment systems were unreliable, verification was difficult, and trust was hard to establish.
                        </p>
                        <p class="text-gray-700 leading-relaxed mb-6">
                            We built Look.Tech to solve these problems. By implementing secure escrow payments through Paystack, comprehensive freelancer verification, and a transparent review system, we've created a marketplace where both clients and freelancers can thrive.
                        </p>
                        <p class="text-gray-700 leading-relaxed">
                            Today, we're proud to serve Nigeria's growing digital economy, facilitating thousands of successful projects and helping freelancers build sustainable careers.
                        </p>
                    </div>
                </div>
            </section>

            <!-- Core Values -->
            <section class="py-16 bg-white">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <h2 class="text-3xl font-bold text-gray-900 mb-12 text-center">Our Core Values</h2>
                    <div class="grid md:grid-cols-3 gap-8">
                        <div class="text-center">
                            <div class="w-20 h-20 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-6">
                                <svg class="w-10 h-10 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                                </svg>
                            </div>
                            <h3 class="text-xl font-bold text-gray-900 mb-3">Trust & Security</h3>
                            <p class="text-gray-600">
                                We verify every freelancer and secure every payment through escrow, ensuring peace of mind for all parties.
                            </p>
                        </div>
                        <div class="text-center">
                            <div class="w-20 h-20 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-6">
                                <svg class="w-10 h-10 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                                </svg>
                            </div>
                            <h3 class="text-xl font-bold text-gray-900 mb-3">Empowerment</h3>
                            <p class="text-gray-600">
                                We empower freelancers to build sustainable careers and help businesses access world-class talent.
                            </p>
                        </div>
                        <div class="text-center">
                            <div class="w-20 h-20 bg-purple-100 rounded-full flex items-center justify-center mx-auto mb-6">
                                <svg class="w-10 h-10 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.828 14.828a4 4 0 01-5.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </div>
                            <h3 class="text-xl font-bold text-gray-900 mb-3">Excellence</h3>
                            <p class="text-gray-600">
                                We maintain high standards through our verification process and transparent review system.
                            </p>
                        </div>
                    </div>
                </div>
            </section>



            <!-- CTA Section -->
            <section class="py-16 bg-white">
                <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
                    <h2 class="text-3xl font-bold text-gray-900 mb-6">Join Our Growing Community</h2>
                    <p class="text-xl text-gray-600 mb-8">
                        Whether you're a client looking for talent or a freelancer ready to grow your career, Look.Tech is here for you.
                    </p>
                    <div class="flex flex-col sm:flex-row gap-4 justify-center">
                        <Link
                            href="/register?type=client"
                            class="px-8 py-4 bg-blue-600 text-white font-semibold rounded-xl hover:bg-blue-700 transition-all shadow-lg"
                        >
                            Hire Talent
                        </Link>
                        <Link
                            href="/register?type=freelancer"
                            class="px-8 py-4 bg-white border-2 border-blue-600 text-blue-600 font-semibold rounded-xl hover:bg-blue-50 transition-all"
                        >
                            Start Freelancing
                        </Link>
                    </div>
                </div>
            </section>
        </div>
    </AppLayout>
</template>
