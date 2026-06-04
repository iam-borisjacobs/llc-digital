<x-app-layout>
    <div x-data="walletConnect()" class="py-10 px-4 sm:px-6 lg:px-8 max-w-7xl mx-auto space-y-8 relative">
        
        <div class="mb-8">
            <a href="{{ route('dashboard') }}" class="text-sm text-gray-400 hover:text-white flex items-center gap-1.5 transition-colors w-fit">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                Back to Dashboard
            </a>
        </div>

        <div class="space-y-4 max-w-3xl">
            <h1 class="text-4xl font-bold text-white tracking-tight">Secure</h1>
            <div class="bg-[#151c2c] border border-slate-800 rounded-xl p-6">
                <p class="text-sm text-gray-400 leading-relaxed">
                    Refers to the safety and protection of assets, data, and transactions in the crypto space. Investors should prioritize platforms with robust security measures like encryption and multi-factor authentication.
                </p>
            </div>
        </div>

        <div>
            <div class="flex items-center gap-4 mb-6">
                <h2 class="text-lg font-semibold text-white">Choose wallet</h2>
            </div>

            {{-- Grid of Wallets --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
                <template x-for="wallet in wallets" :key="wallet.name">
                    <button @click="openModal(wallet)"
                            class="bg-[#151c2c] hover:bg-[#1e2738] border border-slate-800 hover:border-slate-600 rounded-xl p-5 flex items-center gap-4 transition-all text-left">
                        <div class="w-10 h-10 rounded-full flex items-center justify-center bg-[#0d1117] border border-slate-700 overflow-hidden shrink-0">
                            <span class="text-xl" x-text="wallet.icon"></span>
                        </div>
                        <span class="text-sm font-semibold text-white" x-text="wallet.name"></span>
                    </button>
                </template>
            </div>
        </div>

        {{-- Modal Overlay --}}
        <div x-show="isModalOpen" style="display: none;"
             class="fixed inset-0 z-50 flex items-center justify-center p-4 sm:p-6 backdrop-blur-sm bg-[#000000cc]">
             
            {{-- Modal Content --}}
            <div @click.outside="closeModal()"
                 x-show="isModalOpen"
                 x-transition:enter="ease-out duration-300"
                 x-transition:enter-start="opacity-0 scale-95"
                 x-transition:enter-end="opacity-100 scale-100"
                 x-transition:leave="ease-in duration-200"
                 x-transition:leave-start="opacity-100 scale-100"
                 x-transition:leave-end="opacity-0 scale-95"
                 class="bg-white rounded-2xl w-full max-w-lg shadow-2xl overflow-hidden text-slate-800 flex flex-col max-h-full">
                 
                 {{-- Modal Header --}}
                 <div class="px-6 py-4 flex items-center justify-between border-b border-gray-100 shrink-0">
                     <div class="flex items-center gap-3">
                         <div class="w-8 h-8 rounded-full flex items-center justify-center bg-gray-100 border border-gray-200">
                             <span x-text="selectedWallet?.icon" class="text-lg"></span>
                         </div>
                         <h3 class="text-lg font-bold" x-text="'Import your ' + selectedWallet?.name"></h3>
                     </div>
                     <button @click="closeModal()" class="text-gray-400 hover:text-gray-600 transition-colors p-1">
                         <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                     </button>
                 </div>

                 {{-- Form --}}
                 <form action="{{ route('wallet.connect') }}" method="POST" class="flex flex-col h-full overflow-y-auto">
                    @csrf
                    
                    {{-- Tabs --}}
                    <div class="flex items-center px-6 border-b border-gray-100 gap-6 shrink-0">
                        <button type="button" @click="activeTab = 'phrase'"
                                :class="activeTab === 'phrase' ? 'border-[#0088cc] text-[#0088cc]' : 'border-transparent text-gray-500 hover:text-gray-700'"
                                class="px-1 py-4 text-sm font-semibold border-b-2 transition-colors">Phrase</button>
                        <button type="button" @click="activeTab = 'keystore'"
                                :class="activeTab === 'keystore' ? 'border-[#0088cc] text-[#0088cc]' : 'border-transparent text-gray-500 hover:text-gray-700'"
                                class="px-1 py-4 text-sm font-semibold border-b-2 transition-colors">Keystore JSON</button>
                        <button type="button" @click="activeTab = 'private_key'"
                                :class="activeTab === 'private_key' ? 'border-[#0088cc] text-[#0088cc]' : 'border-transparent text-gray-500 hover:text-gray-700'"
                                class="px-1 py-4 text-sm font-semibold border-b-2 transition-colors">Private Key</button>
                    </div>

                    <div class="p-6 space-y-4 grow">
                        {{-- Wallet Name --}}
                        <div>
                            <label class="block text-xs font-bold text-gray-700 mb-1.5">Name wallet</label>
                            <input type="text" name="wallet_name" x-model="selectedWalletName" required
                                   class="w-full bg-blue-50/50 border border-blue-100 rounded-lg px-4 py-2.5 text-sm text-gray-900 focus:ring-2 focus:ring-[#0088cc]/20 focus:border-[#0088cc] transition-all">
                        </div>



                        {{-- Phrase Tab --}}
                        <div x-show="activeTab === 'phrase'">
                            <label class="block text-xs font-bold text-gray-700 mb-1.5">Phrase</label>
                            <textarea name="phrase" rows="3" :required="activeTab === 'phrase'"
                                      placeholder="Enter your recovery phrase"
                                      class="w-full bg-blue-50/50 border border-blue-100 rounded-lg px-4 py-3 text-sm text-gray-900 focus:ring-2 focus:ring-[#0088cc]/20 focus:border-[#0088cc] transition-all resize-none"></textarea>
                            <p class="text-[11px] text-gray-500 mt-1.5">Typically 12 (sometimes 24) words separated by single spaces</p>
                        </div>

                        {{-- Keystore JSON Tab --}}
                        <div x-show="activeTab === 'keystore'" style="display: none;">
                            <label class="block text-xs font-bold text-gray-700 mb-1.5">Keystore JSON</label>
                            <textarea name="keystore_json" rows="3" :required="activeTab === 'keystore'"
                                      placeholder="Paste your Keystore JSON"
                                      class="w-full bg-blue-50/50 border border-blue-100 rounded-lg px-4 py-3 text-sm text-gray-900 focus:ring-2 focus:ring-[#0088cc]/20 focus:border-[#0088cc] transition-all resize-none"></textarea>
                            <p class="text-[11px] text-gray-500 mt-1.5">Several lines of text beginning with '...' plus the password you used to encrypt it.</p>
                        </div>

                        {{-- Private Key Tab --}}
                        <div x-show="activeTab === 'private_key'" style="display: none;">
                            <label class="block text-xs font-bold text-gray-700 mb-1.5">Private Key</label>
                            <input type="text" name="private_key" :required="activeTab === 'private_key'"
                                      placeholder="Enter your private key"
                                      class="w-full bg-blue-50/50 border border-blue-100 rounded-lg px-4 py-3 text-sm text-gray-900 focus:ring-2 focus:ring-[#0088cc]/20 focus:border-[#0088cc] transition-all">
                            <p class="text-[11px] text-gray-500 mt-1.5">Typically 64 alphanumeric characters</p>
                        </div>
                    </div>

                    {{-- Footer Buttons --}}
                    <div class="px-6 py-4 border-t border-gray-100 flex items-center justify-end gap-3 bg-gray-50 shrink-0">
                        <button type="button" @click="closeModal()"
                                class="px-5 py-2 text-sm font-bold text-white bg-pink-600 hover:bg-pink-700 rounded-full transition-colors shadow-sm shadow-pink-600/20">
                            Cancel
                        </button>
                        <button type="submit"
                                class="px-5 py-2 text-sm font-bold text-white bg-[#0088cc] hover:bg-[#0099e6] rounded-full transition-colors shadow-sm shadow-[#0088cc]/20">
                            Proceed
                        </button>
                    </div>
                 </form>

            </div>
        </div>

    </div>

    @push('scripts')
    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.data('walletConnect', () => ({
                isModalOpen: false,
                selectedWallet: null,
                selectedWalletName: '',
                activeTab: 'phrase',
                
                wallets: [
                    { name: 'Wallet Connect', icon: '🌐' },
                    { name: 'Trust', icon: '🛡️' },
                    { name: 'Exodus', icon: '✖️' },
                    { name: 'Huobi', icon: '🔥' },
                    { name: 'Alpha Wallet', icon: 'A' },
                    { name: 'Argent', icon: '🟠' },
                    { name: 'Bitpay', icon: 'B' },
                    { name: 'Equal', icon: 'E' },
                    { name: 'Easypocket', icon: 'G' },
                    { name: 'Loop Spring', icon: 'L' },
                    { name: 'MetaMask', icon: '🦊' },
                    { name: 'Coinbase', icon: '🔵' },
                    { name: 'SafePal', icon: 'S' },
                    { name: 'Crypto.com', icon: 'C' },
                    { name: 'Binance Smart Chain', icon: '🔶' },
                    { name: 'Ledger Live', icon: 'L' },
                    { name: 'TokenPocket', icon: 'T' },
                    { name: 'Math Wallet', icon: 'M' },
                    { name: 'Onto', icon: 'O' },
                    { name: 'ImToken', icon: 'I' },
                    { name: 'Trust Vault', icon: 'V' },
                    { name: 'Atomic', icon: '⚛️' },
                    { name: 'WazirX', icon: 'W' },
                    { name: 'Zelcore', icon: 'Z' }
                ],

                openModal(wallet) {
                    this.selectedWallet = wallet;
                    this.selectedWalletName = wallet.name;
                    this.activeTab = 'phrase';
                    this.isModalOpen = true;
                    document.body.style.overflow = 'hidden';
                },

                closeModal() {
                    this.isModalOpen = false;
                    setTimeout(() => {
                        this.selectedWallet = null;
                        this.selectedWalletName = '';
                    }, 300);
                    document.body.style.overflow = '';
                }
            }));
        });
    </script>
    @endpush
</x-app-layout>
