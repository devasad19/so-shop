<form method="POST" action="{{ $action }}" class="space-y-5">

    @csrf

    @if($method === 'PUT')
        @method('PUT')
    @endif

    {{-- Name --}}
    <div>
        <label class="block text-sm font-semibold text-gray-700 mb-2">
            কাস্টমারের নাম <span class="text-red-500">*</span>
        </label>

        <input type="text"
               name="name"
               value="{{ old('name', $customer?->name) }}"
               required
               maxlength="255"
               class="w-full border rounded-xl px-4 py-3 focus:ring-2 focus:ring-emerald-500 outline-none">

        @error('name')
            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
        @enderror
    </div>

    {{-- Phone --}}
    <div>
        <label class="block text-sm font-semibold text-gray-700 mb-2">
            ফোন নম্বর
        </label>

        <input type="text"
               name="phone"
               value="{{ old('phone', $customer?->phone) }}"
               maxlength="30"
               class="w-full border rounded-xl px-4 py-3 focus:ring-2 focus:ring-emerald-500 outline-none">

        @error('phone')
            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
        @enderror
    </div>

    {{-- Email --}}
    <div>
        <label class="block text-sm font-semibold text-gray-700 mb-2">
            Email
        </label>

        <input type="email"
               name="email"
               value="{{ old('email', $customer?->email) }}"
               maxlength="255"
               class="w-full border rounded-xl px-4 py-3 focus:ring-2 focus:ring-emerald-500 outline-none">

        @error('email')
            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
        @enderror
    </div>

    {{-- Address --}}
    <div>
        <label class="block text-sm font-semibold text-gray-700 mb-2">
            ঠিকানা
        </label>

        <textarea name="address"
                  rows="3"
                  class="w-full border rounded-xl px-4 py-3 focus:ring-2 focus:ring-emerald-500 outline-none">{{ old('address', $customer?->address) }}</textarea>

        @error('address')
            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
        @enderror
    </div>

    {{-- Note --}}
    <div>
        <label class="block text-sm font-semibold text-gray-700 mb-2">
            মন্তব্য
        </label>

        <textarea name="note"
                  rows="3"
                  class="w-full border rounded-xl px-4 py-3 focus:ring-2 focus:ring-emerald-500 outline-none">{{ old('note', $customer?->note) }}</textarea>

        @error('note')
            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
        @enderror
    </div>

    {{-- Submit --}}
    <div class="flex flex-wrap gap-3">

        <button type="submit"
                class="bg-emerald-600 hover:bg-emerald-700 text-white font-bold px-6 py-3 rounded-xl">
            {{ $customer ? 'Update করুন' : 'কাস্টমার সংরক্ষণ করুন' }}
        </button>

        <a href="{{ route('owner.customers.index') }}"
           class="bg-gray-100 hover:bg-gray-200 text-gray-700 px-6 py-3 rounded-xl">
            Cancel
        </a>

    </div>

</form>