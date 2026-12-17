<?php

namespace Tests\Feature;

use App\Mail\DatHangThanhCongEmail;
use App\Models\BaiViet;
use App\Models\BinhLuanBaiViet;
use App\Models\ChuDe;
use App\Models\HangSanXuat;
use App\Models\LoaiSanPham;
use App\Models\SanPham;
use App\Models\TinhTrang;
use App\Models\User;
use Gloudemans\Shoppingcart\Facades\Cart;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Laravel\Socialite\Facades\Socialite;
use Laravel\Socialite\Two\User as SocialiteUser;
use Mockery;
use Tests\TestCase;

class LarashopP07P08P09Test extends TestCase
{
    use RefreshDatabase;

    private function taoSanPham(): SanPham
    {
        $loai = new LoaiSanPham();
        $loai->forceFill(['tenloai' => 'Điện thoại', 'tenloai_slug' => 'dien-thoai'])->save();

        $hang = new HangSanXuat();
        $hang->forceFill(['tenhang' => 'Apple', 'tenhang_slug' => 'apple'])->save();

        $sp = new SanPham();
        $sp->forceFill([
            'loaisanpham_id' => $loai->id,
            'hangsanxuat_id' => $hang->id,
            'tensanpham' => 'iPhone Test',
            'tensanpham_slug' => 'iphone-test',
            'soluong' => 10,
            'dongia' => 100000,
            'hinhanh' => 'iphone.jpg',
        ])->save();

        return $sp;
    }

    private function taoBaiViet(User $user, array $attrs = []): array
    {
        $chude = new ChuDe();
        $chude->forceFill(['tenchude' => 'Công nghệ', 'tenchude_slug' => 'cong-nghe'])->save();

        $baiviet = new BaiViet();
        $baiviet->forceFill(array_merge([
            'chude_id' => $chude->id,
            'user_id' => $user->id,
            'tieude' => 'Bài viết kiểm thử',
            'tieude_slug' => 'bai-viet-kiem-thu',
            'tomtat' => 'Tóm tắt',
            'noidung' => '<p>Nội dung bài viết kiểm thử đủ dài.</p>',
            'luotxem' => 0,
            'kiemduyet' => 1,
            'kichhoat' => 1,
        ], $attrs))->save();

        return [$chude, $baiviet];
    }

    // ---------- P07: Giỏ hàng ----------
    public function test_gio_hang_them_tang_giam_xoa(): void
    {
        $this->taoSanPham();

        $this->get(route('frontend.giohang.them', 'iphone-test'))->assertRedirect(route('frontend.home'));
        $this->assertSame(1, Cart::count());

        $rowId = Cart::content()->first()->rowId;

        $this->get(route('frontend.giohang.tang', $rowId));
        $this->assertSame(2, Cart::get($rowId)->qty);

        $this->get(route('frontend.giohang.giam', $rowId));
        $this->get(route('frontend.giohang.giam', $rowId)); // không giảm dưới 1
        $this->assertSame(1, Cart::get($rowId)->qty);

        // Thuế VAT 10% theo config/cart.php (P07 bước 3)
        $this->assertSame('110.000', Cart::total());

        $this->get(route('frontend.giohang'))->assertOk()->assertSee('iPhone Test');

        $this->get(route('frontend.giohang.xoa', $rowId));
        $this->assertSame(0, Cart::count());
        $this->get(route('frontend.giohang'))->assertOk()->assertSee('trống');
    }

    public function test_them_san_pham_khong_ton_tai_tra_404(): void
    {
        $this->get(route('frontend.giohang.them', 'khong-co'))->assertNotFound();
    }

