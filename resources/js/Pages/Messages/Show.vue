<script setup>
import { ref, computed, nextTick, onMounted } from 'vue'
import { Head, Link, router, useForm, usePage } from '@inertiajs/vue3'
import AppLayout from '@/Layouts/AppLayout.vue'

const props = defineProps({
    conversation: Object,
    otherUser: Object,
    messages: Array,
})

const page = usePage()
const messagesContainer = ref(null)
const fileInput = ref(null)

const form = useForm({
    message: '',
    attachment: null,
})

const attachmentPreview = ref(null)
const attachmentName = ref('')

const currentUser = computed(() => page.props.auth?.user)

const scrollToBottom = () => {
    nextTick(() => {
        if (messagesContainer.value) {
            messagesContainer.value.scrollTop = messagesContainer.value.scrollHeight
        }
    })
}

onMounted(() => {
    scrollToBottom()
})

const handleFileSelect = (event) => {
    const file = event.target.files[0]
    if (file) {
        form.attachment = file
        attachmentName.value = file.name

        // Create preview for images
        if (file.type.startsWith('image/')) {
            const reader = new FileReader()
            reader.onload = (e) => {
                attachmentPreview.value = e.target.result
            }
            reader.readAsDataURL(file)
        } else {
            attachmentPreview.value = null
        }
    }
}

const removeAttachment = () => {
    form.attachment = null
    attachmentPreview.value = null
    attachmentName.value = ''
    if (fileInput.value) {
        fileInput.value.value = ''
    }
}

const sendMessage = () => {
    if (!form.message.trim() && !form.attachment) return

    form.post(route('messages.store', props.otherUser.id), {
        preserveScroll: true,
        onSuccess: () => {
            form.reset()
            removeAttachment()
            scrollToBottom()
        },
    })
}

const formatTime = (date) => {
    return new Date(date).toLocaleTimeString('en-US', {
        hour: 'numeric',
        minute: '2-digit',
        hour12: true
    })
}

const formatDate = (date) => {
    const messageDate = new Date(date)
    const today = new Date()
    const yesterday = new Date(today)
    yesterday.setDate(yesterday.getDate() - 1)

    if (messageDate.toDateString() === today.toDateString()) {
        return 'Today'
    } else if (messageDate.toDateString() === yesterday.toDateString()) {
        return 'Yesterday'
    } else {
        return messageDate.toLocaleDateString('en-US', {
            month: 'short',
            day: 'numeric',
            year: messageDate.getFullYear() !== today.getFullYear() ? 'numeric' : undefined
        })
    }
}

const getFileIcon = (filename) => {
    const ext = filename.split('.').pop().toLowerCase()
    const icons = {
        pdf: '📄',
        doc: '📝',
        docx: '📝',
        zip: '🗜️',
        jpg: '🖼️',
        jpeg: '🖼️',
        png: '🖼️',
    }
    return icons[ext] || '📎'
}

// Group messages by date
const groupedMessages = computed(() => {
    const groups = []
    let currentDate = null

    props.messages.forEach(message => {
        const messageDate = formatDate(message.created_at)

        if (messageDate !== currentDate) {
            groups.push({
                type: 'date',
                date: messageDate,
            })
            currentDate = messageDate
        }

        groups.push({
            type: 'message',
            data: message,
        })
    })

    return groups
})
</script>

