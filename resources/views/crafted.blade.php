<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>CHRONOS // Swiss-Engineered Real-Time Profiler for Laravel</title>

    <!-- Google Fonts: Chivo (Industrial Swiss Grotesque) + Chivo Mono (Technical Telemetry) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Chivo+Mono:wght@400;500;700&family=Chivo:wght@300;400;600;700;900&display=swap" rel="stylesheet">

    <!-- Tailwind Play CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Chivo"', 'system-ui', 'sans-serif'],
                        mono: ['"Chivo Mono"', 'monospace']
                    },
                    colors: {
                        basalt: {
                            DEFAULT: '#121417',
                            chassis: '#191C22',
                            inset: '#0E1013',
                            metal: '#252A33',
                            border: 'rgba(255, 255, 255, 0.1)',
                            borderSubtle: 'rgba(255, 255, 255, 0.05)'
                        },
                        vermilion: {
                            DEFAULT: '#FF3E1D',
                            hover: '#E53213',
                            muted: 'rgba(255, 62, 29, 0.15)'
                        },
                        amber: '#FFB800',
                        chalk: '#F4F4F1',
                        zincText: '#9CA3AF'
                    }
                }
            }
        }
    </script>

    <style>
        /* Impeccable Themed Browser Surfaces */
        ::selection {
            background-color: #FF3E1D;
            color: #FFFFFF;
        }

        ::-webkit-scrollbar {
            width: 10px;
            height: 10px;
        }

        ::-webkit-scrollbar-track {
            background: #0E1013;
            border-left: 1px solid rgba(255, 255, 255, 0.08);
        }

        ::-webkit-scrollbar-thumb {
            background: #252A33;
            border: 2px solid #0E1013;
            border-radius: 2px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: #FF3E1D;
        }

        /* Tactile Mechanical Chassis Physics */
        .hardware-panel {
            background: #191C22;
            border: 1px solid rgba(255, 255, 255, 0.12);
            box-shadow: 
                inset 0 1px 0 rgba(255, 255, 255, 0.15),
                0 16px 36px -12px rgba(0, 0, 0, 0.7);
        }

        .hardware-bezel {
            background: #14171C;
            border: 1px solid rgba(255, 255, 255, 0.08);
            box-shadow: inset 0 2px 4px rgba(0, 0, 0, 0.6);
        }

        .hardware-btn {
            background: #252A33;
            border: 1px solid rgba(255, 255, 255, 0.15);
            box-shadow: 
                inset 0 1px 0 rgba(255, 255, 255, 0.2),
                0 3px 0 #0E1013;
            transition: all 80ms ease;
        }

        .hardware-btn:active {
            transform: translateY(2px);
            box-shadow: 
                inset 0 1px 0 rgba(255, 255, 255, 0.1),
                0 1px 0 #0E1013;
        }

        .hardware-dial {
            background: radial-gradient(circle, #252A33 0%, #171A20 100%);
            border: 1px solid rgba(255, 255, 255, 0.18);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.5);
        }

        .heading-tight {
            letter-spacing: -0.03em;
            line-height: 1.05;
        }

        .measure-readable {
            max-width: 66ch;
        }
    </style>
