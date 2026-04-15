<script setup>
import { Head, Link } from '@inertiajs/vue3'
import AppLayout from '@/Layouts/AppLayout.vue'
import { ref } from 'vue'

const openFaq = ref(null)

const faqs = [
    {
        question: 'How do I get started as a client?',
        answer: 'Simply sign up, browse our verified freelancers, select a service, and place an order. Payment is held securely in escrow until you approve the work.'
    },
    {
        question: 'How does the verification process work?',
        answer: 'Freelancers submit government ID, proof of address, and bank details. Our team reviews all documents within 24-48 hours.'
    },
    {
        question: 'What payment methods are accepted?',
        answer: 'We accept cards, bank transfers, and USSD payments through Paystack, Nigeria\'s leading payment processor.'
    },
    {
        question: 'What is the platform commission?',
        answer: 'Look.Tech charges a 10% commission on all completed orders. This covers payment processing, platform maintenance, and support.'
    },

    {
        question: 'What if I have a dispute with a client/freelancer?',
        answer: 'You can escalate any order to our admin team for mediation. We review all evidence and make fair decisions, including refunds if necessary.'
    },
    {
    question: 'Is there a mobile app for Look.Tech?',
    answer: 'Currently, Look.Tech is fully accessible via any web browser on mobile and desktop. A mobile app is planned for the near future.'
    },
    {
    question: 'How do I track the progress of my project?',
    answer: 'Once an order is placed, you can communicate directly with your freelancer, share files, and monitor milestones through our platform dashboard.'
    }
]
</script>

<template>
    <AppLayout>
        <Head title="Help Center - Look.Tech" />

        <div class="min-h-screen bg-gray-50">
            <!-- Hero -->
             <!-- How Can We Help -->
            <section class="py-10">
                <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center ">
                    <h1 class="text-3xl font-semibold mb-2 text-gray-900 mt-1">How Can We Help?</h1>
                    <p class="text-base text-gray-600">Find answers to common questions</p>
                </div>
            </section>


            <!-- Quick Links -->
            <section class="py-12 bg-white">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <div class="grid md:grid-cols-3 gap-6">
                        <Link href="/contact" class="bg-gray-50 hover:bg-gray-100 rounded-xl p-6 transition-colors">
                            <div class="text-3xl mb-3">💬</div>
                            <h3 class="font-bold text-gray-900 mb-2">Contact Support</h3>
                            <p class="text-sm text-gray-600">Get in touch with our support team</p>
                        </Link>
                        <Link href="/how-it-works" class="bg-gray-50 hover:bg-gray-100 rounded-xl p-6 transition-colors">
                            <div class="text-3xl mb-3">📚</div>
                            <h3 class="font-bold text-gray-900 mb-2">How It Works</h3>
                            <p class="text-sm text-gray-600">Learn how to use Look.Tech</p>
                        </Link>
                        <Link href="/terms" class="bg-gray-50 hover:bg-gray-100 rounded-xl p-6 transition-colors">
                            <div class="text-3xl mb-3">📋</div>
                            <h3 class="font-bold text-gray-900 mb-2">Terms & Policies</h3>
                            <p class="text-sm text-gray-600">Read our terms and privacy policy</p>
                        </Link>
                    </div>
                </div>
            </section>

            <!-- FAQs -->
            <section class="py-16">
                <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
                    <h2 class="text-3xl font-bold text-gray-900 mb-8 text-center">Frequently Asked Questions</h2>
                    <div class="space-y-4">
                        <div
                            v-for="(faq, index) in faqs"
                            :key="index"
                            class="bg-white rounded-xl shadow-md overflow-hidden"
                        >
                            <button
                                @click="openFaq = openFaq === index ? null : index"
                                class="w-full px-6 py-4 text-left flex justify-between items-center hover:bg-gray-50"
                            >
                                <span class="font-semibold text-gray-900">{{ faq.question }}</span>
                                <svg
                                    :class="['w-5 h-5 transition-transform', openFaq === index ? 'rotate-180' : '']"
                                    fill="none"
                                    stroke="currentColor"
                                    viewBox="0 0 24 24"
                                >
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                </svg>
                            </button>
                            <div v-if="openFaq === index" class="px-6 pb-4 text-gray-600">
                                {{ faq.answer }}
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </div>
    </AppLayout>
</template>
