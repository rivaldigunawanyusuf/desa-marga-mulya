<?php

namespace Tests\Feature;

use App\Models\BuyerInquiry;
use App\Models\CommodityPrice;
use App\Models\FarmerGroup;
use App\Models\Gallery;
use App\Models\Message;
use App\Models\Official;
use App\Models\Post;
use App\Models\Product;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminCmsTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_guest_is_redirected_to_admin_login(): void
    {
        $this->get('/admin')->assertRedirect(route('login'));
        $this->get('/admin/profil-desa')->assertRedirect(route('login'));
        $this->get('/admin/permintaan')->assertRedirect(route('login'));
        $this->get('/admin/kelompok-tani')->assertRedirect(route('login'));
    }

    public function test_staff_and_super_admin_permissions_and_auth_flow(): void
    {
        $staff = User::where('email', 'riska@margamulya.desa.id')->firstOrFail();
        $superAdmin = User::where('email', 'admin@margamulya.desa.id')->firstOrFail();

        $this->post('/admin/login', [
            'email' => $staff->email,
            'password' => 'stafdesa2026',
        ])->assertRedirect(route('admin.dashboard'));

        $this->get('/admin')->assertOk()->assertSee('Ringkasan Pengelolaan Desa');
        $this->get('/admin/pengguna')->assertForbidden();

        $this->post('/admin/logout')->assertRedirect(route('login'));

        $this->actingAs($superAdmin)
            ->get('/admin/pengguna')
            ->assertOk()
            ->assertSee($staff->email);
    }

    public function test_demo_super_admin_login_button_signs_in_for_judges_and_respects_toggle(): void
    {
        $superAdmin = User::where('email', 'admin@margamulya.desa.id')->firstOrFail();

        $this->get('/admin/login')
            ->assertOk()
            ->assertSee('Competition Evaluation Access')
            ->assertSee('Login as Demo User (Super Admin)');

        $this->post('/admin/login/demo')
            ->assertRedirect(route('admin.dashboard'));

        $this->assertAuthenticatedAs($superAdmin);

        $this->get('/admin')
            ->assertOk()
            ->assertSee('Signed in via Competition Jury Demo Access (Super Admin)')
            ->assertSee('Ringkasan Pengelolaan Desa');

        $this->post('/admin/logout')->assertRedirect(route('login'));

        config(['app.demo_login_enabled' => false]);

        $this->get('/admin/login')
            ->assertOk()
            ->assertDontSee('Login as Demo User (Super Admin)');

        $this->post('/admin/login/demo')->assertForbidden();
    }

    public function test_village_profile_update_reflects_on_public_home(): void
    {
        $admin = User::where('email', 'admin@margamulya.desa.id')->firstOrFail();

        $this->actingAs($admin)->put('/admin/profil-desa', [
            'village_name' => 'Desa Marga Mulya Maju',
            'subdistrict_name' => 'Kecamatan Mauk',
            'regency_name' => 'Kabupaten Tangerang',
            'province_name' => 'Provinsi Banten',
            'tagline' => 'Tagline Baru Teruji',
            'hero_title' => 'Judul Dinamis Teruji dari CMS',
            'hero_subtitle' => 'Subjudul teruji langsung dari database.',
            'hero_media_type' => 'photo',
            'history' => 'Sejarah teruji desa.',
            'vision' => 'Visi teruji desa.',
            'mission' => "Misi satu\nMisi dua",
            'geographic_info' => 'Geografis teruji.',
            'kampung_list' => 'Kampung Nagrek',
            'area_size' => '6,14 km²',
            'population' => 7856,
            'population_bps' => 8500,
            'rw_count' => 5,
            'rt_count' => 25,
            'farmer_count' => 1185,
            'stats_source_note' => 'Sumber teruji.',
            'bumdes_name' => 'BUMDes Cipta Mulya Bersih',
            'bumdes_description' => 'Deskripsi BUMDes teruji.',
            'poktan_info' => 'Info Poktan teruji.',
            'address' => 'Jl. Raya Tanjung Kait 15530',
            'operating_hours' => 'Senin s.d. Jumat, 08.00 s.d. 15.00 WIB',
            'weekend_note' => 'Sabtu dan Minggu tutup',
            'transport_note' => 'Ojek pangkalan tersedia.',
            'phone' => '02159330000',
            'whatsapp' => '6281200000000',
            'email' => 'sekretariat@margamulya.desa.id',
            'maps_embed_url' => 'https://www.google.com/maps?q=-6.0364,106.5317&output=embed',
            'footer_about' => 'Ringkasan footer teruji.',
            'ai_enabled' => '1',
        ])->assertRedirect(route('admin.profile.edit'));

        $this->get('/')
            ->assertOk()
            ->assertSee('Judul Dinamis Teruji dari CMS')
            ->assertSee('8.500');
    }

    public function test_admin_crud_for_spec_v2_entities_and_operator_writer_assistant(): void
    {
        Storage::fake('public');
        $admin = User::where('email', 'admin@margamulya.desa.id')->firstOrFail();

        // Operator AI draft assistant
        $this->actingAs($admin)->postJson('/admin/informasi/bantu-tulis', [
            'notes' => 'Kelompok Tani Melati membersihkan saluran irigasi sawah pagi ini menjelang musim tanam.',
            'category' => 'berita',
        ])->assertOk()->assertJsonStructure(['draft' => ['title', 'excerpt', 'content', 'meta_title', 'meta_description', 'image_alt', 'wa_share_text']]);

        // Official CRUD
        $this->actingAs($admin)->post('/admin/perangkat', [
            'name' => 'Suherman',
            'position' => 'Sekretaris Desa',
            'department' => 'Pemerintahan Desa',
            'sort_order' => 2,
            'is_active' => '1',
        ])->assertRedirect(route('admin.officials.index'));

        $official = Official::where('name', 'Suherman')->firstOrFail();
        $this->actingAs($admin)->put("/admin/perangkat/{$official->id}", [
            'name' => 'Suherman Putra',
            'position' => 'Sekretaris Desa',
            'department' => 'Pemerintahan Desa',
            'sort_order' => 2,
            'is_active' => '1',
        ])->assertRedirect(route('admin.officials.index'));
        $this->actingAs($admin)->delete("/admin/perangkat/{$official->id}")->assertRedirect(route('admin.officials.index'));

        // FarmerGroup CRUD
        $this->actingAs($admin)->post('/admin/kelompok-tani', [
            'name' => 'Kelompok Tani Subur Teruji',
            'institution_type' => 'poktan',
            'kampung_area' => 'Kampung Kebon Baru',
            'commodities' => 'Padi, Jagung',
            'land_area_ha' => 12.5,
            'area_source_note' => 'Pendataan internal pengelola 2026',
            'verification_status' => 'terverifikasi',
            'is_active' => '1',
        ])->assertRedirect(route('admin.farmer-groups.index'));

        $group = FarmerGroup::where('name', 'Kelompok Tani Subur Teruji')->firstOrFail();
        $this->get('/pertanian')->assertOk()->assertSee('Kelompok Tani Subur Teruji');
        $this->actingAs($admin)->delete("/admin/kelompok-tani/{$group->id}")->assertRedirect(route('admin.farmer-groups.index'));

        // CommodityPrice CRUD
        $this->actingAs($admin)->post('/admin/harga-komoditas', [
            'commodity_name' => 'Kacang Tanah Kupas',
            'unit' => 'kg',
            'dry_price_per_kg' => 18000,
            'dry_standard_moisture' => 12.0,
            'dry_buyer_label' => 'Pasar Mauk',
            'wet_price_per_kg' => 14000,
            'default_initial_moisture' => 22.0,
            'source_authority' => 'Survei Pasar Mauk 2026',
            'is_calculator_enabled' => '1',
        ])->assertRedirect(route('admin.commodity-prices.index'));

        $price = CommodityPrice::where('commodity_name', 'Kacang Tanah Kupas')->firstOrFail();
        $this->get('/bumdes')->assertOk()->assertSee('Kacang Tanah Kupas');
        $this->actingAs($admin)->delete("/admin/harga-komoditas/{$price->id}")->assertRedirect(route('admin.commodity-prices.index'));

        // Post CRUD + slug history 301 redirect
        $this->actingAs($admin)->post('/admin/informasi', [
            'title' => 'Pengumuman Kerja Bakti Saluran Irigasi',
            'category' => 'pengumuman',
            'excerpt' => 'Gotong royong pembersihan irigasi kampung.',
            'content' => 'Warga diimbau membawa perlengkapan kebersihan pada Jumat pagi.',
            'is_published' => '1',
            'thumbnail' => UploadedFile::fake()->image('irigasi.jpg', 800, 600),
            'image_alt' => 'Pembersihan irigasi persawahan',
        ])->assertRedirect(route('admin.posts.index'));

        $post = Post::where('title', 'Pengumuman Kerja Bakti Saluran Irigasi')->firstOrFail();
        $oldSlug = $post->slug;

        $this->actingAs($admin)->put("/admin/informasi/{$post->id}", [
            'title' => 'Pengumuman Kerja Bakti Saluran Irigasi Lanjutan',
            'category' => 'pengumuman',
            'excerpt' => 'Gotong royong lanjutan.',
            'content' => 'Jadwal kerja bakti dilanjutkan.',
            'is_published' => '1',
        ])->assertRedirect(route('admin.posts.index'));

        $this->get('/kabar/'.$oldSlug)->assertStatus(301);
        $this->actingAs($admin)->delete("/admin/informasi/{$post->id}")->assertRedirect(route('admin.posts.index'));

        // Product CRUD
        $this->actingAs($admin)->post('/admin/produk', [
            'name' => 'Bibit Jagung Unggul Desa',
            'sector' => 'bumdes',
            'category' => 'pertanian',
            'status' => 'tersedia',
            'unit' => 'kg',
            'price_info' => 'Rp15.000 / kg',
            'estimated_price' => 15000,
            'seller_name' => 'BUMDes Marga Mulya',
            'whatsapp_number' => '628123456789',
            'description' => 'Bibit siap tanam untuk anggota kelompok tani.',
            'image' => UploadedFile::fake()->image('bibit.jpg', 600, 400),
        ])->assertRedirect(route('admin.products.index'));

        $product = Product::where('name', 'Bibit Jagung Unggul Desa')->firstOrFail();
        $this->get('/bumdes')->assertOk()->assertSee('Bibit Jagung Unggul Desa');
        $this->actingAs($admin)->delete("/admin/produk/{$product->id}")->assertRedirect(route('admin.products.index'));

        // Gallery CRUD
        $this->actingAs($admin)->post('/admin/galeri', [
            'title' => 'Foto Panen Padi Bersama',
            'alt_text' => 'Foto dokumentasi panen padi kelompok tani',
            'media_type' => 'photo',
            'category' => 'pertanian',
            'description' => 'Dokumentasi panen raya.',
            'media_file' => UploadedFile::fake()->image('panen.jpg', 800, 600),
        ])->assertRedirect(route('admin.galleries.index'));

        $gallery = Gallery::where('title', 'Foto Panen Padi Bersama')->firstOrFail();
        $this->get('/galeri')->assertOk()->assertSee('Foto Panen Padi Bersama');
        $this->actingAs($admin)->delete("/admin/galeri/{$gallery->id}")->assertRedirect(route('admin.galleries.index'));

        // BuyerInquiry status update
        $inquiry = BuyerInquiry::firstOrFail();
        $this->actingAs($admin)->get("/admin/permintaan/{$inquiry->id}")->assertOk();
        $this->actingAs($admin)->patch("/admin/permintaan/{$inquiry->id}/status", [
            'status' => 'selesai',
            'admin_notes' => 'Sudah dihubungi via WhatsApp',
        ])->assertRedirect();
        $this->assertSame('selesai', $inquiry->fresh()->status);

        // Message read & delete
        $message = Message::unread()->firstOrFail();
        $this->actingAs($admin)->get("/admin/pesan/{$message->id}")->assertOk();
        $this->assertTrue($message->fresh()->is_read);
        $this->actingAs($admin)->delete("/admin/pesan/{$message->id}")->assertRedirect(route('admin.messages.index'));
    }
}
