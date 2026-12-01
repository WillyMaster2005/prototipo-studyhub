<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>ÉLAN // Spatial Systems & Architectural Digital Craft</title>

    <!-- Google Fonts: Tenor Sans (Refined Roman Display) + Albert Sans (Editorial Sans) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Albert+Sans:wght@300;400;500;600&family=Tenor+Sans&display=swap" rel="stylesheet">

    <!-- Tailwind Play CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        display: ['"Tenor Sans"', 'serif'],
                        sans: ['"Albert Sans"', 'sans-serif']
                    },
                    colors: {
                        nocturne: {
                            DEFAULT: '#0B0E13',
                            surface: '#12161E',
                            elevated: '#181E29',
                            muted: '#202735',
                            border: 'rgba(255, 255, 255, 0.08)',
                            borderSubtle: 'rgba(255, 255, 255, 0.04)'
                        },
                        champagne: {
                            DEFAULT: '#D4AF77',
                            hover: '#C29C64',
                            muted: 'rgba(212, 175, 119, 0.12)'
                        },
                        bone: '#F6F4EF',
                        cashmere: '#9EA6B2'
                    }
                }
            }
        }
    </script>

    <style>
        /* Impeccable Themed Browser Surfaces */
        ::selection {
            background-color: #D4AF77;
            color: #0B0E13;
        }

        ::-webkit-scrollbar {
            width: 7px;
            height: 7px;
        }

        ::-webkit-scrollbar-track {
            background: #0B0E13;
        }

        ::-webkit-scrollbar-thumb {
            background: #202735;
            border-radius: 3px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: #D4AF77;
        }

        .heading-display {
            font-family: 'Tenor Sans', serif;
            letter-spacing: -0.015em;
            line-height: 1.15;
        }

        .measure-prose {
            max-width: 65ch;
        }

        /* Subtle exponential motion */
        .smooth-ease {
            transition: all 400ms cubic-bezier(0.16, 1, 0.3, 1);
        }
    </style>
