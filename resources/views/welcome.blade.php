<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Laravel</title>
    </head>
    <body>
        <h1>Welcome</h1>
        <p>Navigate to <a href="{{ route('cards.index') }}">/cards</a> to see the cards.</p>
    </body>
</html>
