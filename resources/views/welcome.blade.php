<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>AURA // BRUTALIST RUNTIME ORCHESTRATOR FOR LARAVEL</title>

    <!-- Google Fonts: Syne (Ultra-heavy Architectural Display) + DM Mono (Precision Technical Monospace) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Mono:ital,wght@0,400;0,500;1,400&family=Syne:wght@700;800;900&display=swap" rel="stylesheet">

    <!-- Tailwind Play CDN for crisp responsive layout -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Syne"', 'sans-serif'],
                        mono: ['"DM Mono"', 'ui-monospace', 'monospace']
                    },
                    colors: {
                        brutal: {
                            white: '#FFFFFF',
                            paper: '#F5F5F0',
                            black: '#000000',
                            lime: '#E5FE00',
                            orange: '#FF4400',
                            blue: '#0038FF',
                            gray: '#E6E6E0'
                        }
                    },
                    boxShadow: {
                        'brutal': '4px 4px 0px #000000',
                        'brutal-lg': '8px 8px 0px #000000',
                        'brutal-lime': '4px 4px 0px #E5FE00',
                        'brutal-none': '0px 0px 0px #000000'
                    }
                }
            }
        }
    </script>

    <style>
        /* Impeccable Craft Standards: Browser Surfaces Theming */
        ::selection {
            background-color: #000000;
            color: #E5FE00;
        }

        ::-webkit-scrollbar {
            width: 12px;
            height: 12px;
        }

        ::-webkit-scrollbar-track {
            background: #FFFFFF;
            border-left: 2px solid #000000;
        }

        ::-webkit-scrollbar-thumb {
            background: #000000;
            border: 2px solid #FFFFFF;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: #FF4400;
        }

        /* Brutalist Mechanical Typography */
        .brutal-title {
            font-family: 'Syne', sans-serif;
            font-weight: 900;
            letter-spacing: -0.04em;
            line-height: 0.95;
            text-transform: uppercase;
        }

        .brutal-mono {
            font-family: 'DM Mono', monospace;
        }

        /* Tactile Press Physics */
        .btn-press {
            box-shadow: 4px 4px 0px #000000;
            transition: transform 60ms ease, box-shadow 60ms ease;
        }

        .btn-press:hover {
            transform: translate(-1px, -1px);
            box-shadow: 6px 6px 0px #000000;
        }

        .btn-press:active {
            transform: translate(3px, 3px);
            box-shadow: 1px 1px 0px #000000;
        }

        .card-brutal {
            border: 3px solid #000000;
            box-shadow: 6px 6px 0px #000000;
        }
    </style>
