<!--Noticer-->
<div class="flex flex-col gap-2">
    @if(Noticer::hasNotice())
        <x-themes.basic.noticer.message/>
    @endif

    @if(Noticer::accountNotVerified())
        <x-themes.basic.noticer.unverified-account/>
    @endif
</div>