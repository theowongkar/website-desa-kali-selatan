<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\FamilyCard;
use App\Models\Resident;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class ResidentController extends Controller
{
    public function index(Request $request)
    {
        Gate::authorize('viewAny', Resident::class);

        // Validasi Input
        $validated = $request->validate([
            'search' => ['nullable', 'string', 'max:255'],
            'hamlet' => ['nullable', 'string', 'max:100'],
            'rt' => ['nullable', 'string', 'max:3'],
            'rw' => ['nullable', 'string', 'max:3'],
            'status' => [
                'nullable',
                'in:Aktif,Pindah,Meninggal',
            ],
            'start_date' => ['nullable', 'date_format:Y-m-d'],
            'end_date' => [
                'nullable',
                'date_format:Y-m-d',
                'after_or_equal:start_date',
            ],
        ]);

        // Judul Halaman
        $title = 'Data Penduduk';

        // Data Dusun untuk Filter
        $hamlets = FamilyCard::query()
            ->select('hamlet')
            ->distinct()
            ->orderBy('hamlet')
            ->pluck('hamlet');

        // Data Penduduk
        $residents = Resident::query()
            ->with('familyCard.headOfFamily')
            ->when(! empty($validated['search']), function ($query) use ($validated) {
                $search = trim($validated['search']);

                $query->where(function ($query) use ($search) {
                    $query->where('name', 'like', "%{$search}%")
                        ->orWhere('nik', 'like', "%{$search}%")
                        ->orWhereHas('familyCard', function ($query) use ($search) {
                            $query->where('no_kk', 'like', "%{$search}%");
                        });
                });
            })
            ->when(! empty($validated['hamlet']), function ($query) use ($validated) {
                $query->whereHas('familyCard', function ($query) use ($validated) {
                    $query->where('hamlet', $validated['hamlet']);
                });
            })
            ->when(! empty($validated['rt']), function ($query) use ($validated) {
                $query->whereHas('familyCard', function ($query) use ($validated) {
                    $query->where('rt', $validated['rt']);
                });
            })
            ->when(! empty($validated['rw']), function ($query) use ($validated) {
                $query->whereHas('familyCard', function ($query) use ($validated) {
                    $query->where('rw', $validated['rw']);
                });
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
                    'pages.admin.residents.partials.list',
                    compact('residents')
                )->render(),
            ]);
        }

        return view('pages.admin.residents.index', compact('title', 'hamlets', 'residents'));
    }

    public function create(Request $request)
    {
        Gate::authorize('create', Resident::class);

        // Judul Halaman
        $title = 'Tambah Penduduk';

        // Data Kartu Keluarga
        $familyCards = FamilyCard::query()
            ->orderBy('no_kk')
            ->get();

        $selectedFamilyCardId = $familyCards->firstWhere(
            'id',
            $request->query('family_card_id')
        )?->id;

        return view(
            'pages.admin.residents.create',
            compact('title', 'familyCards', 'selectedFamilyCardId')
        );
    }

    public function store(Request $request)
    {
        Gate::authorize('create', Resident::class);

        // Validasi Input
        $validated = $request->validate([
            'nik' => [
                'required',
                'string',
                'digits:16',
                'regex:/^[0-9]+$/',
                'unique:residents,nik',
            ],
            'family_card_id' => [
                'required',
                'integer',
                'exists:family_cards,id',
            ],
            'return_to_family_card_id' => [
                'nullable',
                'integer',
                'exists:family_cards,id',
                'same:family_card_id',
            ],
            'name' => [
                'required',
                'string',
                'max:200',
            ],
            'place_of_birth' => [
                'required',
                'string',
                'max:100',
            ],
            'date_of_birth' => [
                'required',
                'date',
            ],
            'gender' => [
                'required',
                'in:Laki-laki,Perempuan',
            ],
            'blood_type' => [
                'nullable',
                'in:A,B,AB,O',
            ],
            'religion' => [
                'required',
                'string',
                'max:50',
            ],
            'marital_status' => [
                'required',
                'in:Belum Kawin,Kawin,Cerai Hidup,Cerai Mati',
            ],
            'occupation' => [
                'required',
                'string',
                'max:50',
            ],
            'status' => [
                'required',
                'in:Aktif,Pindah,Meninggal',
            ],
            'ktp' => [
                'nullable',
                'file',
                'mimes:jpg,jpeg,png,webp,pdf',
                'max:2048',
            ],
        ]);

        $ktpPath = null;

        try {
            if ($request->hasFile('ktp')) {
                $ktpPath = $request->file('ktp')->store('residents', 'public');
                $validated['ktp_path'] = $ktpPath;
            }

            DB::transaction(function () use ($validated) {
                Resident::create(
                    collect($validated)->except(['ktp', 'return_to_family_card_id'])->toArray()
                );
            });
        } catch (\Throwable $exception) {
            if ($ktpPath) {
                Storage::disk('public')->delete($ktpPath);
            }

            throw $exception;
        }

        if (! empty($validated['return_to_family_card_id'])) {
            return redirect()
                ->route('admin.family-card.edit', $validated['return_to_family_card_id'])
                ->with('success', 'Data penduduk berhasil ditambahkan. Silakan pilih sebagai kepala keluarga.');
        }

        return redirect()
            ->route('admin.resident.index')
            ->with('success', 'Data penduduk berhasil ditambahkan.');
    }

    public function edit(Resident $resident)
    {
        Gate::authorize('update', $resident);

        // Judul Halaman
        $title = 'Edit Data Penduduk';

        // Data Kartu Keluarga
        $familyCards = FamilyCard::orderBy('no_kk')->get();

        return view('pages.admin.residents.edit', compact('title', 'familyCards', 'resident'));
    }

    public function update(Request $request, Resident $resident)
    {
        Gate::authorize('update', $resident);

        // Validasi Input
        $validated = $request->validate([
            'nik' => [
                'required',
                'string',
                'digits:16',
                'regex:/^[0-9]+$/',
                Rule::unique('residents', 'nik')->ignore($resident->id),
            ],
            'family_card_id' => [
                'required',
                'integer',
                'exists:family_cards,id',
            ],
            'return_to_family_card_id' => [
                'nullable',
                'integer',
                'exists:family_cards,id',
                'same:family_card_id',
            ],
            'name' => [
                'required',
                'string',
                'max:200',
            ],
            'place_of_birth' => [
                'required',
                'string',
                'max:100',
            ],
            'date_of_birth' => [
                'required',
                'date',
            ],
            'gender' => [
                'required',
                'in:Laki-laki,Perempuan',
            ],
            'blood_type' => [
                'nullable',
                'in:A,B,AB,O',
            ],
            'religion' => [
                'required',
                'string',
                'max:50',
            ],
            'marital_status' => [
                'required',
                'in:Belum Kawin,Kawin,Cerai Hidup,Cerai Mati',
            ],
            'occupation' => [
                'required',
                'string',
                'max:50',
            ],
            'status' => [
                'required',
                'in:Aktif,Pindah,Meninggal',
            ],
            'ktp' => [
                'nullable',
                'file',
                'mimes:jpg,jpeg,png,webp,pdf',
                'max:2048',
            ],
        ]);

        $oldKtpPath = $resident->ktp_path;
        $newKtpPath = null;

        try {
            if ($request->hasFile('ktp')) {
                $newKtpPath = $request->file('ktp')->store('residents', 'public');
                $validated['ktp_path'] = $newKtpPath;
            }

            $previousFamilyCardId = $resident->family_card_id;
            $newFamilyCardId = (int) $validated['family_card_id'];

            DB::transaction(function () use ($resident, $validated, $previousFamilyCardId, $newFamilyCardId) {
                $resident->update(
                    collect($validated)->except(['ktp', 'return_to_family_card_id'])->toArray()
                );

                if ($previousFamilyCardId !== $newFamilyCardId) {
                    FamilyCard::query()
                        ->whereKey($previousFamilyCardId)
                        ->where('head_of_family_id', $resident->id)
                        ->update(['head_of_family_id' => null]);
                }
            });
        } catch (\Throwable $exception) {
            if ($newKtpPath) {
                Storage::disk('public')->delete($newKtpPath);
            }

            throw $exception;
        }

        if ($newKtpPath && $oldKtpPath && $newKtpPath !== $oldKtpPath) {
            Storage::disk('public')->delete($oldKtpPath);
        }

        if (! empty($validated['return_to_family_card_id'])) {
            return redirect()
                ->route('admin.family-card.edit', $validated['return_to_family_card_id'])
                ->with('success', 'Data penduduk berhasil diperbarui.');
        }

        return redirect()->route('admin.resident.index')->with('success', 'Data penduduk berhasil diperbarui.');
    }

    public function destroy(Request $request, Resident $resident)
    {
        Gate::authorize('delete', $resident);

        $validated = $request->validate([
            'return_to_family_card_id' => [
                'nullable',
                'integer',
                Rule::exists('family_cards', 'id')->where(
                    fn ($query) => $query->where('id', $resident->family_card_id)
                ),
            ],
        ]);

        $ktpPath = $resident->ktp_path;

        DB::transaction(function () use ($resident) {
            $resident->delete();
        });

        if (filled($ktpPath)) {
            Storage::disk('public')->delete($ktpPath);
        }

        if (! empty($validated['return_to_family_card_id'])) {
            return redirect()
                ->route('admin.family-card.edit', $validated['return_to_family_card_id'])
                ->with('success', 'Data penduduk berhasil dihapus.');
        }

        return redirect()->route('admin.resident.index')->with('success', 'Data penduduk berhasil dihapus.');
    }
}
