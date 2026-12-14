<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\Sale;
use App\Models\SaleDetail;
use App\Models\Stock;
use App\Models\StoreProfile;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class QA_ModernBakeryTest extends TestCase
{
    use RefreshDatabase;

    private function createUser(string $role, ?string $username = null, string $password = 'password123'): User
    {
        return User::factory()->create([
            'nama' => ucfirst($role) . ' Test',
            'username' => $username ?? ($role . '_' . uniqid()),
            'password' => $password,
            'role' => $role,
        ]);
    }

    private function createProduct(array $overrides = [], int $stockQty = 20, string $satuan = 'pcs'): Product
    {
        $product = Product::create(array_merge([
            'nama_produk' => 'Roti Coklat',
            'harga' => 10000,
            'kategori' => 'Roti',
            'deskripsi' => 'Roti lembut isi coklat',
            'foto_produk' => null,
        ], $overrides));

        Stock::create([
            'product_id' => $product->id,
            'jumlah' => $stockQty,
            'satuan' => $satuan,
            'keterangan' => 'Stok awal uji',
        ]);

        return $product;
    }

    private function createOnlineOrder(Product $product, int $qty = 2, string $status = 'Menunggu', string $paymentStatus = 'Menunggu Verifikasi', ?string $proofPath = 'bukti-transfer/sample.jpg'): Sale
    {
        $sale = Sale::create([
            'user_id' => null,
            'tanggal' => now(),
            'total' => $product->harga * $qty,
            'metode_bayar' => 'Transfer',
            'status' => $status,
            'jenis_transaksi' => 'online',
            'nama_pelanggan' => 'Budi Santoso',
            'no_telepon' => '081234567890',
            'alamat' => 'Jl. Mawar No. 10',
            'catatan' => 'Kirim sore',
            'bukti_transfer' => $proofPath,
            'status_pembayaran' => $paymentStatus,
        ]);

        SaleDetail::create([
            'sale_id' => $sale->id,
            'product_id' => $product->id,
            'jumlah' => $qty,
            'harga' => $product->harga,
            'subtotal' => $product->harga * $qty,
        ]);

        return $sale;
    }

    // =========================================================================
    // MODUL 1: LANDING PAGE
    // =========================================================================

    public function test_TC001_landing_page_accessible_by_guest(): void
    {
        $res = $this->get(route('home'));
        $res->assertOk();
        $res->assertSee('MODERN');
        $res->assertSee(route('online.index'));
    }

    public function test_TC003_authenticated_users_redirected_from_home_by_role(): void
    {
        $owner = $this->createUser('owner');
        $this->actingAs($owner)->get(route('home'))->assertRedirect(route('owner.dashboard'));

        foreach (['admin', 'kasir', 'admin_kasir'] as $role) {
            $user = $this->createUser($role);
            $this->actingAs($user)->get(route('home'))->assertRedirect(route('admin.dashboard'));
        }
    }

    // =========================================================================
    // MODUL 2: KATALOG PEMBELI ONLINE
    // =========================================================================

    public function test_TC005_online_catalog_accessible_without_login_and_shows_in_stock_products(): void
    {
        $this->createProduct(['nama_produk' => 'Roti Coklat', 'harga' => 10000], 15);

        $res = $this->get(route('online.index'));
        $res->assertOk();
        $res->assertSee('Roti Coklat');
        $res->assertSee('Rp10.000');
        $res->assertSee('Stok tersedia: 15');
    }

    public function test_TC006_online_catalog_hides_zero_stock_and_missing_stock_products(): void
    {
        $this->createProduct(['nama_produk' => 'Produk Ada Stok'], 5);
        $this->createProduct(['nama_produk' => 'Produk Habis'], 0);
        Product::create([
            'nama_produk' => 'Produk Tanpa Record Stok',
            'harga' => 9000,
            'kategori' => 'Roti',
        ]);

        $res = $this->get(route('online.index'));
        $res->assertOk();
        $res->assertSee('Produk Ada Stok');
        $res->assertDontSee('Produk Habis');
        $res->assertDontSee('Produk Tanpa Record Stok');
    }

    public function test_TC007_online_catalog_shows_empty_state_when_no_products_available(): void
    {
        $this->createProduct(['nama_produk' => 'Roti Kosong'], 0);

        $res = $this->get(route('online.index'));
        $res->assertOk();
        $res->assertSee('Belum Ada Produk Tersedia');
    }

    // =========================================================================
    // MODUL 3: KERANJANG BELANJA
    // =========================================================================

    public function test_TC009_guest_can_add_product_to_online_cart_and_view_total(): void
    {
        $product = $this->createProduct(['nama_produk' => 'Roti Keju', 'harga' => 12000], 10);

        $res = $this->post(route('online.cart.add'), [
            'product_id' => $product->id,
            'jumlah' => 2,
        ]);

        $res->assertRedirect(route('online.cart'));
        $res->assertSessionHas('online_cart', [$product->id => ['jumlah' => 2]]);

        $cartRes = $this->get(route('online.cart'));
        $cartRes->assertOk();
        $cartRes->assertSee('Roti Keju');
        $cartRes->assertSee('Rp24.000');
    }

    public function test_TC010_adding_same_product_accumulates_cart_quantity_within_stock(): void
    {
        $product = $this->createProduct(['nama_produk' => 'Roti Pisang'], 5);

        $this->withSession(['online_cart' => [$product->id => ['jumlah' => 2]]])
            ->post(route('online.cart.add'), [
                'product_id' => $product->id,
                'jumlah' => 3,
            ])
            ->assertRedirect(route('online.cart'))
            ->assertSessionHas('online_cart', [$product->id => ['jumlah' => 5]]);
    }

    public function test_TC011_add_to_cart_rejects_quantity_exceeding_stock(): void
    {
        $product = $this->createProduct(['nama_produk' => 'Roti Abon'], 5);

        $this->post(route('online.cart.add'), [
            'product_id' => $product->id,
            'jumlah' => 6,
        ])->assertSessionHas('error');

        $this->withSession(['online_cart' => [$product->id => ['jumlah' => 3]]])
            ->post(route('online.cart.add'), [
                'product_id' => $product->id,
                'jumlah' => 3,
            ])
            ->assertSessionHas('error')
            ->assertSessionHas('online_cart', [$product->id => ['jumlah' => 3]]);
    }

    public function test_TC012_add_to_cart_rejects_invalid_product_or_quantity(): void
    {
        $product = $this->createProduct([], 5);

        $this->post(route('online.cart.add'), ['product_id' => 99999, 'jumlah' => 1])
            ->assertSessionHasErrors('product_id');

        $this->post(route('online.cart.add'), ['product_id' => $product->id, 'jumlah' => 0])
            ->assertSessionHasErrors('jumlah');

        $this->post(route('online.cart.add'), ['product_id' => $product->id, 'jumlah' => -2])
            ->assertSessionHasErrors('jumlah');
    }

    public function test_TC013_guest_can_update_cart_quantity_and_recalculate_total(): void
    {
        $product = $this->createProduct(['nama_produk' => 'Roti Keju', 'harga' => 12000], 10);

        $this->withSession(['online_cart' => [$product->id => ['jumlah' => 2]]])
            ->put(route('online.cart.update', $product->id), ['jumlah' => 4])
            ->assertSessionHas('success')
            ->assertSessionHas('online_cart', [$product->id => ['jumlah' => 4]]);

        $this->get(route('online.cart'))->assertOk()->assertSee('Rp48.000');
    }

    public function test_TC014_update_cart_rejects_excess_quantity_or_missing_item(): void
    {
        $productA = $this->createProduct(['nama_produk' => 'Produk A'], 5);
        $productB = $this->createProduct(['nama_produk' => 'Produk B'], 5);

        $this->withSession(['online_cart' => [$productA->id => ['jumlah' => 2]]])
            ->put(route('online.cart.update', $productA->id), ['jumlah' => 6])
            ->assertSessionHas('error')
            ->assertSessionHas('online_cart', [$productA->id => ['jumlah' => 2]]);

        $this->withSession(['online_cart' => [$productA->id => ['jumlah' => 2]]])
            ->put(route('online.cart.update', $productB->id), ['jumlah' => 1])
            ->assertSessionHas('error');
    }

    public function test_TC015_guest_can_remove_item_from_cart_and_see_empty_state(): void
    {
        $product = $this->createProduct(['nama_produk' => 'Roti Sus'], 10);

        $this->withSession(['online_cart' => [$product->id => ['jumlah' => 2]]])
            ->delete(route('online.cart.remove', $product->id))
            ->assertSessionHas('success')
            ->assertSessionHas('online_cart', []);

        $this->get(route('online.cart'))
            ->assertOk()
            ->assertSee('Keranjang Masih Kosong');
    }

    // =========================================================================
    // MODUL 4: CHECKOUT & UPLOAD BUKTI TRANSFER
    // =========================================================================

    public function test_TC016_checkout_page_displays_order_summary_and_total(): void
    {
        $product = $this->createProduct(['nama_produk' => 'Roti Coklat', 'harga' => 10000], 10);

        $res = $this->withSession(['online_cart' => [$product->id => ['jumlah' => 2]]])
            ->get(route('online.checkout'));

        $res->assertOk();
        $res->assertSee('Roti Coklat');
        $res->assertSee('Rp20.000');
    }

    public function test_TC017_checkout_redirects_to_catalog_when_cart_is_empty(): void
    {
        Storage::fake('public');

        $this->get(route('online.checkout'))
            ->assertRedirect(route('online.index'))
            ->assertSessionHas('error');

        $this->post(route('online.checkout.store'), [
            'nama_pelanggan' => 'Budi',
            'no_telepon' => '0812345678',
            'alamat' => 'Jl. Test',
            'bukti_transfer' => UploadedFile::fake()->image('bukti.jpg'),
        ])->assertRedirect(route('online.index'))->assertSessionHas('error');

        $this->assertDatabaseCount('sales', 0);
    }

    public function test_TC018_checkout_stores_order_uploads_proof_decrements_stock_and_clears_cart(): void
    {
        Storage::fake('public');
        $product = $this->createProduct(['nama_produk' => 'Roti Coklat', 'harga' => 10000], 10);

        $res = $this->withSession(['online_cart' => [$product->id => ['jumlah' => 3]]])
            ->post(route('online.checkout.store'), [
                'nama_pelanggan' => 'Budi Santoso',
                'no_telepon' => '081234567890',
                'alamat' => 'Jl. Mawar No. 10',
                'catatan' => 'Tanpa plastik',
                'bukti_transfer' => UploadedFile::fake()->image('bukti.jpg', 400, 400),
            ]);

        $res->assertRedirect(route('online.index'));
        $res->assertSessionHas('success');
        $res->assertSessionMissing('online_cart');

        $this->assertDatabaseHas('stocks', [
            'product_id' => $product->id,
            'jumlah' => 7,
        ]);

        $sale = Sale::firstOrFail();
        $this->assertEquals(30000, (float) $sale->total);
        Storage::disk('public')->assertExists($sale->bukti_transfer);
    }

    public function test_TC019_checkout_validates_required_fields_and_length_boundaries(): void
    {
        Storage::fake('public');
        $product = $this->createProduct([], 10);

        $this->withSession(['online_cart' => [$product->id => ['jumlah' => 1]]])
            ->post(route('online.checkout.store'), [])
            ->assertSessionHasErrors(['nama_pelanggan', 'no_telepon', 'alamat', 'bukti_transfer']);

        $this->withSession(['online_cart' => [$product->id => ['jumlah' => 1]]])
            ->post(route('online.checkout.store'), [
                'nama_pelanggan' => str_repeat('a', 256),
                'no_telepon' => str_repeat('1', 21),
                'alamat' => 'Jl. Valid',
                'bukti_transfer' => UploadedFile::fake()->image('bukti.jpg'),
            ])
            ->assertSessionHasErrors(['nama_pelanggan', 'no_telepon']);

        $this->assertDatabaseCount('sales', 0);
    }

    public function test_TC020_checkout_validates_payment_proof_format_and_max_size(): void
    {
        Storage::fake('public');
        $product = $this->createProduct([], 10);

        $basePayload = [
            'nama_pelanggan' => 'Budi',
            'no_telepon' => '08123456789',
            'alamat' => 'Jl. Valid',
        ];

        $this->withSession(['online_cart' => [$product->id => ['jumlah' => 1]]])
            ->post(route('online.checkout.store'), array_merge($basePayload, [
                'bukti_transfer' => UploadedFile::fake()->create('bukti.pdf', 100, 'application/pdf'),
            ]))
            ->assertSessionHasErrors('bukti_transfer');

        $this->withSession(['online_cart' => [$product->id => ['jumlah' => 1]]])
            ->post(route('online.checkout.store'), array_merge($basePayload, [
                'bukti_transfer' => UploadedFile::fake()->image('bukti.gif'),
            ]))
            ->assertSessionHasErrors('bukti_transfer');

        $this->withSession(['online_cart' => [$product->id => ['jumlah' => 1]]])
            ->post(route('online.checkout.store'), array_merge($basePayload, [
                'bukti_transfer' => UploadedFile::fake()->create('besar.jpg', 2049, 'image/jpeg'),
            ]))
            ->assertSessionHasErrors('bukti_transfer');

        $this->withSession(['online_cart' => [$product->id => ['jumlah' => 1]]])
            ->post(route('online.checkout.store'), array_merge($basePayload, [
                'bukti_transfer' => UploadedFile::fake()->image('pas.png')->size(2048),
            ]))
            ->assertSessionHasNoErrors()
            ->assertRedirect(route('online.index'));
    }

    public function test_TC021_checkout_rolls_back_and_deletes_uploaded_proof_if_stock_insufficient(): void
    {
        Storage::fake('public');
        $product = $this->createProduct(['nama_produk' => 'Roti Terbatas'], 5);

        // Simulasikan stok turun menjadi 2 sebelum POST /checkout
        $product->stock()->update(['jumlah' => 2]);

        $res = $this->withSession(['online_cart' => [$product->id => ['jumlah' => 5]]])
            ->post(route('online.checkout.store'), [
                'nama_pelanggan' => 'Budi',
                'no_telepon' => '08123456789',
                'alamat' => 'Jl. Valid',
                'bukti_transfer' => UploadedFile::fake()->image('bukti.png'),
            ]);

        $res->assertSessionHasErrors('keranjang');
        $this->assertDatabaseCount('sales', 0);
        $this->assertDatabaseHas('stocks', ['product_id' => $product->id, 'jumlah' => 2]);
        $this->assertCount(0, Storage::disk('public')->allFiles('bukti-transfer'));
    }

    public function test_TC022_online_order_sale_attributes_are_consistent(): void
    {
        Storage::fake('public');
        $product = $this->createProduct(['harga' => 15000], 10);

        $this->withSession(['online_cart' => [$product->id => ['jumlah' => 2]]])
            ->post(route('online.checkout.store'), [
                'nama_pelanggan' => 'Siti',
                'no_telepon' => '0899887766',
                'alamat' => 'Jl. Kenanga 5',
                'catatan' => 'Pagi',
                'bukti_transfer' => UploadedFile::fake()->image('siti.webp'),
            ]);

        $sale = Sale::firstOrFail();
        $this->assertNull($sale->user_id);
        $this->assertSame('Transfer', $sale->metode_bayar);
        $this->assertSame('online', $sale->jenis_transaksi);
        $this->assertSame('Menunggu', $sale->status);
        $this->assertSame('Menunggu Verifikasi', $sale->status_pembayaran);
        $this->assertSame('Siti', $sale->nama_pelanggan);
    }

    // =========================================================================
    // MODUL 5: LOGIN & LOGOUT
    // =========================================================================

    public function test_TC024_valid_login_redirects_all_four_roles_correctly(): void
    {
        $owner = $this->createUser('owner', 'u_owner', 'pass1234');
        $this->post(route('login.process'), ['username' => 'u_owner', 'password' => 'pass1234'])
            ->assertRedirect(route('owner.dashboard'));
        $this->assertAuthenticatedAs($owner);
        $this->post(route('logout'));

        foreach (['admin', 'kasir', 'admin_kasir'] as $role) {
            $user = $this->createUser($role, 'u_' . $role, 'pass1234');
            $this->post(route('login.process'), ['username' => 'u_' . $role, 'password' => 'pass1234'])
                ->assertRedirect(route('admin.dashboard'));
            $this->assertAuthenticatedAs($user);
            $this->post(route('logout'));
        }
    }

    public function test_TC025_authenticated_user_visiting_login_redirects_to_dashboard(): void
    {
        $owner = $this->createUser('owner');
        $kasir = $this->createUser('kasir');

        $this->actingAs($owner)->get(route('login'))->assertRedirect(route('owner.dashboard'));
        $this->actingAs($kasir)->get(route('login'))->assertRedirect(route('admin.dashboard'));
    }

    public function test_TC026_login_fails_with_wrong_password_or_unknown_username(): void
    {
        $this->createUser('owner', 'owner_valid', 'benar123');

        $this->post(route('login.process'), ['username' => 'owner_valid', 'password' => 'salah'])
            ->assertSessionHasErrors('username');
        $this->assertGuest();

        $this->post(route('login.process'), ['username' => 'tidak_ada', 'password' => 'apapun'])
            ->assertSessionHasErrors('username');
        $this->assertGuest();
    }

    public function test_TC027_login_requires_username_and_password(): void
    {
        $this->post(route('login.process'), [])
            ->assertSessionHasErrors(['username', 'password']);
    }

    public function test_TC028_login_rejects_unknown_role_and_clears_session(): void
    {
        $this->createUser('guest_invalid', 'u_invalid', 'pass1234');

        $this->post(route('login.process'), ['username' => 'u_invalid', 'password' => 'pass1234'])
            ->assertRedirect(route('login'))
            ->assertSessionHasErrors('username');

        $this->assertGuest();
    }

    public function test_TC029_login_regenerates_session_id(): void
    {
        $this->createUser('owner', 'owner_sess', 'pass1234');

        $this->get(route('login'));
        $beforeId = session()->getId();

        $this->post(route('login.process'), ['username' => 'owner_sess', 'password' => 'pass1234'])
            ->assertRedirect(route('owner.dashboard'));

        $afterId = session()->getId();
        $this->assertNotSame($beforeId, $afterId);
    }

    public function test_TC030_logout_clears_session_and_redirects_to_login(): void
    {
        $admin = $this->createUser('admin');
        $this->actingAs($admin)->post(route('logout'))->assertRedirect(route('login'));
        $this->assertGuest();
        $this->get(route('admin.dashboard'))->assertRedirect(route('login'));
    }

    // =========================================================================
    // MODUL 6: ROLE-BASED ACCESS CONTROL (RBAC)
    // =========================================================================

    public function test_TC031_guest_cannot_access_protected_admin_or_owner_routes(): void
    {
        $routes = [
            ['GET', route('admin.dashboard')],
            ['GET', route('admin.profile')],
            ['GET', route('admin.products.index')],
            ['GET', route('admin.sales.create')],
            ['GET', route('admin.sales.history')],
            ['GET', route('admin.orders.index')],
            ['GET', route('admin.reports')],
            ['GET', route('owner.dashboard')],
            ['GET', route('owner.profile')],
            ['GET', route('owner.users')],
            ['GET', route('owner.reports')],
            ['POST', route('logout')],
        ];

        foreach ($routes as [$method, $url]) {
            $this->call($method, $url)->assertRedirect(route('login'));
        }
    }

    public function test_TC032_owner_is_forbidden_from_all_admin_routes(): void
    {
        $owner = $this->createUser('owner');
        $product = $this->createProduct();
        $onlineOrder = $this->createOnlineOrder($product);

        $this->actingAs($owner);
        $this->get(route('admin.dashboard'))->assertForbidden();
        $this->get(route('admin.profile'))->assertForbidden();
        $this->get(route('admin.products.index'))->assertForbidden();
        $this->get(route('admin.sales.create'))->assertForbidden();
        $this->get(route('admin.sales.history'))->assertForbidden();
        $this->get(route('admin.orders.index'))->assertForbidden();
        $this->post(route('admin.orders.verify', $onlineOrder))->assertForbidden();
        $this->post(route('admin.orders.reject', $onlineOrder))->assertForbidden();
        $this->get(route('admin.reports'))->assertForbidden();
    }

    public function test_TC033_admin_kasir_and_admin_kasir_roles_all_access_admin_routes(): void
    {
        foreach (['admin', 'kasir', 'admin_kasir'] as $role) {
            $user = $this->createUser($role);
            $this->actingAs($user);
            $this->get(route('admin.dashboard'))->assertOk();
            $this->get(route('admin.profile'))->assertOk();
            $this->get(route('admin.products.index'))->assertOk();
            $this->get(route('admin.sales.create'))->assertOk();
            $this->get(route('admin.sales.history'))->assertOk();
            $this->get(route('admin.orders.index'))->assertOk();
            $this->get(route('admin.reports'))->assertOk();
        }
    }

    public function test_TC034_admin_kasir_roles_are_forbidden_from_all_owner_routes(): void
    {
        foreach (['admin', 'kasir', 'admin_kasir'] as $role) {
            $user = $this->createUser($role);
            $this->actingAs($user);
            $this->get(route('owner.dashboard'))->assertForbidden();
            $this->get(route('owner.profile'))->assertForbidden();
            $this->put(route('owner.profile.update'), [])->assertForbidden();
            $this->get(route('owner.users'))->assertForbidden();
            $this->post(route('owner.users.store'), [])->assertForbidden();
            $this->get(route('owner.reports'))->assertForbidden();
        }
    }

    // =========================================================================
    // MODUL 7: DASHBOARD ADMIN
    // =========================================================================

    public function test_TC037_admin_dashboard_calculates_today_stats_accurately(): void
    {
        $admin = $this->createUser('admin_kasir');
        $p1 = $this->createProduct(['nama_produk' => 'Roti 1', 'harga' => 50000], 3);
        $p2 = $this->createProduct(['nama_produk' => 'Roti 2', 'harga' => 20000], 20);

        $saleDone = Sale::create([
            'user_id' => $admin->id,
            'tanggal' => now(),
            'total' => 50000,
            'metode_bayar' => 'Cash',
            'status' => 'Selesai',
        ]);
        SaleDetail::create([
            'sale_id' => $saleDone->id,
            'product_id' => $p1->id,
            'jumlah' => 1,
            'harga' => 50000,
            'subtotal' => 50000,
        ]);

        $this->createOnlineOrder($p2, 1, 'Menunggu', 'Menunggu Verifikasi');

        $res = $this->actingAs($admin)->get(route('admin.dashboard'));
        $res->assertOk();
        $res->assertSee('Rp 50.000');
    }

    public function test_TC038_admin_dashboard_handles_online_orders_with_null_user(): void
    {
        $admin = $this->createUser('admin');
        $product = $this->createProduct([], 15);
        for ($i = 0; $i < 6; $i++) {
            $this->createOnlineOrder($product, 1);
        }

        $this->actingAs($admin)->get(route('admin.dashboard'))->assertOk();
    }

    // =========================================================================
    // MODUL 8: PROFIL ADMIN / KASIR
    // =========================================================================

    public function test_TC041_admin_and_kasir_can_view_own_profile(): void
    {
        $kasir = $this->createUser('kasir', 'kasir_profil');
        $res = $this->actingAs($kasir)->get(route('admin.profile'));
        $res->assertOk();
        $res->assertSee($kasir->nama);
        $res->assertSee('kasir_profil');
        $res->assertSee('kasir');
        $res->assertSee(route('admin.dashboard'));
    }

    public function test_TC043_owner_and_guest_cannot_access_admin_profile(): void
    {
        $this->get(route('admin.profile'))->assertRedirect(route('login'));
        $owner = $this->createUser('owner');
        $this->actingAs($owner)->get(route('admin.profile'))->assertForbidden();
    }

    // =========================================================================
    // MODUL 9: MANAJEMEN PRODUK
    // =========================================================================

    public function test_TC044_admin_product_index_displays_products_and_stock_stats(): void
    {
        $admin = $this->createUser('admin');
        $this->createProduct(['nama_produk' => 'Stok Banyak'], 15);
        $this->createProduct(['nama_produk' => 'Stok Menipis'], 3);
        $this->createProduct(['nama_produk' => 'Stok Kosong'], 0);

        $res = $this->actingAs($admin)->get(route('admin.products.index'));
        $res->assertOk();
        $res->assertSee('Stok Banyak');
        $res->assertSee('Stok Menipis');
        $res->assertSee('Stok Kosong');
    }

    public function test_TC045_admin_can_create_product_with_photo_and_initial_stock(): void
    {
        Storage::fake('public');
        $admin = $this->createUser('admin');

        $res = $this->actingAs($admin)->post(route('admin.products.store'), [
            'nama_produk' => 'Baguette',
            'kategori' => 'Roti',
            'harga' => 22000,
            'deskripsi' => 'Roti Prancis',
            'foto_produk' => UploadedFile::fake()->image('baguette.jpg'),
            'jumlah_stok' => 15,
            'satuan' => 'pcs',
            'keterangan_stok' => 'Batch pagi',
        ]);

        $res->assertRedirect(route('admin.products.index'));
        $product = Product::where('nama_produk', 'Baguette')->firstOrFail();
        $this->assertDatabaseHas('stocks', ['product_id' => $product->id, 'jumlah' => 15, 'satuan' => 'pcs']);
        Storage::disk('public')->assertExists($product->foto_produk);
    }

    public function test_TC046_product_creation_validates_invalid_inputs_and_leaves_no_orphan_photo(): void
    {
        Storage::fake('public');
        $admin = $this->createUser('admin');

        $this->actingAs($admin)->post(route('admin.products.store'), [])
            ->assertSessionHasErrors(['nama_produk', 'harga', 'kategori', 'jumlah_stok', 'satuan']);

        $this->actingAs($admin)->post(route('admin.products.store'), [
            'nama_produk' => 'Invalid',
            'harga' => -1,
            'kategori' => 'Roti',
            'jumlah_stok' => -1,
            'satuan' => 'pcs',
            'foto_produk' => UploadedFile::fake()->create('doc.pdf', 100, 'application/pdf'),
        ])->assertSessionHasErrors(['harga', 'jumlah_stok', 'foto_produk']);

        $this->actingAs($admin)->post(route('admin.products.store'), [
            'nama_produk' => 'Terlalu Besar',
            'harga' => 5000,
            'kategori' => 'Roti',
            'jumlah_stok' => 5,
            'satuan' => 'pcs',
            'foto_produk' => UploadedFile::fake()->create('big.jpg', 2049, 'image/jpeg'),
        ])->assertSessionHasErrors('foto_produk');

        $this->assertCount(0, Storage::disk('public')->allFiles('products'));
    }

    public function test_TC047_product_detail_displays_stock_badges_delete_button_and_404(): void
    {
        $admin = $this->createUser('admin');
        $ok = $this->createProduct(['nama_produk' => 'Aman'], 10);
        $low = $this->createProduct(['nama_produk' => 'Tipis'], 3);
        $empty = $this->createProduct(['nama_produk' => 'Nol'], 0);

        $this->actingAs($admin)->get(route('admin.products.show', $ok))->assertOk()->assertSee('Tersedia')->assertSee('Hapus Produk');
        $this->actingAs($admin)->get(route('admin.products.show', $low))->assertOk()->assertSee('Stok Menipis');
        $this->actingAs($admin)->get(route('admin.products.show', $empty))->assertOk()->assertSee('Habis');
        $this->actingAs($admin)->get('/admin/produk/99999')->assertNotFound();
    }

    public function test_TC048_admin_can_update_product_stock_and_replace_old_photo(): void
    {
        Storage::fake('public');
        $admin = $this->createUser('admin');
        $oldPath = UploadedFile::fake()->image('lama.jpg')->store('products', 'public');
        $product = $this->createProduct(['foto_produk' => $oldPath], 10);

        $this->actingAs($admin)->put(route('admin.products.update', $product), [
            'nama_produk' => 'Roti Baru',
            'kategori' => 'Pastry',
            'harga' => 25000,
            'jumlah_stok' => 40,
            'satuan' => 'box',
            'foto_produk' => UploadedFile::fake()->image('baru.png'),
        ])->assertRedirect(route('admin.products.index'));

        $product->refresh();
        $this->assertSame('Roti Baru', $product->nama_produk);
        $this->assertDatabaseHas('stocks', ['product_id' => $product->id, 'jumlah' => 40, 'satuan' => 'box']);
        Storage::disk('public')->assertMissing($oldPath);
        Storage::disk('public')->assertExists($product->foto_produk);
    }

    public function test_TC049_admin_can_delete_unused_product_and_photo(): void
    {
        Storage::fake('public');
        $admin = $this->createUser('admin');
        $photo = UploadedFile::fake()->image('hapus.jpg')->store('products', 'public');
        $product = $this->createProduct(['foto_produk' => $photo], 10);

        $this->actingAs($admin)->delete(route('admin.products.destroy', $product))
            ->assertRedirect(route('admin.products.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseMissing('products', ['id' => $product->id]);
        $this->assertDatabaseMissing('stocks', ['product_id' => $product->id]);
        Storage::disk('public')->assertMissing($photo);
    }

    public function test_TC050_admin_cannot_delete_product_used_in_sales(): void
    {
        $admin = $this->createUser('admin');
        $product = $this->createProduct([], 10);
        $this->createOnlineOrder($product, 1);

        $this->actingAs($admin)->delete(route('admin.products.destroy', $product))
            ->assertRedirect(route('admin.products.index'))
            ->assertSessionHas('error');

        $this->assertDatabaseHas('products', ['id' => $product->id]);
    }

    public function test_TC051_regression_product_create_sidebar_should_not_link_to_owner_routes(): void
    {
        $admin = $this->createUser('admin');
        $res = $this->actingAs($admin)->get(route('admin.products.create'));
        $res->assertOk();
        $res->assertDontSee(route('owner.users'));
        $res->assertDontSee(route('owner.profile'));
        $res->assertDontSee(route('owner.reports'));
        $res->assertSee(route('admin.orders.index'));
    }

    public function test_TC052_regression_product_edit_should_support_lainnya_category(): void
    {
        $admin = $this->createUser('admin');
        $product = $this->createProduct(['kategori' => 'Lainnya'], 10);

        $res = $this->actingAs($admin)->get(route('admin.products.edit', $product));
        $res->assertOk();
        $res->assertSee('value="Lainnya"', false);
    }

    // =========================================================================
    // MODUL 10: TRANSAKSI KASIR OFFLINE
    // =========================================================================

    public function test_TC054_cashier_cash_sale_decrements_stock_and_redirects_to_receipt(): void
    {
        $kasir = $this->createUser('kasir');
        $product = $this->createProduct(['harga' => 15000], 20);

        $res = $this->actingAs($kasir)->post(route('admin.sales.store'), [
            'product_id' => [$product->id],
            'jumlah' => [3],
            'metode_bayar' => 'Cash',
            'jumlah_bayar' => 50000,
        ]);

        $sale = Sale::firstOrFail();
        $res->assertRedirect(route('admin.sales.receipt', $sale));
        $res->assertSessionHas('jumlah_bayar', 50000.0);
        $res->assertSessionHas('kembalian', 5000.0);
        $this->assertDatabaseHas('stocks', ['product_id' => $product->id, 'jumlah' => 17]);
        $this->assertSame('offline', $sale->jenis_transaksi);
        $this->assertSame('Selesai', $sale->status);
    }

    public function test_TC055_cashier_qris_and_transfer_set_paid_amount_to_total(): void
    {
        $kasir = $this->createUser('kasir');
        $product = $this->createProduct(['harga' => 15000], 10);

        $resQris = $this->actingAs($kasir)->post(route('admin.sales.store'), [
            'product_id' => [$product->id],
            'jumlah' => [2],
            'metode_bayar' => 'QRIS',
            'jumlah_bayar' => 0,
        ]);
        $resQris->assertSessionHas('jumlah_bayar', 30000.0)->assertSessionHas('kembalian', 0);

        $resTransfer = $this->actingAs($kasir)->post(route('admin.sales.store'), [
            'product_id' => [$product->id],
            'jumlah' => [1],
            'metode_bayar' => 'Transfer',
            'jumlah_bayar' => 0,
        ]);
        $resTransfer->assertSessionHas('jumlah_bayar', 15000.0)->assertSessionHas('kembalian', 0);
        $this->assertDatabaseHas('stocks', ['product_id' => $product->id, 'jumlah' => 7]);
    }

    public function test_TC056_cashier_skips_zero_quantity_items(): void
    {
        $kasir = $this->createUser('kasir');
        $p1 = $this->createProduct(['harga' => 15000], 10);
        $p2 = $this->createProduct(['nama_produk' => 'Donat', 'harga' => 8000], 10);

        $this->actingAs($kasir)->post(route('admin.sales.store'), [
            'product_id' => [$p1->id, $p2->id],
            'jumlah' => [2, 0],
            'metode_bayar' => 'Cash',
            'jumlah_bayar' => 50000,
        ])->assertSessionHasNoErrors();

        $this->assertDatabaseHas('sales', ['total' => 30000]);
        $this->assertDatabaseHas('stocks', ['product_id' => $p2->id, 'jumlah' => 10]);
    }

    public function test_TC057_cashier_rejects_empty_cart_invalid_product_invalid_method_or_missing_amount(): void
    {
        $kasir = $this->createUser('kasir');
        $product = $this->createProduct([], 10);

        $this->actingAs($kasir)->post(route('admin.sales.store'), [
            'product_id' => [], 'jumlah' => [], 'metode_bayar' => 'Cash', 'jumlah_bayar' => 10000,
        ])->assertSessionHasErrors('product_id');

        $this->actingAs($kasir)->post(route('admin.sales.store'), [
            'product_id' => [99999], 'jumlah' => [1], 'metode_bayar' => 'Cash', 'jumlah_bayar' => 10000,
        ])->assertSessionHasErrors('product_id.0');

        $this->actingAs($kasir)->post(route('admin.sales.store'), [
            'product_id' => [$product->id], 'jumlah' => [0], 'metode_bayar' => 'Cash', 'jumlah_bayar' => 10000,
        ])->assertSessionHasErrors('transaksi');

        $this->actingAs($kasir)->post(route('admin.sales.store'), [
            'product_id' => [$product->id], 'jumlah' => [1], 'metode_bayar' => 'Debit', 'jumlah_bayar' => 10000,
        ])->assertSessionHasErrors('metode_bayar');

        $this->actingAs($kasir)->post(route('admin.sales.store'), [
            'product_id' => [$product->id], 'jumlah' => [1], 'metode_bayar' => 'Cash',
        ])->assertSessionHasErrors('jumlah_bayar');
    }

    public function test_TC058_cashier_rejects_insufficient_cash_payment(): void
    {
        $kasir = $this->createUser('kasir');
        $product = $this->createProduct(['harga' => 15000], 10);

        $this->actingAs($kasir)->post(route('admin.sales.store'), [
            'product_id' => [$product->id],
            'jumlah' => [2],
            'metode_bayar' => 'Cash',
            'jumlah_bayar' => 29999,
        ])->assertSessionHasErrors('transaksi');

        $this->assertDatabaseCount('sales', 0);
        $this->assertDatabaseHas('stocks', ['product_id' => $product->id, 'jumlah' => 10]);
    }

    public function test_TC059_cashier_rolls_back_all_items_when_one_product_lacks_stock(): void
    {
        $kasir = $this->createUser('kasir');
        $p1 = $this->createProduct(['nama_produk' => 'Cukup', 'harga' => 10000], 10);
        $p2 = $this->createProduct(['nama_produk' => 'Kurang', 'harga' => 10000], 2);

        $this->actingAs($kasir)->post(route('admin.sales.store'), [
            'product_id' => [$p1->id, $p2->id],
            'jumlah' => [2, 5],
            'metode_bayar' => 'Cash',
            'jumlah_bayar' => 200000,
        ])->assertSessionHasErrors('transaksi');

        $this->assertDatabaseCount('sales', 0);
        $this->assertDatabaseHas('stocks', ['product_id' => $p1->id, 'jumlah' => 10]);
        $this->assertDatabaseHas('stocks', ['product_id' => $p2->id, 'jumlah' => 2]);
    }

    // =========================================================================
    // MODUL 11: RIWAYAT, DETAIL & STRUK PENJUALAN
    // =========================================================================

    public function test_TC061_admin_can_view_offline_sales_history(): void
    {
        $kasir = $this->createUser('kasir');
        $product = $this->createProduct([], 10);
        $sale = Sale::create([
            'user_id' => $kasir->id,
            'tanggal' => now(),
            'total' => 20000,
            'metode_bayar' => 'Cash',
            'status' => 'Selesai',
        ]);
        SaleDetail::create([
            'sale_id' => $sale->id,
            'product_id' => $product->id,
            'jumlah' => 2,
            'harga' => 10000,
            'subtotal' => 20000,
        ]);

        $res = $this->actingAs($kasir)->get(route('admin.sales.history'));
        $res->assertOk();
        $res->assertSee($kasir->nama);
        $res->assertSeeText('20.000');
    }

    public function test_TC062_regression_sales_history_show_and_receipt_handle_null_user_without_500(): void
    {
        $admin = $this->createUser('admin');
        $product = $this->createProduct([], 10);
        $onlineOrder = $this->createOnlineOrder($product, 1);

        $this->actingAs($admin)->get(route('admin.sales.history'))->assertOk();
        $this->actingAs($admin)->get(route('admin.sales.show', $onlineOrder))->assertOk();
        $this->actingAs($admin)->get(route('admin.sales.receipt', $onlineOrder))->assertOk();
    }

    public function test_TC063_admin_can_view_sale_detail_and_404_for_missing(): void
    {
        $kasir = $this->createUser('kasir');
        $product = $this->createProduct(['nama_produk' => 'Croissant', 'harga' => 15000], 10);
        $sale = Sale::create([
            'user_id' => $kasir->id,
            'tanggal' => now(),
            'total' => 30000,
            'metode_bayar' => 'QRIS',
            'status' => 'Selesai',
        ]);
        SaleDetail::create([
            'sale_id' => $sale->id,
            'product_id' => $product->id,
            'jumlah' => 2,
            'harga' => 15000,
            'subtotal' => 30000,
        ]);

        $this->actingAs($kasir)->get(route('admin.sales.show', $sale))
            ->assertOk()
            ->assertSee('Croissant')
            ->assertSee('30.000');

        $this->actingAs($kasir)->get('/admin/penjualan/99999')->assertNotFound();
    }

    public function test_TC064_receipt_flash_payment_behavior_on_direct_vs_revisit(): void
    {
        $kasir = $this->createUser('kasir');
        $product = $this->createProduct(['harga' => 15000], 10);

        $redirectRes = $this->actingAs($kasir)->post(route('admin.sales.store'), [
            'product_id' => [$product->id],
            'jumlah' => [2],
            'metode_bayar' => 'Cash',
            'jumlah_bayar' => 50000,
        ]);

        $sale = Sale::firstOrFail();
        $this->actingAs($kasir)->get($redirectRes->headers->get('Location'))
            ->assertOk()
            ->assertSee('Kembalian')
            ->assertSeeText('20.000');

        // Revisit tanpa flash session: kembalian tidak persisten di DB saat ini
        $revisit = $this->actingAs($kasir)->get(route('admin.sales.receipt', $sale));
        $revisit->assertOk()->assertSee('30.000')->assertDontSee('Kembalian');
    }

    // =========================================================================
    // MODUL 12: NOTIFIKASI PESANAN ONLINE
    // =========================================================================

    public function test_TC066_admin_online_orders_lists_only_online_orders(): void
    {
        $admin = $this->createUser('admin');
        $product = $this->createProduct(['nama_produk' => 'Brownies'], 10);

        Sale::create([
            'user_id' => $admin->id,
            'tanggal' => now(),
            'total' => 99000,
            'metode_bayar' => 'Cash',
            'status' => 'Selesai',
            'jenis_transaksi' => 'offline',
        ]);
        $this->createOnlineOrder($product, 2);

        $res = $this->actingAs($admin)->get(route('admin.orders.index'));
        $res->assertOk();
        $res->assertSee('Budi Santoso');
        $res->assertSee('Brownies');
        $res->assertDontSee('99.000');
    }

    public function test_TC067_admin_online_orders_displays_empty_state(): void
    {
        $admin = $this->createUser('admin');
        $this->actingAs($admin)->get(route('admin.orders.index'))
            ->assertOk()
            ->assertSee('Belum Ada Pesanan Online');
    }

    public function test_TC068_admin_can_view_payment_proof_image_with_no_store_header(): void
    {
        Storage::fake('public');
        $admin = $this->createUser('admin');
        $product = $this->createProduct([], 10);
        $path = UploadedFile::fake()->image('proof.jpg')->store('bukti-transfer', 'public');
        $order = $this->createOnlineOrder($product, 1, 'Menunggu', 'Menunggu Verifikasi', $path);

        $res = $this->actingAs($admin)->get(route('admin.orders.proof', $order));
        $res->assertOk();
        $this->assertStringContainsString('no-store', (string) $res->headers->get('Cache-Control'));
    }

    public function test_TC069_payment_proof_returns_404_for_offline_or_missing_file(): void
    {
        Storage::fake('public');
        $admin = $this->createUser('admin');
        $product = $this->createProduct([], 10);

        $offline = Sale::create([
            'user_id' => $admin->id,
            'tanggal' => now(),
            'total' => 10000,
            'metode_bayar' => 'Cash',
            'status' => 'Selesai',
            'jenis_transaksi' => 'offline',
        ]);
        $noProof = $this->createOnlineOrder($product, 1, 'Menunggu', 'Menunggu Verifikasi', null);
        $missingFile = $this->createOnlineOrder($product, 1, 'Menunggu', 'Menunggu Verifikasi', 'bukti-transfer/tidak-ada.jpg');

        $this->actingAs($admin)->get(route('admin.orders.proof', $offline))->assertNotFound();
        $this->actingAs($admin)->get(route('admin.orders.proof', $noProof))->assertNotFound();
        $this->actingAs($admin)->get(route('admin.orders.proof', $missingFile))->assertNotFound();
    }

    // =========================================================================
    // MODUL 13: VERIFIKASI & PENOLAKAN PEMBAYARAN
    // =========================================================================

    public function test_TC070_admin_can_verify_pending_online_order_without_double_decrement(): void
    {
        $admin = $this->createUser('admin');
        $product = $this->createProduct([], 7);
        $order = $this->createOnlineOrder($product, 3);

        $this->actingAs($admin)->post(route('admin.orders.verify', $order))
            ->assertRedirect()
            ->assertSessionHas('success');

        $this->assertDatabaseHas('sales', [
            'id' => $order->id,
            'status_pembayaran' => 'Terverifikasi',
            'status' => 'Selesai',
        ]);
        $this->assertDatabaseHas('stocks', ['product_id' => $product->id, 'jumlah' => 7]);
    }

    public function test_TC071_admin_can_reject_pending_online_order_and_restore_all_stocks(): void
    {
        $admin = $this->createUser('admin');
        $p1 = $this->createProduct(['nama_produk' => 'Roti A'], 7);
        $p2 = $this->createProduct(['nama_produk' => 'Roti B'], 8);

        $order = Sale::create([
            'user_id' => null,
            'tanggal' => now(),
            'total' => 50000,
            'metode_bayar' => 'Transfer',
            'status' => 'Menunggu',
            'jenis_transaksi' => 'online',
            'nama_pelanggan' => 'Ani',
            'status_pembayaran' => 'Menunggu Verifikasi',
        ]);
        SaleDetail::create(['sale_id' => $order->id, 'product_id' => $p1->id, 'jumlah' => 3, 'harga' => 10000, 'subtotal' => 30000]);
        SaleDetail::create(['sale_id' => $order->id, 'product_id' => $p2->id, 'jumlah' => 2, 'harga' => 10000, 'subtotal' => 20000]);

        $this->actingAs($admin)->post(route('admin.orders.reject', $order))
            ->assertRedirect()
            ->assertSessionHas('success');

        $this->assertDatabaseHas('sales', [
            'id' => $order->id,
            'status_pembayaran' => 'Ditolak',
            'status' => 'Dibatalkan',
        ]);
        $this->assertDatabaseHas('stocks', ['product_id' => $p1->id, 'jumlah' => 10]);
        $this->assertDatabaseHas('stocks', ['product_id' => $p2->id, 'jumlah' => 10]);
    }

    public function test_TC072_processed_online_order_cannot_be_verified_or_rejected_again(): void
    {
        $admin = $this->createUser('admin');
        $product = $this->createProduct([], 10);
        $verified = $this->createOnlineOrder($product, 2, 'Selesai', 'Terverifikasi');
        $rejected = $this->createOnlineOrder($product, 2, 'Dibatalkan', 'Ditolak');

        $this->actingAs($admin)->post(route('admin.orders.reject', $verified))->assertSessionHas('error');
        $this->actingAs($admin)->post(route('admin.orders.verify', $rejected))->assertSessionHas('error');
        $this->actingAs($admin)->post(route('admin.orders.reject', $rejected))->assertSessionHas('error');

        $this->assertDatabaseHas('stocks', ['product_id' => $product->id, 'jumlah' => 10]);
    }

    public function test_TC073_verify_reject_returns_404_for_offline_and_409_when_stock_missing(): void
    {
        $admin = $this->createUser('admin');
        $product = $this->createProduct([], 5);
        $offline = Sale::create([
            'user_id' => $admin->id,
            'tanggal' => now(),
            'total' => 10000,
            'metode_bayar' => 'Cash',
            'status' => 'Selesai',
            'jenis_transaksi' => 'offline',
        ]);

        $this->actingAs($admin)->post(route('admin.orders.verify', $offline))->assertNotFound();
        $this->actingAs($admin)->post(route('admin.orders.reject', $offline))->assertNotFound();

        $order = $this->createOnlineOrder($product, 2);
        $product->stock()->delete();

        $this->actingAs($admin)->post(route('admin.orders.reject', $order))->assertStatus(409);
        $this->assertDatabaseHas('sales', ['id' => $order->id, 'status_pembayaran' => 'Menunggu Verifikasi']);
    }

    public function test_TC074_regression_online_orders_page_displays_flash_feedback_after_verify(): void
    {
        $admin = $this->createUser('admin');
        $res = $this->actingAs($admin)
            ->withSession(['success' => 'Pembayaran pesanan berhasil diverifikasi.'])
            ->get(route('admin.orders.index'));

        $res->assertOk();
        $res->assertSee('Pembayaran pesanan berhasil diverifikasi.');
    }

    // =========================================================================
    // MODUL 14: LAPORAN PENJUALAN
    // =========================================================================

    public function test_TC076_owner_sales_report_paginates_and_filters_by_date(): void
    {
        $owner = $this->createUser('owner');
        $kasir = $this->createUser('kasir');
        $product = $this->createProduct(['harga' => 10000], 50);

        for ($i = 0; $i < 11; $i++) {
            $s = Sale::create([
                'user_id' => $kasir->id,
                'tanggal' => '2026-12-01 10:00:00',
                'total' => 10000,
                'metode_bayar' => 'Cash',
                'status' => 'Selesai',
            ]);
            SaleDetail::create(['sale_id' => $s->id, 'product_id' => $product->id, 'jumlah' => 1, 'harga' => 10000, 'subtotal' => 10000]);
        }

        $target = Sale::create([
            'user_id' => $kasir->id,
            'tanggal' => '2026-12-10 14:00:00',
            'total' => 25000,
            'metode_bayar' => 'QRIS',
            'status' => 'Selesai',
        ]);
        SaleDetail::create(['sale_id' => $target->id, 'product_id' => $product->id, 'jumlah' => 2, 'harga' => 12500, 'subtotal' => 25000]);

        $this->actingAs($owner)->get(route('owner.reports'))->assertOk()->assertSee('page=2');

        $filtered = $this->actingAs($owner)->get(route('owner.reports', [
            'tanggal_mulai' => '2026-12-10',
            'tanggal_akhir' => '2026-12-10',
        ]));
        $filtered->assertOk()->assertSee('Rp 25.000');
    }

    public function test_TC077_regression_admin_sales_report_filter_form_targets_admin_route(): void
    {
        $admin = $this->createUser('admin');
        $res = $this->actingAs($admin)->get(route('admin.reports'));
        $res->assertOk();
        $res->assertSee('action="' . route('admin.reports') . '"', false);
        $res->assertDontSee('action="' . route('owner.reports') . '"', false);
    }

    public function test_TC078_sales_report_rejects_invalid_date_range_or_format(): void
    {
        $owner = $this->createUser('owner');
        $this->actingAs($owner)->get(route('owner.reports', [
            'tanggal_mulai' => '2026-12-31',
            'tanggal_akhir' => '2026-12-01',
        ]))->assertSessionHasErrors('tanggal_akhir');

        $this->actingAs($owner)->get(route('owner.reports', [
            'tanggal_mulai' => 'bukan-tanggal',
        ]))->assertSessionHasErrors('tanggal_mulai');
    }

    public function test_TC079_regression_sales_report_excludes_pending_and_cancelled_from_revenue(): void
    {
        $owner = $this->createUser('owner');
        $kasir = $this->createUser('kasir');
        $product = $this->createProduct(['harga' => 50000], 50);

        $done = Sale::create([
            'user_id' => $kasir->id,
            'tanggal' => now(),
            'total' => 50000,
            'metode_bayar' => 'Cash',
            'status' => 'Selesai',
        ]);
        SaleDetail::create(['sale_id' => $done->id, 'product_id' => $product->id, 'jumlah' => 2, 'harga' => 25000, 'subtotal' => 50000]);

        $this->createOnlineOrder($product, 1, 'Menunggu', 'Menunggu Verifikasi');
        $this->createOnlineOrder($product, 3, 'Dibatalkan', 'Ditolak');

        $res = $this->actingAs($owner)->get(route('owner.reports'));
        $res->assertOk();
        $res->assertSee('Rp 50.000');
        $res->assertDontSee('Rp 250.000');
    }

    public function test_TC080_sales_report_renders_online_order_with_null_user_safely(): void
    {
        $owner = $this->createUser('owner');
        $product = $this->createProduct(['nama_produk' => 'Kue Sus'], 10);
        $this->createOnlineOrder($product, 2, 'Selesai', 'Terverifikasi');

        $this->actingAs($owner)->get(route('owner.reports'))
            ->assertOk()
            ->assertSee('Kue Sus')
            ->assertSee('× 2');
    }

    public function test_TC081_sales_report_back_button_matches_authenticated_role(): void
    {
        $owner = $this->createUser('owner');
        $admin = $this->createUser('admin');

        $this->actingAs($owner)->get(route('owner.reports'))->assertOk()->assertSee(route('owner.dashboard'));
        $this->actingAs($admin)->get(route('admin.reports'))->assertOk()->assertSee(route('admin.dashboard'));
    }

    // =========================================================================
    // MODUL 15: DASHBOARD OWNER
    // =========================================================================

    public function test_TC082_owner_dashboard_renders_three_management_cards(): void
    {
        $owner = $this->createUser('owner');
        $res = $this->actingAs($owner)->get(route('owner.dashboard'));
        $res->assertOk();
        $res->assertSee($owner->nama);
        $res->assertSee(route('owner.reports'));
        $res->assertSee(route('owner.users'));
        $res->assertSee(route('owner.profile'));
    }

    // =========================================================================
    // MODUL 16: PROFIL TOKO & MANAJEMEN PENGGUNA
    // =========================================================================

    public function test_TC085_owner_can_create_and_update_store_profile(): void
    {
        $owner = $this->createUser('owner');

        $this->actingAs($owner)->put(route('owner.profile.update'), [
            'nama_toko' => 'Modern Bakery Gresik',
            'alamat' => 'Jl. Raya Menganti No. 12',
            'no_telepon' => '081234567890',
        ])->assertRedirect(route('owner.profile'))->assertSessionHas('success');

        $this->assertDatabaseCount('store_profiles', 1);

        $this->actingAs($owner)->put(route('owner.profile.update'), [
            'nama_toko' => 'Modern Bakery Utama',
            'alamat' => 'Jl. Baru No. 1',
            'no_telepon' => '089999999',
        ])->assertRedirect(route('owner.profile'));

        $this->assertDatabaseCount('store_profiles', 1);
        $this->assertDatabaseHas('store_profiles', ['nama_toko' => 'Modern Bakery Utama']);
    }

    public function test_TC086_store_profile_validates_required_fields(): void
    {
        $owner = $this->createUser('owner');
        $this->actingAs($owner)->put(route('owner.profile.update'), [])
            ->assertSessionHasErrors(['nama_toko', 'alamat', 'no_telepon']);
    }

    public function test_TC087_owner_users_index_lists_only_admin_and_kasir_roles(): void
    {
        $owner = $this->createUser('owner', 'owner_main');
        $admin = $this->createUser('admin', 'admin_tampil');
        $kasir = $this->createUser('kasir', 'kasir_tampil');
        $legacy = $this->createUser('admin_kasir', 'legacy_tampil');

        $res = $this->actingAs($owner)->get(route('owner.users'));
        $res->assertOk();
        $res->assertSee($admin->username);
        $res->assertSee($kasir->username);
        $res->assertDontSee($owner->username);
        $res->assertDontSee($legacy->username);
    }

    public function test_TC088_owner_can_create_admin_and_kasir_accounts_that_can_login(): void
    {
        $owner = $this->createUser('owner');

        $this->actingAs($owner)->post(route('owner.users.store'), [
            'nama' => 'Kasir Sore',
            'username' => 'kasir_sore',
            'role' => 'kasir',
            'password' => 'pass12345',
            'password_confirmation' => 'pass12345',
        ])->assertRedirect(route('owner.users'));

        $this->actingAs($owner)->post(route('owner.users.store'), [
            'nama' => 'Admin Pagi',
            'username' => 'admin_pagi',
            'role' => 'admin',
            'password' => 'pass12345',
            'password_confirmation' => 'pass12345',
        ])->assertRedirect(route('owner.users'));

        $kasir = User::where('username', 'kasir_sore')->firstOrFail();
        $this->assertTrue(Hash::check('pass12345', $kasir->password));

        $this->post(route('logout'));
        $this->post(route('login.process'), ['username' => 'kasir_sore', 'password' => 'pass12345'])
            ->assertRedirect(route('admin.dashboard'));
    }

    public function test_TC089_user_creation_rejects_duplicate_username_short_password_mismatch_and_forbidden_roles(): void
    {
        $owner = $this->createUser('owner');
        $this->createUser('kasir', 'existing_user');

        $this->actingAs($owner)->post(route('owner.users.store'), [
            'nama' => 'Dup', 'username' => 'existing_user', 'role' => 'kasir',
            'password' => 'password123', 'password_confirmation' => 'password123',
        ])->assertSessionHasErrors('username');

        $this->actingAs($owner)->post(route('owner.users.store'), [
            'nama' => 'Short', 'username' => 'short_pw', 'role' => 'kasir',
            'password' => '1234567', 'password_confirmation' => '1234567',
        ])->assertSessionHasErrors('password');

        $this->actingAs($owner)->post(route('owner.users.store'), [
            'nama' => 'Mismatch', 'username' => 'mismatch_pw', 'role' => 'kasir',
            'password' => 'password123', 'password_confirmation' => 'berbeda12',
        ])->assertSessionHasErrors('password');

        foreach (['owner', 'admin_kasir'] as $disallowedRole) {
            $this->actingAs($owner)->post(route('owner.users.store'), [
                'nama' => 'Blocked', 'username' => 'blk_' . $disallowedRole, 'role' => $disallowedRole,
                'password' => 'password123', 'password_confirmation' => 'password123',
            ])->assertSessionHasErrors('role');
        }
    }

    public function test_TC090_owner_can_update_user_with_or_without_changing_password(): void
    {
        $owner = $this->createUser('owner');
        $kasir = $this->createUser('kasir', 'kasir_edit', 'oldpass123');

        $this->actingAs($owner)->put(route('owner.users.update', $kasir), [
            'nama' => 'Kasir Updated',
            'username' => 'kasir_edit',
            'role' => 'admin',
        ])->assertRedirect(route('owner.users'));

        $kasir->refresh();
        $this->assertSame('Kasir Updated', $kasir->nama);
        $this->assertSame('admin', $kasir->role);
        $this->assertTrue(Hash::check('oldpass123', $kasir->password));

        $this->actingAs($owner)->put(route('owner.users.update', $kasir), [
            'nama' => 'Kasir Updated',
            'username' => 'kasir_edit',
            'role' => 'admin',
            'password' => 'newpass123',
            'password_confirmation' => 'newpass123',
        ])->assertRedirect(route('owner.users'));

        $kasir->refresh();
        $this->assertTrue(Hash::check('newpass123', $kasir->password));
    }

    public function test_TC091_deleting_cashier_keeps_sales_history_via_null_on_delete(): void
    {
        $owner = $this->createUser('owner');
        $kasir = $this->createUser('kasir');

        $sale = Sale::create([
            'user_id' => $kasir->id,
            'tanggal' => now(),
            'total' => 20000,
            'metode_bayar' => 'Cash',
            'status' => 'Selesai',
        ]);

        $this->actingAs($owner)->delete(route('owner.users.destroy', $kasir))
            ->assertRedirect(route('owner.users'));

        $this->assertDatabaseMissing('users', ['id' => $kasir->id]);
        $this->assertDatabaseHas('sales', ['id' => $sale->id, 'user_id' => null]);
    }

    public function test_TC092_owner_cannot_edit_update_or_delete_owner_or_admin_kasir_accounts(): void
    {
        $owner = $this->createUser('owner');
        $owner2 = $this->createUser('owner');
        $legacy = $this->createUser('admin_kasir');

        $this->actingAs($owner)->get(route('owner.users.edit', $owner2))->assertNotFound();
        $this->actingAs($owner)->put(route('owner.users.update', $owner2), [])->assertNotFound();
        $this->actingAs($owner)->delete(route('owner.users.destroy', $owner2))->assertNotFound();
        $this->actingAs($owner)->get(route('owner.users.edit', $legacy))->assertNotFound();
    }
}
