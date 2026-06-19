<script setup>
import { Link, router, usePage } from '@inertiajs/vue3'
import { MessageSquare, LogOut, User } from 'lucide-vue-next'

const page = usePage()

function deleteConversation(id) {
    if (!confirm('Apagar conversa?')) return

    router.delete(`/chat/${id}`)
}

function logout() {
    router.post('/logout')
}
</script>

<template>
    <div class="flex h-screen bg-slate-100">
        <aside class="w-72 bg-white border-r p-4 flex flex-col">
            <h1 class="text-xl font-bold mb-6">AI Chat</h1>

            <nav class="flex-1 space-y-2">
                <Link
                    href="/chat"
                    class="flex items-center gap-2 px-3 py-2 rounded-lg hover:bg-slate-100"
                >
                    <MessageSquare class="w-4 h-4" />
                    Chat
                </Link>

                <button
                    @click.stop="deleteConversation(conversation.id)"
                    class="text-red-500 text-xs"
                >
                    ✕
                </button>
            </nav>

            <div class="border-t pt-4">
                <div class="flex items-center gap-2 text-sm mb-3">
                    <User class="w-4 h-4" />
                    {{ page.props.auth?.user?.name ?? 'Utilizador' }}
                </div>

                <button
                    @click="logout"
                    class="flex items-center gap-2 text-red-600 text-sm"
                >
                    <LogOut class="w-4 h-4" />
                    Sair
                </button>
            </div>
        </aside>

        <main class="flex-1 overflow-hidden">
            <slot />
        </main>
    </div>
</template>
