<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>3D Anatomy Simulation - AnatomyX</title>
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Outfit', 'sans-serif'],
                    },
                    colors: {
                        lumiver: '#06b6d4',
                        accent: '#8b5cf6',
                        dark: '#020617',
                    }
                }
            }
        }
    </script>
    <script src="https://unpkg.com/lucide@latest"></script>

    <style>
        body {
            background-color: #020617;
            margin: 0;
            overflow: hidden;
        }
        
        /* Force specific header styling for this page to be seamless */
        #navbar {
            background: rgba(2, 6, 23, 0.4) !important; /* Extremely transparent dark */
            backdrop-filter: blur(8px) !important;
            border-bottom: 1px solid rgba(255, 255, 255, 0.05) !important;
        }

        .simulation-container {
            position: absolute;
            top: 0;
            left: 0;
            width: 100vw;
            height: 100vh;
            z-index: 1; /* Behind header (header is z-50) */
            padding-top: 80px; /* Match header height (h-20) */
            box-sizing: border-box; /* Ensure padding doesn't add to total height */
        }
        
        iframe {
            width: 100%;
            height: 100%;
            border: none;
        }

        /* Sidebar styling */
        .sidebar {
            transition: transform 0.3s ease-in-out;
        }

        .sidebar.hidden-sidebar {
            transform: translateX(100%);
        }

        /* Custom scrollbar */
        .custom-scrollbar::-webkit-scrollbar {
            width: 6px;
        }

        .custom-scrollbar::-webkit-scrollbar-track {
            background: rgba(255, 255, 255, 0.05);
            border-radius: 10px;
        }

        .custom-scrollbar::-webkit-scrollbar-thumb {
            background: rgba(6, 182, 212, 0.5);
            border-radius: 10px;
        }

        .custom-scrollbar::-webkit-scrollbar-thumb:hover {
            background: rgba(6, 182, 212, 0.8);
        }

        /* Tab styling */
        .tab-btn.active {
            background: linear-gradient(135deg, rgba(6, 182, 212, 0.2), rgba(139, 92, 246, 0.2));
            border-color: rgba(6, 182, 212, 0.5);
            color: #06b6d4;
        }

        /* Note card colors */
        .note-cyan { border-left-color: #06b6d4; }
        .note-purple { border-left-color: #8b5cf6; }
        .note-pink { border-left-color: #ec4899; }
        .note-orange { border-left-color: #f97316; }
        .note-green { border-left-color: #10b981; }
        .note-yellow { border-left-color: #eab308; }
    </style>
</head>
<body class="text-slate-300 antialiased">

    <!-- Header (z-50) floats on top of simulation -->
    @include('partials.header')

    <!-- Full Screen Simulation -->
    <div class="simulation-container">
        <iframe 
            src="{{ asset('anatomy_app/index.html') }}" 
            allowfullscreen
            allow="autoplay; fullscreen; vr"
        ></iframe>
    </div>

    <!-- Optional HUD Overlay (z-40) -->
    <div class="absolute bottom-8 left-8 z-40 pointer-events-none">
        <div class="bg-slate-900/60 backdrop-blur-md p-4 rounded-xl border border-white/10 text-xs text-slate-400 shadow-lg">
            <div class="flex items-center gap-2 mb-2">
                <i data-lucide="mouse-pointer-2" class="w-4 h-4 text-cyan-400"></i>
                <span class="font-bold text-white uppercase tracking-wider">Kontrol</span>
            </div>
            <p>Klik Kiri & Geser: Rotasi</p>
            <p>Scroll: Zoom In/Out</p>
            <p>Klik Kanan & Geser: Pan</p>
        </div>
    </div>

    @auth
    <!-- Toggle Sidebar Button (z-40) -->
    <button 
        id="toggleSidebar" 
        class="fixed top-24 right-6 z-40 bg-gradient-to-br from-cyan-500/20 to-purple-500/20 backdrop-blur-md border border-cyan-400/30 text-cyan-300 p-3 rounded-full shadow-lg hover:shadow-cyan-500/50 transition-all duration-300 hover:scale-110 pointer-events-auto"
        onclick="toggleSidebar()"
    >
        <i data-lucide="panel-right-open" class="w-5 h-5"></i>
    </button>

    <!-- AI Chat Button (z-40) -->
    <button 
        id="aiChatButton" 
        class="fixed bottom-8 right-8 z-40 bg-gradient-to-br from-purple-500/30 to-pink-500/30 backdrop-blur-md border border-purple-400/40 text-white p-4 rounded-full shadow-2xl hover:shadow-purple-500/50 transition-all duration-300 hover:scale-110 pointer-events-auto group"
        onclick="toggleAIChat()"
        title="Ask AI Anatomy Assistant"
    >
        <i data-lucide="bot" class="w-6 h-6 group-hover:rotate-12 transition-transform"></i>
        <span class="absolute -top-1 -right-1 w-3 h-3 bg-green-400 rounded-full animate-pulse"></span>
    </button>

    <!-- AI Chat Modal (z-50) -->
    <div id="aiChatModal" class="hidden fixed inset-0 z-50 pointer-events-auto">
        <!-- Backdrop -->
        <div class="absolute inset-0 bg-black/60 backdrop-blur-sm" onclick="toggleAIChat()"></div>
        
        <!-- Chat Container -->
        <div id="aiChatContainer" class="absolute bottom-8 right-8 w-96 h-[600px] bg-slate-900/95 backdrop-blur-xl border border-purple-400/30 rounded-2xl shadow-2xl shadow-purple-500/20 flex flex-col overflow-hidden transition-all duration-300">
            <!-- Chat Header -->
            <div class="bg-gradient-to-r from-purple-600/20 to-pink-600/20 border-b border-purple-400/30 p-4 flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <div class="relative">
                        <div class="w-10 h-10 bg-gradient-to-br from-purple-500 to-pink-500 rounded-full flex items-center justify-center">
                            <i data-lucide="bot" class="w-5 h-5 text-white"></i>
                        </div>
                        <span class="absolute bottom-0 right-0 w-3 h-3 bg-green-400 border-2 border-slate-900 rounded-full"></span>
                    </div>
                    <div>
                        <h3 class="text-white font-semibold">AI Anatomy Assistant</h3>
                        <p class="text-xs text-purple-300">Ahli Anatomi • Online</p>
                    </div>
                </div>
                <div class="flex gap-1">
                    <button 
                        onclick="toggleMaximizeChat()" 
                        id="maximizeButton"
                        class="text-slate-400 hover:text-white transition-colors p-1 hover:bg-white/10 rounded-lg"
                        title="Maximize"
                    >
                        <i data-lucide="maximize-2" class="w-5 h-5"></i>
                    </button>
                    <button 
                        onclick="toggleAIChat()" 
                        class="text-slate-400 hover:text-white transition-colors p-1 hover:bg-white/10 rounded-lg"
                        title="Close"
                    >
                        <i data-lucide="x" class="w-5 h-5"></i>
                    </button>
                </div>
            </div>

            <!-- Chat Messages -->
            <div id="aiChatMessages" class="flex-1 overflow-y-auto custom-scrollbar p-4 space-y-4">
                <!-- Welcome Message -->
                <div class="flex gap-3">
                    <div class="w-8 h-8 bg-gradient-to-br from-purple-500 to-pink-500 rounded-full flex items-center justify-center flex-shrink-0">
                        <i data-lucide="bot" class="w-4 h-4 text-white"></i>
                    </div>
                    <div class="bg-slate-800/50 border border-purple-400/20 rounded-2xl rounded-tl-none p-3 max-w-[80%]">
                        <p class="text-sm text-slate-200">Halo! 👋 Saya AI Asisten Anatomi. Saya siap membantu Anda mempelajari anatomi manusia. Tanyakan apa saja tentang organ, sistem tubuh, atau terminologi anatomi!</p>
                    </div>
                </div>
            </div>

            <!-- Chat Input -->
            <div class="p-4 border-t border-purple-400/30 bg-slate-900/50">
                <div class="flex gap-2">
                    <input 
                        type="text" 
                        id="aiChatInput" 
                        placeholder="Tanyakan tentang anatomi..." 
                        class="flex-1 bg-slate-800/50 border border-slate-700 rounded-full px-4 py-2 text-sm text-white placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-purple-400/50"
                        onkeypress="if(event.key === 'Enter') sendAIMessage()"
                    >
                    <button 
                        onclick="sendAIMessage()" 
                        id="sendButton"
                        class="bg-gradient-to-r from-purple-500 to-pink-500 p-2 rounded-full hover:shadow-lg hover:shadow-purple-500/50 transition-all duration-300 disabled:opacity-50 disabled:cursor-not-allowed"
                    >
                        <i data-lucide="send" class="w-5 h-5 text-white"></i>
                    </button>
                </div>
                <!-- Quick Learning Path Buttons -->
                <div class="flex gap-2 mt-3 flex-wrap">
                    <button 
                        onclick="generateLearningPath('Sistem Kardiovaskular')"
                        class="flex-1 px-3 py-1.5 bg-slate-800/50 hover:bg-slate-700/50 border border-slate-700 rounded-lg text-xs text-slate-300 hover:text-white transition-all duration-200 flex items-center justify-center gap-1"
                    >
                        <i data-lucide="heart" class="w-3 h-3"></i>
                        Kardiovaskular
                    </button>
                    <button 
                        onclick="generateLearningPath('Sistem Saraf')"
                        class="flex-1 px-3 py-1.5 bg-slate-800/50 hover:bg-slate-700/50 border border-slate-700 rounded-lg text-xs text-slate-300 hover:text-white transition-all duration-200 flex items-center justify-center gap-1"
                    >
                        <i data-lucide="brain" class="w-3 h-3"></i>
                        Saraf
                    </button>
                    <button 
                        onclick="generateLearningPath('Sistem Pencernaan')"
                        class="flex-1 px-3 py-1.5 bg-slate-800/50 hover:bg-slate-700/50 border border-slate-700 rounded-lg text-xs text-slate-300 hover:text-white transition-all duration-200 flex items-center justify-center gap-1"
                    >
                        <i data-lucide="pill" class="w-3 h-3"></i>
                        Pencernaan
                    </button>
                </div>
                <p class="text-xs text-slate-500 mt-2 text-center">AI dapat membuat kesalahan. Verifikasi informasi penting.</p>
            </div>
        </div>
    </div>


    <!-- Sidebar for Notes & Tasks (z-40) -->
    <div id="sidebar" class="sidebar hidden-sidebar fixed top-20 right-0 h-[calc(100vh-80px)] w-96 bg-slate-900/95 backdrop-blur-xl border-l border-white/10 shadow-2xl z-40 pointer-events-auto transition-all duration-300">
        <div class="flex flex-col h-full">
            <!-- Sidebar Header with Close Button and Tabs -->
            <div class="p-4 border-b border-white/10">
                <div class="flex items-center justify-between mb-3">
                    <h3 class="text-white font-semibold text-lg">Learning Tools</h3>
                    <div class="flex gap-1">
                        <button 
                            onclick="toggleMaximizeSidebar()" 
                            id="maximizeSidebarButton"
                            class="text-slate-400 hover:text-white transition-colors p-1 hover:bg-white/10 rounded-lg"
                            title="Maximize"
                        >
                            <i data-lucide="maximize-2" class="w-5 h-5"></i>
                        </button>
                        <button 
                            onclick="toggleSidebar()" 
                            class="text-slate-400 hover:text-white transition-colors p-1 hover:bg-white/10 rounded-lg"
                            title="Close"
                        >
                            <i data-lucide="x" class="w-5 h-5"></i>
                        </button>
                    </div>
                </div>
                <div class="flex gap-2">
                    <button class="tab-btn active flex-1 px-4 py-2 rounded-lg border border-transparent transition-all duration-300" onclick="switchTab('notes')">
                        <i data-lucide="sticky-note" class="w-4 h-4 inline mr-2"></i>
                        Catatan
                    </button>
                    <button class="tab-btn flex-1 px-4 py-2 rounded-lg border border-transparent transition-all duration-300" onclick="switchTab('tasks')">
                        <i data-lucide="check-square" class="w-4 h-4 inline mr-2"></i>
                        Tugas
                    </button>
                </div>
            </div>

            <!-- Notes Tab Content -->
            <div id="notesTab" class="flex-1 flex flex-col overflow-hidden">
                <!-- Add Note Form -->
                <div class="p-4 border-b border-white/10">
                    <input 
                        type="text" 
                        id="noteTitle" 
                        placeholder="Judul catatan (opsional)" 
                        class="w-full bg-slate-800/50 border border-slate-700 rounded-lg px-3 py-2 text-sm text-white placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-cyan-400/50 mb-2"
                    >
                    <textarea 
                        id="noteContent" 
                        placeholder="Tulis catatan belajar Anda..." 
                        class="w-full bg-slate-800/50 border border-slate-700 rounded-lg px-3 py-2 text-sm text-white placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-cyan-400/50 resize-none"
                        rows="3"
                    ></textarea>
                    <div class="flex gap-2 mt-2">
                        <div class="relative flex-1">
                            <select id="noteColor" class="w-full appearance-none bg-slate-800/50 border border-slate-700 rounded-lg pl-3 pr-8 py-2 text-sm text-white focus:outline-none focus:ring-2 focus:ring-cyan-400/50 cursor-pointer">
                                <option value="cyan">🔵 Cyan</option>
                                <option value="purple">🟣 Purple</option>
                                <option value="pink">🩷 Pink</option>
                                <option value="orange">🟠 Orange</option>
                                <option value="green">🟢 Green</option>
                                <option value="yellow">🟡 Yellow</option>
                            </select>
                            <div class="absolute right-2 top-1/2 -translate-y-1/2 pointer-events-none">
                                <i data-lucide="chevron-down" class="w-4 h-4 text-slate-400"></i>
                            </div>
                        </div>
                        <button 
                            onclick="addNote()" 
                            class="bg-gradient-to-r from-cyan-500 to-purple-500 px-4 py-2 rounded-lg text-white font-medium hover:shadow-lg hover:shadow-cyan-500/50 transition-all duration-300"
                        >
                            <i data-lucide="plus" class="w-4 h-4 inline mr-1"></i>
                            Tambah
                        </button>
                    </div>
                </div>

                <!-- Notes List -->
                <div id="notesList" class="flex-1 overflow-y-auto custom-scrollbar p-4 space-y-3">
                    <!-- Notes will be dynamically loaded here -->
                </div>
            </div>

            <!-- Tasks Tab Content -->
            <div id="tasksTab" class="hidden flex-1 flex flex-col overflow-hidden">
                <!-- Add Task Form -->
                <div class="p-4 border-b border-white/10">
                    <div class="flex gap-2">
                        <input 
                            type="text" 
                            id="taskInput" 
                            placeholder="Tambah tugas belajar..." 
                            class="flex-1 bg-slate-800/50 border border-slate-700 rounded-lg px-3 py-2 text-sm text-white placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-cyan-400/50"
                        >
                        <button 
                            onclick="addTask()" 
                            class="bg-gradient-to-r from-cyan-500 to-purple-500 px-4 py-2 rounded-lg text-white font-medium hover:shadow-lg hover:shadow-cyan-500/50 transition-all duration-300"
                        >
                            <i data-lucide="plus" class="w-4 h-4"></i>
                        </button>
                    </div>
                </div>

                <!-- Tasks List -->
                <div id="tasksList" class="flex-1 overflow-y-auto custom-scrollbar p-4 space-y-2">
                    <!-- Tasks will be dynamically loaded here -->
                </div>
            </div>
        </div>
    </div>
    @endauth

    <script>
        lucide.createIcons();

        @auth
        const csrfToken = document.querySelector('meta[name="csrf-token"]').content;

        // Toggle Sidebar
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            sidebar.classList.toggle('hidden-sidebar');
            lucide.createIcons();
        }

        // Switch between Notes and Tasks tabs
        function switchTab(tab) {
            const notesTab = document.getElementById('notesTab');
            const tasksTab = document.getElementById('tasksTab');
            const tabButtons = document.querySelectorAll('.tab-btn');

            if (tab === 'notes') {
                notesTab.classList.remove('hidden');
                tasksTab.classList.add('hidden');
                tabButtons[0].classList.add('active');
                tabButtons[1].classList.remove('active');
            } else {
                notesTab.classList.add('hidden');
                tasksTab.classList.remove('hidden');
                tabButtons[0].classList.remove('active');
                tabButtons[1].classList.add('active');
            }
            lucide.createIcons();
        }

        // Toggle Maximize Sidebar
        let isSidebarMaximized = false;
        
        function toggleMaximizeSidebar() {
            const sidebar = document.getElementById('sidebar');
            const button = document.getElementById('maximizeSidebarButton');
            
            isSidebarMaximized = !isSidebarMaximized;
            
            if (isSidebarMaximized) {
                // Maximize to full screen (below navbar)
                sidebar.classList.remove('top-20', 'right-0', 'w-96', 'h-[calc(100vh-80px)]');
                sidebar.classList.add('top-20', 'left-0', 'right-0', 'bottom-0', 'w-auto', 'h-auto');
                button.title = 'Minimize';
            } else {
                // Minimize to normal size
                sidebar.classList.remove('top-20', 'left-0', 'right-0', 'bottom-0', 'w-auto', 'h-auto');
                sidebar.classList.add('top-20', 'right-0', 'w-96', 'h-[calc(100vh-80px)]');
                button.title = 'Maximize';
            }
            
            // Update icon
            const icon = button.querySelector('i');
            icon.setAttribute('data-lucide', isSidebarMaximized ? 'minimize-2' : 'maximize-2');
            lucide.createIcons();
        }

        // ===== NOTES FUNCTIONALITY =====
        async function loadNotes() {
            try {
                const response = await fetch('/anatomy-notes');
                const notes = await response.json();
                displayNotes(notes);
            } catch (error) {
                console.error('Error loading notes:', error);
            }
        }

        function displayNotes(notes) {
            const notesList = document.getElementById('notesList');
            
            if (notes.length === 0) {
                notesList.innerHTML = `
                    <div class="text-center py-8 text-slate-500">
                        <i data-lucide="sticky-note" class="w-12 h-12 mx-auto mb-2 opacity-30"></i>
                        <p>Belum ada catatan</p>
                    </div>
                `;
            } else {
                notesList.innerHTML = notes.map(note => `
                    <div class="bg-slate-800/50 border-l-4 note-${note.color} border-t border-r border-b border-slate-700 rounded-lg p-3 hover:bg-slate-800/70 transition-all duration-300">
                        ${note.title ? `<h4 class="font-semibold text-white mb-1">${escapeHtml(note.title)}</h4>` : ''}
                        <p class="text-sm text-slate-300 mb-2 whitespace-pre-wrap">${escapeHtml(note.content)}</p>
                        <div class="flex justify-between items-center text-xs text-slate-500">
                            <span>${new Date(note.created_at).toLocaleDateString('id-ID')}</span>
                            <button 
                                onclick="deleteNote(${note.id})" 
                                class="text-red-400 hover:text-red-300 transition-colors"
                            >
                                <i data-lucide="trash-2" class="w-4 h-4"></i>
                            </button>
                        </div>
                    </div>
                `).join('');
            }
            lucide.createIcons();
        }

        async function addNote() {
            const title = document.getElementById('noteTitle').value.trim();
            const content = document.getElementById('noteContent').value.trim();
            const color = document.getElementById('noteColor').value;

            if (!content) {
                alert('Konten catatan tidak boleh kosong!');
                return;
            }

            try {
                const response = await fetch('/anatomy-notes', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                    },
                    body: JSON.stringify({ title, content, color }),
                });

                if (response.ok) {
                    document.getElementById('noteTitle').value = '';
                    document.getElementById('noteContent').value = '';
                    document.getElementById('noteColor').value = 'cyan';
                    loadNotes();
                }
            } catch (error) {
                console.error('Error adding note:', error);
                alert('Gagal menambah catatan');
            }
        }

        async function deleteNote(noteId) {
            if (!confirm('Hapus catatan ini?')) return;

            try {
                const response = await fetch(`/anatomy-notes/${noteId}`, {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': csrfToken,
                    },
                });

                if (response.ok) {
                    loadNotes();
                }
            } catch (error) {
                console.error('Error deleting note:', error);
                alert('Gagal menghapus catatan');
            }
        }

        // ===== TASKS FUNCTIONALITY =====
        async function loadTasks() {
            try {
                const response = await fetch('/anatomy-tasks');
                const tasks = await response.json();
                displayTasks(tasks);
            } catch (error) {
                console.error('Error loading tasks:', error);
            }
        }

        function displayTasks(tasks) {
            const tasksList = document.getElementById('tasksList');
            
            if (tasks.length === 0) {
                tasksList.innerHTML = `
                    <div class="text-center py-8 text-slate-500">
                        <i data-lucide="check-square" class="w-12 h-12 mx-auto mb-2 opacity-30"></i>
                        <p>Belum ada tugas</p>
                    </div>
                `;
            } else {
                tasksList.innerHTML = tasks.map(task => `
                    <div class="bg-slate-800/50 border border-slate-700 rounded-lg overflow-hidden hover:bg-slate-800/70 transition-all duration-300 ${task.completed ? 'opacity-60' : ''}">
                        <div class="p-3">
                            <div class="flex items-start gap-3">
                                <button 
                                    onclick="toggleTask(${task.id})" 
                                    class="mt-1 flex-shrink-0"
                                >
                                    ${task.completed 
                                        ? '<i data-lucide="check-circle-2" class="w-5 h-5 text-green-400"></i>' 
                                        : '<i data-lucide="circle" class="w-5 h-5 text-slate-500"></i>'
                                    }
                                </button>
                                <div class="flex-1 min-w-0">
                                    <p class="text-sm font-medium ${task.completed ? 'line-through text-slate-500' : 'text-white'}">${escapeHtml(task.task)}</p>
                                    ${task.due_date ? `<span class="text-xs text-slate-500 mt-1 block">📅 ${new Date(task.due_date).toLocaleDateString('id-ID')}</span>` : ''}
                                    ${task.subtasks && task.subtasks.length > 0 ? `<span class="text-xs text-cyan-400 mt-1 block">${task.subtasks.filter(s => s.completed).length}/${task.subtasks.length} subtasks selesai</span>` : ''}
                                </div>
                                <div class="flex gap-1 flex-shrink-0">
                                    ${task.subtasks && task.subtasks.length > 0 ? `
                                        <button 
                                            onclick="toggleSubtasksList(${task.id})" 
                                            class="text-cyan-400 hover:text-cyan-300 transition-colors p-1"
                                            title="Toggle Subtasks"
                                        >
                                            <i data-lucide="chevron-down" class="w-4 h-4" id="subtask-chevron-${task.id}"></i>
                                        </button>
                                    ` : ''}
                                    <button 
                                        onclick="showAddSubtask(${task.id})" 
                                        class="text-slate-400 hover:text-white transition-colors p-1"
                                        title="Add Subtask"
                                    >
                                        <i data-lucide="list-plus" class="w-4 h-4"></i>
                                    </button>
                                    <button 
                                        onclick="deleteTask(${task.id})" 
                                        class="text-red-400 hover:text-red-300 transition-colors p-1"
                                    >
                                        <i data-lucide="trash-2" class="w-4 h-4"></i>
                                    </button>
                                </div>
                            </div>
                            
                            <!-- Add Subtask Input (Hidden by default) -->
                            <div id="add-subtask-${task.id}" class="hidden mt-3 pl-8">
                                <div class="flex gap-2">
                                    <input 
                                        type="text" 
                                        id="subtask-input-${task.id}"
                                        placeholder="Tambah subtask..."
                                        class="flex-1 bg-slate-900/50 border border-slate-700 rounded px-3 py-1.5 text-sm text-white focus:outline-none focus:ring-2 focus:ring-cyan-400/50"
                                        onkeypress="if(event.key === 'Enter') addSubtask(${task.id})"
                                    >
                                    <button 
                                        onclick="addSubtask(${task.id})"
                                        class="bg-cyan-500 hover:bg-cyan-600 px-3 py-1.5 rounded text-white text-sm transition-colors">
                                        <i data-lucide="plus" class="w-4 h-4"></i>
                                    </button>
                                    <button 
                                        onclick="hideAddSubtask(${task.id})"
                                        class="bg-slate-700 hover:bg-slate-600 px-3 py-1.5 rounded text-white text-sm transition-colors">
                                        <i data-lucide="x" class="w-4 h-4"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Subtasks List (Hidden by default) -->
                        ${task.subtasks && task.subtasks.length > 0 ? `
                            <div id="subtasks-${task.id}" class="hidden bg-slate-900/30 border-t border-slate-700/50 p-3 pl-11 space-y-2">
                                ${task.subtasks.map(subtask => `
                                    <div class="flex items-center gap-2 group">
                                        <button 
                                            onclick="toggleSubtask(${subtask.id})"
                                            class="flex-shrink-0"
                                        >
                                            ${subtask.completed 
                                                ? '<i data-lucide="check-square" class="w-4 h-4 text-green-400"></i>' 
                                                : '<i data-lucide="square" class="w-4 h-4 text-slate-500"></i>'
                                            }
                                        </button>
                                        <span class="flex-1 text-xs ${subtask.completed ? 'line-through text-slate-500' : 'text-slate-300'}">${escapeHtml(subtask.subtask)}</span>
                                        <button 
                                            onclick="deleteSubtask(${subtask.id})"
                                            class="opacity-0 group-hover:opacity-100 text-red-400 hover:text-red-300 transition-all flex-shrink-0"
                                        >
                                            <i data-lucide="x" class="w-3 h-3"></i>
                                        </button>
                                    </div>
                                `).join('')}
                            </div>
                        ` : ''}
                    </div>
                `).join('');
            }
            lucide.createIcons();
        }

        async function addTask() {
            const taskInput = document.getElementById('taskInput');
            const task = taskInput.value.trim();

            if (!task) {
                alert('Tugas tidak boleh kosong!');
                return;
            }

            try {
                const response = await fetch('/anatomy-tasks', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                    },
                    body: JSON.stringify({ task }),
                });

                if (response.ok) {
                    taskInput.value = '';
                    loadTasks();
                }
            } catch (error) {
                console.error('Error adding task:', error);
                alert('Gagal menambah tugas');
            }
        }

        async function toggleTask(taskId) {
            try {
                const response = await fetch(`/anatomy-tasks/${taskId}/toggle`, {
                    method: 'PATCH',
                    headers: {
                        'X-CSRF-TOKEN': csrfToken,
                    },
                });

                if (response.ok) {
                    loadTasks();
                }
            } catch (error) {
                console.error('Error toggling task:', error);
            }
        }

        async function deleteTask(taskId) {
            if (!confirm('Hapus tugas ini?')) return;

            try {
                const response = await fetch(`/anatomy-tasks/${taskId}`, {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': csrfToken,
                    },
                });

                if (response.ok) {
                    loadTasks();
                }
            } catch (error) {
                console.error('Error deleting task:', error);
                alert('Gagal menghapus tugas');
            }
        }

        // ===== SUBTASK FUNCTIONS =====
        function showAddSubtask(taskId) {
            const addSubtaskDiv = document.getElementById(`add-subtask-${taskId}`);
            addSubtaskDiv.classList.remove('hidden');
            document.getElementById(`subtask-input-${taskId}`).focus();
            lucide.createIcons();
        }

        function hideAddSubtask(taskId) {
            const addSubtaskDiv = document.getElementById(`add-subtask-${taskId}`);
            const input = document.getElementById(`subtask-input-${taskId}`);
            addSubtaskDiv.classList.add('hidden');
            input.value = '';
        }

        async function addSubtask(taskId) {
            const input = document.getElementById(`subtask-input-${taskId}`);
            const subtask = input.value.trim();

            if (!subtask) {
                alert('Subtask tidak boleh kosong!');
                return;
            }

            try {
                const response = await fetch(`/anatomy-tasks/${taskId}/subtasks`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                    },
                    body: JSON.stringify({ subtask }),
                });

                if (response.ok) {
                    input.value = '';
                    hideAddSubtask(taskId);
                    loadTasks();
                }
            } catch (error) {
                console.error('Error adding subtask:', error);
                alert('Gagal menambah subtask');
            }
        }

        async function toggleSubtask(subtaskId) {
            try {
                const response = await fetch(`/anatomy-subtasks/${subtaskId}/toggle`, {
                    method: 'PATCH',
                    headers: {
                        'X-CSRF-TOKEN': csrfToken,
                    },
                });

                if (response.ok) {
                    loadTasks();
                }
            } catch (error) {
                console.error('Error toggling subtask:', error);
            }
        }

        async function deleteSubtask(subtaskId) {
            if (!confirm('Hapus subtask ini?')) return;

            try {
                const response = await fetch(`/anatomy-subtasks/${subtaskId}`, {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': csrfToken,
                    },
                });

                if (response.ok) {
                    loadTasks();
                }
            } catch (error) {
                console.error('Error deleting subtask:', error);
                alert('Gagal menghapus subtask');
            }
        }

        function toggleSubtasksList(taskId) {
            const subtasksList = document.getElementById(`subtasks-${taskId}`);
            const chevron = document.getElementById(`subtask-chevron-${taskId}`);
            
            if (subtasksList) {
                subtasksList.classList.toggle('hidden');
                if (chevron) {
                    if (subtasksList.classList.contains('hidden')) {
                        chevron.style.transform = 'rotate(0deg)';
                    } else {
                        chevron.style.transform = 'rotate(180deg)';
                    }
                }
            }
        }


        // Utility function to escape HTML
        function escapeHtml(text) {
            const div = document.createElement('div');
            div.textContent = text;
            return div.innerHTML;
        }

        // ===== AI CHAT FUNCTIONALITY =====
        let isChatMaximized = false;
        
        function toggleAIChat() {
            const modal = document.getElementById('aiChatModal');
            modal.classList.toggle('hidden');
            
            if (!modal.classList.contains('hidden')) {
                document.getElementById('aiChatInput').focus();
            }
            lucide.createIcons();
        }

        function toggleMaximizeChat() {
            const container = document.getElementById('aiChatContainer');
            const button = document.getElementById('maximizeButton');
            
            isChatMaximized = !isChatMaximized;
            
            if (isChatMaximized) {
                // Maximize to full screen (below navbar)
                container.classList.remove('bottom-8', 'right-8', 'w-96', 'h-[600px]', 'rounded-2xl');
                container.classList.add('top-24', 'left-4', 'right-4', 'bottom-4', 'w-auto', 'h-auto', 'rounded-xl');
                button.title = 'Minimize';
            } else {
                // Minimize to normal size
                container.classList.remove('top-24', 'left-4', 'right-4', 'bottom-4', 'w-auto', 'h-auto', 'rounded-xl');
                container.classList.add('bottom-8', 'right-8', 'w-96', 'h-[600px]', 'rounded-2xl');
                button.title = 'Maximize';
            }
            
            // Update icon
            const icon = button.querySelector('i');
            icon.setAttribute('data-lucide', isChatMaximized ? 'minimize-2' : 'maximize-2');
            lucide.createIcons();
        }

        async function sendAIMessage() {
            const input = document.getElementById('aiChatInput');
            const message = input.value.trim();
            
            if (!message) return;
            
            // Add user message to chat
            addMessageToChat(message, 'user');
            input.value = '';
            
            // Disable input while waiting
            const sendButton = document.getElementById('sendButton');
            input.disabled = true;
            sendButton.disabled = true;
            
            // Add loading message
            const loadingId = addMessageToChat('Sedang berpikir...', 'ai', true);
            
            try {
                const response = await fetch('/ai-chat', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                    },
                    body: JSON.stringify({ message }),
                });
                
                const data = await response.json();
                
                // Remove loading message
                document.getElementById(loadingId)?.remove();
                
                if (data.response) {
                    const messageId = addMessageToChat(data.response, 'ai');
                    
                    // Check if the response contains a learning path/task list
                    if (isLearningPathResponse(data.response)) {
                        addTasksButton(messageId, data.response);
                    }
                } else if (data.error) {
                    addMessageToChat('Maaf, terjadi kesalahan: ' + data.error, 'ai', false, true);
                }
            } catch (error) {
                // Remove loading message
                document.getElementById(loadingId)?.remove();
                addMessageToChat('Maaf, tidak dapat terhubung ke server AI. Pastikan API key sudah dikonfigurasi.', 'ai', false, true);
                console.error('AI Chat error:', error);
            } finally {
                // Re-enable input
                input.disabled = false;
                sendButton.disabled = false;
                input.focus();
                lucide.createIcons();
            }
        }

        function addMessageToChat(message, sender, isLoading = false, isError = false) {
            const messagesContainer = document.getElementById('aiChatMessages');
            const messageId = 'msg-' + Date.now();
            
            let messageHTML = '';
            
            if (sender === 'user') {
                messageHTML = `
                    <div class="flex gap-3 justify-end" id="${messageId}">
                        <div class="bg-gradient-to-r from-purple-600/40 to-pink-600/40 border border-purple-400/30 rounded-2xl rounded-tr-none p-3 max-w-[80%]">
                            <p class="text-sm text-white">${escapeHtml(message)}</p>
                        </div>
                        <div class="w-8 h-8 bg-gradient-to-br from-cyan-500 to-blue-500 rounded-full flex items-center justify-center flex-shrink-0">
                            <i data-lucide="user" class="w-4 h-4 text-white"></i>
                        </div>
                    </div>
                `;
            } else {
                const loadingClass = isLoading ? 'animate-pulse' : '';
                const errorClass = isError ? 'border-red-400/30 bg-red-900/20' : 'border-purple-400/20 bg-slate-800/50';
                messageHTML = `
                    <div class="flex gap-3" id="${messageId}" data-original-text="${escapeHtml(message)}">
                        <div class="w-8 h-8 bg-gradient-to-br from-purple-500 to-pink-500 rounded-full flex items-center justify-center flex-shrink-0">
                            <i data-lucide="bot" class="w-4 h-4 text-white"></i>
                        </div>
                        <div class="${errorClass} border rounded-2xl rounded-tl-none p-3 max-w-[80%] ${loadingClass}">
                            <div class="text-sm text-slate-200 formatted-text">${isLoading || isError ? escapeHtml(message) : parseAIText(message)}</div>
                        </div>
                    </div>
                `;
            }
            
            messagesContainer.insertAdjacentHTML('beforeend', messageHTML);
            messagesContainer.scrollTop = messagesContainer.scrollHeight;
            lucide.createIcons();
            
            return messageId;
        }

        // Parse AI text to format markdown-like syntax
        function parseAIText(text) {
            let html = text;
            
            // First, protect code blocks from other processing
            const codeBlocks = [];
            html = html.replace(/```(.+?)```/gs, function(match, content) {
                codeBlocks.push(content);
                return `__CODEBLOCK_${codeBlocks.length - 1}__`;
            });
            
            // Convert inline code `code` (before other inline formatting)
            const inlineCodes = [];
            html = html.replace(/`(.+?)`/g, function(match, content) {
                inlineCodes.push(content);
                return `__INLINECODE_${inlineCodes.length - 1}__`;
            });
            
            // Convert **bold** to <strong>
            html = html.replace(/\*\*(.+?)\*\*/g, '<strong class="font-bold text-white">$1</strong>');
            
            // Convert *italic* to <em> (be careful not to match ** or bullets)
            html = html.replace(/(?<!\*)\*(?!\*)(.+?)(?<!\*)\*(?!\*)/g, '<em class="italic">$1</em>');
            
            // Convert ### Heading to <h3>
            html = html.replace(/^### (.+)$/gm, '<h3 class="font-bold text-purple-300 text-base mt-3 mb-2">$1</h3>');
            
            // Convert ## Heading to <h2>
            html = html.replace(/^## (.+)$/gm, '<h2 class="font-bold text-purple-200 text-lg mt-3 mb-2">$1</h2>');
            
            // Convert numbered lists (1. 2. 3. etc) - content can now have HTML tags
            html = html.replace(/^(\d+)\.\s+(.+)$/gm, function(match, num, content) {
                return `<div class="flex gap-2 my-1"><span class="font-bold text-cyan-400 flex-shrink-0">${num}.</span><span>${content}</span></div>`;
            });
            
            // Convert bullet points (-, *, •) - content can now have HTML tags
            html = html.replace(/^[\-•]\s+(.+)$/gm, function(match, content) {
                return `<div class="flex gap-2 my-1"><span class="text-cyan-400 flex-shrink-0">•</span><span>${content}</span></div>`;
            });
            
            // Restore code blocks
            codeBlocks.forEach((content, index) => {
                html = html.replace(`__CODEBLOCK_${index}__`, `<code class="bg-slate-900/50 px-2 py-1 rounded text-cyan-300 text-xs font-mono block my-2 whitespace-pre-wrap">${content}</code>`);
            });
            
            // Restore inline code
            inlineCodes.forEach((content, index) => {
                html = html.replace(`__INLINECODE_${index}__`, `<code class="bg-slate-900/50 px-1.5 py-0.5 rounded text-cyan-300 text-xs font-mono">${content}</code>`);
            });
            
            // Convert line breaks to <br> (split by paragraph)
            html = html.split('\n\n').map(paragraph => {
                // Don't wrap if it's already a formatted element
                if (paragraph.startsWith('<')) {
                    return paragraph;
                }
                return '<p class="mb-2">' + paragraph.replace(/\n/g, '<br>') + '</p>';
            }).join('');
            
            return html;
        }

        // ===== LEARNING PATH GENERATION =====
        function generateLearningPath(topic) {
            const prompt = `Buatkan rencana belajar (learning path) untuk mempelajari ${topic}. Buat daftar tugas yang harus diselesaikan secara berurutan. Format setiap tugas sebagai daftar bernomor dengan format:

1. [Nama tugas singkat]
2. [Nama tugas singkat]
dst.

Buat 5-8 tugas yang jelas dan spesifik untuk mempelajari topik ini.`;
            
            document.getElementById('aiChatInput').value = prompt;
            sendAIMessage();
        }

        function isLearningPathResponse(text) {
            // Check if response contains numbered list (learning path indicator)
            const hasNumberedList = /^\d+\.\s+.+$/m.test(text);
            const hasLearningKeywords = /belajar|tugas|learning|path|rencana/i.test(text);
            return hasNumberedList && text.split('\n').filter(line => /^\d+\.\s+/.test(line)).length >= 3;
        }

        function addTasksButton(messageId, responseText) {
            const messageElement = document.getElementById(messageId);
            if (!messageElement) return;
            
            const buttonHTML = `
                <div class="mt-3 pt-3 border-t border-purple-400/20">
                    <button 
                        onclick="extractAndAddTasks('${messageId}')"
                        class="w-full bg-gradient-to-r from-cyan-500 to-purple-500 px-4 py-2 rounded-lg text-white text-sm font-medium hover:shadow-lg hover:shadow-cyan-500/50 transition-all duration-300 flex items-center justify-center gap-2"
                    >
                        <i data-lucide="list-plus" class="w-4 h-4"></i>
                        Tambahkan Semua ke Daftar Tugas
                    </button>
                </div>
            `;
            
            const contentDiv = messageElement.querySelector('.formatted-text');
            if (contentDiv) {
                contentDiv.insertAdjacentHTML('afterend', buttonHTML);
                lucide.createIcons();
            }
        }

        async function extractAndAddTasks(messageId) {
            const messageElement = document.getElementById(messageId);
            if (!messageElement) return;
            
            // Get original text from data attribute (before HTML parsing)
            const originalText = messageElement.getAttribute('data-original-text');
            if (!originalText) {
                alert('Tidak dapat menemukan teks asli');
                return;
            }
            
            // Decode HTML entities
            const textarea = document.createElement('textarea');
            textarea.innerHTML = originalText;
            const text = textarea.value;
            
            // Extract numbered tasks
            const taskRegex = /^\d+\.\s+(.+)$/gm;
            const matches = [...text.matchAll(taskRegex)];
            
            if (matches.length === 0) {
                alert('Tidak ada tugas yang ditemukan dalam format yang benar');
                return;
            }
            
            let addedCount = 0;
            const button = messageElement.querySelector('button');
            button.disabled = true;
            button.innerHTML = '<i data-lucide="loader" class="w-4 h-4 animate-spin"></i> Menambahkan...';
            lucide.createIcons();
            
            for (const match of matches) {
                const taskText = match[1].trim();
                
                try {
                    const response = await fetch('/anatomy-tasks', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': csrfToken,
                        },
                        body: JSON.stringify({
                            task: taskText,
                            completed: false
                        }),
                    });
                    
                    if (response.ok) {
                        addedCount++;
                    }
                } catch (error) {
                    console.error('Error adding task:', error);
                }
            }
            
            // Update button to show success
            button.innerHTML = `<i data-lucide="check" class="w-4 h-4"></i> ${addedCount} Tugas Ditambahkan!`;
            button.classList.remove('from-cyan-500', 'to-purple-500');
            button.classList.add('from-green-500', 'to-green-600');
            lucide.createIcons();
            
            // Reload tasks to show new items
            loadTasks();
            
            // Switch to tasks tab
            switchTab('tasks');
            
            // Show notification
            setTimeout(() => {
                alert(`✅ Berhasil menambahkan ${addedCount} tugas ke daftar Anda!`);
            }, 500);
        }

        // Load notes and tasks on page load
        loadNotes();
        loadTasks();

        // Allow Enter key to add note/task
        document.getElementById('taskInput').addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                addTask();
            }
        });
        @endauth
    </script>
</body>
</html>
