<x-layouts.default>
    
    <div x-data="register" class="flex min-h-screen">
        <div class="flex flex-1 flex-col justify-center px-4 py-2 sm:px-6 lg:flex-none lg:px-10 xl:px-24 relative">

            <!--Loading-register-->

            <div x-cloak x-show="load.register">
                <x-themes.basic.loading-content></x-themes.basic.loading-content>
            </div>

            <div class="mx-auto w-full max-w-sm lg:w-96">
                <div>
                    <img class="h-10 w-auto" src="{{asset('assets/logo.jpg')}}" alt="Your Company">
                    <h2 class="mt-8 text-2xl/9 font-bold tracking-tight text-gray-900" x-text="__('register.title')"></h2>
                    <p class="mt-2 text-sm/6 text-gray-500">
                        <span x-text="__('register.subtitle')"></span>
                        <a href="{{route('peserta.login.index')}}" class="font-semibold text-indigo-600 hover:text-indigo-500">Login</a>
                    </p>
                </div>
                
                <div class="mt-5">

                    <div>
                        <form x-ref="register" class="space-y-6">
                            <div>
                                <label for="name" class="block text-sm/6 font-medium text-gray-900" x-text="__('form.field.name')"></label>
                                <div class="mt-2">
                                    <input type="text" x-model="forms.field.name" id="name"  class="input">
                                </div>
                            </div>
                            
                            <div>
                                <label for="email" class="block text-sm/6 font-medium text-gray-900" x-text="__('form.field.email')"></label>
                                <div class="mt-2">
                                    <input type="email" x-model="forms.field.email" id="email" class="input">
                                </div>
                            </div>
                            
                            <div>
                                <label for="password" class="block text-sm/6 font-medium text-gray-900">Password</label>
                                <div class="mt-2">
                                    <input type="password" x-model="forms.field.password" id="password" class="input">
                                </div>
                            </div>
                            <div>
                                <label for="password_confirmation" class="block text-sm/6 font-medium text-gray-900" x-text="__('repeat')+' Password'"></label>
                                <div class="mt-2">
                                    <input type="password" x-model="forms.field.password_confirmation" id="password_confirmation"  class="input">
                                </div>
                            </div>
                            
                            <div class="flex">
                                <div class="flex flex-grow gap-2">
                                    <img class="outline-1 outline-gray-300 rounded" x-ref="captchaImage" src="{{ Captcha::src('math');}}" alt="captcha"> 
                                    <button @click.prevent="reloadCaptcha" class="hover:cursor-pointer">
                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="size-5">
                                            <path fill-rule="evenodd" d="M15.312 11.424a5.5 5.5 0 0 1-9.201 2.466l-.312-.311h2.433a.75.75 0 0 0 0-1.5H3.989a.75.75 0 0 0-.75.75v4.242a.75.75 0 0 0 1.5 0v-2.43l.31.31a7 7 0 0 0 11.712-3.138.75.75 0 0 0-1.449-.39Zm1.23-3.723a.75.75 0 0 0 .219-.53V2.929a.75.75 0 0 0-1.5 0V5.36l-.31-.31A7 7 0 0 0 3.239 8.188a.75.75 0 1 0 1.448.389A5.5 5.5 0 0 1 13.89 6.11l.311.31h-2.432a.75.75 0 0 0 0 1.5h4.243a.75.75 0 0 0 .53-.219Z" clip-rule="evenodd" />
                                          </svg>
                                          
                                    </button>    
                                </div>
                                <div>
                                    <div>
                                        <input type="text" x-model="captcha" placeholder="Captcha" class="block w-full rounded-md bg-white px-3 py-1.5 text-base text-gray-900 outline-1 -outline-offset-1 outline-gray-300 placeholder:text-gray-400 focus:outline-2 focus:-outline-offset-2 focus:outline-indigo-600 sm:text-sm/6">                       
                                    </div>
                                </div>
                            </div>

                            <!--Alert-->
                            <div x-cloak x-show="forms.errorForm">
                                <x-themes.basic.alert-form></x-themes.basic.alert-form>
                            </div>
                            
                            <div>
                                <button @click.prevent="registerUser" :disabled="captcha==''" class="flex w-full justify-center rounded-md bg-indigo-600 px-3 py-1.5 text-sm/6 font-semibold text-white shadow-xs hover:bg-indigo-500 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600 hover:cursor-pointer" x-text="__('form.sign_in')"></button>
                            </div>
                        </form>
                    </div>
                    
                    <div class="mt-10">
                        <div class="relative">
                            <div class="absolute inset-0 flex items-center" aria-hidden="true">
                                <div class="w-full border-t border-gray-200"></div>
                            </div>
                            <div class="relative flex justify-center text-sm/6 font-medium">
                                <span class="bg-white px-6 text-gray-900"></span>
                            </div>
                        </div>
                        
                    </div>
                </div>
            </div>
        </div>
        <div class="relative hidden w-0 flex-1 lg:block">
            <img class="absolute inset-0 size-full object-cover" src="{{asset('assets/cover-login.jpg')}}" alt="">
        </div>
    </div>
    
</x-layouts.default>

<script>
    document.addEventListener('alpine:init',()=>{
        Alpine.data('register',()=>({
            routes:{
                "register":"/register",
                "login":"/login"
            },
            forms:FormRequest(['name','email','password','password_confirmation']),
            captcha:'',
            load:Loader(['register']),
            reloadCaptcha()
            {
                this.$refs.captchaImage.src = "{{ captcha_src('math') }}" + "?" + Math.random();   
            },
            registerUser()
            {
                this.forms.bind(this.$refs.register)

                const passwordSchema = z
                        .string()
                        .min(8, 'Password must be at least 8 characters')
                        .regex(/[a-z]/, 'Password must contain at least one lowercase letter')
                        .regex(/[A-Z]/, 'Password must contain at least one uppercase letter')
                        .regex(/[0-9]/, 'Password must contain at least one number')
                        .regex(/[^a-zA-Z0-9]/, 'Password must contain at least one symbol');

                const schema = z.object({
                    name:z.string().min(3).max(100).refine(..._o.values(cz.fullName)),
                    email:z.string().max(255).email(),
                    password:passwordSchema,
                    password_confirmation:z.string()
                })
                .strict()
                .superRefine((data, ctx) => {
                    if (data.password !== data.password_confirmation) {
                        ctx.addIssue({
                            path: ['password_confirmation'],
                            code: z.ZodIssueCode.custom,
                            message: 'Passwords do not match',
                        });
                    }});               

                const result = schema.safeParse(this.forms.field)                

                if(!result.success)
                {                                                           
                    return this.forms.check(result.error.flatten().fieldErrors)
                }      

                let cleanData = {...result.data,
                    "captcha":this.captcha
                }
                                
                let form = this.forms.done(cleanData) 

                this.load.toggle('register')

                api.post(this.routes['register'],form)
                .then(Res.statusCode(201,()=>{
                    notification(__('account_created'),__('account_greeting'))
                    setTimeout(() => {
                        window.location.replace(this.routes['login'])
                    }, 1000);
                }))
                .catch(Res.errorValidation((error)=>this.forms.checkResponse(error.errors)))
                .finally(()=>{
                    this.reloadCaptcha()
                    this.load.toggle('register')
                })

                
            }
        }))
    })
</script>