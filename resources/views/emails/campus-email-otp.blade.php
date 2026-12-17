<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Verifikasi Email Gradexia</title>
</head>

<body style="margin: 0; padding: 30px; background-color: #F8FAFA; font-family: Arial, sans-serif; color: #182B30;">

    <div style="max-width: 520px; margin: auto; padding: 30px; background-color: #FFFFFF; border-radius: 16px;">

        <h1 style="color: #087F83; margin-top: 0;">
            Gradexia.
        </h1>

        <h2>Verifikasi Email Kampus</h2>

        <p>
            Halo, terima kasih telah menggunakan Gradexia.
        </p>

        <p>
            Gunakan kode OTP berikut untuk memverifikasi email mahasiswa kamu:
        </p>

        <div style="margin: 25px 0; padding: 20px; text-align: center; background-color: #E8F8F6; border-radius: 12px;">
            <h1 style="margin: 0; letter-spacing: 10px; color: #087F83;">
                {{ $otp }}
            </h1>
        </div>

        <p>
            Kode ini berlaku selama <strong>5 menit</strong>.
        </p>

        <p style="color: #6B7D82; font-size: 13px;">
            Jangan bagikan kode ini kepada siapa pun. Jika kamu tidak merasa meminta kode verifikasi, abaikan email ini.
        </p>

        <hr style="border: none; border-top: 1px solid #E7ECEC; margin: 25px 0;">

        <p style="font-size: 12px; color: #6B7D82;">
            Email otomatis dari Gradexia. Mohon tidak membalas email ini.
        </p>

    </div>

</body>

</html>