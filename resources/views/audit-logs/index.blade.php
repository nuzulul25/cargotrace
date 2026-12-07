
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Audit Logs - CargoTrace</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        body {
            background: #f7f9fc;
        }

        .search-button {
            background: linear-gradient(110deg, #3478f6, #7650f5);
        }

        .action-badge {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 999px;
            font-size: 11px;
            font-weight: 800;
        }
    </style>
</head>

<body class="text-slate-800 min-h-screen font-sans">

<div class="flex min-h-screen">

    @include('layouts.sidebar')

    <main class="flex-1 min-w-0 p-5 md:p-8">

        {{-- HEADER --}}

        <header class="mb-8">

            <h1 class="text-2xl font-extrabold text-slate-900">
                Audit Logs
            </h1>

            <p class="text-sm text-slate-500 mt-1">
                Riwayat aktivitas dan perubahan data dalam sistem CargoTrace.
            </p>

        </header>


        {{-- RINGKASAN --}}

        <section class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4 mb-6">

            <div class="bg-white p-6 rounded-2xl border border-slate-100 shadow-sm">
                <p class="text-sm text-slate-500">Total Activities</p>

                <h2 class="text-3xl font-extrabold text-blue-600 mt-3">
                    {{ number_format($auditLogs->total()) }}
                </h2>
            </div>

            <div class="bg-white p-6 rounded-2xl border border-slate-100 shadow-sm">
                <p class="text-sm text-slate-500">Activities Displayed</p>

                <h2 class="text-3xl font-extrabold text-violet-600 mt-3">
                    {{ $auditLogs->count() }}
                </h2>
            </div>

            <div class="bg-white p-6 rounded-2xl border border-slate-100 shadow-sm">
                <p class="text-sm text-slate-500">Current Page</p>

                <h2 class="text-3xl font-extrabold text-cyan-600 mt-3">
                    {{ $auditLogs->currentPage() }}
                </h2>
            </div>

            <div class="bg-white p-6 rounded-2xl border border-slate-100 shadow-sm">
                <p class="text-sm text-slate-500">Total Pages</p>

                <h2 class="text-3xl font-extrabold text-emerald-600 mt-3">
                    {{ $auditLogs->lastPage() }}
                </h2>
            </div>

        </section>


        {{-- FILTER DAN PENCARIAN --}}

        <section class="bg-white p-6 rounded-2xl border border-slate-100 shadow-sm mb-6">

            <h2 class="text-lg font-bold text-slate-900 mb-4">
                Search and Filter Activities
            </h2>

            <form action="{{ route('audit-logs.index') }}" method="GET"
                  class="grid grid-cols-1 md:grid-cols-3 gap-4">

                <div>
                    <label for="search"
                           class="block text-sm font-semibold text-slate-600 mb-2">
                        Search
                    </label>

                    <input
                        type="text"
                        id="search"
                        name="search"
                        value="{{ request('search') }}"
                        placeholder="Search user, activity..."
                        class="w-full border border-slate-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-blue-400"
                    >
                </div>

                <div>
                    <label for="action"
                           class="block text-sm font-semibold text-slate-600 mb-2">
                        Activity Type
                    </label>

                    <select
                        id="action"
                        name="action"
                        class="w-full border border-slate-200 rounded-xl px-4 py-3 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-blue-400"
                    >
                        <option value="">All Activities</option>

                        <option value="CREATE" {{ request('action') === 'CREATE' ? 'selected' : '' }}>
                            CREATE
                        </option>

                        <option value="UPDATE" {{ request('action') === 'UPDATE' ? 'selected' : '' }}>
                            UPDATE
                        </option>

                        <option value="DELETE" {{ request('action') === 'DELETE' ? 'selected' : '' }}>
                            DELETE
                        </option>

                        <option value="UPDATE_STATUS" {{ request('action') === 'UPDATE_STATUS' ? 'selected' : '' }}>
                            UPDATE STATUS
                        </option>
                    </select>
                </div>

                <div class="flex items-end gap-2">

                    <button
                        type="submit"
                        class="search-button text-white px-5 py-3 rounded-xl text-sm font-bold hover:opacity-90 transition"
                    >
                        Search
                    </button>

                    <a
                        href="{{ route('audit-logs.index') }}"
                        class="bg-slate-100 text-slate-600 px-5 py-3 rounded-xl text-sm font-bold hover:bg-slate-200 transition"
                    >
                        Reset
                    </a>

                </div>

            </form>

        </section>


        {{-- TABEL AUDIT LOG --}}

        <section class="bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden">

            <div class="p-6 border-b border-slate-100">

                <h2 class="font-bold text-lg text-slate-900">
                    Activity History
                </h2>

                <p class="text-sm text-slate-400 mt-1">
                    Catatan aktivitas pengguna dalam sistem CargoTrace.
                </p>

            </div>


            <div class="overflow-x-auto">

                <table class="w-full text-sm text-left">

                    <thead class="bg-slate-50 text-slate-500 text-xs uppercase">

                        <tr>
                            <th class="p-4">No.</th>
                            <th class="p-4">User</th>
                            <th class="p-4">Action</th>
                            <th class="p-4">Entity</th>
                            <th class="p-4">Description</th>
                            <th class="p-4">IP Address</th>
                            <th class="p-4">Date & Time</th>
                            <th class="p-4">Details</th>
                        </tr>

                    </thead>


                    <tbody class="divide-y divide-slate-100">

                        @forelse($auditLogs as $log)

                            @php
                                $actionStyles = [
                                    'CREATE' => 'bg-emerald-100 text-emerald-700',
                                    'UPDATE' => 'bg-blue-100 text-blue-700',
                                    'DELETE' => 'bg-red-100 text-red-700',
                                    'UPDATE_STATUS' => 'bg-violet-100 text-violet-700',
                                ];

                                $actionClass = $actionStyles[$log->action]
                                    ?? 'bg-slate-100 text-slate-700';
                            @endphp

                            <tr class="hover:bg-slate-50 transition">

                                <td class="p-4 text-slate-400">
                                    {{ $auditLogs->firstItem() + $loop->index }}
                                </td>

                                <td class="p-4">
                                    <p class="font-bold text-slate-800">
                                        {{ $log->user->name ?? 'System / Unknown' }}
                                    </p>

                                    <p class="text-xs text-slate-400 mt-1">
                                        {{ $log->user->email ?? '-' }}
                                    </p>
                                </td>

                                <td class="p-4">
                                    <span class="action-badge {{ $actionClass }}">
                                        {{ str_replace('_', ' ', $log->action) }}
                                    </span>
                                </td>

                                <td class="p-4">
                                    <p class="font-semibold text-slate-700">
                                        {{ class_basename($log->entity_type) ?: '-' }}
                                    </p>

                                    <p class="text-xs text-slate-400 mt-1">
                                        ID: {{ $log->entity_id ?? '-' }}
                                    </p>
                                </td>

                                <td class="p-4 text-slate-600 max-w-xs">
                                    {{ $log->description ?? '-' }}
                                </td>

                                <td class="p-4 text-slate-500">
                                    {{ $log->ip_address ?? '-' }}
                                </td>

                                <td class="p-4 whitespace-nowrap text-slate-600">
                                    {{ $log->created_at?->format('d-m-Y') ?? '-' }}

                                    <p class="text-xs text-slate-400 mt-1">
                                        {{ $log->created_at?->format('H:i:s') ?? '-' }}
                                    </p>
                                </td>

                                <td class="p-4">

                                    <button
                                        type="button"
                                        onclick="showAuditDetails({{ Illuminate\Support\Js::from([
                                            'description' => $log->description,
                                            'old_values' => $log->old_values,
                                            'new_values' => $log->new_values,
                                            'user_agent' => $log->user_agent,
                                        ]) }})"
                                        class="text-blue-600 font-bold hover:text-blue-800"
                                    >
                                        View
                                    </button>

                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="8"
                                    class="p-12 text-center text-slate-400">

                                    <div class="text-4xl mb-3">📋</div>

                                    <p class="font-semibold">
                                        No activity records found.
                                    </p>

                                    <p class="text-xs mt-1">
                                        Aktivitas yang tercatat akan muncul di sini.
                                    </p>

                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>


            {{-- PAGINATION --}}

            @if($auditLogs->hasPages())

                <div class="p-6 border-t border-slate-100">

                    {{ $auditLogs->links() }}

                </div>

            @endif

        </section>


        <footer class="text-center text-xs text-slate-400 mt-7">
            © {{ date('Y') }} CargoTrace.
        </footer>

    </main>

