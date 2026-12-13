<div {{ $attributes->merge(['class'=>'w-full lg:w-3/4 px-4 lg:px-0']) }}>
    @if (session('success'))
        <div class="alert alert-success bg-green-700 text-white w-100% items-center ">
          <p>{{ session('success') }}</p>
        </div>
      
      @elseif(session('error'))
        <div class="alert alert-error bg-red-700 text-white w-100% items-center ">
          <p>{{ session('error') }}</p>
        </div>
      
      @endif
    <table class="block w-full table-container">
        {{ $slot }}
    </table>
</div>