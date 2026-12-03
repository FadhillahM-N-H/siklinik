<?php

return [
    'tanggal_acuan' => env('KLINIK_TANGGAL_ACUAN', '2026-11-13') === 'CURDATE'
        ? date('Y-m-d')
        : env('KLINIK_TANGGAL_ACUAN', '2026-11-13'),
];