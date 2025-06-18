@push('heads')
<link rel="icon" href="{{$asosiasi->logo??asset('assets/placeholders/logo.png')}}">
<meta name="description" content="{{$asosiasi->nama}}">
<meta name="keywords" content="{{$asosiasi->nama}}">
<title>{{$asosiasi->nama??env('APP_NAME')}}</title>
@endpush
<x-layouts.default>
    
    <div class="bg-white">

    <!--Google-->

    @guest('account')

    <div x-data="oneTapLogin"></div>

    @endguest

        <!--Header-->
        <header x-data="{ open: false }" @keydown.window.escape="open = false" class="absolute inset-x-0 top-0 z-50">


            <!--Desktop-->
            <div class="bg-white fixed right-0 left-0 top-0">

                <div class="p-1">
                    <nav class="flex items-center px-4 justify-between lg:justify-start" aria-label="Global">

                        <a href="/" class="-m-1.5 p-1.5">
                            <span class="sr-only">{{env('APP_NAME')}}</span>
                            <img class="h-12 sm:h-14 rounded-md rounded w-auto" src="{{$asosiasi->logo??asset('assets/placeholders/logo.png')}}">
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
                                    <div class="flex gap-1">
                                        <div class="bg-gray-200 text-gray-600 p-1 rounded">
                                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="size-5">
                                                <path fill-rule="evenodd" d="M18 10a8 8 0 1 1-16 0 8 8 0 0 1 16 0Zm-1.5 0a6.5 6.5 0 1 1-11-4.69v.447a3.5 3.5 0 0 0 1.025 2.475L8.293 10 8 10.293a1 1 0 0 0 0 1.414l1.06 1.06a1.5 1.5 0 0 1 .44 1.061v.363a1 1 0 0 0 .553.894l.276.139a1 1 0 0 0 1.342-.448l1.454-2.908a1.5 1.5 0 0 0-.281-1.731l-.772-.772a1 1 0 0 0-1.023-.242l-.384.128a.5.5 0 0 1-.606-.25l-.296-.592a.481.481 0 0 1 .646-.646l.262.131a1 1 0 0 0 .447.106h.188a1 1 0 0 0 .949-1.316l-.068-.204a.5.5 0 0 1 .149-.538l1.44-1.234A6.492 6.492 0 0 1 16.5 10Z" clip-rule="evenodd" />
                                            </svg>                                
                                        </div>
                                        <div class="divide-x divide-gray-300">
                                            <button @click="$store.webApp.changeLang('en')" :class="$store.webApp.lang=='en'&&'underline font-semibold text-gray-900'" class="px-2 hover:cursor-pointer text-gray-500">En</button>
                                            <button @click="$store.webApp.changeLang('id')" :class="$store.webApp.lang=='id'&&'underline font-semibold text-gray-900'" class="px-2 hover:cursor-pointer text-gray-500">Id</button>
                                        </div>
                                    </div>
                                    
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
                       <x-themes.basic.menu-mobile :menu="$menu"></x-themes.basic.menu-mobile>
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
        
        <div class="relative">
            <div class="mx-auto max-w-7xl">
                <div class="relative z-10 pt-14 lg:w-full lg:max-w-2xl">
                    <svg class="absolute inset-y-0 right-8 hidden h-full w-80 translate-x-1/2 transform fill-white lg:block" viewBox="0 0 100 100" preserveAspectRatio="none" aria-hidden="true">
                        <polygon points="0,0 90,0 50,100 0,100"></polygon>
                    </svg>
                    
                    <div class="relative px-6 py-32 sm:py-40 lg:px-8 lg:py-6 lg:pr-0">
                        <div class="mx-auto max-w-2xl lg:mx-0 lg:max-w-xl">
                            <div class="hidden sm:mb-10 sm:flex">
                                <div class="relative rounded-full px-3 py-1 text-sm/6 text-gray-500 ring-1 ring-gray-900/10 hover:ring-gray-900/20">
                                   INDONESIAN SOCIETY OF ENGINEERING AND TECHNOLOGY <a href="#" class="font-semibold whitespace-nowrap text-indigo-600"><span class="absolute inset-0" aria-hidden="true"></span>ISET <span aria-hidden="true">→</span></a>
                                </div>
                            </div>
                            <h1 class="text-5xl font-semibold tracking-tight text-pretty text-gray-900 sm:text-7xl">Data to enrich your business</h1>
                            <p class="mt-8 text-lg font-medium text-pretty text-gray-500 sm:text-xl/8">Anim aute id magna aliqua ad ad non deserunt sunt. Qui irure qui lorem cupidatat commodo. Elit sunt amet fugiat veniam occaecat fugiat aliqua.</p>
                            <div class="mt-10 flex items-center gap-x-6">
                                <!-- <a href="#" class="rounded-md bg-indigo-600 px-3.5 py-2.5 text-sm font-semibold text-white shadow-xs hover:bg-indigo-500 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600">Daftar Segera</a>                             -->
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="bg-gray-50 lg:absolute lg:inset-y-0 lg:right-0 lg:w-1/2">
                <img class="aspect-3/2 object-cover lg:aspect-auto lg:size-full" src="https://images.unsplash.com/photo-1483389127117-b6a2102724ae?ixlib=rb-4.0.3&amp;ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&amp;auto=format&amp;fit=crop&amp;w=1587&amp;q=80" alt="">
            </div>
        </div>
    </div>

</x-layouts.default>

<script>
    document.addEventListener('alpine:init',()=>{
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