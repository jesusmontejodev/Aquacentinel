<x-app-layout>
    <a href="{{ route('boya.index') }}" class="text-blue-600 underline">Regresar a mis boyas</a>

    <div class="my-8">
        <h1 class="text-2xl font-semibold mb-4">Información general de tu Boya</h1>
    </div>

    <div class="grid grid-cols-2 gap-6 mb-10">
        <div >
            <h3>Conductividad actual: <b id="conductividad-data"></b></h3>
        </div>
        <div>
            <h3>pH actual: <b id="pH-data"></b></h3>
        </div>
        <div>
            <h3>Temperatura actual: <b id="temperatura-data"></b></h3>
        </div>
        <div>
            <h3>Turbidez actual: <b id="turbidez-data"></b></h3>
        </div>
    </div>

    <div class="padre-graficas grid grid-cols-1 md:grid-cols-2 gap-8">
        <!-- Conductividad -->
        <div class="grafica-card">
            <h3 class="titulo-grafica">Conductividad</h3>
            <div id="grafica-conductividad" data-id="{{ $boya->id }}" class="contenedor-grafica"></div>
        </div>

        <!-- PH -->
        <div class="grafica-card">
            <h3 class="titulo-grafica">Nivel de pH</h3>
            <div id="grafica-ph" data-id="{{ $boya->id }}" class="contenedor-grafica"></div>
        </div>

        <!-- Temperatura -->
        <div class="grafica-card">
            <h3 class="titulo-grafica">Temperatura</h3>
            <div id="grafica-temperatura" data-id="{{ $boya->id }}" class="contenedor-grafica"></div>
        </div>

        <!-- Turbidez -->
        <div class="grafica-card">
            <h3 class="titulo-grafica">Turbidez</h3>
            <div id="grafica-turbidez" data-id="{{ $boya->id }}" class="contenedor-grafica"></div>
        </div>
    </div>

    @push('scripts')
        @vite([
            'resources/js/boya/graficaConductividad.js',
            'resources/js/boya/graficaPh.js',
            'resources/js/boya/graficaTemperatura.js',
            'resources/js/boya/graficaTurbidez.js',
            'resources/js/boya/calidadAgua.js'
        ])

        <script>
            document.addEventListener('DOMContentLoaded', () => {
                const idBoya = document.getElementById('grafica-conductividad').dataset.id;
                const apiUrl = '{{ config('app.url') }}';

                // 🚀 Función que actualiza todas las gráficas
                const actualizarGraficas = () => {
                    graficaConductividadBoya(idBoya, apiUrl);
                    graficaPhBoya(idBoya, apiUrl);
                    graficaTemperaturaBoya(idBoya, apiUrl);
                    graficaTurbidezBoya(idBoya, apiUrl);
                    actualizarDatosCalidad(idBoya, apiUrl);
                };

                actualizarGraficas();
                setInterval(actualizarGraficas, 10000);
            });
        </script>
    @endpush
</x-app-layout>
