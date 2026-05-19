<x-app-layout>
    <div class="max-w-5xl mx-auto px-4 py-6" style="background-image: url('images/bgImg.jpeg'); background-size: cover; background-attachment: fixed; background-repeat: no-repeat;">

        {{-- 1.1 Carousel --}}
<div class="relative w-full max-w-2xl mx-auto mb-8">
    <div id="carousel" class="overflow-hidden rounded-xl shadow-md">
        <div class="flex transition-transform duration-700 ease-in-out" id="carouselSlides" style="width: 100%">
            @foreach($images as $image)
                <img src="{{ asset('storage/home_images/' . $image->display_images) }}"
                     class="w-full h-40 sm:h-48 object-cover flex-shrink-0 transition-all duration-500 rounded-xl" />
            @endforeach
        </div>
    </div>

    {{-- 1.2 Pagination Dots --}}
    <div class="flex justify-center mt-3 space-x-2" id="carouselDots">
        @foreach($images as $index => $image)
            <div class="w-3 h-3 rounded-full bg-gray-400 opacity-60 transition-all duration-300"
                 data-dot="{{ $index }}"></div>
        @endforeach
    </div>
</div>

        {{-- 2. Invitation --}}
        <div class="flex justify-center">
            <div class="text-lg font-semibold"></div>
            <button onclick="document.getElementById('referCode').classList.toggle('hidden')" 
                            class=""><img src="{{ asset('images/invitation.png') }}" alt="" class="h-25 w-60"></button>
        </div>
<div id="referCode" class="hidden mb-6 text-center bg-green-100 p-3 rounded">
    Your Refer Code:
    <input 
        type="text" 
        id="referCodeInput" 
        value="{{ 'https://sellerhaus.shop/register?ref_code=' . Auth::user()->refer_code }}" 
        readonly 
        class="text-sm text-gray-800 font-mono w-full cursor-pointer"
        style="border: none; background: transparent; outline: none; text-align: center;"
    >
    <button 
        onclick="copyReferCode()" 
        class="w-auto bg-[#9bc8cc] text-black hover:bg-[#0d3a59] hover:text-white hover:border-white border-2 border-transparent font-semibold py-2 px-4 rounded-md transition duration-200"
        id="cbtn">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 inline" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-4 4h6a2 2 0 012 2v6a2 2 0 01-2 2h-8a2 2 0 01-2-2v-6a2 2 0 012-2z" />
        </svg>
    </button>
</div>

<div class="flex gap-4 justify-center mt-6 mb-2">
    <a href="{{ route('transactions.index') }}" class="inline-block">
        <button class="">
            <img src="{{ asset('images/d.png') }}" alt="" class="h-21 w-59">
        </button>
    </a>
    <a href="{{ route('transactions.index') }}" class="inline-block">
        <button class="">
            <img src="{{ asset('images/w.png') }}" alt="" class="h-25 w-59">
        </button>
    </a>
</div>

<div class="flex justify-center m-5">
    <div class="p-2 bg-white rounded-full shadow-lg border border-gray-200 h-17 w-35 text-center">
        <div class="text-xs text-gray-900 mb-1">Current Account Balance</div>
        <div class="text-sm font-bold text-pink-700">
            ${{ number_format(auth()->user()->balance - \App\Models\PurchasedTask::totalActiveSpentByUser(), 4) }}
        </div>
    </div>
</div>


        {{-- 3. Earnings --}}
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-4">
            <div class="p-2 bg-white rounded-xl shadow-lg">
                <div class="text-sm text-black">Yesterday Income</div>
                <div class="text-sm font-bold text-blue-700">${{ number_format($yesterdayIncome, 4) }}</div>
            </div>
            <div class="p-2 bg-white rounded-xl shadow-lg">
                <div class="text-sm text-black">Today Income</div>
                <div class="text-sm font-bold text-green-700">${{ number_format(\App\Models\PurchasedTask::totalCommissionEarned(), 4) }}</div>
            </div>
            <div class="p-2 bg-white rounded-xl shadow-lg">
                <div class="text-sm text-black">Yesterday Team Commission</div>
                <div class="text-sm font-bold text-purple-700">${{ number_format($yesterdayTeamCommission, 4) }}</div>
            </div>
            <div class="p-2 bg-white rounded-xl shadow-lg">
                <div class="text-sm text-black">Today Team Commission</div>
                <div class="text-sm font-bold text-pink-700">${{ number_format($todayTeamCommission, 4) }}</div>
            </div>
        </div>

        {{-- 4. Service Button --}}
        <div class="mb-6 text-center hidden">
            <a href="https://web.telegram.org/k/#@Zoeelizabeth8" target="_blank" 
               class="w-auto bg-[#9bc8cc] text-black border-2 border-[#0d3a59] hover:bg-[#0d3a59] hover:text-white hover:border-white border-2 border-transparent font-semibold py-2 px-4 rounded-md transition duration-200">
                Customer Care
            </a>
        </div>


