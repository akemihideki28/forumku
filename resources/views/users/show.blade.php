<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-2xl text-gray-900 dark:text-gray-100">
            👤 Profil {{ $user->name }}
        </h2>
    </x-slot>

    <div class="py-8 max-w-3xl mx-auto space-y-6">
        {{-- Card Utama --}}
        <div class="bg-white dark:bg-gray-900 rounded-2xl shadow p-6 flex items-center gap-6">
            <img src="{{ $user->avatar ? asset('storage/' . $user->avatar) : 'https://ui-avatars.com/api/?name=' . $user->name . '&background=6366F1&color=fff&size=128' }}"
                 class="h-24 w-24 rounded-full object-cover ring-4 ring-indigo-500">

            <div class="flex-1">
                <h3 class="text-2xl font-bold text-gray-900 dark:text-white">{{ $user->name }}</h3>
                <p class="text-gray-500 dark:text-gray-400">{{ $user->email }}</p>
                <p class="text-sm text-gray-400 dark:text-gray-500">Member sejak {{ $user->created_at->format('F Y') }}</p>
            </div>

            {{-- Aksi dinamis --}}
            <div class="flex flex-col gap-2">
                @if(auth()->id() === $user->id)
                    {{-- Kalau user liat profil sendiri --}}
                    <a href="{{ route('profile.edit') }}"
                       class="px-4 py-2 text-sm font-semibold bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition">
                        ✏️ Edit Profil
                    </a>
                @else
                    {{-- Kalau user liat profil orang lain --}}
                    <button class="px-4 py-2 text-sm font-semibold bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition">
                        ➕ Follow
                    </button>
                    <a href="{{ route('chat.show', $user->id) }}"
                       class="px-4 py-2 text-sm font-semibold bg-gray-200 dark:bg-gray-700 
                              text-gray-800 dark:text-gray-200 rounded-lg hover:bg-gray-300 
                              dark:hover:bg-gray-600 transition">
                        💌 Kirim Pesan
                    </a>
                @endif
            </div>
        </div>

        {{-- Bio --}}
        <div class="bg-white dark:bg-gray-900 rounded-2xl shadow p-6">
            <h4 class="text-lg font-semibold text-gray-800 dark:text-gray-100 mb-2">Tentang Saya</h4>
            <p class="text-gray-600 dark:text-gray-400">
                {{ $user->bio ?? 'Belum ada deskripsi yang ditulis.' }}
            </p>
        </div>

        {{-- Panel Sanksi — hanya terlihat oleh owner, dan bukan profil sendiri --}}
        @if(auth()->user()->role === 'owner' && auth()->id() !== $user->id)
            <div class="bg-white dark:bg-gray-900 rounded-2xl shadow p-6 border-2 border-red-200 dark:border-red-800">
                <h4 class="text-lg font-semibold text-red-600 dark:text-red-400 mb-4">
                    🛡️ Panel Sanksi (Owner)
                </h4>

                @if(session('success'))
                    <div class="bg-green-50 dark:bg-green-900/20 text-green-700 dark:text-green-400 text-sm rounded-lg p-3 mb-4">
                        {{ session('success') }}
                    </div>
                @endif
                @if(session('error'))
                    <div class="bg-red-50 dark:bg-red-900/20 text-red-700 dark:text-red-400 text-sm rounded-lg p-3 mb-4">
                        {{ session('error') }}
                    </div>
                @endif

                {{-- Kalau ada sanksi aktif, tampilkan info + tombol cabut --}}
                @if($activeSanction)
                    <div class="bg-yellow-50 dark:bg-yellow-900/20 rounded-lg p-4 mb-4">
                        <p class="text-sm font-semibold text-yellow-700 dark:text-yellow-400">
                            Status saat ini: {{ $activeSanction->typeLabel() }}
                        </p>
                        <p class="text-sm text-gray-600 dark:text-gray-400 mt-1">
                            Alasan: {{ $activeSanction->reason }}
                        </p>
                        @if($activeSanction->expires_at)
                            <p class="text-sm text-gray-500 dark:text-gray-500 mt-1">
                                Berakhir: {{ $activeSanction->expires_at->translatedFormat('d F Y, H:i') }}
                            </p>
                        @endif

                        <form action="{{ route('users.revoke-sanction', $user) }}" method="POST" class="mt-3">
                            @csrf
                            <button type="submit"
                                    onclick="return confirm('Cabut sanksi untuk {{ $user->name }}?')"
                                    class="px-4 py-2 text-sm font-semibold bg-green-600 text-white rounded-lg hover:bg-green-700 transition">
                                ✅ Cabut Sanksi
                            </button>
                        </form>
                    </div>
                @else
                    {{-- Form kasih sanksi baru --}}
                    <form action="{{ route('users.sanction', $user) }}" method="POST" class="space-y-3">
                        @csrf

                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Jenis Sanksi</label>
                            <select name="type" id="sanction-type" required
                                    class="w-full rounded-lg border-gray-300 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-200">
                                <option value="mute">Mute (tidak bisa komentar)</option>
                                <option value="ban_temporary">Banned Sementara</option>
                                <option value="ban_permanent">Banned Permanen</option>
                            </select>
                        </div>

                        <div id="duration-field">
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Durasi (jam)</label>
                            <input type="number" name="duration" min="1" value="24"
                                   class="w-full rounded-lg border-gray-300 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-200">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Alasan</label>
                            <textarea name="reason" rows="3" required minlength="5"
                                      placeholder="Jelaskan alasan pemberian sanksi..."
                                      class="w-full rounded-lg border-gray-300 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-200"></textarea>
                        </div>

                        <button type="submit"
                                onclick="return confirm('Yakin ingin memberi sanksi ke {{ $user->name }}?')"
                                class="px-5 py-2 bg-red-600 hover:bg-red-700 text-white font-semibold rounded-lg shadow transition">
                            🚫 Terapkan Sanksi
                        </button>
                    </form>

                    <script>
                        // Sembunyikan field durasi kalau pilih ban permanen
                        document.getElementById('sanction-type').addEventListener('change', function () {
                            document.getElementById('duration-field').style.display =
                                this.value === 'ban_permanent' ? 'none' : 'block';
                        });
                    </script>
                @endif
            </div>
        @endif

        {{-- Statistik Aktivitas --}}
        <div class="bg-white dark:bg-gray-900 rounded-2xl shadow p-6 grid grid-cols-3 text-center">
            <div>
                <p class="text-2xl font-bold text-indigo-600">{{ $user->threads()->count() }}</p>
                <p class="text-sm text-gray-500 dark:text-gray-400">Thread</p>
            </div>
            <div>
                <p class="text-2xl font-bold text-indigo-600">{{ $user->comments()->count() }}</p>
                <p class="text-sm text-gray-500 dark:text-gray-400">Komentar</p>
            </div>
            <div>
                <p class="text-2xl font-bold text-indigo-600">{{ $user->reputation ?? 0 }}</p>
                <p class="text-sm text-gray-500 dark:text-gray-400">Reputasi</p>
            </div>
        </div>

        {{-- Daftar Thread --}}
        <div class="bg-white dark:bg-gray-900 rounded-2xl shadow p-6">
            <h4 class="text-lg font-semibold text-gray-800 dark:text-gray-100 mb-4">
                📌 Thread yang dibuat {{ $user->name }}
            </h4>

            @forelse($threads as $thread)
                <div class="border-b border-gray-200 dark:border-gray-700 pb-4 mb-4">
                    <h5 class="text-indigo-600 font-bold text-lg">
                        <a href="{{ route('forum.show', $thread) }}">
                            {{ $thread->title }}
                        </a>
                    </h5>
                    <p class="text-gray-600 dark:text-gray-400 text-sm mt-1">
                        {{ Str::limit($thread->body, 120) }}
                    </p>
                    <span class="text-xs text-gray-400 dark:text-gray-500">
                        Diposting {{ $thread->created_at->diffForHumans() }}
                    </span>
                </div>
            @empty
                <p class="text-gray-500 dark:text-gray-400">Belum ada thread yang dibuat.</p>
            @endforelse
        </div>
    </div>
</x-app-layout>
