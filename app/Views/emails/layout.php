<!doctype html>
<html lang="en">
<head><meta charset="utf-8"><title><?= esc($subject ?? '') ?></title></head>
<body style="margin:0;background:#f8fafc;font-family:Arial,Helvetica,sans-serif;color:#1e293b;">
<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="padding:24px 12px;">
    <tr><td align="center">
        <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="max-width:560px;background:#ffffff;border:1px solid #e2e8f0;border-radius:12px;">
            <tr><td style="padding:20px 24px;border-bottom:1px solid #e2e8f0;font-weight:bold;color:#1f4391;">Northbridge Alumni Office</td></tr>
            <tr><td style="padding:24px;font-size:15px;line-height:1.6;"><?= $this->renderSection('body') ?></td></tr>
            <tr><td style="padding:16px 24px;border-top:1px solid #e2e8f0;font-size:12px;color:#94a3b8;">Northbridge State University (demo project, fictional institution).</td></tr>
        </table>
    </td></tr>
</table>
</body>
</html>
