<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ $thread->title }}
        </h2>
    </x-slot>

    <div class="p-6 space-y-6">
        {{-- Info Thread --}}
        <div class="bg-white dark:bg-gray-800 shadow rounded-lg p-4 space-y-4">
            <p class="text-gray-600 dark:text-gray-400">
                Diposting oleh 
                <a href="{{ route('users.show', $thread->user) }}" class="font-semibold text-indigo-600 hover:underline">
                    {{ $thread->user->name }}
                </a>
                di kategori 
                <span class="text-indigo-600">{{ $thread->category->name }}</span>
                <span class="text-sm text-gray-500">· {{ $thread->created_at->diffForHumans() }}</span>
            </p>

            {{-- Isi body --}}
            <div class="prose dark:prose-invert max-w-none">
                {!! nl2br(e($thread->body)) !!}
            </div>

            {{-- Preview File/Gambar kalau ada --}}
            @if ($thread->file)
                <div class="mt-4">
                    @if (Str::endsWith(strtolower($thread->file), ['.jpg', '.jpeg', '.png', '.gif', '.webp']))
                        <img src="{{ asset('storage/' . $thread->file) }}" 
                             alt="Preview {{ $thread->title }}" 
                             class="rounded-lg shadow-md max-h-[500px] w-full object-contain border border-gray-200 dark:border-gray-700">
                    @else
                        <a href="{{ asset('storage/' . $thread->file) }}" target="_blank"
                           class="inline-flex items-center gap-2 px-3 py-1.5 bg-gray-100 dark:bg-gray-700 
                                  text-gray-800 dark:text-gray-200 rounded-lg shadow-sm hover:bg-gray-200 
                                  dark:hover:bg-gray-600 transition text-sm">
                            📂 Lihat / Download File
                        </a>
                    @endif
                </div>
            @endif

            {{-- Tombol Favorite --}}
            <div class="mt-4">
                @auth
                    @if(auth()->user()->favorites->contains($thread->id))
                        <form action="{{ route('threads.unfavorite', $thread) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" 
                                class="px-4 py-2 bg-red-500 text-white rounded-lg hover:bg-red-600 transition">
                                ❤️ Hapus dari Favorit
                            </button>
                        </form>
                    @else
                        <form action="{{ route('threads.favorite', $thread) }}" method="POST">
                            @csrf
                            <button type="submit" 
                                class="px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition">
                                🤍 Tambah ke Favorit
                            </button>
                        </form>
                    @endif
                @endauth
            </div>
        </div>

        {{-- Komentar --}}
        <div class="mt-8">
            <h3 class="text-lg font-semibold text-gray-800 dark:text-gray-200 mb-4">Komentar</h3>

            {{-- Notifikasi Sentimen --}}
            <div id="sentiment-notif" class="hidden mb-4 rounded-xl p-4 flex items-start gap-3 border">
                <span id="notif-icon" class="text-xl flex-shrink-0 mt-0.5"></span>
                <div class="flex-1">
                    <p id="notif-title" class="text-sm font-semibold"></p>
                    <p id="notif-msg"   class="text-sm mt-0.5"></p>
                    <p id="notif-quote" class="text-xs italic mt-1 text-gray-400 hidden"></p>
                </div>
                <button onclick="tutupNotif()" class="text-gray-400 hover:text-gray-600 text-lg leading-none">&times;</button>
            </div>

            {{-- Daftar Komentar --}}
            <div class="space-y-4" id="comment-list">
                @forelse ($thread->comments as $comment)
                    <div class="flex gap-3 p-4 bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700"
                         id="comment-{{ $comment->id }}">
                        {{-- Avatar Komentator --}}
                        @if ($comment->user->avatar)
                            <img src="{{ asset('storage/' . $comment->user->avatar) }}" alt="{{ $comment->user->name }}"
                                 class="w-10 h-10 rounded-full object-cover shadow-md">
                        @else
                            <div class="w-10 h-10 rounded-full bg-gradient-to-r from-indigo-500 to-purple-500 
                                        flex items-center justify-center text-white font-bold">
                                {{ strtoupper(substr($comment->user->name, 0, 1)) }}
                            </div>
                        @endif

                        {{-- Isi Komentar --}}
                        <div class="flex-1">
                            <div class="flex items-center justify-between">
                            <p class="text-sm font-medium text-gray-900 dark:text-gray-100">
                                <a href="{{ route('users.show', $comment->user) }}" class="hover:underline hover:text-indigo-600">
                                    {{ $comment->user->name }}
                                </a>
                            </p>
                                <div class="flex items-center gap-3">
                                    <span class="text-xs text-gray-500">{{ $comment->created_at->diffForHumans() }}</span>
                                    {{-- Tombol hapus: muncul untuk pemilik komentar atau owner thread --}}
                                    @auth
                                    @if(auth()->id() === $comment->user_id || auth()->id() === $thread->user_id || auth()->user()->role === 'owner')
                                            <button onclick="hapusKomentar({{ $comment->id }})"
                                                    class="text-xs text-red-400 hover:text-red-600 transition">
                                                🗑️ Hapus
                                            </button>
                                        @endif

                                        @if(auth()->user()->role === 'owner' && auth()->id() !== $comment->user_id)
                                            <button onclick="bukaSanksiModal({{ $comment->user_id }}, '{{ $comment->user->name }}')"
                                                    class="text-xs text-orange-500 hover:text-orange-700 transition">
                                                ⚠️ Sanksi
                                            </button>
                                        @endif
                                    @endauth
                                </div>
                            </div>
                            <p class="mt-1 text-gray-700 dark:text-gray-300">{{ $comment->body }}</p>
                        </div>
                    </div>
                @empty
                    <p class="text-gray-500 dark:text-gray-400 italic" id="empty-state">
                        Belum ada komentar. Jadilah yang pertama! 🚀
                    </p>
                @endforelse
            </div>

            {{-- Form Tambah Komentar --}}
            @auth
                <form id="comment-form" class="mt-6" onsubmit="kirimKomentar(event)">
                    @csrf
                    <textarea
                        id="comment-body"
                        name="body"
                        rows="3"
                        maxlength="500"
                        class="w-full rounded-xl border-gray-300 dark:border-gray-700 
                               dark:bg-gray-900 dark:text-gray-200 focus:ring-2 focus:ring-indigo-500"
                        placeholder="Tulis komentar kamu..."></textarea>

                    <div class="flex items-center justify-between mt-3">
                        <span id="char-count" class="text-xs text-gray-400">0 / 500</span>
                        <button type="submit" id="submit-btn"
                                class="px-5 py-2 bg-indigo-600 hover:bg-indigo-700 text-white font-medium 
                                       rounded-lg shadow transition disabled:opacity-50 disabled:cursor-not-allowed">
                            Kirim 💬
                        </button>
                    </div>

                    <p id="analyzing-text" class="hidden text-sm text-gray-400 mt-2">
                        ⏳ Sedang menganalisis komentar...
                    </p>
                </form>
            @else
                <p class="text-sm text-gray-500 mt-4">
                    <a href="{{ route('login') }}" class="text-indigo-600 hover:underline">Login</a> untuk menulis komentar.
                </p>
            @endauth
        </div>
    </div>

    @auth
    <script>
        const STORE_URL = "{{ route('comments.store', $thread) }}";
        const CSRF      = "{{ csrf_token() }}";

        // Hitung karakter
        document.getElementById('comment-body').addEventListener('input', function () {
            document.getElementById('char-count').textContent = this.value.length + ' / 500';
        });

        async function kirimKomentar(e) {
            e.preventDefault();

            const textarea  = document.getElementById('comment-body');
            const submitBtn = document.getElementById('submit-btn');
            const analyzing = document.getElementById('analyzing-text');
            const body      = textarea.value.trim();

            if (!body) return;

            submitBtn.disabled = true;
            analyzing.classList.remove('hidden');
            tutupNotif();

            try {
                const res = await fetch(STORE_URL, {
                    method: 'POST',
                    headers: {
                        'Content-Type' : 'application/json',
                        'X-CSRF-TOKEN' : CSRF,
                        'Accept'       : 'application/json',
                    },
                    body: JSON.stringify({ body }),
                });

                const data = await res.json();

                if (data.status === 'rejected') {
                    tampilNotif('danger', '🚫 Komentar Tidak Dapat Dikirim', data.message, body);

                } else if (data.status === 'review') {
                    tampilNotif('warning', '⚠️ Komentar Perlu Ditinjau',
                        'Komentar kamu bersifat ambigu dan sedang ditinjau moderator.', body);
                    tambahKomentar(data.comment, true);
                    textarea.value = '';
                    document.getElementById('char-count').textContent = '0 / 500';

                } else {
                    tambahKomentar(data.comment, false);
                    textarea.value = '';
                    document.getElementById('char-count').textContent = '0 / 500';
                }

            } catch (err) {
                console.error(err);
                tampilNotif('warning', '⚠️ Terjadi Kesalahan',
                    'Gagal mengirim komentar. Coba beberapa saat lagi.', null);
            } finally {
                submitBtn.disabled = false;
                analyzing.classList.add('hidden');
            }
        }

        function tambahKomentar(comment, isReview) {
            const empty = document.getElementById('empty-state');
            if (empty) empty.remove();

            const avatar = comment.user.avatar
                ? `<img src="${comment.user.avatar}" alt="${esc(comment.user.name)}"
                       class="w-10 h-10 rounded-full object-cover shadow-md">`
                : `<div class="w-10 h-10 rounded-full bg-gradient-to-r from-indigo-500 to-purple-500
                               flex items-center justify-center text-white font-bold">
                       ${esc(comment.user.initial)}
                   </div>`;

            const reviewBadge = isReview
                ? `<span class="ml-2 text-xs bg-yellow-100 text-yellow-700 px-2 py-0.5 rounded-full">
                       Menunggu Tinjauan
                   </span>`
                : '';

            const borderClass = isReview
                ? 'border-yellow-300 dark:border-yellow-600'
                : 'border-gray-200 dark:border-gray-700';

            const html = `
                <div class="flex gap-3 p-4 bg-white dark:bg-gray-800 rounded-xl shadow-sm border ${borderClass}"
                     id="comment-${comment.id}" style="animation: fadeIn .3s ease">
                    ${avatar}
                    <div class="flex-1">
                        <div class="flex items-center justify-between">
                        <p class="text-sm font-medium text-gray-900 dark:text-gray-100">
                            <a href="/users/${comment.user.id}" class="hover:underline hover:text-indigo-600">${esc(comment.user.name)}</a> ${reviewBadge}
                        </p>
                            <div class="flex items-center gap-3">
                                <span class="text-xs text-gray-500">${esc(comment.created_at)}</span>
                                <button onclick="hapusKomentar(${comment.id})"
                                        class="text-xs text-red-400 hover:text-red-600 transition">
                                    🗑️ Hapus
                                </button>
                            </div>
                        </div>
                        <p class="mt-1 text-gray-700 dark:text-gray-300">${esc(comment.body)}</p>
                    </div>
                </div>`;

            document.getElementById('comment-list').insertAdjacentHTML('beforeend', html);
        }

        async function hapusKomentar(id) {
            if (!confirm('Hapus komentar ini?')) return;

            try {
                const res = await fetch(`/comments/${id}`, {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN' : CSRF,
                        'Accept'       : 'application/json',
                    },
                });

                if (res.ok) {
                    const el = document.getElementById('comment-' + id);
                    if (el) el.remove();
                } else {
                    alert('Tidak bisa menghapus komentar ini.');
                }
            } catch (err) {
                console.error(err);
                alert('Gagal menghapus komentar.');
            }
        }

        function tampilNotif(type, title, msg, quote) {
            const notif    = document.getElementById('sentiment-notif');
            const isDanger = type === 'danger';

            notif.className = `mb-4 rounded-xl p-4 flex items-start gap-3 border ${
                isDanger
                    ? 'bg-red-50 border-red-200 dark:bg-red-900/20 dark:border-red-700'
                    : 'bg-yellow-50 border-yellow-200 dark:bg-yellow-900/20 dark:border-yellow-700'
            }`;

            document.getElementById('notif-title').textContent = title;
            document.getElementById('notif-title').className   =
                `text-sm font-semibold ${isDanger ? 'text-red-700 dark:text-red-400' : 'text-yellow-700 dark:text-yellow-400'}`;

            document.getElementById('notif-msg').textContent = msg;
            document.getElementById('notif-msg').className   =
                `text-sm mt-0.5 ${isDanger ? 'text-red-600 dark:text-red-300' : 'text-yellow-600 dark:text-yellow-300'}`;

            const quoteEl = document.getElementById('notif-quote');
            if (quote) {
                quoteEl.textContent = `"${quote.substring(0, 100)}${quote.length > 100 ? '…' : ''}"`;
                quoteEl.classList.remove('hidden');
            } else {
                quoteEl.classList.add('hidden');
            }

            notif.classList.remove('hidden');
            notif.scrollIntoView({ behavior: 'smooth', block: 'nearest' });

            if (!isDanger) setTimeout(tutupNotif, 8000);
        }

        function tutupNotif() {
            document.getElementById('sentiment-notif').classList.add('hidden');
        }

        function esc(str) {
            if (!str) return '';
            const d = document.createElement('div');
            d.appendChild(document.createTextNode(String(str)));
            return d.innerHTML;
        }
    </script>

