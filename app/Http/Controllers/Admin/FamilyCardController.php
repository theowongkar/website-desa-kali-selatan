<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\FamilyCard;
use App\Models\Resident;
use Illuminate\Http\Request;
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

        // Data Kepala Keluarga
        $residents = Resident::orderBy('name')->get();

        return view('pages.admin.family-cards.create', compact('title', 'residents'));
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
            'head_of_family_id' => [
                'nullable',
                'integer',
                'exists:residents,id',
            ],
            'address' => [
                'required',
                'string',
            ],
            'rt' => [
                'required',
                'string',
                'max:3',
                'regex:/^[0-9]+$/',
            ],
            'rw' => [
                'required',
                'string',
                'max:3',
                'regex:/^[0-9]+$/',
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

        // Upload File Kartu Keluarga
        if ($request->hasFile('kk')) {
            $validated['kk_path'] = $request->file('kk')
                ->store('family-cards', 'public');
        }

        // Simpan Kartu Keluarga
        FamilyCard::create(
            collect($validated)->except('kk')->toArray()
        );

        return redirect()->route('admin.family-card.index')->with('success', 'Kartu keluarga berhasil ditambahkan.');
    }

    public function edit(FamilyCard $familyCard)
    {
        Gate::authorize('update', $familyCard);

        // Judul Halaman
        $title = 'Edit Kartu Keluarga';

        // Data Kepala Keluarga
        $residents = Resident::orderBy('name')->get();

        return view('pages.admin.family-cards.edit', compact('title', 'residents', 'familyCard'));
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
                'exists:residents,id',
            ],
            'address' => [
                'required',
                'string',
            ],
            'rt' => [
                'required',
                'string',
                'max:3',
                'regex:/^[0-9]+$/',
            ],
            'rw' => [
                'required',
                'string',
                'max:3',
                'regex:/^[0-9]+$/',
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

        // Upload File Kartu Keluarga
        if ($request->hasFile('kk')) {
            // Simpan File Kartu Keluarga Baru
            $newFile = $request->file('kk')->store('family-cards', 'public');

            // Hapus File Kartu Keluarga Lama
            if ($familyCard->kk_path) {
                Storage::disk('public')->delete($familyCard->kk_path);
            }

            $validated['kk_path'] = $newFile;
        }

        // Update Kartu Keluarga
        $familyCard->update(
            collect($validated)->except('kk')->toArray()
        );

        return redirect()->route('admin.family-card.index')->with('success', 'Kartu keluarga berhasil diperbarui.');
    }

    public function destroy(FamilyCard $familyCard)
    {
        Gate::authorize('delete', $familyCard);

        $disk = Storage::disk('public');

        // Hapus file KK
        if (filled($familyCard->kk_path)) {
            $disk->delete($familyCard->kk_path);
        }

        // Hapus file KTP seluruh anggota KK
        foreach ($familyCard->residents as $resident) {
            if (filled($resident->ktp_path)) {
                $disk->delete($resident->ktp_path);
            }
        }

        // Hapus data KK dan penduduk terkait
        $familyCard->delete();

        return redirect()->route('admin.family-card.index')->with('success', 'Kartu keluarga berhasil dihapus.');
    }
}
