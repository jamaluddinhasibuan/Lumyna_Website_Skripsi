<?php

return [
    'required' => ':Attribute wajib diisi.',
    'email' => ':Attribute harus berupa alamat email yang valid.',
    'exists' => ':Attribute yang dipilih tidak valid.',
    'integer' => ':Attribute harus berupa angka bulat.',
    'numeric' => ':Attribute harus berupa angka.',
    'boolean' => ':Attribute harus bernilai benar atau salah.',
    'date' => ':Attribute bukan tanggal yang valid.',
    'before_or_equal' => ':Attribute harus tanggal sebelum atau sama dengan :date.',
    'distinct' => ':Attribute memiliki nilai duplikat.',
    'in' => ':Attribute yang dipilih tidak valid.',
    'unique' => ':Attribute sudah digunakan.',
    'array' => ':Attribute harus berupa daftar.',
    'string' => ':Attribute harus berupa teks.',
    'min' => [
        'numeric' => ':Attribute minimal :min.',
        'string' => ':Attribute minimal :min karakter.',
        'array' => ':Attribute minimal berisi :min item.',
    ],
    'max' => [
        'numeric' => ':Attribute maksimal :max.',
        'string' => ':Attribute maksimal :max karakter.',
        'array' => ':Attribute maksimal berisi :max item.',
    ],
    'attributes' => [
        'nama' => 'nama',
        'satuan' => 'satuan',
        'keterangan' => 'keterangan',
        'perangkat' => 'perangkat',
    ],
];
