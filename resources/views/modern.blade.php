<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>NEXUS // Autonomous Agentic Cloud OS (2026 Edition)</title>

    <!-- Google Fonts: Sora (Futuristic Precision Display) + JetBrains Mono (Technical Monospace) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;500;600&family=Sora:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Tailwind Play CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Sora"', 'system-ui', 'sans-serif'],
                        mono: ['"JetBrains Mono"', 'monospace']
                    },
                    colors: {
                        void: {
                            DEFAULT: '#08090C',
                            surface: '#0E1117',
                            card: '#131822',
                            elevated: '#1A212E',
                            border: 'rgba(255, 255, 255, 0.08)',
                            specular: 'rgba(255, 255, 255, 0.14)'
                        },
                        mint: {
                            DEFAULT: '#00E599',
                            hover: '#00C784',
                            muted: 'rgba(0, 229, 153, 0.12)'
                        },
                        titanium: {
                            100: '#F1F5F9',
                            300: '#CBD5E1',
                            400: '#94A3B8',
                            600: '#475569'
                        }
                    }
                }
            }
        }
    </script>

    <style>
        /* Impeccable Themed Browser Surfaces */
        ::selection {
            background-color: #00E599;
            color: #08090C;
        }

        ::-webkit-scrollbar {
            width: 8px;
            height: 8px;
        }

        ::-webkit-scrollbar-track {
            background: #08090C;
        }

        ::-webkit-scrollbar-thumb {
            background: #1A212E;
            border-radius: 4px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: #00E599;
        }

        /* 2026 Specular Surface Etching */
        .surface-specular {
            background: #0E1117;
            border: 1px solid rgba(255, 255, 255, 0.09);
            box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.12);
        }

        .surface-elevated {
            background: #131822;
            border: 1px solid rgba(255, 255, 255, 0.11);
            box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.16), 0 20px 40px -20px rgba(0, 0, 0, 0.8);
        }

        .heading-tight {
            letter-spacing: -0.03em;
            line-height: 1.1;
        }

        .measure-readable {
            max-width: 66ch;
        }

        /* 2026 High-speed Fluid Easing */
        .kinetic-ease {
            transition: all 220ms cubic-bezier(0.16, 1, 0.3, 1);
        }
    </style>
