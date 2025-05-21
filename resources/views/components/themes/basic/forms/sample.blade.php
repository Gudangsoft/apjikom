<div x-data="{config:{open:false,search:'',combo:null}}" @click.outside="config=$store.sample.reset(config)">
        <div class="relative">
            <input x-model="config.search" @input.debounce100ms="config.combo=$store.sample.select({{$url}})" type="text" class="input">
            <div x-cloak x-show="config.combo" class="border mt-1 rounded">
                <ul class="flex flex-col gap-1">
                    <template x-for="x in config.combo">
                        <li>
                            <button @click="$dispatch('a','hello')" class="w-full p-1 hover:bg-gray-100 hover:cursor-pointer text-start" x-text="x[{{$key}}]"></button>
                        </li>
                    </template>

                </ul>
            </div>
        </div>
</div>