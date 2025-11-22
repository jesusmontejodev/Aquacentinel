<x-app-layout>
    <div class="py-6">
        <h3 class="text-2xl font-bold text-gray-800 mb-6 text-start">Mis Boyas Inteligentes</h3>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse ($misboyas as $boya)
                <div class="bg-white shadow-md rounded-2xl p-5 border border-gray-200 hover:shadow-lg transition">
                    <h4 class="text-xl font-semibold text-blue-600">{{ $boya->nombre }}</h4>
                    <p class="text-gray-600">Modelo: <span class="font-medium text-gray-800">{{ $boya->modelo }}</span></p>

                    <div class="mt-3">
                        <p class="text-sm text-gray-500">Última fecha de mantenimiento:</p>
                        <p class="text-gray-800 font-medium">{{ $boya->fecha_mantenimiento }}</p>
                    </div>

                    <div class="mt-4">
                        <a href="{{ route('boya.show', $boya->id) }}"
                        class="inline-block bg-blue-600 text-white text-sm font-semibold px-4 py-2 rounded-lg hover:bg-blue-700 transition">
                            Ver detalles
                        </a>
                    </div>
                </div>
            @empty
                <div class="col-span-full text-center text-gray-500">
                    No tienes boyas registradas aún ⚠️
                </div>
            @endforelse
        </div>
    </div>

    <div class="bg-white shadow-lg rounded-2xl border border-gray-200 p-6">
        <h3 class="text-2xl font-bold text-gray-800 mb-6 text-start">Sincronizar Boya</h3>

        {{-- Mensajes de éxito o error --}}
        @if (session('success'))
            <div class="bg-green-100 border border-green-300 text-green-800 text-sm p-3 rounded-lg mb-4 text-center">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="bg-red-100 border border-red-300 text-red-800 text-sm p-3 rounded-lg mb-4 text-center">
                {{ session('error') }}
            </div>
        @endif

        {{-- Formulario de canje --}}
        <form action="" method="POST" class="space-y-5">
            @csrf

            <div>
                <label for="codigo_boya" class="block text-gray-700 font-semibold mb-2">
                    Código de la boya
                </label>
                <input type="text" name="codigo_boya" id="codigo_boya"
                    placeholder="Ejemplo: BYA-2025-XYZ"
                    class="w-full border border-gray-300 rounded-lg px-4 py-2 text-gray-800 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition"
                    required>
            </div>

            <div class="flex justify-start">
                <button type="submit"
                        class="bg-blue-600 hover:bg-blue-700 text-white font-semibold px-6 py-2 rounded-lg shadow-md transition transform hover:scale-105">
                    Canjear
                </button>
            </div>
        </form>
    </div>

</x-app-layout>
