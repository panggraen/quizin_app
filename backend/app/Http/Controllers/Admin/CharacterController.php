<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use RuntimeException;
use stdClass;

class CharacterController extends Controller
{
    public function index(): View
    {
        return $this->characterPage();
    }

    public function create(): View
    {
        return $this->characterPage(true);
    }

    public function store(Request $request): RedirectResponse
    {
        $character = $this->validatedData($request);
        $character['image_path'] = $this->storeImage($request);
        $character['created_at'] = now();
        $character['updated_at'] = now();

        DB::transaction(function () use ($character) {
            if ($character['is_default']) {
                DB::table('characters')->update([
                    'is_default' => false,
                    'updated_at' => now(),
                ]);
            }

            DB::table('characters')->insert($character);
        });

        return redirect()
            ->route('admin.characters.index')
            ->with('success', 'Karakter berhasil ditambahkan.');
    }

    public function edit(int $character): View
    {
        $editingCharacter = DB::table('characters')
            ->where('id', $character)
            ->firstOrFail();

        return $this->characterPage(true, $editingCharacter);
    }

    public function update(Request $request, int $character): RedirectResponse
    {
        $editingCharacter = DB::table('characters')
            ->where('id', $character)
            ->firstOrFail();

        $data = $this->validatedData($request, $character);
        $newImagePath = $this->storeImage($request);

        if ($newImagePath !== null) {
            $data['image_path'] = $newImagePath;
        }

        $data['updated_at'] = now();

        DB::transaction(function () use ($character, $data) {
            if ($data['is_default']) {
                DB::table('characters')
                    ->where('id', '!=', $character)
                    ->update([
                        'is_default' => false,
                        'updated_at' => now(),
                    ]);
            }

            DB::table('characters')
                ->where('id', $character)
                ->update($data);
        });

        if ($newImagePath !== null) {
            $this->deleteUploadedImage($editingCharacter->image_path);
        }

        return redirect()
            ->route('admin.characters.index')
            ->with('success', 'Karakter berhasil diperbarui.');
    }

    public function destroy(int $character): RedirectResponse
    {
        $characterData = DB::table('characters')
            ->where('id', $character)
            ->firstOrFail();

        if ($characterData->is_default) {
            return redirect()
                ->route('admin.characters.index')
                ->with(
                    'error',
                    'Tetapkan karakter default lain sebelum menghapus karakter ini.'
                );
        }

        if (
            DB::table('user_characters')->where('character_id', $character)->exists() ||
            DB::table('user_stats')->where('active_character_id', $character)->exists() ||
            DB::table('coin_transactions')->where('character_id', $character)->exists()
        ) {
            return redirect()
                ->route('admin.characters.index')
                ->with(
                    'error',
                    'Karakter tidak dapat dihapus karena masih dimiliki, sedang digunakan, atau tercatat dalam transaksi.'
                );
        }

        DB::table('characters')->where('id', $character)->delete();
        $this->deleteUploadedImage($characterData->image_path);

        return redirect()
            ->route('admin.characters.index')
            ->with('success', 'Karakter berhasil dihapus.');
    }

    private function characterPage(
        bool $showForm = false,
        ?stdClass $editingCharacter = null
    ): View {
        $characters = DB::table('characters')
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        $ownerCounts = DB::table('user_characters')
            ->select('character_id')
            ->selectRaw('COUNT(*) as total')
            ->groupBy('character_id')
            ->pluck('total', 'character_id');

        $activeCounts = DB::table('user_stats')
            ->whereNotNull('active_character_id')
            ->select('active_character_id')
            ->selectRaw('COUNT(*) as total')
            ->groupBy('active_character_id')
            ->pluck('total', 'active_character_id');

        foreach ($characters as $character) {
            $character->owners_count = (int) ($ownerCounts[$character->id] ?? 0);
            $character->active_users_count = (int) (
                $activeCounts[$character->id] ?? 0
            );
        }

        return view('admin.characters.index', compact(
            'characters',
            'showForm',
            'editingCharacter'
        ));
    }

    private function validatedData(Request $request, ?int $characterId = null): array
    {
        $slugRule = Rule::unique('characters', 'slug');

        if ($characterId !== null) {
            $slugRule->ignore($characterId);
        }

        $validator = Validator::make($request->all(), [
            'name' => ['required', 'string', 'max:100'],
            'slug' => ['required', 'string', 'max:120', 'alpha_dash', $slugRule],
            'description' => ['nullable', 'string'],
            'image_file' => [
                $characterId === null ? 'required' : 'nullable',
                'image',
                'mimes:jpg,jpeg,png,gif,webp',
                'max:2048',
            ],
            'price_coins' => ['required', 'integer', 'min:0'],
            'is_default' => ['required', 'boolean'],
            'is_published' => ['required', 'boolean'],
            'sort_order' => ['required', 'integer', 'min:0'],
        ]);

        $validator->after(function ($validator) use ($characterId) {
            if ($validator->errors()->isNotEmpty()) {
                return;
            }

            $data = $validator->validated();

            if ($data['is_default'] && !$data['is_published']) {
                $validator->errors()->add(
                    'is_published',
                    'Karakter default harus dipublikasikan.'
                );

                return;
            }

            if (!$data['is_default']) {
                $defaultQuery = DB::table('characters')
                    ->where('is_default', true)
                    ->where('is_published', true);

                if ($characterId !== null) {
                    $defaultQuery->where('id', '!=', $characterId);
                }

                if (!$defaultQuery->exists()) {
                    $validator->errors()->add(
                        'is_default',
                        'Setidaknya satu karakter default yang dipublikasikan harus tersedia.'
                    );
                }
            }
        });

        $data = $validator->validate();
        unset($data['image_file']);

        return $data;
    }

    private function storeImage(Request $request): ?string
    {
        if (!$request->hasFile('image_file')) {
            return null;
        }

        $path = $request->file('image_file')->store('characters', 'public');

        if (!is_string($path) || $path === '') {
            throw new RuntimeException('Gagal menyimpan gambar karakter.');
        }

        return $path;
    }

    private function deleteUploadedImage(?string $path): void
    {
        if (
            !is_string($path) ||
            !preg_match(
                '#^characters/[A-Za-z0-9]{40}\.(jpg|jpeg|png|gif|webp)$#i',
                $path
            )
        ) {
            return;
        }

        if (!Storage::disk('public')->delete($path)) {
            throw new RuntimeException('Gagal menghapus gambar karakter lama.');
        }
    }
}
