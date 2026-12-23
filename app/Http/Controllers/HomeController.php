<?php

namespace App\Http\Controllers;

use App\Models\Campaign;
use App\Models\CollectionPoint;
use App\Models\ContactMessage;
use App\Models\ContentSection;
use App\Models\PartnershipRequest;
use App\Models\PartnerType;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim($request->string('lokasi')->limit(100, '')->toString());
        $form = $request->query('form') === 'mitra' ? 'mitra' : 'kontak';

        $points = CollectionPoint::query()
            ->where('visible', true)
            ->with('packagingTypes')
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($query) use ($search) {
                    $query->whereLike('city', "%{$search}%")
                        ->orWhereLike('name', "%{$search}%")
                        ->orWhereLike('address', "%{$search}%");
                });
            })
            ->orderBy('city')
            ->orderBy('name')
            ->get();

        return view('home', [
            'sections' => ContentSection::all()->keyBy('section'),
            'points' => $points,
            'campaigns' => Campaign::where('visible', true)->orderBy('id')->get(),
            'partnerTypes' => PartnerType::orderBy('id')->get(),
            'search' => $search,
            'form' => $form,
        ]);
    }

    public function submit(Request $request): RedirectResponse
    {
        $partnership = $request->input('type') === 'mitra';
        $type = $partnership ? 'mitra' : 'kontak';

        $rules = [
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:32'],
            'subject' => ['required', 'string', 'max:120'],
            'message' => ['required', 'string', 'max:3000'],
        ];

        if ($partnership) {
            $rules += [
                'organization' => ['required', 'string', 'max:120'],
                'partner_type_id' => ['required', 'integer', 'exists:partner_types,id'],
                'campaign_id' => ['nullable', 'integer', Rule::exists('campaigns', 'id')->where('visible', true)],
                'proposed_location' => ['nullable', 'string', 'max:255'],
            ];
        }

        $target = route('home', ['form' => $type], false).'#hubungi';
        $validator = Validator::make($request->all(), $rules, [], [
            'name' => 'nama', 'phone' => 'nomor telepon', 'subject' => 'subjek', 'message' => 'pesan',
            'organization' => 'nama instansi', 'partner_type_id' => 'jenis mitra',
            'campaign_id' => 'program', 'proposed_location' => 'lokasi usulan',
        ]);

        if ($validator->fails()) {
            return redirect()->to($target)->withErrors($validator, $type)->withInput();
        }

        $data = $validator->validated();
        if ($partnership) {
            PartnershipRequest::create($data);
        } else {
            ContactMessage::create($data);
        }

        return redirect()->to($target)->with('notice', $partnership
            ? 'Pengajuan kemitraan berhasil dikirim.'
            : 'Pesanmu berhasil dikirim.');
    }
}
