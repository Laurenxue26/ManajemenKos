
<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AuthController;
use App\Http\Controllers\PropertyController;
use App\Http\Controllers\RoomController;
use App\Http\Controllers\RoomQrCodeController;
use App\Http\Controllers\TenantController;
use App\Http\Controllers\GuardController;
use App\Http\Controllers\MaintenanceReportController;
use App\Http\Controllers\TenantReportController;
use App\Http\Controllers\OwnerSettingsController;
use App\Http\Controllers\TenantRegistrationController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\TenantInvoiceController;
use App\Http\Controllers\SosAlertController;
use App\Http\Controllers\TenantProfileController;
use App\Http\Controllers\GuardPortalController;
use App\Http\Controllers\OwnerModuleController;
use App\Http\Controllers\SuperAdminController;

use App\Models\Property;
use App\Models\Room;
use App\Models\MaintenanceReport;
use App\Models\RoomOccupancy;
use App\Models\TenantRegistrationRequest;


// ==========================================
// AUTHENTICATION
// ==========================================

Route::get('/login', [AuthController::class, 'showLogin'])
    ->name('login');

Route::post('/login', [AuthController::class, 'login'])
    ->name('login.process');

Route::post('/logout', [AuthController::class, 'logout'])
    ->name('logout');

Route::get('/', function () {
    return redirect('/login');
});


// ==========================================
// PUBLIC TENANT REGISTRATION VIA QR CODE
// ==========================================

Route::get('/register/{token}', [TenantRegistrationController::class, 'showForm'])
    ->name('register.show');

Route::post('/register/{token}', [TenantRegistrationController::class, 'storePublic'])
    ->name('register.store');


// ==========================================
// OWNER
// ==========================================

Route::middleware(['auth', 'role:owner'])
    ->prefix('owner')
    ->name('owner.')
    ->group(function () {

        // DASHBOARD OWNER

        Route::get('/dashboard', function () {

            $ownerId = auth()->id();

            $totalProperties = Property::where('owner_id', $ownerId)
                ->count();

            $totalRooms = Room::whereHas('property', function ($query) use ($ownerId) {
                $query->where('owner_id', $ownerId);
            })->count();

            $occupiedRooms = Room::whereHas('property', function ($query) use ($ownerId) {
                $query->where('owner_id', $ownerId);
            })->where('status', 'occupied')->count();

            $vacantRooms = Room::whereHas('property', function ($query) use ($ownerId) {
                $query->where('owner_id', $ownerId);
            })->where('status', 'vacant')->count();

            $maintenanceRooms = Room::whereHas('property', function ($query) use ($ownerId) {
                $query->where('owner_id', $ownerId);
            })->where('status', 'maintenance')->count();

            $pendingReports = MaintenanceReport::whereHas('property', function ($query) use ($ownerId) {
                $query->where('owner_id', $ownerId);
            })
                ->whereNotIn('status', [
                    'completed',
                    'rejected',
                    'unsubstantiated',
                ])
                ->count();

            $activeTenants = RoomOccupancy::where('status', 'active')
                ->whereHas('room.property', function ($query) use ($ownerId) {
                    $query->where('owner_id', $ownerId);
                })
                ->distinct('tenant_id')
                ->count('tenant_id');

            $pendingRegistrations = TenantRegistrationRequest::where('status', 'pending')
                ->whereHas('property', function ($query) use ($ownerId) {
                    $query->where('owner_id', $ownerId);
                })
                ->count();

            $propertyPerformance = Property::where('owner_id', $ownerId)
                ->withCount([
                    'rooms as total_rooms_count',

                    'rooms as occupied_rooms_count' => function ($query) {
                        $query->where('status', 'occupied');
                    },

                    'rooms as vacant_rooms_count' => function ($query) {
                        $query->where('status', 'vacant');
                    },

                    'rooms as maintenance_rooms_count' => function ($query) {
                        $query->where('status', 'maintenance');
                    },
                ])
                ->get();

            return view('owner.dashboard', compact(
                'totalProperties',
                'totalRooms',
                'occupiedRooms',
                'vacantRooms',
                'maintenanceRooms',
                'pendingReports',
                'activeTenants',
                'pendingRegistrations',
                'propertyPerformance'
            ));

        })->name('dashboard');


        // FINANCE MANAGEMENT - INVOICES

        Route::resource('invoices', InvoiceController::class)
            ->only([
                'index',
                'create',
                'store',
                'show',
                'destroy',
            ]);


        // PROPERTY MANAGEMENT

        Route::resource('properties', PropertyController::class)
            ->except(['show']);


        // ROOM MANAGEMENT

        Route::resource('rooms', RoomController::class)
            ->except(['show']);

        Route::get('/rooms/{roomId}/qr', [RoomQrCodeController::class, 'show'])
            ->name('rooms.qr');


        // TENANT MANAGEMENT

        Route::resource('tenants', TenantController::class)
            ->except(['show']);


        // GUARD MANAGEMENT

        Route::resource('guards', GuardController::class)
            ->except(['show']);


        // TENANT REGISTRATION

        Route::get('/registrations', [TenantRegistrationController::class, 'index'])
            ->name('registrations.index');

        Route::patch('/registrations/{id}/approve', [TenantRegistrationController::class, 'approve'])
            ->name('registrations.approve');

        Route::patch('/registrations/{id}/reject', [TenantRegistrationController::class, 'reject'])
            ->name('registrations.reject');


        // MAINTENANCE REPORTS

        Route::get('/reports', [MaintenanceReportController::class, 'index'])
            ->name('reports.index');

        Route::get('/reports/{id}', [MaintenanceReportController::class, 'show'])
            ->name('reports.show');

        Route::patch('/reports/{id}/status', [MaintenanceReportController::class, 'updateStatus'])
            ->name('reports.updateStatus');


        // OWNER SETTINGS

        Route::get('/settings', [OwnerSettingsController::class, 'index'])
            ->name('settings');

        Route::put('/settings/profile', [OwnerSettingsController::class, 'updateProfile'])
            ->name('settings.profile');

        Route::put('/settings/password', [OwnerSettingsController::class, 'updatePassword'])
            ->name('settings.password');


        // SMART SECURITY / SOS

        Route::get('/sos', [OwnerModuleController::class, 'sosIndex'])
            ->name('sos.index');

        Route::patch('/sos/{id}/resolve', [OwnerModuleController::class, 'sosResolve'])
            ->name('sos.resolve');


        // INVENTORY

        Route::get('/inventory', [OwnerModuleController::class, 'inventoryIndex'])
            ->name('inventory.index');

        Route::post('/inventory', [OwnerModuleController::class, 'inventoryStore'])
            ->name('inventory.store');

        Route::patch('/inventory/{id}', [OwnerModuleController::class, 'inventoryUpdate'])
            ->name('inventory.update');

        Route::delete('/inventory/{id}', [OwnerModuleController::class, 'inventoryDestroy'])
            ->name('inventory.destroy');


        // REPORTS & ANALYTICS

        Route::get('/analytics', [OwnerModuleController::class, 'analyticsIndex'])
            ->name('analytics.index');

    });


