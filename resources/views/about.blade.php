<x-app-layout>
        <div class="max-w-5xl mx-auto px-4 py-6" style="background-image: url('images/bgImg.jpeg'); background-size: cover; background-attachment: fixed; background-repeat: no-repeat;">
        {{-- 5. About Us --}}
        <div class="mb-2 p-6 rounded shadow bg-white opacity-75">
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
<div class="mt-12 bg-white p-6 rounded-lg shadow-md overflow-hidden opacity-75">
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
            </div>
<style>
@keyframes scroll-slider {
    0% { transform: translateX(0%); }
    100% { transform: translateX(-50%); } /* scroll halfway (since we duplicated) */
}

.animate-scroll-slider {
    animation: scroll-slider 20s linear infinite;
}
</style>

</x-app-layout>