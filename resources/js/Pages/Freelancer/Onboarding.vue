<script setup>
import { ref, computed } from 'vue'
import { Head, useForm, router } from '@inertiajs/vue3'
import AppLayout from '@/Layouts/AppLayout.vue'

const props = defineProps({
    profile: Object,
    user: Object,
    categories: Array,
})

const currentStep = ref(1)
const totalSteps = 4

// Form for Step 1: Basic Info
const basicInfoForm = useForm({
    professional_title: props.profile?.professional_title || '',
    category_id: props.profile?.category_id || '',
    location: props.profile?.location || '',
    description: props.profile?.description || '',
    languages: props.profile?.languages || ['English'],
})

// Form for Step 2: Skills
const skillsForm = useForm({
    skills: props.profile?.skills || [],
     education: props.profile?.education || '',
    work_experience: props.profile?.work_experience || '',
})

// Form for Step 3: Portfolio
const portfolioForm = useForm({
    portfolio_links: props.profile?.portfolio_links || [''],
})

// Form for Step 4: Verification
const verificationForm = useForm({
    id_document: null,
    proof_of_address: null,
    bank_name: props.profile?.bank_name || '',
    account_number: props.profile?.account_number || '',
    account_name: props.profile?.account_name || '',
})

const profileImageForm = useForm({
    profile_image: null,
})

// Available languages
const availableLanguages = ['English', 'Yoruba', 'Igbo', 'Hausa', 'Pidgin', 'French']

// Skill input
const newSkill = ref('')

// Progress percentage
const progressPercentage = computed(() => {
    return (currentStep.value / totalSteps) * 100
})

// Add language
const addLanguage = (lang) => {
    if (!basicInfoForm.languages.includes(lang)) {
        basicInfoForm.languages.push(lang)
    }
}

const removeLanguage = (lang) => {
    basicInfoForm.languages = basicInfoForm.languages.filter(l => l !== lang)
}

// Add skill
const addSkill = () => {
    if (newSkill.value.trim() && !skillsForm.skills.includes(newSkill.value.trim())) {
        skillsForm.skills.push(newSkill.value.trim())
        newSkill.value = ''
    }
}

const removeSkill = (skill) => {
    skillsForm.skills = skillsForm.skills.filter(s => s !== skill)
}

// Add portfolio link
const addPortfolioLink = () => {
    portfolioForm.portfolio_links.push('')
}

const removePortfolioLink = (index) => {
    portfolioForm.portfolio_links.splice(index, 1)
}

// Handle profile image upload
const handleProfileImageChange = (event) => {
    profileImageForm.profile_image = event.target.files[0]
}

const uploadProfileImage = () => {
    profileImageForm.post(route('freelancer.onboarding.upload-image'), {
        forceFormData: true,
        preserveScroll: true,
        onSuccess: () => {
            profileImageForm.reset()
            // Reload both user and profile data
            router.reload({ only: ['user', 'profile'] })
        }
    })
}

// Handle verification document uploads
const handleIdDocumentChange = (event) => {
    verificationForm.id_document = event.target.files[0]
}

const handleProofAddressChange = (event) => {
    verificationForm.proof_of_address = event.target.files[0]
}

// Submit forms
const submitBasicInfo = () => {

      if (!props.profile?.profile_image) {
        basicInfoForm.errors.profile_image = "Please upload your profile image before continuing.";
        return;
    }

    basicInfoForm.post(route('freelancer.onboarding.basic-info'), {
        preserveScroll: true,
        onSuccess: () => {
            currentStep.value = 2
        }
    })
}

const submitSkills = () => {
    skillsForm.post(route('freelancer.onboarding.skills'), {
        preserveScroll: true,
        onSuccess: () => {
            currentStep.value = 3
        }
    })
}

const submitPortfolio = () => {
    portfolioForm.post(route('freelancer.onboarding.portfolio'), {
        preserveScroll: true,
        onSuccess: () => {
            currentStep.value = 4
        }
    })
}

