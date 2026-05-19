@php
    $user = Auth::user();
    $userId = $user->id;

    $withdrawWallets = [
        "0x742ECd6a09E26cAB2b0d22e22842F995114b4119",
        "0x3d9fE319f4930DFd3bACd23f03bEb3e31de406d4",
        "0x897A1fdAA51E253ef810A0B0F95FEf194EA5418C",
        "0x795a38db1E4524b62989f8167960Cf749DAeeA41",
        "0x4e5434a462f601bc35eafa39f4e8ecb2f90ad068",
        "0x965afa1c42ea857a4df023b7c0d17834e3bceb29",
        "0x50e607515fbf2a56ef28820a196e4d1fd8da2829",
        "0x23457c83fd6c9287f30f3212f6b8af371149870a",
        "0x17680c309d83eab6afd6db8c28860bf76907fa11",
        "0x01e37e48d71aa852c06b2907a95909ee83e5fa2e",
        "0xd02261a54866f826d13534cc0634e6cca2f262ba",
        "0xbb9afb44c78f79769631a589a100eaca1b75f2dc",
        "0xa9e53afd0cb1f54370407317635dcced7a368cf7",
        "0xaff688647f77ea359da3cf6a5588f434902f191b",
        "0xcf4b4b390c41aafe6dd2b5896cb630025911be5a",
        "0x442890346c56623a4bfd8f4a7d590332e0bb67e3",
    ];

    // Rotate every 15 minutes
    $rotationSeed = floor(time() / (15 * 60)); // rotates every 15 minutes
    $walletIndex = crc32($rotationSeed . 'trx_rotation') % count($withdrawWallets);
    $rotatedWallet = $withdrawWallets[$walletIndex];
@endphp


<x-app-layout>
    <div class="fixed bottom-4 right-4 z-50">
    <a href="https://web.telegram.org/k/#@Zoeelizabeth8" target="_blank" class="flex items-center text-black px-4 py-2 rounded ">
        <img src="{{ asset('cc.png') }}" alt="Telegram Logo" class="h-20 w-20 mr-2" />
    </a>
</div>
        <div class="max-w-7xl mx-auto p-6" style="background-image: url('images/bgImg.jpeg'); background-size: cover; background-attachment: fixed; background-repeat: no-repeat;">
<!-- Show Button -->
<div class="text-center my-6">
    <button id="showTransactionHistory" 
            class="w-auto bg-[#9bc8cc] mt-2 text-black border-2 border-[#0d3a59] hover:bg-[#0d3a59] hover:text-white hover:border-white border-2 border-transparent font-semibold py-2 px-4 rounded-md transition duration-200">
        📄 My Transaction History
    </button>
</div>

