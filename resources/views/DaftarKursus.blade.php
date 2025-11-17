<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Daftar Kursus
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    ini daftar kursus :<br><br>

                    @foreach ($kursus as $data)
                        <strong>Nama Kursus:</strong> {{ $data->nama }}<br>
                        <strong>Pengampu:</strong> {{ $data->pengampu }}<br>
                        <hr class="my-2">
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</x-app-layout>