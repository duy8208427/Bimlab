# PHP Includes - Header và Footer

Hệ thống này cho phép bạn tách header và footer thành các file PHP riêng và include vào các trang, giúp dễ dàng cập nhật một lần và áp dụng cho tất cả các trang.

## Cấu trúc Files

- `config.php` - File cấu hình với các helper functions
- `header.php` - File chứa header navigation và logo
- `footer.php` - File chứa footer với thông tin liên hệ và links

## Cách sử dụng

### 1. Include Header

Thêm vào đầu phần `<body>` của mỗi trang:

```php
<?php include 'assets/includes/header.php'; ?>
```

Hoặc nếu bạn ở trong thư mục con (ví dụ: `about/`, `services/`):

```php
<?php include '../assets/includes/header.php'; ?>
```

### 2. Include Footer

Thêm vào cuối phần nội dung, trước các script:

```php
<?php include 'assets/includes/footer.php'; ?>
```

Hoặc nếu bạn ở trong thư mục con:

```php
<?php include '../assets/includes/footer.php'; ?>
```

### 3. Ví dụ hoàn chỉnh

```html
<!DOCTYPE html>
<html lang="en">
<head>
  <!-- CSS files -->
</head>
<body>

  <?php include 'assets/includes/header.php'; ?>

  <main id="main">
    <!-- Nội dung trang của bạn -->
  </main>

  <?php include 'assets/includes/footer.php'; ?>

  <!-- JavaScript files -->
</body>
</html>
```

## Cấu hình Apache

File `.htaccess` đã được tạo để cho phép PHP chạy trong các file `.html`. Đảm bảo Apache đã bật mod_rewrite và mod_php.

## Lợi ích

1. **Chỉnh sửa một lần**: Chỉ cần sửa header.php hoặc footer.php, tất cả các trang sẽ tự động cập nhật
2. **Đồng nhất**: Đảm bảo header và footer giống nhau trên tất cả các trang
3. **Dễ bảo trì**: Không cần sửa nhiều file khi có thay đổi
4. **Tự động điều chỉnh đường dẫn**: Script tự động tính toán base path dựa trên vị trí trang

## Lưu ý

- Đảm bảo server của bạn hỗ trợ PHP
- File `.htaccess` đã được cấu hình để xử lý PHP trong HTML files
- Các đường dẫn trong header.php và footer.php sẽ tự động điều chỉnh dựa trên vị trí trang
