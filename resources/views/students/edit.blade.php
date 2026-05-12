<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Edit Student
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <form method="POST" action="{{ route('students.update', $student->id) }}">
                    @csrf
                    @method('PUT')
                    <div class="mb-4">
                        <label class="block text-gray-700">Nama</label>
                        <input type="text" name="name" value="{{ $student->name }}"
                               class="w-full border rounded px-3 py-2 mt-1">
                    </div>
                    <div class="mb-4">
                        <label class="block text-gray-700">Prodi</label>
                        <input type="text" name="prodi" value="{{ $student->prodi }}"
                               class="w-full border rounded px-3 py-2 mt-1">
                    </div>
                    <a href="{{ route('students.index') }}" class="bg-gray-500 text-white px-4 py-2 rounded">Kembali</a>
                    <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded">Update</button>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>