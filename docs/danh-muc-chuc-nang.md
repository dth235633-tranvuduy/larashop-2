# Danh mục chức năng của mã nguồn WatchShop

Tài liệu này liệt kê mọi hàm (method) trong thư mục `app/` kèm một dòng mô tả chức năng bằng tiếng Việt — chính là dòng ghi chú (docblock) đặt ngay trên mỗi hàm trong mã nguồn.

**Cách tìm kiếm:** bấm `Ctrl + F` trong file này (hoặc tìm trong mã nguồn bằng VS Code) theo từ khóa tiếng Việt của chức năng — ví dụ: *hoàn kho*, *voucher*, *xem trước*, *đăng nhập Google* — hoặc theo tên hàm/tên lớp. Khi sửa một hàm, hãy cập nhật luôn dòng ghi chú phía trên nó để tài liệu này không bị cũ.

Muốn xem chức năng theo góc nhìn người dùng (chức năng nào ở đường dẫn nào, ai được dùng, quy tắc nghiệp vụ ra sao), xem `docs/chuc-nang-toan-he-thong.md`.

Sinh tự động từ docblock trong mã nguồn.

## Controllers — xử lý các trang và luồng nghiệp vụ

### `AdminActivityLogController` — `app/Http/Controllers/AdminActivityLogController.php`

- `index()` — Trang nhật ký hoạt động của người dùng ở khu vực quản trị.
- `destroy()` — Xóa một bản ghi nhật ký hoạt động.
- `clear()` — Xóa toàn bộ nhật ký hoạt động.
- `getXuat()` — Xuất danh sách nhật ký hoạt động ra file Excel.

### `AdminBannerController` — `app/Http/Controllers/AdminBannerController.php`

- `index()` — Trang danh sách banner ở khu vực quản trị.
- `create()` — Trang thêm mới banner.
- `store()` — Xử lý thêm mới banner.
- `edit()` — Trang chỉnh sửa banner.
- `update()` — Xử lý cập nhật banner.
- `destroy()` — Xóa banner và xóa luôn file ảnh của banner trên đĩa private.
- `toggle()` — Bật hoặc tắt hiển thị của một banner.

### `AdminDoiTraController` — `app/Http/Controllers/AdminDoiTraController.php`

- `getDanhSach()` — Trang danh sách yêu cầu đổi/trả ở khu vực quản trị, có lọc theo trạng thái.
- `getChiTiet()` — Trang chi tiết một yêu cầu đổi/trả, kèm thông tin tài khoản nhận tiền hoàn nếu là yêu cầu trả hàng.
- `updateTrangThai()` — Đổi trạng thái yêu cầu đổi/trả (duyệt, từ chối kèm lý do, hoàn tất); khi hoàn tất, tồn kho được hoàn đúng một lần nhờ cờ da_hoan_kho.
- `getXuat()` — Xuất danh sách yêu cầu đổi/trả ra file Excel.

### `AdminInventoryController` — `app/Http/Controllers/AdminInventoryController.php`

- `__construct()` — Tiêm StockReceiptService — nơi tập trung toàn bộ logic nhập kho.
- `index()` — Trang quản lý kho: danh sách phiếu nhập, sản phẩm sắp hết hàng (tồn dưới 3) và khách đăng ký thông báo khi có hàng.
- `create()` — Trang tạo phiếu nhập kho thủ công (có mục thêm nhanh các sản phẩm sắp hết hàng).
- `store()` — Lưu phiếu nhập kho thủ công qua StockReceiptService::receive(): tồn kho tăng và giá bán được tính lại (giá nhập × 1,15) trong cùng một transaction.
- `storeSupplier()` — Thêm nhanh một nhà cung cấp ngay trong trang nhập kho.
- `postNhapExcel()` — Tải file Excel nhập kho lên và đọc dữ liệu vào trang xem trước (chưa lưu).
- `getNhapExcelPreview()` — Trang xem trước dữ liệu Excel nhập kho: chỉnh sửa số lượng và đơn giá từng dòng, xem tổng tiền trực tiếp trước khi xác nhận.
- `postXacNhanNhap()` — Xác nhận nhập kho từ dữ liệu đã xem trước, qua StockReceiptService::receive().
- `getXuat()` — Xuất danh sách phiếu nhập kho ra file Excel.
- `huyNhapExcel()` — Hủy phiên nhập Excel kho đang chờ (xóa dữ liệu tạm trong session).

### `AdminReviewController` — `app/Http/Controllers/AdminReviewController.php`

- `index()` — Trang danh sách đánh giá sản phẩm ở khu vực quản trị.
- `update()` — Ẩn hoặc hiện một đánh giá trên trang sản phẩm.
- `getXuat()` — Xuất danh sách đánh giá ra file Excel.

### `AdminThongKeController` — `app/Http/Controllers/AdminThongKeController.php`

- `index()` — Thống kê doanh thu theo khoảng ngày (chỉ Admin). "Doanh thu" của shop
- `getXuat()` — Xuất thống kê doanh thu theo khoảng ngày đang lọc ra file Excel, gồm tiền bán, tiền nhập, VAT và doanh thu thực (5%).

### `AdminXacNhanXoaController` — `app/Http/Controllers/AdminXacNhanXoaController.php`

- `postXacNhan()` — Xóa một mục dữ liệu sau khi admin nhập lại đúng mật khẩu của chính mình.

### `AdminVoucherController` — `app/Http/Controllers/AdminVoucherController.php`

