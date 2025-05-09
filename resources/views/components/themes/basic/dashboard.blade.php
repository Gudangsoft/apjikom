<x-layouts.default-dashboard>
    <div class="bg-white">

        @if(session()->has('newUser'))

        <!--Dialog-->
        <div x-data="changed_name">
           
            <template x-teleport="#dialog-content">
                <div x-show="true" class="relative bg-white rounded-lg w-80 relative">

                    <!--Loading-get-->

                    <div x-cloak x-show="load.changedName">
                        <x-themes.basic.loading-content></x-themes.basic.loading-content>
                    </div>
            
                    <form x-ref="changedNameForm">

                        <div class="p-5">
                            <div>
                                

                                
                                <!--Header-->
                                <div class="flex gap-2 items-center py-2 border-b border-gray-200">
                                    <div>
                                        <h2 class="text-base/7 font-semibold text-gray-600" x-text="__('form.field.name')"></h2>
                                    </div>
                                </div>

                                <input type="text" x-model="forms.field.name" id="name" class="input">

                            </div>

                            <!--Alert-->
                            <div x-cloak x-show="forms.errorForm">
                                <x-themes.basic.alert-form></x-themes.basic.alert-form>
                            </div>

                        </div>

                        <!--Navigation-->
                        <div class="flex items-center justify-end gap-x-6 px-5 py-4 border-t border-gray-200 bg-gray-100 rounded-b-lg">
                            <button @click.prevent="updateName" type="submit"  class="button-primary">
                                <p  x-text="__('save')"></p>
                            </button>
                        </div>
                        
                    </form>

                </div>
            </template>
           
        </div>

        @endif
        
        <div x-data="menu_controller" @keydown.window.escape="open = false">
            
            <!-- Sidebar for mobile -->   
            <div x-cloak x-show="open" class="relative z-9 lg:hidden" x-description="Off-canvas menu for mobile, show/hide based on off-canvas menu state." x-ref="dialog" aria-modal="true">
                
                <!--Backdrop-->
                <div x-show="open" x-transition:enter="transition-opacity ease-linear duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="transition-opacity ease-linear duration-300" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" class="fixed inset-0 bg-gray-900/80" x-description="Off-canvas menu backdrop, show/hide based on off-canvas menu state." aria-hidden="true"></div>
                
                <!--Menu-link-->
                <div class="fixed inset-0 flex">
                    
                    <div x-show="open" x-transition:enter="transition ease-in-out duration-300 transform" x-transition:enter-start="-translate-x-full" x-transition:enter-end="translate-x-0" x-transition:leave="transition ease-in-out duration-300 transform" x-transition:leave-start="translate-x-0" x-transition:leave-end="-translate-x-full" x-description="Off-canvas menu, show/hide based on off-canvas menu state." class="relative mr-16 flex w-full max-w-xs flex-1" @click.away="open = false">
                        
                        <!--Close-button-->
                        <div x-show="open" x-transition:enter="ease-in-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="ease-in-out duration-300" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" x-description="Close button, show/hide based on off-canvas menu state." class="absolute top-0 left-full flex w-16 justify-center py-5">
                            <button type="button" class="-m-2.5 p-2.5 hover:cursor-pointer" @click="open = false">
                                <span class="sr-only">Close sidebar</span>
                                <svg class="size-6 text-white" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true" data-slot="icon">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12"></path>
                                </svg>
                            </button>
                        </div>
                        
                        <!-- Sidebar component, swap this element with another sidebar if you like -->
                        <div class="flex grow flex-col gap-y-5 overflow-y-auto bg-white px-6 pb-2">
                            
                            <!--Logo-->
                            <div class="flex h-16 shrink-0 items-center">
                                <img class="h-8 w-auto" src="{{asset('assets/logo.jpg')}}" alt="Your Company">
                            </div>
                            
                            <!--List-->
                            <nav class="flex flex-1 flex-col">
                                <x-themes.basic.dropdown-icon-mobile :menu="$menu"></x-themes.basic.dropdown-icon-mobile>
                            </nav>
                            
                        </div>
                        
                    </div>
                    
                </div>
                
            </div>
            
            <!-- Static sidebar for desktop -->
            <div class="hidden lg:fixed lg:inset-y-0 lg:z-9 lg:flex lg:w-72 lg:flex-col">
                <!-- Sidebar component, swap this element with another sidebar if you like -->
                <div class="flex grow flex-col gap-y-2 overflow-y-auto border-r border-gray-200 bg-white px-6">
                    <div class="flex h-16 shrink-0  items-center">
                        <a href="/">
                            <img class="h-8 w-auto" src="{{asset('assets/logo.jpg')}}" alt="Your Company">
                        </a>
                    </div>
                    <nav class="flex flex-1 flex-col">
                        <ul role="list" class="flex flex-1 flex-col gap-y-7">
                            <li class="flex items-center">
                                <a href="{{auth()->user()->profilePath}}" class="flex items-center gap-x-4 flex-grow py-3 text-sm/6 font-semibold text-gray-900 hover:underline">
                                    <img class="size-8 rounded-full bg-gray-50" src="{{asset('/assets/avatar.png')}}" alt="">
                                    <span class="sr-only">Your profile</span>
                                    <span aria-hidden="true" x-text="Str.limit('{{auth()->user()->fullName}}',20)"></span>
                                </a>
                                <div class="my-3">
                                    <form action="{{route('logout')}}" method="post">
                                        @csrf
                                        <button type="submit" class="rounded inline-block bg-gray-100 px-3 py-2 hover:bg-indigo-100 hover:text-indigo-900 hover:cursor-pointer">
                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="size-5">
                                        <path fill-rule="evenodd" d="M3 4.25A2.25 2.25 0 0 1 5.25 2h5.5A2.25 2.25 0 0 1 13 4.25v2a.75.75 0 0 1-1.5 0v-2a.75.75 0 0 0-.75-.75h-5.5a.75.75 0 0 0-.75.75v11.5c0 .414.336.75.75.75h5.5a.75.75 0 0 0 .75-.75v-2a.75.75 0 0 1 1.5 0v2A2.25 2.25 0 0 1 10.75 18h-5.5A2.25 2.25 0 0 1 3 15.75V4.25Z" clip-rule="evenodd" />
                                        <path fill-rule="evenodd" d="M6 10a.75.75 0 0 1 .75-.75h9.546l-1.048-.943a.75.75 0 1 1 1.004-1.114l2.5 2.25a.75.75 0 0 1 0 1.114l-2.5 2.25a.75.75 0 1 1-1.004-1.114l1.048-.943H6.75A.75.75 0 0 1 6 10Z" clip-rule="evenodd" />
                                        </svg>
                                        </button>
                                    </form>
                                </div>
                            </li>
                            <div class="border border-gray-100"></div>
                            <li>
                                <x-themes.basic.dropdown-icon :menu="$menu"></x-themes.basic.dropdown-icon>
                            </li>
                        </ul>
                    </nav>
                </div>
            </div>
            
            <!--Menu-bar for mobile-->
            <div class="sticky top-0 z-9 flex items-center justify-between gap-x-6 bg-white px-4 py-4 shadow-xs sm:px-6 lg:hidden">

                <button type="button" class="-m-2.5 p-2.5 text-gray-700 lg:hidden hover:cursor-pointer" @click="open = true">
                    <span class="sr-only">Open sidebar</span>
                    <svg class="size-6" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true" data-slot="icon">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5"></path>
                    </svg>
                </button>

                <a href="/">
                    <img class="h-8 w-auto" src="{{asset('assets/logo.jpg')}}" alt="Your Company">
                </a>                    
                
                <div x-data="menu_components" x-init="init()" @keydown.escape.stop="open = false; focusButton()" @click.away="onClickAway($event)" class="relative ml-3">
                    <div>
                      <button type="button" class="relative flex rounded-full bg-white text-sm " id="user-menu-button" x-ref="button" @click="onButtonClick()" @keyup.space.prevent="onButtonEnter()" @keydown.enter.prevent="onButtonEnter()" aria-expanded="false" aria-haspopup="true" x-bind:aria-expanded="open.toString()" @keydown.arrow-up.prevent="onArrowUp()" @keydown.arrow-down.prevent="onArrowDown()">
                        <span class="absolute -inset-1.5"></span>
                        <span class="sr-only">Open user menu</span>
                        <img class="size-8 rounded-full" src="{{asset('/assets/avatar.png')}}" alt="">
                      </button>
                    </div>
                    
                      <div x-cloak x-show="open" x-transition:enter="transition ease-out duration-100" x-transition:enter-start="transform opacity-0 scale-95" x-transition:enter-end="transform opacity-100 scale-100" x-transition:leave="transition ease-in duration-75" x-transition:leave-start="transform opacity-100 scale-100" x-transition:leave-end="transform opacity-0 scale-95" class="absolute right-0 z-9 mt-2 w-48 origin-top-right rounded-md bg-white py-1 ring-1 shadow-lg ring-black/5 focus:outline-hidden" x-ref="menu-items" x-description="Dropdown menu, show/hide based on menu state." x-bind:aria-activedescendant="activeDescendant" role="menu" aria-orientation="vertical" aria-labelledby="user-menu-button" tabindex="-1" @keydown.arrow-up.prevent="onArrowUp()" @keydown.arrow-down.prevent="onArrowDown()" @keydown.tab="open = false" @keydown.enter.prevent="open = false; focusButton()" @keyup.space.prevent="open = false; focusButton()">
                        <a href="{{auth()->user()->profilePath}}" class="block px-4 py-2 text-sm text-gray-700" x-state:on="Active" x-state:off="Not Active" :class="{ 'bg-gray-100 outline-hidden': activeIndex === 0 }" role="menuitem" tabindex="-1" id="user-menu-item-0" @mouseenter="onMouseEnter($event)" @mousemove="onMouseMove($event, 0)" @mouseleave="onMouseLeave($event)" @click="open = false; focusButton()">Profile</a>
                        <div>
                            <form action="{{route('logout')}}" method="post" class=" flex flex-col">
                                <button type="submit" x-text="__('form.sign_out')"  class=" w-full text-start px-4 py-2 text-sm text-gray-700 hover:cursor-pointer" :class="{ 'bg-gray-100 outline-hidden': activeIndex === 2 }" role="menuitem" tabindex="-1" id="user-menu-item-2" @mouseenter="onMouseEnter($event)" @mousemove="onMouseMove($event, 2)" @mouseleave="onMouseLeave($event)" @click="open = false; focusButton()"></button>
                                @csrf
                            </form>
                        </div>
                      </div>
                    
                  </div>
            
                </div>
            
            <main>

                <!--Scroll-button-->
                <x-themes.basic.button-scroll-top />

                <div class="lg:pl-72 bg-gray-100">
                    <div>
                        <div data-content="placeholder" message="Main area">
                            <x-themes.basic.noticer.viewer></x-themes.basic.noticer.viewer>
                            <div class="relative p-2 min-h-[672px] overflow-hidden">
                                {{$slot}}
                            </div>
                        </div>
                    </div>
                </div>
            </main>
        </div>
        
    </div>
