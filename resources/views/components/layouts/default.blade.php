<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ env('APP_NAME')}}</title>
    @vite('resources/css/app.css')
    @vite('resources/js/app.js')

    <script>
        document.documentElement.lang= localStorage.getItem('app.lang') || 'en';
        document.documentElement.setAttribute('data-theme',localStorage.getItem('app.isDark')=='true'?'dark':'light')
    </script>
</head>
<body>
<!-- <script src="https://accounts.google.com/gsi/client" async></script> -->

    {{ $slot }}

    <!--Scroll-button-->
    <x-themes.basic.button-scroll-top />

    <!--Notifications-->
    <x-themes.basic.notification></x-themes.basic.notification>
    
    <!--Modal-->
    <x-themes.basic.dialog></x-themes.basic.dialog>

    <!--Prompter-->
    <x-themes.basic.prompter/>
    @stack('scripts')

</body>
</html>