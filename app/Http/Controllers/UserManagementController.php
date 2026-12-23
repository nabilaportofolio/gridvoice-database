<?php

namespace App\Http\Controllers;

use App\Models\Role;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/**
 * Manajemen user asli (fase 3): membaca/menulis tabel users + roles.
 * Password disimpan sebagai hash bcrypt di kolom password_hash.
 */
class UserManagementController extends Controller
{
    public function index(Request $request): View
    {
        abort_unless($request->user()->hasPermission('user.read'), 403);

        $users = User::with('role')->orderBy('username')->get()
            ->map(fn (User $u) => $this->present($u))->all();

        $roles = Role::orderBy('id')->get()
            ->map(fn (Role $r) => ['id' => $r->id, 'name' => $r->role_name])->all();

        return view('users.index', [
            'usersData' => $users,
            'rolesData' => $roles,
            'currentUserId' => $request->user()->id,
            'canManage' => $request->user()->hasPermission('user.create')
                || $request->user()->hasPermission('user.update'),
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        abort_unless($request->user()->hasPermission('user.create'), 403);

        $data = $this->validateUser($request, null, true);
        $this->guardSuperAdminAssignment($request, (int) $data['role_id']);

        $user = User::create([
            'role_id' => $data['role_id'],
            'username' => $data['username'],
            'email' => $data['email'] ?? null,
            'nama_lengkap' => $data['nama_lengkap'] ?? null,
            'password_hash' => Hash::make($data['password']),
            'is_active' => true,
        ]);

        return response()->json(['user' => $this->present($user->load('role'))], 201);
    }

    public function update(Request $request, User $user): JsonResponse
    {
        abort_unless($request->user()->hasPermission('user.update'), 403);

        $data = $this->validateUser($request, $user, false);
        $this->guardSuperAdminAssignment($request, (int) $data['role_id'], $user);

        // Menurunkan role super_admin aktif terakhir = mengunci semua orang keluar.
        if ($this->isLastActiveSuperAdmin($user)
            && (int) $data['role_id'] !== (int) $user->role_id) {
            return response()->json([
                'message' => 'Super admin aktif terakhir tidak bisa diturunkan rolenya.',
            ], 422);
        }

        $user->fill([
            'role_id' => $data['role_id'],
            'username' => $data['username'],
            'email' => $data['email'] ?? null,
            'nama_lengkap' => $data['nama_lengkap'] ?? null,
        ]);

        if (! empty($data['password'])) {
            $user->password_hash = Hash::make($data['password']);
        }

        $user->save();

        return response()->json(['user' => $this->present($user->load('role'))]);
    }

    /** Nonaktifkan (is_active = 0) atau aktifkan kembali. */
    public function toggleActive(Request $request, User $user): JsonResponse
    {
        abort_unless($request->user()->hasPermission('user.update'), 403);

        if ($user->is_active) {
            if ($user->id === $request->user()->id) {
                return response()->json(['message' => 'Akun sendiri tidak bisa dinonaktifkan.'], 422);
            }
            if ($this->isLastActiveSuperAdmin($user)) {
                return response()->json(['message' => 'Super admin aktif terakhir tidak bisa dinonaktifkan.'], 422);
            }
        }

        $user->is_active = ! $user->is_active;
        $user->save();

        return response()->json(['user' => $this->present($user->load('role'))]);
    }

    /** Hapus = soft delete (deleted_at), data tidak hilang permanen. */
    public function destroy(Request $request, User $user): JsonResponse
    {
        abort_unless($request->user()->hasPermission('user.delete'), 403);

        if ($user->id === $request->user()->id) {
            return response()->json(['message' => 'Akun sendiri tidak bisa dihapus.'], 422);
        }
        if ($this->isLastActiveSuperAdmin($user)) {
            return response()->json(['message' => 'Super admin aktif terakhir tidak bisa dihapus.'], 422);
        }

        $user->delete();

        return response()->json(['deleted' => $user->id]);
    }

    private function validateUser(Request $request, ?User $user, bool $passwordRequired): array
    {
        return $request->validate([
            'username' => [
                'required', 'string', 'max:100',
                Rule::unique('users', 'username')->ignore($user?->id)->whereNull('deleted_at'),
            ],
            'email' => [
                'nullable', 'email', 'max:150',
                Rule::unique('users', 'email')->ignore($user?->id)->whereNull('deleted_at'),
            ],
            'nama_lengkap' => ['nullable', 'string', 'max:150'],
            'role_id' => ['required', 'integer', 'exists:roles,id'],
            'password' => [$passwordRequired ? 'required' : 'nullable', 'string', 'min:8', 'confirmed'],
        ]);
    }

    /** Hanya super_admin yang boleh memberi role super_admin ke siapa pun. */
    private function guardSuperAdminAssignment(Request $request, int $roleId, ?User $target = null): void
    {
        $role = Role::find($roleId);
        if ($role?->role_name !== 'super_admin') {
            return;
        }
        if ($target !== null && (int) $target->role_id === $roleId) {
            return; // sudah super_admin, bukan pemberian baru
        }
        abort_unless($request->user()->role?->role_name === 'super_admin', 403,
            'Hanya super admin yang bisa memberi role super_admin.');
    }

    private function isLastActiveSuperAdmin(User $user): bool
    {
        if ($user->role?->role_name !== 'super_admin' || ! $user->is_active) {
            return false;
        }

        return User::where('is_active', true)
            ->whereHas('role', fn ($q) => $q->where('role_name', 'super_admin'))
            ->count() <= 1;
    }

    private function present(User $u): array
    {
        return [
            'id' => $u->id,
            'username' => $u->username,
            'nama_lengkap' => $u->nama_lengkap,
            'email' => $u->email,
            'role_id' => $u->role_id,
            'role' => $u->role?->role_name,
            'is_active' => (bool) $u->is_active,
            'has_photo' => ProfilePhotoController::hasPhoto($u),
            'photo_url' => route('users.photo', $u),
            'created_at' => $u->created_at?->toDateString(),
            'updated_at' => $u->updated_at?->toDateString(),
        ];
    }
}
