<x-layouts.default-dashboard>
    <header class="flex justify-center items-center m-4 relative">
        <div class="bg-white rounded-lg px-3 py-1  border border-gray-200">
            <div x-data="menu" class="flex gap-2 items-center text-gray-600 font-semibold">
                <!-- <a href="#" class="menu-item menu-selected">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 16 16" fill="currentColor" class="size-4">
                    <path fill-rule="evenodd" d="M2 3.75A.75.75 0 0 1 2.75 3h10.5a.75.75 0 0 1 0 1.5H2.75A.75.75 0 0 1 2 3.75ZM2 8a.75.75 0 0 1 .75-.75h10.5a.75.75 0 0 1 0 1.5H2.75A.75.75 0 0 1 2 8Zm0 4.25a.75.75 0 0 1 .75-.75h10.5a.75.75 0 0 1 0 1.5H2.75a.75.75 0 0 1-.75-.75Z" clip-rule="evenodd" />
                    </svg>
                </a> -->
                <a href="#" class="menu-item">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 16 16" fill="currentColor" class="size-4">
                    <path fill-rule="evenodd" d="M9.78 4.22a.75.75 0 0 1 0 1.06L7.06 8l2.72 2.72a.75.75 0 1 1-1.06 1.06L5.47 8.53a.75.75 0 0 1 0-1.06l3.25-3.25a.75.75 0 0 1 1.06 0Z" clip-rule="evenodd" />
                    </svg>

                </a>
                <a href="#" class="menu-item block md:hidden">Menu</a>
                <!-- <a href="#" class="menu-item hidden md:block">Member</a>
                <a href="#" class="menu-item hidden md:block">Surat tugas</a>
                <a href="#" class="menu-item hidden md:block">Asosiasi</a>
                <a href="#" class="menu-item hidden md:block">Berita Asosiasi</a>
                <a href="#" class="menu-item hidden md:block">Validasi Berita Asosiasi</a>
                <a href="#" class="menu-item hidden md:block">User sistem</a>
                <a href="#" class="menu-item hidden md:block">Asisten sempro</a> -->
                <a href="#" class="menu-item hidden md:block">Pustaka data</a>
                <a href="#" class="menu-item hidden md:block">Seminar dan prosiding</a>
                <a href="#" class="menu-item hidden md:block">Berita kampusku</a>
                <a href="#" class="menu-item hidden md:block">Informasi jurnal</a>
                <a href="#" class="menu-item hidden md:block">Administrator</a>
                <a href="#" class="menu-item">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 16 16" fill="currentColor" class="size-4">
                    <path fill-rule="evenodd" d="M6.22 4.22a.75.75 0 0 1 1.06 0l3.25 3.25a.75.75 0 0 1 0 1.06l-3.25 3.25a.75.75 0 0 1-1.06-1.06L8.94 8 6.22 5.28a.75.75 0 0 1 0-1.06Z" clip-rule="evenodd" />
                    </svg>
                </a>
            </div>
        </div>
        <div class="absolute right-0 flex">
            <button>
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 16 16" fill="currentColor" class="size-4">
                <path fill-rule="evenodd" d="M15 8A7 7 0 1 1 1 8a7 7 0 0 1 14 0Zm-5-2a2 2 0 1 1-4 0 2 2 0 0 1 4 0ZM8 9c-1.825 0-3.422.977-4.295 2.437A5.49 5.49 0 0 0 8 13.5a5.49 5.49 0 0 0 4.294-2.063A4.997 4.997 0 0 0 8 9Z" clip-rule="evenodd" />
                </svg>
            </button>
            <p>Eko siswanto</p>
        </div>
    </header>
    <section class="bg-white m-4 rounded-2xl p-4 h-screen border border-gray-200">
        <p>Cupidatat nisi ut enim dolore ea quis duis sit.</p>
    </section>
</x-layouts.default-dashbord>

<script>
    document.addEventListener('alpine:init',()=>{
        Alpine.data('menu',()=>({
            
        }))
    })
</script>