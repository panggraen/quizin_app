<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use stdClass;

class UserController extends Controller
{
    private const USER_DEPENDENCIES = [
        'quiz_attempts',
        'user_module_progress',
        'user_material_progress',
        'user_characters',
        'coin_transactions',
        'user_daily_checkins',
        'user_badges',
    ];

    public function index(): View
    {
        return $this->userPage();
    }

    public function create(): View
    {
        return $this->userPage(true);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validatedData($request);
        $data['password'] = Hash::make($data['password']);
        $data['email_verified_at'] = $data['email_verified']
            ? now()
            : null;
        unset($data['email_verified']);
        $data['created_at'] = now();
        $data['updated_at'] = now();

        DB::transaction(function () use ($data) {
            $userId = DB::table('users')->insertGetId($data);
            $now = now();

            DB::table('user_stats')->insert([
                'user_id' => $userId,
                'total_xp' => 0,
                'level' => 1,
                'coin_balance' => 0,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        });

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'Pengguna berhasil ditambahkan.');
    }

    public function edit(int $user): View
    {
        $editingUser = DB::table('users')
            ->where('id', $user)
            ->firstOrFail();

        return $this->userPage(true, $editingUser);
    }

    public function update(Request $request, int $user): RedirectResponse
    {
        $data = $this->validatedData($request, $user);

        if (
            (int) auth('web')->id() === $user &&
            $data['role'] !== 'admin'
        ) {
            return back()
                ->withErrors([
                    'role' => 'Role akun admin yang sedang digunakan tidak dapat diubah.',
                ])
                ->withInput();
        }

        $data['email_verified_at'] = $data['email_verified']
            ? now()
            : null;
        unset($data['email_verified']);

        if (filled($data['password'] ?? null)) {
            $data['password'] = Hash::make($data['password']);
        } else {
            unset($data['password']);
        }

        $data['updated_at'] = now();

        DB::table('users')
            ->where('id', $user)
            ->update($data);

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'Data pengguna berhasil diperbarui.');
    }

    public function destroy(int $user): RedirectResponse
    {
        DB::table('users')->where('id', $user)->firstOrFail();

        if ((int) auth('web')->id() === $user) {
            return redirect()
                ->route('admin.users.index')
                ->with('error', 'Akun admin yang sedang digunakan tidak dapat dihapus.');
        }

        foreach (self::USER_DEPENDENCIES as $table) {
            if (DB::table($table)->where('user_id', $user)->exists()) {
                return redirect()
                    ->route('admin.users.index')
                    ->with(
                        'error',
                        'Pengguna tidak dapat dihapus karena masih memiliki data terkait.'
                    );
            }
        }

        $stats = DB::table('user_stats')->where('user_id', $user)->first();

        if (
            $stats &&
            (
                (int) $stats->total_xp !== 0 ||
                (int) $stats->level !== 1 ||
                (int) $stats->coin_balance !== 0 ||
                $stats->active_character_id !== null
            )
        ) {
            return redirect()
                ->route('admin.users.index')
                ->with(
                    'error',
                    'Pengguna tidak dapat dihapus karena sudah memiliki statistik progres.'
                );
        }

        DB::transaction(function () use ($user) {
            DB::table('user_stats')->where('user_id', $user)->delete();
            DB::table('users')->where('id', $user)->delete();
        });

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'Pengguna berhasil dihapus.');
    }

    private function userPage(bool $showForm = false, ?stdClass $editingUser = null): View
    {
        $users = DB::table('users')
            ->orderByDesc('id')
            ->paginate(15);

        return view('admin.users.index', compact(
            'users',
            'showForm',
            'editingUser'
        ));
    }

    private function validatedData(Request $request, ?int $userId = null): array
    {
        $emailRule = Rule::unique('users', 'email');

        if ($userId !== null) {
            $emailRule->ignore($userId);
        }

        return $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', $emailRule],
            'password' => [
                $userId === null ? 'required' : 'nullable',
                'string',
                'min:8',
                'confirmed',
            ],
            'role' => ['required', Rule::in(['user', 'admin'])],
            'email_verified' => ['required', 'boolean'],
        ]);
    }
}
