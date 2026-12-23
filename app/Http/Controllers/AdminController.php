<?php

namespace App\Http\Controllers;

use App\Models\Campaign;
use App\Models\CollectionPoint;
use App\Models\ContactMessage;
use App\Models\ContentSection;
use App\Models\PackagingType;
use App\Models\PartnershipRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AdminController extends Controller
{
    private const TABS = [
        'ringkasan' => 'Ringkasan',
        'lokasi' => 'Titik Pengumpulan',
        'pesan' => 'Pesan Kontak',
        'mitra' => 'Pengajuan Kemitraan',
        'program' => 'Program Kampanye',
        'konten' => 'Konten Situs',
    ];

    private const STATUSES = [
        'new' => 'Baru',
        'reviewed' => 'Sudah dibaca',
        'followed_up' => 'Ditindaklanjuti',
    ];

    public function index(Request $request): View
    {
        $tab = $request->string('bagian', 'ringkasan')->toString();
        abort_unless(array_key_exists($tab, self::TABS), 404);

        $query = match ($tab) {
            'lokasi' => CollectionPoint::with('packagingTypes')->orderBy('name'),
            'pesan' => ContactMessage::latest('id'),
            'mitra' => PartnershipRequest::with(['partnerType', 'campaign'])->latest('id'),
            'program' => Campaign::orderBy('title'),
            'konten' => ContentSection::orderBy('id'),
            default => null,
        };

        $edit = $request->integer('edit');
        $editing = $edit > 0 && in_array($tab, ['lokasi', 'program', 'konten'], true)
            ? (clone $query)->findOrFail($edit)
            : null;

        return view('admin.dashboard', [
            'tabs' => self::TABS,
            'statuses' => self::STATUSES,
            'tab' => $tab,
            'items' => $query?->paginate(10)->appends(['bagian' => $tab]),
            'editing' => $editing,
            'canCreate' => in_array($tab, ['lokasi', 'program'], true),
            'types' => $tab === 'lokasi' ? PackagingType::orderBy('name')->get() : collect(),
            'counts' => [
                'lokasi' => CollectionPoint::count(),
                'pesan' => ContactMessage::count(),
                'mitra' => PartnershipRequest::count(),
                'program' => Campaign::count(),
            ],
        ]);
    }

    public function savePoint(Request $request, ?CollectionPoint $point = null): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'address' => ['required', 'string', 'max:255'],
            'city' => ['required', 'string', 'max:80'],
            'hours' => ['required', 'string', 'max:120'],
            'notes' => ['nullable', 'string', 'max:255'],
            'packaging' => ['required', 'array', 'min:1'],
            'packaging.*' => ['integer', 'exists:packaging_types,id'],
            'visible' => ['required', 'boolean'],
        ], [], [
            'name' => 'nama lokasi', 'address' => 'alamat', 'city' => 'kota', 'hours' => 'jadwal',
            'notes' => 'ketentuan', 'packaging' => 'jenis kemasan', 'packaging.*' => 'jenis kemasan',
        ]);

        $packaging = $data['packaging'];
        unset($data['packaging']);
        $data['updated_by'] = $request->user()->id;

        DB::transaction(function () use ($point, $data, $packaging) {
            $point ??= new CollectionPoint;
            $point->fill($data)->save();
            $point->packagingTypes()->sync($packaging);
        });

        return $this->backTo('lokasi', 'Titik pengumpulan disimpan.');
    }

    public function deletePoint(CollectionPoint $point): RedirectResponse
    {
        $point->delete();

        return $this->backTo('lokasi', 'Titik pengumpulan dihapus.');
    }

    public function saveCampaign(Request $request, ?Campaign $campaign = null): RedirectResponse
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:120'],
            'category' => ['required', 'string', 'max:60'],
            'description' => ['required', 'string', 'max:1500'],
            'starts_on' => ['nullable', 'required_with:ends_on', 'date_format:Y-m-d'],
            'ends_on' => ['nullable', 'date_format:Y-m-d', 'after_or_equal:starts_on'],
            'visible' => ['required', 'boolean'],
        ], [], [
            'title' => 'judul', 'category' => 'jenis program', 'description' => 'deskripsi',
            'starts_on' => 'tanggal mulai', 'ends_on' => 'tanggal selesai',
        ]);

        $data['updated_by'] = $request->user()->id;
        $campaign ??= new Campaign;
        $campaign->fill($data)->save();

        return $this->backTo('program', 'Program disimpan.');
    }

    public function deleteCampaign(Campaign $campaign): RedirectResponse
    {
        $campaign->delete();

        return $this->backTo('program', 'Program dihapus.');
    }

    public function saveContent(Request $request, ContentSection $content): RedirectResponse
    {
        $rules = [
            'title' => ['required', 'string', 'max:140'],
            'description' => ['required', 'string', 'max:1500'],
        ];

        if ($content->section === 'hero') {
            $rules += [
                'image' => ['required', Rule::in(['kemasan-skincare.webp', 'pengumpulan.webp'])],
                'cta_label' => ['required', 'string', 'max:60'],
            ];
        }

        $values = $request->validate($rules, [], [
            'title' => 'judul', 'description' => 'deskripsi', 'image' => 'foto utama', 'cta_label' => 'teks tombol',
        ]);
        $values['updated_by'] = $request->user()->id;
        $content->update($values);

        return $this->backTo('konten', 'Konten situs disimpan.');
    }

    public function updateContact(Request $request, ContactMessage $contact): RedirectResponse
    {
        $data = $request->validate(['status' => ['required', Rule::in(array_keys(self::STATUSES))]]);
        $contact->forceFill($data + ['handled_by' => $request->user()->id])->save();

        return $this->backTo('pesan', 'Status pesan diperbarui.');
    }

    public function updatePartnership(Request $request, PartnershipRequest $partnership): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', Rule::in(array_keys(self::STATUSES))],
            'admin_notes' => ['nullable', 'string', 'max:1500'],
        ], [], ['admin_notes' => 'catatan admin']);
        $partnership->forceFill($data + ['handled_by' => $request->user()->id])->save();

        return $this->backTo('mitra', 'Pengajuan kemitraan diperbarui.');
    }

    private function backTo(string $tab, string $notice): RedirectResponse
    {
        return redirect()->route('admin.dashboard', ['bagian' => $tab])->with('notice', $notice);
    }
}
