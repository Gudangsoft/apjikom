<x-themes.basic.dashboard :menu="$menu">
<div x-data="websiteConfiguration" class="main-area">
    <section class="content-dashboard content-nonav">

        <div class="ds-show">
              
            <!--Navigation-->
            <div>
                <!--Mobile-->
                <div class="relative my-4 sm:hidden">
                    <button @click="menuOpen=!menuOpen" @click.outside="menuOpen=false" class="p-2 border border-gray-100 w-full shadow-xs rounded bg-gray-50 flex gap-1 items-center justify-between">
                        <p class="text-gray-600" x-model="activeMenu" x-text="__(availableMenu[activeMenu])"></p>
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="size-5 text-gray-600">
                            <path fill-rule="evenodd" d="M5.22 8.22a.75.75 0 0 1 1.06 0L10 11.94l3.72-3.72a.75.75 0 1 1 1.06 1.06l-4.25 4.25a.75.75 0 0 1-1.06 0L5.22 9.28a.75.75 0 0 1 0-1.06Z" clip-rule="evenodd" />
                        </svg>
                    </button>
                    <div x-cloak x-show="menuOpen" class="absolute z-10 bg-white w-full my-1 rounded-lg shadow border border-gray-100" x-transition:enter="transition-opacity duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" >
                        <div class="flex flex-col items-start">
                            <template x-for="menu in _o.keys(availableMenu)">
                                <button class="w-full p-2 hover:cursor-pointer hover:bg-gray-200" @click="selectMenu(menu)">
                                    <p class="text-start text-sm" x-text="__(availableMenu[menu])"></p>
                                </button>
                            </template>
                        </div>
                    </div>
                </div>

                <!--Desktop-->
                <div class="hidden sm:flex my-6 divide-x divide-gray-400">
                    <div class="px-2">
                        <div>
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="size-5">
                                <path fill-rule="evenodd" d="M9.638 1.093a.75.75 0 0 1 .724 0l2 1.104a.75.75 0 1 1-.724 1.313L10 2.607l-1.638.903a.75.75 0 1 1-.724-1.313l2-1.104ZM5.403 4.287a.75.75 0 0 1-.295 1.019l-.805.444.805.444a.75.75 0 0 1-.724 1.314L3.5 7.02v.73a.75.75 0 0 1-1.5 0v-2a.75.75 0 0 1 .388-.657l1.996-1.1a.75.75 0 0 1 1.019.294Zm9.194 0a.75.75 0 0 1 1.02-.295l1.995 1.101A.75.75 0 0 1 18 5.75v2a.75.75 0 0 1-1.5 0v-.73l-.884.488a.75.75 0 1 1-.724-1.314l.806-.444-.806-.444a.75.75 0 0 1-.295-1.02ZM7.343 8.284a.75.75 0 0 1 1.02-.294L10 8.893l1.638-.903a.75.75 0 1 1 .724 1.313l-1.612.89v1.557a.75.75 0 0 1-1.5 0v-1.557l-1.612-.89a.75.75 0 0 1-.295-1.019ZM2.75 11.5a.75.75 0 0 1 .75.75v1.557l1.608.887a.75.75 0 0 1-.724 1.314l-1.996-1.101A.75.75 0 0 1 2 14.25v-2a.75.75 0 0 1 .75-.75Zm14.5 0a.75.75 0 0 1 .75.75v2a.75.75 0 0 1-.388.657l-1.996 1.1a.75.75 0 1 1-.724-1.313l1.608-.887V12.25a.75.75 0 0 1 .75-.75Zm-7.25 4a.75.75 0 0 1 .75.75v.73l.888-.49a.75.75 0 0 1 .724 1.313l-2 1.104a.75.75 0 0 1-.724 0l-2-1.104a.75.75 0 1 1 .724-1.313l.888.49v-.73a.75.75 0 0 1 .75-.75Z" clip-rule="evenodd" />
                            </svg>
                        </div>
                    </div>
                      
                    <template x-for="menu in _o.keys(availableMenu)">
                        <button @click="selectMenu(menu)">
                            <p :class="activeMenu==menu&&'font-semibold border-b-2 mx-2 border-gray-400'" class="px-2 hover:cursor-pointer hover:text-gray-900 text-gray-600" x-text="__(availableMenu[menu])"></p>
                        </button>
                    </template>
                </div>
                
            </div>
            
            <!--content-->
            <div class="md:m-8">
                
                <!--Profile-->
                <div x-cloak x-show="panel.is('profile')" x-transition:enter="transition-opacity duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" >
                    <x-themes.basic.pages.asosiasi-profile x-bind="activeMenu" x-bind="selectedAsosiasi"/>
                </div>
                
                <!--Banner-->
                <div x-cloak x-show="panel.is('banner')" x-transition:enter="transition-opacity duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" >
                    <x-themes.basic.pages.asosiasi-banner x-bind="activeMenu" x-bind="selectedAsosiasi"/>
                </div>
            </div>
        </div>

    </section>

</div>
</x-themes.basic.dashboard>
<script>
    document.addEventListener('alpine:init',()=>{
        Alpine.data('websiteConfiguration',()=>({
            routes:{
            },
            initVar(key)
            {
                const actions={
                }

                Actionable(actions,key)
            },
            init()
            {
                this.initVar()
                this.selectedAsosiasi = window.location.pathname.split('/').pop()  
                this.selectMenu('profile')
            },
            selectedAsosiasi:null,
            selectMenu(menu)
            {
                this.menuOpen = false
                this.activeMenu=menu
                this.panel.to(menu)
            },
            menuOpen:false,
            activeMenu:'',
            availableMenu:{
                "profile":"pages.web_profile",
                "banner":"pages.banner",
            },
            panel:Panels
        }))
    })
</script>