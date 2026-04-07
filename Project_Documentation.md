# Hướng dẫn Xây dựng Backend Quản lý Sinh viên & Khoá học
_(Chuẩn Kiến Trúc Enterprise / Advanced Service Pattern)_

Hệ thống được xây dựng bằng Laravel 12 với kiến trúc **Advanced Service Pattern**, chia tách Business Logic khỏi Controller, áp dụng đầy đủ các component chuẩn mực như Enums, Exceptions, Http Requests, Jobs, Listeners, Policies, Services, Traits và cấu hình phân tách OpenAPI.

## 1. Khởi tạo & Cấu hình API

Bật routing cho API bằng câu lệnh:
```bash
php artisan install:api
```

## 2. Thiết lập Swagger (l5-swagger)

Cài đặt package `darkaonline/l5-swagger` hỗ trợ thiết lập tài liệu API (được parse bằng PHP 8 Attributes mượt mà).

```bash
composer require darkaonline/l5-swagger
php artisan vendor:publish --provider="L5Swagger\L5SwaggerServiceProvider"
```

## 3. Giải thích Cấu trúc Files/Folders (Advanced Service Pattern)

Thay vì cấu trúc MVC cơ bản của Laravel (chỉ có Controllers và Models) dễ dẫn đến tình trạng "Fat Controller" (Controller chứa quá nhiều dòng code), dự án đã được áp dụng kiến trúc **Advanced Service Pattern**. Toàn bộ mã nguồn backend được đặt gọn trong thư mục `app/` với chức năng của từng luồng như sau:

### 📁 Thư mục `app/Console/`
**Tác dụng:** Nơi chứa các lệnh CLI tự chế. Bạn có thể gõ các câu lệnh trên terminal để thực thi một tác vụ nào đó do mình định nghĩa.
- **`Commands/EnrollmentReminderCommand.php`**: Lệnh nhắc nhở sinh viên đóng học phí hoặc đến hạn đăng ký. (Kích hoạt bằng Terminal hoặc lập lịch Cronjob).

### 📁 Thư mục `app/Enums/`
**Tác dụng:** Chứa các tập hợp hằng số cố định (Constants) của hệ thống giúp đảm bảo tính đồng nhất thay vì hard-code các chuỗi String.
- **`GradeEnum.php`**: Định nghĩa tập hợp cố định điểm đánh giá học lực của sinh viên (A, B, C, D, F).

### 📁 Thư mục `app/Exceptions/`
**Tác dụng:** Nơi quản lý và bắt các lỗi (Errors) do phía người dùng hoặc hệ thống sinh ra nhằm trả về JSON có định dạng chuẩn.
- **`ApiException.php`**: Lớp xử lý lỗi tuỳ chỉnh. Chỉ cần gọi `throw new ApiException("Lỗi báo...", 404)`, hệ thống sẽ tự trả về một JSON error HTTP chuẩn.

### 📁 Thư mục `app/Http/`
**Tác dụng:** Quản lý toàn bộ cổng giao tiếp HTTP nhận từ trình duyệt/Postman.
- **`Controllers/`**: Gateway của ứng dụng. Nhận request, gửi request cho Services xử lý trọn vẹn, và trả lại JSON. Trở thành *Thin Controllers* - cực kì ít code logic nghiệp vụ bên trong.
- **`Requests/`**: File trích lớp validation. Thay vì gọi validate ngay trong Controller, các form xác thực như độ dài chuỗi, định dạng email, v.v., đều nằm tách biệt tại `StudentStoreRequest.php`.

### 📁 Thư mục `app/Jobs/`
**Tác dụng:** Quản lý xử lý bất đồng bộ (Queue). Những tác vụ nặng nhọc, chạy mất thời gian sẽ được đưa vào đây để chạy ngầm (background).
- **`ProcessCourseMetricsJob.php`**: Mô phỏng việc máy chủ âm thầm tính toán thống kê số lượng điểm số hàng ngày.

### 📁 Thư mục `app/Listeners/` & `app/Events/`
**Tác dụng:** Mẫu thiết kế Observer/PubSub. Một hành động xảy ra sẽ bắn 1 "Event", và các "Listener" ở phương xa lúc này sẽ được khởi động để hứng Event và xử lý.
- **`Events/StudentEnrolledEvent.php`**: Tín hiệu "Một sinh viên vừa đăng ký khoá học".
- **`Listeners/SendWelcomeEmailListener.php`**: Hóng tín hiệu trên để thiết lập gửi email chào mừng/gửi SMS.

