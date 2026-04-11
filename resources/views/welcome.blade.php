<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="description" content="Aletheia Finance - The world's first Verifiable AI Trading Infrastructure Layer. Cryptographic proof for every trading decision.">
        <title>Aletheia Finance - Verifiable AI Trading Infrastructure</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

        <!-- Styles -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="antialiased">
        <!-- Navigation -->
        <nav class="fixed top-0 left-0 right-0 z-50 glass" x-data="{ mobileMenuOpen: false }">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex items-center justify-between h-16">
                    <div class="flex items-center">
                        <a href="/" class="flex items-center space-x-2">
                            <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-primary to-accent flex items-center justify-center glow">
                                <span class="text-white font-bold text-xl">A</span>
                            </div>
                            <span class="text-white font-bold text-xl">Aletheia</span>
                        </a>
                    </div>
                    
                    <div class="hidden md:flex items-center space-x-8">
                        <a href="#features" class="text-slate-300 hover:text-white transition-colors">Features</a>
                        <a href="#how-it-works" class="text-slate-300 hover:text-white transition-colors">How It Works</a>
                        <a href="#waitlist" class="text-slate-300 hover:text-white transition-colors">Waitlist</a>
                        <a href="#waitlist" class="px-5 py-2 bg-gradient-to-r from-primary to-accent text-white rounded-lg font-medium hover:opacity-90 transition-opacity">
                            Join Waitlist
                        </a>
                    </div>

                    <button @click="mobileMenuOpen = !mobileMenuOpen" class="md:hidden text-white">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path x-show="!mobileMenuOpen" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                            <path x-show="mobileMenuOpen" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>
            </div>

            <!-- Mobile Menu -->
            <div x-show="mobileMenuOpen" x-transition class="md:hidden glass border-t border-white/10">
                <div class="px-4 py-4 space-y-3">
                    <a href="#features" class="block text-slate-300 hover:text-white transition-colors">Features</a>
                    <a href="#how-it-works" class="block text-slate-300 hover:text-white transition-colors">How It Works</a>
                    <a href="#waitlist" class="block text-slate-300 hover:text-white transition-colors">Waitlist</a>
                    <a href="#waitlist" class="block px-5 py-2 bg-gradient-to-r from-primary to-accent text-white rounded-lg font-medium text-center">
                        Join Waitlist
                    </a>
                </div>
            </div>
        </nav>

        <!-- Hero Section -->
        <section class="relative min-h-screen flex items-center justify-center overflow-hidden pt-16">
            <!-- Animated Background -->
            <div class="absolute inset-0">
                <div class="absolute top-1/4 left-1/4 w-96 h-96 bg-primary/20 rounded-full blur-3xl animate-pulse-glow"></div>
                <div class="absolute bottom-1/4 right-1/4 w-96 h-96 bg-accent/20 rounded-full blur-3xl animate-pulse-glow" style="animation-delay: 1.5s;"></div>
                <div class="absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 w-[600px] h-[600px] bg-primary/10 rounded-full blur-3xl"></div>
            </div>

            <!-- Grid Pattern -->
            <div class="absolute inset-0 bg-[linear-gradient(rgba(99,102,241,0.03)_1px,transparent_1px),linear-gradient(90deg,rgba(99,102,241,0.03)_1px,transparent_1px)] bg-[size:60px_60px]"></div>

            <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
                <div data-animate class="animate-slide-up">
                    <div class="inline-flex items-center px-4 py-2 rounded-full glass mb-8">
                        <span class="w-2 h-2 bg-green-400 rounded-full mr-2 animate-pulse"></span>
                        <span class="text-sm text-slate-300">Phase 10: Platform Launch</span>
                    </div>
                </div>

                <h1 data-animate class="text-5xl sm:text-6xl lg:text-7xl font-bold text-white mb-6 animate-slide-up" style="animation-delay: 0.1s;">
                    <span class="text-gradient">Verifiable AI Trading</span>
                    <br>
                    <span class="text-white">Infrastructure</span>
                </h1>

                <p data-animate class="text-xl sm:text-2xl text-slate-400 max-w-3xl mx-auto mb-8 animate-slide-up" style="animation-delay: 0.2s;">
                    The world's first trading platform that provides <span class="text-white font-semibold">cryptographic proof</span> for every single decision your strategy makes. No more blind trust.
                </p>

                <div data-animate class="flex flex-col sm:flex-row items-center justify-center gap-4 mb-16 animate-slide-up" style="animation-delay: 0.3s;">
                    <a href="#waitlist" class="w-full sm:w-auto px-8 py-4 bg-gradient-to-r from-primary to-accent text-white rounded-xl font-semibold text-lg hover:opacity-90 transition-all glow hover:scale-105">
                        Join the Waitlist
                    </a>
                    <a href="#how-it-works" class="w-full sm:w-auto px-8 py-4 glass text-white rounded-xl font-semibold text-lg hover:bg-white/10 transition-all">
                        Learn More
                    </a>
                </div>

                <!-- Animated Hero Visual -->
                <div data-animate class="relative max-w-4xl mx-auto animate-slide-up" style="animation-delay: 0.4s;">
                    <div class="glass rounded-2xl p-8 glow">
                        <div class="grid grid-cols-3 gap-4">
                            <div class="glass rounded-xl p-4 animate-float" style="animation-delay: 0s;">
                                <div class="w-12 h-12 mx-auto mb-3 rounded-lg bg-gradient-to-br from-primary to-primary-dark flex items-center justify-center">
                                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                                    </svg>
                                </div>
                                <h3 class="text-white font-semibold text-sm mb-1">Proof of Source</h3>
                                <p class="text-slate-400 text-xs">Verified market signals</p>
                            </div>
                            <div class="glass rounded-xl p-4 animate-float" style="animation-delay: 0.5s;">
                                <div class="w-12 h-12 mx-auto mb-3 rounded-lg bg-gradient-to-br from-accent to-cyan-600 flex items-center justify-center">
                                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"/>
                                    </svg>
                                </div>
                                <h3 class="text-white font-semibold text-sm mb-1">Proof of Inference</h3>
                                <p class="text-slate-400 text-xs">AI model verification</p>
                            </div>
                            <div class="glass rounded-xl p-4 animate-float" style="animation-delay: 1s;">
                                <div class="w-12 h-12 mx-auto mb-3 rounded-lg bg-gradient-to-br from-purple-500 to-purple-700 flex items-center justify-center">
                                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/>
                                    </svg>
                                </div>
                                <h3 class="text-white font-semibold text-sm mb-1">Proof of Rules</h3>
                                <p class="text-slate-400 text-xs">Strategy adherence</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Scroll Indicator -->
            <div class="absolute bottom-8 left-1/2 transform -translate-x-1/2 animate-bounce">
                <svg class="w-6 h-6 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"/>
                </svg>
            </div>
        </section>

        <!-- Features Section -->
        <section id="features" class="py-24 relative">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div data-animate class="text-center mb-16">
                    <h2 class="text-4xl sm:text-5xl font-bold text-white mb-4">
                        Why <span class="text-gradient">Aletheia?</span>
                    </h2>
                    <p class="text-xl text-slate-400 max-w-2xl mx-auto">
                        Most AI trading platforms ask you to trust them blindly. We built Aletheia to end that silence.
                    </p>
                </div>

                <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
                    <!-- Feature 1 -->
                    <div data-animate class="glass rounded-2xl p-8 hover:scale-105 transition-transform duration-300">
                        <div class="w-14 h-14 rounded-xl bg-gradient-to-br from-primary to-primary-dark flex items-center justify-center mb-6 glow">
                            <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                            </svg>
                        </div>
                        <h3 class="text-xl font-semibold text-white mb-3">Zero-Knowledge Proofs</h3>
                        <p class="text-slate-400">
                            Every trade execution is verified via ZK-SNARKs using RISC Zero zkVM. Mathematical proof that your strategy was followed.
                        </p>
                    </div>

                    <!-- Feature 2 -->
                    <div data-animate class="glass rounded-2xl p-8 hover:scale-105 transition-transform duration-300">
                        <div class="w-14 h-14 rounded-xl bg-gradient-to-br from-accent to-cyan-600 flex items-center justify-center mb-6 glow-accent">
                            <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/>
                            </svg>
                        </div>
                        <h3 class="text-xl font-semibold text-white mb-3">Non-Custodial Vaults</h3>
                        <p class="text-slate-400">
                            Your funds never leave your control. Smart Contract Vaults ensure Aletheia never holds your money.
                        </p>
                    </div>

                    <!-- Feature 3 -->
                    <div data-animate class="glass rounded-2xl p-8 hover:scale-105 transition-transform duration-300">
                        <div class="w-14 h-14 rounded-xl bg-gradient-to-br from-purple-500 to-purple-700 flex items-center justify-center mb-6">
                            <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                            </svg>
                        </div>
                        <h3 class="text-xl font-semibold text-white mb-3">Dual-Engine Power</h3>
                        <p class="text-slate-400">
                            Seamlessly trade both DeFi (Ethereum, Solana) and TradFi (Forex) from a single unified platform.
                        </p>
                    </div>

                    <!-- Feature 4 -->
                    <div data-animate class="glass rounded-2xl p-8 hover:scale-105 transition-transform duration-300">
                        <div class="w-14 h-14 rounded-xl bg-gradient-to-br from-green-500 to-green-700 flex items-center justify-center mb-6">
                            <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                        <h3 class="text-xl font-semibold text-white mb-3">Advisory Mode</h3>
                        <p class="text-slate-400">
                            Toggle between full automation and human approval. The AI does the research, you make the final call.
                        </p>
                    </div>

                    <!-- Feature 5 -->
                    <div data-animate class="glass rounded-2xl p-8 hover:scale-105 transition-transform duration-300">
                        <div class="w-14 h-14 rounded-xl bg-gradient-to-br from-orange-500 to-orange-700 flex items-center justify-center mb-6">
                            <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 9l3 3-3 3m5 0h3M5 20h14a2 2 0 002-2V6a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                        </div>
                        <h3 class="text-xl font-semibold text-white mb-3">Natural Language Interface</h3>
                        <p class="text-slate-400">
                            Create strategies and query your portfolio using natural language. Powered by Google Gemini 1.5 Pro.
                        </p>
                    </div>

                    <!-- Feature 6 -->
                    <div data-animate class="glass rounded-2xl p-8 hover:scale-105 transition-transform duration-300">
                        <div class="w-14 h-14 rounded-xl bg-gradient-to-br from-pink-500 to-pink-700 flex items-center justify-center mb-6">
                            <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                            </svg>
                        </div>
                        <h3 class="text-xl font-semibold text-white mb-3">Strategy Marketplace</h3>
                        <p class="text-slate-400">
                            Discover and subscribe to proven strategies from top traders. All performance metrics are 100% mathematically authentic.
                        </p>
                    </div>
                </div>
            </div>
        </section>

        <!-- How It Works Section -->
        <section id="how-it-works" class="py-24 relative">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div data-animate class="text-center mb-16">
                    <h2 class="text-4xl sm:text-5xl font-bold text-white mb-4">
                        The <span class="text-gradient">Triple Proof Chain</span>
                    </h2>
                    <p class="text-xl text-slate-400 max-w-2xl mx-auto">
                        Before Aletheia ever executes a trade, it forces it through our verification pipeline.
                    </p>
                </div>

                <div class="relative">
                    <!-- Connection Line -->
                    <div class="hidden lg:block absolute top-1/2 left-0 right-0 h-1 bg-gradient-to-r from-primary via-accent to-primary transform -translate-y-1/2 opacity-30"></div>

                    <div class="grid md:grid-cols-3 gap-8">
                        <!-- Step 1 -->
                        <div data-animate class="relative">
                            <div class="glass rounded-2xl p-8 relative z-10">
                                <div class="w-16 h-16 rounded-full bg-gradient-to-br from-primary to-primary-dark flex items-center justify-center mx-auto mb-6 glow text-2xl font-bold text-white">
                                    1
                                </div>
                                <h3 class="text-2xl font-semibold text-white mb-4 text-center">Proof of Source</h3>
                                <p class="text-slate-400 text-center">
                                    Confirms the market signal was real, verified across multiple sources (X, Telegram, price charts), and not manipulated.
                                </p>
                                <div class="mt-6 flex justify-center">
                                    <div class="flex flex-wrap gap-2">
                                        <span class="px-3 py-1 bg-primary/20 text-primary rounded-full text-sm">Twitter/X</span>
                                        <span class="px-3 py-1 bg-primary/20 text-primary rounded-full text-sm">Telegram</span>
                                        <span class="px-3 py-1 bg-primary/20 text-primary rounded-full text-sm">Price Charts</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Step 2 -->
                        <div data-animate class="relative">
                            <div class="glass rounded-2xl p-8 relative z-10">
                                <div class="w-16 h-16 rounded-full bg-gradient-to-br from-accent to-cyan-600 flex items-center justify-center mx-auto mb-6 glow-accent text-2xl font-bold text-white">
                                    2
                                </div>
                                <h3 class="text-2xl font-semibold text-white mb-4 text-center">Proof of Inference</h3>
                                <p class="text-slate-400 text-center">
                                    Confirms the correct AI model successfully mapped the market data without hallucinations or errors.
                                </p>
                                <div class="mt-6 flex justify-center">
                                    <div class="flex flex-wrap gap-2">
                                        <span class="px-3 py-1 bg-accent/20 text-accent rounded-full text-sm">ICT/SMC</span>
                                        <span class="px-3 py-1 bg-accent/20 text-accent rounded-full text-sm">Technical Analysis</span>
                                        <span class="px-3 py-1 bg-accent/20 text-accent rounded-full text-sm">A+ Grading</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Step 3 -->
                        <div data-animate class="relative">
                            <div class="glass rounded-2xl p-8 relative z-10">
                                <div class="w-16 h-16 rounded-full bg-gradient-to-br from-purple-500 to-purple-700 flex items-center justify-center mx-auto mb-6 text-2xl font-bold text-white">
                                    3
                                </div>
                                <h3 class="text-2xl font-semibold text-white mb-4 text-center">Proof of Rulebook</h3>
                                <p class="text-slate-400 text-center">
                                    Confirms your exact, custom trading strategy (the Rulebook) was followed flawlessly before execution.
                                </p>
                                <div class="mt-6 flex justify-center">
                                    <div class="flex flex-wrap gap-2">
                                        <span class="px-3 py-1 bg-purple-500/20 text-purple-400 rounded-full text-sm">Custom Rules</span>
                                        <span class="px-3 py-1 bg-purple-500/20 text-purple-400 rounded-full text-sm">Strategy Check</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Final Result -->
                <div data-animate class="mt-16 glass rounded-2xl p-8 glow text-center">
                    <h3 class="text-2xl font-semibold text-white mb-4">If all three layers pass...</h3>
                    <p class="text-xl text-slate-300 mb-6">
                        Aletheia generates a <span class="text-gradient font-semibold">Zero-Knowledge Proof (ZK-SNARK)</span> via the RISC Zero zkVM—a cryptographic wax seal verifying the math.
                    </p>
                    <div class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-primary to-accent rounded-xl">
                        <svg class="w-6 h-6 text-white mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                        </svg>
                        <span class="text-white font-semibold">Trade Executed</span>
                    </div>
                    <p class="text-slate-400 mt-4 text-sm">If any layer fails, execution is instantly aborted. Your funds do not move.</p>
                </div>
            </div>
        </section>

        <!-- Waitlist Section -->
        <section id="waitlist" class="py-24 relative">
            <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
                <div data-animate class="glass rounded-3xl p-8 sm:p-12 glow text-center">
                    <h2 class="text-4xl sm:text-5xl font-bold text-white mb-4">
                        Join the <span class="text-gradient">Waitlist</span>
                    </h2>
                    <p class="text-xl text-slate-400 mb-8">
                        Be among the first to experience verifiable AI trading. We're onboarding users in Phase 10.
                    </p>

                    <form x-data="{ email: '', submitted: false }" @submit.prevent="submitted = true" class="max-w-md mx-auto">
                        <div x-show="!submitted">
                            <div class="flex flex-col sm:flex-row gap-4">
                                <input 
                                    type="email" 
                                    x-model="email"
                                    placeholder="Enter your email"
                                    required
                                    class="flex-1 px-6 py-4 bg-white/5 border border-white/10 rounded-xl text-white placeholder-slate-400 focus:outline-none focus:border-primary transition-colors"
                                >
                                <button 
                                    type="submit"
                                    class="px-8 py-4 bg-gradient-to-r from-primary to-accent text-white rounded-xl font-semibold hover:opacity-90 transition-opacity"
                                >
                                    Join Now
                                </button>
                            </div>
                        </div>
                        <div x-show="submitted" x-transition class="text-green-400 font-semibold">
                            ✓ You're on the list! We'll be in touch soon.
                        </div>
                    </form>

                    <p class="text-slate-500 text-sm mt-6">
                        No spam. Only product updates and launch announcements.
                    </p>
                </div>
            </div>
        </section>

        <!-- Footer -->
        <footer class="py-12 border-t border-white/10">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex flex-col md:flex-row items-center justify-between">
                    <div class="flex items-center space-x-2 mb-4 md:mb-0">
                        <div class="w-8 h-8 rounded-lg bg-gradient-to-br from-primary to-accent flex items-center justify-center">
                            <span class="text-white font-bold">A</span>
                        </div>
                        <span class="text-white font-semibold">Aletheia Finance</span>
                    </div>
                    <p class="text-slate-500 text-sm">
                        Built from Nigeria 🇳🇬 for the World.
                    </p>
                </div>
            </div>
        </footer>
    </body>
</html>