// ==========================================
// TENANT
// ==========================================

Route::middleware(['auth', 'role:tenant'])
    ->prefix('tenant')
    ->name('tenant.')
    ->group(function () {

        // DASHBOARD TENANT

        Route::get('/dashboard', function () {

            $tenant = auth()->user();

            $occupancy = RoomOccupancy::with([
                'room.property'
            ])
                ->where('tenant_id', $tenant->id)
                ->where('status', 'active')
                ->latest('check_in')
                ->first();

            $upcomingInvoice = \App\Models\Invoice::where('tenant_id', $tenant->id)
                ->whereIn('status', ['unpaid', 'overdue', 'rejected'])
                ->orderBy('due_date', 'asc')
                ->first();

            return view('tenant.dashboard', compact(
                'tenant',
                'occupancy',
                'upcomingInvoice'
            ));

        })->name('dashboard');


        // MY ROOM

        Route::get('/my-room', function () {

            $tenant = auth()->user();

            $occupancy = RoomOccupancy::with([
                'room.property'
            ])
                ->where('tenant_id', $tenant->id)
                ->where('status', 'active')
                ->latest('check_in')
                ->first();

            return view('tenant.my-room', compact(
                'tenant',
                'occupancy'
            ));

        })->name('my-room');


        // RENT & PAYMENT - TENANT INVOICES

        Route::get('/invoices', [TenantInvoiceController::class, 'index'])
            ->name('invoices.index');


        // MAINTENANCE REPORTS

        Route::get('/reports/create', [TenantReportController::class, 'create'])
            ->name('reports.create');

        Route::post('/reports', [TenantReportController::class, 'store'])
            ->name('reports.store');


        // SMART SECURITY / SOS

        Route::get('/security', [SosAlertController::class, 'index'])
            ->name('security.index');

        Route::post('/security/sos', [SosAlertController::class, 'store'])
            ->name('security.store');


        // HOUSE RULES & FACILITIES

        Route::get('/house-rules', function () {

            $tenant = auth()->user();

            $occupancy = RoomOccupancy::with(['room.property'])
                ->where('tenant_id', $tenant->id)
                ->where('status', 'active')
                ->latest('check_in')
                ->first();

            return view('tenant.house-rules.index', compact('tenant', 'occupancy'));

        })->name('house-rules.index');


        // HELP CENTER

        Route::get('/help-center', function () {
            return view('tenant.help-center.index');
        })->name('help-center.index');


        // MY PROFILE

        Route::get('/profile', [TenantProfileController::class, 'index'])
            ->name('profile.index');

        Route::put('/profile', [TenantProfileController::class, 'updateProfile'])
            ->name('profile.update');

        Route::put('/profile/password', [TenantProfileController::class, 'updatePassword'])
            ->name('profile.password');

    });