</div>


{{-- MODAL DETAIL AUDIT --}}

<div
    id="auditModal"
    class="fixed inset-0 bg-slate-900/50 hidden items-center justify-center p-4 z-50"
    onclick="if(event.target === this) closeAuditDetails()"
>

    <div class="bg-white rounded-2xl shadow-xl w-full max-w-2xl max-h-[85vh] overflow-y-auto">

        <div class="p-6 border-b border-slate-100 flex items-center justify-between">

            <h2 class="text-lg font-extrabold text-slate-900">
                Audit Log Details
            </h2>

            <button
                type="button"
                onclick="closeAuditDetails()"
                class="text-slate-400 hover:text-red-500 text-2xl"
            >
                &times;
            </button>

        </div>


        <div class="p-6 space-y-5">

            <div>
                <h3 class="font-bold text-sm text-slate-700 mb-2">
                    Description
                </h3>

                <p id="detailDescription"
                   class="text-sm text-slate-600 bg-slate-50 rounded-xl p-4">
                    -
                </p>
            </div>


            <div>
                <h3 class="font-bold text-sm text-slate-700 mb-2">
                    Old Values
                </h3>

                <pre id="detailOldValues"
                     class="text-xs text-slate-600 bg-slate-50 rounded-xl p-4 overflow-x-auto whitespace-pre-wrap">-</pre>
            </div>


            <div>
                <h3 class="font-bold text-sm text-slate-700 mb-2">
                    New Values
                </h3>

                <pre id="detailNewValues"
                     class="text-xs text-slate-600 bg-slate-50 rounded-xl p-4 overflow-x-auto whitespace-pre-wrap">-</pre>
            </div>


            <div>
                <h3 class="font-bold text-sm text-slate-700 mb-2">
                    User Agent
                </h3>

                <p id="detailUserAgent"
                   class="text-xs text-slate-500 bg-slate-50 rounded-xl p-4 break-all">
                    -
                </p>
            </div>

        </div>


        <div class="p-6 border-t border-slate-100 text-right">

            <button
                type="button"
                onclick="closeAuditDetails()"
                class="bg-slate-100 text-slate-700 px-5 py-2 rounded-xl text-sm font-bold hover:bg-slate-200"
            >
                Close
            </button>

        </div>

    </div>

</div>


<script>
    function showAuditDetails(data) {
        document.getElementById('detailDescription').textContent =
            data.description || '-';

        document.getElementById('detailOldValues').textContent =
            data.old_values
                ? JSON.stringify(data.old_values, null, 2)
                : '-';

        document.getElementById('detailNewValues').textContent =
            data.new_values
                ? JSON.stringify(data.new_values, null, 2)
                : '-';

        document.getElementById('detailUserAgent').textContent =
            data.user_agent || '-';

        const modal = document.getElementById('auditModal');

        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function closeAuditDetails() {
        const modal = document.getElementById('auditModal');

        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }

    document.addEventListener('keydown', function(event) {
        if (event.key === 'Escape') {
            closeAuditDetails();
        }
    });
</script>

</body>
</html>