### 📁 Thư mục `app/Models/`
**Tác dụng:** Ràng buộc với các cấu trúc dòng (Rows) trong cơ sở dữ liệu.
- **`Student.php`, `Course.php`...**: Nơi thiết lập quan hệ DB Relations (One-to-Many).

### 📁 Thư mục `app/OpenApi/`
**Tác dụng:** Chứa các thành phần cấu hình tách rời cho tài liệu **Swagger**.
- **`Schemas/`**: Đại diện quy chuẩn của Body Request/Response. File giúp Controller ẩn đi nhiều nội dung ghi chú property kềnh càng.

### 📁 Thư mục `app/Policies/`
**Tác dụng:** Lớp kiểm duyệt phân quyền chi tiết xuống tận logic xử lí Database.
- **`StudentPolicy.php`**: Can thiệp chặn không cho xoá Sinh Viên nếu họ vẫn đang còn mã đăng ký khoá học (Tránh lỗi ngoại lệ).

### 📁 Thư mục `app/Rules/`
**Tác dụng:** Custom Validation Rule cực khó mà rule cơ bản của Laravel Validate không làm được.
- **`ValidCourseCreditsRule.php`**: Tính điểm tín chỉ và quy tắc > 1 <= 5 credits.

### 📁 Thư mục `app/Services/`
**Tác dụng:** Xương sống cốt lõi của **Service Pattern**. Toàn bộ logic (thay vì viết ở Controller) như chọc vào Models, Validate dữ liệu, gọi Event,... dồn hết vào đây.
- **`StudentService.php`,...**: Nơi chứa hàm tạo mới (`create`), xoá (`delete`), v.v.. Các Controller dùng chung một dịch vụ. Module hóa đến tối đa và dễ maintain.

### 📁 Thư mục `app/Traits/`
**Tác dụng:** Chứa các khối block Code "chèn ép" dùng để nhét thẳng vào Class khác bằng từ khoá `use` - dùng để tái sử dụng tối ưu (DRY).
- **`ApiResponseTrait.php`**: Chứa hàm xuất data ra chuẩn định dạng `{"status": "success", "data": ...}`.

### 📁 Các thư mục hệ thống cơ bản ngoài `app/`
Dự án Laravel được bao bọc bởi một loạt các thư mục nền tảng làm bộ khung vận hành:

- **`bootstrap/`**: Thư mục khởi động ứng dụng (app.php), cấu hình lại các luồng xử lý Exceptions hoặc Middleware lõi.
- **`config/`**: Nơi ghim mọi file thiết lập thông số (Database, Mail, L5-Swagger, Queue...).
- **`database/`**:
  - `migrations/`: Chứa các script tạo/xóa bảng CSDL.
  - `factories/`: Nơi sinh các đoạn dữ liệu giả (fake data blueprint) cho bài test.
  - `seeders/`: Chạy các file `Factory` hoặc ghim data cố định (ví dụ tài khoản admin mặc định) khi reset server.
  - `database.sqlite`: File cơ sở dữ liệu vật lý (nếu SQLite được bật).
- **`public/`**: Thư mục Root của Web Server chứa `index.php` để khởi chạy ứng dụng. Đồng thời là kho chứa các hình ảnh, CSS tĩnh, và file css/js được auto-build của l5-swagger.
- **`resources/`**: Thư mục chứa Frontend (Views, file Blade, css/js gốc). Tuy nhiên, vì app chúng ta dùng thuần chuẩn Backend API nên thư mục này gần như không dùng tới.
- **`routes/`**: Các file định tuyến đường dẫn Web URL tới Controllers. (Chúng ta chỉ code Backend nên code chính nằm ở `routes/api.php`).
- **`storage/`**: Nơi chứa logs (`storage/logs/laravel.log`), file upload từ người dùng, cache, và Swagger JSON files tự gen (`storage/api-docs/`). Đảm bảo cần cấp quyền ghi (write).
- **`tests/`**: Chứa môi trường kiểm thử tự động (Unit Test / Feature Test).
- **`vendor/`**: Nơi chứa mọi thư viện mã nguồn gốc PHP được tải về bởi Composer (Không nên đẩy lên Github).

### 📄 Các file cài đặt quan trọng nhất ở Root
- **`.env`**: Nơi cấu hình môi trường bảo mật (Database port, User, Password, App Key). Phải được bảo mật vô tình tắt public.
- **`composer.json`**: Danh sách/chìa khoá các thư viện PHP cần thiết (`l5-swagger`, `guzzle`, v.v...).
- **`artisan`**: Công cụ CLI trái tim của Laravel. Dùng để chạy `php artisan migrate`, `php artisan serve`, tạo model...

