<?php

return [
    'required' => ':Attribute wajib diisi.',
    'email'    => 'Format email tidak valid.',
    'unique'   => ':Attribute sudah terdaftar.',
    'confirmed'=> ':Attribute konfirmasi tidak cocok.',
    'min'      => [
        'string' => ':Attribute minimal :min karakter.',
    ],
    // agar "password" tampil rapi
    'attributes' => [
        'name' => 'Nama',
        'email' => 'Email',
        'password' => 'Kata sandi',
        'password_confirmation' => 'Konfirmasi kata sandi',
    ],
];
