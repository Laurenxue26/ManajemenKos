<?php

namespace App\Http\Controllers;

use App\Models\OwnerDevice;
use App\Models\OwnerSubscription;
use App\Models\Property;
use App\Models\Room;
use App\Models\ShortLink;
use App\Models\SosAlert;
use App\Models\SubscriptionPlan;
use App\Models\TenantRegistrationRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class SuperAdminController extends Controller
{
    public function dashboard()
    {
        $totalOwners = User::where('role', 'owner')->count();
        $activeOwners = User::where('role', 'owner')->where('is_active', true)->count();
        $totalProperties = Property::count();
        $totalRooms = Room::count();
        $totalTenants = User::where('role', 'tenant')->count();
        $totalDevices = OwnerDevice::count();
        $activeSubscriptions = OwnerSubscription::where('status', 'active')->count();
        $subscriptionRevenue = (float) OwnerSubscription::sum('amount_paid');

        $recentOwners = User::where('role', 'owner')->latest()->limit(5)->get();

        return view('admin.dashboard', compact(
            'totalOwners',
            'activeOwners',
            'totalProperties',
            'totalRooms',
            'totalTenants',
            'totalDevices',
            'activeSubscriptions',
            'subscriptionRevenue',
            'recentOwners'
        ));
    }

    public function ownersIndex()
    {
        $owners = User::where('role', 'owner')
            ->latest()
            ->get()
            ->map(function ($owner) {
                $owner->properties_count = Property::where('owner_id', $owner->id)->count();
                $owner->latest_subscription = OwnerSubscription::with('plan')
                    ->where('owner_id', $owner->id)
                    ->latest()
                    ->first();
                return $owner;
            });

        return view('admin.owners.index', compact('owners'));
    }

    public function ownersStore(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email',
            'phone' => 'nullable|string|max:20',
            'password' => 'required|string|min:8',
        ]);

        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?? null,
            'password' => Hash::make($validated['password']),
            'role' => 'owner',
            'is_active' => true,
        ]);

        return back()->with('success', 'Akun Owner baru berhasil dibuat.');
    }

    public function ownersToggle($id)
    {
        $owner = User::where('role', 'owner')->findOrFail($id);
        $owner->update(['is_active' => !$owner->is_active]);

        return back()->with('success', 'Status akun Owner berhasil diperbarui.');
    }

    public function subscriptionsIndex()
    {
        $plans = SubscriptionPlan::orderBy('price')->get();
        $owners = User::where('role', 'owner')->orderBy('name')->get();
        $subscriptions = OwnerSubscription::with(['owner', 'plan'])->latest()->get();

        return view('admin.subscriptions.index', compact('plans', 'owners', 'subscriptions'));
    }

    public function subscriptionsPlanStore(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'price' => 'required|numeric|min:0',
            'duration_days' => 'required|integer|min:1',
            'max_properties' => 'required|integer|min:1',
            'max_rooms' => 'required|integer|min:1',
        ]);

        SubscriptionPlan::create($validated + ['is_active' => true]);

        return back()->with('success', 'Paket langganan berhasil ditambahkan.');
    }

    public function subscriptionsAssign(Request $request)
    {
        $validated = $request->validate([
            'owner_id' => 'required|exists:users,id',
            'plan_id' => 'required|exists:subscription_plans,id',
        ]);

        $plan = SubscriptionPlan::findOrFail($validated['plan_id']);

        OwnerSubscription::where('owner_id', $validated['owner_id'])
            ->where('status', 'active')
            ->update(['status' => 'expired']);

        OwnerSubscription::create([
            'owner_id' => $validated['owner_id'],
            'plan_id' => $plan->id,
            'starts_at' => now()->toDateString(),
            'ends_at' => now()->addDays($plan->duration_days)->toDateString(),
            'status' => 'active',
            'amount_paid' => $plan->price,
        ]);

        return back()->with('success', 'Paket langganan Owner berhasil diaktifkan.');
    }

    public function devicesIndex()
    {
        $owners = User::where('role', 'owner')->orderBy('name')->get();
        $properties = Property::with('owner')->orderBy('name')->get();
        $devices = OwnerDevice::with(['owner', 'property'])->latest()->get();

        return view('admin.devices.index', compact('owners', 'properties', 'devices'));
    }

    public function devicesStore(Request $request)
    {
        $validated = $request->validate([
            'owner_id' => 'required|exists:users,id',
            'property_id' => 'nullable|exists:properties,id',
            'device_name' => 'required|string|max:120',
            'device_type' => 'required|in:cctv,smart_lock,qr_scanner,meter_iot,lainnya',
            'serial_number' => 'required|string|max:100|unique:owner_devices,serial_number',
        ]);

        OwnerDevice::create($validated + ['status' => 'online']);

        return back()->with('success', 'Device Owner berhasil didaftarkan.');
    }

    public function devicesToggle($id)
    {
        $device = OwnerDevice::findOrFail($id);
        $nextStatus = match ($device->status) {
            'online' => 'offline',
            'offline' => 'maintenance',
            default => 'online',
        };
        $device->update(['status' => $nextStatus]);

        return back()->with('success', 'Status device berhasil diubah menjadi ' . strtoupper($nextStatus) . '.');
    }

    public function devicesDestroy($id)
    {
        OwnerDevice::findOrFail($id)->delete();

        return back()->with('success', 'Device berhasil dihapus.');
    }

    public function propertiesIndex()
    {
        $properties = Property::with('owner')
            ->withCount([
                'rooms',
                'rooms as occupied_count' => fn ($q) => $q->where('status', 'occupied'),
            ])
            ->latest()
            ->get();

        return view('admin.properties.index', compact('properties'));
    }

    public function shortLinksIndex()
    {
        $links = ShortLink::latest()->get();

        return view('admin.short-links.index', compact('links'));
    }

    public function shortLinksStore(Request $request)
    {
        $validated = $request->validate([
            'slug' => 'required|alpha_dash|max:80|unique:short_links,slug',
            'title' => 'nullable|string|max:150',
            'target_url' => 'required|url|max:500',
        ]);

        ShortLink::create($validated + ['is_active' => true]);

        return back()->with('success', 'Short link berhasil dibuat.');
    }

    public function shortLinksDestroy($id)
    {
        ShortLink::findOrFail($id)->delete();

        return back()->with('success', 'Short link berhasil dihapus.');
    }

    public function shortLinkRedirect($slug)
    {
        $link = ShortLink::where('slug', $slug)->where('is_active', true)->firstOrFail();
        $link->increment('clicks');

        return redirect()->away($link->target_url);
    }

    public function marketingIndex()
    {
        $totalClicks = (int) ShortLink::sum('clicks');
        $totalLinks = ShortLink::count();
        $totalOwners = User::where('role', 'owner')->count();
        $totalTenants = User::where('role', 'tenant')->count();
        $approvedRegistrations = TenantRegistrationRequest::where('status', 'approved')->count();
        $totalRegistrations = TenantRegistrationRequest::count();

        $topLinks = ShortLink::orderByDesc('clicks')->limit(10)->get();
        $recentRegistrations = TenantRegistrationRequest::with(['property', 'room'])
            ->latest()
            ->limit(10)
            ->get();

        return view('admin.marketing.index', compact(
            'totalClicks',
            'totalLinks',
            'totalOwners',
            'totalTenants',
            'approvedRegistrations',
            'totalRegistrations',
            'topLinks',
            'recentRegistrations'
        ));
    }

    public function securityIndex()
    {
        $activeUsers = User::where('is_active', true)->count();
        $inactiveUsers = User::where('is_active', false)->count();
        $activeSosCount = SosAlert::where('status', 'active')->count();
        $recentSos = SosAlert::with(['tenant', 'property', 'room'])
            ->latest()
            ->limit(10)
            ->get();

        return view('admin.security.index', compact(
            'activeUsers',
            'inactiveUsers',
            'activeSosCount',
            'recentSos'
        ));
    }

    public function updatePassword(Request $request)
    {
        $validated = $request->validate([
            'current_password' => 'required|current_password',
            'password' => 'required|string|min:8|confirmed',
        ]);

        auth()->user()->update([
            'password' => Hash::make($validated['password']),
            'must_change_password' => false,
        ]);

        return back()->with('success', 'Password Super Admin berhasil diperbarui.');
    }
}

