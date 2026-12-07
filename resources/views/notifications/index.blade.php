
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Notifications - CargoTrace</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Inter', sans-serif;
            background: #f8fafc;
        }
    </style>
</head>

<body class="min-h-screen text-slate-800">

    <div class="max-w-5xl mx-auto px-5 py-10">

        {{-- HEADER --}}
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-5 mb-8">

            <div>
                <p class="text-sm font-semibold text-blue-600 mb-2">
                    CARGOTRACE / NOTIFICATIONS
                </p>

                <h1 class="text-3xl font-extrabold text-slate-900">
                    Notifications
                </h1>

                <p class="text-sm text-slate-500 mt-2">
                    Pantau pembaruan pengiriman dan kendala shipment Anda.
                </p>
            </div>

            <a href="{{ route('dashboard') }}"
               class="inline-flex items-center justify-center px-5 py-3 rounded-xl border border-slate-200 bg-white text-sm font-semibold text-slate-700 hover:bg-slate-50 transition">
                ← Kembali ke Dashboard
            </a>

        </div>


        {{-- FLASH MESSAGE --}}
        @if(session('success'))
            <div class="mb-5 rounded-xl border border-green-200 bg-green-50 px-5 py-4 text-sm font-medium text-green-700">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="mb-5 rounded-xl border border-red-200 bg-red-50 px-5 py-4 text-sm font-medium text-red-700">
                {{ session('error') }}
            </div>
        @endif


        {{-- SUMMARY --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-7">

            <div class="bg-white border border-slate-200 rounded-2xl p-5 shadow-sm">
                <p class="text-sm text-slate-500">Total Ditampilkan</p>

                <h2 class="text-3xl font-extrabold text-slate-900 mt-2">
                    {{ $notifications->total() }}
                </h2>
            </div>

            <div class="bg-white border border-slate-200 rounded-2xl p-5 shadow-sm">
                <p class="text-sm text-slate-500">Belum Dibaca</p>

                <h2 class="text-3xl font-extrabold text-blue-600 mt-2">
                    {{ $unreadCount }}
                </h2>
            </div>

        </div>


        {{-- ACTION --}}
        @if($unreadCount > 0)

            <div class="flex justify-end mb-5">

                <form action="{{ route('notifications.read-all') }}"
                      method="POST">
                    @csrf
                    @method('PATCH')

                    <button type="submit"
                            class="px-5 py-3 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold transition">
                        Tandai Semua Sudah Dibaca
                    </button>
                </form>

            </div>

        @endif


        {{-- NOTIFICATION LIST --}}
        <div class="space-y-4">

            @forelse($notifications as $notification)

                <div class="bg-white border rounded-2xl p-5 shadow-sm transition
                    {{ is_null($notification->read_at) ? 'border-blue-200 bg-blue-50/40' : 'border-slate-200' }}">

                    <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-4">

                        <div class="flex gap-4">

                            <div class="flex-shrink-0 w-11 h-11 rounded-xl flex items-center justify-center
                                {{ $notification->type === 'exception' ? 'bg-orange-100 text-orange-600' : 'bg-blue-100 text-blue-600' }}">

                                @if($notification->type === 'exception')
                                    ⚠️
                                @else
                                    📦
                                @endif

                            </div>

                            <div class="min-w-0">

                                <div class="flex flex-wrap items-center gap-2 mb-2">

                                    <h3 class="font-bold text-slate-900">
                                        {{ $notification->title }}
                                    </h3>

                                    @if(is_null($notification->read_at))
                                        <span class="px-2.5 py-1 rounded-full text-xs font-bold bg-blue-100 text-blue-700">
                                            Baru
                                        </span>
                                    @else
                                        <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-slate-100 text-slate-500">
                                            Sudah dibaca
                                        </span>
                                    @endif

                                </div>

                                <p class="text-sm leading-6 text-slate-600">
                                    {{ $notification->message }}
                                </p>

                                @if($notification->shipment)
                                    <a href="{{ route('shipments.show', $notification->shipment_id) }}"
                                       class="inline-block mt-3 text-sm font-semibold text-blue-600 hover:text-blue-800">
                                        Lihat Detail Shipment →
                                    </a>
                                @endif

                                <p class="text-xs text-slate-400 mt-3">
                                    {{ $notification->created_at->format('d M Y, H:i') }}
                                </p>

                            </div>

                        </div>


                        @if(is_null($notification->read_at))

                            <form action="{{ route('notifications.read', $notification->id) }}"
                                  method="POST"
                                  class="sm:flex-shrink-0">
                                @csrf
                                @method('PATCH')

                                <button type="submit"
                                        class="px-4 py-2 rounded-lg border border-blue-200 text-blue-700 hover:bg-blue-50 text-xs font-semibold transition">
                                    Tandai Dibaca
                                </button>
                            </form>

                        @endif

                    </div>

                </div>

            @empty

                <div class="bg-white border border-slate-200 rounded-2xl p-12 text-center shadow-sm">

                    <div class="text-5xl mb-4">
                        🔔
                    </div>

                    <h3 class="text-lg font-bold text-slate-900">
                        Belum Ada Notifikasi
                    </h3>

                    <p class="text-sm text-slate-500 mt-2">
                        Notifikasi pembaruan shipment akan muncul di halaman ini.
                    </p>

                </div>

            @endforelse

        </div>


        {{-- PAGINATION --}}
        <div class="mt-7">
            {{ $notifications->links() }}
        </div>

    </div>

</body>
</html>
