<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');
    Route::get('/userdashboard', function () {
        return view('userdashboard');
    })->name('userdashboard');

    // ส่วนรีวิว
    Route::post('/review', function (Request $request) {
        $reviews = session('reviews', []);
        $reviews[] = [
            'comment' => $request->comment,
            'rating' => $request->rating,
            'created_at' => now(),
        ];
        session(['reviews' => $reviews]);
        return redirect()->route('review');
    })->name('review.store');

    ///// ลบรีวิว
    Route::delete('/review/delete/{index}', function($index) {
        $reviews = session()->get('reviews', []);
        
        // ตรวจสอบว่ารีวิวที่ต้องการลบมีอยู่ใน session หรือไม่
        if (isset($reviews[$index])) {
            unset($reviews[$index]); // ลบรีวิวที่ตำแหน่ง {index}
            session()->put('reviews', array_values($reviews)); // รีเซ็ตดัชนีใหม่
        }
        
        return redirect()->back(); // รีเฟรชหน้า
    });
});

Route::get('/form', function() {
    return view('form');
})->name('form');

Route::get('/room', function() {
    return view('room');
})->name('room');

Route::get('/payment', function() {
    return view('payment');
})->name('payment');

Route::get('/review', function () {
    return view('review');
})->name('review');



Route::post('/payment', function (Request $request) {
    // ตรวจสอบว่าอัปโหลดไฟล์สลิปหรือไม่
    if ($request->hasFile('slip')) {
        $file = $request->file('slip');
        $path = $file->store('slips'); // อัปโหลดไฟล์ไปยัง storage
        session(['file' => $path]); // เก็บไฟล์ใน session
    }

    // เก็บข้อความแจ้งเตือนใน session
    session(['success' => 'คุณได้จองห้องพักสำเร็จแล้ว!']);

    // Redirect ไปยังหน้า userdashboard หลังจากอัปโหลดสำเร็จ
    return redirect()->route('userdashboard');
})->name('payment');


