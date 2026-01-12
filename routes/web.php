<?php

use Illuminate\Support\Facades\Route;

$samples = [
    1 => ['name' => 'Tigreal Fabron', 'email' => 'tfabron@uic.edu.ph', 'course' => 'BSIS', 'year' => '4'],
    2 => ['name' => 'Layla Callas', 'email' => 'lcallas@uic.edu.ph', 'course' => 'BSIT', 'year' => '1'],
    3 => ['name' => 'Gusion Mondragon', 'email' => 'gmondragon@uic.edu.ph', 'course' => 'BSCS', 'year' => '3'],
    4 => ['name' => 'Miya Solem', 'email' => 'msolem@uic.edu.ph', 'course' => 'BSIT', 'year' => '2'],
    5 => ['name' => 'Chou Armendariz', 'email' => 'carmendariz@uic.edu.ph', 'course' => 'BSIS', 'year' => '3'],
    6 => ['name' => 'Eudora De la Fuente', 'email' => 'edelafuente@uic.edu.ph', 'course' => 'BSCS', 'year' => '4'],
    7 => ['name' => 'Lancelot Baird', 'email' => 'lbaird@uic.edu.ph', 'course' => 'BSCS', 'year' => '3'],
    8 => ['name' => 'Angela Salcedo', 'email' => 'asalcedo@uic.edu.ph', 'course' => 'BSIT', 'year' => '2'],
    9 => ['name' => 'Zilong Labis', 'email' => 'zlabis@uic.edu.ph', 'course' => 'BSIS', 'year' => '4'],
    10 => ['name' => 'Odette Camajalan', 'email' => 'ocamajalan@uic.edu.ph', 'course' => 'BSCS', 'year' => '3'],
    11 => ['name' => 'Hayabusa Antipaso', 'email' => 'hantipaso@uic.edu.ph', 'course' => 'BSIT', 'year' => '4'],
    12 => ['name' => 'Nana Leorina', 'email' => 'nleorina@uic.edu.ph', 'course' => 'BSCS', 'year' => '1'],
];

Route::get('/', function () {
    return view('home');
})->name('home');

Route::get('/students', function () use ($samples) {
    return view('students.index', compact('samples'));
})->name('students.index');

Route::get('/students/create', function () {
    return view('students.create');
})->name('students.create');

Route::get('/students/{id}', function ($id) use ($samples) {
    // If ID isn't found, it shows 'Unknown'
    $student = $samples[$id] ?? ['name' => 'Unknown', 'email' => 'N/A', 'course' => 'N/A', 'year' => 'N/A'];
    return view('students.show', compact('student'));
});

Route::get('/students/{id}/edit', function ($id) use ($samples) {
    $student = $samples[$id] ?? ['name' => 'Unknown', 'email' => 'N/A', 'course' => 'N/A', 'year' => 'N/A'];
    return view('students.edit', compact('student'));
});