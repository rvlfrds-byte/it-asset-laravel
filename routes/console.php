<?php

use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function (): void {
    $this->comment('IT Asset Hub — kelola aset, warranty, dan subscription.');
})->purpose('Tampilkan pesan aplikasi');
