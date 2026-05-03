<x-app-layout>
    <style>
        .custom-scrollbar::-webkit-scrollbar {
            width: 6px;
        }
        .custom-scrollbar::-webkit-scrollbar-track {
            background: transparent;
        }
        .custom-scrollbar::-webkit-scrollbar-thumb {
            background-color: rgba(148, 163, 184, 0.5);
            border-radius: 20px;
        }
        .custom-scrollbar::-webkit-scrollbar-thumb:hover {
            background-color: rgba(148, 163, 184, 0.8);
        }
        
        /* Optional chat background pattern for a native feel */
        .chat-bg {
            background-color: #f8fafc;
            background-image: url("data:image/svg+xml,%3Csvg width='20' height='20' viewBox='0 0 20 20' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='%2364748b' fill-opacity='0.03' fill-rule='evenodd'%3E%3Ccircle cx='3' cy='3' r='3'/%3E%3Ccircle cx='13' cy='13' r='3'/%3E%3C/g%3E%3C/svg%3E");
        }
    </style>

    <!-- Main Chat Workspace -->
    <div class="flex-1 flex flex-col h-full relative overflow-hidden">
        
        <!-- Chat Header -->
        <div class="h-[72px] px-4 sm:px-6 bg-white/95 backdrop-blur-md border-b border-slate-200 flex justify-between items-center z-20 shadow-sm flex-shrink-0">
            <div class="flex items-center gap-4">
                <!-- Status Avatar -->
                <div class="relative">
                    <div class="w-11 h-11 rounded-full flex items-center justify-center shadow-inner transition-colors duration-300"
                         :class="{
                            'bg-slate-100 text-slate-400': status === 'idle',
                            'bg-amber-100 text-amber-500 animate-pulse': status === 'waiting',
                            'bg-gradient-to-tr from-indigo-500 to-blue-500 text-white': status === 'active',
                            'bg-rose-100 text-rose-500': status === 'closed'
                         }">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                        </svg>
                    </div>
                    <!-- Indicator Dot -->
                    <div class="absolute bottom-0 right-0 w-3.5 h-3.5 border-2 border-white rounded-full transition-colors duration-300"
                         :class="{
                            'bg-slate-300': status === 'idle',
                            'bg-amber-400': status === 'waiting',
                            'bg-emerald-500': status === 'active',
                            'bg-rose-500': status === 'closed'
                         }"></div>
                </div>
                <div class="flex flex-col">
                    <span class="font-bold text-slate-800 text-[17px] tracking-tight" x-text="statusText"></span>
                    <span class="text-[13px] font-medium transition-colors duration-300" 
                          :class="status === 'active' ? 'text-emerald-600' : 'text-slate-500'" 
                          x-text="status === 'active' ? 'Partner is online' : 'System status'"></span>
                </div>
            </div>

            <!-- Header Actions -->
            <div class="flex items-center gap-2 sm:gap-3">
                <template x-if="status === 'idle' || status === 'closed'">
                    <button @click="findUser()" class="flex items-center gap-2 px-5 py-2.5 bg-slate-900 text-white text-sm font-bold rounded-xl hover:bg-indigo-600 hover:shadow-lg hover:-translate-y-px transition-all duration-300">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                        <span class="hidden sm:inline">Start Matching</span>
                        <span class="sm:hidden">Start</span>
                    </button>
                </template>
                <template x-if="status === 'waiting'">
                    <button @click="cancelWait()" class="flex items-center gap-2 px-5 py-2.5 bg-rose-50 text-rose-600 border border-rose-200 text-sm font-bold rounded-xl hover:bg-rose-100 hover:text-rose-700 transition-all duration-300">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                        Cancel
                    </button>
                </template>
                <template x-if="status === 'active'">
                    <div class="flex items-center gap-2">
                        <button @click="leaveChat(); findUser()" class="flex items-center justify-center p-2.5 sm:px-4 sm:py-2.5 bg-amber-50 text-amber-600 border border-amber-200 text-sm font-bold rounded-xl hover:bg-amber-100 transition-all duration-300" title="Skip to Next">
                            <svg class="w-5 h-5 sm:mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 5l7 7-7 7M5 5l7 7-7 7"></path></svg>
                            <span class="hidden sm:inline">Skip</span>
                        </button>
                        <button @click="leaveChat()" class="flex items-center p-2.5 sm:px-4 sm:py-2.5 bg-slate-100 text-slate-600 border border-slate-200 text-sm font-bold rounded-xl hover:bg-rose-50 hover:text-rose-600 hover:border-rose-200 transition-all duration-300" title="End Chat">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        </button>
                    </div>
                </template>
            </div>
        </div>

        <!-- Chat Area Container -->
        <div class="flex-1 p-4 sm:p-6 overflow-y-auto chat-bg flex flex-col gap-4 custom-scrollbar z-0" id="chatContainer" x-ref="chatBox">
            <template x-if="status === 'idle'">
                <div class="m-auto flex flex-col items-center justify-center text-slate-500 max-w-sm text-center">
                    <div class="w-24 h-24 bg-white rounded-full shadow-sm border border-slate-100 flex items-center justify-center mb-6">
                        <svg class="w-12 h-12 text-indigo-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 8h2a2 2 0 012 2v6a2 2 0 01-2 2h-2v4l-4-4H9a1.994 1.994 0 01-1.414-.586m0 0L11 14h4a2 2 0 002-2V6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2v4l.586-.586z"></path></svg>
                    </div>
                    <p class="text-2xl font-bold text-slate-700 tracking-tight mb-2">Start a converstion</p>
                    <p class="text-slate-500 leading-relaxed">Click "Start Matching" to connect with a random partner and begin chatting securely.</p>
                </div>
            </template>

            <template x-if="status === 'waiting'">
                <div class="m-auto flex flex-col items-center justify-center text-indigo-600">
                    <div class="relative w-20 h-20 mb-6 bg-white rounded-full shadow-sm border border-slate-100 flex items-center justify-center">
                        <div class="w-10 h-10 border-4 border-indigo-100 border-t-indigo-500 rounded-full animate-spin"></div>
                    </div>
                    <p class="font-bold text-slate-700 text-lg tracking-wide mb-1">Looking for someone...</p>
                    <p class="text-sm text-slate-500">Please wait while we find a match.</p>
                </div>
            </template>

            <template x-if="status === 'active' || status === 'closed'">
                <div class="flex flex-col gap-4 pb-2 mt-auto justify-end min-h-full max-w-4xl mx-auto w-full">
                    
                    <div class="flex justify-center my-4">
                        <span class="px-3 py-1 bg-white border border-slate-200 shadow-sm rounded-full text-xs font-bold text-slate-500 uppercase tracking-widest">Chat Started</span>
                    </div>

                    <template x-for="msg in messages" :key="msg.id">
                        <div x-data="{ show: false, editing: false, editText: '' }" x-init="setTimeout(() => show = true, 50)" class="flex flex-col w-full transition-all duration-300 transform origin-bottom" 
                             :class="show ? 'opacity-100 translate-y-0 scale-100' : 'opacity-0 translate-y-4 scale-95'">
                            
                            <div class="flex w-full" :class="msg.sender_id === {{ auth()->id() }} ? 'justify-end' : 'justify-start'">
                                <div class="flex flex-col max-w-[85%] sm:max-w-[70%]">
                                    <div class="px-4 py-2.5 sm:px-5 sm:py-3 shadow-sm text-[15px] leading-relaxed break-words relative group flex flex-col gap-2"
                                         :class="msg.sender_id === {{ auth()->id() }} ? 'bg-indigo-600 text-white rounded-[20px] rounded-tr-sm' : 'bg-white border border-slate-200 text-slate-800 rounded-[20px] rounded-tl-sm'">
                                        
                                        <!-- Image Display -->
                                        <template x-if="msg.image_path">
                                            <div class="w-full max-w-sm rounded-[10px] overflow-hidden cursor-pointer" @click="window.open('/storage/' + msg.image_path, '_blank')">
                                                <img :src="'/storage/' + msg.image_path" loading="lazy" class="w-full h-auto object-cover hover:scale-[1.02] transition-transform duration-300">
                                            </div>
                                        </template>

                                        <!-- Text Display -->
                                        <template x-if="msg.message && msg.message.trim() !== ''">
                                            <div class="relative w-full">
                                                <template x-if="!editing && !msg.is_deleted">
                                                    <span x-text="msg.message" class="block"></span>
                                                </template>
                                                <template x-if="!editing && msg.is_deleted">
                                                    <span class="block italic opacity-75" :class="msg.sender_id === {{ auth()->id() }} ? 'text-indigo-200' : 'text-slate-400'" x-text="msg.message"></span>
                                                </template>
                                                <template x-if="editing">
                                                    <div class="flex flex-col gap-2 relative z-20">
                                                        <input type="text" x-model="editText" class="text-slate-800 bg-white rounded px-3 py-1.5 text-sm border-none shadow-inner focus:ring-2 focus:ring-indigo-300 w-full outline-none" @keydown.enter="updateMessageText(msg.id, editText); editing = false" @keydown.escape="editing = false">
                                                        <div class="flex gap-2 justify-end">
                                                            <button @click="editing = false" class="text-[11px] uppercase tracking-wider font-bold text-indigo-100 hover:text-white transition-colors">Cancel</button>
                                                            <button @click="updateMessageText(msg.id, editText); editing = false" class="text-[11px] uppercase tracking-wider font-bold bg-white text-indigo-600 px-3 py-1 rounded-md hover:bg-slate-50 transition-colors shadow-sm">Save</button>
                                                        </div>
                                                    </div>
                                                </template>
                                            </div>
                                        </template>

                                        <!-- Hover actions -->
                                        <template x-if="msg.sender_id == userId && !msg.is_deleted && status === 'active'">
                                            <div class="absolute -top-3 -top-3 sm:-top-4 left-0 sm:-left-3 opacity-0 group-hover:opacity-100 flex items-center gap-1 bg-white shadow-md border border-slate-200 rounded-lg p-1 z-30 transition-all duration-200 min-w-max">
                                                <button @click.stop="editing = true; editText = msg.message" class="text-slate-400 hover:text-indigo-600 p-1.5 rounded-md transition-colors bg-white shadow-sm hover:bg-slate-50 cursor-pointer pointer-events-auto" title="Edit">
                                                    <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path></svg>
                                                </button>
                                                <div class="w-px h-3.5 bg-slate-200"></div>
                                                <button @click.stop="deleteMessage(msg.id)" class="text-slate-400 hover:text-rose-600 p-1.5 rounded-md transition-colors bg-white shadow-sm hover:bg-slate-50 cursor-pointer pointer-events-auto" title="Delete">
                                                    <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                                </button>
                                            </div>
                                        </template>
                                    </div>
                                    <span class="text-[11px] font-semibold text-slate-400 mt-1.5 px-1.5 tracking-wider uppercase flex items-center gap-1" :class="msg.sender_id === {{ auth()->id() }} ? 'justify-end' : 'justify-start'">
                                        <span x-text="msg.sender.name"></span>
                                        <div class="w-1 h-1 rounded-full bg-slate-300"></div>
                                        <span x-text="formatTime(msg.created_at)"></span>
                                        <template x-if="msg.is_edited && !msg.is_deleted">
                                            <span class="lowercase opacity-75">(edited)</span>
                                        </template>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </template>
                    <template x-if="status === 'closed'">
                        <div class="flex justify-center my-6">
                            <span class="px-4 py-1.5 bg-slate-100 border border-slate-200 rounded-full text-xs font-bold text-slate-500 uppercase tracking-widest shadow-sm">Partner disconnected</span>
                        </div>
                    </template>
                </div>
            </template>
        </div>

        <!-- Input Area (Bottom Bar) -->
        <div class="px-4 py-3 sm:px-6 sm:py-4 bg-white/95 backdrop-blur-md border-t border-slate-200 transition-colors duration-300 z-20 flex-shrink-0 flex flex-col gap-2">
            
            <!-- Image Preview Banner -->
            <div x-show="imagePreview" x-transition class="flex items-center justify-between bg-slate-50 border border-slate-200 rounded-lg p-2 max-w-4xl mx-auto w-full">
                <div class="flex items-center gap-3">
                    <img :src="imagePreview" class="w-12 h-12 rounded object-cover border border-slate-300">
                    <span class="text-sm font-medium text-slate-600 truncate max-w-[150px] sm:max-w-xs" x-text="imageFile?.name"></span>
                </div>
                <button @click="clearImage()" type="button" class="p-1.5 bg-white text-slate-500 hover:text-rose-500 rounded-full border border-slate-200 shadow-sm transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
            </div>

            <form @submit.prevent="sendMessage()" class="flex items-center gap-2 sm:gap-3 relative max-w-4xl mx-auto w-full">
                <!-- Hidden file input -->
                <input type="file" x-ref="imageInput" @change="handleImageSelection" accept="image/png, image/jpeg, image/webp" class="hidden">

                <!-- Attachment Mock Icon -->
                <button type="button" @click="$refs.imageInput.click()" class="p-2 text-slate-400 hover:text-indigo-600 hover:bg-slate-100 rounded-full transition-colors flex-shrink-0" :disabled="status !== 'active' || isUploading">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13"></path></svg>
                </button>
                
                <input type="text" x-model="newMessage" :disabled="status !== 'active' || isUploading" placeholder="Type a message..." class="flex-1 bg-slate-50 border-none rounded-2xl focus:ring-2 focus:ring-indigo-100 focus:bg-white disabled:bg-slate-50 disabled:opacity-60 px-5 py-3 sm:py-3.5 text-slate-900 placeholder-slate-400 transition-all outline-none w-full shadow-inner text-base">
                
                <button type="submit" :disabled="status !== 'active' || (newMessage.trim() === '' && !imageFile) || isUploading" class="flex-shrink-0 w-11 h-11 sm:w-12 sm:h-12 flex items-center justify-center bg-indigo-600 text-white rounded-full hover:bg-indigo-700 disabled:opacity-40 disabled:hover:bg-indigo-600 disabled:cursor-not-allowed transition-all duration-300 shadow-md hover:shadow-lg hover:-translate-y-px">
                    <template x-if="!isUploading">
                        <svg class="w-5 h-5 ml-1 transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 19V5m0 0l-5 5m5-5l5 5"></path></svg>
                    </template>
                    <template x-if="isUploading">
                        <svg class="w-5 h-5 animate-spin" fill="none" stroke="currentColor" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                    </template>
                </button>
            </form>
        </div>

    </div>

</x-app-layout>
