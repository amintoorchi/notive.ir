<x-layouts::auth :title="'فراموشی رمز عبور'">
    <div dir="rtl" class="flex flex-col gap-6 text-right">
        <x-auth-header
            title="فراموشی رمز عبور"
            description="ایمیل خود را وارد کنید تا لینک بازیابی رمز عبور برای شما ارسال شود."
        />

        {{-- Session Status --}}
        <x-auth-session-status class="text-center" :status="session('status')" />

        <form method="POST" action="{{ route('password.email') }}" class="flex flex-col gap-6">
            @csrf

            {{-- Email Address --}}
            <flux:input
                name="email"
                label="آدرس ایمیل"
                type="email"
                required
                autofocus
                autocomplete="email"
                placeholder="email@example.com"
            />

            <flux:button
                variant="primary"
                type="submit"
                class="w-full"
                data-test="email-password-reset-link-button"
            >
                ارسال لینک بازیابی رمز عبور
            </flux:button>
        </form>

        <div class="flex items-center justify-center gap-1 text-center text-sm text-zinc-400">
            <span>یا بازگشت به</span>
            <flux:link :href="route('login')" wire:navigate>
                ورود به حساب کاربری
            </flux:link>
        </div>
    </div>
</x-layouts::auth>
