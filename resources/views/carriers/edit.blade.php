
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Edit Courier - CargoTrace</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-[#f7f9fc] text-slate-800 min-h-screen font-sans">

<div class="flex min-h-screen">
    @include('layouts.sidebar')

    <main class="flex-1 min-w-0 p-5 md:p-8">

        {{-- HEADER --}}
        <header class="mb-8">
            <a href="{{ route('carriers.index') }}"
               class="text-sm text-blue-600 font-semibold hover:underline">
                ← Back to Couriers
            </a>

            <h1 class="text-2xl font-extrabold text-slate-900 mt-4">
                Edit Courier
            </h1>

            <p class="text-sm text-slate-500 mt-1">
                Update the courier company information.
            </p>
        </header>

        {{-- NOTIFICATION --}}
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

        {{-- FORM --}}
        <section class="bg-white rounded-2xl border border-slate-100 shadow-sm max-w-3xl">

            <div class="p-6 border-b border-slate-100">
                <h2 class="font-bold text-lg">Courier Information</h2>

                <p class="text-sm text-slate-400 mt-1">
                    Edit the information for {{ $carrier->name }}.
                </p>
            </div>

            <form action="{{ route('carriers.update', $carrier->id) }}"
                  method="POST"
                  class="p-6 space-y-5">

                @csrf
                @method('PUT')

                {{-- COURIER CODE --}}
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">
                        Courier Code <span class="text-red-500">*</span>
                    </label>

                    <input type="text"
                           name="code"
                           value="{{ old('code', $carrier->code) }}"
                           placeholder="Example: JNE001"
                           required
                           class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:border-blue-500 focus:ring-2 focus:ring-blue-100 outline-none">

                    @error('code')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- COMPANY NAME --}}
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">
                        Company Name <span class="text-red-500">*</span>
                    </label>

                    <input type="text"
                           name="name"
                           value="{{ old('name', $carrier->name) }}"
                           placeholder="Enter courier company name"
                           required
                           class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:border-blue-500 focus:ring-2 focus:ring-blue-100 outline-none">

                    @error('name')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- CONTACT NUMBER --}}
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">
                        Contact Number
                    </label>

                    <input type="text"
                           name="contact_number"
                           value="{{ old('contact_number', $carrier->contact_number) }}"
                           placeholder="Enter contact number"
                           class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:border-blue-500 focus:ring-2 focus:ring-blue-100 outline-none">

                    @error('contact_number')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- STATUS --}}
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">
                        Status <span class="text-red-500">*</span>
                    </label>

                    <select name="status"
                            required
                            class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:border-blue-500 focus:ring-2 focus:ring-blue-100 outline-none">

                        <option value="ACTIVE"
                            {{ old('status', $carrier->status) == 'ACTIVE' ? 'selected' : '' }}>
                            Active
                        </option>

                        <option value="INACTIVE"
                            {{ old('status', $carrier->status) == 'INACTIVE' ? 'selected' : '' }}>
                            Inactive
                        </option>

                    </select>

                    @error('status')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- BUTTONS --}}
                <div class="flex flex-col sm:flex-row justify-end gap-3 pt-4 border-t border-slate-100">

                    <a href="{{ route('carriers.index') }}"
                       class="px-5 py-3 rounded-xl border border-slate-200 text-slate-600 text-sm font-semibold text-center hover:bg-slate-50">
                        Cancel
                    </a>

                    <button type="submit"
                            class="px-6 py-3 rounded-xl text-white text-sm font-bold shadow-md"
                            style="background: linear-gradient(110deg, #3478f6, #7650f5); box-shadow: 0 5px 14px rgba(83, 99, 245, .22);">
                        Update Courier
                    </button>

                </div>

            </form>
        </section>

    </main>
</div>

</body>
</html>
