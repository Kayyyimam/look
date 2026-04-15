<script setup>
import { ref, computed } from 'vue'
import { Head, useForm, router } from '@inertiajs/vue3'
import AppLayout from '@/Layouts/AppLayout.vue'

const props = defineProps({
    categories: Array,
})

const currentStep = ref(1)
const totalSteps = 3

const form = useForm({
    category_id: '',
    title: '',
    description: '',
    price: '',
     features: [''],
    requirements: [''],
    tags: [],
    images: [],
    video_url: '',
    status: 'draft',
})

const newTag = ref('')
const imagePreviews = ref([])

// Progress
const progressPercentage = computed(() => {
    return (currentStep.value / totalSteps) * 100
})

// Add feature
const addFeature = () => {
    form.features.push('')
}

const removeFeature = (index) => {
    form.features.splice(index, 1)
}

// Add requirement
const addRequirement = () => {
    form.requirements.push('')
}

const removeRequirement = (index) => {
    form.requirements.splice(index, 1)
}

// Add tag
const addTag = () => {
    if (newTag.value.trim() && form.tags.length < 10) {
        form.tags.push(newTag.value.trim())
        newTag.value = ''
    }
}

const removeTag = (index) => {
    form.tags.splice(index, 1)
}

// Handle image uploads
const handleImageChange = (event) => {
    const files = Array.from(event.target.files)

    if (files.length + form.images.length > 5) {
        alert('Maximum 5 images allowed')
        return
    }

    files.forEach(file => {
        form.images.push(file)

        // Create preview
        const reader = new FileReader()
        reader.onload = (e) => {
            imagePreviews.value.push(e.target.result)
        }
        reader.readAsDataURL(file)
    })
}

const removeImage = (index) => {
    form.images.splice(index, 1)
    imagePreviews.value.splice(index, 1)
}

// Navigation
const nextStep = () => {
    if (currentStep.value < totalSteps) {
        currentStep.value++
    }
}

const prevStep = () => {
    if (currentStep.value > 1) {
        currentStep.value--
    }
}

const goToStep = (step) => {
    currentStep.value = step
}

// Submit
const saveDraft = () => {
    form.status = 'draft'
    submitForm()
}

const publish = () => {
    form.status = 'active'
    submitForm()
}

const submitForm = () => {
    // Filter out empty features and requirements
    form.features = form.features.filter(f => f.trim() !== '')
    form.requirements = form.requirements.filter(r => r.trim() !== '')

    form.post(route('freelancer.services.store'), {
        forceFormData: true,
    })
}
</script>

