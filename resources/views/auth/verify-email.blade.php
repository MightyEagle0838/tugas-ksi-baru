<x-guest-layout>
    <div class="mb-4 text-center" style="color: #64748B; font-size: 0.9rem; line-height: 1.6;">
        {{ __('Thanks for signing up! Before getting started, could you verify your email address by clicking on the link we just emailed to you? If you didn\'t receive the email, we will gladly send you another.') }}
    </div>

    @if (session('status') == 'verification-link-sent')
        <div class="alert alert-success mb-4" role="alert">
            {{ __('A new verification link has been sent to the email address you provided during registration.') }}
        </div>
    @endif

    <div class="d-flex flex-column gap-3">
        <form method="POST" action="{{ route('verification.send') }}" class="w-100">
            @csrf
            <x-primary-button class="w-100">
                {{ __('Resend Verification Email') }}
            </x-primary-button>
        </form>

        <form method="POST" action="{{ route('logout') }}" class="w-100">
            @csrf
            <button type="submit" class="btn w-100" style="background: transparent; border: 1.5px solid var(--border); color: var(--text); border-radius: 0.5rem; padding: 0.65rem; font-weight: 600; font-size: 0.875rem; transition: all 0.2s ease;">
                {{ __('Log Out') }}
            </button>
        </form>
    </div>
</x-guest-layout>