- `index()` — Trang danh sách voucher ở khu vực quản trị.
- `create()` — Trang thêm mới voucher.
- `store()` — Xử lý thêm mới voucher.
- `edit()` — Trang chỉnh sửa voucher.
- `update()` — Xử lý cập nhật voucher.
- `destroy()` — Xóa voucher.
- `getXuat()` — Xuất danh sách voucher ra file Excel.

### `AuthController` — `app/Http/Controllers/AuthController.php`

- `showLogin()` — Trang đăng nhập bằng email hoặc số điện thoại.
- `login()` — Xử lý đăng nhập bằng email hoặc số điện thoại; chuyển hướng theo vai trò (admin/nhân viên vào khu vực quản trị, khách hàng về trang chủ).
- `showRegister()` — Trang đăng ký tài khoản.
- `register()` — Xử lý đăng ký: email và số điện thoại phải duy nhất, số điện thoại đúng định dạng 10 số bắt đầu bằng 0; tài khoản mới luôn là khách hàng và được đăng nhập ngay.
- `getGoogleLogin()` — Chuyển hướng sang Google để đăng nhập bằng tài khoản Google (OAuth qua Socialite).
- `getGoogleCallback()` — Nhận kết quả từ Google: tìm tài khoản theo google_id hoặc email (tự liên kết nếu trùng email), tạo tài khoản mới nếu chưa có, chặn tài khoản bị khóa, rồi chuyển hướng theo vai trò.
- `showForgotPassword()` — Trang quên mật khẩu (nhập email để nhận liên kết đặt lại mật khẩu).
- `postForgotPassword()` — Gửi email chứa liên kết đặt lại mật khẩu tới địa chỉ khách đã nhập.
- `showResetPassword()` — Trang đặt lại mật khẩu từ liên kết trong email.
- `postResetPassword()` — Xử lý đặt lại mật khẩu bằng token trong email, sau đó chuyển về trang đăng nhập.
- `logout()` — Đăng xuất khỏi tài khoản hiện tại.

### `ChatLieuDayController` — `app/Http/Controllers/ChatLieuDayController.php`

- `index()` — Trang danh sách chất liệu dây ở khu vực quản trị.
- `edit()` — Trang chỉnh sửa chất liệu dây.
- `store()` — Xử lý thêm mới chất liệu dây.
- `update()` — Xử lý cập nhật chất liệu dây.
- `destroy()` — Xóa chất liệu dây.
- `postNhap()` — Tải file Excel chất liệu dây lên và đọc dữ liệu vào trang xem trước — chưa lưu vào cơ sở dữ liệu.
- `getNhapXemTruoc()` — Trang xem trước dữ liệu Excel chất liệu dây: hiển thị mọi dòng để chỉnh sửa trước khi lưu.
- `postNhapXacNhan()` — Xác nhận nhập Excel chất liệu dây: lưu các dòng ở trang xem trước vào cơ sở dữ liệu.
- `getNhapHuy()` — Hủy phiên nhập Excel chất liệu dây đang chờ (xóa dữ liệu tạm trong session).
- `getXuat()` — Xuất danh sách chất liệu dây ra file Excel.

### `DonHangController` — `app/Http/Controllers/DonHangController.php`

- `getDanhSach()` — Trang danh sách đơn hàng ở khu vực quản trị.
- `getSua()` — Trang chỉnh sửa đơn hàng.
- `postSua()` — Cập nhật thông tin người nhận của đơn hàng (họ tên, điện thoại, địa chỉ, ghi chú).
- `updateStatus()` — Đổi trạng thái đơn hàng kèm hệ quả kho và thanh toán: sang "Đã hủy" thì hoàn kho và trả lượt voucher (chặn nếu đơn đã thanh toán), rời "Đã hủy" thì trừ kho lại (chặn nếu thiếu hàng), đơn COD sang "Đã giao" thì ghi nhận đã thanh toán.
- `postXacNhanThanhToan()` — Admin đối soát thanh toán chuyển khoản của khách.
- `getIn()` — Trang in hóa đơn bán hàng của một đơn (bản in tông đen — vàng, giá đã gồm VAT).
- `exportExcel()` — Xuất danh sách đơn hàng ra file Excel.
- `getXoa()` — Xóa đơn hàng — chỉ xóa được đơn đã hủy, để không làm lệch kho và không mất lịch sử, yêu cầu đổi trả của đơn đang hoạt động.
- `postNhap()` — Tải file Excel đơn hàng lên và đọc dữ liệu vào trang xem trước — chưa lưu vào cơ sở dữ liệu.
- `getNhapXemTruoc()` — Trang xem trước dữ liệu Excel đơn hàng: hiển thị mọi dòng để chỉnh sửa trước khi lưu.
- `postNhapXacNhan()` — Xác nhận nhập Excel đơn hàng: lưu các dòng ở trang xem trước vào cơ sở dữ liệu.
- `getNhapHuy()` — Hủy phiên nhập Excel đơn hàng đang chờ (xóa dữ liệu tạm trong session).

### `HangSanXuatController` — `app/Http/Controllers/HangSanXuatController.php`

