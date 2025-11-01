<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tampilan</title>
    @vite('resources/css/app.css')
</head>

<body class="bg-gray-100 min-h-screen flex flex-col items-center pt-20">
    <div class="bg-white shadow-2xl rounded-2xl w-full max-w-2xl p-8">
        <div class="flex justify-between items-center mb-8">
            <h1 class="text-3xl font-bold text-gray-800">📰 Blog Post</h1>
            <a href="{{ route('posts.create') }}"
                class="bg-blue-500 hover:bg-blue-600 text-white font-semibold px-5 py-2 rounded-lg transition">
                + Tambah Postingan
            </a>
        </div>

        <form action="{{ route('posts.store') }}" method="POST" class="space-y-5">
            @csrf
            <div>
                <label for="title" class="block text-gray-700 font-semibold mb-2">Judul</label>
                <input type="text" name="title" id="title"
                    class="w-full border border-gray-300 rounded-lg p-3 focus:outline-none focus:ring-2 focus:ring-blue-400 transition"
                    placeholder="Masukkan judul postingan..." required>
            </div>

            <div>
                <label for="content" class="block text-gray-700 font-semibold mb-2">Konten</label>
                <textarea name="content" id="content" rows="6"
                    class="w-full border border-gray-300 rounded-lg p-3 focus:outline-none focus:ring-2 focus:ring-blue-400 transition"
                    placeholder="Tulis isi artikel kamu di sini..." required></textarea>
            </div>

            <div class="flex justify-end space-x-3 pt-4">
                <a href="{{ route('posts.index') }}"
                    class="bg-gray-400 hover:bg-gray-500 text-white font-medium py-2 px-4 rounded-lg transition">
                    Batal
                </a>
                <button type="submit"
                    class="bg-blue-500 hover:bg-blue-600 text-white font-semibold py-2 px-5 rounded-lg shadow transition">
                    Simpan
                </button>
            </div>
        </form>
    </div>
</body>

</html>
