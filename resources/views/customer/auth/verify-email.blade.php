<x-layout title="Verify email" nav="">
    @if (session('success'))
        <div class="alert alert-success bg-green-700 text-white w-100% items-center ">
          <p>{{ session('success') }}</p>
        </div>
      
      @elseif(session('error'))
        <div class="alert alert-error bg-red-700 text-white w-100% items-center ">
          <p>{{ session('error') }}</p>
        </div>
      
      @endif
    
    <div class="grid grid-cols-1 place-items-center">
        <div class="mt-20">
            
        <h1 class="mb-4 text-xl font-semibold">Verify your email</h1>
    
        <p class="mb-4 text-sm text-gray-600">
            Thanks for signing up! Click the link we emailed you to verify your address.
        </p>
    
        @if (session('status') == 'verification-link-sent')
            <p class="mb-4 text-sm text-green-600">
                A new verification link has been sent to your email address.
            </p>
        @endif
    
        <div class="flex items-center justify-between">
            <form method="POST" action="{{ route('customer.verification.send') }}">
                @csrf
                <button type="submit" class="text-sm text-indigo-600 hover:underline">
                    Resend verification email
                </button>
            </form>
    
            <form method="POST" action="{{ route('customer.logout') }}">
                @csrf
                <button type="submit" class="text-sm text-gray-600 underline">Log out</button>
            </form>
        </div>
        </div>
    </div>
</x-layout>