<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use RuntimeException;
use stdClass;

class BadgeController extends Controller
{
    public function index(): View
    {
        return $this->badgePage();
    }

    public function create(): View
    {
        return $this->badgePage(true);
    }

    public function store(Request $request): RedirectResponse
    {
        $badge = $this->validatedData($request);
        $badge['icon_path'] = $this->storeIcon($request);
        $badge['created_at'] = now();
        $badge['updated_at'] = now();

        DB::table('badges')->insert($badge);

        return redirect()
            ->route('admin.badges.index')
            ->with('success', 'Badge berhasil ditambahkan.');
    }

    public function edit(int $badge): View
    {
        $editingBadge = DB::table('badges')
            ->where('id', $badge)
            ->firstOrFail();

        return $this->badgePage(true, $editingBadge);
    }

    public function update(Request $request, int $badge): RedirectResponse
    {
        $editingBadge = DB::table('badges')
            ->where('id', $badge)
            ->firstOrFail();

        $data = $this->validatedData($request, $badge);
        $newIconPath = $this->storeIcon($request);

        if ($newIconPath !== null) {
            $data['icon_path'] = $newIconPath;
        }

        $data['updated_at'] = now();

        DB::table('badges')
            ->where('id', $badge)
            ->update($data);

        if ($newIconPath !== null) {
            $this->deleteIcon($editingBadge->icon_path);
        }

        return redirect()
            ->route('admin.badges.index')
            ->with('success', 'Badge berhasil diperbarui.');
    }

    public function destroy(int $badge): RedirectResponse
    {
        $badgeData = DB::table('badges')
            ->where('id', $badge)
            ->firstOrFail();

        if (DB::table('user_badges')->where('badge_id', $badge)->exists()) {
            return redirect()
                ->route('admin.badges.index')
                ->with(
                    'error',
                    'Badge tidak dapat dihapus karena sudah dimiliki pengguna.'
                );
        }

        DB::table('badges')->where('id', $badge)->delete();
        $this->deleteIcon($badgeData->icon_path);

        return redirect()
            ->route('admin.badges.index')
            ->with('success', 'Badge berhasil dihapus.');
    }

    private function badgePage(bool $showForm = false, ?stdClass $editingBadge = null): View
    {
        $badges = DB::table('badges')
            ->orderBy('required_modules')
            ->orderBy('id')
            ->get();

        $ownerCounts = DB::table('user_badges')
            ->select('badge_id')
            ->selectRaw('COUNT(*) as total')
            ->groupBy('badge_id')
            ->pluck('total', 'badge_id');

        foreach ($badges as $badge) {
            $badge->owners_count = (int) ($ownerCounts[$badge->id] ?? 0);
        }

        return view('admin.badges.index', compact(
            'badges',
            'showForm',
            'editingBadge'
        ));
    }

    private function validatedData(Request $request, ?int $badgeId = null): array
    {
        $slugRule = Rule::unique('badges', 'slug');
        $requiredModulesRule = Rule::unique('badges', 'required_modules');

        if ($badgeId !== null) {
            $slugRule->ignore($badgeId);
            $requiredModulesRule->ignore($badgeId);
        }

        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'slug' => ['required', 'string', 'max:120', 'alpha_dash', $slugRule],
            'description' => ['nullable', 'string'],
            'icon_file' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,gif,webp',
                'max:2048',
            ],
            'required_modules' => [
                'required',
                'integer',
                'min:0',
                $requiredModulesRule,
            ],
            'is_active' => ['required', 'boolean'],
        ]);

        unset($data['icon_file']);

        return $data;
    }

    private function storeIcon(Request $request): ?string
    {
        if (! $request->hasFile('icon_file')) {
            return null;
        }

        $path = $request->file('icon_file')->store('badges', 'public');

        if (! is_string($path) || $path === '') {
            throw new RuntimeException('Gagal menyimpan file ikon badge.');
        }

        return $path;
    }

    private function deleteIcon(?string $path): void
    {
        if (
            ! is_string($path) ||
            ! str_starts_with($path, 'badges/') ||
            str_contains($path, '..')
        ) {
            return;
        }

        if (! Storage::disk('public')->delete($path)) {
            throw new RuntimeException('Gagal menghapus file ikon badge lama.');
        }
    }
}
