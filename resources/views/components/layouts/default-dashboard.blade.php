<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ env('APP_NAME')}}</title>
    @vite('resources/css/app.css')
    @vite('resources/js/app.js')
    @stack('heads')
    @stack('styles')
    <script>
        document.documentElement.lang= localStorage.getItem('app.lang') || 'en'
    </script>
</head>
<body>

    @stack('scripts')
    {{ $slot }}

    <!--Notifications-->
    <x-themes.basic.notification></x-themes.basic.notification>
    
    <!--Modal-->
    <x-themes.basic.dialog></x-themes.basic.dialog>

    <!--Prompter-->
    <x-themes.basic.prompter/>
    
    <!--Popup-->
    <x-themes.basic.popup/>

    <!--Magnify-->
    <x-themes.basic.magnify/>
</body>
</html>