{{-- 4. Service Button --}}
<div class="fixed bottom-4 right-4 z-50">
    <a href="https://web.telegram.org/k/#@Zoeelizabeth8" target="_blank" class="flex items-center text-black px-4 py-2 rounded ">
        <img src="{{ asset('cc.png') }}" alt="Telegram Logo" class="h-20 w-20 mr-2" />
    </a>
</div>


      <!-- Recent Activities -->
<div class="p-6 rounded-lg shadow border border-white border-4 mt-6">
    <h3 class="text-xl font-bold mb-4 text-white">📌 Recent Activities</h3>
    
    <div id="recentActivities" class="space-y-2 relative max-h-64 overflow-hidden">
        <!-- Notifications will appear here -->
    </div>
</div>


        {{-- 5. About Us --}}
        <div class="mb-2 p-6 rounded shadow hidden">
            <h3 class="text-xl font-bold mb-6 text-center text-gray-800">About Us</h3>
            <p class="text-l font-bold mb-2 text-center text-gray-800 text-justify">
                🚀 SellerHaus – Your Gateway to Global eCommerce Profits
Launched in 2020, SellerHaus is a global 🌐 eCommerce platform designed to empower individuals through smart, scalable online buying and selling. In 2024, we proudly became a sister concern of CapitaLand Group — one of Asia’s largest and most respected diversified real estate and investment companies 🏢, founded in 2000.
Headquartered in Singapore, CapitaLand Group operates in over 260 cities across more than 40 countries, bringing world-class infrastructure, innovation, and strategic vision 🌍. With their backing, SellerHaus is positioned to grow as a leading force in global digital commerce 📈.
At SellerHaus, we work hand-in-hand with some of the world’s most trusted eCommerce platforms — including Shopee, DHgate, Myntra, Snapdeal, Zalando, Lazada, AliExpress, JD.com, ASOS, and Cdiscount 🛍. We source trending, high-demand products and give users like you the opportunity to buy, resell, and earn profit with ease 💸.
Whether you're an aspiring entrepreneur, a smart shopper, or a digital reseller, SellerHaus offers the tools, network, and support you need to unlock global markets and grow on your terms 💼.
📌 Our mission is simple: to build a people-powered commerce network where growth is mutual and success is shared 🤝.
✅ Backed by CapitaLand, built for you. Let’s grow, together.
            </p>
        </div>

        {{-- 6. Affiliated Partners --}}
        {{-- Affiliated Partners Section --}}
<!-- Alpine.js CDN -->
<div class="mt-12 bg-white p-6 rounded-lg shadow-md overflow-hidden hidden">
    <h3 class="text-xl font-bold mb-6 text-center text-gray-800">🤝 Affiliated Partners</h3>

    <!-- Slider Track -->
    <div class="relative w-full overflow-hidden">
        <div class="flex items-center gap-8 animate-scroll-slider">
            @php
                $partners = [
                    'aliexpress.png', 'dhgate.png', 'zalando.png',
                    'shopee.png', 'jingdong.png', 'asos.png',
                    'cdiscount.png', 'myntra.png', 'lazada.png', 'snapdeal.png'
                ];
                $duplicated = array_merge($partners, $partners); // duplicate for smooth looping
            @endphp

            @foreach ($duplicated as $image)
                <img src="{{ asset('images/partners/' . $image) }}" 
                     class="h-20 w-auto object-contain transition duration-500 hover:scale-110" 
                     alt="{{ $image }}">
            @endforeach
        </div>
    </div>
</div>

<!-- CSS Animation -->
<style>
@keyframes scroll-slider {
    0% { transform: translateX(0%); }
    100% { transform: translateX(-50%); } /* scroll halfway (since we duplicated) */
}

.animate-scroll-slider {
    animation: scroll-slider 20s linear infinite;
}
</style>

        <!-- notification -->
        {{$notifications = \App\Models\Notification::latest()->paginate(5);}}
<!-- Blur Backdrop and Notification Modal -->
<div id="backdrop" class="fixed inset-0 bg-black bg-opacity-30 backdrop-blur-sm z-40"></div>

<div id="notificationDiv" class="fixed inset-0 flex items-center justify-center z-50">
    <div class="bg-[#0d3a59] p-6 rounded-lg shadow-2xl max-w-lg w-full text-center relative animate-fade-in-up border border-blue-200">

        <!-- Welcome Heading -->
        <h2 class="text-2xl font-extrabold text-white mb-4 tracking-wide">
            👋 Welcome to <span class="text-[#0d3a59] text-3xl" style="text-shadow: -1px -1px 0 #fff, 1px -1px 0 #fff, -1px 1px 0 #fff, 1px 1px 0 #fff;">SellerHaus</span>
        </h2>

        <!-- Notifications List -->
        <div class="text-left max-h-64 overflow-y-auto">
            @foreach($notifications as $index => $notification)
                <div class="mb-3">
                    <p class="font-semibold text-white">{{ $index + 1 }}. {{ $notification->notification_subject }}</p>
                    <p class="text-sm text-white text-justify mr-2">{{ $notification->notification_body }}</p>
                </div>
            @endforeach
        </div>

        <!-- Close Button -->
        <button id="dismissBtn"
                class="w-auto bg-[#9bc8cc] mt-2 text-black border-2 border-[#0d3a59] hover:bg-[#0d3a59] hover:text-white hover:border-white border-2 border-transparent font-semibold py-2 px-4 rounded-md transition duration-200">
            &times; Close
        </button>
    </div>
