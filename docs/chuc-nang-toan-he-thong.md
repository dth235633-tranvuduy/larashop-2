# Tổng quan chức năng toàn hệ thống WatchShop

Tài liệu này mô tả **toàn bộ chức năng của website WatchShop theo góc nhìn người dùng**: mỗi chức năng gồm đường dẫn (route), nhóm người dùng được phép dùng, mô tả cách hoạt động và các quy tắc nghiệp vụ quan trọng. Dùng tài liệu này để viết báo cáo đồ án, chuẩn bị bảo vệ, hoặc tra cứu nhanh "chức năng này nằm ở đâu, hoạt động thế nào".

Muốn tra cứu ở mức mã nguồn (hàm nào trong file nào làm việc gì), xem thêm file `docs/danh-muc-chuc-nang.md` — danh mục 319 hàm trong thư mục `app/`, mỗi hàm đều có sẵn một dòng ghi chú tiếng Việt ngay trong mã nguồn.

**Số liệu tổng quan (đếm trực tiếp từ mã nguồn):**

- 162 route có tên (đường dẫn) thuộc về hệ thống, chưa kể các route của framework.
- 28 bảng cơ sở dữ liệu.
- 4 nhóm người dùng: Khách vãng lai, Khách hàng, Nhân viên, Quản trị viên.
- 180 kiểm thử tự động (test) bao phủ các luồng chính.

**Công nghệ:** Laravel 13 (PHP 8.4), Blade + Bootstrap 5, MySQL (môi trường thật) / SQLite (môi trường test), Excel qua thư viện Maatwebsite Excel, đăng nhập Google qua Laravel Socialite, mã QR thanh toán VietQR.

---

## 1. Nhóm người dùng và nguyên tắc phân quyền

| Nhóm | Cách vào hệ thống | Phạm vi chính |
|---|---|---|
| Khách vãng lai | Không cần tài khoản | Xem cửa hàng, mua hàng dạng khách, tra cứu đơn hàng và bảo hành |
| Khách hàng | Đăng ký / đăng nhập (email, số điện thoại hoặc Google) | Mọi quyền của khách vãng lai + quản lý đơn của mình, đổi/trả, đánh giá |
| Nhân viên | Tài khoản do quản trị viên cấp (role staff) | Vào khu vực quản trị `/admin`: xem và xuất Excel mọi trang **trừ doanh thu**, xử lý đơn hàng, đổi/trả, đánh giá; các nút Thêm/Sửa/Xóa và tạo phiếu nhập vẫn hiển thị nhưng bị khóa không bấm được |
| Quản trị viên | Tài khoản role admin | Toàn quyền, gồm doanh thu, tạo phiếu nhập, thêm/sửa dữ liệu gốc và xóa dữ liệu (phải nhập lại mật khẩu) |

Nguyên tắc xuyên suốt:

- Giá bán và tồn kho **chỉ thay đổi qua phiếu nhập kho** — trang sản phẩm không có ô nhập giá/tồn.
- Doanh thu là số liệu nội bộ: khách hàng không bao giờ nhìn thấy tiền bán hay doanh thu của shop, trang chủ chỉ hiện số lượng "Đã bán".
- Nhà cung cấp là thông tin nội bộ, không hiển thị ở phía khách hàng.
- Mọi thao tác trong khu vực quản trị và khu vực khách hàng đều được ghi vào nhật ký hoạt động (ai làm gì, lúc nào).

---

## 2. Khu vực cửa hàng — khách vãng lai (không cần đăng nhập)

### 2.1. Trang chủ — `GET /` (frontend.home)

- Banner trình chiếu lấy từ mục Banner trong quản trị (tiêu đề, tiêu đề phụ, ảnh, nút bấm) — shop tự thay banner mà không cần sửa code.
- Dải số liệu tin cậy: số sản phẩm, thương hiệu, đơn hàng, đánh giá — đếm thật từ cơ sở dữ liệu và chạy hiệu ứng đếm số.
- Mục Sản phẩm nổi bật và Sản phẩm bán chạy: bán chạy xếp theo tổng số lượng đã bán trong các đơn chưa hủy (doanh thu chỉ dùng để xếp hạng khi hòa số lượng, **không hiển thị**); mỗi thẻ sản phẩm hiện dòng "Đã bán X".
- Bốn cam kết của shop (hàng chính hãng, bảo hành 5 năm, đổi trả 7 ngày, giá minh bạch) và cảm nhận khách hàng lấy từ đánh giá thật từ 4 sao trở lên đang được hiển thị.