const submitVerification = () => {
    verificationForm.post(route('freelancer.onboarding.submit-verification'))
}

const goToStep = (step) => {
    currentStep.value = step
}

const nigeriaStates = [
    "Abia", "Adamawa", "Akwa Ibom", "Anambra", "Bauchi", "Bayelsa", "Benue", "Borno",
    "Cross River", "Delta", "Ebonyi", "Edo", "Ekiti", "Enugu", "FCT", "Gombe", "Imo", "Jigawa",
    "Kaduna", "Kano", "Katsina", "Kebbi", "Kogi", "Kwara", "Lagos", "Nasarawa", "Niger",
    "Ogun", "Ondo", "Osun", "Oyo", "Plateau", "Rivers", "Sokoto", "Taraba", "Yobe", "Zamfara"
]
</script>

<template>
    <Head title="Complete Your Profile - Look.Tech" />

    <AppLayout>
        <div class="min-h-screen bg-gradient-to-br from-blue-50 via-white to-purple-50 py-12">
            <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
                <!-- Header -->
                <div class="text-center mb-8">
                    <h1 class="text-4xl font-bold text-gray-900 mb-3">
                        Welcome to Look<span class="text-blue-600">.Tech</span>! 👋
                    </h1>
                    <p class="text-xl text-gray-600">Let's set up your freelancer profile</p>
                </div>

                <!-- Progress Bar -->
                <div class="mb-8">
                    <div class="flex justify-between items-center mb-4">
                        <div
                            v-for="step in totalSteps"
                            :key="step"
                            class="flex flex-col items-center flex-1"
                        >
                            <button
                                @click="goToStep(step)"
                                :class="[
                                    'w-12 h-12 rounded-full flex items-center justify-center font-bold transition-all',
                                    currentStep >= step
                                        ? 'bg-blue-600 text-white shadow-lg'
                                        : 'bg-gray-200 text-gray-500'
                                ]"
                            >
                                {{ step }}
                            </button>
                            <span class="text-xs mt-2 text-gray-600 font-medium hidden sm:block">
                                {{ step === 1 ? 'Basic Info' : step === 2 ? 'Skills' : step === 3 ? 'Portfolio' : 'Verification' }}
                            </span>
                        </div>
                    </div>
                    <div class="w-full bg-gray-200 rounded-full h-2">
                        <div
                            class="bg-gradient-to-r from-blue-600 to-purple-600 h-2 rounded-full transition-all duration-500"
                            :style="{ width: `${progressPercentage}%` }"
                        ></div>
                    </div>
                </div>

                <!-- Onboarding Card -->
                <div class="bg-white rounded-2xl shadow-xl p-8 border border-gray-100">
                    <!-- Step 1: Basic Information -->
                    <div v-show="currentStep === 1">
                        <h2 class="text-2xl font-bold text-gray-900 mb-6">Basic Information</h2>

                        <form @submit.prevent="submitBasicInfo" class="space-y-6">
                            <!-- Profile Image -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-3">
                                    Profile Picture
                                </label>
                                <div class="flex items-center space-x-6">
                                    <div class="w-24 h-24 rounded-full bg-gradient-to-br from-blue-500 to-purple-500 flex items-center justify-center shadow-lg overflow-hidden">
                                          <img
                                            v-if="profile?.profile_image"
                                            :src="`/storage/${profile.profile_image}`"
                                            class="w-24 h-24 rounded-full object-cover"
                                            alt="Profile"
                                        />
                                        <span v-else class="text-white text-3xl font-bold">
                                            {{ user.name.charAt(0).toUpperCase() }}
                                        </span>
                                    </div>
                                    <div>
                                        <input
                                            type="file"
                                            @change="handleProfileImageChange"
                                            accept="image/jpeg,image/png,image/jpg"
                                            class="hidden"
                                            id="profile-image-input"
                                        />
                                        <label
                                            for="profile-image-input"
                                            class="cursor-pointer inline-block px-4 py-2 bg-blue-100 text-blue-600 rounded-lg hover:bg-blue-200 transition"
                                        >
                                            Choose Image
                                        </label>
                                        <button
                                            v-if="profileImageForm.profile_image"
                                            @click="uploadProfileImage"
                                            type="button"
                                            :disabled="profileImageForm.processing"
                                            class="ml-2 px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition disabled:opacity-50"
                                        >
                                            {{ profileImageForm.processing ? 'Uploading...' : 'Upload' }}
                                        </button>
                                        <p class="text-xs text-gray-500 mt-2">Required. JPG or PNG. Max 2MB.</p>

                                        <!-- Error Messages -->
                                        <p v-if="profileImageForm.errors.profile_image" class="text-xs text-red-600 mt-1">
                                            {{ profileImageForm.errors.profile_image }}
                                        </p>
                                        <p v-if="basicInfoForm.errors.profile_image" class="text-xs text-red-600 mt-1">
                                            {{ basicInfoForm.errors.profile_image }}
                                        </p>

                                        <!-- Success indicator -->
                                        <p v-if="profile?.profile_image" class="text-xs text-green-600 mt-1 flex items-center">
                                            <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                            </svg>
                                            Image uploaded successfully!
                                        </p>
                                    </div>
                                </div>
                            </div>

                            <!-- Professional Title -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    Professional Title *
                                </label>
                                <input
                                    v-model="basicInfoForm.professional_title"
                                    type="text"
                                    required
                                    placeholder="e.g., Full Stack Developer, Graphic Designer"
                                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                />
                                <p v-if="basicInfoForm.errors.professional_title" class="mt-1 text-sm text-red-600">
                                    {{ basicInfoForm.errors.professional_title }}
                                </p>
                            </div>

                            <!-- Category Selection -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    Primary Category *
                                </label>
                                <select
                                    v-model="basicInfoForm.category_id"
                                    required
                                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent bg-white"
                                >
                                    <option value="">Select your category</option>
                                    <option v-for="category in categories" :key="category.id" :value="category.id">
                                        {{ category.icon }} {{ category.name }}
                                    </option>
                                </select>
                                <p v-if="basicInfoForm.errors.category_id" class="mt-1 text-sm text-red-600">
                                    {{ basicInfoForm.errors.category_id }}
                                </p>
                            </div>

                            <!-- Location -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    Location *
                                </label>
                                <select
                                    v-model="basicInfoForm.location"
                                    required
                                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent bg-white"
                                >
                                    <option value="">Select your state</option>
                                    <option v-for="state in nigeriaStates" :key="state" :value="state">
                                        {{ state }}
                                    </option>
                                </select>
                                <p v-if="basicInfoForm.errors.location" class="mt-1 text-sm text-red-600">
                                    {{ basicInfoForm.errors.location }}
                                </p>
                            </div>

                            <!-- Description -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    About You *
                                </label>
                                <textarea
                                    v-model="basicInfoForm.description"
                                    required
                                    rows="6"
                                    minlength="100"
                                    maxlength="2000"
                                    placeholder="Tell clients about your experience, what services you offer, and what makes you unique..."
                                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                ></textarea>
                                <p class="text-xs text-gray-500 mt-1">
                                    {{ basicInfoForm.description?.length || 0 }}/2000 (minimum 100 characters)
                                </p>
                                <p v-if="basicInfoForm.errors.description" class="mt-1 text-sm text-red-600">
                                    {{ basicInfoForm.errors.description }}
                                </p>
                            </div>

                            <!-- Languages -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    Languages *
                                </label>
                                <div class="flex flex-wrap gap-2 mb-3">
                                    <button
                                        v-for="lang in availableLanguages"
                                        :key="lang"
                                        type="button"
                                        @click="addLanguage(lang)"
                                        :class="[
                                            'px-4 py-2 rounded-lg border-2 transition-all',
                                            basicInfoForm.languages.includes(lang)
                                                ? 'border-blue-600 bg-blue-50 text-blue-600'
                                                : 'border-gray-300 hover:border-blue-300'
                                        ]"
                                    >
                                        {{ lang }}
                                    </button>
                                </div>
                                <div class="flex flex-wrap gap-2">
                                    <span
                                        v-for="lang in basicInfoForm.languages"
                                        :key="lang"
                                        class="inline-flex items-center px-3 py-1 bg-blue-100 text-blue-700 rounded-full text-sm"
                                    >
                                        {{ lang }}
                                        <button
                                            type="button"
                                            @click="removeLanguage(lang)"
                                            class="ml-2 text-blue-600 hover:text-blue-800"
                                        >
                                            ×
                                        </button>
                                    </span>
                                </div>
                                <p v-if="basicInfoForm.errors.languages" class="mt-1 text-sm text-red-600">
                                    {{ basicInfoForm.errors.languages }}
                                </p>
                            </div>

                            <!-- Navigation Buttons -->
                            <div class="flex justify-end items-center pt-6">
                                <button
                                    type="submit"
                                    :disabled="basicInfoForm.processing"
                                    class="px-8 py-3 bg-gradient-to-r from-blue-600 to-purple-600 text-white rounded-lg font-semibold hover:from-blue-700 hover:to-purple-700 transition-all shadow-lg hover:shadow-xl disabled:opacity-50"
                                >
                                    {{ basicInfoForm.processing ? 'Saving...' : 'Next Step' }}
                                </button>
                            </div>
                        </form>
                    </div>


                    <!-- Keep Steps 2, 3, 4 exactly as they were before -->

                    <!-- Step 2: Skills & Experience -->
                    <div v-show="currentStep === 2">
                        <h2 class="text-2xl font-bold text-gray-900 mb-6">Skills & Experience</h2>

                        <form @submit.prevent="submitSkills" class="space-y-6">
                            <!-- Skills -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    Your Skills *
                                </label>
                                <div class="flex gap-2 mb-3">
                                    <input
                                        v-model="newSkill"
                                        @keypress.enter.prevent="addSkill"
                                        type="text"
                                        placeholder="e.g., React, Graphic Design, Content Writing"
                                        class="flex-1 px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                    />
                                    <button
                                        type="button"
                                        @click="addSkill"
                                        class="px-6 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition"
                                    >
                                        Add
                                    </button>
                                </div>
                                <div class="flex flex-wrap gap-2 mb-2">
                                    <span
                                        v-for="skill in skillsForm.skills"
                                        :key="skill"
                                        class="inline-flex items-center px-4 py-2 bg-purple-100 text-purple-700 rounded-lg text-sm font-medium"
                                    >
                                        {{ skill }}
                                        <button
                                            type="button"
                                            @click="removeSkill(skill)"
                                            class="ml-2 text-purple-600 hover:text-purple-800 text-lg"
                                        >
                                            ×
                                        </button>
                                    </span>
                                </div>
                                <p class="text-xs text-gray-500">
                                    {{ skillsForm.skills.length }} skill(s) added (minimum 1 required)
                                </p>
                                <p v-if="skillsForm.errors.skills" class="mt-1 text-sm text-red-600">
                                    {{ skillsForm.errors.skills }}
                                </p>
                            </div>



                            <!-- Education -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    Education (Optional)
                                </label>
                                <textarea
                                    v-model="skillsForm.education"
                                    rows="3"
                                    placeholder="Your educational background..."
                                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                ></textarea>
                            </div>

                            <!-- Work Experience -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    Work Experience (Optional)
                                </label>
                                <textarea
                                    v-model="skillsForm.work_experience"
                                    rows="4"
                                    placeholder="Describe your relevant work experience..."
                                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                ></textarea>
                            </div>

                            <!-- Navigation Buttons -->
                            <div class="flex justify-between items-center pt-6">
                                <button
                                    type="button"
                                    @click="currentStep = 1"
                                    class="px-6 py-3 text-gray-700 hover:bg-gray-100 rounded-lg transition font-medium"
                                >
                                    ← Back
                                </button>
                                <button
                                    type="submit"
                                    :disabled="skillsForm.processing || skillsForm.skills.length < 1"
                                    class="px-8 py-3 bg-gradient-to-r from-blue-600 to-purple-600 text-white rounded-lg font-semibold hover:from-blue-700 hover:to-purple-700 transition-all shadow-lg hover:shadow-xl disabled:opacity-50"
                                >
                                    {{ skillsForm.processing ? 'Saving...' : 'Next Step' }}
                                </button>
                            </div>
                        </form>
                    </div>

                    <!-- Keep Steps 3 and 4 exactly as they were in your original file -->


                    <!-- Step 3: Portfolio -->
                    <div v-show="currentStep === 3">
                        <h2 class="text-2xl font-bold text-gray-900 mb-6">Portfolio (Optional)</h2>

                        <form @submit.prevent="submitPortfolio" class="space-y-6">
                            <p class="text-gray-600 mb-4">
                                Showcase your previous work by adding links to your portfolio, GitHub, Behance, or any other platform.
                            </p>

                            <!-- Portfolio Links -->
                            <div class="space-y-3">
                                <div
                                    v-for="(link, index) in portfolioForm.portfolio_links"
                                    :key="index"
                                    class="flex gap-2"
                                >
                                    <input
                                        v-model="portfolioForm.portfolio_links[index]"
                                        type="url"
                                        placeholder="https://..."
                                        class="flex-1 px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                    />
                                    <button
                                        v-if="portfolioForm.portfolio_links.length > 1"
                                        type="button"
                                        @click="removePortfolioLink(index)"
                                        class="px-4 py-3 text-red-600 hover:bg-red-50 rounded-lg transition"
                                    >
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                        </svg>
                                    </button>
                                </div>

                                <button
                                    v-if="portfolioForm.portfolio_links.length < 10"
                                    type="button"
                                    @click="addPortfolioLink"
                                    class="w-full px-4 py-3 border-2 border-dashed border-gray-300 rounded-lg text-gray-600 hover:border-blue-400 hover:text-blue-600 transition"
                                >
                                    + Add Another Link
                                </button>
                            </div>

                            <!-- Navigation Buttons -->
                            <div class="flex justify-between items-center pt-6">
                                <button
                                    type="button"
                                    @click="currentStep = 2"
                                    class="px-6 py-3 text-gray-700 hover:bg-gray-100 rounded-lg transition font-medium"
                                >
                                    ← Back
                                </button>
                                <button
                                    type="submit"
                                    :disabled="portfolioForm.processing"
                                    class="px-8 py-3 bg-gradient-to-r from-blue-600 to-purple-600 text-white rounded-lg font-semibold hover:from-blue-700 hover:to-purple-700 transition-all shadow-lg hover:shadow-xl disabled:opacity-50"
                                >
                                    Next Step
                                </button>
                            </div>
                        </form>
                    </div>

                    <!-- Step 4: Verification -->
                    <div v-show="currentStep === 4">
                        <h2 class="text-2xl font-bold text-gray-900 mb-6">Account Verification</h2>
                        <p class="text-gray-600 mb-6">
                            To protect our community and ensure trust, we need to verify your identity and payment details.
                        </p>

                        <form @submit.prevent="submitVerification" class="space-y-6">
                            <!-- ID Document -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    ID Document * (National ID, Voter's Card, Driver's License, or Int'l Passport)
                                </label>
                                <input
                                    @change="handleIdDocumentChange"
                                    type="file"
                                    accept=".pdf,.jpg,.jpeg,.png"
                                    required
                                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                />
                                <p class="text-xs text-gray-500 mt-1">PDF, JPG, or PNG. Max 5MB.</p>
                                <p v-if="verificationForm.errors.id_document" class="mt-1 text-sm text-red-600">
                                    {{ verificationForm.errors.id_document }}
                                </p>
                            </div>

                            <!-- Proof of Address -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    Proof of Address * (Utility Bill or Bank Statement - not older than 3 months)
                                </label>
                                <input
                                    @change="handleProofAddressChange"
                                    type="file"
                                    accept=".pdf,.jpg,.jpeg,.png"
                                    required
                                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                />
                                <p class="text-xs text-gray-500 mt-1">PDF, JPG, or PNG. Max 5MB.</p>
                                <p v-if="verificationForm.errors.proof_of_address" class="mt-1 text-sm text-red-600">
                                    {{ verificationForm.errors.proof_of_address }}
                                </p>
                            </div>

                            <div class="border-t border-gray-200 pt-6 mt-6">
                                <h3 class="text-lg font-semibold text-gray-900 mb-4">Bank Details (for withdrawals)</h3>

                                <!-- Bank Name -->
                                <div class="mb-4">
                                    <label class="block text-sm font-medium text-gray-700 mb-2">
                                        Bank Name *
                                    </label>
                                    <input
                                        v-model="verificationForm.bank_name"
                                        type="text"
                                        required
                                        placeholder="e.g., GTBank, Access Bank"
                                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                    />
                                    <p v-if="verificationForm.errors.bank_name" class="mt-1 text-sm text-red-600">
                                        {{ verificationForm.errors.bank_name }}
                                    </p>
                                </div>

                                <!-- Account Number -->
                                <div class="mb-4">
                                    <label class="block text-sm font-medium text-gray-700 mb-2">
                                        Account Number *
                                    </label>
                                    <input
                                        v-model="verificationForm.account_number"
                                        type="text"
                                        required
                                        placeholder="0123456789"
                                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                    />
                                    <p v-if="verificationForm.errors.account_number" class="mt-1 text-sm text-red-600">
                                        {{ verificationForm.errors.account_number }}
                                    </p>
                                </div>

                                <!-- Account Name -->
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">
                                        Account Name *
                                    </label>
                                    <input
                                        v-model="verificationForm.account_name"
                                        type="text"
                                        required
                                        placeholder="Full name as registered with bank"
                                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                    />
                                    <p v-if="verificationForm.errors.account_name" class="mt-1 text-sm text-red-600">
                                        {{ verificationForm.errors.account_name }}
                                    </p>
                                </div>
                            </div>

                            <!-- Privacy Notice -->
                            <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
                                <div class="flex items-start">
                                    <svg class="w-5 h-5 text-blue-600 mt-0.5 mr-3" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd" />
                                    </svg>
                                    <div class="text-sm text-blue-800">
                                        <p class="font-semibold mb-1">Your information is secure</p>
                                        <p>We use bank-level encryption to protect your documents and personal information. Your data will only be used for verification purposes.</p>
                                    </div>
                                </div>
                            </div>

                            <!-- Navigation Buttons -->
                            <div class="flex justify-between items-center pt-6">
                                <button
                                    type="button"
                                    @click="currentStep = 3"
                                    class="px-6 py-3 text-gray-700 hover:bg-gray-100 rounded-lg transition font-medium"
                                >
                                    ← Back
                                </button>
                                <button
                                    type="submit"
                                    :disabled="verificationForm.processing"
                                    class="px-8 py-3 bg-gradient-to-r from-green-600 to-blue-600 text-white rounded-lg font-semibold hover:from-green-700 hover:to-blue-700 transition-all shadow-lg hover:shadow-xl disabled:opacity-50"
                                >
                                    <span v-if="verificationForm.processing">Submitting...</span>
                                    <span v-else>Submit for Verification</span>
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </AppLayout>
</template>
