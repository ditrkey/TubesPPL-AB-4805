<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\ParkingZone;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    // --- PBI-03: Manajemen Pengguna & Role RBAC (CRUD) ---
    public function users()
    {
        $users = User::orderBy('id')->get();
        return view('admin.users', compact('users'));
    }

    public function storeUser(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:6',
            'role' => 'required|in:warga tel-u,admin,superadmin',
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
        ]);
        $user->assignRole($request->role);

        AuditLog::recordLog("Menambahkan akun pengguna baru: {$user->email} ({$request->role})", 'RBAC');

        return back()->with('success', 'Akun pengguna baru berhasil ditambahkan.');
    }

    public function updateUserRole(Request $request, User $user)
    {
        $request->validate([
            'role' => 'required|in:warga tel-u,admin,superadmin',
        ]);

        $user->update(['role' => $request->role]);
        $user->syncRoles([$request->role]);

        AuditLog::recordLog("Mengubah role {$user->email} menjadi {$request->role}", 'RBAC');

        return back()->with('success', "Role {$user->name} berhasil diperbarui menjadi {$request->role}.");
    }

    public function destroyUser(User $user)
    {
        if ($user->id === Auth::id()) {
            return back()->with('error', 'Anda tidak dapat menghapus akun yang sedang digunakan.');
        }

        $email = $user->email;
        $user->delete();

        AuditLog::recordLog("Menghapus akun pengguna: {$email}", 'RBAC');

        return back()->with('success', "Akun {$email} berhasil dihapus.");
    }

    // --- PBI-09 & PBI-11: Kontrol Parkir & Broadcast ---
    public function updateParkingStatus(Request $request, ParkingZone $parking)
    {
        $request->validate([
            'status_condition' => 'required|in:aman,siaga,tergenang',
        ]);

        $parking->update(['status_condition' => $request->status_condition]);
        AuditLog::recordLog("Mengubah status {$parking->name} menjadi {$request->status_condition}", 'Parkir');

        return back()->with('success', 'Status zona parkir berhasil diperbarui.');
    }

    public function sendBroadcast(Request $request)
    {
        $request->validate([
            'urgency' => 'required|in:darurat,waspada,informasi',
            'title' => 'required|string|max:255',
            'message' => 'required|string',
        ]);

        cache()->put('siagakampus_broadcast', [
            'urgency' => $request->urgency,
            'title' => $request->title,
            'message' => $request->message,
            'sent_at' => now()->format('H:i WIB'),
        ], 3600);

        AuditLog::recordLog("Mengirim broadcast [{$request->urgency}]: {$request->title}", 'Early Warning');

        return back()->with('success', 'Peringatan dini berhasil disiarkan ke seluruh pengguna.');
    }

    // --- PBI-10: System Audit Trail (CRUD Lengkap + Filter) ---
    public function auditLogs(Request $request)
    {
        $module = $request->query('module', 'all');
        $date = $request->query('date');

        $query = AuditLog::with('user')->orderByDesc('id');

        if ($module !== 'all' && !empty($module)) {
            $query->where('module', $module);
        }

        if (!empty($date)) {
            $query->whereDate('created_at', $date);
        }
 
        $logs = $query->paginate(15)->withQueryString();

        return view('admin.audit-logs', compact('logs', 'module', 'date'));
    }

    public function storeAuditLog(Request $request)
    {
        $request->validate([
            'module' => 'required|string|max:100',
            'action' => 'required|string|max:255',
        ]);

        AuditLog::recordLog($request->action, $request->module);

        return back()->with('success', 'Catatan log audit manual berhasil ditambahkan.');
    }

    public function updateAuditLog(Request $request, AuditLog $auditLog)
    {
        $request->validate([
            'action' => 'required|string|max:255',
        ]);

        $auditLog->update(['action' => $request->action]);

        return back()->with('success', "Entri audit log #{$auditLog->id} berhasil diperbarui.");
    }

    public function destroyAuditLog(AuditLog $auditLog)
    {
        $auditLog->delete();

        return back()->with('success', 'Entri audit log lama berhasil dihapus/diarsipkan.');
    }
}