### 2.2. Danh sách và phân loại sản phẩm — `GET /san-pham`, `GET /san-pham/{loai}` (frontend.sanpham, frontend.sanpham.phanloai)

- Lọc theo loại sản phẩm; sắp xếp theo `?sapxep=moi_nhat` (mới nhất), `gia_thap` (giá thấp đến cao), `gia_cao` (giá cao xuống thấp).
- Giá hiển thị là giá cuối cùng đã gồm thuế VAT và phí (xem mục 5.2), không cộng thêm thuế ở bước nào nữa.

### 2.3. Chi tiết sản phẩm — `GET /san-pham/{loai}/{san-pham}` (frontend.sanpham.chitiet)

- Hiển thị ảnh, giá, phần trăm giảm giá, toàn bộ thông số kỹ thuật (hãng, loại máy, chất liệu dây, phong cách, đường kính mặt, độ chịu nước...) và danh sách đánh giá đang được hiển thị.
- Sản phẩm hết hàng: hiện biểu mẫu **đăng ký nhận thông báo khi có hàng** (mục 2.4) thay cho nút mua.

### 2.4. Đăng ký thông báo khi có hàng — `POST /dang-ky-hang-ve/{sanpham}` (frontend.hangve.dangky)

- Khách để lại email hoặc số điện thoại cho sản phẩm đang hết hàng.
- Khi sản phẩm được nhập kho trở lại (tồn từ 0 tăng lên), hệ thống tự lật trạng thái đăng ký và gửi email thông báo cho các đăng ký bằng email (chi tiết ở mục 5.5).

### 2.5. Giỏ hàng — `GET /gio-hang` và các thao tác thêm/tăng/giảm/xóa (frontend.giohang.*)

- Thêm sản phẩm vào giỏ từ trang chi tiết/danh sách; tăng, giảm số lượng hoặc xóa dòng hàng.
- Mỗi lần mở giỏ, giá được **làm mới theo giá hiện tại** trong cơ sở dữ liệu; mã giảm giá phần trăm cũng tính lại theo tổng tiền mới.
- Ngay tại giỏ đã có ô nhập mã giảm giá (mục 2.6) để khách thấy tiền giảm trước khi sang trang thanh toán.

### 2.6. Áp mã giảm giá — `POST /user/ap-dung-voucher` (user.voucher.apdung)

- Dùng chung cho trang giỏ hàng và trang thanh toán; khách vãng lai cũng áp được.
- Điều kiện kiểm tra lần lượt: mã tồn tại → đang bật → trong thời hạn → chưa hết lượt dùng → đạt giá trị đơn tối thiểu → đúng đối tượng áp dụng (tất cả / chỉ khách hàng / chỉ nhân viên / chỉ khách vãng lai) → tài khoản này chưa dùng mã này (mỗi tài khoản dùng mỗi mã một lần; đơn bị hủy thì được tính lại quyền dùng).
- **Quản trị viên không được áp bất kỳ mã nào.** Nếu không áp được, hệ thống báo rõ lý do bằng tiếng Việt.

### 2.7. Đặt hàng không cần tài khoản (thanh toán dạng khách)

- Trang thanh toán `GET/POST /user/dat-hang` (user.dathang) mở cho cả khách vãng lai: nhập họ tên, số điện thoại, địa chỉ, chọn thanh toán COD hoặc chuyển khoản.
- Khi bấm đặt hàng, hệ thống chốt lại toàn bộ giá từ cơ sở dữ liệu trong một transaction có khóa dòng: giá hoặc tồn kho thay đổi giữa chừng đều được xử lý đúng; thiếu tồn kho thì báo rõ tên sản phẩm và không tạo đơn dở dang.
- Đặt xong chuyển sang màn hình thanh toán (mục 3.3) nếu chọn chuyển khoản, hoặc màn hình thành công nếu chọn COD.

### 2.8. Tra cứu đơn hàng — `GET/POST /tra-cuu-don-hang` (frontend.tracuu.donhang)

- Khách vãng lai nhập **mã đơn + số điện thoại giao hàng** để xem trạng thái đơn, tiến trình giao hàng và — nếu đơn chuyển khoản chưa thanh toán — mã QR thanh toán kèm nút báo đã chuyển khoản gián tiếp qua hướng dẫn trên trang.

