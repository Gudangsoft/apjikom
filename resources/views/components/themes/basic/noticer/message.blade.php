<div x-data="noticeAction" x-cloak x-show="show" class="p-2 bg-red-100 outline-1 outline-red-200 rounded relative">
    <button @click="show=!show" class="absolute right-0  hover:cursor-pointer p-1 px-2">
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="size-5 text-red-900">
            <path d="M6.28 5.22a.75.75 0 0 0-1.06 1.06L8.94 10l-3.72 3.72a.75.75 0 1 0 1.06 1.06L10 11.06l3.72 3.72a.75.75 0 1 0 1.06-1.06L11.06 10l3.72-3.72a.75.75 0 0 0-1.06-1.06L10 8.94 6.28 5.22Z" />
        </svg>        
    </button>
    <div class="text-red-800 text-sm">
        <p>{{Noticer::getMessage()}}</p>
    </div>
</div>
<script>
    document.addEventListener('alpine:init',()=>{
        Alpine.data('noticeAction',()=>({
            show:true
        }))
    })
</script>