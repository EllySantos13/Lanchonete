<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">

        <title>{{ $title ?? 'Page Title' }}</title>
        @livewireStyles
    </head>
    <body>

        <nav style="background:#ff6b00; padding:15px;">
            <a href="/clientes">Clientes</a>
            <a href="/produtos">Produtos</a>
            <a href="/pedidos">Pedidos</a>

        </nav>
        <div style="padding:20px;">
        {{ $slot }}
        </div>

        @livewireStyles
    </body>
</html>
