<!DOCTYPE html> 
<html lang="th">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>ระบบจองห้องพัก</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head> 
    <style>
        body {
            background-image: url('https://upload.wikimedia.org/wikipedia/commons/1/14/%E0%B8%AA%E0%B8%B5%E0%B9%80%E0%B8%82%E0%B8%B5%E0%B8%A2%E0%B8%A7%E0%B9%80%E0%B8%AB%E0%B8%A5%E0%B8%B7%E0%B8%AD%E0%B8%87.jpg'); /* ใส่ URL ของภาพพื้นหลังที่ต้องการ */
            background-size: cover; /* ทำให้ภาพครอบคลุมพื้นที่ทั้งหมด */
            background-position: center; /* จัดตำแหน่งภาพให้ตรงกลาง */
            background-attachment: fixed; /* ทำให้ภาพพื้นหลังไม่เลื่อนเมื่อเลื่อนหน้าจอ */
        }
    </style>
</head>
<body class="bg-gray-100">

    <!-- Navbar -->
    <nav class="bg-green-700 shadow-lg fixed w-full z-10 top-0">
        <div class="max-w-7xl mx-auto px-4">
            <div class="flex justify-between items-center py-4">
                <!-- Logo หรือชื่อเว็บไซต์ -->
                <div class="text-white font-bold text-3xl">
                    Bitch Hotel
                </div>

                <!-- เมนูหลัก -->
                <div class="space-x-6 hidden md:flex">
                    <a href="#home" class=" text-xl text-white hover:text-green-300 transition duration-300">หน้าหลัก</a>
                    <a href="#rooms" class="text-xl text-white hover:text-green-300 transition duration-300">ห้องพัก</a>
                    <a href="#map" class="text-xl text-white hover:text-green-300 transition duration-300">แผนที่</a>
                    <a href="#review" class="text-xl text-white hover:text-green-300 transition duration-300">รีวิว</a>
                </div>

                <!-- ปุ่ม Login, Register หรือ Logout -->
                <div class="flex items-center space-x-4">
                    @if (Auth::check())
                        <span class="text-white">อย่าโง่, <strong>{{ Auth::user()->name }}</strong></span>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-lg transition">
                                Logout
                            </button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="bg-yellow-500 hover:bg-blue-600 text-green px-4 py-2 rounded-lg transition">Login</a>
                        <a href="{{ route('register') }}" class="bg-yellow-500 hover:bg-gray-600 text-green px-4 py-2 rounded-lg transition">Register</a>
                    @endif
                </div>
            </div>
        </div>
    </nav>


<!-- Header Section -->
<header  id="home" class="bg-gradient-to-r from-yellow-300 to-green-500 py-30 text-white text-center shadow-lg mt-16"><br><br>
    <div class="max-w-10xl mx-auto">
        <h1 class="text-10xl md:text-3xl font-extrabold drop-shadow-xl font-Sarabun">
            ระบบจองห้องพักออนไลน์ ที่ให้บริการห้องพักที่สะอาด ปลอดภัย และราคาไม่แพง
        </h1>
        <p class="mt-4 text-xl md:text-3xl text-white font-Sarabun">
            กรุณาเลือกห้องพักที่ต้องการจอง หรือดูแผนที่เพื่อเข้าถึงที่พักของเรา
        </p>
    </div><br><br>
