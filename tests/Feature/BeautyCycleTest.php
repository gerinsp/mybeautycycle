<?php

namespace Tests\Feature;

use App\Livewire\Auth\Login;
use App\Livewire\Auth\Register;
use App\Models\Campaign;
use App\Models\CollectionPoint;
use App\Models\ContactMessage;
use App\Models\ContentSection;
use App\Models\PackagingType;
use App\Models\PartnershipRequest;
use App\Models\PartnerType;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class BeautyCycleTest extends TestCase
{
    use RefreshDatabase;

    protected $seed = true;

    public function test_home_shows_content_and_filters_collection_points(): void
    {
        $this->get(route('home'))->assertOk()
            ->assertSee('Skincare habis. Kemasan lanjut.')
            ->assertSee('Studio Perawatan Braga')
            ->assertSee('Pojok Daur Ulang Kampus');

        $this->get(route('home', ['lokasi' => 'Bandung']))->assertOk()
            ->assertSee('Studio Perawatan Braga')
            ->assertDontSee('Pojok Daur Ulang Kampus');
    }

    public function test_admin_dashboard_requires_an_administrator(): void
    {
        $this->get(route('admin.dashboard'))->assertRedirect(route('login'));

        $visitor = User::factory()->create();
        $this->actingAs($visitor)->get(route('admin.dashboard'))->assertForbidden();
        $this->post(route('admin.points.store'), [])->assertForbidden();
    }

    public function test_livewire_registration_creates_a_visitor(): void
    {
        $this->get(route('register'))->assertOk()->assertSee('Buat akun.');

        Livewire::test(Register::class)
            ->set('name', 'Pengunjung')
            ->set('username', 'pengunjung')
            ->set('email', 'pengunjung@example.test')
            ->set('password', 'testing-registrasi')
            ->set('password_confirmation', 'testing-registrasi')
            ->call('register')
            ->assertHasNoErrors()
            ->assertRedirect(route('home'));

        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', ['username' => 'pengunjung', 'is_admin' => false]);
        $this->get(route('admin.dashboard'))->assertForbidden();
    }

    public function test_admin_signs_in_by_username_and_signs_out(): void
    {
        $admin = User::factory()->create(['username' => 'admin_local', 'is_admin' => true]);
        $this->get(route('login'))->assertOk()->assertSee('Masuk ke akun.');

        Livewire::test(Login::class)
            ->set('username', $admin->username)
            ->set('password', 'salah')
            ->call('authenticate')
            ->assertHasErrors('username')
            ->assertSet('password', '');

        Livewire::test(Login::class)
            ->set('username', $admin->username)
            ->set('password', 'password')
            ->call('authenticate')
            ->assertHasNoErrors()
            ->assertRedirect(route('admin.dashboard'));

        $this->assertAuthenticatedAs($admin);
        $this->get(route('admin.dashboard'))->assertOk()
            ->assertSee('Titik Pengumpulan')
            ->assertSee('Pesan Kontak')
            ->assertSee('Pengajuan Kemitraan')
            ->assertSee('Program Kampanye');

        $this->post(route('logout'))->assertRedirect(route('home'));
        $this->assertGuest();
    }

    public function test_public_forms_save_separate_inquiries_and_admin_can_follow_up(): void
    {
        $data = [
            'name' => 'Pengunjung Uji',
            'email' => 'pengunjung@example.test',
            'subject' => 'Jadwal setoran',
            'message' => 'Apakah botol pump dapat disetor?',
        ];

        $this->post(route('inquiries.store'), ['type' => 'mitra'] + $data)
            ->assertRedirect('/?form=mitra#hubungi')
            ->assertSessionHasErrorsIn('mitra', ['organization', 'partner_type_id']);

        $this->post(route('inquiries.store'), ['type' => 'kontak'] + $data)
            ->assertRedirect('/?form=kontak#hubungi');

        $this->post(route('inquiries.store'), [
            'type' => 'mitra',
            'organization' => 'Mitra Uji',
            'partner_type_id' => PartnerType::firstOrFail()->id,
            'campaign_id' => Campaign::firstOrFail()->id,
        ] + $data)->assertRedirect('/?form=mitra#hubungi');

        $contact = ContactMessage::sole();
        $partner = PartnershipRequest::sole();

        $admin = User::factory()->create(['is_admin' => true]);
        $this->actingAs($admin)->get(route('admin.dashboard', ['bagian' => 'pesan']))->assertOk()
            ->assertSee($data['message']);
        $this->get(route('admin.dashboard', ['bagian' => 'mitra']))->assertOk()
            ->assertSee('Mitra Uji');
        $this->put(route('admin.contacts.update', $contact), ['status' => 'reviewed'])
            ->assertRedirect(route('admin.dashboard', ['bagian' => 'pesan']));
        $this->put(route('admin.partnerships.update', $partner), [
            'status' => 'followed_up', 'admin_notes' => 'Sudah dihubungi.',
        ])->assertRedirect(route('admin.dashboard', ['bagian' => 'mitra']));

        $this->assertSame('reviewed', $contact->fresh()->status);
        $this->assertSame('Sudah dihubungi.', $partner->fresh()->admin_notes);
    }

    public function test_admin_changes_collection_points_campaigns_and_public_content(): void
    {
        $this->actingAs(User::factory()->create(['is_admin' => true]));

        $point = [
            'name' => 'Lokasi Pengujian', 'address' => 'Jalan Contoh', 'city' => 'Bogor',
            'hours' => 'Senin, 10.00–16.00 WIB', 'visible' => 1,
            'packaging' => [PackagingType::firstOrFail()->id],
        ];
        $this->get(route('admin.dashboard', ['bagian' => 'lokasi']))->assertOk();
        $this->post(route('admin.points.store'), $point)
            ->assertRedirect(route('admin.dashboard', ['bagian' => 'lokasi']));
        $record = CollectionPoint::where('name', $point['name'])->firstOrFail();
        $this->get(route('admin.dashboard', ['bagian' => 'lokasi', 'edit' => $record->id]))->assertOk();
        $this->get(route('home'))->assertOk()->assertSee($point['name']);
        $this->put(route('admin.points.update', $record), array_replace($point, ['visible' => 0]))
            ->assertRedirect(route('admin.dashboard', ['bagian' => 'lokasi']));
        $this->get(route('home'))->assertDontSee($point['name']);
        $this->delete(route('admin.points.destroy', $record))
            ->assertRedirect(route('admin.dashboard', ['bagian' => 'lokasi']));
        $this->assertDatabaseMissing('collection_points', ['id' => $record->id]);

        $campaign = ['title' => 'Program Pengujian', 'category' => 'Edukasi', 'description' => 'Isi program uji.', 'visible' => 1];
        $this->get(route('admin.dashboard', ['bagian' => 'program']))->assertOk();
        $this->post(route('admin.campaigns.store'), $campaign)
            ->assertRedirect(route('admin.dashboard', ['bagian' => 'program']));
        $program = Campaign::where('title', $campaign['title'])->firstOrFail();
        $this->put(route('admin.campaigns.update', $program), array_replace($campaign, ['category' => 'Kolaborasi']))
            ->assertRedirect(route('admin.dashboard', ['bagian' => 'program']));
        $this->get(route('home'))->assertSee('Program Pengujian');
        $this->delete(route('admin.campaigns.destroy', $program))
            ->assertRedirect(route('admin.dashboard', ['bagian' => 'program']));
        $this->assertDatabaseMissing('campaigns', ['id' => $program->id]);

        $content = ContentSection::where('section', 'hero')->sole();
        $this->get(route('admin.dashboard', ['bagian' => 'konten', 'edit' => $content->id]))->assertOk();
        $this->put(route('admin.content.update', $content), [
            'title' => 'Judul Baru', 'description' => 'Deskripsi baru.',
            'image' => 'pengumpulan.webp', 'cta_label' => 'Cari lokasi',
        ])->assertRedirect(route('admin.dashboard', ['bagian' => 'konten']));
        $this->get(route('home'))->assertSee('Judul Baru')->assertSee('Cari lokasi');
    }
}
