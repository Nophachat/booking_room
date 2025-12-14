<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>จองห้องพัก</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        /* เพิ่มความสวยงามให้กับข้อความ */
        .title {
            font-size: 2.5rem;
            font-weight: 700;
            color: #2D3748; /* สีเทาเข้ม */
            text-shadow: 1px 1px 4px rgba(0, 0, 0, 0.1);
        }

        .floor-title {
            font-size: 1.75rem;
            font-weight: 600;
            color: #2D3748;
            margin-bottom: 1rem;
        }

        .room {
            font-size: 1.25rem;
            font-weight: 500;
            color: #2D3748;
            padding: 1.5rem;
            border-radius: 0.75rem;
            transition: all 0.3s ease;
        }

        .modal-text {
            font-size: 1.5rem;
            font-weight: 600;
            color: #2D3748;
        }

        .button-text {
            font-size: 1rem;
            font-weight: 500;
        }

        .button {
            font-size: 1.125rem;
            font-weight: 600;
            padding: 0.75rem 2rem;
        }

        /* เพิ่มความสวยงามให้กับปุ่ม */
        .btn-hover {
            transition: transform 0.2s ease-in-out;
        }

        .btn-hover:hover {
            transform: scale(1.05);
        }
    </style>
</head>
<body class="bg-gray-50 flex justify-center items-center min-h-screen">
    <div class="bg-white p-2 rounded-lg shadow-lg w-full max-w-7xl">
        <h2 class="title text-center mb-2">เลือกห้องพัก</h2>
        <div id="room-container" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-2 gap-8 justify-center">
            <!-- ห้องพักจะแสดงที่นี่ -->
        </div>
    </div>

    <!-- Modal ยืนยันการจอง -->
    <div id="modal" class="fixed inset-0 bg-black bg-opacity-50 flex justify-center items-center hidden">
        <div class="bg-white p-8 rounded-lg shadow-lg text-center w-full max-w-md">
            <p id="modal-text" class="modal-text mb-6"></p>
            <div class="flex justify-center gap-6">
                <a href="{{ route('form') }}" class="bg-green-500 hover:bg-green-600 text-white px-8 py-3 rounded-lg transition button btn-hover">
                    <span class="button-text">ยืนยัน</span>
                </a>
                
                <button onclick="closeModal()" class="bg-gray-500 hover:bg-gray-600 text-white px-8 py-3 rounded-lg transition button btn-hover">
                    <span class="button-text">ยกเลิก</span>
                </button>
            </div>
        </div>
    </div>

    <script>
        const roomContainer = document.getElementById("room-container");
        let selectedRoom = null;
        let rooms = [];
        
        for (let i = 0; i < 4; i++) {
            let floor = [];
            for (let j = 1; j <= 6; j++) {
                let roomNum = 811 + i * 10 + (j - 1);
                floor.push({ number: roomNum, available: true });
            }
            rooms.push(floor);
        }

        function renderRooms() {
            roomContainer.innerHTML = "";
            rooms.forEach((floor, floorIndex) => {
                const floorDiv = document.createElement("div");
                floorDiv.className = "bg-gray-200 p-6 rounded-lg shadow-md mb-6 flex flex-col items-stretch";
                let floorType = floorIndex < 2 ? "ห้องแอร์" : "ห้องพัดลม";
                floorDiv.innerHTML = `<h3 class='floor-title text-center'>ชั้น ${floorIndex + 1} (${floorType})</h3>`;
                
                const grid = document.createElement("div");
                grid.className = "grid grid-cols-3 gap-6 justify-center";
                
                floor.forEach((room, index) => {
                    const roomDiv = document.createElement("div");
                    let bgColor = room.available ? (floorType === "ห้องแอร์" ? 'bg-blue-200 hover:bg-blue-300' : 'bg-yellow-200 hover:bg-yellow-300') : 'bg-red-400 text-white cursor-not-allowed';
                    roomDiv.className = `room text-center font-semibold cursor-pointer ${bgColor} text-gray-700 shadow-lg hover:shadow-xl`;
                    roomDiv.innerText = `${room.number}`;
                    if (room.available) {
                        roomDiv.onclick = () => bookRoom(floorIndex, index);
                    }
                    grid.appendChild(roomDiv);
                });
                
                floorDiv.appendChild(grid);

                // ไม่ต้องใช้ mt-6 อีกแล้ว ทำให้ชั้น 3 กับ 4 อยู่ในกริดเดียวกัน
                roomContainer.appendChild(floorDiv);
            });
        }

        function bookRoom(floorIndex, index) {
            if (!rooms[floorIndex][index].available) return;
            selectedRoom = { floorIndex, index };
            document.getElementById("modal-text").innerText = `คุณต้องการจองห้อง ${rooms[floorIndex][index].number} หรือไม่?`;
            document.getElementById("modal").classList.remove("hidden");
        }

        function confirmBooking() {
            if (selectedRoom !== null) {
                rooms[selectedRoom.floorIndex][selectedRoom.index].available = false;
                renderRooms();
                closeModal();
            }
        }

        function closeModal() {
            document.getElementById("modal").classList.add("hidden");
        }
        
        renderRooms();
    </script>
</body>
</html>