// ==========================================
// GUARD
// ==========================================

Route::middleware(['auth', 'role:guard'])
    ->prefix('guard')
    ->name('guard.')
    ->group(function () {

        Route::get('/dashboard', [GuardPortalController::class, 'dashboard'])->name('dashboard');
        Route::get('/sos', [GuardPortalController::class, 'sos'])->name('sos.index');
        Route::patch('/sos/{id}/resolve', [GuardPortalController::class, 'resolveSos'])->name('sos.resolve');
        Route::get('/reports', [GuardPortalController::class, 'reports'])->name('reports.index');
        Route::patch('/reports/{id}/status', [GuardPortalController::class, 'updateReportStatus'])->name('reports.updateStatus');
        Route::get('/properties', [GuardPortalController::class, 'properties'])->name('properties.index');

    });


// ==========================================
// SUPER ADMIN INNORA
// ==========================================

Route::get('/s/{slug}', [SuperAdminController::class, 'shortLinkRedirect'])
    ->name('short-link.redirect');

Route::middleware(['auth', 'role:super_admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        Route::get('/dashboard', [SuperAdminController::class, 'dashboard'])->name('dashboard');

        Route::get('/owners', [SuperAdminController::class, 'ownersIndex'])->name('owners.index');
        Route::post('/owners', [SuperAdminController::class, 'ownersStore'])->name('owners.store');
        Route::patch('/owners/{id}/toggle', [SuperAdminController::class, 'ownersToggle'])->name('owners.toggle');

        Route::get('/subscriptions', [SuperAdminController::class, 'subscriptionsIndex'])->name('subscriptions.index');
        Route::post('/subscriptions/plans', [SuperAdminController::class, 'subscriptionsPlanStore'])->name('subscriptions.plan.store');
        Route::post('/subscriptions/assign', [SuperAdminController::class, 'subscriptionsAssign'])->name('subscriptions.assign');

        Route::get('/devices', [SuperAdminController::class, 'devicesIndex'])->name('devices.index');
        Route::post('/devices', [SuperAdminController::class, 'devicesStore'])->name('devices.store');
        Route::patch('/devices/{id}/toggle', [SuperAdminController::class, 'devicesToggle'])->name('devices.toggle');
        Route::delete('/devices/{id}', [SuperAdminController::class, 'devicesDestroy'])->name('devices.destroy');

        Route::get('/properties', [SuperAdminController::class, 'propertiesIndex'])->name('properties.index');

        Route::get('/short-links', [SuperAdminController::class, 'shortLinksIndex'])->name('short-links.index');
        Route::post('/short-links', [SuperAdminController::class, 'shortLinksStore'])->name('short-links.store');
        Route::delete('/short-links/{id}', [SuperAdminController::class, 'shortLinksDestroy'])->name('short-links.destroy');

        Route::get('/marketing', [SuperAdminController::class, 'marketingIndex'])->name('marketing.index');
        Route::get('/security', [SuperAdminController::class, 'securityIndex'])->name('security.index');
        Route::put('/security/password', [SuperAdminController::class, 'updatePassword'])->name('security.password');

    });

    Route::get('/cek-vercel', function () {
    try {
        session()->put('tes_vercel', 'berhasil_' . now());
        session()->save();
        return [
            'status' => 'SESSION_SAVED',
            'session_id' => session()->getId(),
            'total_sessions_in_db' => \Illuminate\Support\Facades\DB::table('sessions')->count(),
        ];
    } catch (\Throwable $e) {
        return [
            'status' => 'ERROR',
            'message' => $e->getMessage(),
        ];
    }
});