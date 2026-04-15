<script setup>
import { ref, computed } from 'vue'
import { Head, Link, router } from '@inertiajs/vue3'
import AppLayout from '@/Layouts/AppLayout.vue'

const props = defineProps({
    conversations: Array,
})

const searchQuery = ref('')

const filteredConversations = computed(() => {
    if (!searchQuery.value) return props.conversations

    const query = searchQuery.value.toLowerCase()
    return props.conversations.filter(conv =>
        conv.otherUser.name.toLowerCase().includes(query)
    )
})

const formatTime = (date) => {
    const now = new Date()
    const messageDate = new Date(date)
    const diffMs = now - messageDate
    const diffMins = Math.floor(diffMs / 60000)
    const diffHours = Math.floor(diffMs / 3600000)
    const diffDays = Math.floor(diffMs / 86400000)

    if (diffMins < 1) return 'Just now'
    if (diffMins < 60) return `${diffMins}m ago`
    if (diffHours < 24) return `${diffHours}h ago`
    if (diffDays < 7) return `${diffDays}d ago`

    return messageDate.toLocaleDateString('en-US', { month: 'short', day: 'numeric' })
}

const truncateMessage = (message, length = 60) => {
    if (!message) return 'No messages yet'
    return message.length > length ? message.substring(0, length) + '...' : message
}
</script>

<template>
    <Head title="Messages - Look.Tech" />

    <AppLayout>
        <div class="min-h-screen bg-gray-50 py-8">
            <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
                <!-- Header -->
                <div class="mb-6">
                    <h1 class="text-3xl font-bold text-gray-900">Messages</h1>
                    <p class="text-gray-600 mt-2">Stay connected with clients and freelancers</p>
                </div>

                <div class="bg-white rounded-xl shadow-sm border border-gray-200">
                    <!-- Search Bar -->
                    <div class="p-4 border-b border-gray-200">
                        <div class="relative">
                            <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                            </svg>
                            <input
                                v-model="searchQuery"
                                type="text"
                                placeholder="Search conversations..."
                                class="w-full pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                            />
                        </div>
                    </div>

                    <!-- Conversations List -->
                    <div class="divide-y divide-gray-200">
                        <Link
                            v-for="conversation in filteredConversations"
                            :key="conversation.id"
                            :href="route('messages.show', conversation.otherUser.id)"
                            class="flex items-center p-4 hover:bg-gray-50 transition cursor-pointer"
                        >
                            <!-- Avatar -->
                            <div class="relative flex-shrink-0">
                                <div class="w-14 h-14 bg-gradient-to-br from-blue-500 to-purple-500 rounded-full flex items-center justify-center">
                                    <img
                                        v-if="conversation.otherUser.profile_image"
                                        :src="`/storage/${conversation.otherUser.profile_image}`"
                                        :alt="conversation.otherUser.name"
                                        class="w-14 h-14 rounded-full object-cover"
                                    />
                                    <span v-else class="text-white text-xl font-bold">
                                        {{ conversation.otherUser.name.charAt(0).toUpperCase() }}
                                    </span>
                                </div>
                                <div v-if="conversation.unread_count > 0" class="absolute -top-1 -right-1 w-6 h-6 bg-red-500 rounded-full flex items-center justify-center text-white text-xs font-bold">
                                    {{ conversation.unread_count > 9 ? '9+' : conversation.unread_count }}
                                </div>
                            </div>

                            <!-- Message Info -->
                            <div class="ml-4 flex-1 min-w-0">
                                <div class="flex items-center justify-between mb-1">
                                    <h3 class="text-base font-semibold text-gray-900 truncate">
                                        {{ conversation.otherUser.name }}
                                    </h3>
                                    <span class="text-xs text-gray-500 ml-2 flex-shrink-0">
                                        {{ formatTime(conversation.updated_at) }}
                                    </span>
                                </div>
                                <p :class="[
                                    'text-sm truncate',
                                    conversation.unread_count > 0 ? 'text-gray-900 font-medium' : 'text-gray-600'
                                ]">
                                    {{ truncateMessage(conversation.lastMessage?.message) }}
                                </p>
                            </div>
                        </Link>

                        <!-- Empty State -->
                        <div v-if="filteredConversations.length === 0" class="text-center py-16">
                            <svg class="w-16 h-16 text-gray-400 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
                            </svg>
                            <h3 class="text-lg font-semibold text-gray-900 mb-2">No conversations yet</h3>
                            <p class="text-gray-600">Start messaging with clients or freelancers</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AppLayout>
</template>
