<!DOCTYPE html>
<html lang="{{env('APP_LOCALE')}}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ env('APP_NAME')}}</title>
    @vite('resources/css/app.css')
    @vite('resources/js/app.js')
</head>
<body>
    {{ $slot }}
</body>
</html>