### 2.9. Tra cứu bảo hành — `GET/POST /tra-cuu-bao-hanh` (frontend.tracuu.baohanh)

- Nhập số điện thoại để liệt kê các sản phẩm trong đơn đã giao kèm thời hạn bảo hành 5 năm của từng sản phẩm.

### 2.10. Các trang thông tin

- **Chính sách** — `GET /chinh-sach` (frontend.chinhsach): chính sách đổi trả 7 ngày, hoàn tiền 2–5 ngày làm việc, bảo hành 5 năm, thanh toán.
- **Liên hệ** — `GET /lien-he` (frontend.lienhe): thẻ thông tin chủ shop (email, Zalo, Facebook, Instagram, TikTok) lấy từ file cấu hình `config/contact.php`.
- **Tuyển dụng** — `GET /tuyen-dung` (frontend.tuyendung) và nộp đơn `POST /tuyen-dung` (frontend.tuyendung.nopdon): ứng viên nhập họ tên, email, điện thoại, vị trí (3 vị trí cố định), ghi chú và đính kèm CV (pdf/doc/docx, tối đa 5 MB, lưu ở đĩa private). Đơn nộp vào sẽ xuất hiện trong mục Tuyển dụng ở khu vực quản trị.

### 2.11. Đăng ký tài khoản — `GET/POST /register` (register, register.submit)

- Bắt buộc số điện thoại hợp lệ (10 số, bắt đầu bằng 0; tự bỏ dấu cách/dấu chấm khi nhập) và **duy nhất** — một số điện thoại chỉ gắn với một tài khoản.
- Tài khoản mới luôn có vai trò khách hàng (user); không có cách nào tự đăng ký thành nhân viên/quản trị viên.

### 2.12. Đăng nhập và khôi phục mật khẩu

- **Đăng nhập một ô duy nhất** — `GET/POST /login` (login, login.submit): ô "Email hoặc số điện thoại" tự nhận dạng dạng nhập để đối chiếu đúng cột; đăng nhập xong chuyển hướng theo vai trò (quản trị viên/nhân viên vào `/admin`, khách hàng về trang chủ).
- **Đăng nhập bằng Google** — `GET /login/google` và `GET /login/google/callback` (google.login, google.callback): liên kết tài khoản theo google_id, nếu chưa có thì khớp theo email; tài khoản bị vô hiệu hóa sẽ bị từ chối; tài khoản Google mới được cấp mật khẩu ngẫu nhiên (không dùng mật khẩu cố định).
- **Quên mật khẩu** — `GET/POST /forgot-password`, `GET /reset-password/{token}`, `POST /reset-password` (password.*): gửi email đặt lại mật khẩu bằng thông báo tiếng Việt tùy biến.
- **Đăng xuất** — `POST /logout` (logout) và `POST /user/dang-xuat` (user.dangxuat).

---

## 3. Khu vực khách hàng (đã đăng nhập)

### 3.1. Hồ sơ và mật khẩu

- **Hồ sơ cá nhân** — `GET/POST /user/ho-so` (user.hoso): xem và cập nhật thông tin tài khoản.
- **Đổi mật khẩu** — `GET/POST /user/doi-mat-khau` (user.doimatkhau): yêu cầu nhập mật khẩu hiện tại.

### 3.2. Đặt hàng (tài khoản)

- Cùng luồng với mục 2.7 nhưng đơn gắn với tài khoản: xem lại được trong "Đơn hàng của tôi", nhận **email xác nhận đơn hàng** sau khi đặt (chỉ gửi cho khách có tài khoản; lỗi gửi mail không làm hỏng đơn hàng), và lượt dùng voucher được cộng ngay tại thời điểm đặt hàng.

### 3.3. Màn hình thanh toán chuyển khoản — `GET /user/dat-hang-thanh-cong` (user.dathangthanhcong)