<style>
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(6px); }
            to   { opacity: 1; transform: translateY(0); }
        }
    </style>

    {{-- Modal Sanksi Cepat --}}
    @if(auth()->user()->role === 'owner')
    <div id="sanksi-modal" class="hidden fixed inset-0 bg-black/50 flex items-center justify-center z-50 p-4">
        <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-xl max-w-md w-full p-6">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-semibold text-gray-800 dark:text-gray-100">
                    ⚠️ Beri Sanksi ke <span id="sanksi-username" class="text-orange-500"></span>
                </h3>
                <button onclick="tutupSanksiModal()" class="text-gray-400 hover:text-gray-600 text-xl leading-none">&times;</button>
            </div>

            <div id="sanksi-result" class="hidden mb-3 text-sm rounded-lg p-3"></div>

            <form id="sanksi-form" onsubmit="submitSanksi(event)" class="space-y-3">
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Jenis Sanksi</label>
                    <select id="sanksi-type" name="type" required
                            onchange="toggleDurasiField()"
                            class="w-full rounded-lg border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-200">
                        <option value="mute">Mute (tidak bisa komentar)</option>
                        <option value="ban_temporary">Banned Sementara</option>
                        <option value="ban_permanent">Banned Permanen</option>
                    </select>
                </div>

                <div id="sanksi-durasi-field">
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Durasi (jam)</label>
                    <input type="number" id="sanksi-durasi" name="duration" min="1" value="24"
                           class="w-full rounded-lg border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-200">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Alasan</label>
                    <textarea id="sanksi-reason" name="reason" rows="3" required minlength="5"
                              placeholder="Jelaskan alasan pemberian sanksi..."
                              class="w-full rounded-lg border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-200"></textarea>
                </div>

                <div class="flex gap-2 pt-2">
                    <button type="submit" id="sanksi-submit-btn"
                            class="flex-1 px-4 py-2 bg-red-600 hover:bg-red-700 text-white font-semibold rounded-lg shadow transition">
                        Terapkan Sanksi
                    </button>
                    <button type="button" onclick="tutupSanksiModal()"
                            class="px-4 py-2 bg-gray-200 dark:bg-gray-700 text-gray-700 dark:text-gray-200 rounded-lg transition">
                        Batal
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        let sanksiUserId = null;
        const CSRF_SANKSI = "{{ csrf_token() }}";

        function bukaSanksiModal(userId, userName) {
            sanksiUserId = userId;
            document.getElementById('sanksi-username').textContent = userName;
            document.getElementById('sanksi-form').reset();
            document.getElementById('sanksi-result').classList.add('hidden');
            document.getElementById('sanksi-modal').classList.remove('hidden');
        }

        function tutupSanksiModal() {
            document.getElementById('sanksi-modal').classList.add('hidden');
            sanksiUserId = null;
        }

        function toggleDurasiField() {
            const type = document.getElementById('sanksi-type').value;
            document.getElementById('sanksi-durasi-field').style.display =
                type === 'ban_permanent' ? 'none' : 'block';
        }

        async function submitSanksi(e) {
            e.preventDefault();
            if (!sanksiUserId) return;

            const submitBtn = document.getElementById('sanksi-submit-btn');
            const resultBox  = document.getElementById('sanksi-result');

            const formData = {
                type: document.getElementById('sanksi-type').value,
                reason: document.getElementById('sanksi-reason').value,
                duration: document.getElementById('sanksi-durasi').value,
            };

            submitBtn.disabled = true;
            submitBtn.textContent = 'Menerapkan...';

            try {
                const res = await fetch(`/users/${sanksiUserId}/sanction`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': CSRF_SANKSI,
                        'Accept': 'application/json',
                    },
                    body: JSON.stringify(formData),
                });

                const data = await res.json();

                resultBox.classList.remove('hidden');
                if (res.ok && data.success) {
                    resultBox.className = 'mb-3 text-sm rounded-lg p-3 bg-green-50 text-green-700 dark:bg-green-900/20 dark:text-green-400';
                    resultBox.textContent = data.message;
                    setTimeout(() => tutupSanksiModal(), 1800);
                } else {
                    resultBox.className = 'mb-3 text-sm rounded-lg p-3 bg-red-50 text-red-700 dark:bg-red-900/20 dark:text-red-400';
                    resultBox.textContent = data.message || data.error || 'Gagal menerapkan sanksi.';
                }
            } catch (err) {
                resultBox.classList.remove('hidden');
                resultBox.className = 'mb-3 text-sm rounded-lg p-3 bg-red-50 text-red-700 dark:bg-red-900/20 dark:text-red-400';
                resultBox.textContent = 'Terjadi kesalahan jaringan.';
            } finally {
                submitBtn.disabled = false;
                submitBtn.textContent = 'Terapkan Sanksi';
            }
        }
    </script>
    @endif

    @endauth

</x-app-layout>