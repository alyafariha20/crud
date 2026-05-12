<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Tambah Student
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                
                <form method="POST" action="{{ route('students.store') }}">
                    @csrf
                    <div class="mb-4">
                        <label class="block text-gray-700">NIM</label>
                        <input type="text" name="nim" 
                               class="w-full border rounded px-3 py-2 mt-1">
                    </div>
                    <div class="mb-4">
                        <label class="block text-gray-700">Nama</label>
                        <input type="text" name="name" 
                               class="w-full border rounded px-3 py-2 mt-1">
                    </div>
                    <div class="mb-4">
                        <label class="block text-gray-700">Email</label>
                        <input type="text" name="email" 
                               class="w-full border rounded px-3 py-2 mt-1">
                    </div>
                    <a href="{{ route('students.index') }}" 
                       class="bg-gray-500 text-white px-4 py-2 rounded">Kembali</a>
                    <button type="submit" 
                            class="bg-blue-500 text-white px-4 py-2 rounded">Simpan</button>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>