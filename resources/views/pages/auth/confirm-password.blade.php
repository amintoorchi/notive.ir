<x-layouts::auth :title="__('تأیید رمز عبور')">
    <div dir="rtl" class="flex flex-col gap-6 text-right">

        <x-auth-header
            title="تأیید رمز عبور"
            description="این بخش از برنامه محافظت شده است. برای ادامه، لطفاً رمز عبور خود را وارد کنید."
        />

        <x-auth-session-status class="text-center" :status="session('status')" />

        <form
            method="POST"
            action="{{ route('password.confirm.store') }}"
            class="flex flex-col gap-6"
        >
            @csrf

            <flux:input
                name="password"
                label="رمز عبور"
                type="password"
                required
                autofocus
                autocomplete="current-password"
                placeholder="رمز عبور خود را وارد کنید"
                viewable
            />

            <flux:button
                variant="primary"
                type="submit"
                class="w-full"
                data-test="confirm-password-button"
            >
                تأیید و ادامه
            </flux:button>
        </form>

    </div>
</x-layouts::auth>