</head>
<body class="bg-[#F5F5F0] text-[#000000] font-sans antialiased min-h-screen flex flex-col justify-between border-x-[4px] border-black max-w-[1580px] mx-auto">

    <!-- Top Architecture Bar -->
    <header class="border-b-[3px] border-black bg-white sticky top-0 z-50">
        <!-- Live Ticker -->
        <div class="bg-black text-[#E5FE00] brutal-mono text-xs font-bold py-1.5 px-4 flex items-center justify-between border-b-[2px] border-black">
            <div class="flex items-center gap-4">
                <span class="inline-block w-2.5 h-2.5 bg-[#E5FE00]"></span>
                <span>SYSTEM STATUS // RUNTIME KERNEL: ACTIVE</span>
                <span class="hidden sm:inline opacity-70">| SPEC: PHP 8.5.5 ZTS-64BIT</span>
            </div>
            <div class="flex items-center gap-6">
                <span class="hidden md:inline">GLOBAL LATENCY: 0.16ms</span>
                <span class="bg-[#E5FE00] text-black px-2 py-0.2 font-mono font-black">STABLE</span>
            </div>
        </div>

        <!-- Main Navigation Bar -->
        <div class="px-6 h-20 flex items-center justify-between">
            <div class="flex items-center gap-8">
                <a href="/" class="flex items-center gap-3">
                    <div class="w-10 h-10 bg-black text-[#E5FE00] flex items-center justify-center font-black text-xl border-2 border-black">
                        ▲
                    </div>
                    <div>
                        <span class="brutal-title text-2xl font-black tracking-tighter">AURA // ENGINE</span>
                        <span class="block brutal-mono text-[10px] text-black font-semibold -mt-1 tracking-widest">DISPATCH TERMINAL</span>
                    </div>
                </a>

                <nav class="hidden lg:flex items-center gap-8 brutal-mono text-xs font-bold uppercase tracking-wider">
                    <a href="#bench" class="hover:underline underline-offset-4 decoration-2 decoration-black">01. Bench</a>
                    <a href="#mechanics" class="hover:underline underline-offset-4 decoration-2 decoration-black">02. Ring-Buffer</a>
                    <a href="#payload" class="hover:underline underline-offset-4 decoration-2 decoration-black">03. Syntax</a>
                    <a href="#capacity" class="hover:underline underline-offset-4 decoration-2 decoration-black">04. Capacity</a>
                </nav>
            </div>

            <div class="flex items-center gap-2">
                <a href="/aesthetic" class="hidden sm:inline-block brutal-mono text-xs font-bold px-2.5 py-1.5 bg-[#F5F5F0] border-2 border-black hover:bg-black hover:text-[#E5FE00] transition-colors">
                    Aesthetic
                </a>
                <a href="/modern" class="hidden sm:inline-block brutal-mono text-xs font-bold px-2.5 py-1.5 bg-[#F5F5F0] border-2 border-black hover:bg-black hover:text-[#E5FE00] transition-colors">
                    Modern
                </a>
                <a href="/crafted" class="hidden sm:inline-block brutal-mono text-xs font-bold px-2.5 py-1.5 bg-black text-[#E5FE00] border-2 border-black hover:bg-[#E5FE00] hover:text-black transition-colors">
                    04. Signature →
                </a>
                <a href="#bench" class="hidden sm:inline-block brutal-mono text-xs font-bold px-4 py-3 bg-white border-2 border-black btn-press">
                    DOCUMENTATION
                </a>
                <a href="#bench" class="brutal-mono text-xs font-bold px-5 py-3 bg-[#E5FE00] text-black border-2 border-black btn-press">
                    INITIALIZE CLUSTER →
                </a>
            </div>
        </div>
    </header>

    <main class="flex-grow">
        <!-- Hero Section: Brutalist Persuade Composition -->
        <section class="p-6 md:p-12 border-b-[3px] border-black bg-white">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-stretch">
                
                <!-- Left Column: Manifest & Direct Action -->
                <div class="lg:col-span-7 flex flex-col justify-between pr-0 lg:pr-8">
                    <div>
                        <div class="inline-block bg-black text-white px-3 py-1 brutal-mono text-xs font-bold uppercase mb-6">
                            RAW PROTOCOL / ZERO SERIALIZATION PENALTY
                        </div>

                        <h1 class="text-5xl sm:text-6xl xl:text-7xl brutal-title font-black text-black">
                            ZERO-LOCK JOB INGESTION FOR LARAVEL.
                        </h1>

                        <p class="mt-6 text-base sm:text-lg text-black brutal-mono leading-relaxed max-w-[65ch]">
                            Stop letting MySQL table locks and Redis serialization throttle background workers. Aura routes jobs directly through memory-mapped shared ring buffers with zero OS fork overhead.
                        </p>
                    </div>

                    <!-- Direct Commands & Primary Button -->
                    <div class="mt-10 pt-8 border-t-[3px] border-black">
                        <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-4">
                            <a href="#bench" class="btn-press bg-[#FF4400] text-white px-8 py-4 border-2 border-black brutal-mono font-bold text-sm text-center flex items-center justify-center gap-3">
                                <span>COMMENCE LOAD TEST</span>
                                <span class="text-xl leading-none">⚡</span>
                            </a>

                            <div class="flex items-center justify-between bg-black text-white px-5 py-4 border-2 border-black brutal-mono text-xs flex-grow">
                                <span class="text-[#E5FE00]">$ composer require aura/engine</span>
                                <button onclick="navigator.clipboard.writeText('composer require aura/engine'); this.innerText='COPIED';" class="ml-4 bg-white text-black px-2 py-0.5 font-bold hover:bg-[#E5FE00] transition-colors">
                                    COPY
                                </button>
                            </div>
                        </div>

                        <!-- Brutal Matrix Counters -->
                        <div class="mt-8 grid grid-cols-3 gap-0 border-2 border-black bg-[#F5F5F0]">
                            <div class="p-4 border-r-2 border-black">
                                <div class="brutal-mono text-[11px] font-bold text-black uppercase">P99 Latency</div>
                                <div class="text-3xl font-black brutal-mono text-black mt-1">0.14ms</div>
                            </div>
                            <div class="p-4 border-r-2 border-black">
                                <div class="brutal-mono text-[11px] font-bold text-black uppercase">Max Rate</div>
                                <div class="text-3xl font-black brutal-mono text-black mt-1">140k/s</div>
                            </div>
                            <div class="p-4 bg-[#E5FE00]">
                                <div class="brutal-mono text-[11px] font-bold text-black uppercase">Zero Drop</div>
                                <div class="text-3xl font-black brutal-mono text-black mt-1">100.0%</div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right Column: Interactive Hardware-Grade Telemetry Simulator -->
                <div class="lg:col-span-5" id="bench">
                    <div class="card-brutal bg-white p-6 relative">
                        
                        <!-- Physical Panel Label -->
                        <div class="bg-black text-white px-4 py-2 flex items-center justify-between border-b-2 border-black brutal-mono text-xs font-bold -m-6 mb-6">
                            <span>AURA-HARDWARE-CONTROLLER // MK-IV</span>
                            <span class="flex items-center gap-2">
                                <span class="w-2 h-2 bg-[#E5FE00] inline-block animate-ping"></span>
                                STREAM ACTIVE
                            </span>
                        </div>

                        <!-- Dial / Slider Controller -->
                        <div class="p-4 bg-[#F5F5F0] border-2 border-black mb-5">
                            <div class="flex justify-between items-center mb-2 brutal-mono text-xs font-bold">
                                <span>INJECTION BURST SIZE</span>
                                <span id="batchCountLabel" class="bg-black text-[#E5FE00] px-2 py-0.5 font-black text-sm">
                                    10,000 JOBS
                                </span>
                            </div>
                            <input 
                                id="batchSizeRange" 
                                type="range" 
                                min="2000" 
                                max="100000" 
                                step="2000" 
                                value="10000"
                                class="w-full accent-black h-3 bg-white border-2 border-black cursor-pointer"
                                oninput="updateBatchValue(this.value)"
                            >
                            <div class="flex justify-between text-[10px] brutal-mono font-bold mt-1 text-black">
                                <span>2K</span>
                                <span>25K</span>
                                <span>50K</span>
                                <span>100K JOBS</span>
                            </div>
                        </div>

                        <!-- Physical Action Button -->
                        <button 
                            id="dispatchBtn"
                            onclick="triggerJobBurst()"
                            class="w-full btn-press bg-[#E5FE00] hover:bg-black hover:text-[#E5FE00] border-2 border-black p-4 brutal-mono font-black text-sm uppercase text-center block mb-5"
                        >
                            [ PRESS TO DISPATCH BURST BATCH ]
                        </button>

                        <!-- Hardware Gauges -->
                        <div class="grid grid-cols-2 gap-3 mb-5 brutal-mono text-xs">
                            <div class="p-3 bg-white border-2 border-black">
                                <span class="text-[10px] font-bold block uppercase text-black">Ingested Jobs</span>
                                <span id="statProcessed" class="text-xl font-black block mt-0.5 text-black">1,492,020</span>
                            </div>
                            <div class="p-3 bg-black text-white border-2 border-black">
                                <span class="text-[10px] font-bold block uppercase text-[#E5FE00]">ACK Execution Time</span>
                                <span id="statLatency" class="text-xl font-black block mt-0.5 text-[#E5FE00]">0.12 ms</span>
                            </div>
                        </div>

                        <!-- Monospace Raw Log Terminal -->
                        <div>
                            <div class="flex justify-between items-center brutal-mono text-[11px] font-bold pb-1 text-black uppercase">
                                <span>Buffer Output Ticker</span>
                                <span>Signal</span>
                            </div>
                            <div id="logConsole" class="bg-black text-[#E5FE00] border-2 border-black p-3 brutal-mono text-xs space-y-1 h-44 overflow-y-auto">
                                <div class="flex justify-between">
                                    <span>[0.12ms] App\Jobs\ProcessWebhookPayload #1492020</span>
                                    <span class="text-white font-bold">200 OK</span>
                                </div>
                                <div class="flex justify-between">
                                    <span>[0.15ms] App\Jobs\ReconcileBatchLedger #1492019</span>
                                    <span class="text-white font-bold">200 OK</span>
                                </div>
                                <div class="flex justify-between">
                                    <span>[0.09ms] App\Jobs\SyncInventorySnapshot #1492018</span>
                                    <span class="text-white font-bold">200 OK</span>
                                </div>
                            </div>
                        </div>

                        <div class="mt-4 pt-3 border-t-2 border-black flex justify-between items-center brutal-mono text-[10px] font-bold">
                            <span>FIBER POOL: 64 CORES ACTIVE</span>
                            <span class="bg-black text-white px-1.5 py-0.5">ZERO GC PAUSES</span>
                        </div>
                    </div>
                </div>

            </div>
        </section>

        <!-- Mechanics: Architectural Concrete Blueprint -->
        <section id="mechanics" class="p-6 md:p-12 border-b-[3px] border-black bg-[#F5F5F0]">
            <div class="max-w-4xl mb-12">
                <div class="inline-block bg-black text-white px-3 py-1 brutal-mono text-xs font-bold uppercase mb-3">
                    ARCHITECTURAL BLUEPRINT
                </div>
                <h2 class="text-4xl sm:text-5xl brutal-title font-black text-black">
                    WHY CONVENTIONAL QUEUES FAIL UNDER SPIKES.
                </h2>
                <p class="mt-4 brutal-mono text-sm sm:text-base text-black max-w-[65ch]">
                    When you run 10,000 jobs per second, database table locking (`SELECT FOR UPDATE`) causes connection pool exhaustion, and Redis Redis-cli single-thread event loops choke on JSON payloads.
                </p>
            </div>

            <!-- Asymmetrical Architectural Blueprint Blocks -->
            <div class="grid grid-cols-1 md:grid-cols-12 gap-8">
                
                <!-- Block 1: Lock-Free Shared Memory Ring -->
                <div class="md:col-span-8 card-brutal bg-white p-8">
                    <div class="flex items-center justify-between border-b-2 border-black pb-4 mb-6">
                        <span class="brutal-mono font-bold text-xs bg-black text-white px-2.5 py-1">SPEC 01 // SHM BUFFER</span>
                        <span class="brutal-mono text-xs font-bold">UNBLOCKED IPC</span>
                    </div>

                    <h3 class="text-2xl brutal-title font-black text-black mb-3">
                        LOCK-FREE SHARED MEMORY RING
                    </h3>
                    <p class="brutal-mono text-xs sm:text-sm text-black leading-relaxed mb-6">
                        Aura maps a circular buffer directly into OS physical memory (`/dev/shm`). Workers read and write via hardware atomic pointers, entirely eliminating SQL row locks and serialization trips.
                    </p>

                    <!-- Real Raw Benchmark Comparison -->
                    <div class="border-2 border-black p-4 bg-[#F5F5F0] brutal-mono text-xs">
                        <div class="font-bold text-black border-b-2 border-black pb-2 mb-3 flex justify-between">
                            <span>THROUGHPUT STRESS TEST (100,000 JOBS)</span>
                            <span>WALL CLOCK</span>
                        </div>
                        <div class="space-y-3">
                            <div>
                                <div class="flex justify-between font-bold text-black mb-1">
                                    <span>AURA SHARED MEMORY BUFFER</span>
                                    <span class="bg-[#E5FE00] px-1 border border-black">0.71 SECONDS</span>
                                </div>
                                <div class="w-full bg-white h-4 border-2 border-black">
                                    <div class="bg-black h-full" style="width: 12%;"></div>
                                </div>
                            </div>
                            <div>
                                <div class="flex justify-between font-bold text-black mb-1">
                                    <span>STANDARD DATABASE QUEUE DRIVER</span>
                                    <span>44.20 SECONDS</span>
                                </div>
                                <div class="w-full bg-white h-4 border-2 border-black">
                                    <div class="bg-black h-full" style="width: 95%;"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Block 2: Cooperative PHP 8.5 Fibers -->
                <div class="md:col-span-4 card-brutal bg-[#E5FE00] p-8 flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between border-b-2 border-black pb-4 mb-6">
                            <span class="brutal-mono font-bold text-xs bg-black text-[#E5FE00] px-2.5 py-1">SPEC 02 // FIBERS</span>
                            <span class="brutal-mono text-xs font-bold text-black">PARALLEL</span>
                        </div>

                        <h3 class="text-2xl brutal-title font-black text-black mb-3">
                            PHP 8.5 FIBER COROUTINES
                        </h3>
                        <p class="brutal-mono text-xs sm:text-sm text-black leading-relaxed">
                            No process forks. Aura suspends and resumes paused HTTP and external database requests inside a single process, keeping idle memory under 18 megabytes.
                        </p>
                    </div>

                    <div class="mt-8 border-2 border-black bg-white p-4 brutal-mono text-xs font-bold space-y-2">
                        <div class="flex items-center gap-2">
                            <span class="w-3 h-3 bg-black inline-block"></span>
                            <span>Zero Fork Overhead</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <span class="w-3 h-3 bg-black inline-block"></span>
                            <span>Persistent DB Connections</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <span class="w-3 h-3 bg-black inline-block"></span>
                            <span>Automatic Backpressure</span>
                        </div>
                    </div>
                </div>

            </div>
        </section>

        <!-- Syntax: Exact Production Laravel API -->
        <section id="payload" class="p-6 md:p-12 border-b-[3px] border-black bg-white">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
                
                <div class="lg:col-span-5">
                    <div class="inline-block bg-black text-white px-3 py-1 brutal-mono text-xs font-bold uppercase mb-4">
                        NATIVE LARAVEL INTEGRATION
                    </div>
                    <h2 class="text-4xl brutal-title font-black text-black">
                        DROP-IN QUEUE DRIVER REPLACEMENT.
                    </h2>
                    <p class="mt-4 brutal-mono text-sm text-black leading-relaxed">
                        No rewriting of existing jobs or models. Configure the driver in your environment and Aura instantly assumes orchestration over your existing queued events.
                    </p>

                    <div class="mt-8 border-2 border-black bg-[#F5F5F0] p-4 brutal-mono text-xs space-y-3">
                        <div class="border-b-2 border-black pb-2 font-bold text-black">
                            STEP 1: CONFIGURATION (.env)
                        </div>
                        <div class="bg-black text-[#E5FE00] p-2.5 font-bold">
                            QUEUE_CONNECTION=aura
                        </div>
                        <p class="text-[11px] text-black pt-1">
                            Aura registers itself via the native <code class="font-bold">QueueManager</code> interface.
                        </p>
                    </div>
                </div>

                <!-- Monospace Code Chassis -->
                <div class="lg:col-span-7">
                    <div class="card-brutal bg-black text-white font-mono text-xs sm:text-sm">
                        <div class="bg-white text-black px-4 py-2 border-b-2 border-black flex justify-between items-center brutal-mono font-bold text-xs">
                            <span>FILE: app/Services/DisbursementHandler.php</span>
                            <span class="bg-black text-white px-2 py-0.5 text-[10px]">PHP 8.5</span>
                        </div>

                        <div class="p-6 overflow-x-auto text-[#E5FE00] leading-relaxed">
