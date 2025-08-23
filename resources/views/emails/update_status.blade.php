<!doctype html>
<html lang="vi">
<head>
<meta charset="utf-8" />
<meta name="viewport" content="width=device-width" />
<title>Cập nhật trạng thái</title>
</head>
<body style="margin:0;padding:0;background-color:#f3f6ff;font-family: -apple-system,BlinkMacSystemFont,'Segoe UI', Roboto, 'Helvetica Neue', Arial, 'Noto Sans', 'Liberation Sans', sans-serif;">
  <table role="presentation" cellpadding="0" cellspacing="0" width="100%" style="background-color:#f3f6ff;padding:40px 0;">
    <tr>
      <td align="center">
        <table role="presentation" cellpadding="0" cellspacing="0" width="600" style="background:#fff;border-radius:12px;overflow:hidden;box-shadow:0 6px 24px rgba(20,30,100,0.08);">
          <!-- Header -->
          <tr>
            <td style="background: linear-gradient(90deg,#6c5ce7,#0984e3); padding:22px 28px; text-align:center; color:#ffffff;">
              <div style="font-size:28px;font-weight:700; letter-spacing:0.2px;">✨ Thông báo từ timngay.vn ✨</div>
              <div style="margin-top:6px; font-size:14px; opacity:0.95;">Cập nhật trạng thái tài khoản của bạn</div>
            </td>
          </tr>

          <!-- Body -->
          <tr>
            <td style="padding:28px;">
              <p style="margin:0 0 12px 0; font-size:16px; color:#1f2937;">
                Xin chào <strong>{{ $user->fullname ?? $user->name ?? 'Bạn' }}</strong>,
              </p>

              <p style="margin:0 0 18px 0; color:#4b5563; font-size:15px; line-height:1.5;">
                Trạng thái tài khoản của bạn đã được cập nhật thành:
                <span style="display:inline-block;padding:6px 10px;background:#eef2ff;color:#2b6cb0;font-weight:600;border-radius:8px;margin-left:8px;">
                  {{ ucfirst($newStatus) }}
                </span>
              </p>

              <!-- Approved -->
              @if(trim(strtolower($newStatus)) == 'đã duyệt' || trim(strtolower($newStatus)) == 'daduyet' || trim(strtolower($newStatus)) == 'active')
                <div style="background: linear-gradient(90deg,#e6fffa,#f0fff4); border:1px solid #d1fae5; padding:18px; border-radius:10px; margin-bottom:18px;">
                  <h3 style="margin:0 0 8px 0; color:#065f46;">🎉 Chúc mừng! Tài khoản của bạn đã được phê duyệt</h3>
                  <p style="margin:0;color:#064e3b;">
                    Bạn có thể <strong>đăng nhập</strong> và bắt đầu sử dụng dịch vụ ngay bây giờ.
                  </p>

                  <div style="text-align:center;margin-top:14px;">
                    <a href="{{ $loginUrl ?? url('/') }}" target="_blank"
                      style="display:inline-block;padding:12px 20px;border-radius:10px;background:#10b981;color:#fff;font-weight:700;text-decoration:none;box-shadow:0 6px 18px rgba(16,185,129,0.18);">
                      🔐 Đăng nhập ngay
                    </a>
                  </div>
                </div>
              @else
                <!-- Locked -->
                @if(trim(strtolower($newStatus)) == 'khóa' || trim(strtolower($newStatus)) == 'khoa')
                  <div style="background:#fff4f4;border:1px solid #fed7d7;padding:14px;border-radius:10px;margin-bottom:16px;">
                    <h4 style="margin:0 0 6px 0;color:#7f1d1d;">⚠️ Tài khoản bị khóa</h4>
                    <p style="margin:0;color:#6b1111;">Tài khoản của bạn hiện đang bị <strong>khóa</strong>. Nếu bạn cho rằng đây là nhầm lẫn, vui lòng liên hệ bộ phận hỗ trợ.</p>
                  </div>
                @else
                  <div style="background:#fffbea;border:1px solid #fef3c7;padding:14px;border-radius:10px;margin-bottom:16px;">
                    <h4 style="margin:0 0 6px 0;color:#92400e;">ℹ️ Trạng thái: {{ ucfirst($newStatus) }}</h4>
                    <p style="margin:0;color:#7c2d12;">Nếu bạn cần hỗ trợ thêm, vui lòng trả lời email này hoặc liên hệ qua trang hỗ trợ.</p>
                  </div>
                @endif
              @endif

              <!-- Footer note -->
              <p style="margin:0 0 8px 0;color:#6b7280;font-size:13px;">
                Nếu bạn không có yêu cầu thay đổi trạng thái này, vui lòng liên hệ với chúng tôi ngay lập tức.
              </p>

              <div style="margin-top:18px;padding-top:12px;border-top:1px solid #eef2ff;">
                <p style="margin:0;font-size:13px;color:#9ca3af;">
                  Trân trọng,<br>
                  <strong>timngay.vn</strong> — Đội ngũ hỗ trợ
                </p>
              </div>

              <!-- Support Contact -->
              <div style="margin-top:20px;padding:14px;background:#f9fafb;border-radius:10px;border:1px solid #e5e7eb;">
                <p style="margin:0 0 8px 0;font-weight:600;color:#111827;">📞 Thông tin hỗ trợ:</p>
                <ul style="list-style:none;padding-left:0;margin:0;color:#374151;font-size:14px;line-height:1.6;">
                  <li>📧 Email: <a href="mailto:hotro@timngay.vn" style="color:#2563eb;text-decoration:none;">hotro@timngay.vn</a></li>
                  <li>🌐 Fanpage: <a href="https://facebook.com/timngay.vn" target="_blank" style="color:#2563eb;text-decoration:none;">facebook.com/timngay.vn</a></li>
                  <li>💬 Zalo: <a href="https://zalo.me/0123456789" target="_blank" style="color:#2563eb;text-decoration:none;">zalo.me/0123456789</a></li>
                </ul>
              </div>

            </td>
          </tr>

          <!-- Footer bar -->
          <tr>
            <td style="background:#f8fafc;padding:14px 24px;text-align:center;color:#9aa4b2;font-size:12px;">
              © 2025 timngay.vn. Mọi quyền được bảo lưu.
            </td>
          </tr>
        </table>
      </td>
    </tr>
  </table>
</body>
</html>
