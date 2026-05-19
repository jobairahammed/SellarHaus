<x-guest-layout>
    <div class="min-h-screen flex items-center justify-center">
        <div class="w-full max-w-md rounded-2xl shadow-lg p-8">
            <h2 class="text-2xl font-bold text-center text-white mb-6">Create Your Account</h2>

            <form method="POST" action="{{ route('register') }}">
                @csrf
                <p>
            @if(session('otp'))
                otp
            @endif
            </p>
                <!-- Name -->
                <div class="mb-4">
                    <label for="name" class="block text-sm font-medium text-white">Full Name</label>
                    <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus class="mt-1 w-full border-red-300 rounded-md shadow-sm focus:ring-red-500 focus:border-red-500">
                    @error('name') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
                </div>

                <!-- Email -->
                <div class="mb-4">
                    <label for="email" class="block text-sm font-medium text-white">Email Address</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required class="mt-1 w-full border-red-300 rounded-md shadow-sm focus:ring-red-500 focus:border-red-500">
                    @error('email') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
                </div>

                <!-- Country Code + Contact Number (Manual) -->
<!-- Contact Number -->
<div class="mb-4">
    <label class="block text-sm font-medium text-white mb-1">Contact Number (with Country Code)</label>

    <div class="flex space-x-2">
        <!-- Custom Country Code Dropdown -->
        <div class="relative w-28">
            <select id="country_code"
                class="block w-full appearance-none border border-red-300 rounded-md bg-white py-2 px-3 pr-8 leading-tight text-sm focus:outline-none focus:ring-red-500 focus:border-red-500">
                <option value="+93">+93 (AF)</option>
<option value="+355">+355 (AL)</option>
<option value="+213">+213 (DZ)</option>
<option value="+376">+376 (AD)</option>
<option value="+244">+244 (AO)</option>
<option value="+54">+54 (AR)</option>
<option value="+374">+374 (AM)</option>
<option value="+61">+61 (AU)</option>
<option value="+43">+43 (AT)</option>
<option value="+994">+994 (AZ)</option>
<option value="+880">+880 (BD)</option>
<option value="+32">+32 (BE)</option>
<option value="+975">+975 (BT)</option>
<option value="+55">+55 (BR)</option>
<option value="+1">+1 (CA)</option>
<option value="+86">+86 (CN)</option>
<option value="+33">+33 (FR)</option>
<option value="+49">+49 (DE)</option>
<option value="+91">+91 (IN)</option>
<option value="+62">+62 (ID)</option>
<option value="+39">+39 (IT)</option>
<option value="+81">+81 (JP)</option>
<option value="+60">+60 (MY)</option>
<option value="+977">+977 (NP)</option>
<option value="+31">+31 (NL)</option>
<option value="+234">+234 (NG)</option>
<option value="+92">+92 (PK)</option>
<option value="+63">+63 (PH)</option>
<option value="+7">+7 (RU)</option>
<option value="+966">+966 (SA)</option>
<option value="+65">+65 (SG)</option>
<option value="+27">+27 (ZA)</option>
<option value="+34">+34 (ES)</option>
<option value="+94">+94 (LK)</option>
<option value="+66">+66 (TH)</option>
<option value="+90">+90 (TR)</option>
<option value="+971">+971 (AE)</option>
<option value="+44">+44 (GB)</option>
<option value="+1">+1 (US)</option>
<option value="+84">+84 (VN)</option>

            </select>
        </div>

        <!-- Phone Number Input -->
        <input id="phone_number" type="text" placeholder="1XXXXXXXXX"
            class="flex-1 border border-red-300 rounded-md shadow-sm px-3 py-2 focus:ring-red-500 focus:border-red-500 text-sm">
    </div>

    <!-- Hidden Full Contact Field (to submit) -->
    <input type="hidden" id="contact" name="contact" value="{{ old('contact') }}">

    @error('contact') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
</div>


                <!-- Refer Code -->
                <div class="mb-4">
<div class="mb-4">
    <label for="refered_by" class="block text-sm font-medium text-white">
        Referral Code (optional)
    </label>
    <input 
        id="refered_by" 
        type="text" 
        name="refered_by" 
        value="{{ request('ref_code') ?? old('refered_by') }}" 
        class="mt-1 w-full border-red-300 rounded-md shadow-sm focus:ring-red-500 focus:border-red-500"
    >
