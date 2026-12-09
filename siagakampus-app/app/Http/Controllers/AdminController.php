<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\ParkingZone;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminController extends Controller
{
    public function updateParkingStatus(Request $request, ParkingZone $parking): RedirectResponse
    {
        $validated = $request->validate(['status_condition' => 'required|in:aman,siaga,tergenang']);
        $parking->update($validated);
        AuditLog::record("Admin memperbarui status area parkir #{$parking->id}");

        return back()->with('success', 'Status area parkir berhasil diperbarui.');
    }

    public function sendBroadcast(Request $request): RedirectResponse
    {
        $validated = $request->validate(['message' => 'required|string|max:1000']);
        AuditLog::record('Admin mengirim broadcast: '.$validated['message']);

        return back()->with('success', 'Broadcast berhasil dikirim.');
    }

    public function auditLogs(Request $request): View
    {
        $logs = AuditLog::with('user')
            ->when($request->filled('date'), fn ($query) => $query->whereDate('created_at', $request->input('date')))
            ->latest('created_at')
            ->paginate(20)
            ->withQueryString();
        if (view()->exists('admin.audit-logs')) {
            return view('admin.audit-logs', compact('logs'));
        }

        return view('admin.dashboard', ['stats' => [], 'reports' => collect(), 'sosAlerts' => collect(), 'zones' => collect(), 'parkingZones' => collect(), 'weather' => [], 'auditLogs' => $logs]);
    }

    public function storeAuditLog(Request $request): RedirectResponse
    {
        $validated = $request->validate(['action' => 'required|string|max:255']);
        AuditLog::record($validated['action']);

        return back()->with('success', 'Audit log berhasil ditambahkan.');
    }

    public function updateAuditLog(Request $request, AuditLog $auditLog): RedirectResponse
    {
        $validated = $request->validate([
            'action' => 'required|string|max:255',
        ]);
        $auditLog->update($validated);

        return back()->with('success', 'Audit log berhasil diperbarui.');
    }

    public function destroyAuditLog(AuditLog $auditLog): RedirectResponse
    {
        $auditLog->delete();

        return back()->with('success', 'Audit log berhasil dihapus.');
    }

    public function users(): View
    {
        $users = User::latest()->paginate(20);
        if (view()->exists('admin.users')) {
            return view('admin.users', compact('users'));
        }

        return view('admin.dashboard', [
            'stats' => [],
            'reports' => collect(),
            'sosAlerts' => collect(),
            'zones' => collect(),
            'parkingZones' => collect(),
            'weather' => [],
            'users' => $users,
        ]);
    }

    public function storeUser(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:8',
            'role' => 'required|in:warga,admin,superadmin',
        ]);
        User::create($validated);
        AuditLog::record("Superadmin menambahkan pengguna {$validated['email']}");

        return back()->with('success', 'Pengguna berhasil ditambahkan.');
    }

    public function updateUserRole(Request $request, User $user): RedirectResponse
    {
        $validated = $request->validate(['role' => 'required|in:warga,admin,superadmin']);
        $user->update($validated);
        AuditLog::record("Superadmin mengubah role pengguna {$user->email} menjadi {$validated['role']}");

        return back()->with('success', 'Role pengguna diperbarui.');
    }

    public function destroyUser(User $user): RedirectResponse
    {
        $email = $user->email;
        $user->delete();
        AuditLog::record("Superadmin menghapus pengguna {$email}");

        return back()->with('success', 'Pengguna berhasil dihapus.');
    }
}
