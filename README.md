# MGST – Hệ thống quản lý sinh viên

[![CI/CD](https://github.com/cntest097123-hue/C-TH-web-qu-n-l-sv/actions/workflows/ci-cd.yml/badge.svg?branch=main)](https://github.com/cntest097123-hue/C-TH-web-qu-n-l-sv/actions/workflows/ci-cd.yml)

## 1. Giới thiệu
MGST là dự án xây dựng hệ thống quản lý sinh viên, hỗ trợ quản trị viên quản lý thông tin sinh viên và các hoạt động học tập. Sinh viên có thể đăng nhập để xem lịch học và kết quả học tập của mình.

## 2. Công nghệ sử dụng
- **Backend:** Laravel 13
- **Ngôn ngữ:** PHP
- **Cơ sở dữ liệu:** MySQL
- **Frontend:** HTML, CSS, JavaScript, Blade
- **Quản lý mã nguồn:** Git và GitHub

## 3. Chức năng dự kiến

### Quản trị viên
- Đăng nhập hệ thống.
- Quản lý sinh viên.
- Quản lý lớp học.
- Quản lý môn học.
- Quản lý lịch học.
- Quản lý điểm.
- Xem kết quả học tập.

### Sinh viên
- Đăng nhập hệ thống.
- Xem lịch học.
- Xem kết quả học tập cá nhân.

## 4. Cài đặt dự án
1. Clone repository về máy.
2. Cài đặt các thư viện PHP bằng `composer install`.
3. Sao chép `.env.example` thành `.env`.
4. Tạo khóa ứng dụng bằng `php artisan key:generate`.
5. Cấu hình kết nối MySQL trong `.env`.
6. Chạy migration sau khi cơ sở dữ liệu đã được chuẩn bị bằng `php artisan migrate`.
7. Khởi chạy dự án bằng `php artisan serve`.

## 5. Trạng thái dự án
Hiện tại dự án đã khởi tạo bộ khung Laravel. Các chức năng nghiệp vụ đang trong quá trình phát triển.

## 6. CI/CD

GitHub Actions workflow tại `.github/workflows/ci-cd.yml` chạy CI khi push lên `main` hoặc `dev`, khi tạo Pull Request vào hai nhánh này, hoặc khi chạy thủ công bằng `workflow_dispatch`. CI cài dependencies, build frontend, kiểm tra Laravel Pint, chạy test với SQLite in-memory và xác minh Docker image có thể build.

Job CD chỉ chạy sau khi CI thành công và chỉ khi có push vào `main`. Job này build và push image `${DOCKERHUB_USERNAME}/mgst` với tag `latest` và commit SHA; workflow không triển khai lên máy chủ.

Để bật CD, tạo repository `mgst` trên Docker Hub và thêm hai GitHub Actions Secrets trong repository:

- `DOCKERHUB_USERNAME`: Docker Hub username.
- `DOCKERHUB_TOKEN`: Docker Hub access token có quyền push image.

CI có thể chạy từ push hoặc Pull Request vào `main`/`dev`. Có thể khởi chạy thủ công trong GitHub Actions bằng workflow **CI/CD** và chọn **Run workflow** sau khi workflow đã có trên nhánh mặc định. CD không được kích hoạt bởi Pull Request hoặc `workflow_dispatch`.