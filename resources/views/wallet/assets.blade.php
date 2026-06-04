<x-app-layout>
    @php
        // Basic coin icons mapping (fallback to generic if not found)
        $coinIcons = [
            'BTC' => '<svg class="w-10 h-10 text-[#f7931a]" fill="currentColor" viewBox="0 0 24 24"><path d="M14.897 10.743c1.077-.282 1.83-1.076 1.83-2.33 0-1.89-1.396-2.583-3.79-2.583H9.422v2.302h1.155c.66 0 .805.326.805.772v6.626c0 .445-.145.772-.805.772H9.422v2.303h3.69c2.477 0 4.103-.787 4.103-2.84 0-1.282-.71-2.176-1.88-2.544l-.438-.138.384-.176v-.164zm-2.073-2.734c1.196 0 1.942.457 1.942 1.488 0 1.055-.788 1.558-2.062 1.558h-1.636V8.009h1.756zm.26 5.86c1.378 0 2.215.534 2.215 1.666 0 1.157-.88 1.706-2.28 1.706h-1.854v-3.372h1.919zm4.916-6.12c0-4.418-3.582-8-8-8s-8 3.582-8 8 3.582 8 8 8 8-3.582 8-8zm-1.5 0c0 3.59-2.91 6.5-6.5 6.5s-6.5-2.91-6.5-6.5 2.91-6.5 6.5-6.5 6.5 2.91 6.5 6.5z"/></svg>',
            'ETH' => '<svg class="w-10 h-10 text-[#627eea]" fill="currentColor" viewBox="0 0 24 24"><path d="M11.944 17.97L4.58 13.62 11.943 24l7.37-10.38-7.372 4.35h.003zM20.069 8.823l-8.122-8.82-8.121 8.82 8.12 4.798 8.123-4.798z"/></svg>',
            'XRP' => '<svg class="w-10 h-10 text-gray-800 dark:text-white" fill="currentColor" viewBox="0 0 24 24"><path d="M22.049 4.35H18.73l-4.14 4.316-2.296-2.39-3.957-4.12h-3.32L11.583 8.99 4.966 15.89h3.32l4.296-4.48 2.296 2.394 3.957 4.124h3.32L15.6 11.39l6.45-7.04z"/></svg>',
            'USDT' => '<svg class="w-10 h-10 text-[#26a17b]" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C6.477 2 2 6.477 2 12s4.477 10 10 10 10-4.477 10-10S17.523 2 12 2zm3.766 8.528c-.287 1.258-1.517 2.115-3.087 2.393v1.854h-1.358v-1.854c-1.57-.278-2.8-1.135-3.087-2.393h7.532zm-7.532-1.332h7.532c.162-.647-.215-1.285-1.135-1.637-1.16-.445-3.666-.484-5.262 0-.92.352-1.297.99-1.135 1.637z"/></svg>',
            'SOL' => '<svg class="w-10 h-10 text-[#14f195]" fill="currentColor" viewBox="0 0 24 24"><path d="M21.2 5.5l-2.4 4.1H3.6l2.4-4.1h15.2zm-15.2 6.3h15.2l-2.4 4.1H3.6l2.4-4.1zm15.2 6.3H6l-2.4 4.1h15.2l2.4-4.1z"/></svg>',
        ];

        // Custom Images Mapping
        $customImages = [
            'BTC' => '',
            'ETH' => '',
            'LTC' => '',
            'BNB' => '',
            'SOL' => '',
            'ADA' => '',
            'DOGE' => '',
            'XRP' => '',
            'USDT' => '',
        ];
    @endphp

    <div class="py-8 px-4 sm:px-6 lg:px-8 max-w-7xl mx-auto space-y-6">

        {{-- Flash Message --}}
        @if(session('success'))
            <div class="bg-green-900/30 border border-green-700/50 rounded-xl p-4 text-green-400 text-sm flex items-center gap-3">
                <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                {{ session('success') }}
            </div>
        @endif

        {{-- Top Navigation & Header --}}
        <div class="bg-[#151c2c] border border-slate-800 rounded-xl px-8 py-6 shadow-sm flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
            <div>
                <a href="{{ route('dashboard') }}" class="text-sm text-gray-400 hover:text-[#0088cc] flex items-center gap-1.5 transition-colors w-fit mb-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                    Back to Dashboard
                </a>
                <h1 class="text-2xl font-bold text-white tracking-tight">Wallet Assets</h1>
            </div>
            
            <div class="flex items-center gap-3">
                @if($wallets->count() < 5)
                    <a href="{{ route('wallet.connect.manual') }}" class="px-4 py-2 text-xs font-bold text-[#0088cc] bg-[#0088cc]/10 hover:bg-[#0088cc]/20 border border-[#0088cc]/30 rounded-lg transition-colors flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                        Add Connection
                    </a>
                @endif
            </div>
        </div>

        {{-- Ticker Tape Widget --}}
        <div class="rounded-xl overflow-hidden border border-slate-800 shadow-sm w-full bg-[#151c2c]">
            <!-- TradingView Widget BEGIN -->
            <div class="tradingview-widget-container">
                <div class="tradingview-widget-container__widget"></div>
                <script type="text/javascript" src="https://s3.tradingview.com/external-embedding/embed-widget-ticker-tape.js" async>
                {
                "symbols": [
                    { "proName": "FOREXCOM:SPXUSD", "title": "S&P 500 Index" },
                    { "proName": "FOREXCOM:NSXUSD", "title": "US 100 Cash CFD" },
                    { "proName": "FX_IDC:EURUSD", "title": "EUR to USD" },
                    { "proName": "BITSTAMP:BTCUSD", "title": "Bitcoin" },
                    { "proName": "BITSTAMP:ETHUSD", "title": "Ethereum" },
                    { "proName": "BINANCE:XRPUSDT", "title": "XRP" },
                    { "proName": "BINANCE:SOLUSDT", "title": "Solana" }
                ],
                "showSymbolLogo": true,
                "isTransparent": true,
                "displayMode": "adaptive",
                "colorTheme": "dark",
                "locale": "en"
                }
                </script>
            </div>
            <!-- TradingView Widget END -->
        </div>

        {{-- Loop through each connected wallet --}}
        @foreach($wallets as $index => $wallet)
            @php
                $balances = is_string($wallet->balances) ? json_decode($wallet->balances, true) : ($wallet->balances ?? []);
                if(!is_array($balances)) $balances = [];
                $activeCoins = array_filter($balances, fn($val) => (float)$val > 0);
                $totalNetWorth = array_sum(array_map('floatval', $activeCoins)) + (float)$wallet->balance;
            @endphp

            <div class="space-y-4">
                {{-- Account Overview for Wallet --}}
                <div class="bg-[#151c2c] border border-slate-800 rounded-xl p-6 sm:p-8 shadow-sm flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <div>
                        <div class="flex items-center gap-2 mb-4">
                            <span class="w-2.5 h-2.5 bg-green-400 rounded-full animate-pulse"></span>
                            <h2 class="text-sm font-semibold text-gray-400 uppercase tracking-wider">{{ $wallet->wallet_name ?: 'Wallet ' . ($index + 1) }} Overview</h2>
                        </div>
                        <div class="flex items-center gap-4">
                            <div class="w-14 h-14 min-w-[56px] min-h-[56px] flex-shrink-0 rounded-xl bg-[#0d1117] border border-slate-700 flex items-center justify-center text-[#0088cc]">
                                <svg class="w-7 h-7 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/></svg>
                            </div>
                            <div>
                                <p class="text-sm text-gray-500 font-semibold mb-1">Total Balance</p>
                                <h3 class="text-3xl sm:text-4xl font-bold text-white">${{ number_format($totalNetWorth, 2) }}</h3>
                            </div>
                        </div>
                    </div>

                    <div class="shrink-0 flex items-center">
                        @if($wallet->is_disconnect_pending)
                            <span class="px-4 py-2 text-xs font-bold text-yellow-500 bg-yellow-500/10 border border-yellow-500/30 rounded-lg flex items-center gap-2 cursor-not-allowed">
                                <svg class="w-4 h-4 animate-spin" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                                Disconnect Pending
                            </span>
                        @else
                            <form method="POST" action="{{ route('wallet.disconnect', $wallet) }}" class="inline-block">
                                @csrf
                                @method('DELETE')
                                <button type="submit" onclick="return confirm('Are you sure you want to disconnect this wallet?');" class="px-4 py-2 text-xs font-bold text-red-400 bg-red-400/10 border border-red-800/50 hover:bg-red-900/20 rounded-lg transition-colors">
                                    Disconnect Wallet
                                </button>
                            </form>
                        @endif
                    </div>
                </div>

                {{-- Coin Balances for Wallet --}}
                <div class="bg-[#151c2c] border border-slate-800 rounded-xl p-6 sm:p-8 shadow-sm">
                    <h2 class="text-sm font-bold text-[#8b5cf6] mb-6 tracking-wide">Assets in {{ $wallet->wallet_name ?: 'Wallet ' . ($index + 1) }}</h2>
                    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
                        @if(empty($activeCoins))
                            <div class="col-span-full p-8 bg-[#0d1117] border border-slate-800 rounded-xl text-center flex flex-col items-center justify-center shadow-sm">
                                <svg class="w-8 h-8 text-slate-600 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 12V8H6a2 2 0 01-2-2c0-1.1.9-2 2-2h12v4"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 6v12c0 1.1.9 2 2 2h14v-4H6a2 2 0 01-2-2V6z"></path></svg>
                                <p class="text-sm text-gray-500">No active coin balances.</p>
                            </div>
                        @else
                            @foreach($activeCoins as $coin => $amount)
                            <div class="bg-[#0d1117] border border-slate-800 rounded-xl p-8 shadow-sm hover:border-slate-600 transition-all flex flex-col items-center justify-center text-center">
                                {{-- Output proper icon: Custom Image -> SVG -> Fallback Letter --}}
                                @if(isset($customImages[strtoupper($coin)]) && $customImages[strtoupper($coin)] !== '')
                                    <img src="{{ asset('images/' . $customImages[strtoupper($coin)]) }}" class="w-10 h-10 object-contain rounded-full bg-[#151c2c] p-1 border border-slate-700">
                                @elseif(isset($coinIcons[strtoupper($coin)]))
                                    {!! $coinIcons[strtoupper($coin)] !!}
                                @else
                                    <div class="w-10 h-10 rounded-full bg-[#151c2c] border border-slate-700 flex items-center justify-center text-gray-400 font-bold">
                                        {{ substr($coin, 0, 1) }}
                                    </div>
                                @endif
                                <h3 class="text-sm font-semibold text-gray-400 mt-4">{{ $coin }}</h3>
                                <p class="text-xl font-bold text-white mt-1">{{ number_format($amount, 8) }}</p>
                            </div>
                            @endforeach
                        @endif
                    </div>
                </div>
            </div>
        @endforeach

        {{-- TradingView Symbol Overview Widget --}}
        <div class="bg-[#151c2c] border border-slate-800 rounded-xl shadow-sm overflow-hidden" style="height: 600px;">
            <!-- TradingView Widget BEGIN -->
            <div class="tradingview-widget-container" style="height: 100%; width: 100%;">
              <div class="tradingview-widget-container__widget" style="height: calc(100% - 32px); width: 100%;"></div>
              <div class="tradingview-widget-copyright"><a href="https://www.tradingview.com/markets/" rel="noopener nofollow" target="_blank"><span class="blue-text">World markets</span></a> by TradingView</div>
              <script type="text/javascript" src="https://s3.tradingview.com/external-embedding/embed-widget-symbol-overview.js" async>
              {
              "lineWidth": 2,
              "lineType": 0,
              "chartType": "area",
              "fontColor": "rgb(106, 109, 120)",
              "gridLineColor": "rgba(242, 242, 242, 0.06)",
              "volumeUpColor": "rgba(34, 171, 148, 0.5)",
              "volumeDownColor": "rgba(247, 82, 95, 0.5)",
              "backgroundColor": "rgba(21, 28, 44, 1)",
              "widgetFontColor": "#DBDBDB",
              "upColor": "#22ab94",
              "downColor": "#f7525f",
              "borderUpColor": "#22ab94",
              "borderDownColor": "#f7525f",
              "wickUpColor": "#22ab94",
              "wickDownColor": "#f7525f",
              "colorTheme": "dark",
              "isTransparent": true,
              "locale": "en",
              "chartOnly": false,
              "scalePosition": "right",
              "scaleMode": "Normal",
              "fontFamily": "-apple-system, BlinkMacSystemFont, Trebuchet MS, Roboto, Ubuntu, sans-serif",
              "valuesTracking": "1",
              "changeMode": "price-and-percent",
              "symbols": [
                [
                  "CRYPTOCAP:XRP|1D"
                ],
                [
                  "BINANCE:BTCUSDT|1D"
                ],
                [
                  "BITSTAMP:ETHUSD|1D"
                ],
                [
                  "CRYPTOCAP:USDT|1D"
                ]
              ],
              "dateRanges": [
                "1d|1",
                "1m|30",
                "3m|60",
                "12m|1D",
                "60m|1W",
                "all|1M"
              ],
              "fontSize": "10",
              "headerFontSize": "medium",
              "autosize": true,
              "width": "100%",
              "height": "100%",
              "noTimeScale": false,
              "hideDateRanges": false,
              "hideMarketStatus": false,
              "hideSymbolLogo": false
            }
              </script>
            </div>
            <!-- TradingView Widget END -->
        </div>

    </div>
</x-app-layout>
