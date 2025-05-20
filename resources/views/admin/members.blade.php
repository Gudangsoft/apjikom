<x-themes.basic.dashboard :menu="$menu">
<div x-data="membersController" class="main-area">
    <p>Member</p>
</div>
</x-themes.basic.dashboard>
<script>
    document.addEventListener('alpine:init',()=>{
        Alpine.data('membersController',()=>({
            
        }))
    })
</script>