<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>@yield('title', 'RandomChat - Application')</title>
        <meta name="description" content="RandomChat application backend. Connect and chat globally.">
        <link rel="canonical" href="{{ url()->current() }}" />

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased text-slate-800 bg-slate-50 overflow-hidden">
        <div class="h-screen w-full flex bg-slate-100" x-data="chatApp()" x-init="initApp()">
            <!-- Sidebar Navigation -->
            @include('layouts.navigation')

            <!-- Main Content Area -->
            <main class="flex-1 flex flex-col h-full overflow-hidden relative z-0">
                <!-- Mobile Header / Hamburger -->
                <div class="lg:hidden flex items-center justify-between bg-white/90 backdrop-blur-md border-b border-slate-200 px-5 py-3.5 shadow-sm z-30 flex-shrink-0">
                    <div class="flex items-center gap-3">
                        <x-application-logo class="w-8 h-8 fill-current text-indigo-600" />
                        <span class="font-extrabold text-lg tracking-tight text-slate-800">RandomChat</span>
                    </div>
                    <button @click="sidebarOpen = true" class="p-2 -mr-2 text-slate-500 hover:text-indigo-600 hover:bg-indigo-50 rounded-lg transition-colors focus:outline-none focus:ring-2 focus:ring-indigo-500">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M4 6h16M4 12h16M4 18h16"></path></svg>
                    </button>
                </div>
                
                <!-- Dynamic Content Container -->
                <div class="flex-1 h-full overflow-y-auto flex flex-col w-full bg-slate-50 custom-scrollbar">
                    {{ $slot }}
                </div>
            </main>

            <!-- Mobile Sidebar Overlay Backdrop -->
            <div x-show="sidebarOpen" 
                 x-transition:enter="transition-opacity ease-linear duration-300"
                 x-transition:enter-start="opacity-0" 
                 x-transition:enter-end="opacity-100"
                 x-transition:leave="transition-opacity ease-linear duration-300"
                 x-transition:leave-start="opacity-100" 
                 x-transition:leave-end="opacity-0"
                 class="fixed inset-0 bg-slate-900/50 backdrop-blur-sm z-40 lg:hidden"
                 @click="sidebarOpen = false">
            </div>
        </div>
        @stack('scripts')

        <script>
        // --- 1. Custom PJAX Client-Side Router ---
        window.isNavigating = false;
        
        window.spaNavigate = async function(url, isPopState = false) {
            if (window.isNavigating) return;
            window.isNavigating = true;

            try {
                let res = await fetch(url, { 
                    headers: { 'X-Requested-With': 'XMLHttpRequest' },
                    cache: 'no-store'
                });
                let html = await res.text();
                let parser = new DOMParser();
                let doc = parser.parseFromString(html, 'text/html');
                
                // Update <main> and <nav>
                let newMain = doc.querySelector('main');
                let newNav = doc.querySelector('nav');
                let oldMain = document.querySelector('main');
                let oldNav = document.querySelector('nav');
                
                if(newMain && oldMain) {
                    oldMain.innerHTML = newMain.innerHTML;
                }
                
                if(newNav && oldNav) {
                    oldNav.innerHTML = newNav.innerHTML;
                }
                
                if (!isPopState) {
                    window.history.pushState(null, '', url);
                }
                
                document.title = doc.title;
            } catch(e) {
                console.error("PJAX Error:", e);
                window.location.href = url; // Only fallback natively if it absolutely crashes
            } finally {
                window.isNavigating = false;
            }
        };

        // Intercept global clicks
        document.addEventListener('click', e => {
            let link = e.target.closest('a');
            
            // If it's a valid local link trying to navigate normally
            if (link && link.href && link.hostname === window.location.hostname && !link.href.includes('#') && link.getAttribute('target') !== '_blank') {
                if (e.ctrlKey || e.metaKey || e.shiftKey) return; 
                if (link.hasAttribute('download')) return;

                e.preventDefault();
                
                // Prevent duplicate navigation identical clicks causing history bouncing
                if (window.location.href === link.href) return;
                
                window.spaNavigate(link.href);
            }
        });

        // Handle Back/Forward browser buttons properly without duplicating pushStates
        window.addEventListener('popstate', (e) => {
            window.spaNavigate(window.location.href, true);
        });

        // --- 2. Global Alpine Chat State ---
        document.addEventListener('alpine:init', () => {
            Alpine.data('chatApp', () => ({
                sidebarOpen: false,
                status: localStorage.getItem('chat_status') || 'idle',
                chatId: localStorage.getItem('chat_id') || null,
                messages: [],
                newMessage: '',
                userId: {{ auth()->check() ? auth()->id() : 'null' }},
                userChannel: null,
                chatChannel: null,
                imageFile: null,
                imagePreview: null,
                isUploading: false,

                get statusText() {
                    if (this.status === 'idle') return 'Random Chat';
                    if (this.status === 'waiting') return 'Searching...';
                    if (this.status === 'active') return 'Connected! Say hi!';
                    if (this.status === 'closed') return 'Chat Ended.';
                },

                updateStatus(newStatus) {
                    this.status = newStatus;
                    localStorage.setItem('chat_status', newStatus);
                },

                initApp() {
                    if (!this.userId) return;

                    // Restore chat if page was reloaded heavily
                    if (this.status === 'active' && this.chatId) {
                        this.connectToChat(this.chatId);
                    } else if (this.status === 'waiting') {
                        // Resync UI if they refreshed while looping
                        this.findUser();
                    }

                    // Subscribe to personal channel to receive UserMatched events anytime anywhere!
                    if (!this.userChannel) {
                        this.userChannel = window.Echo.private(`user.${this.userId}`)
                            .listen('UserMatched', (e) => {
                                this.connectToChat(e.chatId);
                            });
                    }
                },

                findUser() {
                    this.updateStatus('waiting');
                    this.messages = [];
                    if (this.chatChannel) {
                        window.Echo.leaveChannel(`chat.${this.chatId}`);
                        this.chatChannel = null;
                    }

                    axios.post('/chat/find')
                        .then(res => {
                            if (res.data.chat_id) {
                                this.connectToChat(res.data.chat_id);
                            }
                        })
                        .catch(err => {
                            console.error(err);
                            this.updateStatus('idle');
                        });
                },

                cancelWait() {
                    axios.post('/chat/cancel').finally(() => {
                        this.updateStatus('idle');
                    });
                },

                connectToChat(chatId) {
                    this.chatId = chatId;
                    localStorage.setItem('chat_id', chatId);
                    this.updateStatus('active');
                    this.clearImage(); // clear previous uploads
                    
                    // Fetch previous messages (if any) to populate the global state
                    axios.get(`/chat/${chatId}/messages`).then(res => {
                        this.messages = res.data;
                        this.scrollToBottom();
                    }).catch(err => {
                        // If 403 or 404, we shouldn't be here
                        this.updateStatus('idle');
                        localStorage.removeItem('chat_id');
                    });

                    if (!this.chatChannel) {
                        this.chatChannel = window.Echo.private(`chat.${chatId}`)
                            .listen('MessageSent', (e) => {
                                if(e.message.sender_id !== this.userId) { // don't duplicate on own client
                                    this.messages.push(e.message);
                                    this.scrollToBottom();
                                }
                            })
                            .listen('PartnerDisconnected', (e) => {
                                this.updateStatus('closed');
                                window.Echo.leaveChannel(`chat.${this.chatId}`);
                                this.chatChannel = null;
                            })
                            .listen('MessageUpdated', (e) => {
                                const index = this.messages.findIndex(m => m.id === e.message.id);
                                if (index !== -1) {
                                    this.messages[index] = e.message;
                                }
                            })
                            .listen('MessageDeleted', (e) => {
                                const index = this.messages.findIndex(m => m.id === e.message.id);
                                if (index !== -1) {
                                    this.messages[index] = e.message;
                                }
                            });
                    }
                },

                handleImageSelection(e) {
                    const file = e.target.files[0];
                    if (!file) return;

                    if (file.size > 5 * 1024 * 1024) {
                        alert('Image must be less than 5MB');
                        return;
                    }

                    this.imageFile = file;
                    const reader = new FileReader();
                    reader.onload = (e) => {
                        this.imagePreview = e.target.result;
                    };
                    reader.readAsDataURL(file);
                },

                clearImage() {
                    this.imageFile = null;
                    this.imagePreview = null;
                    // Safely clear refs if they exist in the current DOM scope
                    if(this.$refs && this.$refs.imageInput) this.$refs.imageInput.value = '';
                },

                sendMessage() {
                    if (this.status !== 'active' || this.isUploading) return;
                    if (this.newMessage.trim() === '' && !this.imageFile) return;

                    this.isUploading = true;

                    let formData = new FormData();
                    formData.append('chat_id', this.chatId);
                    
                    if (this.newMessage.trim() !== '') {
                        formData.append('message', this.newMessage);
                    }
                    if (this.imageFile) {
                        formData.append('image', this.imageFile);
                    }

                    axios.post('/chat/message', formData, {
                        headers: { 'Content-Type': 'multipart/form-data' }
                    }).then(res => {
                        this.messages.push(res.data);
                        this.newMessage = '';
                        this.clearImage();
                        this.scrollToBottom();
                    }).catch(err => {
                        alert(err.response?.data?.error || 'Failed to send message.');
                    }).finally(() => {
                        this.isUploading = false;
                    });
                },

                updateMessageText(id, newText) {
                    if (this.status !== 'active') return;
                    if (newText.trim() === '') return;

                    axios.put(`/chat/message/${id}`, { message: newText })
                        .then(res => {
                            const index = this.messages.findIndex(m => m.id === id);
                            if (index !== -1) {
                                this.messages[index] = res.data;
                            }
                        }).catch(err => alert(err.response?.data?.error || 'Failed to update message.'));
                },

                deleteMessage(id) {
                    if (this.status !== 'active') return;
                    if (!confirm('Are you sure you want to delete this message?')) return;

                    axios.delete(`/chat/message/${id}`)
                        .then(res => {
                            const index = this.messages.findIndex(m => m.id === id);
                            if (index !== -1) {
                                this.messages[index] = res.data;
                            }
                        }).catch(err => alert(err.response?.data?.error || 'Failed to delete message.'));
                },
                
                formatTime(dateString) {
                    if (!dateString) return '';
                    const date = new Date(dateString);
                    return date.toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' });
                },

                leaveChat() {
                    if(this.status !== 'active') return;
                    
                    axios.post('/chat/leave', { chat_id: this.chatId }).then(() => {
                        this.updateStatus('closed');
                        localStorage.removeItem('chat_id');
                        if (this.chatChannel) {
                            window.Echo.leaveChannel(`chat.${this.chatId}`);
                            this.chatChannel = null;
                        }
                    });
                },

                scrollToBottom() {
                    setTimeout(() => {
                        const container = this.$refs.chatBox || document.getElementById('chatContainer');
                        if (container) {
                            container.scrollTop = container.scrollHeight;
                        }
                    }, 50);
                }
            }));
        });
        </script>
    </body>
</html>
