@push('heads')
<link rel="icon" href="{{$asosiasi->logo??asset('assets/placeholders/logo.png')}}">
<meta name="description" content="{{$asosiasi->nama}}">
<meta name="keywords" content="{{$asosiasi->nama}}">
<title>{{$asosiasi->nama??env('APP_NAME')}}</title>
@endpush
<x-layouts.default>
    
    <div x-data="rootController(@js($asosiasi->web))">
        
        <!--Google-->
        
        @guest('account')
        
        <div x-data="oneTapLogin"></div>
        
        @endguest
        
        <!--Header-->
        <header x-data="{ open: false }" @keydown.window.escape="open = false" class="absolute inset-x-0 top-0 z-50">
            
            <!--Desktop-->
            <div class="bg-white fixed shadow right-0 left-0 top-0">
                
                <div class="p-1">

                    <nav class="flex items-center px-4 justify-between lg:justify-start" aria-label="Global">
                        
                        <!--Logo-->
                        <a href="/" class="h-12 w-12 sm:h-16 sm:w-16">
                            <span class="sr-only">{{env('APP_NAME')}}</span>
                            <img class="object-cover" src="{{$asosiasi->logo??asset('assets/placeholders/logo.png')}}">
                        </a>
                        
                        <button type="button" class="-m-2.5 rounded-md p-2.5 text-gray-700 lg:hidden" @click="open = true">
                            <span class="sr-only">Open main menu</span>
                            <svg class="size-6" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true" data-slot="icon">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5"></path>
                            </svg>
                        </button>
                        
                        <div x-data="{open:false}" @click.outside="open=false" class="w-full justify-between hidden lg:flex lg:items-center">
                            
                            <!--Dynamic-menu-->
                            <div>
                                <x-themes.basic.menu-desktop :menu="$menu"></x-themes.basic.menu-desktop>
                            </div>
                            
                            <!--Right-menu-->
                            <div class="flex gap-4 items-center">
                                
                                <!--Site-configuration-->
                                <div  class="flex gap-1 items-center">
                                    
                                    <!--Theme-->
                                    <!-- <div>
                                        <div class="flex items-center gap-2">
                                            <label class="relative inline-flex items-center cursor-pointer">
                                                <input type="checkbox" @change="$store.webApp.changeTheme" :checked="$store.webApp.isDarkTheme" class="sr-only peer">
                                                <div class="w-7 h-4 bg-gray-300 peer-checked:bg-indigo-900 rounded-full peer transition-colors"></div>
                                                <div class="absolute left-0.5 top-0.5 w-3 h-3 bg-white rounded-full shadow-md transform transition-transform peer-checked:translate-x-3"></div>
                                            </label>
                                        </div>                                   
                                    </div> -->
                                    <!--Language-->
                                    <x-themes.basic.pages.language-button/>
                                    
                                </div>
                                <!--Account-->
                                @guest('account')
                                <a href="{{route('account.login.create')}}" class="button-accent-indigo" x-text="__('form.sign_in')"></a>
                                @endguest
                                
                                @auth('account')
                                <div class=" relative " >
                                    <a href="#" @click.prevent="open=!open" class="flex items-center gap-x-2">
                                        <img class="size-8 rounded-full bg-gray-50" src="{{asset('/assets/avatar.png')}}" alt="">
                                        <p class="text-gray-600">{{auth('account')->user()->fullName}}</p>
                                    </a>
                                    <div x-cloak x-show="open" class="absolute flex flex-col gap-1 right-0 shadow-lg py-2  my-4 rounded-xl bg-white">
                                        <a href="{{route('account.dashboard')}}" class="text-gray-600 font-semibold px-9 py-2 hover:bg-gray-200">Dashboard</a>
                                        <div>
                                            <form action="{{route('logout')}}" method="post">
                                                @csrf
                                                <button type="submit" class="text-red-400 flex items-center w-full justify-end gap-2 px-4 py-2 hover:bg-gray-200 hover:cursor-pointer">
                                                    <p class="font-semibold" x-text="__('form.sign_out')"></p>
                                                    <div class="bg-red-100 p-1 px-2 rounded">
                                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="size-5 text-red-400">
                                                            <path fill-rule="evenodd" d="M3 4.25A2.25 2.25 0 0 1 5.25 2h5.5A2.25 2.25 0 0 1 13 4.25v2a.75.75 0 0 1-1.5 0v-2a.75.75 0 0 0-.75-.75h-5.5a.75.75 0 0 0-.75.75v11.5c0 .414.336.75.75.75h5.5a.75.75 0 0 0 .75-.75v-2a.75.75 0 0 1 1.5 0v2A2.25 2.25 0 0 1 10.75 18h-5.5A2.25 2.25 0 0 1 3 15.75V4.25Z" clip-rule="evenodd" />
                                                            <path fill-rule="evenodd" d="M6 10a.75.75 0 0 1 .75-.75h9.546l-1.048-.943a.75.75 0 1 1 1.004-1.114l2.5 2.25a.75.75 0 0 1 0 1.114l-2.5 2.25a.75.75 0 1 1-1.004-1.114l1.048-.943H6.75A.75.75 0 0 1 6 10Z" clip-rule="evenodd" />
                                                        </svg>
                                                    </div>
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                                @endauth
                                
                            </div>
                            
                        </div>
                        
                    </nav>

                </div>

            </div>
            
            <!--Mobile-->
            <div x-cloak x-description="Mobile menu, show/hide based on menu open state." class="lg:hidden" x-ref="dialog" x-show="open" aria-modal="true">
                <div x-description="Background backdrop, show/hide based on slide-over state." class="fixed bg-gray-500/30 inset-0 z-50"></div>
                
                <div class="fixed inset-y-0 right-0 z-50 w-full overflow-y-auto bg-white px-6 py-2 sm:max-w-sm sm:ring-1 sm:ring-gray-900/10" @click.away="open = false">
                    
                    <div class="flex items-center justify-between">
                        <a href="#" class="-m-1.5 p-1.5">
                            <span class="sr-only">iset</span>
                            <img class="h-12 w-auto" src="{{asset('assets/logo.jpg')}}" alt="">
                        </a>
                        <button type="button" class="-m-2.5 rounded-md p-2.5 text-gray-700" @click="open = false">
                            <span class="sr-only">Close menu</span>
                            <svg class="size-6" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true" data-slot="icon">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12"></path>
                            </svg>
                        </button>
                    </div>
                    
                    <div class="mt-2 flow-root divide-gray-300 divide-y">
                        @auth('account')
                        <a href="{{route('account.dashboard')}}" class="flex pb-4 items-center gap-x-2 ">
                            <img class="size-8 rounded-full bg-gray-50" src="{{asset('/assets/avatar.png')}}" alt="">
                            <p class="text-gray-600">{{auth('account')->user()->fullName}}</p>
                        </a>
                        @endauth
                        <div class="mt-4">
                            <div class="flex justify-end">
                                <x-themes.basic.pages.language-button/>
                            </div>
                            <x-themes.basic.menu-mobile :menu="$menu"></x-themes.basic.menu-mobile>
                        </div>
                        <div class="my-4">
                            @auth('account')
                            
                            <div class="my-4">
                                <form action="{{route('logout')}}" method="post">
                                    @csrf
                                    <button type="submit" class="w-full button-accent-indigo">
                                        <p class="font-semibold" x-text="__('form.sign_out')"></p>
                                    </button>
                                </form>
                            </div>
                            @endauth
                            
                            @guest('account')
                            <div>
                                <a href="{{route('account.login.create')}}" class="button-accent-indigo w-full" x-text="__('form.sign_in')"></a>
                            </div>
                            @endguest
                        </div>
                    </div>
                    
                </div>
                
            </div>
            
        </header>
        
        <!--Body-->
        <div class="relative bg-gray-200/70">
            <div class="mx-auto max-w-7xl">
                {{$slot}}
            </div>
        </div>
        
        <!--Footer-->
        <footer class="bg-gray-100/80 ">
            
            <div class="max-w-7xl p-5 m-auto">
                
                <!--Group-->
                <div class="flex items-start gap-4">
                    <div class="flex gap-2 items-start">

                        <div class="w-12 sm:w-16 shadow-lg rounded-full ">
                            <img class="object-cover rounded-full" src="{{$asosiasi->logo??asset('assets/placeholders/logo.png')}}">
                        </div>

                        <!--Detail-asosiasi-->
                        <div>
                            <!--Main-contact-->
                            <div>
                                <p class="text-2xl text-gray-500 font-semibold">{{$asosiasi->nama}}</p>
                                <div class="flex items-center gap-1">
                                    <div class="bg-gray-400 p-1 rounded text-white">
                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 16 16" fill="currentColor" class="size-4">
                                            <path fill-rule="evenodd" d="m3.855 7.286 1.067-.534a1 1 0 0 0 .542-1.046l-.44-2.858A1 1 0 0 0 4.036 2H3a1 1 0 0 0-1 1v2c0 .709.082 1.4.238 2.062a9.012 9.012 0 0 0 6.7 6.7A9.024 9.024 0 0 0 11 14h2a1 1 0 0 0 1-1v-1.036a1 1 0 0 0-.848-.988l-2.858-.44a1 1 0 0 0-1.046.542l-.534 1.067a7.52 7.52 0 0 1-4.86-4.859Z" clip-rule="evenodd" />
                                        </svg>
                                    </div>
                                    
                                    <p class="text-gray-400">{{$asosiasi->kontak}}</p>
                                </div>
                            </div>

                        </div>

                    </div>

                    <!--Maps-->
                    <div>
                        <div >

                        </div>
                    </div>
                </div>

                <!--Group-2-->
                <div class="py-5">
                    <div x-data class="flex flex-col gap-2 my-4 sm:flex-row sm:divide-x divide-gray-400">
                        <a class="font-semibold text-gray-600 px-2" href="{{route('static.about-us')}}" x-text="__('pages.about_us')"></a>
                        <a class="font-semibold text-gray-600 px-2" href="{{route('static.seminar-webinar.index')}}" x-text="__('pages.sempro')"></a>
                        <a class="font-semibold text-gray-600 px-2" href="{{route('static.articles.index')}}" x-text="__('pages.articles')"></a>
                        <a class="font-semibold text-gray-600 px-2" href="{{route('static.members.index')}}" x-text="__('pages.member')"></a>
                    </div>
                </div>

                <!--Group-3-->
                <div x-cloak x-show="socmed" class="py-5 flex gap-8 border-b border-gray-300">

                    <h3 x-data class="text-lg font-semibold text-gray-500" x-text="__('follow_us')"></h3>

                    <div class="flex gap-4">
                                         
                        <a x-cloak x-show="socmed?.facebook"  :href="socmed?.facebook||'#'">
                            <svg class="w-6" viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path fill-rule="evenodd" clip-rule="evenodd" d="M0 24C0 10.7452 10.7452 0 24 0C37.2548 0 48 10.7452 48 24C48 37.2548 37.2548 48 24 48C10.7452 48 0 37.2548 0 24ZM26.5016 38.1115V25.0542H30.1059L30.5836 20.5546H26.5016L26.5077 18.3025C26.5077 17.1289 26.6192 16.5001 28.3048 16.5001H30.5581V12H26.9532C22.6231 12 21.0991 14.1828 21.0991 17.8536V20.5551H18.4V25.0547H21.0991V38.1115H26.5016Z" fill="black"/>
                            </svg>
                        </a>
                        
                        <a x-cloak x-show="socmed?.instagram"  :href="socmed?.instagram||'#'">
                            <svg class="w-6" viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path fill-rule="evenodd" clip-rule="evenodd" d="M0 24C0 10.7452 10.7452 0 24 0C37.2548 0 48 10.7452 48 24C48 37.2548 37.2548 48 24 48C10.7452 48 0 37.2548 0 24ZM24.0012 11.2C20.5249 11.2 20.0886 11.2152 18.7233 11.2773C17.3606 11.3397 16.4305 11.5555 15.6166 11.872C14.7747 12.1989 14.0606 12.6363 13.3491 13.348C12.6371 14.0595 12.1997 14.7736 11.8717 15.6152C11.5544 16.4294 11.3384 17.3598 11.2771 18.7219C11.216 20.0873 11.2 20.5238 11.2 24.0001C11.2 27.4764 11.2155 27.9114 11.2773 29.2767C11.34 30.6394 11.5557 31.5695 11.872 32.3834C12.1992 33.2253 12.6365 33.9394 13.3483 34.6509C14.0595 35.3629 14.7736 35.8013 15.615 36.1283C16.4294 36.4448 17.3598 36.6605 18.7222 36.7229C20.0876 36.7851 20.5236 36.8003 23.9996 36.8003C27.4762 36.8003 27.9111 36.7851 29.2765 36.7229C30.6391 36.6605 31.5703 36.4448 32.3848 36.1283C33.2264 35.8013 33.9394 35.3629 34.6506 34.6509C35.3626 33.9394 35.8 33.2253 36.128 32.3837C36.4427 31.5695 36.6587 30.6391 36.7227 29.277C36.784 27.9116 36.8 27.4764 36.8 24.0001C36.8 20.5238 36.784 20.0876 36.7227 18.7222C36.6587 17.3595 36.4427 16.4294 36.128 15.6155C35.8 14.7736 35.3626 14.0595 34.6506 13.348C33.9386 12.636 33.2266 12.1987 32.384 11.872C31.5679 11.5555 30.6373 11.3397 29.2746 11.2773C27.9092 11.2152 27.4746 11.2 23.9972 11.2H24.0012Z" fill="black"/>
                                <path fill-rule="evenodd" clip-rule="evenodd" d="M22.8529 13.5067C23.1937 13.5062 23.574 13.5067 24.0012 13.5067C27.4188 13.5067 27.8239 13.519 29.1735 13.5803C30.4215 13.6374 31.0989 13.8459 31.5501 14.0211C32.1474 14.2531 32.5733 14.5304 33.021 14.9784C33.469 15.4264 33.7464 15.8531 33.9789 16.4505C34.1541 16.9011 34.3629 17.5785 34.4197 18.8265C34.481 20.1758 34.4944 20.5812 34.4944 23.9972C34.4944 27.4132 34.481 27.8186 34.4197 29.1679C34.3626 30.4159 34.1541 31.0933 33.9789 31.5439C33.7469 32.1413 33.469 32.5666 33.021 33.0144C32.573 33.4624 32.1477 33.7397 31.5501 33.9717C31.0994 34.1477 30.4215 34.3557 29.1735 34.4128C27.8242 34.4741 27.4188 34.4874 24.0012 34.4874C20.5833 34.4874 20.1782 34.4741 18.8289 34.4128C17.5809 34.3552 16.9035 34.1466 16.4521 33.9714C15.8547 33.7394 15.428 33.4621 14.98 33.0141C14.532 32.5661 14.2547 32.1405 14.0222 31.5429C13.847 31.0922 13.6382 30.4149 13.5814 29.1669C13.52 27.8175 13.5078 27.4122 13.5078 23.994C13.5078 20.5758 13.52 20.1726 13.5814 18.8233C13.6384 17.5753 13.847 16.8979 14.0222 16.4467C14.2542 15.8494 14.532 15.4227 14.98 14.9747C15.428 14.5267 15.8547 14.2494 16.4521 14.0168C16.9033 13.8408 17.5809 13.6328 18.8289 13.5755C20.0097 13.5222 20.4673 13.5062 22.8529 13.5035V13.5067ZM30.8338 15.632C29.9858 15.632 29.2978 16.3193 29.2978 17.1675C29.2978 18.0155 29.9858 18.7035 30.8338 18.7035C31.6818 18.7035 32.3698 18.0155 32.3698 17.1675C32.3698 16.3195 31.6818 15.632 30.8338 15.632ZM24.0012 17.4267C20.371 17.4267 17.4278 20.37 17.4278 24.0001C17.4278 27.6303 20.371 30.5722 24.0012 30.5722C27.6314 30.5722 30.5735 27.6303 30.5735 24.0001C30.5735 20.37 27.6314 17.4267 24.0012 17.4267Z" fill="black"/>
                                <path fill-rule="evenodd" clip-rule="evenodd" d="M24.0012 19.7334C26.3575 19.7334 28.2679 21.6436 28.2679 24.0001C28.2679 26.3564 26.3575 28.2668 24.0012 28.2668C21.6446 28.2668 19.7345 26.3564 19.7345 24.0001C19.7345 21.6436 21.6446 19.7334 24.0012 19.7334Z" fill="black"/>
                            </svg>
                        </a>
                        
                        <a x-cloak x-show="socmed?.twitter"  :href="socmed?.twitter||'#'">
                            <svg class="w-6" viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path fill-rule="evenodd" clip-rule="evenodd" d="M0 24C0 10.7452 10.7452 0 24 0C37.2548 0 48 10.7452 48 24C48 37.2548 37.2548 48 24 48C10.7452 48 0 37.2548 0 24ZM23.2812 19.5075L23.3316 20.338L22.4922 20.2363C19.4369 19.8465 16.7677 18.5245 14.5013 16.3043L13.3934 15.2027L13.108 16.0162C12.5036 17.8296 12.8897 19.7448 14.1488 21.0328C14.8203 21.7446 14.6692 21.8463 13.5109 21.4226C13.108 21.287 12.7554 21.1854 12.7219 21.2362C12.6044 21.3548 13.0073 22.8971 13.3262 23.5072C13.7627 24.3546 14.6524 25.1851 15.6261 25.6766L16.4487 26.0664L15.475 26.0833C14.5349 26.0833 14.5013 26.1003 14.6021 26.4562C14.9378 27.5578 16.264 28.7272 17.7413 29.2357L18.7822 29.5916L17.8756 30.1339C16.5326 30.9135 14.9546 31.3542 13.3766 31.3881C12.6211 31.405 12 31.4728 12 31.5237C12 31.6931 14.0481 32.6422 15.24 33.0151C18.8157 34.1167 23.063 33.6422 26.2526 31.7609C28.5189 30.422 30.7852 27.7612 31.8428 25.1851C32.4136 23.8123 32.9844 21.304 32.9844 20.1007C32.9844 19.3211 33.0347 19.2194 33.9748 18.2872C34.5288 17.7449 35.0492 17.1517 35.15 16.9822C35.3178 16.6602 35.3011 16.6602 34.4449 16.9483C33.018 17.4568 32.8165 17.389 33.5216 16.6263C34.042 16.084 34.6631 15.101 34.6631 14.8129C34.6631 14.762 34.4113 14.8468 34.1259 14.9993C33.8238 15.1688 33.1523 15.423 32.6486 15.5756L31.7421 15.8637L30.9195 15.3044C30.4663 14.9993 29.8283 14.6604 29.4926 14.5587C28.6364 14.3214 27.327 14.3553 26.5548 14.6265C24.4563 15.3891 23.1301 17.3551 23.2812 19.5075Z" fill="black"/>
                            </svg>
                        </a>
                        
                        <a x-cloak x-show="socmed?.linkedin"  :href="socmed?.linkedin||'#'">
                            <svg class="w-6"  viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path fill-rule="evenodd" clip-rule="evenodd" d="M0 24C0 10.7452 10.7452 0 24 0C37.2548 0 48 10.7452 48 24C48 37.2548 37.2548 48 24 48C10.7452 48 0 37.2548 0 24ZM16.9605 19.8778H11.5216V36.2196H16.9605V19.8778ZM17.3188 14.8227C17.2835 13.2204 16.1377 12 14.277 12C12.4164 12 11.2 13.2204 11.2 14.8227C11.2 16.3918 12.3805 17.6473 14.2064 17.6473H14.2412C16.1377 17.6473 17.3188 16.3918 17.3188 14.8227ZM36.5754 26.8497C36.5754 21.8303 33.8922 19.4941 30.3131 19.4941C27.4254 19.4941 26.1326 21.0802 25.4107 22.1929V19.8783H19.9711C20.0428 21.4117 19.9711 36.22 19.9711 36.22H25.4107V27.0934C25.4107 26.605 25.446 26.1178 25.5898 25.7681C25.9829 24.7924 26.8779 23.7822 28.3805 23.7822C30.3494 23.7822 31.1365 25.2807 31.1365 27.4767V36.2196H36.5752L36.5754 26.8497Z" fill="black"/>
                            </svg>
                        </a>
                        
                        <a x-cloak x-show="socmed?.youtube" :href="socmed?.youtube||'#'">
                            <svg class="w-6"  viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path fill-rule="evenodd" clip-rule="evenodd" d="M0 24C0 10.7452 10.7452 0 24 0C37.2548 0 48 10.7452 48 24C48 37.2548 37.2548 48 24 48C10.7452 48 0 37.2548 0 24ZM36.265 18.0732C35.9706 16.9422 35.1031 16.0516 34.0016 15.7493C32.0054 15.2 24 15.2 24 15.2C24 15.2 15.9946 15.2 13.9983 15.7493C12.8967 16.0516 12.0292 16.9422 11.7348 18.0732C11.2 20.123 11.2 24.4 11.2 24.4C11.2 24.4 11.2 28.6768 11.7348 30.7268C12.0292 31.8578 12.8967 32.7484 13.9983 33.0508C15.9946 33.6 24 33.6 24 33.6C24 33.6 32.0054 33.6 34.0016 33.0508C35.1031 32.7484 35.9706 31.8578 36.265 30.7268C36.8 28.6768 36.8 24.4 36.8 24.4C36.8 24.4 36.8 20.123 36.265 18.0732Z" fill="black"/>
                                <path fill-rule="evenodd" clip-rule="evenodd" d="M21.6 28.8V20.8L28 24.8001L21.6 28.8Z" fill="black"/>
                            </svg>
                        </a>
                        
                    </div>

                </div>
                
                <!--Copyright-->
                <div class="flex flex-col sm:flex-row gap-3 justify-center m-10 items-center">
                    <p class="text-gray-700 sm:text-lg">&copy; Copyright {{now()->year}} {{$asosiasi->nama}}.</p>
                    <div x-data>
                        <select x-model="$store.webApp.lang" @input="$store.webApp.changeLang($el.value)">
                            <option value="id">Indonesia</option>
                            <option value="en">English</option>
                        </select>
                    </div>
                </div>
                
            </div>
        </footer>
        
    </div>

</x-layouts.default>

<script>
    document.addEventListener('alpine:init',()=>{
        Alpine.data('rootController',(webAsosiasi)=>({
            webAsosiasi,
            socmed:null,
            init()
            {
                if(this.webAsosiasi?.socmed)
                {
                    this.socmed = JSON.parse(this.webAsosiasi?.socmed).socmed
                    
                }
                
            }
        }))
        Alpine.data('oneTapLogin',()=>({
            routes:{
                "google.one-tap":"/google-one-tap-login"
            },
            init(){
                window.google?.accounts.id.initialize({
                    client_id: '267022758127-d8m2v4vr3nj8737q3618chka0chjarp6.apps.googleusercontent.com',
                    callback: (response) => this.handleCredentialResponse(response),
                });
                
                window.google?.accounts.id.prompt();
                
            },
            async handleCredentialResponse(response)
            {
                let form = new FormData;

                form.append('credential',response.credential)
                
                api.post(this.routes['google.one-tap'],form)
                .catch(Res.statusCode(302,(f)=>{                    
                    window.location.href = f.response.data.message
                }))
            }
        }))
    })
</script>