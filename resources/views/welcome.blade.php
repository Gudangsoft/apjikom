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
        <h1 class="font-bold">Setting MVC dependencies</h1>
        <h1 class="font-extrabold">Setting MVC dependencies</h1>
        <p class="font-light text-sm">Arif iskandar</p>
        <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Modi necessitatibus libero, obcaecati voluptate deleniti quis? Dolorum, voluptatem ipsa pariatur quam quisquam iure. Saepe officiis facilis distinctio commodi, sed reprehenderit temporibus.</p>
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