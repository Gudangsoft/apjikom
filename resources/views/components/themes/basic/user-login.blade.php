
<div x-data="loginUser" class="flex flex-col bg-white">
    
    <div class="flex min-h-full flex-1 flex-col justify-center px-6 py-12 lg:px-8">
        <div class="sm:mx-auto sm:w-full sm:max-w-sm">
            <a href="/">
                <img class="mx-auto h-10 w-auto" src="{{asset('assets/logo.jpg')}}" alt="Your Company">
            </a>
            <h2 class="mt-10 text-center text-2xl/9 font-bold tracking-tight text-gray-900" x-text="__('login.title')"></h2>
        </div>
        
        <div class="mt-10 sm:mx-auto sm:w-full sm:max-w-sm">
            <form x-ref="userLogin" class="space-y-6" action="{{$action}}" method="POST">
                @csrf
                <div>
                    <label for="username" class="block text-sm/6 font-medium text-gray-900" x-text="__('form.field.username')"></label>
                    <div class="mt-2">
                        <input type="text" x-model="forms.field.username" name="username" id="username" class="input">
                    </div>
                </div>
                
                <div>
                    <div class="flex items-center justify-between">
                        <label for="password" class="block text-sm/6 font-medium text-gray-900" x-text="__('form.field.password')"></label>
                    </div>
                    <div class="mt-2">
                        <input type="password" x-model="forms.field.password" name="password" id="password" class="input">
                    </div>
                </div>

                <!--Error-validation-->
                <div>   
                    
                    <x-themes.basic.validation-error></x-themes.basic.validation-error>
                    
                    <!--Alert-->
                    <div x-cloak x-show="forms.errorForm">
                        <x-themes.basic.alert-form></x-themes.basic.alert-form>
                    </div>
                    
                </div>
                
                <div>
                    <button @click.prevent="login" type="submit" class="button-accent-indigo w-full" x-text="__('form.sign_in')"></button>
                </div>
            </form>
            @if(request()->routeIs('admin.login.create'))
            <p class="mt-10 text-center text-sm/6 text-gray-500" x-text="__('login.info')"></p>
            @endif
        </div>
    </div>
    
</div>

<script>
    document.addEventListener('alpine:init',()=>{
        Alpine.data('loginUser',()=>({
            forms:FormRequest(['username','password']),
            login(){
                this.forms.bind(this.$refs.userLogin)

                const schema = z.object({
                    username:z.string().min(2).max(50).refine(..._o.values(cz.alphaDash)),
                    password:z.string().min(1).max(255)
                }).strict();

                const result = schema.safeParse(this.forms.cleanField())

                if(!result.success)
                {                                       
                    return this.forms.check(result.error.flatten().fieldErrors)
                } 

                this.$refs.userLogin.submit()

            }
        }))
    })
</script>