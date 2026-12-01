<div class="grid grid-cols-1 md:grid-cols-2 gap-5">

    {{-- Supplier Name --}}
    <div>
        <label class="block text-sm font-medium mb-2">
            সরবরাহকারীর নাম *
        </label>

        <input type="text"
               name="name"
               value="{{ old('name', $supplier->name ?? '') }}"
               required
               class="w-full border rounded-lg p-3 focus:ring focus:ring-green-200">

        @error('name')
            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
        @enderror
    </div>

    {{-- Company --}}
    <div>
        <label class="block text-sm font-medium mb-2">
            প্রতিষ্ঠান / দোকানের নাম
        </label>

        <input type="text"
               name="company"
               value="{{ old('company', $supplier->company ?? '') }}"
               class="w-full border rounded-lg p-3">
    </div>

    {{-- Phone --}}
    <div>
        <label class="block text-sm font-medium mb-2">
            মোবাইল নম্বর
        </label>

        <input type="text"
               name="phone"
               value="{{ old('phone', $supplier->phone ?? '') }}"
               class="w-full border rounded-lg p-3">
    </div>

    {{-- Email --}}
    <div>
        <label class="block text-sm font-medium mb-2">
            Email
        </label>

        <input type="email"
               name="email"
               value="{{ old('email', $supplier->email ?? '') }}"
               class="w-full border rounded-lg p-3">
    </div>

    {{-- Address --}}
    <div class="md:col-span-2">
        <label class="block text-sm font-medium mb-2">
            ঠিকানা
        </label>

        <textarea name="address"
                  rows="3"
                  class="w-full border rounded-lg p-3">{{ old('address', $supplier->address ?? '') }}</textarea>
    </div>

    {{-- Note --}}
    <div class="md:col-span-2">
        <label class="block text-sm font-medium mb-2">
            অতিরিক্ত তথ্য
        </label>

        <textarea name="note"
                  rows="3"
                  class="w-full border rounded-lg p-3">{{ old('note', $supplier->note ?? '') }}</textarea>
    </div>

    {{-- Status --}}
    <div>
        <label class="block text-sm font-medium mb-2">
            Status
        </label>

        <select name="status"
                class="w-full border rounded-lg p-3">

            <option value="1"
                @selected(old('status', $supplier->status ?? 1) == 1)>
                Active
            </option>

            <option value="0"
                @selected(old('status', $supplier->status ?? 1) == 0)>
                Inactive
            </option>

        </select>
    </div>

</div>