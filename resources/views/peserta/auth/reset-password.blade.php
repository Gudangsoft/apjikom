<x-layouts.default>
    <div x-data="resetPassword" class="max-w-md mx-auto p-2 px-3">
        <header>
            <a href="/" class="p-1.5 block">
                <span class="sr-only">iset</span>
                <img alt="Your Company" class="h-8" src="{{asset('assets/logo.jpg')}}">
            </a>
            <h2 class="mt-8 text-2xl/9 font-bold tracking-tight text-gray-900" x-text="__('reset_password.title')"></h2>
            <p class="mt-2">
                <p class="leading-4 text-sm/6  text-gray-500" x-text="__('reset_password.subtitle')"></p>
            </p>
        </header>

        <section class="flex flex-col gap-4 mt-4 relative p-2"> 
            
            <!--Loading-resetPassword-->
            
            <div x-cloak x-show="load.resetPassword">
                <x-themes.basic.loading-content></x-themes.basic.loading-content>
            </div>

            <form class="flex flex-col gap-1" x-ref="resetPasswordForm">
                <input type="hidden" x-model="data.email" >
                <input type="hidden" x-model="data.token" >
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

                <!--Error-validation-->
                <div>   
                    
                    <!--Alert-->
                    <div x-cloak x-show="forms.errorForm">
                        <x-themes.basic.alert-form></x-themes.basic.alert-form>
                    </div>
                    
                </div>

                <div x-cloak x-show="data.email!=='' && data.token!==''" >
                    <button class="button-accent-indigo w-full" @click.prevent="resetNow" x-text="__('reset_password.reset')"></button>
                </div>
            </form>
        </section>

    </div>

</x-layouts.default>
<script>
    document.addEventListener('alpine:init',()=>{
        Alpine.data('resetPassword',()=>({
            routes:{
                "password.update":"/reset-password",
                "peserta.login.create":"/login"
             },
            init()
            {
                this.initVar()
            },
            initVar()
            {
                this.data={
                    "email":"{{$request->email}}",
                    "token":"{{$request->token}}",
                    "password":"",
                    "password_confirmation":""
                }
            },
            forms:FormRequest(['password','password_confirmation']),
            load:Loader(['resetPassword']),
            resetNow(){

                this.forms.bind(this.$refs.resetPasswordForm);

                const passwordSchema = z
                        .string()
                        .min(8, 'Password must be at least 8 characters')
                        .regex(/[a-z]/, 'Password must contain at least one lowercase letter')
                        .regex(/[A-Z]/, 'Password must contain at least one uppercase letter')
                        .regex(/[0-9]/, 'Password must contain at least one number')
                        .regex(/[^a-zA-Z0-9]/, 'Password must contain at least one symbol');

                const schema = z.object({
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

                this.data.password = result.data.password
                this.data.password_confirmation = result.data.password_confirmation
                
                let form = this.forms.done(this.data);
                
                this.load.toggle('resetPassword')

                api.post(this.routes['password.update'],form)
                .then(Res.statusCode(200,(e)=>{
                    notification('',e.data.message)
                    setTimeout(() => {
                        window.location.replace(this.routes['peserta.login.create'])
                    }, 500);
                }))
                .catch(Res.errorValidation((error)=>this.forms.checkResponse(error.errors)))
                .finally(()=>{
                    this.load.toggle('resetPassword')
                })
            }
        }))
    })
</script>