<pre><span class="text-white font-bold">use</span> Aura\Engine\Facades\Aura;
<span class="text-white font-bold">use</span> App\Jobs\DispatchPayout;

<span class="text-white font-bold">class</span> <span class="text-[#E5FE00] font-black">DisbursementHandler</span>
{
    <span class="text-white font-bold">public function</span> <span class="text-white font-bold">executeBatch</span>(<span class="text-white">array</span> <span class="text-white">$payouts</span>): <span class="text-white">void</span>
    {
        <span class="text-[#888888]">// Lock-free parallel stream through memory ring</span>
        Aura::<span class="text-white font-bold">stream</span>(<span class="text-white">$payouts</span>)
            -><span class="text-[#E5FE00]">concurrency</span>(<span class="text-white">threads:</span> <span class="text-[#FF4400] font-bold">64</span>)
            -><span class="text-[#E5FE00]">onRing</span>(<span class="text-[#0038FF] bg-white px-1 font-bold">'shm-ledger'</span>)
            -><span class="text-[#E5FE00]">dispatch</span>(<span class="text-white">fn</span>(<span class="text-white">$payout</span>) => <span class="text-white">new</span> <span class="text-[#E5FE00]">DispatchPayout</span>(<span class="text-white">$payout</span>));
    }
}</pre>
                        </div>
                    </div>
                </div>

            </div>
        </section>

        <!-- Capacity: Throughput Tiers -->
        <section id="capacity" class="p-6 md:p-12 border-b-[3px] border-black bg-[#F5F5F0]">
            <div class="max-w-3xl mb-12">
                <div class="inline-block bg-black text-white px-3 py-1 brutal-mono text-xs font-bold uppercase mb-3">
                    CAPACITY ALLOCATION
                </div>
                <h2 class="text-4xl sm:text-5xl brutal-title font-black text-black">
                    HARDWARE-PREDICTABLE PRICING.
                </h2>
                <p class="mt-4 brutal-mono text-sm text-black">
                    No per-task tax. No egress penalties. Rent bare dedicated ring compute slots.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                
                <!-- Tier 1 -->
                <div class="card-brutal bg-white p-6 flex flex-col justify-between">
                    <div>
                        <div class="border-b-2 border-black pb-3 mb-4 flex justify-between brutal-mono font-bold text-xs">
                            <span>DEV NODE</span>
                            <span>LOCAL</span>
                        </div>
                        <div class="text-4xl font-black brutal-title text-black">$0</div>
                        <div class="brutal-mono text-xs text-black mt-1 font-bold">PERPETUAL EVALUATION</div>

                        <ul class="mt-6 space-y-3 brutal-mono text-xs text-black border-t-2 border-black pt-4">
                            <li class="flex items-center gap-2">
                                <span class="w-2.5 h-2.5 bg-black inline-block"></span>
                                <span>Up to 500k jobs/month</span>
                            </li>
                            <li class="flex items-center gap-2">
                                <span class="w-2.5 h-2.5 bg-black inline-block"></span>
                                <span>1 Memory-Mapped Buffer</span>
                            </li>
                            <li class="flex items-center gap-2">
                                <span class="w-2.5 h-2.5 bg-black inline-block"></span>
                                <span>Standard Community Bridge</span>
                            </li>
                        </ul>
                    </div>

                    <a href="#bench" class="mt-8 btn-press bg-white text-black border-2 border-black p-3 text-center brutal-mono font-bold text-xs block">
                        INITIALIZE DEV NODE
                    </a>
                </div>

                <!-- Tier 2 (Highlighted) -->
                <div class="card-brutal bg-[#E5FE00] p-6 flex flex-col justify-between relative">
                    <div class="absolute -top-3 right-6 bg-black text-[#E5FE00] px-2 py-0.5 brutal-mono text-[10px] font-black uppercase">
                        HIGHEST THROUGHPUT
                    </div>

                    <div>
                        <div class="border-b-2 border-black pb-3 mb-4 flex justify-between brutal-mono font-bold text-xs">
                            <span>FLEET PRO</span>
                            <span class="bg-black text-[#E5FE00] px-1">PRODUCTION</span>
                        </div>
                        <div class="text-4xl font-black brutal-title text-black">$89</div>
                        <div class="brutal-mono text-xs text-black mt-1 font-bold">MONTHLY FLAT COMPUTE</div>

                        <ul class="mt-6 space-y-3 brutal-mono text-xs text-black border-t-2 border-black pt-4 font-bold">
                            <li class="flex items-center gap-2">
                                <span class="w-2.5 h-2.5 bg-black inline-block"></span>
                                <span>75,000,000 jobs/month</span>
                            </li>
                            <li class="flex items-center gap-2">
                                <span class="w-2.5 h-2.5 bg-black inline-block"></span>
                                <span>Dedicated x86_64 Fiber Pool</span>
                            </li>
                            <li class="flex items-center gap-2">
                                <span class="w-2.5 h-2.5 bg-black inline-block"></span>
                                <span>Raw Telemetry Webhook Stream</span>
                            </li>
                            <li class="flex items-center gap-2">
                                <span class="w-2.5 h-2.5 bg-black inline-block"></span>
                                <span>99.99% Hardware Uptime SLA</span>
                            </li>
                        </ul>
                    </div>

                    <a href="#bench" class="mt-8 btn-press bg-black text-[#E5FE00] border-2 border-black p-3.5 text-center brutal-mono font-black text-xs block">
                        DEPLOY PRODUCTION FLEET →
                    </a>
                </div>

                <!-- Tier 3 -->
                <div class="card-brutal bg-white p-6 flex flex-col justify-between">
                    <div>
                        <div class="border-b-2 border-black pb-3 mb-4 flex justify-between brutal-mono font-bold text-xs">
                            <span>BARE METAL VPC</span>
                            <span>ISOLATED</span>
                        </div>
                        <div class="text-4xl font-black brutal-title text-black">$340</div>
                        <div class="brutal-mono text-xs text-black mt-1 font-bold">CUSTOM CLUSTERS</div>

                        <ul class="mt-6 space-y-3 brutal-mono text-xs text-black border-t-2 border-black pt-4">
                            <li class="flex items-center gap-2">
                                <span class="w-2.5 h-2.5 bg-black inline-block"></span>
                                <span>Uncapped Job Ingress</span>
                            </li>
                            <li class="flex items-center gap-2">
                                <span class="w-2.5 h-2.5 bg-black inline-block"></span>
                                <span>Kernel Extension Source Code</span>
                            </li>
                            <li class="flex items-center gap-2">
                                <span class="w-2.5 h-2.5 bg-black inline-block"></span>
                                <span>24/7 Priority Emergency Pager</span>
                            </li>
                        </ul>
                    </div>

                    <a href="#bench" class="mt-8 btn-press bg-white text-black border-2 border-black p-3 text-center brutal-mono font-bold text-xs block">
                        TALK TO SYSTEM ENG
                    </a>
                </div>

            </div>
        </section>
    </main>

    <!-- Architecture Footer -->
    <footer class="p-6 md:p-8 bg-black text-white brutal-mono text-xs border-t-[3px] border-black">
        <div class="flex flex-col md:flex-row items-center justify-between gap-6">
            <div class="flex items-center gap-4">
                <span class="font-black text-sm text-[#E5FE00]">AURA // ENGINE</span>
                <span class="text-neutral-500">::</span>
                <span>ENGINEERED FOR HIGH-CONCURRENCY LARAVEL WORKLOADS</span>
            </div>

            <div class="flex items-center gap-6 text-[11px] font-bold">
                <span class="text-[#E5FE00]">ALL 64 CORES SYNCHRONIZED</span>
                <span class="text-white">KERNEL 3.4.1</span>
                <span>© {{ date('Y') }} AURA ORCHESTRATION LABS</span>
            </div>
        </div>
    </footer>

    <!-- Interactive Simulation Script -->
    <script>
        let totalProcessed = 1492020;
        const jobTypes = [
            'App\\Jobs\\ProcessWebhookPayload',
            'App\\Jobs\\ReconcileBatchLedger',
            'App\\Jobs\\SyncInventorySnapshot',
            'App\\Jobs\\DispatchOrderToCourier',
            'App\\Jobs\\InvalidateEdgeCache'
        ];

        function updateBatchValue(val) {
            document.getElementById('batchCountLabel').innerText = Number(val).toLocaleString() + ' JOBS';
        }

        function triggerJobBurst() {
            const btn = document.getElementById('dispatchBtn');
            const batchSize = parseInt(document.getElementById('batchSizeRange').value, 10);
            
            btn.disabled = true;
            btn.innerText = '⚡ [ INGESTING PARALLEL BURST... ]';
            btn.classList.add('opacity-75');

            let step = Math.floor(batchSize / 5);
            let intervals = 0;

            const timer = setInterval(() => {
                intervals++;
                totalProcessed += step;
                document.getElementById('statProcessed').innerText = totalProcessed.toLocaleString();
                
                const log = document.getElementById('logConsole');
                const randomJob = jobTypes[Math.floor(Math.random() * jobTypes.length)];
                const randomLatency = (0.09 + Math.random() * 0.11).toFixed(2);
                
                const entry = document.createElement('div');
                entry.className = 'flex justify-between bg-black text-[#E5FE00]';
                entry.innerHTML = `<span>[${randomLatency}ms] ${randomJob} #${totalProcessed}</span><span class="text-white font-bold">200 OK</span>`;
                
                log.insertBefore(entry, log.firstChild);
                document.getElementById('statLatency').innerText = randomLatency + ' ms';

                if (intervals >= 5) {
                    clearInterval(timer);
                    btn.disabled = false;
                    btn.innerText = '[ PRESS TO DISPATCH BURST BATCH ]';
                    btn.classList.remove('opacity-75');
                }
            }, 100);
        }
    </script>
</body>
</html>