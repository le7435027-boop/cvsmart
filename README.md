# CVSmart AI — PHP MVC (phần Model + Controller + Route, chưa có View)

Xây trên khung `du-anAI` (PHP 8+, PDO, `?action=` routing) và CSDL `cvsmart_mysql.sql`.

## Chạy thử
1. Đặt thư mục vào `htdocs` (XAMPP/Laragon), import `database/cvsmart_mysql.sql` bằng phpMyAdmin.
2. Kiểm tra `configs/env.php`: `BASE_URL` (mặc định `http://localhost/du-anAI/`), `DB_*` (mặc định DB `cvsmart`, user `root`, không mật khẩu).
3. Vì chưa có view, mỗi trang sẽ hiện khung **"View chưa được tạo"** kèm toàn bộ dữ liệu controller truyền xuống (`$viewData`) — dùng để kiểm tra controller/model ngay.
   Thử: `?action=jobs`, `?action=templates`, `?action=pricing`, `?action=login`.

> **Đăng nhập thử:** dữ liệu mẫu chỉ có hash mật khẩu. Đặt lại mật khẩu cho tài khoản mẫu bằng
> `php database/hash_password.php "MatKhau@123"` rồi `UPDATE users SET password_hash='…' WHERE email='khang.tran@cvsmart.ai';`
> (admin: `khang.tran@cvsmart.ai`, nhà tuyển dụng: `yen.tran@techcorp.vn`, ứng viên: `minh.nguyen@gmail.com`).

## Cấu trúc
```
configs/      env.php (hằng số, quy tắc nghiệp vụ) · helper.php (e, url, flash, csrf, upload_image…)
models/       BaseModel (PDO dùng chung + CRUD + phân trang + transaction) và 22 model theo nghiệp vụ
controllers/  Controller (nền) · client/ · candidate/ · recruiter/ · admin/
routes/       index.php (dispatcher) · client.php · candidate.php · recruiter.php · admin.php
views/        main.php (layout) · _placeholder.php (khung tạm — xoá khi xong view)
database/     cvsmart_mysql.sql · hash_password.php
```
Autoload quét đệ quy nên **tên class = tên file và phải duy nhất**.

## Quy ước
- **Route**: `?action=<tên>`. Tiền tố `candidate/`, `recruiter/`, `admin/` ứng với vai trò. Khai báo trong `routes/*.php`:
  `route(Controller::class, 'method', guard, 'POST')` — guard: `null` công khai · `auth` · `candidate` · `recruiter` · `admin`.
- **Form tạo/sửa**: trang `…/create` gửi POST tới `…/store`; trang `…/edit` gửi POST tới `…/update` kèm `<input type="hidden" name="id">`. Hành động xoá/đổi trạng thái là POST riêng.
- **Mọi form POST** phải có `<?= csrf_field() ?>`; form upload cần `enctype="multipart/form-data"`.
- **Helper dùng trong view**: `e($x)` escape · `url('jobs/show', ['id'=>3])` · `flash('success')` (đã hiển thị sẵn trong `main.php`) · `errors('email')` · `old('email')` · `auth()` · `auth_is('admin')` · `money($n)` · `salary_range($job)`.
- **Phân trang**: model trả `['data','total','page','per_page','pages']`, truyền `?page=`.
- **Lương** trong bảng `jobs` tính theo **triệu VNĐ** (đúng dữ liệu mẫu).

## Quy tắc nghiệp vụ đã cài (chỉnh trong `configs/env.php` hoặc model)
- Đăng ký ứng viên → `active`, gói Free. Đăng ký nhà tuyển dụng → `unverified` (chờ admin duyệt GPKD); chưa duyệt thì chỉ lưu nháp, không mở tin công khai được.
- Mật khẩu `pbkdf2_sha256$100000$salt$hash` (khớp dữ liệu mẫu). Tài khoản bị khoá bị đăng xuất ngay ở request kế tiếp.
- Gói Free tối đa `FREE_CV_LIMIT = 3` CV (**con số này do tôi giả định**, schema không quy định). Mẫu CV khoá theo `access_tier` (free / pro_vip / enterprise) dựa trên gói đang hiệu lực.
- Điểm ATS khi ứng tuyển = 70% kỹ năng bắt buộc + 30% kỹ năng ưu tiên khớp với CV (`Application::calcAtsScore`) — **chỗ để cắm mô hình AI thật**.
- Hoá đơn: `discount = (niêm yết − giá bán) + voucher`, `amount = giá bán − voucher`. Hoá đơn 0đ kích hoạt ngay; còn lại ở `processing` cho tới khi admin xác nhận (`admin/invoices/confirm`) hoặc bạn nối cổng thanh toán và gọi `Invoice::markSuccess()`.
- CV đã dùng để ứng tuyển, mẫu CV đang được dùng, gói/voucher đã có giao dịch, tin đã có ứng viên → **không xoá cứng** (chuyển trạng thái thay thế).
- Chuyển ứng viên sang "Tuyển Thành Công" tự cộng `hired_count`; mọi bước quan trọng đều gửi thông báo.

## Chưa làm / lưu ý
- **Views** (bảng bên dưới là danh sách cần dựng).
- **Câu trả lời câu hỏi sàng lọc** (`job_knockout_questions`) được kiểm tra bắt buộc nhưng **chưa lưu**, vì CSDL chưa có bảng chứa câu trả lời.
- Xuất PDF CV, cổng thanh toán thật, gửi email, đăng nhập Google/LinkedIn chưa có.
- Mã được kiểm tra tĩnh (cú pháp ngoặc, tên class/method, route) nhưng **chưa chạy thật với PHP + MySQL**; hãy thử từng route và báo lại nếu có lỗi.

