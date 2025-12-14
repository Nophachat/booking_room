<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>รีวิว</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
</head>
<body class="bg-gray-100">
    <section id="review" class="p-8 mx-auto max-w-2xl bg-white mt-12 rounded-xl shadow-lg">
        <h2 class="text-3xl font-semibold text-black mb-6">รีวิว</h2>
        <div class="review-container">
            <div id="reviews">
                @if(session('reviews'))
                    @foreach(session('reviews') as $index => $review)
                        <div class="review bg-white p-4 rounded-lg shadow-md mb-4">
                            <p>{{ $review['comment'] }}</p>
                            <small class="text-gray-600">{{ $review['created_at']->format('d/m/Y H:i') }}</small>
                            @if($review['rating'])
                                <div class="flex mt-2">
                                    @for($i = 1; $i <= $review['rating']; $i++)
                                        <i class="fas fa-star text-yellow-400"></i>
                                    @endfor
                                </div>
                            @endif
                            
                            <!-- ปุ่มลบรีวิว -->
                            <form action="{{ url('/review/delete/'.$index) }}" method="POST" class="mt-4">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-500 hover:text-red-700">
                                    <i class="fas fa-trash-alt"></i> ลบรีวิว
                                </button>
                            </form>
                        </div>
                    @endforeach
                @else
                    <p class="text-gray-600">ยังไม่มีรีวิว</p>
                @endif
            </div>

            <!-- ฟอร์มรีวิว -->
            <form id="reviewForm" class="mt-6 review-form" action="{{ url('/review') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <div id="rating" class="flex mb-2">
                        @for($i = 1; $i <= 5; $i++)
                            <i class="fas fa-star text-gray-400 cursor-pointer" data-rating="{{ $i }}"></i>
                        @endfor
                    </div>
                    <input type="hidden" name="rating" id="rating-value" value="0">
                    <textarea id="comment" name="comment" class="form-control w-full p-2 border rounded-lg" placeholder="แสดงความคิดเห็น..." required></textarea>
                </div>
                <button type="submit" class="btn btn-success w-full bg-gradient-to-r from-yellow-400 to-green-400 text-white rounded-lg shadow-md px-4 py-2">
                    <i class="fas fa-star mr-2"></i> รีวิวเลย
                </button>
            </form>
        </div>
    </section>

    <script>
        let currentRating = 0;

        document.querySelectorAll('#rating i').forEach(star => {
            star.addEventListener('click', function() {
                currentRating = parseInt(this.dataset.rating);
                document.getElementById('rating-value').value = currentRating;
                updateRating(currentRating);
            });
        });

        function updateRating(rating) {
            document.querySelectorAll('#rating i').forEach(star => {
                if (parseInt(star.dataset.rating) <= rating) {
                    star.classList.add('text-yellow-400');
                    star.classList.remove('text-gray-400');
                } else {
                    star.classList.add('text-gray-400');
                    star.classList.remove('text-yellow-400');
                }
            });
        }
    </script>
</body>
</html>
