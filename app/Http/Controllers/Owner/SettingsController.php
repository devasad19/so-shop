<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\BusinessSetting;
use App\Models\BusinessUser;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class SettingsController extends Controller
{
    /**
     * Active owner's business ID
     */
    private function businessId(): int
    {
        $membership = BusinessUser::where('user_id', auth()->id())
            ->where('role', 'owner')
            ->where('status', 'active')
            ->first();

        abort_unless($membership, 403);

        return (int) $membership->business_id;
    }

    /**
     * Default settings
     */
    private function defaults(): array
    {
        return [
            'shop_name' => '',
            'shop_phone' => '',
            'shop_email' => '',
            'shop_website' => '',
            'shop_address' => '',
            'shop_logo' => '',

            'invoice_prefix' => 'INV',
            'invoice_print_size' => '80mm',
            'default_payment_method' => 'cash',
            'allow_sale_due' => '1',
            'allow_discount' => '1',

            'low_stock_quantity' => '5',
            'currency' => 'BDT',
            'financial_year_start' => '01-01',
            'allow_negative_stock' => '0',

            'theme_color' => 'blue',
            'theme_mode' => 'light',
            'sidebar_style' => 'expanded',
        ];
    }

    /**
     * Settings page
     */
    public function index()
    {
        $businessId = $this->businessId();

        $settings = $this->defaults();

        $savedSettings = BusinessSetting::where('business_id', $businessId)
            ->pluck('setting_value', 'setting_key')
            ->toArray();

        $settings = array_merge($settings, $savedSettings);

        return view('backend.owner.settings.index', compact('settings'));
    }

    /**
     * Update settings
     */
    public function update(Request $request)
    {
        $businessId = $this->businessId();

        $validated = $request->validate([
            // Business information
            'shop_name' => ['nullable', 'string', 'max:255'],
            'shop_phone' => ['nullable', 'string', 'max:30'],
            'shop_email' => ['nullable', 'email', 'max:255'],
            'shop_website' => ['nullable', 'string', 'max:255'],
            'shop_address' => ['nullable', 'string', 'max:1000'],

            'shop_logo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],

            // Sales and invoice
            'invoice_prefix' => ['required', 'string', 'max:20'],
            'invoice_print_size' => [
                'required',
                Rule::in(['80mm', '58mm', 'A4']),
            ],
            'default_payment_method' => [
                'required',
                Rule::in(['cash', 'bkash', 'nagad', 'bank']),
            ],
            'allow_sale_due' => ['required', 'boolean'],
            'allow_discount' => ['required', 'boolean'],

            // Inventory and financial
            'low_stock_quantity' => ['required', 'integer', 'min:0'],
            'currency' => ['required', Rule::in(['BDT'])],
            'financial_year_start' => [
                'required',
                Rule::in(['01-01', '04-01', '07-01']),
            ],
            'allow_negative_stock' => ['required', 'boolean'],

            // Theme
            'theme_color' => [
                'required',
                Rule::in([
                    'blue', 'green', 'purple', 'orange',
                    'teal', 'red', 'indigo', 'rose',
                ]),
            ],
            'theme_mode' => [
                'required',
                Rule::in(['light', 'dark', 'system']),
            ],
            'sidebar_style' => [
                'required',
                Rule::in(['expanded', 'collapsed']),
            ],
        ]);

        // File upload
        if ($request->hasFile('shop_logo')) {
            $oldLogo = BusinessSetting::where('business_id', $businessId)
                ->where('setting_key', 'shop_logo')
                ->value('setting_value');

            $newLogo = $request->file('shop_logo')
                ->store('business-logos', 'public');

            $validated['shop_logo'] = $newLogo;

            if ($oldLogo && Storage::disk('public')->exists($oldLogo)) {
                Storage::disk('public')->delete($oldLogo);
            }
        }

        unset($validated['shop_logo']);

        // Save normal settings
        foreach ($validated as $key => $value) {
            BusinessSetting::updateOrCreate(
                [
                    'business_id' => $businessId,
                    'setting_key' => $key,
                ],
                [
                    'setting_value' => (string) $value,
                ]
            );
        }

        // Save logo separately if uploaded
        if (isset($newLogo)) {
            BusinessSetting::updateOrCreate(
                [
                    'business_id' => $businessId,
                    'setting_key' => 'shop_logo',
                ],
                [
                    'setting_value' => $newLogo,
                ]
            );
        }

        return redirect()
            ->route('owner.settings.index')
            ->with('success', 'Settings successfully updated.');
    }
}
