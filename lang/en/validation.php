<?php

return [
    'custom' => [
        'no_hp' => [
            'regex' => 'Phone number must start with 08, 62, or +62, for example 081234567890.',
        ],
        'kode' => [
            'regex' => 'Room code uses the building letter, a hyphen, then a number. Example: A-204.',
        ],
        'jam_selesai' => [
            'after' => 'End time must be after the start time.',
        ],
        'nama_organisasi' => [
            'required_if' => 'Organization name is required for student organization borrowers.',
        ],
    ],

    'attributes' => [
        'name' => 'name',
        'nomor_induk' => 'ID number',
        'tipe_peminjam' => 'borrower type',
        'nama_organisasi' => 'organization name',
        'no_hp' => 'phone number',
        'tanggal' => 'date',
        'jam_mulai' => 'start time',
        'jam_selesai' => 'end time',
        'jumlah_peserta' => 'number of attendees',
        'keperluan' => 'purpose',
        'keterangan' => 'notes',
        'catatan_admin' => 'note',
        'kode' => 'code',
        'nama' => 'name',
        'gedung_id' => 'building',
        'lantai' => 'floor',
        'kapasitas' => 'capacity',
        'tipe' => 'room type',
        'deskripsi' => 'description',
        'foto' => 'photo',
        'fasilitas' => 'facilities',
        'jumlah_lantai' => 'number of floors',
        'ikon' => 'icon',
    ],
];