- Với đơn chuyển khoản chưa thanh toán, trang thành công trở thành màn hình thanh toán kiểu cổng thanh toán: chỉ báo 3 bước (Đặt hàng → Thanh toán → Hoàn tất), nhãn trạng thái thanh toán, đồng hồ đếm ngược 15:00 (hết giờ mã QR vẫn dùng được — hệ thống nói thật, không tự hủy đơn), mã QR VietQR lớn đã nhúng sẵn **số tiền và mã đơn** trong nội dung chuyển khoản, các dòng thông tin ngân hàng kèm nút sao chép.
- Nút **"Tôi đã chuyển khoản"** — `POST /user/don-hang/{id}/thanh-toan` (user.donhang.thanhtoan): khách báo đã trả, đơn chuyển sang trạng thái *Chờ xác nhận thanh toán* và chờ shop xác nhận (mục 4.2). Khách vãng lai không có nút này, thay vào đó trang hướng dẫn gọi hotline kèm mã đơn.
- Đơn COD hoặc đơn đã thanh toán giữ nguyên bố cục trang thành công thông thường.

### 3.4. Đơn hàng của tôi — `GET /user/don-hang` (user.donhang)

- Danh sách đơn kèm thanh tiến trình giao hàng 4 bước (Chờ xác nhận → Đã xác nhận → Đang giao → Đã giao), nhãn trạng thái có màu và trạng thái thanh toán riêng (đã thanh toán / chờ xác nhận / chưa thanh toán).
- Chi tiết đơn có dòng thời gian (timeline) toàn bộ lịch sử thay đổi trạng thái và sự kiện thanh toán của đơn.

### 3.5. Hủy đơn — `PATCH /user/don-hang/{id}/huy` (user.donhang.huy)

- Chỉ hủy được khi đơn đang Chờ xác nhận hoặc Đã xác nhận **và chưa thanh toán**.
- Hủy đơn tự động hoàn tồn kho từng dòng hàng, trả lại lượt dùng voucher và xóa cờ chờ xác nhận thanh toán.

### 3.6. Đánh giá sản phẩm — `POST /user/danh-gia/{sanphamId}` (user.danhgia.luu)

- Khách đã đăng nhập gửi đánh giá kèm số sao cho sản phẩm; đánh giá **hiển thị ngay** trên trang sản phẩm, quản trị/nhân viên có thể ẩn nếu không phù hợp (mục 4.8).

### 3.7. Yêu cầu đổi/trả hàng — `POST /user/don-hang/{id}/doi-tra` (user.donhang.doitra), hủy yêu cầu `PATCH .../doi-tra/{yeuCauId}/huy` (user.donhang.doitra.huy)

- Chỉ áp dụng cho đơn **Đã giao** và trong vòng **7 ngày** kể từ thời điểm giao (lấy từ mốc "Đã giao" trong lịch sử đơn).
- Chọn từng sản phẩm và số lượng đổi/trả; số lượng đã bị các yêu cầu đang hoạt động khác chiếm sẽ bị trừ ra, không cho yêu cầu trùng.
- Yêu cầu **trả hàng (hoàn tiền)** bắt buộc nhập thông tin nhận tiền: số điện thoại, ngân hàng, số tài khoản, tên chủ tài khoản (kèm ghi chú tùy chọn).
- Khách hủy được yêu cầu khi còn đang chờ duyệt; mọi bước xử lý của shop đều ghi vào timeline của đơn để khách theo dõi.

---

## 4. Khu vực quản trị (quản trị viên + nhân viên)

Cả hai vai trò dùng chung cổng `/admin`; khác biệt nằm ở quyền: nhân viên **xem và xuất Excel được mọi trang trừ doanh thu**, nhưng các nút ghi dữ liệu (Thêm/Sửa/Xóa, tạo phiếu nhập, bật/tắt, đổi trạng thái tài khoản/đơn ứng tuyển) hiển thị dạng bị khóa không bấm được, và máy chủ vẫn chặn ở tầng route nếu cố truy cập trực tiếp.

### 4.1. Bảng điều khiển (Dashboard) — `GET /admin` (admin.home), dữ liệu trực tiếp `GET /admin/dashboard/cap-nhat` (admin.dashboard.capnhat)

- Thẻ chỉ số: doanh thu (chỉ quản trị viên thấy, hiển thị dạng gọn kiểu "66,6tr đ" kèm số đầy đủ bên dưới), đơn hàng, sản phẩm, đơn ứng tuyển đang chờ duyệt.
- Danh sách sản phẩm bán chạy (top 5 theo số lượng bán; cột doanh thu chỉ quản trị viên thấy), sản phẩm sắp hết hàng, và dòng thời gian lịch sử hoạt động viết bằng chữ (mục 4.13).
- Trang tự làm mới số liệu mỗi 30 giây (tạm dừng khi chuyển tab); nhân viên nhận bản dữ liệu đã lược bỏ toàn bộ trường doanh thu.

