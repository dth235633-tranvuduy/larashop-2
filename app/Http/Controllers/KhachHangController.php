<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\DonHang;
use App\Models\DonHang_ChiTiet;
use App\Models\TinhTrang;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Gloudemans\Shoppingcart\Facades\Cart;
use Illuminate\Support\Facades\Mail;
use App\Mail\DatHangThanhCongEmail;

class KhachHangController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function getHome()
    {   
        if (Auth::check()) {
            $user = User::find(Auth::user()->id);
            return view('user.home', compact('user'));
        }
        return redirect()->route('user.dangnhap');
    }

    public function getDatHang() {
        if (Cart::count() == 0) {
            return redirect()->route('frontend.giohang');
        }
        return view('user.dathang');
     }
    public function postDatHang(Request $request) {
        // 1. Kiểm tra tính hợp lệ dữ liệu
        $this->validate($request, [
            'diachigiaohang' => ['required', 'string', 'max:255'],
            'dienthoaigiaohang' => ['required', 'string', 'max:255'],
        ]);

        if (Cart::count() == 0) {
            return redirect()->route('frontend.giohang');
        }

        // 2. Lưu đơn hàng + chi tiết trong một transaction
        $dh = DB::transaction(function () use ($request) {
            $dh = new DonHang();
            $dh->user_id = Auth::user()->id;
            $dh->tinhtrang_id = TinhTrang::firstOrCreate(['tinhtrang' => 'Đơn hàng mới'])->id;
            $dh->diachigiaohang = $request->diachigiaohang;
            $dh->dienthoaigiaohang = $request->dienthoaigiaohang;
            $dh->save();

            foreach (Cart::content() as $value) {
                $ct = new DonHang_ChiTiet();
                $ct->donhang_id = $dh->id;
                $ct->sanpham_id = $value->id;
                $ct->soluongban = $value->qty;
                $ct->dongiaban = $value->price;
                $ct->save();
            }

            return $dh;
        });

        // 3. Gởi email xác nhận (P08). Lỗi cấu hình mail không được làm mất đơn đã đặt.
        try {
            Mail::to(Auth::user()->email)->send(new DatHangThanhCongEmail($dh));
        } catch (\Throwable $e) {
            Log::warning('Không gửi được email đặt hàng thành công: ' . $e->getMessage());
        }

        Cart::destroy();

        return redirect()->route('user.dathangthanhcong');
     }

    public function getDatHangThanhCong() { 
        Cart::destroy();
        return view('user.dathangthanhcong');
    }
    
    public function getDonHang($id = '') { return view('user.donhang'); }
    public function postDonHang(Request $request, $id) { }

    public function getHoSo()
    {
        return redirect()->route('user.home');
    }

    public function postHoSo(Request $request)
    {
        $id = Auth::user()->id;
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email,' . $id],
        ]);

        $orm = User::find($id);
        $orm->name = $request->name;
        $orm->username = Str::before($request->email, '@');
        $orm->email = $request->email;
        $orm->save();

        return redirect()->route('user.home')->with('success', 'Đã cập nhật thông tin thành công.');
    }

    public function getDoiMatKhau()
    {
        return redirect()->route('user.home');
    }

    public function postDoiMatKhau(Request $request)
    {
        $request->validate([
            'old_password' => ['required', 'string', 'max:255'],
            'new_password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $user = User::findOrFail(Auth::user()->id);
        if (Hash::check($request->old_password, $user->password)) {
            $user->password = Hash::make($request->new_password);
            $user->save();
            return redirect()->route('user.home')->with('success', 'Đổi mật khẩu thành công.');
        } else {
            return redirect()->route('user.home')->with('warning', 'Mật khẩu cũ không chính xác.');
        }
    }

    public function postDangXuat(Request $request)
    {
        Auth::logout();
        return redirect()->route('frontend.home');
    }
}

