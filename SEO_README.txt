CVSMART SEO + FAVICON
=====================

Đã cập nhật:
- views/main.php: bộ thẻ SEO dùng chung cho toàn website.
- assets/images/favicon.svg: favicon SVG.
- assets/images/favicon-16x16.png, favicon-32x32.png: favicon PNG.
- assets/images/apple-touch-icon.png: biểu tượng iOS.
- assets/site.webmanifest: cấu hình biểu tượng PWA.
- assets/images/og-cover.png: ảnh mặc định khi chia sẻ link (1200 x 630).

SEO trong views/main.php:
- Title và description tự thay đổi theo action.
- Canonical URL cho trang chủ, danh sách việc làm, chi tiết việc làm và trang xem trước mẫu CV.
- Robots: trang công khai được index; trang đăng nhập/đăng ký và khu vực tài khoản mặc định noindex.
- Open Graph + Twitter Card dùng ảnh og-cover.png mặc định.
- JSON-LD WebSite cho trang chủ.
- Có thể ghi đè metadata từ Controller bằng các biến:
  $metaTitle, $metaDescription, $metaKeywords, $metaImage, $metaRobots, $canonicalUrl.

Lưu ý khi đưa website lên hosting:
1. Kiểm tra BASE_URL trong configs/env.php nhận đúng domain HTTPS.
2. Thay ảnh assets/images/og-cover.png bằng ảnh thương hiệu chính thức nếu có.
3. Khi có domain chính thức, cấu hình Google Search Console và gửi sitemap.xml.
4. Kiểm tra robots.txt, sitemap.xml và dữ liệu structured data trước khi triển khai SEO.
5. Meta keywords được giữ để tham khảo/tương thích; Google Search không dùng thẻ này làm yếu tố xếp hạng.
