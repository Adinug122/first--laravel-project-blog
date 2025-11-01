<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Tampilan</title>
    @vite('resources/css/app.css')
</head>

<body class="bg-gray-100 min-h-screen flex items-center justify-center">
    <div class="bg-white shadow-xl rounded-2xl w-full max-w-3xl p-8 mt-10">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-4xl font-bold text-gray-800">Blog Post</h1>
            <a href="{{ route('posts.create') }}"
               class="bg-blue-500 hover:bg-blue-600 text-white font-semibold px-5 py-3 rounded-md">
                + Tambah Postingan
            </a>
        </div>

        @foreach ($posts as $post)
            <div class="bg-gray-50 p-5 mb-5 rounded-lg shadow-sm border border-gray-200">
                <h2 class="text-2xl font-semibold text-gray-900 mb-2">{{ $post->title }}</h2>
                <p class="text-gray-700 mb-4">
                    {{ Str::limit($post->content, 150) }}
                </p>

                <div class="flex space-x-3">
                    <a href="{{ route('posts.edit', $post->id) }}"
                       class="bg-green-500 hover:bg-green-600 text-white font-semibold px-4 py-2 rounded-md">
                        Edit
                    </a>

                    <form action="{{ route('posts.destroy', $post->id) }}" method="POST"
                          onsubmit="return confirm('Yakin ingin menghapus postingan ini?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                                class="bg-red-500 hover:bg-red-600 text-white font-semibold px-4 py-2 rounded-md">
                            Hapus
                        </button>
                    </form>
                </div>
            </div>
        @endforeach
    </div>
</body>
</html>
