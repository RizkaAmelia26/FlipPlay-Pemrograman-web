<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Media - FlipPlay</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-10">
    <div class="max-w-5xl mx-auto bg-white rounded-xl shadow-md p-8">
        <h1 class="text-2xl font-bold text-gray-800 mb-6">Daftar Media</h1>

        <div class="overflow-x-auto border border-gray-200 rounded-lg">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-gray-50 border-b border-gray-200 text-xs font-semibold text-gray-600 uppercase">
                        <th class="py-3 px-4">ID</th>
                        <th class="py-3 px-4">JUDUL MEDIA</th>
                        <th class="py-3 px-4">TIPE / GENRE</th>
                        <th class="py-3 px-4">STATUS</th>
                        <th class="py-3 px-4">DIKOLEKSI OLEH</th>
                        <th class="py-3 px-4 text-center">POSTER</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 text-sm">
                    @forelse ($media as $item)
                        <tr class="hover:bg-gray-50">
                            <td class="py-3 px-4 text-gray-500">{{ $item->id }}</td>
                            <td class="py-3 px-4 font-semibold text-gray-800">{{ $item->judul }}</td>
                            <td class="py-3 px-4 text-gray-500">{{ ucfirst($item->tipe) }} • {{ $item->genre }}</td>
                            <td class="py-3 px-4">
                                @if ($item->users->isEmpty())
                                    <span class="bg-green-100 text-green-700 text-xs font-medium px-2.5 py-1 rounded-full">
                                        Tersedia
                                    </span>
                                @else
                                    <span class="bg-amber-100 text-amber-700 text-xs font-medium px-2.5 py-1 rounded-full">
                                        Dikoleksi ({{ $item->users->count() }})
                                    </span>
                                @endif
                            </td>
                            <td class="py-3 px-4 text-gray-600">
                                {{ $item->users->isNotEmpty() ? $item->users->pluck('name')->join(', ') : '-' }}
                            </td>
                            <td class="py-3 px-4 text-center">
                                @if ($item->poster_path)
                                    <a href="{{ asset('storage/' . $item->poster_path) }}" target="_blank"
                                       class="inline-block bg-blue-600 hover:bg-blue-700 text-white text-xs font-medium px-3 py-1.5 rounded">
                                        Buka File
                                    </a>
                                @else
                                    <span class="text-gray-400 italic text-xs">Tidak ada</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-6 text-center text-gray-400">Belum ada data media.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>