- `getDanhSach()` — Trang danh sách thương hiệu ở khu vực quản trị.
- `getThem()` — Trang thêm mới thương hiệu.
- `postThem()` — Xử lý thêm mới thương hiệu.
- `getSua()` — Trang chỉnh sửa thương hiệu.
- `postSua()` — Xử lý cập nhật thương hiệu.
- `getXoa()` — Xóa thương hiệu.
- `postNhap()` — Tải file Excel thương hiệu lên và đọc dữ liệu vào trang xem trước — chưa lưu vào cơ sở dữ liệu.
- `getNhapXemTruoc()` — Trang xem trước dữ liệu Excel thương hiệu: hiển thị mọi dòng để chỉnh sửa trước khi lưu.
- `postNhapXacNhan()` — Xác nhận nhập Excel thương hiệu: lưu các dòng ở trang xem trước vào cơ sở dữ liệu.
- `getNhapHuy()` — Hủy phiên nhập Excel thương hiệu đang chờ (xóa dữ liệu tạm trong session).
- `getXuat()` — Xuất danh sách thương hiệu ra file Excel.

### `HomeController` — `app/Http/Controllers/HomeController.php`

- `getHome()` — Trang chủ cửa hàng: banner, sản phẩm nổi bật, sản phẩm bán chạy, dải thống kê, đánh giá khách hàng và hướng dẫn mua hàng.
- `getSanPham()` — Trang danh mục sản phẩm: lọc theo loại và thương hiệu, tìm kiếm, sắp xếp (mới nhất, giá tăng dần, giá giảm dần).
- `getSanPham_ChiTiet()` — Trang chi tiết một sản phẩm: thông số kỹ thuật, đánh giá của khách và form đăng ký thông báo khi sản phẩm hết hàng.
- `getHinhAnh()` — Trả file ảnh từ đĩa private (ảnh sản phẩm, banner do admin tải lên); không có file thì trả ảnh placeholder.
- `getGioHang()` — Trang giỏ hàng: giá từng dòng được làm mới theo giá hiện tại của sản phẩm trước khi tính tổng tiền.
- `getGioHang_Them()` — Thêm một sản phẩm vào giỏ hàng (chặn khi hết hàng hoặc khi số lượng vượt quá tồn kho).
- `getGioHang_Xoa()` — Xóa một dòng sản phẩm khỏi giỏ hàng.
- `getGioHang_Giam()` — Giảm số lượng của một dòng trong giỏ hàng.
- `getGioHang_Tang()` — Tăng số lượng của một dòng trong giỏ hàng (không vượt quá tồn kho).
- `getTuyenDung()` — Trang tuyển dụng công khai kèm form nộp đơn ứng tuyển.
- `getLienHe()` — Trang liên hệ: hiển thị Zalo, Facebook và Gmail của chủ shop (cấu hình tại config/contact.php).
- `getChinhSach()` — Trang chính sách của cửa hàng (giao hàng, đổi trả, bảo hành).
- `postDangKyHangVe()` — Khách đăng ký nhận thông báo khi sản phẩm hết hàng được nhập lại.

### `KhachHangController` — `app/Http/Controllers/KhachHangController.php`

- `__construct()` — Áp middleware đăng nhập cho mọi trang tài khoản, trừ các bước đặt hàng và áp mã giảm giá vốn mở cho khách vãng lai.
- `getHome()` — Trang tổng quan tài khoản của khách hàng.
- `getHoSo()` — Trang hồ sơ cá nhân của khách hàng.
- `getDoiMatKhau()` — Trang đổi mật khẩu.
- `getDonHang()` — Trang danh sách đơn hàng của khách hàng, kèm trạng thái đổi/trả mới nhất của từng đơn.
- `getDatHang()` — Trang thanh toán: hiển thị giỏ hàng với giá đã làm mới và kiểm tra lại mã giảm giá trong phiên trước khi cho đặt hàng.
- `postApDungVoucher()` — Áp một mã giảm giá vào phiên mua hàng sau khi kiểm tra điều kiện đơn tối thiểu, đối tượng áp dụng và giới hạn lượt dùng.
- `postDanhGia()` — Đăng đánh giá sản phẩm của khách hàng (đánh giá hiển thị ngay trên trang sản phẩm).
- `postDatHang()` — Tạo đơn hàng từ giỏ hàng: khóa và định giá lại từng sản phẩm theo giá hiện tại, trừ tồn kho, tính lượt dùng voucher, gửi email xác nhận cho khách có tài khoản — toàn bộ trong một transaction.
- `getDatHangThanhCong()` — Trang sau khi đặt hàng thành công; với đơn chuyển khoản chưa thanh toán, đây là màn hình thanh toán (mã VietQR kèm mã đơn, đếm ngược 15 phút, nút báo đã chuyển khoản).
- `postThanhToan()` — Khách bấm "Tôi đã chuyển khoản" cho đơn thanh toán qua ngân hàng.
- `postHuyDon()` — Khách hủy đơn của mình (chỉ khi chưa thanh toán và chưa giao): hoàn tồn kho và trả lượt voucher qua DonHang::hoanKhoVaTraVoucher().
- `postDoiTra()` — Khách gửi yêu cầu đổi/trả cho đơn đã giao trong vòng 7 ngày; yêu cầu trả hàng bắt buộc kèm thông tin tài khoản ngân hàng để nhận tiền hoàn.
- `patchHuyYeuCauDoiTra()` — Khách hủy một yêu cầu đổi/trả đang chờ duyệt của mình, giải phóng số lượng sản phẩm đã giữ cho yêu cầu đó.
- `postHoSo()` — Cập nhật hồ sơ cá nhân của khách hàng.
- `postDoiMatKhau()` — Đổi mật khẩu sau khi kiểm tra đúng mật khẩu hiện tại.
- `postDangXuat()` — Đăng xuất khỏi tài khoản khách hàng.

