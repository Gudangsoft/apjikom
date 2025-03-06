<x-layouts.default>
    <div class="max-w-md m-auto">
        <h1>Login Superuser</h1>
        <div>
            <form class="flex flex-col" action="{{route('super.login.store')}}" method="post">
                @csrf
                <div class="flex w-1/2 gap-2 my-8 flex-col m-auto">
                    <input type="text" name="username" placeholder="username">
                    <input type="password" name="password" placeholder="password">
                </div>
                <input type="submit" value="login" class="button my-2">
            </form>
        </div>
        <div>

        </div>
    </div>
</x-layouts.default>
