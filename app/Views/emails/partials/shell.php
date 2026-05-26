<?php
$brandName = (string) site_setting('company_name', config('front.brand.name', 'MG Family Boats'));
$brandTagline = (string) config('front.brand.tagline', 'Location de bateaux électriques à Marie-Galante.');
$companyEmail = (string) site_setting('company_email', config('front.contact.email', 'contact@mgfamilysboats.fr'));
$companyPhone = (string) site_setting('company_phone', config('front.contact.phone', '+590 690 00 00 00'));
$companyWhatsapp = (string) site_setting('company_whatsapp', config('front.contact.whatsapp', $companyPhone));
$departurePort = (string) site_setting('departure_port', config('front.contact.address', 'Port de Saint-Louis, Marie-Galante'));
$sailingHours = str_replace(' - ', ' – ', (string) site_setting('business_hours', config('front.offer.full_day_hours', '09h30 - 16h00')));
$emailTitle = (string) ($emailTitle ?? $brandName);
$emailHeadline = (string) ($emailHeadline ?? $emailTitle);
$emailIntro = trim((string) ($emailIntro ?? ''));
$emailBodyHtml = (string) ($emailBodyHtml ?? '');
?>
<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <title><?= e($emailTitle); ?></title>
</head>
<body style="margin:0; padding:24px; background:#eef6fb; font-family:Arial, Helvetica, sans-serif; color:#163047;">
    <div style="max-width:680px; margin:0 auto; background:#ffffff; border-radius:18px; overflow:hidden; border:1px solid #d9e8f2;">
        <div style="padding:24px 28px; background:linear-gradient(135deg, #0d4265, #167aa9); color:#ffffff;">
            <div style="font-size:12px; letter-spacing:0.12em; text-transform:uppercase; opacity:0.82;"><?= e($brandName); ?></div>
            <h1 style="margin:12px 0 0; font-size:26px; line-height:1.25;"><?= e($emailHeadline); ?></h1>
            <?php if ($emailIntro !== ''): ?>
                <p style="margin:12px 0 0; line-height:1.7; font-size:15px;"><?= e($emailIntro); ?></p>
            <?php endif; ?>
        </div>

        <div style="padding:28px;">
            <?= $emailBodyHtml; ?>
        </div>

        <div style="padding:20px 28px; background:#f7fbfe; border-top:1px solid #dbeaf4; font-size:14px; color:#426076; line-height:1.7;">
            <p style="margin:0 0 8px;"><strong>MG FAMILY’S BOATS</strong> · <?= e($brandTagline); ?></p>
            <p style="margin:0 0 8px;">Départ : <?= e($departurePort); ?></p>
            <p style="margin:0 0 8px;">Contact : <?= e($companyEmail); ?> · <?= e($companyPhone); ?></p>
            <p style="margin:0 0 8px;">WhatsApp : <?= e($companyWhatsapp); ?></p>
            <p style="margin:0;">Horaires : <?= e($sailingHours); ?></p>
        </div>
    </div>
</body>
</html>
