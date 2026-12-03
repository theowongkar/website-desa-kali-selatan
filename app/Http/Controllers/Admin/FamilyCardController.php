<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\FamilyCard;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class FamilyCardController extends Controller
{
    public function index(Request $request)
    {
        Gate::authorize('viewAny', FamilyCard::class);

        // Validasi Input
        $validated = $request->validate([
            'search' => ['nullable', 'string', 'max:255'],
            'hamlet' => ['nullable', 'string', 'max:100'],
            'rt' => ['nullable', 'string', 'max:3'],
            'rw' => ['nullable', 'string', 'max:3'],
            'status' => ['nullable', 'in:Aktif,Tidak Aktif'],
            'start_date' => ['nullable', 'date_format:Y-m-d'],
            'end_date' => [
                'nullable',
                'date_format:Y-m-d',
                'after_or_equal:start_date',
            ],
        ]);

        // Judul Halaman
        $title = 'Data Kartu Keluarga';

        // Data Dusun untuk Filter
        $hamlets = FamilyCard::query()
            ->select('hamlet')
            ->distinct()
            ->orderBy('hamlet')
            ->pluck('hamlet');

        // Data Kartu Keluarga
        $familyCards = FamilyCard::query()
            ->with('headOfFamily')
            ->when(! empty($validated['search']), function ($query) use ($validated) {
                $search = trim($validated['search']);

                $query->where(function ($query) use ($search) {
                    $query->where('no_kk', 'like', "%{$search}%")
                        ->orWhereHas('headOfFamily', function ($query) use ($search) {
                            $query->where('name', 'like', "%{$search}%");
                        });
                });
            })
            ->when(! empty($validated['hamlet']), function ($query) use ($validated) {
                $query->where('hamlet', $validated['hamlet']);
            })
            ->when(! empty($validated['rt']), function ($query) use ($validated) {
                $query->where('rt', $validated['rt']);
            })
            ->when(! empty($validated['rw']), function ($query) use ($validated) {
                $query->where('rw', $validated['rw']);
            })
            ->when(
                isset($validated['status']) && $validated['status'] !== '',
                function ($query) use ($validated) {
                    $query->where('status', $validated['status']);
                }
            )
            ->when(! empty($validated['start_date']), function ($query) use ($validated) {
                $query->whereDate('created_at', '>=', $validated['start_date']);
            })
            ->when(! empty($validated['end_date']), function ($query) use ($validated) {
                $query->whereDate('created_at', '<=', $validated['end_date']);
            })
            ->latest()
            ->paginate(20)
            ->withQueryString();

        // AJAX Response
        if ($request->ajax()) {
            return response()->json([
                'html' => view(
                    'pages.admin.family-cards.partials.list',
                    compact('familyCards')
                )->render(),
            ]);
        }

        return view('pages.admin.family-cards.index', compact('title', 'hamlets', 'familyCards'));
    }

    public function create()
    {
        Gate::authorize('create', FamilyCard::class);

        // Judul Halaman
        $title = 'Tambah Kartu Keluarga';

        return view('pages.admin.family-cards.create', compact('title'));
    }

    public function store(Request $request)
    {
        Gate::authorize('create', FamilyCard::class);

        // Validasi Input
        $validated = $request->validate([
            'no_kk' => [
                'required',
                'string',
                'digits:16',
                'regex:/^[0-9]+$/',
                'unique:family_cards,no_kk',
            ],
            'address' => [
                'required',
                'string',
            ],
            'rt' => [
                'required',
                'string',
                'regex:/^[0-9]{3}$/',
            ],
            'rw' => [
                'required',
                'string',
                'regex:/^[0-9]{3}$/',
            ],
            'hamlet' => [
                'required',
                'string',
                'max:100',
            ],
            'village' => [
                'required',
                'string',
                'max:100',
            ],
            'district' => [
                'required',
                'string',
                'max:100',
            ],
            'regency' => [
                'required',
                'string',
                'max:100',
            ],
            'province' => [
                'required',
                'string',
                'max:100',
            ],
            'status' => [
                'required',
                'in:Aktif,Tidak Aktif',
            ],
            'kk' => [
                'nullable',
                'file',
                'mimes:jpg,jpeg,png,webp,pdf',
                'max:2048',
            ],
        ]);

        $kkPath = null;

        try {
            if ($request->hasFile('kk')) {
                $kkPath = $request->file('kk')->store('family-cards', 'public');
                $validated['kk_path'] = $kkPath;
            }

            DB::transaction(function () use ($validated) {
                FamilyCard::create(
                    collect($validated)->except('kk')->toArray()
                );
            });
        } catch (\Throwable $exception) {
            if ($kkPath) {
                Storage::disk('public')->delete($kkPath);
            }

            throw $exception;
        }

        return redirect()->route('admin.family-card.index')->with('success', 'Kartu keluarga berhasil ditambahkan.');
    }

    public function edit(Request $request, FamilyCard $familyCard)
    {
        Gate::authorize('update', $familyCard);

        // Judul Halaman
        $title = 'Edit Kartu Keluarga';

        // Penduduk yang dapat dipilih sebagai kepala keluarga
        $residents = $familyCard->residents()->orderBy('name')->get();
        $editingResident = $residents->firstWhere('id', $request->query('edit_resident'));
        $showResidentCreateForm = $request->boolean('add_resident') && ! $editingResident;

        return view(
            'pages.admin.family-cards.edit',
            compact('title', 'residents', 'familyCard', 'editingResident', 'showResidentCreateForm')
        );
    }

    public function update(Request $request, FamilyCard $familyCard)
    {
        Gate::authorize('update', $familyCard);

        // Validasi Input
        $validated = $request->validate([
            'no_kk' => [
                'required',
                'string',
                'digits:16',
                'regex:/^[0-9]+$/',
                Rule::unique('family_cards', 'no_kk')->ignore($familyCard->id),
            ],
            'head_of_family_id' => [
                'nullable',
                'integer',
                Rule::exists('residents', 'id')->where(
                    fn($query) => $query->where('family_card_id', $familyCard->id)
                ),
            ],
            'address' => [
                'required',
                'string',
            ],
            'rt' => [
                'required',
                'string',
                'regex:/^[0-9]{3}$/',
            ],
            'rw' => [
                'required',
                'string',
                'regex:/^[0-9]{3}$/',
            ],
            'hamlet' => [
                'required',
                'string',
                'max:100',
            ],
            'village' => [
                'required',
                'string',
                'max:100',
            ],
            'district' => [
                'required',
                'string',
                'max:100',
            ],
            'regency' => [
                'required',
                'string',
                'max:100',
            ],
            'province' => [
                'required',
                'string',
                'max:100',
            ],
            'status' => [
                'required',
                'in:Aktif,Tidak Aktif',
            ],
            'kk' => [
                'nullable',
                'file',
                'mimes:jpg,jpeg,png,webp,pdf',
                'max:2048',
            ],
        ]);

        $oldKkPath = $familyCard->kk_path;
        $newKkPath = null;

        try {
            if ($request->hasFile('kk')) {
                $newKkPath = $request->file('kk')->store('family-cards', 'public');
                $validated['kk_path'] = $newKkPath;
            }

            DB::transaction(function () use ($familyCard, $validated) {
                $familyCard->update(
                    collect($validated)->except('kk')->toArray()
                );
            });
        } catch (\Throwable $exception) {
            if ($newKkPath) {
                Storage::disk('public')->delete($newKkPath);
            }

            throw $exception;
        }

        if ($newKkPath && $oldKkPath && $newKkPath !== $oldKkPath) {
            Storage::disk('public')->delete($oldKkPath);
        }

        return redirect()->route('admin.family-card.index')->with('success', 'Kartu keluarga berhasil diperbarui.');
    }

    public function destroy(FamilyCard $familyCard)
    {
        Gate::authorize('delete', $familyCard);

        $kkPath = $familyCard->kk_path;
        $residentKtpPaths = $familyCard->residents
            ->pluck('ktp_path')
            ->filter();

        DB::transaction(function () use ($familyCard) {
            $familyCard->delete();
        });

        $disk = Storage::disk('public');

        if (filled($kkPath)) {
            $disk->delete($kkPath);
        }

        foreach ($residentKtpPaths as $residentKtpPath) {
            $disk->delete($residentKtpPath);
        }

        return redirect()->route('admin.family-card.index')->with('success', 'Kartu keluarga berhasil dihapus.');
    }
}
