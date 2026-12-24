<?php

return [
    'required' => ':attribute alanı zorunludur.',
    'email' => ':attribute alanı geçerli bir e-posta adresi olmalıdır.',
    'unique' => 'Bu :attribute zaten kayıtlı.',
    'confirmed' => ':attribute ve tekrarı eşleşmiyor.',
    'min' => [
        'string' => ':attribute en az :min karakter olmalıdır.',
    ],
    'max' => [
        'string' => ':attribute en fazla :max karakter olabilir.',
    ],
    'integer' => ':attribute tam sayı olmalıdır.',
    'boolean' => ':attribute alanı geçersiz.',
    'numeric' => ':attribute sayı olmalıdır.',
    'regex' => ':attribute biçimi geçersiz.',
    'url' => ':attribute geçerli bir bağlantı olmalıdır.',
    'in' => 'Seçilen :attribute geçersiz.',
    'password' => [
        'mixed' => ':attribute büyük ve küçük harf içermelidir.',
        'numbers' => ':attribute en az bir rakam içermelidir.',
        'symbols' => ':attribute en az bir özel karakter içermelidir.',
        'uncompromised' => 'Bu :attribute daha önce güvenlik ihlallerinde kullanılmış. Lütfen farklı bir şifre seçin.',
    ],
    'attributes' => [
        'name' => 'ad soyad',
        'email' => 'e-posta',
        'password' => 'şifre',
        'password_confirmation' => 'şifre tekrarı',
        'current_password' => 'mevcut şifre',
        'security_max_attempts' => 'maksimum hatalı deneme',
        'security_lockout_time' => 'kilitlenme süresi',
        'security_password_min_length' => 'minimum şifre uzunluğu',
        'tracking_ga_id' => 'Google Analytics ID',
        'tracking_gtm_id' => 'Google Tag Manager ID',
        'tracking_pixel_id' => 'Meta Pixel ID',
        'tracking_gsc_code' => 'Search Console doğrulama kodu',
        'tracking_script_head' => 'head özel betiği',
        'tracking_script_body' => 'body özel betiği',
    ],
];
