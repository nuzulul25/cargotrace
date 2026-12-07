
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Shipment Issues - CargoTrace</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        body {
            font-family: Inter, Arial, sans-serif;
            background: #f7f9fc;
        }
    </style>
</head>

<body class="bg-slate-50 text-slate-800 min-h-screen">

<div class="flex min-h-screen">

    @include('layouts.sidebar')

    <main class="flex-1 min-w-0 p-5 md:p-8">

        <header class="mb-8">
            <h1 class="text-2xl font-extrabold text-slate-900">
                Shipment Issues
            </h1>

            <p class="text-sm text-slate-500 mt-1">
                Monitor, process, and resolve issues that occur during shipments.
            </p>
        </header>

        @if(session('success'))
            <div class="bg-emerald-50 border border-emerald-200 text-emerald-700 p-4 rounded-xl mb-5">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="bg-red-50 border border-red-200 text-red-700 p-4 rounded-xl mb-5">
                {{ session('error') }}
            </div>
        @endif

        @if($errors->any())
            <div class="bg-red-50 border border-red-200 text-red-700 p-4 rounded-xl mb-5">
                @foreach($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        @php
            $canManageIssues = in_array(auth()->user()->role, ['admin', 'operator'], true);
            $isAdmin = auth()->user()->role === 'admin';
        @endphp

        <!-- RINGKASAN KENDALA -->
        <section class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4 mb-6">

            <div class="bg-white p-5 rounded-2xl border border-slate-100 shadow-sm">
                <p class="text-sm text-slate-500">Total Issues</p>
                <h2 class="text-3xl font-extrabold text-blue-600 mt-2">
                    {{ $totalExceptions }}
                </h2>
            </div>

            <div class="bg-white p-5 rounded-2xl border border-slate-100 shadow-sm">
                <p class="text-sm text-slate-500">Open Issues</p>
                <h2 class="text-3xl font-extrabold text-amber-500 mt-2">
                    {{ $openExceptions }}
                </h2>
            </div>

            <div class="bg-white p-5 rounded-2xl border border-slate-100 shadow-sm">
                <p class="text-sm text-slate-500">Under Investigation</p>
                <h2 class="text-3xl font-extrabold text-blue-600 mt-2">
                    {{ $investigatingExceptions }}
                </h2>
            </div>

            <div class="bg-white p-5 rounded-2xl border border-slate-100 shadow-sm">
                <p class="text-sm text-slate-500">Resolved Issues</p>
                <h2 class="text-3xl font-extrabold text-emerald-600 mt-2">
                    {{ $resolvedExceptions }}
                </h2>
            </div>

        </section>

        <!-- DAFTAR KENDALA -->
        <section class="bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden">

            <div class="p-6 border-b border-slate-100">
                <h2 class="font-bold text-lg">
                    Issue List
                </h2>

                <p class="text-sm text-slate-400 mt-1">
                    Details of issues reported for each shipment.
                </p>
            </div>

            <div class="overflow-x-auto">

                <table class="w-full text-sm text-left">

                    <thead class="bg-slate-50 text-slate-500 text-xs uppercase">
                        <tr>
                            <th class="p-4">Tracking Number</th>
                            <th class="p-4">Issue Type</th>
                            <th class="p-4">Severity</th>
                            <th class="p-4">Description</th>
                            <th class="p-4">Customer</th>
                            <th class="p-4">Status</th>
                            <th class="p-4">Date</th>
                            <th class="p-4">Action</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-slate-100">

                        @forelse($exceptions as $exception)

                            @php
                                $types = [
                                    'CUSTOMS_HOLD' => 'Customs Hold',
                                    'WEATHER_DELAY' => 'Weather Delay',
                                    'PORT_CONGESTION' => 'Port Congestion',
                                    'DAMAGED' => 'Damaged',
                                    'MISROUTED' => 'Misrouted',
                                    'DOCUMENTATION_ISSUE' => 'Documentation Issue',
                                ];

                                $severityLabels = [
                                    'LOW' => 'Low',
                                    'MEDIUM' => 'Medium',
                                    'HIGH' => 'High',
                                ];

                                $severityColors = [
                                    'LOW' => 'bg-blue-100 text-blue-700',
                                    'MEDIUM' => 'bg-amber-100 text-amber-700',
                                    'HIGH' => 'bg-red-100 text-red-700',
                                ];

                                $statusLabels = [
                                    'OPEN' => 'Open',
                                    'INVESTIGATING' => 'Investigating',
                                    'RESOLVED' => 'Resolved',
                                ];

                                $statusColors = [
                                    'OPEN' => 'bg-amber-100 text-amber-700',
                                    'INVESTIGATING' => 'bg-blue-100 text-blue-700',
                                    'RESOLVED' => 'bg-emerald-100 text-emerald-700',
                                ];
                            @endphp

                            <tr class="hover:bg-blue-50/40 align-top">

                                <!-- TRACKING NUMBER -->
                                <td class="p-4 font-bold text-blue-600 whitespace-nowrap">
                                    @if($exception->shipment)
                                        <a
                                            href="{{ route('shipments.show', $exception->shipment->id) }}"
                                            class="hover:underline"
                                        >
                                            {{ $exception->shipment->shipment_number }}
                                        </a>
                                    @else
                                        -
                                    @endif
                                </td>

                                <!-- ISSUE TYPE -->
                                <td class="p-4">
                                    {{ $types[$exception->exception_type] ?? $exception->exception_type }}
                                </td>

                                <!-- SEVERITY -->
                                <td class="p-4">
                                    <span class="px-3 py-1 rounded-full text-xs font-semibold {{ $severityColors[$exception->severity] ?? 'bg-slate-100 text-slate-600' }}">
                                        {{ $severityLabels[$exception->severity] ?? $exception->severity }}
                                    </span>
                                </td>

                                <!-- DESCRIPTION -->
                                <td class="p-4 min-w-52 max-w-xs">
                                    <p class="text-slate-600 whitespace-normal">
                                        {{ $exception->notes ?: 'No description available.' }}
                                    </p>
                                </td>

                                <!-- CUSTOMER -->
                                <td class="p-4 whitespace-nowrap">
                                    {{ optional(optional($exception->shipment)->customer)->name ?? '-' }}
                                </td>

                                <!-- STATUS -->
                                <td class="p-4 whitespace-nowrap">
                                    <span class="px-3 py-1 rounded-full text-xs font-semibold {{ $statusColors[$exception->status] ?? 'bg-slate-100 text-slate-600' }}">
                                        {{ $statusLabels[$exception->status] ?? $exception->status }}
                                    </span>
                                </td>

                                <!-- DATE -->
                                <td class="p-4 text-slate-500 whitespace-nowrap">
                                    {{ $exception->detected_at
                                        ? $exception->detected_at->format('d-m-Y H:i')
                                        : '-' }}
                                </td>

                                <!-- ACTION -->
                                <td class="p-4">
                                    <div class="flex flex-col gap-2">

                                        @if($canManageIssues)

                                            @if($exception->status === 'OPEN')
                                                <form
                                                    action="{{ route('exceptions.investigate', $exception->id) }}"
                                                    method="POST"
                                                >
                                                    @csrf

                                                    <button
                                                        type="submit"
                                                        class="text-xs font-bold text-blue-600 hover:text-blue-800"
                                                    >
                                                        Investigate
                                                    </button>
                                                </form>
                                            @endif

                                            @if($exception->status !== 'RESOLVED')
                                                <form
                                                    action="{{ route('exceptions.resolve', $exception->id) }}"
                                                    method="POST"
                                                    onsubmit="return confirm('Mark this issue as resolved?')"
                                                >
                                                    @csrf

                                                    <button
                                                        type="submit"
                                                        class="text-xs font-bold text-emerald-600 hover:text-emerald-800"
                                                    >
                                                        Resolve
                                                    </button>
                                                </form>
                                            @endif

                                        @endif

                                        @if($isAdmin)
                                            <form
                                                action="{{ route('exceptions.destroy', $exception->id) }}"
                                                method="POST"
                                                onsubmit="return confirm('Are you sure you want to delete this issue?')"
                                            >
                                                @csrf
                                                @method('DELETE')

                                                <button
                                                    type="submit"
                                                    class="text-xs font-bold text-red-600 hover:text-red-800"
                                                >
                                                    Delete
                                                </button>
                                            </form>
                                        @endif

                                        @if($exception->status === 'RESOLVED')
                                            <span class="text-xs text-slate-400">
                                                Already resolved
                                            </span>
                                        @endif

                                        @if(!$canManageIssues && !$isAdmin)
                                            <span class="text-xs text-slate-400">
                                                View only
                                            </span>
                                        @endif

                                    </div>
                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="8" class="p-10 text-center text-slate-400">
                                    No shipment issues found.
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </section>

    </main>

</div>

</body>
</html>
