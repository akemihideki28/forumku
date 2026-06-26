<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Akun Dibanned</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen flex items-center justify-center p-6">

    <div class="max-w-md w-full bg-white rounded-2xl shadow-lg p-8 text-center">
        <div class="text-5xl mb-4">🚫</div>

        <h1 class="text-xl font-bold text-red-600 mb-2">
            @if($ban->type === 'ban_permanent')
                Akun Anda Dibanned Permanen
            @else
                Akun Anda Dibanned Sementara
            @endif
        </h1>

        <p class="text-gray-600 mb-4">
            Akun kamu saat ini tidak bisa mengakses forum.
        </p>

        <div class="bg-gray-50 rounded-xl p-4 text-left mb-4">
            <p class="text-sm text-gray-500 mb-1">Alasan:</p>
            <p class="text-sm text-gray-800 font-medium">{{ $ban->reason }}</p>

            @if($ban->type === 'ban_temporary' && $ban->expires_at)
                <p class="text-sm text-gray-500 mt-3 mb-1">Berakhir pada:</p>
                <p class="text-sm text-gray-800 font-medium">
                    {{ $ban->expires_at->translatedFormat('d F Y, H:i') }}
                </p>
            @endif

            @if($ban->type === 'ban_permanent')
                <p class="text-sm text-red-500 mt-3">
                    ⚠️ Jika tidak ada konfirmasi dalam 7 hari, akun akan dihapus secara otomatis.
                </p>
            @endif
        </div>

        <div class="bg-indigo-50 rounded-xl p-4">
            <p class="text-sm text-indigo-700 font-medium mb-1">
                Ingin memulihkan akun kamu?
            </p>
            <p class="text-sm text-indigo-600">
                Hubungi owner forum di nomor:
            </p>
            <p class="text-lg font-bold text-indigo-800 mt-1">
                0821-2588-4682
            </p>
        </div>

        <form method="POST" action="{{ route('logout') }}" class="mt-6">
            @csrf
            <button type="submit" class="text-sm text-gray-400 hover:text-gray-600 underline">
                Keluar dari akun
            </button>
        </form>
    </div>

</body>
</html>