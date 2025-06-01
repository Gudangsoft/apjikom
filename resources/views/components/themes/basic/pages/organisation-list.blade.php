<div x-data="{limit:{{$limit??0}}}" class="flex flex-col gap-2" x-data>
    <template x-for="(data,asosiasiIndex) in {{$asosiasi}}">
        <div class="flex flex-col sm:justify-start sm:flex-row sm:items-start gap-2">
            <div x-cloak  x-show="limit === 0 || asosiasiIndex < limit" class="flex gap-1">
                <x-themes.basic.pages.avatar-default :image="'data?.logo'" :default="'app.organisationImage'" :title="'data?.nama'">
                    @if(isset($content))
                    @slot('content')
                        {{$content}}
                    @endslot
                    @endif
                </x-themes.basic.pages.avatar-default>
            </div>
        </div>
    </template>
</div>