</div>



    </div>

    {{-- Optional: Simple JS Carousel --}}

<script>
    document.getElementById("dismissBtn").addEventListener("click", function () {
        document.getElementById("notificationDiv").classList.add("hidden");
        document.getElementById("backdrop").classList.add("hidden");
    });
</script>
    <script>
    const slides = document.getElementById("carouselSlides").children;
    const dots = document.querySelectorAll("#carouselDots > div");
    let index = 0;
    const total = slides.length;

    function updateCarousel() {
        const container = document.getElementById("carouselSlides");
        container.style.transform = `translateX(-${index * 100}%)`;

        dots.forEach((dot, i) => {
            dot.classList.remove("bg-blue-600", "opacity-100");
            dot.classList.add("bg-gray-400", "opacity-60");
            if (i === index) {
                dot.classList.add("bg-blue-600", "opacity-100");
                dot.classList.remove("bg-gray-400", "opacity-60");
            }
        });
    }

    // Auto-slide every 4 seconds
    setInterval(() => {
        index = (index + 1) % total;
        updateCarousel();
    }, 4000);

    // Allow clicking on dots to navigate
    dots.forEach((dot, i) => {
        dot.addEventListener("click", () => {
            index = i;
            updateCarousel();
        });
    });

    updateCarousel();
</script>

<script>
const activityPanel = document.getElementById("recentActivities");

function generateRandomAmount() {
    return (Math.floor(Math.random() * ((200 - 3) / 5 + 1)) * 5 + 30) * 10;
}

const vipLevels = ["VIP1", "VIP2", "VIP3", "VIP4", "VIP5"];
const messages = [
    (uid, amt) => `🟢 <strong>${uid}</strong> deposited <strong>${amt}.00 USDT</strong>.`,
    (uid, amt) => `🔻 <strong>${uid}</strong> withdrew <strong>${amt}.00 USDT</strong>.`,
    (uid, _)   => `🚀 <strong>${uid}</strong> upgraded to <strong>${vipLevels[Math.floor(Math.random() * vipLevels.length)]}</strong>.`
];

function generateRandomUserId() {
    const prefix = Math.floor(10 + Math.random() * 90);
    const letter = String.fromCharCode(65 + Math.floor(Math.random() * 26));
    return `${prefix}${letter}****`;
}

function addActivity() {
    const uid = generateRandomUserId();
    const amt = generateRandomAmount();
    const messageFn = messages[Math.floor(Math.random() * messages.length)];
    const message = messageFn(uid, amt);

    const item = document.createElement("div");
    item.className = "text-sm text-black bg-[#9bc8cc] border border-[#0d3a59] px-4 py-2 rounded shadow transition transform animate-in";
    item.innerHTML = message;

    // Insert at the top
    activityPanel.prepend(item);

    // Limit to 4 items, remove last with animation
    if (activityPanel.children.length > 4) {
        const last = activityPanel.lastChild;
        last.classList.add("animate-out");
        setTimeout(() => last.remove(), 400); // match animation duration
    }
}

// Trigger every 3.5 seconds
setInterval(addActivity, (((Math.floor(Math.random() * 1000))+250) * (((Math.floor(Math.random() * 10)) % 5)+1)));
</script>



<style>
@keyframes fade-slide-down {
    0% {
        opacity: 0;
        transform: translateY(-10px);
    }
    100% {
        opacity: 1;
        transform: translateY(0);
    }
}

@keyframes fade-slide-up {
    0% {
        opacity: 1;
        transform: translateY(0);
    }
    100% {
        opacity: 0;
        transform: translateY(10px);
    }
}

.animate-in {
    animation: fade-slide-down 0.4s ease-out forwards;
}

.animate-out {
    animation: fade-slide-up 0.4s ease-in forwards;
}
</style>

<script>
    function copyReferCode() {
        const input = document.getElementById('referCodeInput');
        navigator.clipboard.writeText(input.value).then(() => {
            // Update button text to indicate success
            const button = document.getElementById('cbtn');
            button.textContent = "✅ Copied!";
            // Optionally reset the button text after some time
            setTimeout(() => {
                button.textContent = "Copy";
            }, 2000);
        }).catch(err => {
            console.error('Failed to copy: ', err);
        });
    }
</script>


</x-app-layout>
