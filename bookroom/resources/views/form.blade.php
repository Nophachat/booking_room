<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>สัญญาเช่าห้องพัก</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.1.2/dist/tailwind.min.css" rel="stylesheet">
    <style>
        /* ปรับปรุงสีสันและการแสดงผลของปุ่ม */
        .btn-primary {
            background-color: #38a169; /* สีเขียว */
        }
        .btn-primary:hover {
            background-color: #2f855a; /* สีเขียวเข้ม */
        }
        .btn-secondary {
            background-color: #fbbf24; /* สีเหลือง */
        }
        .btn-secondary:hover {
            background-color: #d97706; /* สีเหลืองเข้ม */
        }
    </style>
</head>
<body class="bg-gradient-to-r from-green-400 to-yellow-300">

    <div class="container mx-auto mt-12">
        <div class="bg-white p-8 rounded-2xl shadow-2xl max-w-4xl mx-auto">
            <h3 class="text-4xl font-semibold text-green-700 mb-6 text-center">
                สัญญาเช่าห้องพัก
            </h3>

            <form method="POST" action="{{ route('form') }}">
                @csrf
                <div class="space-y-6">

                    <!-- หมายเลขบัตรประชาชน -->
                    <div class="flex flex-col">
                        <label for="id_card" class="block text-gray-700 font-medium text-lg mb-2">หมายเลขบัตรประชาชน</label>
                        <input type="text" name="id_card" id="id_card" class="w-full p-4 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 text-lg" placeholder="กรุณากรอกหมายเลขบัตรประชาชน" value="{{ old('id_card') }}" required>
                    </div>


                    <!-- ชื่อ-นามสกุล -->
                    <div class="flex flex-col">
                        <label for="name" class="block text-gray-700 font-medium text-lg mb-2">ชื่อ-นามสกุล</label>
                        <input type="text" name="name" id="name" class="w-full p-4 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 text-lg" placeholder="กรุณากรอกชื่อ-นามสกุล" value="{{ old('name') }}" required>
                    </div>

                    <!-- อีเมล -->
                    <div class="flex flex-col">
                        <label for="email" class="block text-gray-700 font-medium text-lg mb-2">อีเมล</label>
                        <input type="email" name="email" id="email" class="w-full p-4 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 text-lg" placeholder="กรุณากรอกอีเมล" value="{{ old('email') }}" required>
                    </div>

                    <!-- เบอร์โทรศัพท์ -->
                    <div class="flex flex-col">
                        <label for="phone" class="block text-gray-700 font-medium text-lg mb-2">เบอร์โทรศัพท์</label>
                        <input type="text" name="phone" id="phone" class="w-full p-4 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 text-lg" placeholder="กรุณากรอกเบอร์โทรศัพท์" value="{{ old('phone') }}" required>
                    </div>

                    <!-- วันที่ต้องการเข้าพัก -->
                    <div class="flex flex-col">
                        <label for="check_in_date" class="block text-gray-700 font-medium text-lg mb-2">วันที่ต้องการเข้าพัก</label>
                        <input type="date" name="check_in_date" id="check_in_date" class="w-full p-4 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 text-lg" value="{{ old('check_in_date') }}" required>
                    </div>

                    <!-- ระยะเวลาเช่า -->
                    <div class="flex flex-col">
                        <label for="lease_duration" class="block text-gray-700 font-medium text-lg mb-2">ระยะเวลาเช่า</label>
                        <select name="lease_duration" id="lease_duration" class="w-full p-4 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 text-lg" required>
                            <option value="6_months">6 เดือน</option>
                            <option value="1_year">1 ปี</option>
                        </select>
                    </div>

                    <!-- ที่อยู่ -->
                    <div class="flex flex-col">
                        <label for="address" class="block text-gray-700 font-medium text-lg mb-2">ที่อยู่</label>
                        <input type="text" name="address" id="address" class="w-full p-4 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 text-lg" placeholder="กรุณากรอกที่อยู่" value="{{ old('address') }}" required>
                    </div>

                    <!-- ปุ่มยืนยันการจอง -->
                    <div class="flex justify-center">
                        <a href="{{ route('payment') }}" class="w-full bg-green-700 text-white text-lg font-bold p-4 rounded-md hover:bg-green-600 transition-colors mt-4 shadow-md transform hover:scale-105 btn-primary  flex items-center justify-center">
                            ไปจ่ายเบี้ยกันเถอะ
                        </a>
                        
                    </div>

                </div>
            </form>
        </div>
    </div>

</body>
</html>
