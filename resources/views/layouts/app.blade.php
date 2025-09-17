<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'Películas App')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        /* Wrapper que limita el ancho del botón y lo centra */
        #paypal-button-wrapper {
            width: 360px;        /* ancho deseado del bloque del botón */
            max-width: 90%;      /* responsive: nunca mayor al 90% del contenedor */
            margin: 0 auto;      /* centrado horizontal */
        }

        /* Asegurar que los divs internos de PayPal no se estiren fuera del wrapper */
        #paypal-button-wrapper > div {
            width: 100% !important;
            max-width: 100% !important;
            margin: 0 auto !important;
            box-sizing: border-box !important;
        }

        /* Pequeña separación estética */
        .paypal-section h5 { margin-bottom: 0.8rem; }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark px-3">
        <a class="navbar-brand" href="{{ route('peliculas.index') }}">🎬 Películas</a>
        <div class="ms-auto d-flex align-items-center">
            @if(session('role') === 'admin')
                <a href="{{ route('peliculas.create') }}" class="btn btn-success btn-sm me-2">Agregar Película</a>
                <form action="{{ route('logout') }}" method="POST" style="display:inline;">
                    @csrf
                    <button type="submit" class="btn btn-danger btn-sm">Cerrar Sesión</button>
                </form>
            @elseif(session('role') === 'user')
                <form action="{{ route('logout') }}" method="POST" style="display:inline;">
                    @csrf
                    <button type="submit" class="btn btn-secondary btn-sm">Cerrar Sesión</button>
                </form>
            @endif
        </div>
    </nav>

    <div class="container mt-4">
        @yield('content')

        {{-- Botón de donación PayPal (centrado con wrapper) --}}
        <div class="mt-5 paypal-section text-center">
            <h5>Apoya esta aplicación ❤️</h5>

            <div class="d-flex justify-content-center">
                <!-- Wrapper con ancho fijado / responsive -->
                <div id="paypal-button-wrapper">
                    <div id="paypal-button-container"></div>
                </div>
            </div>
        </div>
    </div>

    {{-- SDK de PayPal: sb = sandbox (pruebas). Reemplaza por tu client-id real cuando estés listo. --}}
    <script src="https://www.paypal.com/sdk/js?client-id=sb&currency=USD"></script>
    <script>
        paypal.Buttons({
            style: {
                layout: 'vertical',   // compacto
                color: 'gold',
                shape: 'rect',
                label: 'paypal',
                height: 40
            },
            createOrder: function(data, actions) {
                return actions.order.create({
                    purchase_units: [{
                        amount: {
                            value: '5.00' // monto de la donación (cámbialo si quieres)
                        }
                    }]
                });
            },
            onApprove: function(data, actions) {
                return actions.order.capture().then(function(details) {
                    alert('¡Gracias por tu donación, ' + (details.payer.name?.given_name || '') + '!');
                });
            }
        }).render('#paypal-button-container');
    </script>
</body>
</html>
