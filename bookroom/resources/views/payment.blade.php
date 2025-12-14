<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ช่องทางการโอนเงิน</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <style>
        body {
            background-color: #e3f2fd;
        }
        .container {
            max-width: 500px;
            margin-top: 50px;
            padding: 20px;
            background: #ffffff;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
            text-align: center;
            border: 3px solid #4caf50;
        }
        h2 {
            color: #388e3c;
        }
        p {
            color: #2e7d32;
        }
        img {
            margin: 15px 0;
            border-radius: 10px;
            width: 250px;
            border: 2px solid #ffeb3b;
        }
        .btn-success {
            background-color: #4caf50;
            border: none;
        }
        .btn-success:hover {
            background-color: #388e3c;
        }
        .alert-success {
            background-color: #c8e6c9;
            color: #2e7d32;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2 class="mb-3">ช่องทางการโอนเงิน</h2>
        <p>สแกนคิวอาร์โค้ดเพื่อโอนเงิน</p>
        <img src="{{ asset('storage/slips/p.png') }}" alt="QR Code">
        <h3 class="mt-4">อัปโหลดสลิปการโอนเงิน</h3>

        <!-- ฟอร์มที่ใช้สำหรับอัปโหลดสลิป -->
<form action="{{ url('/payment') }}" method="POST" enctype="multipart/form-data" class="mt-3">
    @csrf
    <div class="mb-3">
        <input type="file" name="slip" class="form-control" required>
    </div>
    <button type="submit" class="btn btn-success w-100">ยืนยัน</button>
</form>

@if(session('success'))
    <script>
        alert("อีเหี้ย"); // แจ้งเตือน
    </script>
@endif
    </div>
</body>
</html>