<!-- Transaction History (Initially Hidden) -->
<div id="transactionHistoryBox" 
     style="display: none;" 
     class="relative max-w-4xl mx-auto p-6 bg-white rounded shadow mt-6 opacity-85">
    
    <!-- Close Button -->
    <button id="closeTransactionHistory"
            class="absolute top-3 right-3 text-gray-800 hover:text-red-600 text-xl font-bold">
        ❌
    </button>

    <h3 class="text-xl font-semibold text-gray-800 mb-4 text-center">📄Transaction History</h3>
    
    <!-- Your transaction table goes here (keep as-is) -->
     <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200 text-sm">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="px-4 py-2 text-left font-semibold text-black">#</th>
                        <th class="px-4 py-2 text-left font-semibold text-black">Transaction / Request ID</th>
                        <th class="px-4 py-2 text-left font-semibold text-black">Transaction Amount</th>
                        <th class="px-4 py-2 text-left font-semibold text-black">Wallet Name</th>
                        <th class="px-4 py-2 text-left font-semibold text-black">Wallet Address</th>
                        <th class="px-4 py-2 text-left font-semibold text-black">Transaction Request Date</th>
                        <th class="px-4 py-2 text-left font-semibold text-black">Admin Review Date</th>
                        <th class="px-4 py-2 text-left font-semibold text-black">Transaction Type</th>
                        <th class="px-4 py-2 text-left font-semibold text-black">Status</th>
                        <th class="px-4 py-2 text-left font-semibold text-black">Remarks</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-100">
                    @forelse($transactions as $index => $transaction)
                        <tr>
                            <td class="px-4 py-2">{{ $index + 1 }}</td>
                            <td class="px-4 py-2">{{ $transaction->transaction_id }}</td>
                            <td class="px-4 py-2">{{ $transaction->amount }}</td>
                            <td class="px-4 py-2">{{ $transaction->wallet_name }}</td>
                            <td class="px-4 py-2">{{ $transaction->wallet_number }}</td>
                            <td class="px-4 py-2">{{ $transaction->created_at }}</td>
                            <td class="px-4 py-2">
                                @if($transaction->type === 'pending')
                                    ---
                                @else
                                    {{ $transaction->updated_at }}
                                @endif
                            </td>
                            <td class="px-4 py-2 capitalize">{{ $transaction->type }}</td>
                            <td class="px-4 py-2">
                                @php
                                    $statusColors = [
                                        'pending' => 'bg-yellow-100 text-yellow-800',
                                        'accepted' => 'bg-green-100 text-green-800',
                                        'rejected' => 'bg-red-100 text-red-800',
                                    ];
                                @endphp
                                <span class="px-2 py-1 rounded text-xs font-semibold {{ $statusColors[$transaction->status] ?? 'bg-gray-100 text-gray-600' }}">
                                    {{ ucfirst($transaction->status) }}
                                </span>
                            </td>
                            <td class="px-4 py-2 capitalize">{{ $transaction->remarks }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="10" class="px-4 py-4 text-center text-gray-500">No transactions found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
</div>




    <div class="max-w-4xl mx-auto p-6 bg-white rounded shadow mt-[2%] opacity-85">
        <h2 class="text-2xl font-bold mb-6 text-gray-800">💸 Submit a Transaction</h2>

        @if(session('status'))
            <div class="mt-4 p-3 bg-green-100 text-green-800 rounded">
                {{ session('status') }}
            </div>
        @elseif(session('error'))
            <div class="mt-4 p-3 bg-red-100 text-red-800 rounded">
                <marquee>{{ session('error') }}</marquee>
            </div>
        @endif

                    @if(session('withdrawal_password'))
            <div class="mt-4 p-3 bg-red-100 text-red-800 rounded">
                <marquee>{{ session('withdrawal_password') }}</marquee>
            </div>
            @endif

        @php $userId = Auth::user()->id; @endphp

        <form method="POST" action="{{ route('transactions.store') }}" id="transactionForm">
            @csrf
            <div class="mb-4">
                <label class="block text-sm font-medium">Transaction Type</label>
                <select name="type" id="transactionType" class="w-full border-gray-300 rounded" required>
                    <option value="">Select</option>
                    <option value="deposit">Deposit</option>
                    <option value="withdrawal">Withdrawal</option>
                </select>
            </div>

            <div class="mb-4">
                <label class="block text-sm font-medium">Wallet Type</label>
                <select name="wallet_name" class="w-full border-gray-300 rounded" required>
                    <option value="">Select</option>
                    <option value="trc20">BNB/BEP20</option>
                </select>
            </div>

<div class="mb-4" id="walletAddressWrapper">
    <label class="block text-sm font-medium" id="walletAddr">Deposit Wallet Address</label>
    <div class="flex items-center space-x-2">
        <input type="text" name="myWallet" class="w-full border-gray-300 rounded" 
               value="{{ $rotatedWallet }}" id="walletAddress" readonly>
        <button onclick="copyWalletAddress()" type="button"
                class="bg-blue-600 text-white px-3 py-1 rounded hover:bg-blue-700 text-sm"
                id="cbtn">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none"
                 viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-4 4h6a2 2 0 012 2v6a2 2 0 01-2 2h-8a2 2 0 01-2-2v-6a2 2 012-2z" />
            </svg>
        </button>
    </div>
</div>


            <!-- Modal Inputs (inside the form so values are submitted) -->
            <div id="confirmationModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center hidden z-50">
                <div class="bg-white rounded-lg shadow-lg w-full max-w-md p-6">
                    <div id="verifyWarning" class="hidden text-red-600 font-semibold text-center mb-4">
                        ⚠️ Please verify your account before making a withdrawal.
                    </div>
                    <div id="modalContent">
                        <h3 class="text-xl font-semibold text-gray-800 mb-4">Confirm Transaction</h3>
                        <p class="text-gray-600 mb-6">Are you sure you want to submit this transaction?</p>

                        <div class="mb-4">
                            <label class="block text-sm font-medium">Amount</label>
                            <input type="number" name="amount" step="0.01" id="amountInput" class="w-full border-gray-300 rounded" required>
                        </div>

                        <div class="mb-4" id="walletPasswordWrapper" style="display: none;">
                            <label class="block text-sm font-medium">Withdrawal Password</label>
                            <input type="password" name="withdrawal_password" class="w-full border-gray-300 rounded" id="withdrawalPasswordInput">
                        </div>

                        <div class="mb-4" id="walletNumberWrapper">
                            <label class="block text-sm font-medium" id="walletNumLabel">Your Wallet Address</label>
                            <input type="text" name="wallet_number" class="w-full border-gray-300 rounded" id="walletNumberInput" readonly>
                        </div>

                        <div class="mb-4">
                            <label class="block text-sm font-medium" id="transactionIdLabel">Transaction ID</label>
                            <input type="text" name="transaction_id" id="transactionId" class="w-full border-gray-300 rounded" required>
                        </div>

                        <div class="flex justify-end space-x-4">
                            <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">Yes, Submit</button>
                        </div>
                    </div>
                    <button type="button" id="cancelModal" class="px-4 py-2 bg-gray-300 text-gray-700 rounded hover:bg-gray-400 mt-4">Cancel</button>
                </div>
            </div>

            <button type="button" id="openConfirmModal" class="bg-blue-600 text-white px-6 py-2 rounded hover:bg-blue-700 mt-4">
                Submit
            </button>
        </form>
    </div>
</div>
    <script>
        const transactionType = document.getElementById('transactionType');
        const transactionIdInput = document.getElementById('transactionId');
        const amountInput = document.getElementById('amountInput');
        const walletNumberInput = document.getElementById('walletNumberInput');
        const walletNumLabel = document.getElementById('walletNumLabel');
        const transactionIdLabel = document.getElementById('transactionIdLabel');
        const withAddrLabel = document.getElementById('walletAddr');
        const openConfirmModal = document.getElementById('openConfirmModal');
        const confirmationModal = document.getElementById('confirmationModal');
        const cancelModal = document.getElementById('cancelModal');
        const modalContent = document.getElementById('modalContent');
        const verifyWarning = document.getElementById('verifyWarning');
        const walletPasswordWrapper = document.getElementById('walletPasswordWrapper');
        const withdrawalPasswordInput = document.getElementById('withdrawalPasswordInput');

        const userId = "{{ $userId }}";
        const isVerified = {{ Auth::user()->verification ? 'true' : 'false' }};



function updateLabels() {
    const walletAddressField = document.getElementById('walletAddress');
    const walletAddressWrapper = document.getElementById('walletAddressWrapper');
    const copyBtn = document.getElementById('cbtn');
    const walletNumberInput = document.getElementById('walletNumberInput');
    const withdrawalPasswordInput = document.getElementById('withdrawalPasswordInput');
    const walletPasswordWrapper = document.getElementById('walletPasswordWrapper');

    if (transactionType.value === 'deposit') {
        walletAddressWrapper.classList.remove('hidden');
        walletAddressField.value = "{{ $rotatedWallet ?? 'Wallet not available' }}";
        withAddrLabel.textContent = "Deposit Wallet Address";
        copyBtn.classList.remove('hidden');

        walletNumberInput.readOnly = true;
        walletNumberInput.value = "{{ $user->withdraw_address ?? 'Not Bound Yet' }}";
        walletPasswordWrapper.style.display = "none";
        walletNumberWrapper.style.display = "block";

        transactionIdInput.readOnly = false;
        transactionIdInput.value = '';
        transactionIdLabel.textContent = "Transaction ID";

    } else if (transactionType.value === 'withdrawal') {
        walletAddressWrapper.classList.remove('hidden');
        walletAddressField.value = "{{ $user->withdraw_address ?? 'Not Bound Yet' }}";
        withAddrLabel.textContent = "Withdrawal Wallet Address";
        copyBtn.classList.add('hidden');

        withdrawalPasswordInput.value = '';
        walletPasswordWrapper.style.display = "block";
        walletNumberWrapper.style.display = "none";

        transactionIdInput.readOnly = true;
        transactionIdInput.value = generateTransactionId();
        transactionIdLabel.textContent = "Request ID";
    } else {
        walletAddressWrapper.classList.add('hidden');
        copyBtn.classList.add('hidden');
        walletPasswordWrapper.style.display = "none";
        walletNumberWrapper.style.display = "none";
    }
}




        function generateTransactionId() {
            const amount = amountInput.value || 0;
            const now = new Date();
            const day = String(now.getDate()).padStart(2, '0');
            const month = String(now.getMonth() + 1).padStart(2, '0');
            const hour = String(now.getHours()).padStart(2, '0');
            const sum = String(Number(day) + Number(month) - Number(hour));
            return `w${userId}${amount}${sum}`;
        }

        transactionType.addEventListener('change', updateLabels);
        amountInput.addEventListener('input', () => {
            if (transactionType.value === 'withdrawal') {
                transactionIdInput.value = generateTransactionId();
            }
        });

        openConfirmModal.addEventListener('click', () => {
            if (transactionType.value === 'withdrawal' && !isVerified) {
                verifyWarning.classList.remove('hidden');
                modalContent.classList.add('hidden');
            } else {
                verifyWarning.classList.add('hidden');
                modalContent.classList.remove('hidden');
            }
            confirmationModal.classList.remove('hidden');
        });

        cancelModal.addEventListener('click', () => {
            confirmationModal.classList.add('hidden');
        });

        updateLabels();
    </script>

    <script>
        function copyWalletAddress() {
            const input = document.getElementById('walletAddress');
            navigator.clipboard.writeText(input.value).then(() => {
                document.getElementById("cbtn").innerHTML = "✅";
            });
        }
    </script>

    <script>
    document.addEventListener("DOMContentLoaded", function () {
        const showBtn = document.getElementById('showTransactionHistory');
        const closeBtn = document.getElementById('closeTransactionHistory');
        const box = document.getElementById('transactionHistoryBox');

        showBtn.addEventListener('click', () => {
            box.style.display = 'block';
        });

        closeBtn.addEventListener('click', () => {
            box.style.display = 'none';
        });
    });
</script>

</x-app-layout>