    // ---------- P07 + P08: Đặt hàng + gửi email ----------
    public function test_dat_hang_tao_don_va_gui_email(): void
    {
        Mail::fake();
        $sp = $this->taoSanPham();
        $tinhtrang = new TinhTrang();
        $tinhtrang->forceFill(['tinhtrang' => 'Đơn hàng mới'])->save();
        $user = User::factory()->create();

        // Khách chưa đăng nhập bị chuyển tới trang đăng nhập
        $this->get(route('user.dathang'))->assertRedirect(route('user.dangnhap'));

        $this->actingAs($user);
        // Giỏ rỗng thì không đặt hàng được
        $this->post(route('user.dathang'), [
            'diachigiaohang' => 'Long Xuyên, An Giang',
            'dienthoaigiaohang' => '0900000000',
        ])->assertRedirect(route('frontend.giohang'));
        $this->assertDatabaseCount('donhang', 0);

        $this->get(route('frontend.giohang.them', $sp->tensanpham_slug));
        $this->get(route('user.dathang'))->assertOk();

        $this->post(route('user.dathang'), [
            'diachigiaohang' => 'Long Xuyên, An Giang',
            'dienthoaigiaohang' => '0900000000',
        ])->assertRedirect(route('user.dathangthanhcong'));

        $this->assertDatabaseHas('donhang', [
            'user_id' => $user->id,
            'tinhtrang_id' => $tinhtrang->id,
            'diachigiaohang' => 'Long Xuyên, An Giang',
        ]);
        $this->assertDatabaseHas('donhang_chitiet', [
            'sanpham_id' => $sp->id,
            'soluongban' => 1,
            'dongiaban' => 100000,
        ]);
        Mail::assertSent(DatHangThanhCongEmail::class, fn ($mail) => $mail->hasTo($user->email));
        $this->assertSame(0, Cart::count());
    }

    // ---------- P08: Đăng nhập bằng Google ----------
    private function mockGoogleUser(string $email, string $name): void
    {
        $socialUser = new SocialiteUser();
        $socialUser->id = 'google-123';
        $socialUser->name = $name;
        $socialUser->email = $email;

        $provider = Mockery::mock();
        $provider->shouldReceive('stateless')->andReturnSelf();
        $provider->shouldReceive('user')->andReturn($socialUser);
        Socialite::shouldReceive('driver')->with('google')->andReturn($provider);
    }

    public function test_google_callback_tao_tai_khoan_moi_mat_khau_ngau_nhien(): void
    {
        // username 'duy' đã bị chiếm bởi tài khoản khác
        User::factory()->create(['username' => 'duy', 'email' => 'khac@example.com']);
        $this->mockGoogleUser('duy@gmail.com', 'Trần Vũ Duy');

        $this->get(route('google.callback'))->assertRedirect(route('user.home'));

        $user = User::where('email', 'duy@gmail.com')->first();
        $this->assertNotNull($user);
        $this->assertSame('duy1', $user->username);
        $this->assertFalse(Hash::check('larashop@2025', $user->password));
        $this->assertAuthenticatedAs($user);
    }

    public function test_google_callback_dang_nhap_tai_khoan_da_ton_tai(): void
    {
        $user = User::factory()->create(['email' => 'duy@gmail.com']);
        $this->mockGoogleUser('duy@gmail.com', 'Trần Vũ Duy');

        $this->get(route('google.callback'))->assertRedirect(route('user.home'));
        $this->assertSame(1, User::where('email', 'duy@gmail.com')->count());
        $this->assertAuthenticatedAs($user);
    }

    public function test_trang_dang_nhap_co_lien_ket_google(): void
    {
        $this->get(route('user.dangnhap'))->assertOk()->assertSee(route('google.login'));
        $this->get(route('user.dangky'))->assertOk()->assertSee(route('google.login'));
    }

