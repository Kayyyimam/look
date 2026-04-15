<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';
import UpdateProfileInformationForm from './Partials/UpdateProfileInformationForm.vue';
import UpdatePasswordForm from './Partials/UpdatePasswordForm.vue';
import DeleteUserForm from './Partials/DeleteUserForm.vue';
import { Head, Link } from '@inertiajs/vue3';

defineProps({
    mustVerifyEmail: Boolean,
    status: String,
});
</script>

<template>
  <Head title="Profile" />

  <AppLayout>
    <template #header>
      <h2 class="text-3xl font-bold text-gray-900">Profile</h2>
    </template>

    <div class="max-w-6xl mx-auto py-12 space-y-8">

      <!-- Personal Info -->
      <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-8">
        <div class="flex justify-between items-center mb-6">
          <h3 class="text-xl font-semibold text-gray-800">Personal Information</h3>
          <Link href="/logout" method="post" class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition">Logout</Link>
        </div>
        <UpdateProfileInformationForm
          :must-verify-email="mustVerifyEmail"
          :status="status"
          class="space-y-4"
        />
      </div>

      <!-- Change Password -->
      <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-8">
        <h3 class="text-xl font-semibold text-gray-800 mb-4">Change Password</h3>
        <UpdatePasswordForm class="space-y-4" />
      </div>

      <!-- Delete Account -->
      <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-8">
        <h3 class="text-xl font-semibold text-gray-800 mb-4">Delete Account</h3>
        <DeleteUserForm class="space-y-4" />
      </div>

    </div>
  </AppLayout>
</template>
