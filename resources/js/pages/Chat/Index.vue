<script setup>
import AppLayout from '@/layouts/AppLayout.vue'
import { Link, router, useForm } from '@inertiajs/vue3'
import { Plus, Trash2, Send } from 'lucide-vue-next'

const props = defineProps({
    conversations: Array,
    activeConversation: Object,
    models: Array,
})

const form = useForm({
    content: '',
})

const settingsForm = useForm({
    model: props.activeConversation?.model ?? 'openai/gpt-4o-mini',
    temperature: props.activeConversation?.temperature ?? 0.7,
    max_tokens: props.activeConversation?.max_tokens ?? 1024,
})

function newConversation() {
    router.post('/chat')
}

function sendMessage() {
    if (!props.activeConversation || !form.content.trim()) return

    form.post(`/chat/${props.activeConversation.id}/messages`, {
        preserveScroll: true,
        onSuccess: () => form.reset(),
    })
}

function updateSettings() {
    if (!props.activeConversation) return

    settingsForm.patch(`/chat/${props.activeConversation.id}/settings`, {
        preserveScroll: true,
    })
}

function deleteConversation(id) {
    if (!confirm('Apagar conversa?')) return

    router.delete(`/chat/${id}`)
}
</script>

<template>
    <AppLayout>
        <div class="h-screen flex bg-slate-100">
            <aside class="w-80 bg-slate-950 text-white flex flex-col">
                <div class="p-4 border-b border-white/10">
                    <button
                        @click="newConversation"
                        class="w-full flex items-center justify-center gap-2 bg-white text-slate-900 rounded-xl py-2 font-medium hover:bg-slate-200"
                    >
                        <Plus class="w-4 h-4" />
                        Nova conversa
                    </button>
                </div>

                <div class="flex-1 overflow-y-auto p-3 space-y-2">
                    <div
                        v-for="conversation in conversations"
                        :key="conversation.id"
                        class="group flex items-center gap-2 rounded-xl hover:bg-white/10"
                        :class="activeConversation?.id === conversation.id ? 'bg-white/10' : ''"
                    >
                        <Link
                            :href="`/chat/${conversation.id}`"
                            class="flex-1 min-w-0 p-3"
                        >
                            <div class="font-medium truncate">
                                {{ conversation.title ?? 'Nova conversa' }}
                            </div>

                            <div class="text-xs text-slate-400 truncate">
                                {{ conversation.model }}
                            </div>
                        </Link>

                        <button
                            @click.stop="deleteConversation(conversation.id)"
                            class="opacity-0 group-hover:opacity-100 text-red-300 hover:text-red-500 p-2"
                        >
                            <Trash2 class="w-4 h-4" />
                        </button>
                    </div>
                </div>
            </aside>

            <main class="flex-1 flex flex-col">
                <div
                    v-if="activeConversation"
                    class="bg-white border-b px-6 py-3 flex items-center gap-3"
                >
                    <select
                        v-model="settingsForm.model"
                        @change="updateSettings"
                        class="border rounded-lg px-3 py-2 text-sm"
                    >
                        <option
                            v-for="model in models"
                            :key="model.id"
                            :value="model.id"
                        >
                            {{ model.name }}
                        </option>
                    </select>

                    <input
                        v-model="settingsForm.temperature"
                        @change="updateSettings"
                        type="number"
                        step="0.1"
                        min="0"
                        max="2"
                        class="border rounded-lg px-3 py-2 text-sm w-28"
                    />

                    <input
                        v-model="settingsForm.max_tokens"
                        @change="updateSettings"
                        type="number"
                        min="1"
                        max="8192"
                        class="border rounded-lg px-3 py-2 text-sm w-32"
                    />
                </div>

                <div
                    v-if="activeConversation"
                    class="flex-1 overflow-y-auto px-6 py-8 space-y-6"
                >
                    <div
                        v-for="message in activeConversation.messages"
                        :key="message.id"
                        class="flex"
                        :class="message.role === 'user' ? 'justify-end' : 'justify-start'"
                    >
                        <div
                            class="max-w-3xl rounded-2xl px-5 py-4 text-sm leading-relaxed whitespace-pre-line shadow-sm"
                            :class="message.role === 'user'
                                ? 'bg-blue-600 text-white'
                                : 'bg-white border text-slate-800'"
                        >
                            {{ message.content }}
                        </div>
                    </div>
                </div>

                <div v-else class="flex-1 flex items-center justify-center text-center">
                    <div>
                        <h1 class="text-4xl font-bold">AI Chat</h1>
                        <p class="text-gray-500 mt-2">
                            Cria uma conversa para começar.
                        </p>
                    </div>
                </div>

                <form
                    v-if="activeConversation"
                    @submit.prevent="sendMessage"
                    class="bg-white border-t p-4"
                >
                    <div class="max-w-4xl mx-auto flex gap-3">
                        <textarea
                            v-model="form.content"
                            rows="2"
                            class="flex-1 border rounded-2xl px-4 py-3 resize-none focus:outline-none focus:ring-2 focus:ring-blue-200"
                            placeholder="Escreve uma mensagem..."
                            :disabled="form.processing"
                        ></textarea>

                        <button
                            class="bg-blue-600 text-white px-5 rounded-2xl disabled:opacity-50"
                            :disabled="form.processing || !form.content.trim()"
                        >
                            <Send class="w-5 h-5" />
                        </button>
                    </div>
                </form>
            </main>
        </div>
    </AppLayout>
</template>