## 7. Thực thi Quan hệ Polymorphic (Morph)
**Tác dụng:** Cho phép 1 bảng (`images`) có thể thuộc về (belongs to) nhiều bảng khác nhau cùng lúc (như `students` hoặc `courses`) dễ dàng thay vì phải tạo dư thừa nhiều bảng ảnh.

**Cách làm:**
1. Tạo Migration và Model Image: `php artisan make:model Image -m`
2. Sửa Schema Migration Image: Thêm `$table->morphs('imageable');`
3. Cập nhật Model Image:
```php
public function imageable() {
    return $this->morphTo();
}
```
4. Cập nhật Student và Course model để đón quan hệ ảnh:
```php
public function images() {
    return $this->morphMany(Image::class, 'imageable');
}
```

## 8. Laravel Sanctum & Cấu Hình Môi Trường Stateful (Cookie SPA Auth)
**Tác dụng:** Cung cấp trải nghiệm Frontend (SPA như Vue, React) xác thực bảo mật trọn vẹn thông qua Session Cookie ngầm thay vì gửi Bearer Token hở ra ngoài Headers liên tục.

**Các bước đã thực hiện:**
1. Cấu hình file rễ `.env`: Thêm/sửa thư mục `SANCTUM_STATEFUL_DOMAINS=localhost,127.0.0.1` để cho phép nhận cookie chéo.
2. Thiết lập Middleware tại `bootstrap/app.php`: Can thiệp `->withMiddleware(function ($m) { $m->statefulApi(); })` để khởi động lại bộ đọc Cookie của API.
3. Tạo hệ thống `AuthController.php` và `AuthService.php` để viết Logic kiểm tra Account và nạp `.cookie` vào Browser khi login xong.
4. Bọc khóa các endpoint lại:
```php
Route::middleware('auth:sanctum')->group(function () {
    Route::apiResource('students', StudentController::class);
    // ...
});
```

**Cách TEST thông qua UI:**
- **Bước 1**: Đã có 1 user cấp phát sẵn: Email: `admin@example.com`, Pass: `password`.
- **Bước 2**: Có thể dùng `/api/login` với dữ liệu trên. Trình duyệt hoặc Postman sẽ tự lưu 1 cookie Sanctum chìm.
- **Bước 3**: Gọi Swagger request từ đây đều auto-auth.

*(Note: File JSON cấu trúc Swagger đã được generate chèn thêm khoá Lock (Sanctum/Bearer) ở góc API)*.

---
Các câu lệnh terminal dùng để sinh ra cấu trúc files ban đầu (sau đó tôi đã trực tiếp code phần lõi logic tùy chỉnh ở từng file):

```bash
# Tạo form validation Requests nhằm làm "mỏng" Controllers
php artisan make:request StudentStoreRequest
php artisan make:request StudentUpdateRequest
php artisan make:request CourseStoreRequest
php artisan make:request CourseUpdateRequest
php artisan make:request EnrollmentStoreRequest
php artisan make:request EnrollmentUpdateRequest

# Tạo mô phỏng Exception, Events, Jobs & Listeners
php artisan make:event StudentEnrolledEvent
php artisan make:listener SendWelcomeEmailListener --event=StudentEnrolledEvent
php artisan make:job ProcessCourseMetricsJob

# Tạo Console Command
php artisan make:command EnrollmentReminderCommand

# Tạo Policy 
php artisan make:policy StudentPolicy --model=Student
```

*(Lưu ý: Đối với việc khởi tạo `Services`, `OpenApi` và `Traits`, Laravel mặc định không cung cấp lệnh `make:service`, do đó tôi thực hiện tạo cấu trúc tay `mkdir` thư mục & code nội dung).*

## 4. Cấu hình Database & Chạy Migrations

Migration files được cung cấp tại `database/migrations` và Seeders thiết lập dữ liệu mặc định.

```bash
# Chạy tạo bảng và nạp 10 sinh viên, 5 khoá học mặc định
php artisan migrate:fresh --seed
```

## 5. Khởi tạo Documentation Swagger

Toàn bộ Attributes dạng `#[OA\Get]` đã được config tại Controllers. Riêng các Schemas phức tạp đã được tách hoàn toàn ra thư mục `app/OpenApi/Schemas/` để Controller cực kì gọn nhẹ.

Chạy lệnh để sinh file JSON documentation mới nhất:
```bash
php artisan l5-swagger:generate
```

## 6. Khởi chạy & Kiểm thử

Khởi chạy server nội bộ của Laravel:
```bash
php artisan serve
```

Kiểm tra API trên Swagger UI tại đường dẫn chuẩn:
**`http://127.0.0.1:8000/api/documentation`**