</head>
<body class="bg-[#0B0E13] text-[#F6F4EF] font-sans antialiased min-h-screen flex flex-col justify-between selection:bg-champagne selection:text-[#0B0E13]">

    <!-- Architectural Navigation -->
    <header class="border-b border-nocturne-border/80 bg-[#0B0E13]/90 backdrop-blur-md sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-8 h-20 flex items-center justify-between">
            <div class="flex items-center gap-10">
                <a href="/aesthetic" class="flex items-center gap-3 group">
                    <span class="w-8 h-8 rounded-full border border-champagne/40 flex items-center justify-center text-champagne font-display text-sm group-hover:border-champagne smooth-ease">
                        É
                    </span>
                    <span class="font-display text-xl tracking-wide text-bone">
                        ÉLAN <span class="text-champagne font-light text-sm tracking-widest ml-1">STUDIO</span>
                    </span>
                </a>

                <nav class="hidden md:flex items-center gap-8 text-xs font-medium tracking-wider uppercase text-cashmere">
                    <a href="#philosophy" class="hover:text-bone smooth-ease">Manifesto</a>
                    <a href="#curator" class="hover:text-bone smooth-ease">Interactive Atelier</a>
                    <a href="#works" class="hover:text-bone smooth-ease">Spatial Works</a>
                    <a href="#editions" class="hover:text-bone smooth-ease">Private Editions</a>
                </nav>
            </div>

            <div class="flex items-center gap-2">
                <a href="/" class="text-xs tracking-wider uppercase text-cashmere hover:text-white px-2.5 py-1 border border-nocturne-border rounded-full hover:border-champagne smooth-ease">
                    01. Brutalist
                </a>
                <a href="/modern" class="text-xs tracking-wider uppercase text-cashmere hover:text-white px-2.5 py-1 border border-nocturne-border rounded-full hover:border-champagne smooth-ease">
                    03. Modern
                </a>
                <a href="/crafted" class="text-xs tracking-wider uppercase text-champagne hover:text-white px-3 py-1 border border-champagne/40 rounded-full hover:border-champagne smooth-ease font-semibold">
                    04. Signature →
                </a>
                <a href="#curator" class="hidden sm:inline-block text-xs tracking-wider uppercase font-semibold bg-bone text-[#0B0E13] px-5 py-2.5 rounded-full hover:bg-white smooth-ease">
                    Commission Project
                </a>
            </div>
        </div>
    </header>

    <main class="flex-grow">
        <!-- Hero Section: Editorial Poise & Atmospheric Presence -->
        <section class="max-w-7xl mx-auto px-8 pt-20 pb-24 md:pt-28 md:pb-36">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-16 items-center">
                
                <!-- Left: Headline & Thesis -->
                <div class="lg:col-span-7">
                    <h1 class="text-4xl sm:text-6xl xl:text-7xl font-normal text-bone heading-display">
                        The serenity of architecture, translated into digital form.
                    </h1>

                    <p class="mt-8 text-lg sm:text-xl text-cashmere font-light leading-relaxed measure-prose">
                        We design digital environments with the spatial poise of high modernism. Measured proportions, unhurried typography, and materials that command reverence.
                    </p>

                    <div class="mt-10 flex flex-col sm:flex-row items-start sm:items-center gap-6">
                        <a href="#curator" class="inline-flex items-center justify-center gap-3 px-8 py-4 bg-champagne hover:bg-champagne-hover text-[#0B0E13] font-medium text-xs tracking-widest uppercase rounded-full smooth-ease">
                            <span>Explore The Atelier</span>
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 19.5l15-15m0 0H8.25m11.25 0v11.25"/>
                            </svg>
                        </a>

                        <div class="flex items-center gap-3 text-xs tracking-wider text-cashmere">
                            <span class="w-1.5 h-1.5 rounded-full bg-champagne"></span>
                            <span>Currently accepting Q1 commissions</span>
                        </div>
                    </div>

                    <!-- Editorial Discipline Pillars -->
                    <div class="mt-16 pt-10 border-t border-nocturne-border grid grid-cols-3 gap-8">
                        <div>
                            <div class="font-display text-2xl text-bone">1.618</div>
                            <div class="text-xs text-cashmere font-light mt-1 uppercase tracking-wider">Golden Ratios</div>
                        </div>
                        <div>
                            <div class="font-display text-2xl text-bone">60 fps</div>
                            <div class="text-xs text-cashmere font-light mt-1 uppercase tracking-wider">Fluid Kinetics</div>
                        </div>
                        <div>
                            <div class="font-display text-2xl text-bone">Bespoke</div>
                            <div class="text-xs text-cashmere font-light mt-1 uppercase tracking-wider">Type Specimen</div>
                        </div>
                    </div>
                </div>

                <!-- Right: Interactive Material & Lighting Curator -->
                <div class="lg:col-span-5" id="curator">
                    <div class="bg-nocturne-surface border border-nocturne-border rounded-3xl p-8 relative overflow-hidden">
                        
                        <!-- Panel Header -->
                        <div class="flex items-center justify-between pb-6 border-b border-nocturne-border">
                            <div>
                                <span class="text-xs tracking-widest uppercase text-cashmere font-light">Interactive Study</span>
                                <h2 class="font-display text-lg text-bone mt-0.5">Atmospheric Specimen</h2>
                            </div>
                            <span class="text-[11px] font-mono text-champagne px-2.5 py-1 bg-champagne/10 border border-champagne/20 rounded-full">
                                Studio No. 04
                            </span>
                        </div>

                        <!-- Live Interactive Canvas Card -->
                        <div class="mt-6 p-6 rounded-2xl bg-nocturne-elevated border border-nocturne-border smooth-ease relative" id="specimenCanvas">
                            <div class="flex items-center justify-between text-xs text-cashmere pb-4">
                                <span id="canvasMoodLabel">Tone: Nocturne Monolith</span>
                                <span class="font-mono text-[11px] text-bone" id="specimenCoords">Tilt: 0.00°</span>
                            </div>

                            <div class="py-10 text-center">
                                <span class="font-display text-4xl sm:text-5xl tracking-widest text-bone block" id="monogramDisplay">
                                    ÉLAN
                                </span>
                                <span class="text-xs tracking-widest uppercase text-champagne font-light mt-3 block" id="specimenSubtext">
                                    Spatial Balance & Weight
                                </span>
                            </div>

                            <div class="pt-4 border-t border-nocturne-border/60 flex items-center justify-between text-xs text-cashmere font-light">
                                <span>Scale: Tenor Roman</span>
                                <span class="text-bone">Edition 2026</span>
                            </div>
                        </div>

                        <!-- Interactive Controls -->
                        <div class="mt-6 space-y-4">
                            <div>
                                <div class="flex justify-between text-xs text-cashmere mb-2">
                                    <span>Atmospheric Palette Preset:</span>
                                </div>
                                <div class="grid grid-cols-3 gap-2">
                                    <button onclick="setAtmosphere('noir')" class="py-2 text-[11px] tracking-wider uppercase rounded-xl border border-champagne/40 bg-champagne/10 text-champagne smooth-ease font-medium" id="btnNoir">
                                        Nocturne
                                    </button>
                                    <button onclick="setAtmosphere('bronze')" class="py-2 text-[11px] tracking-wider uppercase rounded-xl border border-nocturne-border hover:border-champagne/40 bg-nocturne-elevated text-cashmere hover:text-bone smooth-ease" id="btnBronze">
                                        Bronze
                                    </button>
                                    <button onclick="setAtmosphere('cypress')" class="py-2 text-[11px] tracking-wider uppercase rounded-xl border border-nocturne-border hover:border-champagne/40 bg-nocturne-elevated text-cashmere hover:text-bone smooth-ease" id="btnCypress">
                                        Cypress
                                    </button>
                                </div>
                            </div>

                            <div>
                                <label for="tiltSlider" class="flex justify-between text-xs text-cashmere mb-2">
                                    <span>Spatial Perspective Angle</span>
                                    <span id="tiltVal" class="text-bone font-mono">0°</span>
                                </label>
                                <input 
                                    id="tiltSlider"
                                    type="range" 
                                    min="-15" 
                                    max="15" 
                                    value="0" 
                                    class="w-full accent-[#D4AF77] bg-nocturne-elevated h-1.5 rounded-lg cursor-pointer"
                                    oninput="adjustTilt(this.value)"
                                >
                            </div>
                        </div>

                        <div class="mt-6 pt-4 border-t border-nocturne-border flex items-center justify-between text-[11px] text-cashmere">
                            <span>Bespoke Typography & Composition</span>
                            <span class="text-bone">Real-time Reactive Canvas</span>
                        </div>
                    </div>
                </div>

            </div>
        </section>

        <!-- Manifesto & Philosophy (Generous editorial rhythm) -->
        <section id="philosophy" class="border-t border-nocturne-border bg-nocturne-surface/40 py-28">
            <div class="max-w-7xl mx-auto px-8">
                <div class="max-w-3xl">
                    <h2 class="text-3xl sm:text-5xl font-normal text-bone heading-display">
                        Design that values stillness over clamor.
                    </h2>
                    <p class="mt-6 text-cashmere text-base sm:text-lg leading-relaxed font-light measure-prose">
                        The web has been saturated with hyperactive gradients, synthetic badges, and urgency triggers. We reject the ephemeral in pursuit of enduring digital spaces that feel substantial, considered, and calm.
                    </p>
                </div>

                <!-- Three Distinct Curated Works -->
                <div class="mt-16 grid grid-cols-1 md:grid-cols-3 gap-8">
                    
                    <div class="bg-nocturne-surface border border-nocturne-border rounded-2xl p-8 flex flex-col justify-between">
                        <div>
                            <div class="text-xs font-mono text-champagne mb-4">SPECIMEN 01</div>
                            <h3 class="font-display text-2xl text-bone mb-3">Architectural Proportions</h3>
                            <p class="text-sm text-cashmere font-light leading-relaxed">
                                Aligning layout grids to classical stone masonry rules. Margins and gutters expand naturally with viewport changes to protect text serenity.
                            </p>
                        </div>
                        <div class="mt-8 pt-4 border-t border-nocturne-border text-xs text-cashmere">
                            Harmonic 1.25 Scale
                        </div>
                    </div>

                    <div class="bg-nocturne-surface border border-nocturne-border rounded-2xl p-8 flex flex-col justify-between">
                        <div>
                            <div class="text-xs font-mono text-champagne mb-4">SPECIMEN 02</div>
                            <h3 class="font-display text-2xl text-bone mb-3">Tactile Restraint</h3>
                            <p class="text-sm text-cashmere font-light leading-relaxed">
                                Interactions that respond with organic deceleration. No elastic bounces or artificial glows; every state transition honors physical mass.
                            </p>
                        </div>
                        <div class="mt-8 pt-4 border-t border-nocturne-border text-xs text-cashmere">
                            Exponential Decay Curves
                        </div>
                    </div>

                    <div class="bg-nocturne-surface border border-nocturne-border rounded-2xl p-8 flex flex-col justify-between">
                        <div>
                            <div class="text-xs font-mono text-champagne mb-4">SPECIMEN 03</div>
                            <h3 class="font-display text-2xl text-bone mb-3">Enduring Palettes</h3>
                            <p class="text-sm text-cashmere font-light leading-relaxed">
                                Monochromatic depths grounded in carbon, raw linen, and burnished champagne. Colors with cultural weight that outlast trends.
                            </p>
                        </div>
                        <div class="mt-8 pt-4 border-t border-nocturne-border text-xs text-cashmere">
                            Warm Metallic Accents
                        </div>
                    </div>

                </div>
            </div>
        </section>

        <!-- Private Editions / Commissioning -->
        <section id="editions" class="py-28 max-w-7xl mx-auto px-8">
            <div class="max-w-2xl mb-16">
                <h2 class="text-3xl sm:text-5xl font-normal text-bone heading-display">
                    Commissioned Engagements.
                </h2>
                <p class="mt-4 text-cashmere text-base font-light">
                    Select tier engagements for design teams, architecture practices, and cultural institutions.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                
                <div class="border border-nocturne-border rounded-2xl p-8 bg-nocturne-surface flex flex-col justify-between">
                    <div>
                        <h3 class="font-display text-xl text-bone">Digital Identity</h3>
                        <div class="mt-4 font-display text-3xl text-bone">$12,000</div>
                        <p class="text-xs text-cashmere mt-2 font-light">Complete visual world, typography selection, token architecture, and core design system.</p>

                        <ul class="mt-8 space-y-3 text-xs text-cashmere font-light border-t border-nocturne-border pt-6">
                            <li class="flex items-center gap-2">
                                <span class="text-champagne">✦</span> Bespoke Design Language
                            </li>
                            <li class="flex items-center gap-2">
                                <span class="text-champagne">✦</span> 4 Full Surface Archetypes
                            </li>
                            <li class="flex items-center gap-2">
                                <span class="text-champagne">✦</span> Production Token Architecture
                            </li>
                        </ul>
                    </div>

                    <a href="#curator" class="mt-10 block text-center py-3 px-6 rounded-full border border-nocturne-border hover:border-champagne text-xs uppercase tracking-widest text-bone smooth-ease">
                        Inquire Availability
                    </a>
                </div>

                <!-- Highlighted Tier -->
                <div class="border border-champagne/60 rounded-2xl p-8 bg-nocturne-elevated flex flex-col justify-between relative shadow-xl">
                    <div class="absolute -top-3 right-8 bg-champagne text-[#0B0E13] text-[10px] uppercase tracking-widest font-semibold px-3 py-0.5 rounded-full">
                        Atelier Focus
                    </div>

                    <div>
                        <h3 class="font-display text-xl text-bone">Full Digital Architecture</h3>
                        <div class="mt-4 font-display text-3xl text-bone">$28,000</div>
                        <p class="text-xs text-cashmere mt-2 font-light">End-to-end design direction, interactive spatial prototypes, and production Laravel implementation.</p>

                        <ul class="mt-8 space-y-3 text-xs text-bone font-light border-t border-nocturne-border pt-6">
                            <li class="flex items-center gap-2">
                                <span class="text-champagne">✦</span> Complete Brand & Digital Space
                            </li>
                            <li class="flex items-center gap-2">
                                <span class="text-champagne">✦</span> Production-Ready Laravel Views
                            </li>
                            <li class="flex items-center gap-2">
                                <span class="text-champagne">✦</span> Custom Kinetic Physics Engine
                            </li>
                            <li class="flex items-center gap-2">
                                <span class="text-champagne">✦</span> Direct Creative Director Access
                            </li>
                        </ul>
                    </div>

                    <a href="#curator" class="mt-10 block text-center py-3.5 px-6 rounded-full bg-champagne text-[#0B0E13] hover:bg-champagne-hover text-xs uppercase tracking-widest font-semibold smooth-ease">
                        Reserve Engagement
                    </a>
                </div>

                <div class="border border-nocturne-border rounded-2xl p-8 bg-nocturne-surface flex flex-col justify-between">
                    <div>
                        <h3 class="font-display text-xl text-bone">Creative Retainer</h3>
                        <div class="mt-4 font-display text-3xl text-bone">$8,500 <span class="text-xs text-cashmere font-sans">/ mo</span></div>
                        <p class="text-xs text-cashmere mt-2 font-light">Ongoing spatial direction, quarterly surface expansions, and architectural oversight.</p>

                        <ul class="mt-8 space-y-3 text-xs text-cashmere font-light border-t border-nocturne-border pt-6">
                            <li class="flex items-center gap-2">
                                <span class="text-champagne">✦</span> Continuous Evolution
                            </li>
                            <li class="flex items-center gap-2">
                                <span class="text-champagne">✦</span> Dedicated Sprint Windows
                            </li>
                            <li class="flex items-center gap-2">
                                <span class="text-champagne">✦</span> Design System Governance
                            </li>
                        </ul>
                    </div>

                    <a href="#curator" class="mt-10 block text-center py-3 px-6 rounded-full border border-nocturne-border hover:border-champagne text-xs uppercase tracking-widest text-bone smooth-ease">
                        Discuss Retainer
                    </a>
                </div>

            </div>
        </section>
    </main>

    <!-- Refined Footer -->
    <footer class="border-t border-nocturne-border bg-[#080A0D] py-14 text-xs text-cashmere">
        <div class="max-w-7xl mx-auto px-8 flex flex-col sm:flex-row items-center justify-between gap-6">
            <div class="flex items-center gap-4">
                <span class="font-display text-base text-bone tracking-wide">
                    ÉLAN STUDIO
                </span>
                <span class="text-nocturne-border">|</span>
                <span class="font-light">Architectural computation & spatial digital craft</span>
            </div>

            <div class="flex items-center gap-8 text-[11px] font-light">
                <a href="/" class="text-champagne hover:underline">View Brutalist Page</a>
                <span>Zurich · Paris · Tokyo</span>
                <span>© {{ date('Y') }} ÉLAN Atelier</span>
            </div>
        </div>
    </footer>

    <!-- Interactive Atmosphere Script -->
    <script>
        function setAtmosphere(mode) {
            const canvas = document.getElementById('specimenCanvas');
            const label = document.getElementById('canvasMoodLabel');
            const subtext = document.getElementById('specimenSubtext');
            const btnNoir = document.getElementById('btnNoir');
            const btnBronze = document.getElementById('btnBronze');
            const btnCypress = document.getElementById('btnCypress');

            [btnNoir, btnBronze, btnCypress].forEach(b => {
                b.className = 'py-2 text-[11px] tracking-wider uppercase rounded-xl border border-nocturne-border hover:border-champagne/40 bg-nocturne-elevated text-cashmere hover:text-bone smooth-ease';
            });

            if (mode === 'noir') {
                canvas.style.backgroundColor = '#181E29';
                label.innerText = 'Tone: Nocturne Monolith';
                subtext.innerText = 'Spatial Balance & Weight';
                btnNoir.className = 'py-2 text-[11px] tracking-wider uppercase rounded-xl border border-champagne/40 bg-champagne/10 text-champagne smooth-ease font-medium';
            } else if (mode === 'bronze') {
                canvas.style.backgroundColor = '#211B15';
                label.innerText = 'Tone: Burnished Bronze';
                subtext.innerText = 'Warm Mineral Tactility';
                btnBronze.className = 'py-2 text-[11px] tracking-wider uppercase rounded-xl border border-champagne/40 bg-champagne/10 text-champagne smooth-ease font-medium';
            } else if (mode === 'cypress') {
                canvas.style.backgroundColor = '#111B17';
                label.innerText = 'Tone: Alpine Cypress';
                subtext.innerText = 'Organic Botanical Restraint';
                btnCypress.className = 'py-2 text-[11px] tracking-wider uppercase rounded-xl border border-champagne/40 bg-champagne/10 text-champagne smooth-ease font-medium';
            }
        }

        function adjustTilt(deg) {
            const canvas = document.getElementById('specimenCanvas');
            const coords = document.getElementById('specimenCoords');
            const tiltVal = document.getElementById('tiltVal');
            
            coords.innerText = `Tilt: ${deg}°`;
            tiltVal.innerText = `${deg}°`;
            canvas.style.transform = `perspective(800px) rotateY(${deg * 0.8}deg) rotateX(${deg * -0.4}deg)`;
        }
    </script>
</body>
</html>