</head>
<body class="bg-[#121417] text-[#F4F4F1] font-sans antialiased min-h-screen flex flex-col justify-between selection:bg-vermilion selection:text-white">

    <!-- Top Navigation with 4-Way Style Showcase Navigator -->
    <header class="border-b border-basalt-border bg-[#121417]/90 backdrop-blur-md sticky top-0 z-50">
        
        <!-- Style Showcase Switcher -->
        <div class="bg-[#0B0D0F] border-b border-basalt-border/60 py-2 px-6 flex flex-wrap items-center justify-between text-xs font-mono">
            <div class="flex items-center gap-3">
                <span class="w-2 h-2 bg-vermilion"></span>
                <span class="text-zincText uppercase tracking-wider font-semibold">STYLE SHOWCASE LAB:</span>
            </div>
            <div class="flex items-center gap-2">
                <a href="/" class="px-2.5 py-0.5 rounded text-[11px] text-zincText hover:text-white hover:bg-basalt-chassis transition-colors">
                    01. Brutalist
                </a>
                <span class="text-basalt-border">/</span>
                <a href="/aesthetic" class="px-2.5 py-0.5 rounded text-[11px] text-zincText hover:text-white hover:bg-basalt-chassis transition-colors">
                    02. Aesthetic
                </a>
                <span class="text-basalt-border">/</span>
                <a href="/modern" class="px-2.5 py-0.5 rounded text-[11px] text-zincText hover:text-white hover:bg-basalt-chassis transition-colors">
                    03. Modern 2026
                </a>
                <span class="text-basalt-border">/</span>
                <span class="px-2.5 py-0.5 rounded text-[11px] bg-vermilion/20 text-white border border-vermilion/40 font-bold">
                    04. Agent Signature (Active)
                </span>
            </div>
        </div>

        <div class="max-w-7xl mx-auto px-6 h-20 flex items-center justify-between">
            <div class="flex items-center gap-8">
                <a href="/crafted" class="flex items-center gap-3.5 group">
                    <div class="w-9 h-9 bg-vermilion text-white rounded flex items-center justify-center font-black font-mono text-base shadow-sm">
                        CH
                    </div>
                    <div>
                        <span class="font-black text-lg tracking-tight text-chalk">
                            CHRONOS <span class="text-vermilion font-mono text-xs font-semibold ml-1">MK-1</span>
                        </span>
                        <span class="block font-mono text-[10px] text-zincText tracking-widest uppercase -mt-0.5">
                            Swiss Precision Profiler
                        </span>
                    </div>
                </a>

                <nav class="hidden md:flex items-center gap-8 text-xs font-bold tracking-wider uppercase font-mono text-zincText">
                    <a href="#instrument" class="hover:text-chalk transition-colors">01. Oscilloscope</a>
                    <a href="#calibration" class="hover:text-chalk transition-colors">02. Micro-Traces</a>
                    <a href="#syntax" class="hover:text-chalk transition-colors">03. Artisan Integration</a>
                    <a href="#licenses" class="hover:text-chalk transition-colors">04. Licenses</a>
                </nav>
            </div>

            <div class="flex items-center gap-4">
                <a href="#instrument" class="hidden sm:inline-block text-xs font-mono font-semibold px-4 py-2.5 rounded hardware-btn text-chalk hover:text-white">
                    MANUAL & SPEC
                </a>
                <a href="#instrument" class="text-xs font-mono font-black uppercase px-5 py-2.5 bg-vermilion hover:bg-vermilion-hover text-white rounded shadow-sm transition-all active:translate-y-0.5">
                    INITIALIZE INSTRUMENT
                </a>
            </div>
        </div>
    </header>

    <main class="flex-grow">
        <!-- Hero Section: Swiss Tactile Hardware Architecture -->
        <section class="max-w-7xl mx-auto px-6 pt-16 pb-24 md:pt-20 md:pb-32">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-start">
                
                <!-- Left Column: The Philosophy of Physical Precision -->
                <div class="lg:col-span-6 flex flex-col justify-between">
                    <div>
                        <div class="inline-flex items-center gap-2 px-3 py-1 bg-basalt-inset border border-basalt-border text-[11px] font-mono font-bold text-vermilion mb-6">
                            <span>[ CALIBRATION SPEC // 0.01% JITTER TOLERANCE ]</span>
                        </div>

                        <h1 class="text-4xl sm:text-5xl xl:text-6xl font-black text-chalk heading-tight uppercase">
                            Hardware-grade observability for PHP 8.5 runtimes.
                        </h1>

                        <p class="mt-6 text-base sm:text-lg text-zincText measure-readable leading-relaxed">
                            Chronos treats code profiling as precision instrumentation. We bypassed browser overhead and bloated APM agents to build a zero-overhead trace engine calibrated to the physical clock cycle.
                        </p>
                    </div>

                    <!-- Direct Action & Installation -->
                    <div class="mt-10 pt-8 border-t border-basalt-border">
                        <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-4">
                            <a href="#instrument" class="px-7 py-3.5 bg-vermilion hover:bg-vermilion-hover text-white font-mono font-black text-xs uppercase tracking-wider rounded transition-all active:translate-y-0.5 text-center shadow-md">
                                Engage Live Oscilloscope
                            </a>

                            <div class="flex items-center justify-between px-4 py-3 bg-basalt-inset border border-basalt-border rounded font-mono text-xs text-zincText flex-grow">
                                <span class="text-chalk">$ composer require chronos/profiler</span>
                                <button onclick="navigator.clipboard.writeText('composer require chronos/profiler'); this.innerText='COPIED'" class="text-vermilion hover:text-white font-bold uppercase text-[10px] ml-3">
                                    COPY
                                </button>
                            </div>
                        </div>

                        <!-- Calibration Telemetry Gauges -->
                        <div class="mt-10 grid grid-cols-3 gap-0 border border-basalt-border bg-basalt-inset font-mono text-center">
                            <div class="p-4 border-r border-basalt-border">
                                <div class="text-[10px] text-zincText uppercase font-bold">Trace Overhead</div>
                                <div class="text-2xl font-black text-chalk mt-1">&lt; 0.4%</div>
                            </div>
                            <div class="p-4 border-r border-basalt-border">
                                <div class="text-[10px] text-zincText uppercase font-bold">Clock Resolution</div>
                                <div class="text-2xl font-black text-chalk mt-1">10 ns</div>
                            </div>
                            <div class="p-4 bg-basalt-metal/40">
                                <div class="text-[10px] text-amber uppercase font-bold">Fiber Jitter</div>
                                <div class="text-2xl font-black text-amber mt-1">0.00ms</div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right Column: Interactive Hardware Profiler Deck (Live Oscilloscope Canvas) -->
                <div class="lg:col-span-6" id="instrument">
                    <div class="hardware-panel rounded-2xl p-6 relative">
                        
                        <!-- Physical Deck Bezel Header -->
                        <div class="flex items-center justify-between pb-4 border-b border-basalt-border/80 font-mono text-xs">
                            <div class="flex items-center gap-3">
                                <span class="w-3 h-3 rounded-full bg-vermilion inline-block shadow-sm"></span>
                                <span class="font-bold text-chalk uppercase">CHRONOS DIGITAL PROFILER // MODEL-01</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <span class="text-[11px] text-zincText bg-basalt-inset px-2.5 py-0.5 border border-basalt-border">
                                    SAMPLING: <strong id="freqLabel" class="text-chalk">2,000 Hz</strong>
                                </span>
                            </div>
                        </div>

                        <!-- Hardware Oscilloscope Screen -->
                        <div class="mt-5 hardware-bezel rounded-xl p-4 relative overflow-hidden">
                            <div class="flex items-center justify-between font-mono text-[10px] text-zincText mb-2">
                                <span>SIGNAL: APP\HTTP\KERNEL DISPATCH CYCLE</span>
                                <span class="text-vermilion font-bold" id="channelStatus">LIVE CAPTURE</span>
                            </div>

                            <!-- Real-time HTML5 Canvas Waveform -->
                            <canvas id="scopeCanvas" width="560" height="150" class="w-full h-36 bg-[#08090B] rounded border border-basalt-border block"></canvas>

                            <div class="mt-2.5 flex items-center justify-between font-mono text-[10px] text-zincText">
                                <span>TIMEBASE: 100μs / DIV</span>
                                <span class="text-chalk" id="waveMetrics">P99 PEAK: 1.14ms | MEM: 12.4 MB</span>
                            </div>
                        </div>

                        <!-- Physical Hardware Knobs & Detent Controls -->
                        <div class="mt-5 p-4 bg-basalt-inset rounded-xl border border-basalt-border">
                            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 text-center font-mono">
                                
                                <!-- Dial 1: Sample Rate -->
                                <div class="p-3 bg-basalt-chassis rounded border border-basalt-border flex flex-col items-center">
                                    <span class="text-[10px] uppercase font-bold text-zincText mb-2">SAMPLING RATE</span>
                                    <div class="w-14 h-14 rounded-full hardware-dial flex items-center justify-center cursor-pointer hover:border-vermilion transition-colors" onclick="cycleFrequency()">
                                        <div class="w-1.5 h-6 bg-vermilion rounded-full origin-bottom" id="dialNeedle1" style="transform: rotate(30deg);"></div>
                                    </div>
                                    <span class="text-[11px] font-bold text-chalk mt-2" id="freqValueText">High (2kHz)</span>
                                </div>

                                <!-- Dial 2: Waveform Harmonics -->
                                <div class="p-3 bg-basalt-chassis rounded border border-basalt-border flex flex-col items-center">
                                    <span class="text-[10px] uppercase font-bold text-zincText mb-2">FIBER INTENSITY</span>
                                    <div class="w-14 h-14 rounded-full hardware-dial flex items-center justify-center cursor-pointer hover:border-vermilion transition-colors" onclick="cycleIntensity()">
                                        <div class="w-1.5 h-6 bg-amber rounded-full origin-bottom" id="dialNeedle2" style="transform: rotate(60deg);"></div>
                                    </div>
                                    <span class="text-[11px] font-bold text-chalk mt-2" id="intensityText">Burst (x4)</span>
                                </div>

                                <!-- Dial 3: Trace Filter -->
                                <div class="p-3 bg-basalt-chassis rounded border border-basalt-border flex flex-col items-center justify-between">
                                    <span class="text-[10px] uppercase font-bold text-zincText">TRACE TRIGGER</span>
                                    <button onclick="toggleCapture()" id="freezeBtn" class="w-full mt-2 py-2 px-3 hardware-btn font-black text-xs uppercase text-chalk hover:text-white rounded">
                                        FREEZE WAVE
                                    </button>
                                    <span class="text-[10px] text-zincText mt-1" id="triggerStateText">AUTOSYNC ON</span>
                                </div>

                            </div>
                        </div>

                        <!-- Live Hardware Log Readout -->
                        <div class="mt-4 p-3 bg-[#08090B] rounded border border-basalt-border font-mono text-[11px] text-zincText space-y-1 h-24 overflow-y-auto" id="profilerLogs">
                            <div class="flex justify-between text-chalk">
                                <span>[00:04.192] Select * from users where active = 1</span>
                                <span class="text-vermilion font-bold">0.12ms</span>
                            </div>
                            <div class="flex justify-between text-chalk">
                                <span>[00:04.188] Fiber::suspend() [Redis Pool Pipeline]</span>
                                <span class="text-amber font-bold">0.04ms</span>
                            </div>
                            <div class="flex justify-between text-zincText">
                                <span>[00:04.180] ViewRender: layout.app compiled</span>
                                <span class="text-chalk font-bold">0.24ms</span>
                            </div>
                        </div>

                        <div class="mt-4 pt-3 border-t border-basalt-border flex justify-between items-center font-mono text-[10px] text-zincText">
                            <span>CHASSIS TEMPERATURE: 38.2°C</span>
                            <span class="text-vermilion font-bold">HARDWARE SYNC STABLE</span>
                        </div>
                    </div>
                </div>

            </div>
        </section>

        <!-- Swiss Architectural Discipline: Technical Grid -->
        <section id="calibration" class="border-t border-basalt-border bg-basalt-chassis/40 py-24">
            <div class="max-w-7xl mx-auto px-6">
                
                <div class="max-w-3xl">
                    <h2 class="text-3xl sm:text-4xl font-black text-chalk heading-tight uppercase">
                        Rigorous measurement. Eliminating speculative profiling.
                    </h2>
                    <p class="mt-4 text-zincText text-base leading-relaxed measure-readable">
                        Most profiling suites add substantial overhead that alters the very timing behaviors you are attempting to diagnose. Chronos uses native C hardware timers to record zero-overhead trace buffers.
                    </p>
                </div>

                <!-- 2 Asymmetric Calibration Pillars -->
                <div class="mt-16 grid grid-cols-1 md:grid-cols-12 gap-8">
                    
                    <div class="md:col-span-7 hardware-panel rounded-xl p-8 flex flex-col justify-between">
                        <div>
                            <div class="font-mono text-xs font-bold text-vermilion bg-basalt-inset px-2.5 py-1 inline-block border border-basalt-border">
                                MODULE 01 // MEMORY OSCILLATION
                            </div>
                            <h3 class="text-xl font-bold text-chalk mt-6 uppercase">
                                Real-time Fiber Coroutine Allocation
                            </h3>
                            <p class="mt-3 text-sm text-zincText leading-relaxed">
                                Pinpoint memory spikes the exact microsecond they occur. Chronos records the memory allocation deltas before and after every fiber suspension point.
                            </p>
                        </div>

                        <div class="mt-8 p-4 bg-basalt-inset rounded border border-basalt-border font-mono text-xs space-y-2">
                            <div class="flex justify-between border-b border-basalt-border pb-2 text-zincText">
                                <span>PROFILER ENGINE OVERHEAD</span>
                                <span>IMPACT ON REQUEST LATENCY</span>
                            </div>
                            <div class="flex justify-between text-chalk font-bold pt-1">
                                <span>CHRONOS NATIVE TRACE</span>
                                <span class="text-vermilion">+ 0.02ms (UNNOTICEABLE)</span>
                            </div>
                            <div class="flex justify-between text-zincText">
                                <span>STANDARD XDEBUG PROFILER</span>
                                <span>+ 14.80ms (ALTERS I/O TIMINGS)</span>
                            </div>
                        </div>
                    </div>

                    <div class="md:col-span-5 hardware-panel rounded-xl p-8 flex flex-col justify-between">
                        <div>
                            <div class="font-mono text-xs font-bold text-amber bg-basalt-inset px-2.5 py-1 inline-block border border-basalt-border">
                                MODULE 02 // SQL WATERFALLS
                            </div>
                            <h3 class="text-xl font-bold text-chalk mt-6 uppercase">
                                Sub-Microsecond Query Inspector
                            </h3>
                            <p class="mt-3 text-sm text-zincText leading-relaxed">
                                Automatic detection of N+1 query patterns and unindexed JOIN operations before your code hits production staging environments.
                            </p>
                        </div>

                        <div class="mt-8 p-4 bg-basalt-inset rounded border border-basalt-border font-mono text-xs text-zincText space-y-2">
                            <div class="flex items-center gap-2 text-chalk">
                                <span class="text-vermilion font-bold">●</span>
                                <span>Direct PDO prepared statement intercepts</span>
                            </div>
                            <div class="flex items-center gap-2 text-chalk">
                                <span class="text-vermilion font-bold">●</span>
                                <span>Memory buffer lock contention audit</span>
                            </div>
                            <div class="flex items-center gap-2 text-chalk">
                                <span class="text-vermilion font-bold">●</span>
                                <span>Zero database schema mutations required</span>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </section>

        <!-- Syntax & Laravel Artisan Integration -->
        <section id="syntax" class="max-w-7xl mx-auto px-6 py-24">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
                
                <div class="lg:col-span-5">
                    <h2 class="text-3xl sm:text-4xl font-black text-chalk heading-tight uppercase">
                        Instant command-line and web telemetric trace.
                    </h2>
                    <p class="mt-4 text-zincText text-base leading-relaxed measure-readable">
                        Attach Chronos to any artisan command, queue worker, or web request with a single method wrapper.
                    </p>

                    <div class="mt-8 p-4 bg-basalt-inset border border-basalt-border rounded font-mono text-xs space-y-2">
                        <div class="text-vermilion font-bold uppercase text-[11px]">Artisan Terminal Analyzer:</div>
                        <div class="bg-basalt-chassis p-2.5 text-chalk rounded border border-basalt-border">
                            php artisan chronos:profile "queue:work --stop-when-empty"
                        </div>
                    </div>
                </div>

                <!-- Code Chassis -->
                <div class="lg:col-span-7">
                    <div class="hardware-panel rounded-xl overflow-hidden font-mono text-xs sm:text-sm">
                        <div class="bg-basalt-inset px-5 py-3 border-b border-basalt-border flex items-center justify-between text-xs">
                            <span class="text-zincText">FILE: app/Http/Middleware/ProfileRequestCycle.php</span>
                            <span class="text-vermilion font-bold">PHP 8.5</span>
                        </div>

                        <div class="p-6 overflow-x-auto text-chalk leading-relaxed bg-[#0A0C0F]">
<pre><span class="text-vermilion font-bold">use</span> Chronos\Profiler\Facades\Chronos;
<span class="text-vermilion font-bold">use</span> Closure;

<span class="text-chalk font-bold">class</span> <span class="text-white font-black">ProfileRequestCycle</span>
{
    <span class="text-vermilion font-bold">public function</span> <span class="text-amber">handle</span>(<span class="text-zincText">$request</span>, Closure <span class="text-zincText">$next</span>)
    {
        <span class="text-[#6B7280]">// High-precision hardware clock cycle measurement</span>
        <span class="text-vermilion font-bold">return</span> Chronos::<span class="text-amber">instrument</span>(<span class="text-chalk">function</span> () <span class="text-vermilion">use</span> (<span class="text-zincText">$request</span>, <span class="text-zincText">$next</span>) {
            <span class="text-vermilion font-bold">return</span> <span class="text-zincText">$next</span>(<span class="text-zincText">$request</span>);
        })-><span class="text-amber">captureWhenExceeds</span>(<span class="text-vermilion">microseconds:</span> <span class="text-white font-bold">250</span>);
    }
}</pre>
                        </div>
                    </div>
                </div>

            </div>
        </section>

        <!-- Pricing / Hardware Calibration Licenses -->
        <section id="licenses" class="border-t border-basalt-border bg-basalt-chassis/30 py-24">
            <div class="max-w-7xl mx-auto px-6">
                
                <div class="max-w-2xl mb-16">
                    <h2 class="text-3xl sm:text-4xl font-black text-chalk heading-tight uppercase">
                        Perpetual calibration licenses.
                    </h2>
                    <p class="mt-4 text-zincText text-sm">
                        No recurring telemetry taxes. Pay once for commercial development licenses.
                    </p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                    
                    <div class="hardware-panel rounded-xl p-8 flex flex-col justify-between">
                        <div>
                            <div class="flex justify-between font-mono text-xs text-zincText border-b border-basalt-border pb-2">
                                <span>STANDARD WORKSTATION</span>
                                <span>LOCAL</span>
                            </div>
                            <div class="mt-4 text-3xl font-black font-mono text-chalk">$0</div>
                            <p class="text-xs text-zincText mt-2">Free perpetual license for open-source and individual engineers.</p>

                            <ul class="mt-6 space-y-3 font-mono text-xs text-zincText border-t border-basalt-border pt-4">
                                <li class="flex items-center gap-2">
                                    <span class="text-vermilion font-bold">✓</span> Full Terminal & Web Profiler
                                </li>
                                <li class="flex items-center gap-2">
                                    <span class="text-vermilion font-bold">✓</span> Unlimited Local Traces
                                </li>
                                <li class="flex items-center gap-2">
                                    <span class="text-vermilion font-bold">✓</span> Community Calibration Forum
                                </li>
                            </ul>
                        </div>

                        <a href="#instrument" class="mt-8 block text-center py-2.5 px-4 hardware-btn rounded text-xs font-mono font-bold text-chalk hover:text-white">
                            DOWNLOAD BINARY
                        </a>
                    </div>

                    <!-- Highlighted Tier -->
                    <div class="hardware-panel rounded-xl p-8 flex flex-col justify-between relative border border-vermilion">
                        <div class="absolute -top-3 right-6 bg-vermilion text-white text-[10px] font-mono font-bold uppercase tracking-wider px-2 py-0.5 rounded">
                            TEAM LICENSE
                        </div>

                        <div>
                            <div class="flex justify-between font-mono text-xs text-zincText border-b border-basalt-border pb-2">
                                <span>STUDIO COMMERCIAL</span>
                                <span class="text-vermilion font-bold">ENGINEERING</span>
                            </div>
                            <div class="mt-4 text-3xl font-black font-mono text-chalk">$149 <span class="text-xs text-zincText font-normal">/ seat</span></div>
                            <p class="text-xs text-zincText mt-2">For professional engineering studios deploying high-throughput Laravel systems.</p>

                            <ul class="mt-6 space-y-3 font-mono text-xs text-chalk border-t border-basalt-border pt-4">
                                <li class="flex items-center gap-2">
                                    <span class="text-vermilion font-bold">✓</span> Perpetual Production License
                                </li>
                                <li class="flex items-center gap-2">
                                    <span class="text-vermilion font-bold">✓</span> Hardware-Accurate Oscilloscope UI
                                </li>
                                <li class="flex items-center gap-2">
                                    <span class="text-vermilion font-bold">✓</span> Multi-Node Profiler Bridge
                                </li>
                                <li class="flex items-center gap-2">
                                    <span class="text-vermilion font-bold">✓</span> 1 Year Commercial Updates
                                </li>
                            </ul>
                        </div>

                        <a href="#instrument" class="mt-8 block text-center py-3 px-4 bg-vermilion hover:bg-vermilion-hover text-white font-mono font-bold text-xs uppercase rounded shadow transition-all active:translate-y-0.5">
                            ACQUIRE STUDIO LICENSE
                        </a>
                    </div>

                    <div class="hardware-panel rounded-xl p-8 flex flex-col justify-between">
                        <div>
                            <div class="flex justify-between font-mono text-xs text-zincText border-b border-basalt-border pb-2">
                                <span>OEM / ENTERPRISE</span>
                                <span>SOURCE CODE</span>
                            </div>
                            <div class="mt-4 text-3xl font-black font-mono text-chalk">$890</div>
                            <p class="text-xs text-zincText mt-2">Complete C extension source code with private custom compilation support.</p>

                            <ul class="mt-6 space-y-3 font-mono text-xs text-zincText border-t border-basalt-border pt-4">
                                <li class="flex items-center gap-2">
                                    <span class="text-vermilion font-bold">✓</span> Full C Extension Source Code
                                </li>
                                <li class="flex items-center gap-2">
                                    <span class="text-vermilion font-bold">✓</span> Zero External Phone-Home
                                </li>
                                <li class="flex items-center gap-2">
                                    <span class="text-vermilion font-bold">✓</span> Direct Core Maintainer Access
                                </li>
                            </ul>
                        </div>

                        <a href="#instrument" class="mt-8 block text-center py-2.5 px-4 hardware-btn rounded text-xs font-mono font-bold text-chalk hover:text-white">
                            CONTACT ARCHITECTS
                        </a>
                    </div>

                </div>
            </div>
        </section>
    </main>

    <!-- Swiss Industrial Minimalist Footer -->
    <footer class="border-t border-basalt-border bg-[#0B0D0F] py-12 text-xs font-mono text-zincText">
        <div class="max-w-7xl mx-auto px-6 flex flex-col sm:flex-row items-center justify-between gap-6">
            <div class="flex items-center gap-4">
                <span class="font-bold text-chalk text-sm">CHRONOS // SWISS INSTRUMENTATION</span>
                <span>::</span>
                <span>CALIBRATED FOR PRODUCTION LARAVEL ENGINES</span>
            </div>

            <div class="flex items-center gap-6 text-[11px]">
                <span class="flex items-center gap-1.5 text-vermilion">
                    <span class="w-1.5 h-1.5 rounded-full bg-vermilion"></span> CALIBRATED
                </span>
                <span>SERIAL NO. 849-CH</span>
                <span>© {{ date('Y') }} CHRONOS PRECISION LABS</span>
            </div>
        </div>
    </footer>

    <!-- Interactive Canvas Oscilloscope Simulation Script -->
    <script>
        const canvas = document.getElementById('scopeCanvas');
        const ctx = canvas.getContext('2d');
        let width = canvas.width;
        let height = canvas.height;
        let animationFrame;
        let offset = 0;
        let isFrozen = false;
        let freqMultiplier = 1;
        let intensityScale = 1;

        const frequencies = [
            { label: '500 Hz', val: 0.5, deg: 0, text: 'Economy (500Hz)' },
            { label: '1,000 Hz', val: 0.75, deg: 20, text: 'Standard (1kHz)' },
            { label: '2,000 Hz', val: 1.0, deg: 40, text: 'High (2kHz)' },
            { label: '5,000 Hz', val: 1.5, deg: 70, text: 'Extreme (5kHz)' }
        ];
        let freqIndex = 2;

        const intensities = [
            { text: 'Normal (x1)', scale: 0.7, deg: 10 },
            { text: 'Spike (x2)', scale: 1.0, deg: 40 },
            { text: 'Burst (x4)', scale: 1.5, deg: 75 }
        ];
        let intIndex = 2;

        function resizeCanvas() {
            const rect = canvas.getBoundingClientRect();
            canvas.width = rect.width;
            canvas.height = rect.height;
            width = canvas.width;
            height = canvas.height;
        }
        window.addEventListener('resize', resizeCanvas);
        resizeCanvas();

        function drawWaveform() {
            ctx.fillStyle = '#08090B';
            ctx.fillRect(0, 0, width, height);

            // Draw oscilloscope background graticule lines
            ctx.strokeStyle = 'rgba(255, 255, 255, 0.05)';
            ctx.lineWidth = 1;
            const gridCols = 10;
            const gridRows = 6;
            for (let i = 1; i < gridCols; i++) {
                ctx.beginPath();
                ctx.moveTo(i * (width / gridCols), 0);
                ctx.lineTo(i * (width / gridCols), height);
                ctx.stroke();
            }
            for (let j = 1; j < gridRows; j++) {
                ctx.beginPath();
                ctx.moveTo(0, j * (height / gridRows));
                ctx.lineTo(width, j * (height / gridRows));
                ctx.stroke();
            }

            // Draw primary signal waveform
            ctx.beginPath();
            ctx.strokeStyle = '#FF3E1D';
            ctx.lineWidth = 2;

            const mid = height / 2;
            for (let x = 0; x < width; x++) {
                const angle = (x + offset) * 0.04 * freqMultiplier;
                const wave = Math.sin(angle) * 25 * intensityScale + 
                             Math.sin(angle * 2.3) * 12 * intensityScale + 
                             Math.cos(angle * 4.1) * 6;
                const y = mid + wave;
                if (x === 0) {
                    ctx.moveTo(x, y);
                } else {
                    ctx.lineTo(x, y);
                }
            }
            ctx.stroke();

            // Draw secondary reference waveform
            ctx.beginPath();
            ctx.strokeStyle = 'rgba(255, 184, 0, 0.35)';
            ctx.lineWidth = 1;
            for (let x = 0; x < width; x++) {
                const angle = (x - offset * 0.5) * 0.02 * freqMultiplier;
                const wave = Math.sin(angle) * 15 * intensityScale;
                const y = mid + wave;
                if (x === 0) {
                    ctx.moveTo(x, y);
                } else {
                    ctx.lineTo(x, y);
                }
            }
            ctx.stroke();

            if (!isFrozen) {
                offset += 3.5 * freqMultiplier;
                animationFrame = requestAnimationFrame(drawWaveform);
            }
        }

        animationFrame = requestAnimationFrame(drawWaveform);

        function cycleFrequency() {
            freqIndex = (freqIndex + 1) % frequencies.length;
            const f = frequencies[freqIndex];
            freqMultiplier = f.val;
            document.getElementById('freqLabel').innerText = f.label;
            document.getElementById('freqValueText').innerText = f.text;
            document.getElementById('dialNeedle1').style.transform = `rotate(${f.deg}deg)`;
            addLog(`Tuned sampling rate to ${f.label}`);
        }

        function cycleIntensity() {
            intIndex = (intIndex + 1) % intensities.length;
            const it = intensities[intIndex];
            intensityScale = it.scale;
            document.getElementById('intensityText').innerText = it.text;
            document.getElementById('dialNeedle2').style.transform = `rotate(${it.deg}deg)`;
            addLog(`Fiber intensity scaled to ${it.text}`);
        }

        function toggleCapture() {
            isFrozen = !isFrozen;
            const btn = document.getElementById('freezeBtn');
            const st = document.getElementById('channelStatus');
            const trig = document.getElementById('triggerStateText');

            if (isFrozen) {
                btn.innerText = 'RESUME SWEEP';
                st.innerText = 'HOLD / FROZEN';
                st.className = 'text-amber font-bold';
                trig.innerText = 'TRIGGER FROZEN';
                addLog('Oscilloscope sweep held for forensic inspection');
            } else {
                btn.innerText = 'FREEZE WAVE';
                st.innerText = 'LIVE CAPTURE';
                st.className = 'text-vermilion font-bold';
                trig.innerText = 'AUTOSYNC ON';
                animationFrame = requestAnimationFrame(drawWaveform);
                addLog('Oscilloscope sweep resumed');
            }
        }

        function addLog(msg) {
            const logs = document.getElementById('profilerLogs');
            const entry = document.createElement('div');
            const now = new Date();
            const ts = now.toTimeString().split(' ')[0] + '.' + String(now.getMilliseconds()).padStart(3, '0');
            entry.className = 'flex justify-between text-chalk';
            entry.innerHTML = `<span>[${ts}] ${msg}</span><span class="text-vermilion font-bold">OK</span>`;
            logs.insertBefore(entry, logs.firstChild);
        }
    </script>
</body>
</html>