### 4.2. Quản lý đơn hàng — `/admin/donhang` (admin.donhang.*)

- **Danh sách** (danhsach): lọc và xem toàn bộ đơn, gồm cả đơn của khách vãng lai.
- **Chi tiết/sửa** (sua, postsua): xem dòng hàng, timeline lịch sử; sửa thông tin người nhận chỉ dành cho quản trị viên (nhân viên thấy biểu mẫu bị khóa kèm ghi chú).
- **Đổi trạng thái giao hàng** (trangthai): Chờ xác nhận → Đã xác nhận → Đang giao → Đã giao / Đã hủy, kèm hệ quả tự động:
  - Chuyển sang **Đã hủy**: hoàn tồn kho, trả lượt voucher, xóa cờ chờ xác nhận thanh toán. Đơn **đã thanh toán thì không hủy được** (hoàn tiền đi qua luồng đổi/trả).
  - Mở lại đơn đã hủy: trừ kho lại, kho không đủ thì chặn và báo tên sản phẩm.
  - Đơn **COD** chuyển sang Đã giao: tự ghi nhận đã thanh toán và ghi sự kiện vào timeline.
- **Xác nhận thanh toán chuyển khoản** (xacnhanthanh.toan): khi khách đã báo "Tôi đã chuyển khoản", quản trị/nhân viên bấm **Đã nhận được tiền** (đơn mới thực sự thành đã thanh toán) hoặc **Chưa nhận được tiền** (trả đơn về chưa thanh toán để khách báo lại).
- **In hóa đơn** (in): bản in hóa đơn bán hàng của đơn; giá đã gồm VAT nên hóa đơn ghi rõ "Thuế VAT — đã bao gồm trong giá".
- **Nhập Excel** (nhap → xem-truoc → xac-nhan / huy): mỗi dòng file là một đơn khách vãng lai với một sản phẩm; sản phẩm phải khớp đúng tên; giá để trống thì lấy giá web sau giảm giá; dòng trạng thái "Đã giao" được ghi nhận đã thanh toán; lưu đơn sẽ trừ tồn kho, dòng thiếu hàng bị đánh dấu ở bước xem trước và bỏ qua khi lưu.
- **Xuất Excel** (xuat) toàn bộ danh sách đơn.
- **Xóa đơn**: chỉ xóa được đơn Đã hủy, và phải qua bước nhập lại mật khẩu (mục 4.14).

### 4.3. Quản lý sản phẩm — `/admin/sanpham` (admin.sanpham.*)

- **Thêm sản phẩm** (them, postthem): biểu mẫu **chỉ gồm thông số kỹ thuật** — không có ô giá và ô tồn kho; sản phẩm mới luôn bắt đầu với giá 0 và tồn 0, lưu xong quay lại biểu mẫu thêm để nhập tiếp nhiều sản phẩm.
- **Sửa sản phẩm** (sua, postsua): giá hiển thị dạng chỉ đọc — không sửa được giá/tồn ở đây (chúng chỉ đổi qua phiếu nhập kho).
- **Xuất Excel** (xuat): kèm cột Nhà cung cấp của lần nhập gần nhất của từng sản phẩm.
- Không còn chức năng nhập Excel sản phẩm: hàng và giá chỉ vào hệ thống qua phiếu nhập kho (mục 4.5).

### 4.4. Dữ liệu gốc — loại sản phẩm, hãng sản xuất, chất liệu dây, phong cách, tình trạng

- Mỗi mục có: danh sách, thêm mới, sửa, xuất Excel; riêng **tình trạng chỉ xuất Excel, không nhập** (tên tình trạng là khóa cố định của luồng giao hàng trong code).
- Loại sản phẩm, hãng, nhà cung cấp, đơn hàng và kho dùng chung cơ chế **nhập Excel có xem trước**: tải file lên → trang xem trước hiển thị mọi dòng dạng ô nhập có thể sửa, kèm cờ trạng thái từng dòng (hợp lệ / lỗi và lý do) → chỉ khi bấm "Xác nhận nhập" dữ liệu mới được lưu; hủy thì không lưu gì.
- Xóa dữ liệu gốc đang được sản phẩm/đơn hàng sử dụng sẽ bị chặn kèm thông báo rõ ràng thay vì lỗi hệ thống.