<template>
    <Head title="Create Service - Look.Tech" />

    <AppLayout>
        <div class="min-h-screen bg-gray-50 py-8">
            <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
                <!-- Header -->
                <div class="mb-8">
                    <h1 class="text-3xl font-bold text-gray-900">Create a New Service</h1>
                    <p class="text-gray-600 mt-2">Tell clients what you offer and how you can help them</p>
                </div>

                <!-- Progress Bar -->
                <div class="mb-8">
                    <div class="flex justify-between items-center mb-4">
                        <button
                            v-for="step in totalSteps"
                            :key="step"
                            @click="goToStep(step)"
                            class="flex flex-col items-center flex-1"
                        >
                            <div
                                :class="[
                                    'w-12 h-12 rounded-full flex items-center justify-center font-bold transition-all',
                                    currentStep >= step
                                        ? 'bg-blue-600 text-white shadow-lg'
                                        : 'bg-gray-200 text-gray-500'
                                ]"
                            >
                                {{ step }}
                            </div>
                            <span class="text-xs mt-2 text-gray-600 font-medium hidden sm:block">
                                {{ step === 1 ? 'Basic Info' : step === 2 ? 'Details' : 'Media & Publish' }}
                            </span>
                        </button>
                    </div>
                    <div class="w-full bg-gray-200 rounded-full h-2">
                        <div
                            class="bg-gradient-to-r from-blue-600 to-purple-600 h-2 rounded-full transition-all duration-500"
                            :style="{ width: `${progressPercentage}%` }"
                        ></div>
                    </div>
                </div>

                <!-- Form Card -->
                <div class="bg-white rounded-2xl shadow-xl p-8 border border-gray-100">
                    <!-- Step 1: Basic Information -->
                    <div v-show="currentStep === 1" class="space-y-6">
                        <h2 class="text-2xl font-bold text-gray-900 mb-6">Basic Information</h2>

                        <!-- Category -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Category *
                            </label>
                            <select
                                v-model="form.category_id"
                                required
                                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                            >
                                <option value="">Select a category</option>
                                <option
                                    v-for="category in categories"
                                    :key="category.id"
                                    :value="category.id"
                                >
                                    {{ category.icon }} {{ category.name }}
                                </option>
                            </select>
                            <p v-if="form.errors.category_id" class="mt-1 text-sm text-red-600">
                                {{ form.errors.category_id }}
                            </p>
                        </div>

                        <!-- Title -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Service Title *
                            </label>
                            <input
                                v-model="form.title"
                                type="text"
                                required
                                maxlength="255"
                                placeholder="e.g., I will design a modern logo for your brand"
                                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                            />
                            <p class="text-xs text-gray-500 mt-1">{{ form.title.length }}/255 characters</p>
                            <p v-if="form.errors.title" class="mt-1 text-sm text-red-600">
                                {{ form.errors.title }}
                            </p>
                        </div>

                        <!-- Description -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Description *
                            </label>
                            <textarea
                                v-model="form.description"
                                required
                                rows="8"
                                minlength="100"
                                placeholder="Describe your service in detail. What will you deliver? What makes you unique? What's your process?"
                                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                            ></textarea>
                            <p class="text-xs text-gray-500 mt-1">
                                {{ form.description.length }} characters (minimum 100)
                            </p>
                            <p v-if="form.errors.description" class="mt-1 text-sm text-red-600">
                                {{ form.errors.description }}
                            </p>
                        </div>

                        <!-- Navigation -->
                        <div class="flex justify-end pt-6">
                            <button
                                @click="nextStep"
                                type="button"
                                class="px-8 py-3 bg-gradient-to-r from-blue-600 to-purple-600 text-white rounded-lg font-semibold hover:from-blue-700 hover:to-purple-700 transition-all shadow-lg"
                            >
                                Next Step →
                            </button>
                        </div>
                    </div>

                    <!-- Step 2: Pricing & Details -->
                    <div v-show="currentStep === 2" class="space-y-6">
                        <h2 class="text-2xl font-bold text-gray-900 mb-6">Pricing & Details</h2>

                        <!-- Pricing Grid -->
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                            <!-- Price -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    Starting Price (₦) *
                                </label>
                                <input
                                    v-model="form.price"
                                    type="number"
                                    required
                                    min="500"
                                    step="100"
                                    placeholder="5000"
                                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                />
                                <p v-if="form.errors.price" class="mt-1 text-sm text-red-600">
                                    {{ form.errors.price }}
                                </p>
                            </div>

                            
                        </div>

                        <!-- Features -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                What's Included (Features)
                            </label>
                            <div class="space-y-2">
                                <div
                                    v-for="(feature, index) in form.features"
                                    :key="index"
                                    class="flex gap-2"
                                >
                                    <input
                                        v-model="form.features[index]"
                                        type="text"
                                        placeholder="e.g., Logo design, Source files, Commercial use"
                                        class="flex-1 px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                    />
                                    <button
                                        v-if="form.features.length > 1"
                                        @click="removeFeature(index)"
                                        type="button"
                                        class="px-4 py-3 text-red-600 hover:bg-red-50 rounded-lg transition"
                                    >
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                        </svg>
                                    </button>
                                </div>
                                <button
                                    @click="addFeature"
                                    type="button"
                                    class="w-full px-4 py-3 border-2 border-dashed border-gray-300 rounded-lg text-gray-600 hover:border-blue-400 hover:text-blue-600 transition"
                                >
                                    + Add Feature
                                </button>
                            </div>
                        </div>

                        <!-- Requirements -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                What You Need from the Buyer (Requirements)
                            </label>
                            <div class="space-y-2">
                                <div
                                    v-for="(requirement, index) in form.requirements"
                                    :key="index"
                                    class="flex gap-2"
                                >
                                    <input
                                        v-model="form.requirements[index]"
                                        type="text"
                                        placeholder="e.g., Company name, Logo preferences, Brand colors"
                                        class="flex-1 px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                    />
                                    <button
                                        v-if="form.requirements.length > 1"
                                        @click="removeRequirement(index)"
                                        type="button"
                                        class="px-4 py-3 text-red-600 hover:bg-red-50 rounded-lg transition"
                                    >
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                        </svg>
                                    </button>
                                </div>
                                <button
                                    @click="addRequirement"
                                    type="button"
                                    class="w-full px-4 py-3 border-2 border-dashed border-gray-300 rounded-lg text-gray-600 hover:border-blue-400 hover:text-blue-600 transition"
                                >
                                    + Add Requirement
                                </button>
                            </div>
                        </div>

                        <!-- Tags -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Search Tags (Max 10)
                            </label>
                            <div class="flex gap-2 mb-3">
                                <input
                                    v-model="newTag"
                                    @keypress.enter.prevent="addTag"
                                    type="text"
                                    placeholder="e.g., logo, branding, design"
                                    class="flex-1 px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                />
                                <button
                                    @click="addTag"
                                    type="button"
                                    :disabled="form.tags.length >= 10"
                                    class="px-6 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition disabled:opacity-50"
                                >
                                    Add
                                </button>
                            </div>
                            <div class="flex flex-wrap gap-2">
                                <span
                                    v-for="(tag, index) in form.tags"
                                    :key="index"
                                    class="inline-flex items-center px-4 py-2 bg-blue-100 text-blue-700 rounded-lg text-sm font-medium"
                                >
                                    {{ tag }}
                                    <button
                                        @click="removeTag(index)"
                                        type="button"
                                        class="ml-2 text-blue-600 hover:text-blue-800"
                                    >
                                        ×
                                    </button>
                                </span>
                            </div>
                            <p class="text-xs text-gray-500 mt-2">{{ form.tags.length }}/10 tags</p>
                        </div>

                        <!-- Navigation -->
                        <div class="flex justify-between pt-6">
                            <button
                                @click="prevStep"
                                type="button"
                                class="px-6 py-3 text-gray-700 hover:bg-gray-100 rounded-lg transition font-medium"
                            >
                                ← Back
                            </button>
                            <button
                                @click="nextStep"
                                type="button"
                                class="px-8 py-3 bg-gradient-to-r from-blue-600 to-purple-600 text-white rounded-lg font-semibold hover:from-blue-700 hover:to-purple-700 transition-all shadow-lg"
                            >
                                Next Step →
                            </button>
                        </div>
                    </div>

                    <!-- Step 3: Media & Publish -->
                    <div v-show="currentStep === 3" class="space-y-6">
                        <h2 class="text-2xl font-bold text-gray-900 mb-6">Media & Publish</h2>

                        <!-- Images -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Service Images (Max 5)
                            </label>
                            <p class="text-sm text-gray-500 mb-3">
                                Upload images showcasing your work or examples of what you'll deliver
                            </p>

                            <!-- Image Previews -->
                            <div v-if="imagePreviews.length > 0" class="grid grid-cols-2 md:grid-cols-5 gap-4 mb-4">
                                <div
                                    v-for="(preview, index) in imagePreviews"
                                    :key="index"
                                    class="relative group"
                                >
                                    <img
                                        :src="preview"
                                        class="w-full h-32 object-cover rounded-lg border-2 border-gray-200"
                                    />
                                    <button
                                        @click="removeImage(index)"
                                        type="button"
                                        class="absolute top-2 right-2 w-8 h-8 bg-red-600 text-white rounded-full opacity-0 group-hover:opacity-100 transition flex items-center justify-center"
                                    >
                                        ×
                                    </button>
                                </div>
                            </div>

                            <!-- Upload Button -->
                            <div v-if="form.images.length < 5">
                                <input
                                    @change="handleImageChange"
                                    type="file"
                                    accept="image/*"
                                    multiple
                                    class="hidden"
                                    id="image-upload"
                                />
                                <label
                                    for="image-upload"
                                    class="cursor-pointer flex items-center justify-center w-full px-4 py-8 border-2 border-dashed border-gray-300 rounded-lg hover:border-blue-400 transition"
                                >
                                    <div class="text-center">
                                        <svg class="w-12 h-12 text-gray-400 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                        </svg>
                                        <p class="text-gray-600 font-medium">Click to upload images</p>
                                        <p class="text-xs text-gray-500 mt-1">PNG, JPG up to 2MB each</p>
                                    </div>
                                </label>
                            </div>
                            <p v-if="form.errors.images" class="mt-1 text-sm text-red-600">
                                {{ form.errors.images }}
                            </p>
                        </div>

                        <!-- Video URL -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Video URL (Optional)
                            </label>
                            <input
                                v-model="form.video_url"
                                type="url"
                                placeholder="https://youtube.com/watch?v=..."
                                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                            />
                            <p class="text-xs text-gray-500 mt-1">Add a YouTube or Vimeo video to showcase your work</p>
                            <p v-if="form.errors.video_url" class="mt-1 text-sm text-red-600">
                                {{ form.errors.video_url }}
                            </p>
                        </div>

                        <!-- Publish Options -->
                        <div class="bg-blue-50 border border-blue-200 rounded-lg p-6">
                            <h3 class="font-semibold text-gray-900 mb-3">Ready to publish?</h3>
                            <p class="text-sm text-gray-600 mb-4">
                                You can save as draft to continue editing later, or publish now to make your service visible to clients.
                            </p>
                            <div class="flex flex-col sm:flex-row gap-3">
                                <button
                                    @click="saveDraft"
                                    type="button"
                                    :disabled="form.processing"
                                    class="flex-1 px-6 py-3 bg-white border-2 border-gray-300 text-gray-700 rounded-lg font-semibold hover:bg-gray-50 transition disabled:opacity-50"
                                >
                                    Save as Draft
                                </button>
                                <button
                                    @click="publish"
                                    type="button"
                                    :disabled="form.processing"
                                    class="flex-1 px-6 py-3 bg-gradient-to-r from-green-600 to-blue-600 text-white rounded-lg font-semibold hover:from-green-700 hover:to-blue-700 transition shadow-lg disabled:opacity-50"
                                >
                                    <span v-if="form.processing">Publishing...</span>
                                    <span v-else>Publish Service</span>
                                </button>
                            </div>
                        </div>

                        <!-- Navigation -->
                        <div class="flex justify-between pt-6">
                            <button
                                @click="prevStep"
                                type="button"
                                class="px-6 py-3 text-gray-700 hover:bg-gray-100 rounded-lg transition font-medium"
                            >
                                ← Back
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AppLayout>
</template>
