<!--Noticer-->
<div class="flex flex-col gap-2">
    @if(Noticer::hasNotice())
        <x-themes.basic.noticer.message></x-themes.basic.noticer.message>
    @endif

    @if(Noticer::pesertaNotVerified())
        <x-themes.basic.noticer.unverified-peserta></x-themes.basic.noticer.unverified-peserta>
    @endif
</div>