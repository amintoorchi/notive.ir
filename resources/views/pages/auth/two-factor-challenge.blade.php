<x-layouts::auth :title="__('تأیید هویت دو مرحله‌ای')">
    <div class="flex flex-col gap-6">
        <div
            class="relative w-full h-auto"
            x-cloak
            x-data="{
                showRecoveryInput: @js($errors->has('recovery_code')),
                code: '',
                recovery_code: '',
                focusOtp() {
                    this.$nextTick(() => this.$refs.otp?.querySelector('input')?.focus());
                },
                init() {
                    if (! this.showRecoveryInput) {
                        this.focusOtp();
                    }
                },
                toggleInput() {
                    this.showRecoveryInput = !this.showRecoveryInput;

                    this.code = '';
                    this.recovery_code = '';

                    $nextTick(() => {
                        this.showRecoveryInput
                            ? this.$refs.recovery_code?.focus()
                            : this.focusOtp();
                    });
                },
            }"
        >
            <div x-show="!showRecoveryInput">
                <x-auth-header
                    :title="__('کد تأیید هویت')"
                    :description="__('کد تأیید را از برنامه احراز هویت خود وارد کنید.')"
                />
            </div>

            <div x-show="showRecoveryInput">
                <x-auth-header
                    :title="__('کد بازیابی')"
                    :description="__('برای تأیید دسترسی به حساب خود، یکی از کدهای بازیابی اضطراری را وارد کنید.')"
                />
            </div>

            <form method="POST" action="{{ route('two-factor.login.store') }}" dir="rtl">
                @csrf

                <div class="space-y-5 text-center">
                    <div x-show="!showRecoveryInput">
                        <div class="flex items-center justify-center my-5" x-ref="otp">
                            <flux:otp
                                x-model="code"
                                length="6"
                                name="code"
                                label="کد تأیید"
                                label:sr-only
                                class="mx-auto"
                            />
                        </div>
                    </div>

                    <div x-show="showRecoveryInput">
                        <div class="my-5">
                            <flux:input
                                type="text"
                                name="recovery_code"
                                x-ref="recovery_code"
                                x-bind:required="showRecoveryInput"
                                autocomplete="one-time-code"
                                x-model="recovery_code"
                                placeholder="کد بازیابی را وارد کنید"
                                class="text-right"
                            />
                        </div>

                        @error('recovery_code')
                            <flux:text color="red">
                                {{ $message }}
                            </flux:text>
                        @enderror
                    </div>

                    <flux:button
                        variant="primary"
                        type="submit"
                        class="w-full"
                    >
                        {{ __('تأیید و ورود') }}
                    </flux:button>
                </div>

                <div class="mt-5 space-x-0.5 text-sm leading-5 text-center">
                    <span class="opacity-50">{{ __('یا') }}</span>

                    <div class="inline font-medium underline cursor-pointer opacity-80">
                        <span
                            x-show="!showRecoveryInput"
                            @click="toggleInput()"
                        >
                    {{ __('ورود با کد بازیابی') }}
                        </span>

                        <span
                            x-show="showRecoveryInput"
                            @click="toggleInput()"
                        >
                    {{ __('ورود با کد تأیید') }}
                        </span>
                    </div>
                </div>
            </form>
        </div>
    </div>
</x-layouts::auth>