</div>

                <!-- Password -->
                <div class="mb-4">
                    <label for="password" class="block text-sm font-medium text-white">Password</label>
                    <input id="password" type="password" name="password" required class="mt-1 w-full border-red-300 rounded-md shadow-sm focus:ring-red-500 focus:border-red-500">
                    @error('password') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
                </div>

                <!-- Confirm Password -->
                <div class="mb-6">
                    <label for="password_confirmation" class="block text-sm font-medium text-white">Confirm Password</label>
                    <input id="password_confirmation" type="password" name="password_confirmation" required class="mt-1 w-full border-red-300 rounded-md shadow-sm focus:ring-red-500 focus:border-red-500">
                </div>

                <!-- Register Button -->
                <div class="mb-4">
                    <button type="button" id="triggerOtp" class="w-full bg-[#9bc8cc] text-white hover:bg-[#0d3a59] hover:text-white hover:border-white border-2 border-transparent font-semibold py-2 px-4 rounded-md transition duration-200">
                        Create Account
                    </button>
                </div>

                <!-- OTP Loading Popup -->
<div id="otpLoading" class="fixed inset-0 flex items-center justify-center bg-black bg-opacity-40 z-50 hidden">
    <div class="bg-white px-6 py-4 rounded-lg shadow-lg flex items-center space-x-3 animate-pulse">
        <span class="text-2xl">⏳</span>
        <p class="text-white font-medium">Sending OTP... Please wait.</p>
    </div>
</div>


                <!-- OR Divider -->
                <div class="flex items-center justify-center mb-4">
                    <span class="text-white text-sm">OR</span>
                </div>

                <!-- Google Button 
                <div class="text-center">
                    <a href="{{ url('/auth/google') }}" class="flex items-center justify-center w-full border border-red-300 text-white bg-white hover:bg-red-100 py-2 px-4 rounded-md shadow-sm transition duration-200">
                        <img src="https://developers.google.com/identity/images/g-logo.png" class="w-5 h-5 mr-2" alt="Google logo">
                        Sign Up with Google
                    </a>
                </div>-->
            </form>

            <p class="mt-6 text-center text-m text-white">
                Already have an account?
                <a href="{{ route('login') }}" class="text-[#E74C3C] hover:underline font-medium text-xl">Log in</a>
            </p>

        </div>

        <!-- OTP Modal -->
<div id="otpModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center hidden z-50">
    <div class="bg-white p-6 rounded shadow-lg w-full max-w-md">
        <h2 class="text-xl font-semibold text-center mb-4">🔐 Email Verification</h2>
        <p class="text-sm text-gray-700 mb-4">We've sent a 6-digit OTP to your email. Please enter it below to complete registration.</p>

        <form id="otpForm" method="POST" action="{{ route('verify.otp') }}">
    @csrf
    <input type="text" name="otp" placeholder="Enter OTP" required
           class="w-full border border-gray-300 rounded px-4 py-2 mb-2 focus:ring focus:border-blue-400">

    {{-- Error Message --}}
    @if ($errors->has('otp'))
        <p class="text-red-600 text-sm mb-3">{{ $errors->first('otp') }}</p>

    <script>
        // Auto-show the modal if there's an OTP error
        document.addEventListener("DOMContentLoaded", function () {
            document.getElementById("otpModal").classList.remove("hidden");
        });
    </script>
    @endif

    <div class="flex justify-end gap-4">
        <button type="button" onclick="document.getElementById('otpModal').classList.add('hidden')"
                class="bg-gray-400 text-white px-4 py-2 rounded">Cancel</button>
        <button type="submit"
                class="bg-red-600 text-white px-4 py-2 rounded hover:bg-red-700">Verify OTP</button>
    </div>
</form>

    </div>
</div>

    </div>


<script>
    document.addEventListener("DOMContentLoaded", function () {
        const form = document.querySelector("form");
        const code = document.getElementById("country_code");
        const number = document.getElementById("phone_number");
        const contact = document.getElementById("contact");

        form.addEventListener("submit", function () {
            contact.value = code.value + number.value;
        });
    });
</script>

<script>
document.getElementById('triggerOtp').addEventListener('click', async function () {
    const form = document.querySelector("form");
    const formData = new FormData(form);

    try {
        const res = await fetch("{{ route('send.otp') }}", {
            method: "POST",
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: formData
        });

        const result = await res.json();

        if (result.status === 'otp_sent') {
            document.getElementById('otpModal').classList.remove('hidden');
        } else {
            alert('❌ Failed to send OTP. Try again.');
        }
    } catch (err) {
        alert('❌ Error occurred. Please check form and try again.');
    }
});
</script>

<script>
document.getElementById('triggerOtp').addEventListener('click', async function () {
    const form = document.querySelector("form");
    const formData = new FormData(form);

    const loading = document.getElementById('otpLoading');
    loading.classList.remove('hidden'); // show waiting message

    try {
        const res = await fetch("{{ route('send.otp') }}", {
            method: "POST",
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: formData
        });

        const result = await res.json();

        if (result.status === 'otp_sent') {
            document.getElementById('otpModal').classList.remove('hidden');
        } else {
            alert('❌ Failed to send OTP. Try again.');
        }
    } catch (err) {
        alert('❌ Error occurred. Please try again.');
    } finally {
        loading.classList.add('hidden'); // always hide loading after fetch
    }
});
</script>

</x-guest-layout>