### `LoaiSanPhamController` — `app/Http/Controllers/LoaiSanPhamController.php`

- `getDanhSach()` — Trang danh sách loại sản phẩm ở khu vực quản trị.
- `getThem()` — Trang thêm mới loại sản phẩm.
- `postThem()` — Xử lý thêm mới loại sản phẩm.
- `getSua()` — Trang chỉnh sửa loại sản phẩm.
- `postSua()` — Xử lý cập nhật loại sản phẩm.
- `getXoa()` — Xóa loại sản phẩm.
- `postNhap()` — Tải file Excel loại sản phẩm lên và đọc dữ liệu vào trang xem trước — chưa lưu vào cơ sở dữ liệu.
- `getNhapXemTruoc()` — Trang xem trước dữ liệu Excel loại sản phẩm: hiển thị mọi dòng để chỉnh sửa trước khi lưu.
- `postNhapXacNhan()` — Xác nhận nhập Excel loại sản phẩm: lưu các dòng ở trang xem trước vào cơ sở dữ liệu.
- `getNhapHuy()` — Hủy phiên nhập Excel loại sản phẩm đang chờ (xóa dữ liệu tạm trong session).
- `getXuat()` — Xuất danh sách loại sản phẩm ra file Excel.

### `NhaCungCapController` — `app/Http/Controllers/NhaCungCapController.php`

- `getDanhSach()` — Trang danh sách nhà cung cấp ở khu vực quản trị.
- `getThem()` — Trang thêm mới nhà cung cấp.
- `postThem()` — Xử lý thêm mới nhà cung cấp (tên không được trùng).
- `getSua()` — Trang sửa nhà cung cấp.
- `postSua()` — Xử lý cập nhật nhà cung cấp (tên không được trùng với nhà cung cấp khác).
- `getXoa()` — Xóa nhà cung cấp — chặn khi đã có phiếu nhập thuộc nhà cung cấp này.
- `postNhap()` — Tải file Excel nhà cung cấp lên và đọc dữ liệu vào trang xem trước — chưa lưu vào cơ sở dữ liệu.
- `getNhapXemTruoc()` — Trang xem trước dữ liệu Excel nhà cung cấp: hiển thị mọi dòng để chỉnh sửa trước khi lưu.
- `postNhapXacNhan()` — Xác nhận nhập Excel nhà cung cấp: lưu các dòng ở trang xem trước vào cơ sở dữ liệu.
- `getNhapHuy()` — Hủy phiên nhập Excel nhà cung cấp đang chờ (xóa dữ liệu tạm trong session).
- `getXuat()` — Xuất danh sách nhà cung cấp ra file Excel.

### `PhongCachController` — `app/Http/Controllers/PhongCachController.php`

- `index()` — Trang danh sách phong cách ở khu vực quản trị.
- `edit()` — Trang chỉnh sửa phong cách.
- `store()` — Xử lý thêm mới phong cách.
- `update()` — Xử lý cập nhật phong cách.
- `destroy()` — Xóa phong cách.
- `postNhap()` — Tải file Excel phong cách lên và đọc dữ liệu vào trang xem trước — chưa lưu vào cơ sở dữ liệu.
- `getNhapXemTruoc()` — Trang xem trước dữ liệu Excel phong cách: hiển thị mọi dòng để chỉnh sửa trước khi lưu.
- `postNhapXacNhan()` — Xác nhận nhập Excel phong cách: lưu các dòng ở trang xem trước vào cơ sở dữ liệu.
- `getNhapHuy()` — Hủy phiên nhập Excel phong cách đang chờ (xóa dữ liệu tạm trong session).
- `getXuat()` — Xuất danh sách phong cách ra file Excel.

### `QuanTriVienController` — `app/Http/Controllers/QuanTriVienController.php`

- `getHome()` — Render the VIP admin dashboard.
- `getDuLieuCapNhat()` — Dữ liệu dashboard dạng JSON để trang tự cập nhật trực tiếp (polling)

### `SanPhamController` — `app/Http/Controllers/SanPhamController.php`

- `getDanhSach()` — Trang danh sách sản phẩm ở khu vực quản trị.
- `getThem()` — Trang thêm mới sản phẩm.
- `postThem()` — Xử lý thêm sản phẩm mới: sản phẩm luôn bắt đầu với tồn kho 0 và giá 0 — giá bán và tồn kho chỉ hình thành qua phiếu nhập kho.
- `getSua()` — Trang chỉnh sửa sản phẩm.
- `postSua()` — Xử lý cập nhật thông số sản phẩm; giá bán và tồn kho không sửa tại đây (chỉ thay đổi qua phiếu nhập kho, đơn hàng và đổi/trả).
- `getXoa()` — Xóa sản phẩm — chặn sản phẩm đã xuất hiện trong đơn hàng hoặc phiếu nhập kho.
- `getXuat()` — Xuất danh sách sản phẩm ra file Excel.

### `TinhTrangController` — `app/Http/Controllers/TinhTrangController.php`

- `getDanhSach()` — Trang danh sách tình trạng đơn hàng ở khu vực quản trị.
- `getThem()` — Trang thêm mới tình trạng đơn hàng.
- `postThem()` — Xử lý thêm mới tình trạng đơn hàng.
- `getSua()` — Trang chỉnh sửa tình trạng đơn hàng.
- `postSua()` — Xử lý cập nhật tình trạng đơn hàng.
- `getXoa()` — Xóa tình trạng đơn hàng.
- `getXuat()` — Xuất danh sách tình trạng đơn hàng ra file Excel.