## Danh sách view cần tạo (`views/<tên>.php`)
| View cần tạo (`views/…php`) | Route (`?action=`) | Quyền | Biến controller truyền vào |
|---|---|---|---|
| `admin/catalog/industries` | `admin/industries` | admin | `$industries` |
| `admin/catalog/skills` | `admin/skills` | admin | `$skills` |
| `admin/dashboard` | `admin/dashboard` | admin | `$stats` |
| `admin/invoices/index` | `admin/invoices` | admin | `$filters`, `$result`, `$methods` |
| `admin/invoices/show` | `admin/invoices/show` | admin | `$invoice` |
| `admin/jobs/index` | `admin/jobs` | admin | `$filters`, `$result` |
| `admin/plans/form` | `admin/plans/create` | admin | `$plan` |
| `admin/plans/form` | `admin/plans/edit` | admin | `$plan` |
| `admin/plans/index` | `admin/plans` | admin | `$plans` |
| `admin/templates/form` | `admin/templates/create` | admin | `$template`, `$industries`, `$industryIds` |
| `admin/templates/form` | `admin/templates/edit` | admin | `$template`, `$industries`, `$industryIds` |
| `admin/templates/index` | `admin/templates` | admin | `$filters`, `$templates` |
| `admin/users/index` | `admin/users` | admin | `$filters`, `$result`, `$roles` |
| `admin/users/show` | `admin/users/show` | admin | `$user` |
| `admin/vouchers/form` | `admin/vouchers/create` | admin | `$voucher` |
| `admin/vouchers/form` | `admin/vouchers/edit` | admin | `$voucher` |
| `admin/vouchers/index` | `admin/vouchers` | admin | `$vouchers` |
| `candidate/applications/apply` | `candidate/apply` | candidate | `$job`, `$cvs`, `$hasApplied` |
| `candidate/applications/index` | `candidate/applications` | candidate | `$applications`, `$interviews` |
| `candidate/cover-letters/form` | `candidate/cover-letters/create` | candidate | `$letter`, `$job` |
| `candidate/cover-letters/form` | `candidate/cover-letters/edit` | candidate | `$letter`, `$job` |
| `candidate/cover-letters/index` | `candidate/cover-letters` | candidate | `$letters` |
| `candidate/cvs/form` | `candidate/cvs/create` | candidate | `$cv`, `$templates`, `$allSkills`, `$cvSkillIds`, `$defaults`, `$tier` |
| `candidate/cvs/form` | `candidate/cvs/edit` | candidate | `$cv`, `$templates`, `$allSkills`, `$cvSkillIds`, `$defaults`, `$tier` |
| `candidate/cvs/index` | `candidate/cvs` | candidate | `$cvs`, `$tier`, `$limit`, `$canCreate` |
| `candidate/cvs/show` | `candidate/cvs/show` | candidate | `$cv` |
| `candidate/dashboard` | `candidate/dashboard` | candidate | `$stats`, `$cvs`, `$applications`, `$profile` |
| `candidate/profile/edit` | `candidate/profile` | candidate | `$profile`, `$allSkills`, `$mySkillIds` |
| `candidate/saved-jobs` | `candidate/saved-jobs` | candidate | `$jobs` |
| `client/auth/login` | `login` | công khai | — |
| `client/auth/register` | `register` | công khai | `$role` |
| `client/companies/index` | `companies` | công khai | `$companies` |
| `client/home` | `/` | công khai | `$latestJobs`, `$templates`, `$plans`, `$companies` |
| `client/jobs/index` | `jobs` | công khai | `$filters`, `$result`, `$skills` |
| `client/jobs/show` | `jobs/show` | công khai | `$job`, `$isSaved`, `$hasApplied`, `$canApply`, `$related` |
| `client/notifications/index` | `notifications` | auth | `$notifications` |
| `client/pricing/billing` | `billing` | candidate|recruiter | `$current`, `$subscriptions`, `$invoices` |
| `client/pricing/checkout` | `checkout` | candidate|recruiter | `$plan`, `$methods` |
| `client/pricing/index` | `pricing` | công khai | `$candidatePlans`, `$recruiterPlans`, `$enterprisePlans` |
| `client/pricing/invoice` | `billing/invoice` | candidate|recruiter | `$invoice` |
| `client/templates/index` | `templates` | công khai | `$filters`, `$templates`, `$industries`, `$userTier` |
| `recruiter/candidates/index` | `recruiter/candidates` | recruiter | `$filters`, `$result`, `$skills` |
| `recruiter/candidates/saved` | `recruiter/candidates/saved` | recruiter | `$candidates` |
| `recruiter/candidates/show` | `recruiter/candidates/show` | recruiter | `$profile`, `$contactShown`, `$isSaved` |
| `recruiter/dashboard` | `recruiter/dashboard` | recruiter | `$company`, `$stats`, `$subscription`, `$isVerified` |
| `recruiter/jobs/form` | `recruiter/jobs/create` | recruiter | `$job`, `$allSkills`, `$mustIds`, `$niceIds`, `$questions` |
| `recruiter/jobs/form` | `recruiter/jobs/edit` | recruiter | `$job`, `$allSkills`, `$mustIds`, `$niceIds`, `$questions` |
| `recruiter/jobs/index` | `recruiter/jobs` | recruiter | `$jobs`, `$status` |
| `recruiter/pipeline/board` | `recruiter/pipeline` | recruiter | `$job`, `$stages` |
| `recruiter/pipeline/show` | `recruiter/applications/show` | recruiter | `$app`, `$cv`, `$stages` |