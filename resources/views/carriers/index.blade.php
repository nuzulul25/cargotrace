
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Couriers - CargoTrace</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-[#f7f9fc] text-slate-800 min-h-screen font-sans">

<div class="flex min-h-screen">
    @include('layouts.sidebar')

    <main class="flex-1 min-w-0 p-5 md:p-8">

        <header class="mb-8 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h1 class="text-2xl font-extrabold text-slate-900">Couriers</h1>
                <p class="text-sm text-slate-500 mt-1">
                    Manage courier companies registered in CargoTrace.
                </p>
            </div>

            <a href="{{ route('carriers.create') }}"
               class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-xl text-white text-sm font-bold shadow-md"
               style="background: linear-gradient(110deg, #3478f6, #7650f5); box-shadow: 0 5px 14px rgba(83, 99, 245, .22);">
                <span class="text-lg">+</span>
                Add Courier
            </a>
        </header>

        {{-- NOTIFICATION --}}
        @if(session('success'))
            <div class="mb-5 p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-700 text-sm">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="mb-5 p-4 rounded-xl bg-red-50 border border-red-200 text-red-700 text-sm">
                {{ session('error') }}
            </div>
        @endif

        {{-- VALIDATION ERROR --}}
        @if($errors->any())
            <div class="mb-5 p-4 rounded-xl bg-red-50 border border-red-200 text-red-700 text-sm">
                <p class="font-bold mb-2">Please check the following errors:</p>
                <ul class="list-disc pl-5">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- STATISTICS --}}
        <section class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">

            <div class="bg-white p-5 rounded-2xl border border-slate-100 shadow-sm">
                <p class="text-sm text-slate-500">Total Couriers</p>
                <h2 class="text-3xl font-extrabold text-blue-600 mt-2">
                    {{ $totalCarriers }}
                </h2>
            </div>

            <div class="bg-white p-5 rounded-2xl border border-slate-100 shadow-sm">
                <p class="text-sm text-slate-500">Active Couriers</p>
                <h2 class="text-3xl font-extrabold text-emerald-600 mt-2">
                    {{ $activeCarriers }}
                </h2>
            </div>

            <div class="bg-white p-5 rounded-2xl border border-slate-100 shadow-sm">
                <p class="text-sm text-slate-500">Inactive Couriers</p>
                <h2 class="text-3xl font-extrabold text-red-600 mt-2">
                    {{ $inactiveCarriers }}
                </h2>
            </div>

        </section>

        {{-- COURIER TABLE --}}
        <section class="bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden">

            <div class="p-6 border-b border-slate-100">
                <h2 class="font-bold text-lg">Courier Companies</h2>
                <p class="text-sm text-slate-400 mt-1">
                    List of courier companies registered in the system.
                </p>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">

                    <thead class="bg-slate-50 text-slate-500 text-xs uppercase">
                        <tr>
                            <th class="p-4">No.</th>
                            <th class="p-4">Code</th>
                            <th class="p-4">Company Name</th>
                            <th class="p-4">Contact Number</th>
                            <th class="p-4">Status</th>
                            <th class="p-4 text-center">Action</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-slate-100">

                        @forelse($carriers as $index => $carrier)

                            <tr class="hover:bg-blue-50/40">

                                <td class="p-4 text-slate-500">
                                    {{ $index + 1 }}
                                </td>

                                <td class="p-4 font-bold text-blue-600">
                                    {{ $carrier->code }}
                                </td>

                                <td class="p-4 font-semibold text-slate-800">
                                    {{ $carrier->name }}
                                </td>

                                <td class="p-4 text-slate-500">
                                    {{ $carrier->contact_number ?? '-' }}
                                </td>

                                <td class="p-4">
                                    @if($carrier->status === 'ACTIVE')
                                        <span class="px-3 py-1 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-700">
                                            Active
                                        </span>
                                    @else
                                        <span class="px-3 py-1 rounded-full text-xs font-semibold bg-red-100 text-red-700">
                                            Inactive
                                        </span>
                                    @endif
                                </td>

                                <td class="p-4">
                                    <div class="flex items-center justify-center gap-2">

                                        <a href="{{ route('carriers.edit', $carrier->id) }}"
                                           class="px-3 py-2 rounded-lg bg-blue-50 text-blue-600 hover:bg-blue-100 font-semibold text-xs">
                                            Edit
                                        </a>

                                        <form action="{{ route('carriers.destroy', $carrier->id) }}"
                                              method="POST"
                                              onsubmit="return confirm('Are you sure you want to delete this courier?')">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                    class="px-3 py-2 rounded-lg bg-red-50 text-red-600 hover:bg-red-100 font-semibold text-xs">
                                                Delete
                                            </button>
                                        </form>

                                    </div>
                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="6" class="p-10 text-center text-slate-400">
                                    No courier data available.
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
