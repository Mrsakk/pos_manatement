<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class SettingsController extends Controller
{
    public function index()
    {
        $settings = Setting::all()->groupBy('group');

        return view('settings.index', compact('settings'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'group' => 'required|string|in:general,appearance,notifications,security',
        ]);

        $group = $request->input('group');
        $settings = $request->except(['_token', '_method', 'group']);

        foreach ($settings as $key => $value) {
            Setting::updateOrCreate(
                ['key' => $key, 'group' => $group],
                ['value' => $value]
            );
        }

        return redirect()->back()->with('success', ucfirst($group).' settings updated successfully!');
    }

    public function updateAppearance(Request $request)
    {
        $settings = $request->except(['_token', '_method']);

        foreach ($settings as $key => $value) {
            Setting::updateOrCreate(
                ['key' => $key],
                ['value' => $value]
            );
        }

        return redirect()->back()->with('success', 'Appearance settings updated successfully!');
    }

    public function updateNotifications(Request $request)
    {
        $settings = $request->except(['_token', '_method']);

        foreach ($settings as $key => $value) {
            Setting::updateOrCreate(
                ['key' => $key],
                ['value' => $value]
            );
        }

        return redirect()->back()->with('success', 'Notification settings updated successfully!');
    }

    public function updateSecurity(Request $request)
    {
        $settings = $request->except(['_token', '_method']);

        foreach ($settings as $key => $value) {
            Setting::updateOrCreate(
                ['key' => $key],
                ['value' => $value]
            );
        }

        return redirect()->back()->with('success', 'Security settings updated successfully!');
    }

    public function updateGeneral(Request $request)
    {
        $request->validate([
            'store_name' => 'required|string|max:255',
            'store_email' => 'required|email|max:255',
            'store_phone' => 'nullable|string|max:50',
            'store_address' => 'nullable|string|max:500',
            'currency' => 'required|string|max:10',
            'auto_logout' => 'nullable|integer|min:5|max:120',
        ]);

        $settings = $request->except(['_token', '_method']);

        foreach ($settings as $key => $value) {
            Setting::updateOrCreate(
                ['key' => $key],
                ['value' => $value]
            );
        }

        return redirect()->back()->with('success', 'General settings updated successfully!');
    }

    public function createBackup()
    {
        try {
            $tables = ['categories', 'customers', 'orders', 'order_details', 'products', 'roles', 'settings', 'users'];
            $backup = [];

            foreach ($tables as $table) {
                if (Schema::hasTable($table)) {
                    $backup[$table] = DB::table($table)->get()->toArray();
                }
            }

            $filename = 'pos-backup-'.date('Y-m-d-His').'.json';
            $path = storage_path('app/backups/'.$filename);

            if (! file_exists(storage_path('app/backups'))) {
                mkdir(storage_path('app/backups'), 0755, true);
            }

            file_put_contents($path, json_encode($backup, JSON_PRETTY_PRINT));

            return redirect()->back()->with('success', 'Backup created successfully! File: '.$filename);
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Failed to create backup: '.$e->getMessage());
        }
    }
}
