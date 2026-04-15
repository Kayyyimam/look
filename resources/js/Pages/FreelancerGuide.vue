<template>
  <AppLayout>
    <!-- Header -->
    <section class="bg-gradient-to-r from-purple-600 to-pink-600 text-white py-20">
      <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h1 class="text-4xl sm:text-5xl font-bold mb-4">Freelancer Guide</h1>
        <p class="text-lg sm:text-xl text-purple-100 max-w-2xl mx-auto">
          Everything you need to know to start offering your services on Look.Tech
        </p>
      </div>
    </section>

    <!-- How to Get Started -->
    <section class="py-16">
      <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h2 class="text-3xl font-bold text-gray-900 mb-8">Getting Started</h2>
        <div class="grid md:grid-cols-3 gap-10">
          <div class="bg-white rounded-2xl shadow-lg p-6 text-center">
            <div class="text-4xl mb-4">📝</div>
            <h3 class="font-bold text-lg mb-2">Sign Up</h3>
            <p class="text-gray-600 text-sm">
              Create your freelancer account and complete your profile with skills and portfolio.
            </p>
          </div>
          <div class="bg-white rounded-2xl shadow-lg p-6 text-center">
            <div class="text-4xl mb-4">💼</div>
            <h3 class="font-bold text-lg mb-2">Offer Services</h3>
            <p class="text-gray-600 text-sm">
              List your services, set your prices, and describe what clients can expect.
            </p>
          </div>
          <div class="bg-white rounded-2xl shadow-lg p-6 text-center">
            <div class="text-4xl mb-4">💰</div>
            <h3 class="font-bold text-lg mb-2">Start Earning</h3>
            <p class="text-gray-600 text-sm">
              Receive orders, complete work, and get paid securely through our platform.
            </p>
          </div>
        </div>
      </div>
    </section>

    <!-- Tips for Success -->
    <section class="py-16 bg-gray-100">
      <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h2 class="text-3xl font-bold text-gray-900 mb-8">Tips for Success</h2>
        <ul class="space-y-4 text-left max-w-3xl mx-auto text-gray-700">
          <li>✅ Complete your profile with a professional photo and portfolio.</li>
          <li>✅ Respond quickly to client messages to increase your rating.</li>
          <li>✅ Deliver high-quality work on time to earn repeat clients.</li>
          <li>✅ Keep your pricing competitive but fair for your expertise.</li>
        </ul>
      </div>
    </section>

    <!-- FAQs -->
    <section class="py-16">
      <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h2 class="text-3xl font-bold text-gray-900 mb-8">Frequently Asked Questions</h2>
        <div v-for="(faq, index) in faqs" :key="index" class="bg-white rounded-xl shadow-lg p-6 mb-4 text-left">
          <h3 class="font-semibold text-lg mb-2">{{ faq.question }}</h3>
          <p class="text-gray-600 text-sm">{{ faq.answer }}</p>
        </div>
      </div>
    </section>

    

  </AppLayout>
</template>

<script setup>
import { Head, Link } from '@inertiajs/vue3'
import AppLayout from '@/Layouts/AppLayout.vue'

const faqs = [
  {
    question: 'How do I get started as a freelancer?',
    answer: 'Sign up, complete your profile with skills and portfolio, and start listing services for clients to hire you.'
  },
  {
    question: 'How do I get paid?',
    answer: 'Payments are securely held in escrow and released to you once the client approves the completed work.'
  },
  {
    question: 'Do I need verification?',
    answer: 'Yes. All freelancers must submit valid ID and bank details to get verified before offering services.'
  },
  {
    question: 'Can I offer multiple services?',
    answer: 'Absolutely! You can create multiple service listings in different categories to reach more clients.'
  },
  {
    question: 'Is there a commission?',
    answer: 'Look.Tech charges a 10% commission on all completed orders to cover platform maintenance and support.'
  },
  {
    question: 'How do I handle disputes?',
    answer: 'If there is an issue, you can escalate the order to our support team. We mediate fairly between freelancer and client.'
  }
]
</script>