### 4.5. Kho hàng và phiếu nhập — `/admin/kho` (admin.kho.*)

- **Trang kho** (danhsach): danh sách phiếu nhập đã tạo; thẻ "Sản phẩm thiếu hàng — cần nhập thêm" liệt kê sản phẩm tồn dưới 3 kèm nút mở phiếu nhập đã điền sẵn các sản phẩm đó; danh sách khách đăng ký thông báo khi có hàng.
- **Tạo phiếu nhập** (them, luu) — **chỉ quản trị viên**: chọn nhà cung cấp, thêm từng dòng sản phẩm + số lượng + giá nhập; trang nhập hiện sẵn giá bán dự kiến của từng dòng. Một sản phẩm không được xuất hiện hai dòng trong cùng phiếu.
- **Nhập Excel phiếu nhập** (nhap-excel → nhap-excel-preview → xac-nhan-nhap / huy-nhap-excel): cùng cơ chế xem trước – chỉnh sửa – xác nhận như mục 4.4.
- **Thêm nhanh nhà cung cấp** ngay tại trang kho (nhacungcap.luu): tên nhà cung cấp không được trùng.
- **Xuất Excel** (xuat) danh sách phiếu nhập.
- Nghiệp vụ lõi nằm ở `StockReceiptService::receive()`: một transaction khóa dòng cho mọi đường nhập (thủ công và Excel) — tăng tồn, tính lại giá bán, và kích hoạt thông báo hàng về (mục 5.5).

### 4.6. Nhà cung cấp — `/admin/nhacungcap` (admin.nhacungcap.*)

- CRUD đầy đủ: danh sách, thêm (them/postthem), sửa (sua/postsua), xóa qua nhập mật khẩu; tên nhà cung cấp là duy nhất.
- Chặn xóa nhà cung cấp đã có phiếu nhập (khóa ngoại bảo vệ dữ liệu kho).
- Có nhập Excel xem trước và xuất Excel như mục 4.4. Thông tin nhà cung cấp **không bao giờ hiển thị phía khách hàng** (có test hồi quy bảo vệ điều này).

### 4.7. Xử lý đổi/trả — `/admin/doi-tra` (admin.doitra.*)

- **Danh sách** (danhsach) lọc theo trạng thái; **chi tiết** (chitiet) hiện các dòng sản phẩm đổi/trả và — với yêu cầu trả hàng — đầy đủ thông tin tài khoản nhận tiền hoàn của khách.
- **Đổi trạng thái** (trangthai): duyệt → chờ nhận hàng → hoàn tất; từ chối bắt buộc nhập lý do và lý do hiển thị cho khách. Khi hoàn tất, tồn kho được hoàn **đúng một lần** (cờ `da_hoan_kho` chống hoàn trùng) và khách được thông báo tiền hoàn về tài khoản đã cung cấp trong 2–5 ngày làm việc.
- **Xuất Excel** (xuat) danh sách yêu cầu.

### 4.8. Quản lý đánh giá — `/admin/danh-gia` (admin.danhgia.*)

- Danh sách mọi đánh giá; nút **Ẩn/Hiện** (capnhat) để kiểm duyệt nội dung hiển thị ở trang sản phẩm; xuất Excel (xuat).

### 4.9. Mã giảm giá (Voucher) — `/admin/voucher` (admin.voucher.*)

- Tạo/sửa mã (them, luu, sua, capnhat): loại giảm (theo giá trị cố định hoặc phần trăm), giá trị giảm, điều kiện đơn tối thiểu, số lượng phát hành và đã dùng, thời hạn bắt đầu/kết thúc, trạng thái bật/tắt.
- Trường **đối tượng áp dụng**: tất cả / khách hàng / nhân viên / khách vãng lai — thực thi ở cả ba thời điểm áp mã, mở trang thanh toán và đặt hàng (mục 2.6).
- Xuất Excel (xuat) danh sách voucher.

### 4.10. Banner trang chủ — `/admin/banner` (admin.banner.*)

- Thêm/sửa banner (them, luu, sua, capnhat): tiêu đề, tiêu đề phụ, ảnh, liên kết, thứ tự; nút **bật/tắt hiển thị** (trangthai).
- Banner đang bật quyết định toàn bộ phần trình chiếu đầu trang chủ; xóa banner đồng thời xóa file ảnh trên đĩa private.

