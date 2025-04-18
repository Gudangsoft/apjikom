<x-themes.basic.dashboard :menu="$menu">
<div x-data="dashboardPeserta">
    <div class="bg-red-100 outline-1 outline-red-200 p-3 rounded " x-cloak x-show="!userVerified">
        <p class="text-red-900">
            <span x-text="__('verify_email.notification')"> </span>
            <button @click="resendVerify" class="button-optional underline text-red-900!" x-text="__('verify_email.link')"></button>
        </p>
    </div>
    <h1>Peserta User</h1>
</div>
</x-themes.basic.dashboard>
<script>
    document.addEventListener('alpine:init',()=>{
        Alpine.data('dashboardPeserta',()=>({
            routes:{
                "verification.send":"/email/verification-notification"
            },
            userVerified:"{{auth('peserta')->user()->hasVerifiedEmail()}}",
            resendVerify()
            {
                api.post(this.routes['verification.send'])
                .then(Res.statusCode(202,()=>{
                    notification(__('email_sended'),__('check_email'))
                }))
            }
        }))
    })
</script>