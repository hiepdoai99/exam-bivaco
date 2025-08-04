# Bài Test Laravel – BIVACO: Module Tính Thưởng "Đồng Chia 1%"

## 📌 Mô tả dự án

Đây là bài test đầu vào dành cho vị trí lập trình viên Laravel tại công ty **BIVACO**.  
Mục tiêu là xây dựng hệ thống tính thưởng "Đồng Chia 1%" theo quy tắc kinh doanh cụ thể dành cho các Nhà Phân Phối (NPP).

---

## ✅ Yêu cầu chức năng

### Điều kiện nhận thưởng tháng:

1. **Doanh số cá nhân ≥ 5 triệu VNĐ/tháng**, duy trì liên tục **3 tháng**.
2. Có **ít nhất 2 chi nhánh đạt chuẩn**:
   - Mỗi chi nhánh có doanh số ≥ 250 triệu VNĐ/tháng, cũng duy trì **3 tháng**.

> ❌ Nếu không đủ cả 2 điều kiện trên → không được thưởng.

> ❌ Nếu đã đạt danh hiệu nhưng **tháng kế tiếp doanh số < 5 triệu** → không được thưởng trong tháng đó.

> ❌ Nếu **5 tháng liên tiếp không đạt doanh số ≥ 5 triệu** → bị **mất danh hiệu**.

---

## 🧰 Công nghệ sử dụng

- Laravel 10.x
- PHP 8.1+
- MySQL
- TailwindCSS
- Laravel Blade
- Eloquent ORM

---

## ⚙️ Hướng dẫn cài đặt

composer install

npm install

npm run dev

cp .env.example .env

php artisan key:generate

php artisan migrate --seed

php artisan serve

✍️ Tác giả
Nguyễn Xuân Hiệp

Email: nnguyenxuanhiepk49@gmail.com

Ngày thực hiện: 04/08/2025