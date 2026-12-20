<x-layouts.app title="Login">
    <div class="mx-auto my-auto w-full max-w-md rounded border border-[#cccccc] bg-white p-6">
        <h1 class="mb-4 text-[2em] font-bold">Login</h1>

        @if ($errors->any())
            <div class="alert alert-error mb-4 rounded border border-[#f4c7c3] bg-[#fce8e6] px-3.5 py-2.5 text-[#c5221f]">
                <ul class="list-inside list-disc">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('login.attempt') }}" method="POST">
            @csrf

            <x-form-input name="email" label="Email" type="email" class="max-w-none!" required />
            <x-form-input name="password" label="Password" type="password" class="max-w-none!" required />

            <button type="submit" class="w-full inline-block cursor-pointer rounded bg-blue-600 px-3.5 py-2 text-center text-sm text-white hover:bg-blue-700">Login</button>
        </form>

        <p class="mt-4 text-center">Don't have an account? <a href="{{ route('register') }}" class="text-blue-700 underline hover:text-blue-900">Register</a></p>
    </div>
</x-layouts.app>
