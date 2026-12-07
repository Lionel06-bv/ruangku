<?php

return [
    'status' => [
        'menunggu' => 'Pending',
        'disetujui' => 'Approved',
        'ditolak' => 'Rejected',
        'dibatalkan' => 'Cancelled',
        'selesai' => 'Completed',
        'kedaluwarsa' => 'Expired',
        'tersedia' => 'Available',
        'terpakai' => 'In use',
        'semua' => 'All',
    ],

    'tipe_ruangan' => [
        'kelas' => 'Classroom',
        'lab' => 'Laboratory',
        'rapat' => 'Meeting room',
        'aula' => 'Hall',
        'studio' => 'Studio',
    ],

    'tipe_peminjam' => [
        'mahasiswa' => 'Student',
        'organisasi' => 'Student organization',
        'dosen' => 'Lecturer',
        'aslab' => 'Lab assistant',
        'lainnya' => 'Not set',
    ],

    'durasi' => [
        'jam' => '{1} :n hour|[2,*] :n hours',
        'menit' => '{0} :n minutes|{1} :n minute|[2,*] :n minutes',
    ],

    'hari_singkat' => [1 => 'Mon', 2 => 'Tue', 3 => 'Wed', 4 => 'Thu', 5 => 'Fri', 6 => 'Sat', 7 => 'Sun'],
];
