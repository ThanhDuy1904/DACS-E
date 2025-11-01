# DACS-E (Demo Store)

Repository này chứa một project PHP (MVC) mẫu phục vụ cho cửa hàng, kèm các script hỗ trợ phát triển.

## Nội dung chính
- `buoi2/` - ứng dụng chính (controllers, models, views, scripts...)
- `app/scripts/seed_demo_data.php` - script CLI để tạo dữ liệu demo (người dùng, đơn hàng, review)
- `app/scripts/reset_db.php` - script CLI để reset (truncate) các bảng chính và tạo lại admin mặc định
- `app/scripts/seed_orders.php` - script cũ để tạo 2 đơn mẫu cho một user

## Cách chạy (Windows, PowerShell)
1. Đảm bảo PHP có trong PATH (ví dụ: mở Laragon hoặc đã cài PHP và thêm vào PATH)
2. Reset DB (tùy chọn):

```powershell
php app/scripts/reset_db.php
```

3. Seed dữ liệu demo:

```powershell
php app/scripts/seed_demo_data.php
```

4. Đăng nhập bằng tài khoản test:
- `customer1 / Customer@123` (role: customer)
- `customer2 / Customer@123` (role: customer)
- `staff1 / Staff@123` (role: staff)

## Ghi chú
- Nếu bạn dùng GitHub Desktop: mở folder tại `C:\Users\Administrator\Documents\GitHub\DACS-E` rồi commit và push.
- Nếu dùng git CLI, cấu hình user/email trước khi commit.

---
Cần tôi trợ giúp tiếp phần nào (ví dụ hướng dẫn chi tiết GitHub Desktop, hoặc tạo `.gitignore`)?
