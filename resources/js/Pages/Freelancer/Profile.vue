<script setup>
import { Link } from '@inertiajs/vue3'
import AppLayout from '@/Layouts/AppLayout.vue'

const props = defineProps({
    freelancer: Object,
    auth: Object,
    errors: Object,
})

const profile = props.freelancer.freelancerProfile || {}



</script>

<template>
  <AppLayout>
    <div class="max-w-7xl mx-auto py-10 px-4 sm:px-6 lg:px-8 space-y-8">

      <!-- Header -->
      <div class="flex flex-col md:flex-row items-center justify-between gap-4">
        <div class="flex items-center gap-4">
         <img
        :src="profile.profile_image ? `/storage/${profile.profile_image}` : '/images/default-avatar-image.jpg'"
        alt="Profile Image"
        class="w-24 h-24 rounded-full object-cover shadow-lg"
        />


          <div>
            <h1 class="text-2xl font-bold text-gray-900">{{ freelancer.name }}</h1>
            <p class="text-gray-500 capitalize">{{ profile.professional_title }}</p>
            <p class="text-gray-400 text-sm">{{ profile.location }}</p>
          </div>
        </div>

        <Link
          href="/freelancer/onboarding"
          class="px-6 py-2 bg-gradient-to-r from-blue-600 to-purple-600 text-white rounded-lg shadow hover:from-blue-700 hover:to-purple-700 transition-all"
        >
          Edit Profile
        </Link>
      </div>

      <!-- About / Description -->
      <section class="bg-white shadow rounded-lg p-6">
        <h2 class="text-xl font-semibold mb-4">About Me</h2>
        <p class="text-gray-700">{{ profile.description || 'No description added yet.' }}</p>
      </section>

      <!-- Skills & Languages -->
      <section class="bg-white shadow rounded-lg p-6 grid grid-cols-1 md:grid-cols-2 gap-4">
        <div>
          <h2 class="text-lg font-semibold mb-2">Skills</h2>
          <div class="flex flex-wrap gap-2">
            <span
              v-for="skill in profile.skills || []"
              :key="skill"
              class="bg-blue-50 text-blue-600 px-3 py-1 rounded-full text-sm"
            >
              {{ skill }}
            </span>
            <span v-if="!(profile.skills && profile.skills.length)">No skills added yet.</span>
          </div>
        </div>

        <div>
          <h2 class="text-lg font-semibold mb-2">Languages</h2>
          <div class="flex flex-wrap gap-2">
            <span
              v-for="lang in profile.languages || []"
              :key="lang"
              class="bg-purple-50 text-purple-600 px-3 py-1 rounded-full text-sm"
            >
              {{ lang }}
            </span>
            <span v-if="!(profile.languages && profile.languages.length)">No languages added yet.</span>
          </div>
        </div>
      </section>

      <!-- Hourly Rate & Experience -->
      <section class="bg-white shadow rounded-lg p-6 grid grid-cols-1 md:grid-cols-2 gap-4">
        <div>
          <h2 class="text-lg font-semibold mb-2">Hourly Rate</h2>
          <p class="text-gray-700">{{ profile.hourly_rate ? `₦${profile.hourly_rate}` : 'Not set' }}</p>
        </div>
        <div>
          <h2 class="text-lg font-semibold mb-2">Education</h2>
          <p class="text-gray-700">{{ profile.education || 'Not added' }}</p>
        </div>
        <div class="md:col-span-2">
          <h2 class="text-lg font-semibold mb-2">Work Experience</h2>
          <p class="text-gray-700">{{ profile.work_experience || 'Not added' }}</p>
        </div>
      </section>

      <!-- Portfolio -->
      <section class="bg-white shadow rounded-lg p-6">
        <h2 class="text-xl font-semibold mb-4">Portfolio</h2>
        <ul class="list-disc pl-5 space-y-1">
          <li v-for="link in profile.portfolio_links || []" :key="link">
            <a :href="link" target="_blank" class="text-blue-600 hover:underline">{{ link }}</a>
          </li>
          <li v-if="!(profile.portfolio_links && profile.portfolio_links.length)">No portfolio links added.</li>
        </ul>
      </section>

      <!-- Verification & Bank Info -->
      <section class="bg-white shadow rounded-lg p-6 grid grid-cols-1 md:grid-cols-2 gap-4">
        <div>
          <h2 class="text-lg font-semibold mb-2">Verification Status</h2>
          <p :class="{
                'text-yellow-500': profile.verification_status === 'pending',
                'text-green-600': profile.verification_status === 'verified',
                'text-red-500': profile.verification_status === 'unverified',
              }">
            {{ profile.verification_status || 'Unverified' }}
          </p>
        </div>

        <div>
          <h2 class="text-lg font-semibold mb-2">Bank Info</h2>
          <p class="text-gray-700">Bank: {{ profile.bank_name || 'Not added' }}</p>
          <p class="text-gray-700">Account Name: {{ profile.account_name || 'Not added' }}</p>
          <p class="text-gray-700">Account Number: {{ profile.account_number || 'Not added' }}</p>
        </div>
      </section>
       <div class="mt-6">
            <Link
        href="/logout"
        method="post"
        class="px-6 py-2 bg-red-600 text-white rounded-lg font-semibold hover:bg-red-700 transition-all"
        >
        Logout
        </Link>

        </div>

    </div>
  </AppLayout>
</template>
