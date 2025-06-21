<div x-data="asosiasiProfile">
    <div>

        <!--Address-->
        <div>
            <h2 x-text="__('address')"></h2>
        </div>

    </div>
</div>
<script>
    document.addEventListener('alpine:init',()=>{
        Alpine.data('asosiasiProfile',()=>({
            
        }))
    })
</script>