<template>
    <Head :title="`Chat with ${otherUser.name} - Look.Tech`" />

    <AppLayout>
        <div class="h-screen flex flex-col bg-gray-50">
            <!-- Header -->
            <div class="bg-white border-b border-gray-200 px-4 py-4 flex items-center">
                <div class="max-w-6xl mx-auto w-full flex items-center">
                    <Link :href="route('messages.index')" class="mr-4 text-gray-600 hover:text-gray-900">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                        </svg>
                    </Link>

                    <div class="w-12 h-12 bg-gradient-to-br from-blue-500 to-purple-500 rounded-full flex items-center justify-center mr-3">
                        <img
                            v-if="otherUser.profile_image"
                            :src="`/storage/${otherUser.profile_image}`"
                            :alt="otherUser.name"
                            class="w-12 h-12 rounded-full object-cover"
                        />
                        <span v-else class="text-white text-lg font-bold">
                            {{ otherUser.name.charAt(0).toUpperCase() }}
                        </span>
                    </div>

                    <div class="flex-1">
                        <h2 class="text-lg font-bold text-gray-900">{{ otherUser.name }}</h2>
                        <p class="text-sm text-gray-600">{{ otherUser.account_type }}</p>
                    </div>
                </div>
            </div>

            <!-- Messages Container -->
            <div ref="messagesContainer" class="flex-1 overflow-y-auto px-4 py-6">
                <div class="max-w-4xl mx-auto space-y-4">
                    <template v-for="(item, index) in groupedMessages" :key="index">
                        <!-- Date Separator -->
                        <div v-if="item.type === 'date'" class="flex items-center justify-center my-4">
                            <div class="px-4 py-1 bg-gray-200 rounded-full text-xs text-gray-600 font-medium">
                                {{ item.date }}
                            </div>
                        </div>

                        <!-- Message -->
                        <div v-else-if="item.type === 'message'" :class="[
                            'flex',
                            item.data.sender_id === currentUser.id ? 'justify-end' : 'justify-start'
                        ]">
                            <div :class="[
                                'max-w-md px-4 py-3 rounded-2xl',
                                item.data.sender_id === currentUser.id
                                    ? 'bg-blue-600 text-white rounded-br-none'
                                    : 'bg-white border border-gray-200 text-gray-900 rounded-bl-none'
                            ]">
                                <!-- Attachment -->
                                <div v-if="item.data.attachment" class="mb-2">
                                    <a
                                        :href="`/storage/${item.data.attachment}`"
                                        target="_blank"
                                        :class="[
                                            'flex items-center space-x-2 p-2 rounded-lg',
                                            item.data.sender_id === currentUser.id
                                                ? 'bg-blue-700 hover:bg-blue-800'
                                                : 'bg-gray-100 hover:bg-gray-200'
                                        ]"
                                    >
                                        <span class="text-2xl">{{ getFileIcon(item.data.attachment_name) }}</span>
                                        <span class="text-sm truncate">{{ item.data.attachment_name }}</span>
                                    </a>
                                </div>

                                <!-- Message Text -->
                                <p v-if="item.data.message" class="whitespace-pre-wrap break-words">{{ item.data.message }}</p>

                                <!-- Time -->
                                <div :class="[
                                    'text-xs mt-1',
                                    item.data.sender_id === currentUser.id ? 'text-blue-200' : 'text-gray-500'
                                ]">
                                    {{ formatTime(item.data.created_at) }}
                                    <span v-if="item.data.sender_id === currentUser.id && item.data.read_at" class="ml-1">
                                        ✓✓
                                    </span>
                                </div>
                            </div>
                        </div>
                    </template>
                </div>
            </div>

            <!-- Input Area -->
            <div class="bg-white border-t border-gray-200 px-4 py-4">
                <div class="max-w-4xl mx-auto">
                    <!-- Attachment Preview -->
                    <div v-if="attachmentPreview || attachmentName" class="mb-3 p-3 bg-gray-50 rounded-lg flex items-center justify-between">
                        <div class="flex items-center space-x-3">
                            <img v-if="attachmentPreview" :src="attachmentPreview" class="w-12 h-12 rounded object-cover" />
                            <span v-else class="text-2xl">{{ getFileIcon(attachmentName) }}</span>
                            <span class="text-sm text-gray-700">{{ attachmentName }}</span>
                        </div>
                        <button @click="removeAttachment" class="text-red-600 hover:text-red-700">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                    </div>

                    <form @submit.prevent="sendMessage" class="flex items-end space-x-3">
                        <!-- Attachment Button -->
                        <button
                            type="button"
                            @click="$refs.fileInput.click()"
                            class="flex-shrink-0 p-3 text-gray-600 hover:text-blue-600 hover:bg-blue-50 rounded-lg transition"
                        >
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13" />
                            </svg>
                        </button>
                        <input
                            ref="fileInput"
                            type="file"
                            @change="handleFileSelect"
                            accept=".jpg,.jpeg,.png,.pdf,.doc,.docx,.zip"
                            class="hidden"
                        />

                        <!-- Message Input -->
                        <textarea
                            v-model="form.message"
                            @keydown.enter.exact.prevent="sendMessage"
                            placeholder="Type a message..."
                            rows="1"
                            class="flex-1 px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent resize-none"
                        ></textarea>

                        <!-- Send Button -->
                        <button
                            type="submit"
                            :disabled="form.processing || (!form.message.trim() && !form.attachment)"
                            class="flex-shrink-0 p-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition disabled:opacity-50 disabled:cursor-not-allowed"
                        >
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8" />
                            </svg>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </AppLayout>
</template>
