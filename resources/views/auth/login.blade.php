<x-guest-layout>
    <div class="min-h-screen flex items-center justify-center ">
        <div class="w-full max-w-md rounded-2xl shadow-lg p-8" style="background-image: url('images/bgImg.jpeg'); background-size: cover; background-attachment: fixed; background-repeat: no-repeat;">
            <h2 class="text-2xl font-bold text-center text-white mb-6">Welcome Back</h2>

            <form method="POST" action="{{ route('login') }}">
                @csrf

                <!-- Email Address -->
                <div class="mb-4">
                    <label for="email" class="block text-sm font-medium text-white">Email</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus class="mt-1 w-full border-gray-300 rounded-md shadow-sm focus:ring-red-500 focus:border-red-500">
                    @error('email') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
                </div>

<div class="mb-4">
    <label for="password" class="block text-sm font-medium text-white">Password</label>
    <div class="relative">
        <input id="password" type="password" name="password" required autocomplete="current-password"
            class="mt-1 w-full border-gray-300 rounded-md shadow-sm focus:ring-red-500 focus:border-red-500 pr-10">
        <button type="button" onclick="togglePassword()" class="absolute inset-y-0 right-0 pr-3 flex items-center text-sm leading-5 text-gray-500">
            👁️
        </button>
    </div>
    @error('password') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
</div>

                <!-- Remember Me -->
                <div class="mb-4 flex items-center">
                    <input id="remember_me" type="checkbox" class="border-gray-300 rounded text-red-600 shadow-sm focus:ring-red-500" name="remember">
                    <label for="remember_me" class="ml-2 block text-sm text-white">Remember me</label>
                </div>

                <!-- Login Button -->
                <div class="mb-4">
                    <button type="submit" class="w-full bg-[#9bc8cc] text-white hover:bg-[#0d3a59] hover:text-white hover:border-white border-2 border-transparent font-semibold py-2 px-4 rounded-md transition duration-200">
                        Login
                    </button>
                </div>

                 <!-- OR Divider -->
                <div class="flex items-center justify-center mb-4">
                    <span class="text-white text-sm">OR</span>
                </div>

                <!-- Google Login Button -->
                <div class="text-center hidden">
                    <a href="{{ url('/auth/google') }}" class="flex items-center justify-center w-full border border-gray-300 text-black bg-white hover:bg-gray-100 py-2 px-4 rounded-md shadow-sm transition duration-200">
                        <img src="https://developers.google.com/identity/images/g-logo.png" class="w-5 h-5 mr-2" alt="Google logo">
                        Login with Google
                    </a>
                </div>
            </form>

            <!-- Forgot Password -->
            @if (Route::has('password.request'))
                <p class="mt-6 text-center text-m text-white">
                    <a class="text-white hover:underline font-medium" href="{{ route('password.request') }}">
                        Forgot your password?
                    </a>
                </p>
            @endif

            <!-- Register Link -->
            <p class="mt-2 text-center text-sm text-white">
                Don’t have an account?
                <a href="{{ route('register') }}" class="text-[#E74C3C] hover:underline font-medium text-xl">Register</a>
            </p>
        </div>
    </div>
    <script>
    function togglePassword() {
        const passwordInput = document.getElementById('password');
        passwordInput.type = passwordInput.type === 'password' ? 'text' : 'password';
    }
</script>
</x-guest-layout>
