<x-themes.basic.dashboard :menu="$menu">
<h1>Administrator User</h1>
</x-themes.basic.dashboard>
<script>
    document.addEventListener('alpine:init',()=>{
        Alpine.data('dashboardPeserta',()=>({
            
        }))
    })
</script>