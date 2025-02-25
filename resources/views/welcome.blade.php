<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    @vite('resources/css/app.css')
    @vite('resources/js/app.js')
</head>
<body>
    <div class="max-w-md m-auto" x-data="tester">
        <h1>Setting MVC dependencies</h1>
        <button class="hover:cursor-pointer" @click="clicked">Tester</button>
    </div>
    <script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('tester', () => ({
            clicked(){
                alert('hello')
            }
        }))
    })   
     </script>
</body>
</html>