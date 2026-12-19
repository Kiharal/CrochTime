<x-customer.guest-form title="Create account">
    <h1 class="mb-4 text-xl font-semibold">Create your account</h1>

    <form method="POST" action="{{ route('customer.register') }}" class="space-y-4">
        @csrf
        
        <x-form_element errors="name">
            <x-form-label>Name</x-form-label>
            <x-form-input name="name" required autofocus autocomplete="name" />
        </x-form_element>
        <x-form_element errors="email">
            <x-form-label>Email</x-form-label>
            <x-form-input name="email" type="email" required autocomplete="username" />
        </x-form_element>
        <x-form_element errors="password">
            <x-form-label>Password</x-form-label>
            <x-form-input name="password" type="password" required autocomplete="new-password" />
        </x-form_element>
        <x-form_element errors="password_confirmation">
            <x-form-label>Confirm password</x-form-label>
            <x-form-input name="password_confirmation"  type="password" required autocomplete="new-password" />
        </x-form_element>

        <div class="flex items-center justify-between">
            <a href="{{ route('customer.login') }}" class="text-sm text-indigo-600 hover:underline">
                Already have an account?
            </a>
            <x-customer.guest-button>Create account</x-customer.guest-button>
        </div>
    </form>
</x-customer.guest-form>