</head>
<body class="bg-[#08090C] text-[#F1F5F9] font-sans antialiased min-h-screen flex flex-col justify-between selection:bg-mint selection:text-[#08090C]">

    <!-- 2026 Architecture Top Header & Style Switcher Bar -->
    <header class="border-b border-void-border bg-[#08090C]/85 backdrop-blur-xl sticky top-0 z-50">
        
        <!-- Cross-Style Showcase Navigator -->
        <div class="bg-[#050608] border-b border-void-border/60 py-1.5 px-6 flex items-center justify-between text-xs font-mono">
            <div class="flex items-center gap-3">
                <span class="w-2 h-2 rounded-full bg-mint"></span>
                <span class="text-titanium-400">DESIGN SYSTEM PROTOTYPES:</span>
            </div>
            <div class="flex items-center gap-2">
                <a href="/" class="px-2.5 py-0.5 rounded text-[11px] text-titanium-400 hover:text-white hover:bg-void-card kinetic-ease">
                    01. Brutalist
                </a>
                <span class="text-void-border">/</span>
                <a href="/aesthetic" class="px-2.5 py-0.5 rounded text-[11px] text-titanium-400 hover:text-white hover:bg-void-card kinetic-ease">
                    02. Aesthetic
                </a>
                <span class="text-void-border">/</span>
                <span class="px-2.5 py-0.5 rounded text-[11px] bg-mint/10 text-mint border border-mint/20 font-semibold">
                    03. Modern 2026 (Active)
                </span>
                <span class="text-void-border">/</span>
                <a href="/crafted" class="px-2.5 py-0.5 rounded text-[11px] text-titanium-400 hover:text-white hover:bg-void-card kinetic-ease">
                    04. Signature →
                </a>
            </div>
        </div>

        <div class="max-w-7xl mx-auto px-6 h-18 flex items-center justify-between">
            <div class="flex items-center gap-8">
                <a href="/modern" class="flex items-center gap-3 group">
                    <div class="w-8 h-8 rounded-lg surface-specular flex items-center justify-center text-mint font-mono font-bold text-sm group-hover:border-mint/50 kinetic-ease">
                        NX
                    </div>
                    <div class="flex flex-col">
                        <span class="font-bold text-base tracking-tight text-titanium-100">
                            NEXUS <span class="text-mint font-mono text-xs">2026.4</span>
                        </span>
                    </div>
                </a>

                <nav class="hidden md:flex items-center gap-7 text-xs font-medium tracking-wide uppercase text-titanium-400">
                    <a href="#orchestrator" class="hover:text-titanium-100 kinetic-ease">Autonomous Canvas</a>
                    <a href="#topology" class="hover:text-titanium-100 kinetic-ease">Mesh Topology</a>
                    <a href="#runtime" class="hover:text-titanium-100 kinetic-ease">Wasm Edge Kernel</a>
                    <a href="#specs" class="hover:text-titanium-100 kinetic-ease">Compute Allocation</a>
                </nav>
            </div>

            <div class="flex items-center gap-3">
                <div class="hidden lg:flex items-center gap-2 px-3 py-1.5 surface-specular rounded-lg text-xs font-mono text-titanium-400">
                    <span class="w-1.5 h-1.5 rounded-full bg-mint"></span>
                    <span>1,840 Edge Meshes Active</span>
                </div>
                <a href="#orchestrator" class="text-xs font-semibold bg-mint hover:bg-mint-hover text-[#08090C] px-4 py-2.5 rounded-lg active:scale-95 kinetic-ease shadow-md font-mono">
                    Launch Command [⌘K]
                </a>
            </div>
        </div>
    </header>

    <main class="flex-grow">
        <!-- Hero: Autonomous Agentic Orchestrator (2026 Spatial Interface) -->
        <section class="max-w-7xl mx-auto px-6 pt-16 pb-24 md:pt-24 md:pb-32">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-start">
                
                <!-- Left: Thesis & Intent -->
                <div class="lg:col-span-6">
                    <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full surface-specular text-[11px] font-mono text-mint mb-6">
                        <span>● SPEC-V4 AUTONOMOUS COMPLIANCE</span>
                    </div>

                    <h1 class="text-4xl sm:text-5xl xl:text-6xl font-extrabold text-titanium-100 heading-tight">
                        Self-assembling micro-clusters for next-generation apps.
                    </h1>

                    <p class="mt-6 text-base sm:text-lg text-titanium-400 measure-readable leading-relaxed">
                        Nexus replaces static server configurations with autonomous agentic runtimes. Code describes the business intent; our autonomous edge mesh provisions compute, isolates memory, and routes jobs with zero human operations.
                    </p>

                    <!-- Interactive Command Bar Prompt -->
                    <div class="mt-8 surface-elevated rounded-xl p-3 flex flex-col sm:flex-row items-stretch sm:items-center gap-3">
                        <div class="flex items-center gap-2.5 px-3 flex-grow text-xs font-mono text-titanium-300">
                            <span class="text-mint font-bold">&gt;_</span>
                            <span id="promptInput" class="text-white">nexus deploy --cluster=eu-central --auto-scale=0ms</span>
                        </div>
                        <button onclick="runAgentSimulation()" id="execBtn" class="shrink-0 px-5 py-2.5 bg-mint hover:bg-mint-hover text-[#08090C] font-mono font-bold text-xs rounded-lg active:scale-95 kinetic-ease">
                            Execute Mesh Pipeline
                        </button>
                    </div>

                    <!-- 2026 Micro Telemetry Readout -->
                    <div class="mt-12 pt-8 border-t border-void-border grid grid-cols-3 gap-6 font-mono">
                        <div>
                            <div class="text-2xl font-bold text-titanium-100">0.08ms</div>
                            <div class="text-[11px] text-titanium-400 mt-0.5">Cold Spawn Time</div>
                        </div>
                        <div>
                            <div class="text-2xl font-bold text-titanium-100">3.4 MB</div>
                            <div class="text-[11px] text-titanium-400 mt-0.5">RAM Footprint / Node</div>
                        </div>
                        <div>
                            <div class="text-2xl font-bold text-mint">100%</div>
                            <div class="text-[11px] text-titanium-400 mt-0.5">Self-Healing Integrity</div>
                        </div>
                    </div>
                </div>

                <!-- Right: Interactive Autonomous Execution Graph (2026 Canvas) -->
                <div class="lg:col-span-6" id="orchestrator">
                    <div class="surface-elevated rounded-2xl p-6 relative overflow-hidden">
                        
                        <div class="flex items-center justify-between pb-4 border-b border-void-border">
                            <div class="flex items-center gap-3">
                                <span class="w-2.5 h-2.5 rounded-full bg-mint animate-pulse"></span>
                                <span class="font-mono text-xs font-semibold text-titanium-100">AGENTIC EXECUTION GRAPH</span>
                            </div>
                            <span class="font-mono text-[11px] text-titanium-400 bg-void-surface px-2.5 py-1 rounded border border-void-border">
                                State: <span id="pipelineStatus" class="text-mint">CONVERGED</span>
                            </span>
                        </div>

                        <!-- Reactive Graph Pipeline Nodes -->
                        <div class="mt-6 space-y-3 font-mono text-xs">
                            
                            <!-- Node 1 -->
                            <div class="p-3.5 rounded-xl surface-specular flex items-center justify-between kinetic-ease" id="node1">
                                <div class="flex items-center gap-3">
                                    <span class="w-6 h-6 rounded bg-void-card border border-void-border flex items-center justify-center text-[10px] text-mint">01</span>
                                    <div>
                                        <div class="font-semibold text-titanium-100 text-xs">Agent Consensus & Spec Resolver</div>
                                        <div class="text-[11px] text-titanium-400 mt-0.5">Synthesizing zero-knowledge topology plan</div>
                                    </div>
                                </div>
                                <span class="text-[11px] text-mint font-semibold" id="node1Status">VERIFIED (12ms)</span>
                            </div>

                            <!-- Node 2 -->
                            <div class="p-3.5 rounded-xl surface-specular flex items-center justify-between kinetic-ease" id="node2">
                                <div class="flex items-center gap-3">
                                    <span class="w-6 h-6 rounded bg-void-card border border-void-border flex items-center justify-center text-[10px] text-mint">02</span>
                                    <div>
                                        <div class="font-semibold text-titanium-100 text-xs">Micro-WASM Edge Kernel Spawn</div>
                                        <div class="text-[11px] text-titanium-400 mt-0.5">Spinning up 32 ephemeral compute nodes</div>
                                    </div>
                                </div>
                                <span class="text-[11px] text-mint font-semibold" id="node2Status">ONLINE (0.08ms)</span>
                            </div>

                            <!-- Node 3 -->
                            <div class="p-3.5 rounded-xl surface-specular flex items-center justify-between kinetic-ease" id="node3">
                                <div class="flex items-center gap-3">
                                    <span class="w-6 h-6 rounded bg-void-card border border-void-border flex items-center justify-center text-[10px] text-mint">03</span>
                                    <div>
                                        <div class="font-semibold text-titanium-100 text-xs">Dynamic Memory Bus Allocation</div>
                                        <div class="text-[11px] text-titanium-400 mt-0.5">Lock-free IPC ring buffer initialized</div>
                                    </div>
                                </div>
                                <span class="text-[11px] text-mint font-semibold" id="node3Status">BOUND (0.04ms)</span>
                            </div>

                            <!-- Node 4 -->
                            <div class="p-3.5 rounded-xl surface-specular flex items-center justify-between kinetic-ease" id="node4">
                                <div class="flex items-center gap-3">
                                    <span class="w-6 h-6 rounded bg-void-card border border-void-border flex items-center justify-center text-[10px] text-mint">04</span>
                                    <div>
                                        <div class="font-semibold text-titanium-100 text-xs">Telemetry Telemetry Loop</div>
                                        <div class="text-[11px] text-titanium-400 mt-0.5">Continuous consensus & self-healing monitor</div>
                                    </div>
                                </div>
                                <span class="text-[11px] text-mint font-semibold" id="node4Status">STREAMING</span>
                            </div>

                        </div>

                        <!-- Live Terminal Console Stream -->
                        <div class="mt-5 p-3 rounded-xl bg-[#050608] border border-void-border font-mono text-[11px] text-titanium-400 h-28 overflow-y-auto space-y-1" id="agentConsole">
                            <div class="text-titanium-300">[17:02:18.411] [CONSENSUS] Node quorum reached across Frankfurt, Virginia, Tokyo.</div>
                            <div class="text-mint">[17:02:18.423] [MESH] Memory ring allocated (RingID: 0x98FF4A).</div>
                            <div class="text-titanium-300">[17:02:18.435] [TELEMETRY] 0 drops, P99 jitter: &lt; 0.02ms.</div>
                        </div>

                        <div class="mt-4 pt-3 border-t border-void-border flex items-center justify-between font-mono text-[11px] text-titanium-400">
                            <span>Mesh Engine: wasm64-nexus-kernel</span>
                            <span class="text-mint">Hardware-isolated sandbox</span>
                        </div>
                    </div>
                </div>

            </div>
        </section>

        <!-- Topology & 2026 Architectural Specs (No 3-card cliché; asymmetric layout) -->
        <section id="topology" class="border-t border-void-border bg-void-surface/50 py-24">
            <div class="max-w-7xl mx-auto px-6">
                
                <div class="max-w-3xl">
                    <h2 class="text-3xl sm:text-4xl font-extrabold text-titanium-100 heading-tight">
                        Deconstructed cloud infrastructure for 2026.
                    </h2>
                    <p class="mt-4 text-titanium-400 text-base leading-relaxed measure-readable">
                        Monolithic container daemons like Docker and heavy hypervisors are replaced by lightweight WASM micro-runtimes that boot in microseconds and consume zero idle power.
                    </p>
                </div>

                <div class="mt-16 grid grid-cols-1 md:grid-cols-12 gap-8">
                    
                    <div class="md:col-span-7 surface-elevated rounded-2xl p-8 flex flex-col justify-between">
                        <div>
                            <div class="w-10 h-10 rounded-lg surface-specular flex items-center justify-center text-mint font-mono font-bold text-sm">
                                01
                            </div>
                            <h3 class="text-xl font-bold text-titanium-100 mt-6">
                                Ephemeral WebAssembly Micro-Sandboxes
                            </h3>
                            <p class="mt-3 text-sm text-titanium-400 leading-relaxed">
                                Each background job and API invocation executes inside an isolated memory sandbox that expires upon job completion. No residual state, no memory leaks, and instant recycling.
                            </p>
                        </div>

                        <!-- Technical Specification Matrix -->
                        <div class="mt-8 p-4 rounded-xl bg-[#06080B] border border-void-border font-mono text-xs">
                            <div class="flex justify-between pb-2 border-b border-void-border text-titanium-400">
                                <span>Performance Metric</span>
                                <span>Nexus vs Docker Container</span>
                            </div>
                            <div class="mt-3 space-y-2.5">
                                <div class="flex justify-between">
                                    <span class="text-titanium-300">Cold Start Latency</span>
                                    <span class="text-mint font-semibold">0.08ms (350x faster)</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-titanium-300">Memory per Isolated Unit</span>
                                    <span class="text-mint font-semibold">3.4 MB vs 180 MB</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-titanium-300">Multi-tenant Security</span>
                                    <span class="text-titanium-100">Capability-based Wasm bounds</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="md:col-span-5 surface-elevated rounded-2xl p-8 flex flex-col justify-between">
                        <div>
                            <div class="w-10 h-10 rounded-lg surface-specular flex items-center justify-center text-mint font-mono font-bold text-sm">
                                02
                            </div>
                            <h3 class="text-xl font-bold text-titanium-100 mt-6">
                                Autonomous Self-Healing Routing
                            </h3>
                            <p class="mt-3 text-sm text-titanium-400 leading-relaxed">
                                If an edge region experiences packet loss or BGP instability, the autonomous consensus protocol reroutes in-flight jobs in sub-millisecond intervals before timeouts occur.
                            </p>
                        </div>

                        <div class="mt-8 p-4 rounded-xl surface-specular font-mono text-xs text-titanium-300 space-y-2">
                            <div class="flex items-center gap-2 text-mint">
                                <span>✓</span>
                                <span>Real-time BGP Anomaly Evasion</span>
                            </div>
                            <div class="flex items-center gap-2 text-mint">
                                <span>✓</span>
                                <span>Cryptographic State Attestation</span>
                            </div>
                            <div class="flex items-center gap-2 text-mint">
                                <span>✓</span>
                                <span>Zero-Cold-Start Standby Buffers</span>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </section>

        <!-- Compute Allocation / Pricing (Clean, Honest, Predictable) -->
        <section id="specs" class="py-24 max-w-7xl mx-auto px-6">
            <div class="max-w-2xl mb-16">
                <h2 class="text-3xl sm:text-4xl font-extrabold text-titanium-100 heading-tight">
                    Pure compute allocation. No artificial lock-in.
                </h2>
                <p class="mt-4 text-titanium-400 text-sm">
                    Transparent micro-cluster capacity billed by verified execution milliseconds.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                
                <!-- Tier 1 -->
                <div class="surface-elevated rounded-2xl p-8 flex flex-col justify-between">
                    <div>
                        <div class="flex justify-between items-center font-mono text-xs text-titanium-400">
                            <span>DEVELOPER MESH</span>
                            <span>EDGE SANDBOX</span>
                        </div>
                        <div class="mt-4 text-3xl font-extrabold font-mono text-titanium-100">$0</div>
                        <p class="text-xs text-titanium-400 mt-2">Evaluation clusters with 10M autonomous micro-invocations per month.</p>

                        <ul class="mt-6 space-y-3 font-mono text-xs text-titanium-300 border-t border-void-border pt-4">
                            <li class="flex items-center gap-2">
                                <span class="text-mint">✓</span> 1 Ephemeral Wasm Cluster
                            </li>
                            <li class="flex items-center gap-2">
                                <span class="text-mint">✓</span> Community Consensus Bridge
                            </li>
                            <li class="flex items-center gap-2">
                                <span class="text-mint">✓</span> 0ms Cold Start Sandbox
                            </li>
                        </ul>
                    </div>

                    <a href="#orchestrator" class="mt-8 block text-center py-2.5 px-4 surface-specular hover:border-mint/50 rounded-lg text-xs font-mono font-semibold text-titanium-100 kinetic-ease">
                        Spawn Free Node
                    </a>
                </div>

                <!-- Tier 2 (Highlighted) -->
                <div class="surface-elevated rounded-2xl p-8 flex flex-col justify-between relative border border-mint/60 shadow-2xl">
                    <div class="absolute -top-3 right-6 bg-mint text-[#08090C] text-[10px] font-mono font-bold uppercase tracking-wider px-2.5 py-0.5 rounded-full">
                        Production Fleet
                    </div>

                    <div>
                        <div class="flex justify-between items-center font-mono text-xs text-titanium-400">
                            <span>AUTONOMOUS PRODUCTION</span>
                            <span class="text-mint">DEDICATED</span>
                        </div>
                        <div class="mt-4 text-3xl font-extrabold font-mono text-titanium-100">$95 <span class="text-xs text-titanium-400 font-sans font-normal">/ mo</span></div>
                        <p class="text-xs text-titanium-400 mt-2">Unlimited dynamic micro-clusters with guaranteed zero-jitter memory ring buffers.</p>

                        <ul class="mt-6 space-y-3 font-mono text-xs text-titanium-100 border-t border-void-border pt-4">
                            <li class="flex items-center gap-2">
                                <span class="text-mint">✓</span> 100,000,000 Invocations / mo
                            </li>
                            <li class="flex items-center gap-2">
                                <span class="text-mint">✓</span> Global BGP Multi-Region Mesh
                            </li>
                            <li class="flex items-center gap-2">
                                <span class="text-mint">✓</span> 24/7 Autonomous Self-Healing SLA
                            </li>
                            <li class="flex items-center gap-2">
                                <span class="text-mint">✓</span> Real-Time Cryptographic Attestation
                            </li>
                        </ul>
                    </div>

                    <a href="#orchestrator" class="mt-8 block text-center py-3 px-4 bg-mint hover:bg-mint-hover text-[#08090C] font-mono font-bold text-xs rounded-lg kinetic-ease shadow-md">
                        Deploy Production Mesh →
                    </a>
                </div>

                <!-- Tier 3 -->
                <div class="surface-elevated rounded-2xl p-8 flex flex-col justify-between">
                    <div>
                        <div class="flex justify-between items-center font-mono text-xs text-titanium-400">
                            <span>ISOLATED VPC ENTERPRISE</span>
                            <span>PRIVATE</span>
                        </div>
                        <div class="mt-4 text-3xl font-extrabold font-mono text-titanium-100">$450 <span class="text-xs text-titanium-400 font-sans font-normal">/ mo</span></div>
                        <p class="text-xs text-titanium-400 mt-2">Dedicated bare-metal nodes with on-premise hardware root of trust.</p>

                        <ul class="mt-6 space-y-3 font-mono text-xs text-titanium-300 border-t border-void-border pt-4">
                            <li class="flex items-center gap-2">
                                <span class="text-mint">✓</span> Uncapped Invocations
                            </li>
                            <li class="flex items-center gap-2">
                                <span class="text-mint">✓</span> Dedicated Bare-Metal Silicon
                            </li>
                            <li class="flex items-center gap-2">
                                <span class="text-mint">✓</span> Air-gapped VPC Deployments
                            </li>
                        </ul>
                    </div>

                    <a href="#orchestrator" class="mt-8 block text-center py-2.5 px-4 surface-specular hover:border-mint/50 rounded-lg text-xs font-mono font-semibold text-titanium-100 kinetic-ease">
                        Engage Infrastructure Architects
                    </a>
                </div>

            </div>
        </section>
    </main>

    <!-- 2026 Titanium Footer -->
    <footer class="border-t border-void-border bg-[#050608] py-12 text-xs font-mono text-titanium-400">
        <div class="max-w-7xl mx-auto px-6 flex flex-col sm:flex-row items-center justify-between gap-6">
            <div class="flex items-center gap-4">
                <span class="font-bold text-titanium-100 text-sm">NEXUS // 2026</span>
                <span>::</span>
                <span>AUTONOMOUS CLOUD COMPUTATION ARCHITECTURE</span>
            </div>

            <div class="flex items-center gap-6 text-[11px]">
                <span class="flex items-center gap-1.5 text-mint">
                    <span class="w-1.5 h-1.5 rounded-full bg-mint"></span> ALL EDGES SYNCHRONIZED
                </span>
                <span>BUILD 2026.4.1</span>
                <span>© {{ date('Y') }} NEXUS SYSTEMS</span>
            </div>
        </div>
    </footer>

    <!-- Interactive Autonomous Simulation Script -->
    <script>
        function runAgentSimulation() {
            const btn = document.getElementById('execBtn');
            const status = document.getElementById('pipelineStatus');
            const consoleBox = document.getElementById('agentConsole');
            
            btn.disabled = true;
            btn.innerText = 'Synthesizing Mesh...';
            status.innerText = 'RECONCILING...';
            status.className = 'text-amber-400';

            const steps = [
                { id: 'node1', statusId: 'node1Status', text: 'CONSENSUS ACQUIRED (8ms)' },
                { id: 'node2', statusId: 'node2Status', text: 'WASM ACTIVE (0.06ms)' },
                { id: 'node3', statusId: 'node3Status', text: 'RING BOUND (0.03ms)' },
                { id: 'node4', statusId: 'node4Status', text: 'SYNCHRONIZED' }
            ];

            let index = 0;
            const timer = setInterval(() => {
                if (index < steps.length) {
                    const step = steps[index];
                    const el = document.getElementById(step.id);
                    const stEl = document.getElementById(step.statusId);
                    
                    el.style.borderColor = 'rgba(0, 229, 153, 0.4)';
                    stEl.innerText = step.text;
                    
                    const log = document.createElement('div');
                    const now = new Date();
                    const ts = now.toTimeString().split(' ')[0] + '.' + String(now.getMilliseconds()).padStart(3, '0');
                    log.className = 'text-mint';
                    log.innerText = `[${ts}] [STEP-0${index+1}] Node verified: ${step.text}`;
                    consoleBox.insertBefore(log, consoleBox.firstChild);
                    
                    index++;
                } else {
                    clearInterval(timer);
                    status.innerText = 'CONVERGED (0ms DRIFT)';
                    status.className = 'text-mint';
                    btn.disabled = false;
                    btn.innerText = 'Execute Mesh Pipeline';
                }
            }, 180);
        }
    </script>
</body>
</html>