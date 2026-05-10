<?php

use App\Models\User;

test('isKaryawan mengembalikan true jika role adalah karyawan', function () {

    $user = new User([
        'role' => 'karyawan'
    ]);

    expect($user->isKaryawan())->toBeTrue();

});

test('isKaryawan mengembalikan false jika role adalah manager', function () {

    $user = new User([
        'role' => 'manager'
    ]);

    expect($user->isKaryawan())->toBeFalse();

});

test('isKaryawan mengembalikan false jika role kosong', function () {

    $user = new User([
        'role' => ''
    ]);

    expect($user->isKaryawan())->toBeFalse();

});