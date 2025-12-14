<!-- หน้า userdashboard.blade.php -->
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>


    @if(session('success'))
        <script>
            alert("{{ session('success') }}"); // แจ้งเตือน
        </script>
    @endif

</x-app-layout>