### 4.11. Tài khoản người dùng — `/admin/nguoidung` (admin.nguoidung.*)

- Danh sách tài khoản kèm vai trò và số điện thoại; thêm mới (them/postthem) và sửa (sua/postsua) gồm cả số điện thoại; nút **kích hoạt / vô hiệu hóa** (trangthai) — tài khoản bị vô hiệu hóa không đăng nhập được, kể cả bằng Google.
- Xuất Excel (xuat). Không ai tự xóa được tài khoản của chính mình; tài khoản đã tạo phiếu nhập thì không xóa được.

### 4.12. Tuyển dụng — `/admin/tuyendung` (admin.tuyendung.*)

- Danh sách đơn ứng tuyển từ trang tuyển dụng công khai; **xem CV** (cv) tải file từ đĩa private; đổi trạng thái đơn (capnhat); xuất Excel (xuat).

### 4.13. Nhật ký hoạt động — `/admin/lich-su` (admin.lichsu.*)

- Ghi lại mọi thao tác trong khu vực quản trị và khách hàng, hiển thị **hoàn toàn bằng chữ tiếng Việt**: cột Người thực hiện, nhãn Hành động (Xem / Thêm / Cập nhật / Xóa / Đăng nhập...) và Nội dung dạng câu đầy đủ, ví dụ "Cập nhật sản phẩm '...'", "Xác nhận thanh toán cho đơn hàng #...". Không hiển thị đường dẫn hay tên file.
- Lọc theo loại hành động, tìm kiếm theo tên người dùng / nội dung / IP; xuất Excel (xuat) với cùng định dạng bằng chữ. Các bản ghi cũ vẫn được dịch sang dạng chữ khi hiển thị.

### 4.14. Xóa dữ liệu an toàn — `POST /admin/xac-nhan-xoa` (admin.xacnhanxoa)

- **Mọi nút xóa trong toàn khu vực quản trị dùng chung một cơ chế**: bấm xóa → hộp thoại nêu rõ đối tượng sắp xóa → quản trị viên **nhập lại mật khẩu của chính mình** → đúng mật khẩu mới thực thi xóa (đi qua đúng hàm xóa gốc của từng module nên mọi ràng buộc khóa ngoại vẫn được tôn trọng); sai mật khẩu thì không xóa gì.
- Áp dụng cho: sản phẩm, loại sản phẩm, hãng, tình trạng, chất liệu dây, phong cách, đơn hàng, tài khoản, voucher, banner, nhà cung cấp, nhật ký (xóa một dòng hoặc xóa hết). Nhân viên không có quyền xóa — nút xóa của nhân viên bị khóa hiển thị.

### 4.15. Thống kê doanh thu — `GET /admin/thong-ke` (admin.thongke), xuất Excel (admin.thongke.xuat) — **chỉ quản trị viên**

- Thẻ chính **"Doanh thu thực (5%)"** cùng các thẻ Tổng tiền bán, Tiền nhập (vốn), Thuế VAT — theo đúng cách tách tiền bán ở mục 5.3.
- Bảng phân tách doanh thu, biểu đồ doanh thu theo ngày, top 10 sản phẩm theo doanh thu thực, giá trị đơn trung bình (tính trên tiền bán); phạm vi: các đơn **chưa hủy**, theo ngày tạo đơn, có lọc khoảng ngày.
- File Excel xuất ra có đủ các cột Tiền bán / Tiền nhập / VAT / Doanh thu thực theo từng ngày.

---

## 5. Chức năng hệ thống tự động (không có màn hình riêng)

### 5.1. Ghi nhật ký hoạt động tự động

- Middleware ghi lại mọi yêu cầu trong hai khu vực `/admin` và `/user` (người thực hiện, hành động, thời gian, IP) phục vụ mục 4.13. Chỉ ghi phương thức và đường dẫn ở tầng lưu trữ — **không ghi nội dung biểu mẫu hay mật khẩu**. Lượt làm mới số liệu dashboard mỗi 30 giây được loại trừ để nhật ký không bị rác.

### 5.2. Tính giá bán từ giá nhập