</header>




    <!-- Section: เลือกห้องพัก -->
    <section id="rooms" class="p-8 mx-10">
        
        <div class="flex justify-center gap-8 flex-wrap">
            <!-- ห้องแอร์ -->
            <div class="bg-white p-6 rounded-2xl shadow-xl hover:shadow-2xl transition-transform duration-300 transform hover:scale-105 flex-1 max-w-xs w-full mb-6 flex flex-col">
                <img src="https://img.kapook.com/u/2016/kantana/10health/a1.jpg" alt="ห้องแอร์" class="w-full h-56 object-cover rounded-md mb-4">
                <h3 class="text-2xl font-semibold text-gray-800">ห้องแอร์</h3>
                <p class="text-lg text-gray-600 mt-2 flex-grow">
                    ค่าเช่า 3,200.00 บาท/เดือน<br>
                    ขนาด 30 ตร.ม. พร้อมเครื่องปรับอากาศ<br><br>
                    <span class="text-green-600 font-semibold">สิ่งอำนวยความสะดวก:</span>
                    <ul class="list-disc pl-5">
                        <li>พัดลม, เครื่องทำน้ำอุ่น</li>
                        <li>เฟอร์นิเจอร์</li>
                        <li> เคเบิลทีวี</li>
                        <li>WIFI ฟรี</li>
                        <li>ที่จอดรถ</li>
                    </ul>
                </p><br><br>
                <a href="{{ route('room') }}" class="w-full bg-green-700 text-white text-lg font-bold p-4 rounded-md mt-auto hover:bg-green-600 transition-colors mt-4 flex items-center justify-center">จองห้องนี้</a>
            </div>

            <!-- ห้องพัดลม -->
            <div class="bg-white p-6 rounded-2xl shadow-xl hover:shadow-2xl transition-transform duration-300 transform hover:scale-105 flex-1 max-w-xs w-full mb-6 flex flex-col">
                <img src="https://www.top10.in.th/wp-content/uploads/2021/08/%E0%B8%9E%E0%B8%B1%E0%B8%94%E0%B8%A5%E0%B8%A1%E0%B8%95%E0%B8%B4%E0%B8%94%E0%B8%9C%E0%B8%99%E0%B8%B1%E0%B8%87-%E0%B8%A2%E0%B8%B5%E0%B9%88%E0%B8%AB%E0%B9%89%E0%B8%AD%E0%B9%84%E0%B8%AB%E0%B8%99%E0%B8%94%E0%B8%B5.jpg" alt="ห้องพัดลม" class="w-full h-56 object-cover rounded-md mb-4">
                <h3 class="text-2xl font-semibold text-gray-800">ห้องพัดลม</h3>
                <p class="text-lg text-gray-600 mt-2 flex-grow">
                    ค่าเช่า 2,500.00 บาท/เดือน<br>
                    ขนาด 30 ตร.ม. พร้อมพัดลม<br><br><br>
                    <span class="text-green-600 font-semibold">สิ่งอำนวยความสะดวก:</span>
                    <ul class="list-disc pl-5">
                        <li>พัดลม, เครื่องทำน้ำอุ่น</li>
                        <li>เฟอร์นิเจอร์</li>
                        <li> เคเบิลทีวี</li>
                        <li>WIFI ฟรี</li>
                        <li>ที่จอดรถ</li>
                    </ul>
                </p><br><br>
                <a href="{{ route('room') }}" class="w-full bg-green-700 text-white text-lg font-bold p-4 rounded-md mt-auto hover:bg-green-600 transition-colors mt-4 flex items-center justify-center">จองห้องนี้</a>
            </div>
        </div>
    </section>

    <!-- ส่วนของแผนที่ -->
<section id="map" class="p-8 mx-10 bg-green-700 mt-12 rounded-xl shadow-lg">
    <h2 class="text-3xl font-semibold text-white mb-6">แผนที่</h2>
    <div class="overflow-hidden rounded-md">
        <iframe 
            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d12870.727357184724!2d102.82595722654129!3d16.450701190570065!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x31228baf56e71e91%3A0xae088d626f833af1!2z4Lir4Lit4Lie4Lix4LiB4LmA4Lin4Li14Lii4LiH4LiX4Lit4LiH4LmA4Lie4Lil4Liq!5e0!3m2!1sth!2sth!4v1735555543394!5m2!1sth!2sth" 
            width="100%" 
            height="500" 
            style="border:0;" 
            allowfullscreen="" 
            loading="lazy" 
            referrerpolicy="no-referrer-when-downgrade">
        </iframe>
    </div>
</section>

<!-- รีวิว -->
<section id="review" class="p-8 mx-10 bg-green-700 mt-12 rounded-xl shadow-lg">
    @include('review')
</section>





    <!-- Footer -->
    <footer class="bg-green-700 text-white text-center p-4 mt-12 shadow-lg">
        ติดต่อเรา: TELL: 08 88 888 | LINE: 15784957
    </footer>

</body>
</html>