### `TraCuuController` — `app/Http/Controllers/TraCuuController.php`

- `getDonHang()` — Trang tra cứu đơn hàng cho khách vãng lai (nhập mã đơn và số điện thoại giao hàng).
- `postDonHang()` — Xử lý tra cứu đơn hàng cho khách vãng lai bằng mã đơn và số điện thoại giao hàng; đơn chuyển khoản chưa thanh toán được hiển thị kèm mã VietQR.
- `getBaoHanh()` — Trang tra cứu bảo hành bằng số điện thoại.
- `postBaoHanh()` — Xử lý tra cứu bảo hành: liệt kê các sản phẩm đã giao theo số điện thoại, bảo hành 5 năm kể từ ngày giao hàng.

### `TuyenDungController` — `app/Http/Controllers/TuyenDungController.php`

- `postNopDon()` — Nhận đơn ứng tuyển từ trang tuyển dụng công khai (trước đây form để
- `getDanhSach()` — List all job applications for the admin panel.
- `postCapNhat()` — Update the review status of an application.
- `getCv()` — Stream a stored CV from the private disk to an authorised admin.
- `getXuat()` — Xuất danh sách đơn ứng tuyển ra file Excel.

### `UserController` — `app/Http/Controllers/UserController.php`

- `getDanhSach()` — Trang danh sách tài khoản người dùng ở khu vực quản trị.
- `getThem()` — Trang thêm mới tài khoản người dùng.
- `postThem()` — Xử lý thêm mới tài khoản người dùng.
- `getSua()` — Trang chỉnh sửa tài khoản người dùng.
- `postSua()` — Xử lý cập nhật tài khoản người dùng.
- `getXoa()` — Xóa tài khoản — chặn tự xóa chính mình và chặn tài khoản đã đứng tên phiếu nhập kho.
- `postTrangThai()` — Khóa hoặc mở khóa một tài khoản người dùng.
- `getXuat()` — Xuất danh sách tài khoản người dùng ra file Excel.

## Middleware — chạy trước khi vào controller

### `ActiveUserMiddleware` — `app/Http/Middleware/ActiveUserMiddleware.php`

- `handle()` — Chặn tài khoản đã bị khóa (is_active = false): đăng xuất ngay và thông báo rõ lý do.

### `ActivityLogMiddleware` — `app/Http/Middleware/ActivityLogMiddleware.php`

- `handle()` — Handle an incoming request.

### `RoleMiddleware` — `app/Http/Middleware/RoleMiddleware.php`

- `handle()` — Restrict a route to a given user role.

## Models — dữ liệu và quan hệ giữa các bảng

### `ActivityLog` — `app/Models/ActivityLog.php`

- `user()` — Quan hệ: bản ghi nhật ký thuộc về một người dùng.
- `record()` — Ghi một bản ghi nhật ký hoạt động cho người dùng (hành động, tên route, URL, địa chỉ IP và trình duyệt).
- `nhanHanhDong()` — Nhãn hành động ngắn gọn bằng tiếng Việt (Xem, Thêm mới, Cập nhật, Xóa, Đăng nhập...)
- `moTaBangChu()` — Dịch bản ghi nhật ký thành một câu tiếng Việt dễ đọc (ai đã làm gì, với đối tượng nào),

### `ChiTietPhieuNhap` — `app/Models/ChiTietPhieuNhap.php`

- `PhieuNhap()` — Quan hệ: dòng phiếu nhập thuộc về một phiếu nhập.
- `SanPham()` — Quan hệ: dòng phiếu nhập thuộc về một sản phẩm.

### `DangKyHangVe` — `app/Models/DangKyHangVe.php`

- `SanPham()` — Quan hệ: đăng ký thông báo hàng về thuộc về một sản phẩm.
- `coBang()` — Bảng chỉ tồn tại sau khi chạy migration tương ứng; các trang công khai
- `danhDauCoHang()` — Đánh dấu mọi đăng ký đang chờ của sản phẩm là đã có hàng.

### `DanhGia` — `app/Models/DanhGia.php`

- `SanPham()` — Quan hệ: đánh giá thuộc về một sản phẩm.
- `User()` — Quan hệ: đánh giá thuộc về một người dùng.

### `DonHang` — `app/Models/DonHang.php`

- `User()` — Quan hệ: đơn hàng thuộc về một người dùng.
- `TinhTrang()` — Quan hệ: đơn hàng thuộc về một tình trạng.
- `Voucher()` — Quan hệ: đơn hàng thuộc về một voucher.
- `DonHang_ChiTiet()` — Quan hệ: đơn hàng có nhiều dòng chi tiết đơn hàng.
- `LichSu()` — Quan hệ: đơn hàng có nhiều mốc lịch sử đơn hàng.
- `coBangLichSu()` — Bảng lịch sử chỉ tồn tại sau khi chạy migration tạo bảng donhang_lichsu.
- `coCotChoXacNhanThanhToan()` — Cột chờ xác nhận thanh toán chỉ tồn tại sau khi chạy migration tương ứng.
- `nhanThanhToan()` — Nhãn trạng thái thanh toán gộp 3 nấc để hiển thị thống nhất mọi nơi:
- `lichSuTrangThai()` — Lịch sử trạng thái của đơn, hoặc danh sách rỗng khi chưa có bảng lịch sử.
- `ghiLichSu()` — Ghi lại một mốc lịch sử cho trạng thái hiện tại của đơn hàng.
- `hoanKhoVaTraVoucher()` — Hoàn tồn kho cho mọi dòng của đơn và trả lại lượt dùng voucher.
- `truKhoKhiMoLaiDon()` — Trừ lại tồn kho cho mọi dòng khi một đơn đã hủy được mở lại.
- `YeuCauDoiTra()` — Quan hệ: đơn hàng có nhiều yêu cầu đổi/trả.
- `danhSachDoiTra()` — Các yêu cầu đổi/trả của đơn, hoặc danh sách rỗng khi chưa có bảng yeucaudoitra.
- `thoiDiemGiaoHang()` — public function thoiDiemGiaoHang(): ?Carbon
- `conHanDoiTra()` — public function conHanDoiTra(): bool
- `soLuongDaYeuCauDoiTra()` — public function soLuongDaYeuCauDoiTra(int $sanphamId): int

### `DonHangLichSu` — `app/Models/DonHangLichSu.php`

- `DonHang()` — Quan hệ: mốc lịch sử đơn hàng thuộc về một đơn hàng.
- `TinhTrang()` — Quan hệ: mốc lịch sử đơn hàng thuộc về một tình trạng.
- `User()` — Quan hệ: mốc lịch sử đơn hàng thuộc về một người dùng.

### `DonHang_ChiTiet` — `app/Models/DonHang_ChiTiet.php`

- `DonHang()` — Quan hệ: dòng chi tiết đơn hàng thuộc về một đơn hàng.
- `SanPham()` — Quan hệ: dòng chi tiết đơn hàng thuộc về một sản phẩm.

### `HangSanXuat` — `app/Models/HangSanXuat.php`

- `SanPham()` — Quan hệ: thương hiệu có nhiều sản phẩm.

### `LoaiSanPham` — `app/Models/LoaiSanPham.php`

- `SanPham()` — Quan hệ: loại sản phẩm có nhiều sản phẩm.

### `NhaCungCap` — `app/Models/NhaCungCap.php`

- `PhieuNhap()` — Quan hệ: nhà cung cấp có nhiều phiếu nhập.

### `PhieuNhap` — `app/Models/PhieuNhap.php`

- `NhaCungCap()` — Quan hệ: phiếu nhập thuộc về một nhà cung cấp.
- `User()` — Quan hệ: phiếu nhập thuộc về một người dùng.
- `ChiTiet()` — Quan hệ: phiếu nhập có nhiều dòng phiếu nhập.

### `SanPham` — `app/Models/SanPham.php`

- `LoaiSanPham()` — Quan hệ: sản phẩm thuộc về một loại sản phẩm.
- `HangSanXuat()` — Quan hệ: sản phẩm thuộc về một thương hiệu.
- `DonHang_ChiTiet()` — Quan hệ: sản phẩm có nhiều dòng chi tiết đơn hàng.

### `TinhTrang` — `app/Models/TinhTrang.php`

- `DonHang()` — Quan hệ: tình trạng có nhiều đơn hàng.

### `User` — `app/Models/User.php`

- `sendPasswordResetNotification()` — Gởi email khôi phục mật khẩu bằng thông báo đã Việt hóa.
- `DonHang()` — Quan hệ: người dùng có nhiều đơn hàng.
- `DanhGia()` — Quan hệ: người dùng có nhiều đánh giá.
- `toMail()` — Soạn nội dung email đặt lại mật khẩu bằng tiếng Việt (dùng bởi CustomResetPasswordNotification trong cùng file).

### `Voucher` — `app/Models/Voucher.php`

- `isUsable()` — Kiểm tra mã còn dùng được hay không theo trạng thái bật/tắt, thời hạn, mức đơn tối thiểu và giới hạn tổng lượt dùng (daludung < soluong).
- `unavailableReason()` — Trả về lý do bằng tiếng Việt khiến mã không dùng được, hoặc null nếu mã dùng được.
- `nhomCua()` — Nhóm của người đang thao tác: khách vãng lai là trạng thái chưa
- `daDungBoi()` — Tài khoản này đã dùng mã trong một đơn chưa hủy hay chưa
- `lyDoKhongApDungCho()` — Lý do người này không được áp mã (sai đối tượng, là admin,
- `discountFor()` — Tính số tiền được giảm cho một tổng tiền hàng theo loại mã (số tiền cố định hoặc phần trăm, có mức giảm tối đa).

### `YeuCauDoiTra` — `app/Models/YeuCauDoiTra.php`

- `coBang()` — Bảng yêu cầu đổi/trả chỉ tồn tại sau khi chạy migration tương ứng.
- `DonHang()` — Quan hệ: yêu cầu đổi/trả thuộc về một đơn hàng.
- `User()` — Quan hệ: yêu cầu đổi/trả thuộc về một người dùng.
- `ChiTiet()` — Quan hệ: yêu cầu đổi/trả có nhiều dòng yêu cầu đổi/trả.
- `tenTrangThai()` — Nhãn tiếng Việt của trạng thái yêu cầu đổi/trả.
- `tenLoai()` — Nhãn tiếng Việt của loại yêu cầu (đổi hàng hoặc trả hàng).
- `tongTien()` — public function tongTien(): float

### `YeuCauDoiTraChiTiet` — `app/Models/YeuCauDoiTraChiTiet.php`

- `YeuCauDoiTra()` — Quan hệ: dòng yêu cầu đổi/trả thuộc về một yêu cầu đổi/trả.
- `SanPham()` — Quan hệ: dòng yêu cầu đổi/trả thuộc về một sản phẩm.

## Services — logic nghiệp vụ dùng chung

### `StockReceiptService` — `app/Services/StockReceiptService.php`

- `giaBanTuGiaNhap()` — Giá bán cho khách, suy ra từ đơn giá nhập và làm tròn đến nghìn đồng.
- `tachTienBan()` — Tách một số tiền bán thành 3 phần theo đúng công thức định giá của shop
- `receive()` — Tạo một phiếu nhập kho hoàn chỉnh trong một transaction: lưu phiếu và

## Imports — đọc file Excel tải lên (bước xem trước)

### `ChatLieuDayImport` — `app/Imports/ChatLieuDayImport.php`

- `array()` — Đọc toàn bộ các dòng của file Excel chất liệu dây, gắn số dòng và đánh dấu lỗi từng dòng (thiếu dữ liệu, trùng lặp) để hiển thị ở trang xem trước — chưa lưu vào cơ sở dữ liệu.
- `luu()` — public function luu(array $dong): bool

### `DonHangImport` — `app/Imports/DonHangImport.php`

- `array()` — Đọc toàn bộ các dòng của file Excel đơn hàng (mỗi dòng là một đơn với một sản phẩm), gắn số dòng và đánh dấu lỗi từng dòng (thiếu dữ liệu, sản phẩm không tồn tại, không đủ tồn kho) để hiển thị ở trang xem trước — chưa lưu vào cơ sở dữ liệu.
- `luu()` — public function luu(array $dong): bool

### `HangSanXuatImport` — `app/Imports/HangSanXuatImport.php`

- `array()` — Đọc toàn bộ các dòng của file Excel thương hiệu, gắn số dòng và đánh dấu lỗi từng dòng (thiếu dữ liệu, trùng lặp) để hiển thị ở trang xem trước — chưa lưu vào cơ sở dữ liệu.
- `luu()` — public function luu(array $dong): bool

### `LoaiSanPhamImport` — `app/Imports/LoaiSanPhamImport.php`

- `array()` — Đọc toàn bộ các dòng của file Excel loại sản phẩm, gắn số dòng và đánh dấu lỗi từng dòng (thiếu dữ liệu, trùng lặp) để hiển thị ở trang xem trước — chưa lưu vào cơ sở dữ liệu.
- `luu()` — public function luu(array $dong): bool

### `NhaCungCapImport` — `app/Imports/NhaCungCapImport.php`

- `array()` — Đọc toàn bộ các dòng của file Excel nhà cung cấp, gắn số dòng và đánh dấu lỗi từng dòng (thiếu dữ liệu, trùng lặp) để hiển thị ở trang xem trước — chưa lưu vào cơ sở dữ liệu.
- `luu()` — public function luu(array $dong): bool

### `PhieuNhapImport` — `app/Imports/PhieuNhapImport.php`

- `array()` — Đọc toàn bộ các dòng của file Excel nhập kho, chuẩn hóa tên cột (chấp nhận nhiều cách đặt tên cột) và gom lỗi theo từng dòng để hiển thị ở trang xem trước.

### `PhongCachImport` — `app/Imports/PhongCachImport.php`

- `array()` — Đọc toàn bộ các dòng của file Excel phong cách, gắn số dòng và đánh dấu lỗi từng dòng (thiếu dữ liệu, trùng lặp) để hiển thị ở trang xem trước — chưa lưu vào cơ sở dữ liệu.
- `luu()` — public function luu(array $dong): bool

## Exports — xuất dữ liệu ra file Excel

### `ChatLieuDayExport` — `app/Exports/ChatLieuDayExport.php`

- `headings()` — Tiêu đề các cột của file Excel chất liệu dây.
- `query()` — Truy vấn dữ liệu chất liệu dây để xuất ra file Excel.
- `map()` — Ánh xạ một bản ghi chất liệu dây thành một hàng trong file Excel.

### `DanhGiaExport` — `app/Exports/DanhGiaExport.php`

- `headings()` — Tiêu đề các cột của file Excel đánh giá.
- `query()` — Truy vấn dữ liệu đánh giá để xuất ra file Excel.
- `map()` — Ánh xạ một bản ghi đánh giá thành một hàng trong file Excel.

### `DoiTraExport` — `app/Exports/DoiTraExport.php`

- `headings()` — Tiêu đề các cột của file Excel yêu cầu đổi/trả.
- `query()` — Truy vấn dữ liệu yêu cầu đổi/trả để xuất ra file Excel.
- `map()` — Ánh xạ một bản ghi yêu cầu đổi/trả thành một hàng trong file Excel.

### `HangSanXuatExport` — `app/Exports/HangSanXuatExport.php`

- `headings()` — Tiêu đề các cột của file Excel thương hiệu.
- `query()` — Truy vấn dữ liệu thương hiệu để xuất ra file Excel.
- `map()` — Ánh xạ một bản ghi thương hiệu thành một hàng trong file Excel.

### `LichSuExport` — `app/Exports/LichSuExport.php`

- `headings()` — Tiêu đề các cột của file Excel nhật ký hoạt động.
- `query()` — Truy vấn dữ liệu nhật ký hoạt động để xuất ra file Excel.
- `map()` — Ánh xạ một bản ghi nhật ký hoạt động thành một hàng trong file Excel.

### `LoaiSanPhamExport` — `app/Exports/LoaiSanPhamExport.php`

- `headings()` — Tiêu đề các cột của file Excel loại sản phẩm.
- `query()` — Truy vấn dữ liệu loại sản phẩm để xuất ra file Excel.
- `map()` — Ánh xạ một bản ghi loại sản phẩm thành một hàng trong file Excel.

### `NguoiDungExport` — `app/Exports/NguoiDungExport.php`

- `headings()` — Tiêu đề các cột của file Excel tài khoản người dùng.
- `query()` — Truy vấn dữ liệu tài khoản người dùng để xuất ra file Excel.
- `map()` — Ánh xạ một bản ghi tài khoản người dùng thành một hàng trong file Excel.

### `NhaCungCapExport` — `app/Exports/NhaCungCapExport.php`

- `headings()` — Tiêu đề các cột của file Excel nhà cung cấp.
- `query()` — Truy vấn dữ liệu nhà cung cấp để xuất ra file Excel.
- `map()` — Ánh xạ một bản ghi nhà cung cấp thành một hàng trong file Excel.

### `PhieuNhapExport` — `app/Exports/PhieuNhapExport.php`

- `headings()` — Tiêu đề các cột của file Excel phiếu nhập kho.
- `query()` — Truy vấn dữ liệu phiếu nhập kho để xuất ra file Excel.
- `map()` — Ánh xạ một bản ghi phiếu nhập kho thành một hàng trong file Excel.

### `PhongCachExport` — `app/Exports/PhongCachExport.php`

- `headings()` — Tiêu đề các cột của file Excel phong cách.
- `query()` — Truy vấn dữ liệu phong cách để xuất ra file Excel.
- `map()` — Ánh xạ một bản ghi phong cách thành một hàng trong file Excel.

### `SanPhamExport` — `app/Exports/SanPhamExport.php`

- `headings()` — Tiêu đề các cột của file Excel sản phẩm.
- `query()` — Truy vấn dữ liệu sản phẩm để xuất ra file Excel.
- `map()` — Ánh xạ một bản ghi sản phẩm thành một hàng trong file Excel.

### `ThongKeExport` — `app/Exports/ThongKeExport.php`

- `__construct()` — Nhận dữ liệu thống kê doanh thu đã tính sẵn từ AdminThongKeController để xuất ra file Excel.
- `headings()` — Tiêu đề các cột của file Excel thống kê doanh thu.
- `collection()` — Dữ liệu thống kê doanh thu theo ngày (tiền bán, tiền nhập, VAT, doanh thu thực) để xuất ra file Excel.

### `TinhTrangExport` — `app/Exports/TinhTrangExport.php`

- `headings()` — Tiêu đề các cột của file Excel tình trạng đơn hàng.
- `query()` — Truy vấn dữ liệu tình trạng đơn hàng để xuất ra file Excel.
- `map()` — Ánh xạ một bản ghi tình trạng đơn hàng thành một hàng trong file Excel.

### `TuyenDungExport` — `app/Exports/TuyenDungExport.php`

- `headings()` — Tiêu đề các cột của file Excel đơn ứng tuyển.
- `query()` — Truy vấn dữ liệu đơn ứng tuyển để xuất ra file Excel.
- `map()` — Ánh xạ một bản ghi đơn ứng tuyển thành một hàng trong file Excel.

### `VoucherExport` — `app/Exports/VoucherExport.php`

- `headings()` — Tiêu đề các cột của file Excel voucher.
- `query()` — Truy vấn dữ liệu voucher để xuất ra file Excel.
- `map()` — Ánh xạ một bản ghi voucher thành một hàng trong file Excel.

## Lệnh Artisan (chạy bằng dòng lệnh)

### `DownloadBrandLogos` — `app/Console/Commands/DownloadBrandLogos.php`

- `handle()` — Lệnh tiện ích một lần: tải logo các thương hiệu đồng hồ về thư mục ảnh để dựng dữ liệu mẫu.

### `DownloadProductImages` — `app/Console/Commands/DownloadProductImages.php`

- `handle()` — Lệnh tiện ích một lần: tải ảnh sản phẩm mẫu về thư mục ảnh để dựng dữ liệu demo.

### `FillProductInfo` — `app/Console/Commands/FillProductInfo.php`

- `handle()` — Điền các thông số kỹ thuật còn trống của sản phẩm (chỉ điền ô trống, không ghi đè dữ liệu đã có).

### `ImportProductImages` — `app/Console/Commands/ImportProductImages.php`

- `handle()` — Lệnh tiện ích một lần: gán các ảnh đã tải vào sản phẩm mẫu khi dựng dữ liệu demo.

### `RoundPrices` — `app/Console/Commands/RoundPrices.php`

- `handle()` — Làm tròn giá bán của mọi sản phẩm về bội số 1.000đ gần nhất.

### `ScrapeDongHoDuyAnh` — `app/Console/Commands/ScrapeDongHoDuyAnh.php`

- `handle()` — Execute the console command.

## Email gửi cho khách hàng

### `DatHangThanhCongEmail` — `app/Mail/DatHangThanhCongEmail.php`

- `__construct()` — Create a new message instance.
- `envelope()` — Get the message envelope.
- `content()` — Get the message content definition.
- `attachments()` — Get the attachments for the message.

### `HangVeEmail` — `app/Mail/HangVeEmail.php`

- `__construct()` — Create a new message instance.
- `envelope()` — Get the message envelope.
- `content()` — Get the message content definition.
- `attachments()` — Get the attachments for the message.

## Khác

### `AppServiceProvider` — `app/Providers/AppServiceProvider.php`

- `register()` — Register any application services.
- `boot()` — Bootstrap any application services.