- Mỗi dòng phiếu nhập chốt giá bán mới cho sản phẩm: **giá bán = giá nhập × 1,15** (gồm 10% VAT + 5% phí dịch vụ cộng thẳng), làm tròn đến nghìn đồng gần nhất. Giá nhập bằng 0 thì giữ nguyên giá bán. Trang tạo phiếu nhập hiển thị trước giá bán dự kiến khớp đúng công thức máy chủ.

### 5.3. Tách tiền bán (nền của thống kê doanh thu)

- Từ một số tiền bán bất kỳ, `StockReceiptService::tachTienBan()` tách ngược: vốn = tiền bán / 1,15; VAT = tiền bán × 10/115; **doanh thu thực = phần còn lại (5%)**. Tính bằng hiệu số nên ba phần luôn cộng đúng bằng tiền bán, không lệch đồng nào do làm tròn.

### 5.4. Email tự động

- **Xác nhận đơn hàng** cho khách có tài khoản sau khi đặt hàng (kèm mã QR nếu đơn chuyển khoản chưa thanh toán).
- **Thông báo có hàng** cho khách đăng ký bằng email khi sản phẩm hết hàng được nhập lại (mục 5.5).
- **Đặt lại mật khẩu** qua luồng quên mật khẩu (mục 2.12).
- Các khóa MAIL_* và GOOGLE_* trong `.env` là tùy chọn: thiếu chúng website vẫn chạy đầy đủ, chỉ các tính năng gửi mail/đăng nhập Google là không hoạt động.

### 5.5. Thông báo hàng về

- Khi phiếu nhập làm tồn kho của một sản phẩm tăng từ 0 lên, toàn bộ đăng ký chờ của sản phẩm đó được lật trạng thái "đã thông báo" và email được gửi **sau khi** phiếu nhập đã lưu thành công (gửi trong transaction sẽ bị mất nếu transaction hủy).

### 5.6. Hệ quả tự động khi hủy đơn và khi giao hàng

- Hủy đơn (khách hủy hoặc quản trị đổi trạng thái): hoàn tồn kho, trả lượt voucher, xóa cờ chờ xác nhận thanh toán — dùng chung một hàm nghiệp vụ cho cả hai phía nên không lệch hành vi.
- Đơn COD chuyển sang Đã giao: tự đánh dấu đã thanh toán và ghi sự kiện vào timeline đơn.

### 5.7. Lệnh dòng lệnh (Artisan commands)

- `php artisan watchshop:round-prices` — làm tròn mọi giá bán về nghìn đồng gần nhất (có chế độ `--dry-run` xem trước).
- `php artisan watchshop:fill-product-info` — điền các thông số kỹ thuật còn trống của sản phẩm theo mẫu có sẵn; chỉ điền ô trống, không ghi đè dữ liệu đã có trừ khi dùng `--force`.

### 5.8. Phục vụ hình ảnh an toàn

- Ảnh sản phẩm và banner lưu ở đĩa private, xem qua route `GET /hinh-anh/{path}` (frontend.hinhanh) thay vì đường dẫn file trực tiếp; CV ứng tuyển cũng chỉ tải xuống qua route quản trị có kiểm tra quyền.

---

## 6. Tra cứu nhanh theo module

| Module | Phía khách | Phía quản trị |
|---|---|---|
| Sản phẩm & danh mục | 2.1 – 2.3 | 4.3, 4.4 |
| Giỏ hàng & đặt hàng | 2.5 – 2.7, 3.2 | 4.2 |
| Thanh toán VietQR | 3.3 | 4.2 (xác nhận hai chiều) |
| Mã giảm giá | 2.6 | 4.9 |
| Đổi/trả | 3.7 | 4.7 |
| Đánh giá | 3.6 | 4.8 |
| Kho & nhà cung cấp | — | 4.5, 4.6 |
| Tài khoản | 2.11, 2.12, 3.1 | 4.11 |
| Banner | 2.1 | 4.10 |
| Tuyển dụng | 2.10 | 4.12 |
| Tra cứu đơn / bảo hành | 2.8, 2.9 | — |
| Doanh thu & thống kê | — | 4.1, 4.15 |
| Nhật ký hoạt động | — | 4.13 |
| Xóa an toàn | — | 4.14 |

*Ghi chú bảo trì: khi thêm hoặc sửa một chức năng, cập nhật mục tương ứng trong tài liệu này và dòng ghi chú (docblock) phía trên hàm trong mã nguồn — tra cứu hàm theo `docs/danh-muc-chuc-nang.md`.*
