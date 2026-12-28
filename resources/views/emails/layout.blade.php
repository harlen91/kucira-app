<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>@yield('title', 'Kucira')</title>
</head>
<body style="margin: 0; padding: 0; background-color: #FAF8F4; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif; color: #16211F; -webkit-font-smoothing: antialiased;">
    <!-- Outer wrapper -->
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="background-color: #FAF8F4; padding: 32px 16px;">
        <tr>
            <td align="center">
                <!-- Preheader (hidden in visible body, visible in inbox preview) -->
                <div style="display: none; max-height: 0; overflow: hidden; opacity: 0; color: transparent; font-size: 1px; line-height: 1px;">
                    @yield('preheader', 'Pemberitahuan resmi dari Kucira — Platform Manajemen & Kasir Laundry Cloud.')
                </div>

                <!-- Main card -->
                <table role="presentation" width="600" cellpadding="0" cellspacing="0" border="0" style="width: 100%; max-width: 600px; background-color: #ffffff; border: 1px solid #e2e8f0; border-radius: 12px; overflow: hidden; box-shadow: 0 4px 16px rgba(15, 23, 42, 0.06);">
                    <!-- Header -->
                    <tr>
                        <td align="center" style="background-color: #0F5257; background-image: linear-gradient(135deg, #0F5257 0%, #0A3B3F 100%); padding: 32px 28px;">
                            <div style="font-size: 28px; font-weight: 800; letter-spacing: -0.5px; color: #FAF8F4; line-height: 1.1;">
                                Kuci<span style="color: #BFE0DC;">ra</span>
                            </div>
                            <div style="margin-top: 6px; font-size: 13px; font-weight: 500; color: #D5E6E4; letter-spacing: 0.2px;">
                                Platform Manajemen &amp; Kasir Laundry Cloud
                            </div>
                        </td>
                    </tr>

                    <!-- Content -->
                    <tr>
                        <td style="padding: 36px 32px 28px 32px; color: #334155; font-size: 15px; line-height: 1.65;">
                            @yield('content')
                        </td>
                    </tr>

                    <!-- Divider -->
                    <tr>
                        <td style="padding: 0 32px;">
                            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0">
                                <tr>
                                    <td style="border-top: 1px solid #e2e8f0; font-size: 1px; line-height: 1px;">&nbsp;</td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                    <!-- Footer -->
                    <tr>
                        <td style="background-color: #f8fafc; padding: 24px 32px; text-align: center; color: #64748b; font-size: 12px; line-height: 1.6;">
                            <p style="margin: 0 0 8px 0; font-weight: 600; color: #475569;">
                                Butuh bantuan? Tim kami siap membantu Anda.
                            </p>
                            <p style="margin: 0 0 12px 0;">
                                WhatsApp Support:
                                <a href="https://wa.me/6285261722232" style="color: #0F5257; text-decoration: none; font-weight: 600;">085261722232</a>
                                &nbsp;&bull;&nbsp;
                                Email:
                                <a href="mailto:kucira@edukasikodenusantara.biz.id" style="color: #0F5257; text-decoration: none;">kucira@edukasikodenusantara.biz.id</a>
                            </p>
                            <p style="margin: 0; color: #94a3b8; font-size: 11px;">
                                Email ini dikirim secara otomatis oleh sistem Kucira. Mohon tidak membalas langsung ke email ini.<br>
                                &copy; {{ date('Y') }} Kucira &mdash; Edukasi Kode Nusantara. Hak Cipta Dilindungi.
                            </p>
                        </td>
                    </tr>
                </table>
                <!-- /Main card -->
            </td>
        </tr>
    </table>
</body>
</html>
