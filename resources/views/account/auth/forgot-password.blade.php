<x-layouts.default>
    <div x-data="forgotPassword" class="max-w-md mx-auto p-2 px-3">

        <header>
            <a href="/" class="p-1.5 block">
                <span class="sr-only">iset</span>
                <img alt="Your Company" class="h-20" src="{{asset('assets/logo.jpg')}}">
            </a>
            <h2 class="mt-2 text-2xl/9 font-bold tracking-tight text-gray-900" x-text="__('forgot_password.title')"></h2>
            <p class="mt-2 flex">
                <p class="mt-2 text-sm/6 text-gray-500">
                    <span x-text="__('forgot_password.subtitle')"></span>
                    <a href="{{route('account.login.create')}}" class="font-semibold text-indigo-600 hover:text-indigo-500" x-text="__('return_to')+' Login'"></a>
                </p>
            </p>
        </header>

        <section class="flex flex-col gap-4 mt-4"> 
            <form x-ref="forgotPasswordForm" action="/forgot-password" method="post" class="flex flex-col gap-1">
                {{csrf_field()}}
                <div>
                    <label for="email" class="block text-sm/6 font-medium text-gray-900" x-text="__('form.field.email')"></label>
                    <div class="mt-2">
                        <input type="text" name="email" x-model="forms.field.email" id="email" class="input">
                    </div>
                </div>
                
                <!--Error-validation-->
                <div>   


                    <div x-cloak x-show="!forms.errorForm">
                        <x-themes.basic.validation-error></x-themes.basic.validation-error>
                    </div>
                    
                    <!--Alert-->
                    <div x-cloak x-show="forms.errorForm">
                        <x-themes.basic.alert-form></x-themes.basic.alert-form>
                    </div>
                    
                </div>

                <div>
                    <button @click.prevent="send" :disabled="forms.field.email==''" class="button-accent-indigo w-full" x-text="__('sent')"></button>
                </div>
            </form>

            @if(session('status'))
            <div class="p-3 bg-green-100 rounded text-green-900 text-sm">
                <p>{{session('status')}}</p>
            </div>
            @endif
            
        </section>
    </div>
</x-layouts.default>

<script>
    document.addEventListener('alpine:init',()=>{
        Alpine.data('forgotPassword',()=>({
            forms:FormRequest(['email']),
            send()
            {
                this.forms.bind(this.$refs.forgotPasswordForm)

                const schema = z.object({
                    email:savedSchema.emailSchema
                }).strict();

                this.forms.bindSchema(schema)

                this.forms.execute()
                .then(()=>this.$refs.forgotPasswordForm.submit())
            }
        }))
    })
</script>