</x-layouts.default-dashboard>

<script>
  document.addEventListener('alpine:init',()=>{
    Alpine.data('changed_name',()=>({
        routes:{
            "account.update-name":"/api/v1/account/update-name"
        },
        init(){
            dialog.toggle()
            this.forms.field.name = '{{auth()->user()->name}}'
        },
        forms:FormRequest(['name']),
        load:Loader(['changedName']),
        updateName(){

            this.forms.bind(this.$refs.changedNameForm)

            const schema = z.object({
                    name:z.string().min(3).max(100).refine(..._o.values(cz.fullName))
                }).strict();

            const result = schema.safeParse(this.forms.field)

            if(!result.success)
            {                                       
                return this.forms.check(result.error.flatten().fieldErrors)
            }              

            let form = this.forms.done(result.data) 
            
            this.load.toggle('changedName')
            
            api.post(this.routes['account.update-name'],form)
            .then(Res.statusCode(201,()=>{
                                
                notification('',__('account_updated'))

                window.location.reload()
                
            }))
            .catch(Res.errorValidation((error)=>this.forms.checkResponse(error.errors)))
            .finally(()=>this.load.toggle('changedName'))

        }
    }))
    Alpine.data('menu_controller',()=>({
          open:false
    }))
    Alpine.data('menu_components',()=>({
            open: false,
            activeIndex: null,
            get activeDescendant() {
                return this.activeIndex !== null ? `user-menu-item-${this.activeIndex}` : null;
            },
            init() {
                this.$watch("open", (value) => {
                    if (!value) this.activeIndex = null;
                });
                
            },
            onButtonClick() {
                this.open = !this.open;
            },
            focusButton() {
                this.$refs.button.focus();
            },
            onArrowUp() {
                if (this.activeIndex === null) {
                    this.activeIndex = 1;
                } else {
                    this.activeIndex = Math.max(0, this.activeIndex - 1);
                }
            },
            onArrowDown() {
                if (this.activeIndex === null) {
                    this.activeIndex = 0;
                } else {
                    this.activeIndex = Math.min(1, this.activeIndex + 1);
                }
            },
            onButtonEnter() {
                if (!this.open) {
                    this.open = true;
                    this.activeIndex = 0;
                }
            },
            onClickAway(event) {

                this.open = false;
            },
            onMouseEnter(event) {
                event.target.focus();
            },
            onMouseMove(event, index) {
                this.activeIndex = index;
            },
            onMouseLeave() {
                this.activeIndex = null;
            }
        }))
  })

  history.pushState(null, null, window.location.href);
                window.addEventListener('popstate', function () {
                    history.pushState(null, null, window.location.href);
                });
</script>