    // ---------- P09: Quản lý tin tức & bình luận (admin) ----------
    public function test_admin_crud_chu_de_bai_viet_binh_luan(): void
    {
        $admin = User::factory()->create();

        // Khách chưa đăng nhập không vào được admin
        $this->get(route('admin.chude'))->assertRedirect(route('user.dangnhap'));

        $this->actingAs($admin);

        $this->post(route('admin.chude.them'), ['tenchude' => 'Thể thao'])
            ->assertRedirect(route('admin.chude'));
        $chude = ChuDe::where('tenchude', 'Thể thao')->first();
        $this->assertSame('the-thao', $chude->tenchude_slug);

        $this->post(route('admin.chude.sua', $chude->id), ['tenchude' => 'Thể thao 24h'])
            ->assertRedirect(route('admin.chude'));
        $this->assertSame('the-thao-24h', $chude->fresh()->tenchude_slug);

        $this->post(route('admin.baiviet.them'), [
            'chude_id' => $chude->id,
            'tieude' => 'Tin thể thao hôm nay',
            'tomtat' => 'Tóm tắt tin',
            'noidung' => 'Nội dung tin thể thao đủ dài để qua kiểm tra.',
        ])->assertRedirect(route('admin.baiviet'));
        $baiviet = BaiViet::where('tieude', 'Tin thể thao hôm nay')->first();
        $this->assertSame($admin->id, $baiviet->user_id);

        $this->get(route('admin.baiviet.kiemduyet', $baiviet->id));
        $this->assertSame(0, (int) $baiviet->fresh()->kiemduyet);
        $this->get(route('admin.baiviet.kichhoat', $baiviet->id));
        $this->assertSame(0, (int) $baiviet->fresh()->kichhoat);

        $this->post(route('admin.binhluanbaiviet.them'), [
            'baiviet_id' => $baiviet->id,
            'noidungbinhluan' => 'Bình luận kiểm thử đủ dài hai mươi ký tự.',
        ])->assertRedirect(route('admin.binhluanbaiviet'));
        $binhluan = BinhLuanBaiViet::first();
        $this->assertSame(0, (int) $binhluan->kiemduyet); // mặc định chờ kiểm duyệt

        $this->get(route('admin.binhluanbaiviet.kiemduyet', $binhluan->id));
        $this->assertSame(1, (int) $binhluan->fresh()->kiemduyet);

        $this->get(route('admin.binhluanbaiviet.xoa', $binhluan->id));
        $this->get(route('admin.baiviet.xoa', $baiviet->id));
        $this->get(route('admin.chude.xoa', $chude->id));
        $this->assertDatabaseCount('chude', 0);
        $this->assertDatabaseCount('baiviet', 0);
        $this->assertDatabaseCount('binhluanbaiviet', 0);
    }

    // ---------- P09: Hiển thị frontend + đăng bình luận ----------
    public function test_frontend_bai_viet_va_binh_luan(): void
    {
        $user = User::factory()->create();
        [$chude, $baiviet] = $this->taoBaiViet($user);

        $approved = new BinhLuanBaiViet();
        $approved->forceFill([
            'baiviet_id' => $baiviet->id, 'user_id' => $user->id,
            'noidungbinhluan' => 'Binh luan da kiem duyet hien thi.',
            'kiemduyet' => 1, 'kichhoat' => 1,
        ])->save();
        $pending = new BinhLuanBaiViet();
        $pending->forceFill([
            'baiviet_id' => $baiviet->id, 'user_id' => $user->id,
            'noidungbinhluan' => 'Binh luan cho kiem duyet khong hien.',
            'kiemduyet' => 0, 'kichhoat' => 1,
        ])->save();

        $this->get(route('frontend.baiviet'))->assertOk()->assertSee('Bài viết kiểm thử');
        $this->get(route('frontend.baiviet.chude', $chude->tenchude_slug))
            ->assertOk()->assertSee('Bài viết kiểm thử');

        $url = route('frontend.baiviet.chitiet', [
            'tenchude_slug' => $chude->tenchude_slug,
            'tieude_slug' => $baiviet->tieude_slug . '-' . $baiviet->id . '.html',
        ]);
        $this->get($url)->assertOk()
            ->assertSee('Binh luan da kiem duyet hien thi.')
            ->assertDontSee('Binh luan cho kiem duyet khong hien.');
        $this->assertSame(1, (int) $baiviet->fresh()->luotxem);
        $this->get($url); // xem lại trong cùng session không tăng lượt xem
        $this->assertSame(1, (int) $baiviet->fresh()->luotxem);

        // Khách chưa đăng nhập không bình luận được
        $this->post(route('frontend.baiviet.binhluan', $baiviet->id), [
            'noidungbinhluan' => 'Binh luan cua khach chua dang nhap.',
        ])->assertRedirect(route('user.dangnhap'));

        // Đã đăng nhập: bình luận được lưu ở trạng thái chờ kiểm duyệt
        $this->actingAs($user)
            ->post(route('frontend.baiviet.binhluan', $baiviet->id), [
                'noidungbinhluan' => 'Binh luan moi cua nguoi dung da dang nhap.',
            ])->assertRedirect();
        $this->assertDatabaseHas('binhluanbaiviet', [
            'baiviet_id' => $baiviet->id,
            'user_id' => $user->id,
            'kiemduyet' => 0,
        ]);
    }
}
