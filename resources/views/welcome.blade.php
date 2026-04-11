<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Aletheia Finance - The world's first Verifiable AI Trading Infrastructure. Cryptographic proof for every trade.">
    <title>Aletheia Finance — Verifiable AI Trading Infrastructure</title>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;0,800;1,300;1,400&family=Instrument+Serif:ital@0;1&display=swap" rel="stylesheet">
    
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>

<!-- Navigation -->
<nav id="nav">
    <div class="nav-inner">
        <a href="/" class="nav-logo">
            <svg width="28" height="28" viewBox="0 0 28 28" fill="none">
                <polygon points="14,2 26,24 2,24" stroke="#1F4BFF" stroke-width="1.5" fill="none"/>
                <polygon points="14,8 22,22 6,22" fill="rgba(31,75,255,.1)" stroke="rgba(31,75,255,.4)" stroke-width=".8"/>
                <circle cx="14" cy="18" r="1.8" fill="#1F4BFF"/>
            </svg>
            <span>Aletheia<span style="color:#1F4BFF">.</span></span>
        </a>

        <div class="nav-links">
            <a href="#proof">Proof Chain</a>
            <a href="#engines">Dual Engine</a>
            <a href="#tech">Architecture</a>
            <a href="#faq">FAQ</a>
        </div>

        <div class="nav-btn-wrap" style="display:flex;gap:10px">
            <a href="https://github.com/MaxCybOps/Aletheia" target="_blank" class="btn-ghost" style="padding:9px 18px;border-radius:999px;border:1px solid rgba(255,255,255,.12);font-size:.82rem;font-weight:500;color:rgba(250,250,248,.45);transition:.2s">GitHub ↗</a>
            <a href="#waitlist" class="nav-btn">Join Waitlist</a>
        </div>

        <button class="hamburger" id="hamburger" aria-label="Menu">
            <span></span><span></span><span></span>
        </button>
    </div>
</nav>

<!-- Hero Section -->
<section class="hero">
    <div class="orb orb-1"></div>
    <div class="orb orb-2"></div>
    <div class="orb orb-3"></div>

    <div class="hero-badge"><span class="badge-dot"></span>Verifiable Finance Infrastructure · Phase 10 Live</div>

    <h1>Let the <em>Math</em><br>do the proving</h1>

    <p class="hero-sub">Cryptographic proof for every AI trade decision. No blind trust. No black boxes. Just mathematics — on-chain, every time.</p>

    <div class="hero-actions">
        <a href="#waitlist" class="btn-primary">Join Waitlist →</a>
        <a href="#proof" class="btn-ghost">See the Proof Chain</a>
    </div>

    <!-- Dashboard Mockup -->
    <div class="hero-screen">
        <div class="hero-screen-inner">
            <div class="screen-bar">
                <div class="screen-dot" style="background:#FF5F57"></div>
                <div class="screen-dot" style="background:#FFBC2E"></div>
                <div class="screen-dot" style="background:#28C840"></div>
                <div class="screen-bar-title">
                    Aletheia Dashboard · <span style="color:#2DD4BF">●</span> 0G Testnet
                </div>
            </div>

            <div class="screen-body">
                <!-- Sidebar -->
                <div class="screen-sidebar">
                    <div class="sidebar-logo">
                        <svg width="18" height="18" viewBox="0 0 28 28" fill="none">
                            <polygon points="14,2 26,24 2,24" stroke="#1F4BFF" stroke-width="1.8" fill="none"/>
                            <circle cx="14" cy="18" r="1.8" fill="#1F4BFF"/>
                        </svg>
                        Aletheia
                    </div>
                    <div class="sidebar-nav">
                        <div class="snav-item active"><span class="snav-icon">⬡</span>ZK Proof Chain</div>
                        <div class="snav-item"><span class="snav-icon">💬</span>Intelligence Chat</div>
                        <div class="snav-item"><span class="snav-icon">🏦</span>My Vault</div>
                        <div class="snav-item"><span class="snav-icon">📊</span>Forex Engine</div>
                        <div class="snav-item"><span class="snav-icon">🛡</span>Advisory Mode</div>
                        <div class="snav-item"><span class="snav-icon">🏪</span>Marketplace</div>
                    </div>
                    <div class="sidebar-section">Network</div>
                    <div class="sidebar-nav" style="margin-top:8px">
                        <div class="snav-item"><span class="snav-icon">🔷</span>Ethereum</div>
                        <div class="snav-item"><span class="snav-icon">🔵</span>Base</div>
                        <div class="snav-item"><span class="snav-icon">🔵</span>Arbitrum</div>
                        <div class="snav-item"><span class="snav-icon">⚪</span>0G Testnet</div>
                    </div>
                </div>

                <!-- Main area -->
                <div class="screen-main">
                    <div class="screen-tab active" id="tab-proof">
                        <!-- Stats -->
                        <div class="stat-row">
                            <div class="stat-card">
                                <div class="sc-label"><span class="live-dot"></span>Portfolio</div>
                                <div class="sc-value">$12,481</div>
                                <div class="sc-change up">↑ +6.4% today</div>
                            </div>
                            <div class="stat-card">
                                <div class="sc-label">ZK Proofs</div>
                                <div class="sc-value">247</div>
                                <div class="sc-change" style="color:rgba(250,250,248,.45)">trades verified ✓</div>
                            </div>
                            <div class="stat-card">
                                <div class="sc-label">Win Rate</div>
                                <div class="sc-value">73.4%</div>
                                <div class="sc-change up">↑ A+/A signals only</div>
                            </div>
                        </div>

                        <!-- Proof chain live -->
                        <div style="font-size:.68rem;color:rgba(250,250,248,.45);text-transform:uppercase;letter-spacing:.07em;margin-bottom:10px;font-weight:600">
                            Live Proof Chain — ETH/USD
                        </div>
                        <div class="proof-visual">
                            <div class="pv-step verified">
                                <div class="pv-num done">✓</div>
                                <div class="pv-content">
                                    <div class="pv-title">Proof of Source</div>
                                    <div class="pv-desc">FVG @ $3,842 — X/Twitter + on-chain confirmed · A+ grade</div>
                                </div>
                                <span class="pv-badge badge-done">VERIFIED</span>
                            </div>
                            <div class="pv-step verified">
                                <div class="pv-num done">✓</div>
                                <div class="pv-content">
                                    <div class="pv-title">Proof of Inference</div>
                                    <div class="pv-desc">RISC Zero zkVM · no hallucination · receipt sealed</div>
                                </div>
                                <span class="pv-badge badge-done">VERIFIED</span>
                            </div>
                            <div class="pv-step active" id="hero-step-3">
                                <div class="pv-num running" id="hero-step-3-num">◎</div>
                                <div class="pv-content">
                                    <div class="pv-title">Proof of Rulebook</div>
                                    <div class="pv-desc">Checking rulebook 0x9f3c...a721 · ≤2% risk · validating...</div>
                                </div>
                                <span class="pv-badge badge-run" id="hero-step-3-badge">RUNNING</span>
                            </div>
                        </div>

                        <!-- ZK Receipt pending -->
                        <div class="zk-receipt" style="margin-top:12px">
                            <span class="zk-icon">⬡</span>
                            <div>
                                <div class="zk-label">ZK-SNARK Receipt</div>
                                <div class="zk-hash" id="zk-hash-text">Awaiting final proof... 0x0000000000000000000000000000</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Floating decorations -->
        <div class="hero-float hero-float-1">
            <div class="hf-label"><span class="live-dot"></span>Advisory Mode</div>
            <div class="hf-value" style="color:#2DD4BF">Trade Approved ✓</div>
            <div class="hf-sub">via Telegram · 2s ago</div>
        </div>
        <div class="hero-float hero-float-2">
            <div class="hf-label">Engine B · Forex</div>
            <div class="hf-value">EUR/USD</div>
            <div class="hf-sub" style="color:#2DD4BF">ZK Anchored on 0G ⬡</div>
        </div>
    </div>
</section>

<!-- Marquee -->
<div class="marquee-wrap">
    <div class="marquee-track" id="marquee">
        <div class="marquee-item"><span class="mi-icon">⬡</span> ZK-SNARK Verified</div>
        <div class="marquee-item"><span class="mi-icon">🔒</span> Non-Custodial Vaults</div>
        <div class="marquee-item"><span class="mi-icon">⚡</span> RISC Zero zkVM</div>
        <div class="marquee-item"><span class="mi-icon">🌐</span> 0G Blockchain Storage</div>
        <div class="marquee-item"><span class="mi-icon">💱</span> OANDA Forex Integration</div>
        <div class="marquee-item"><span class="mi-icon">🛡</span> AES-256 Keystore</div>
        <div class="marquee-item"><span class="mi-icon">📈</span> ICT / SMC A+ Signals</div>
        <div class="marquee-item"><span class="mi-icon">🔄</span> Uniswap V3 + GMX V2</div>
        <div class="marquee-item"><span class="mi-icon">📱</span> Telegram Advisory Mode</div>
        <div class="marquee-item"><span class="mi-icon">🏪</span> Strategy Marketplace</div>
        <div class="marquee-item"><span class="mi-icon">🇳🇬</span> Built from Nigeria</div>
        <!-- dupe for loop -->
        <div class="marquee-item"><span class="mi-icon">⬡</span> ZK-SNARK Verified</div>
        <div class="marquee-item"><span class="mi-icon">🔒</span> Non-Custodial Vaults</div>
        <div class="marquee-item"><span class="mi-icon">⚡</span> RISC Zero zkVM</div>
        <div class="marquee-item"><span class="mi-icon">🌐</span> 0G Blockchain Storage</div>
        <div class="marquee-item"><span class="mi-icon">💱</span> OANDA Forex Integration</div>
        <div class="marquee-item"><span class="mi-icon">🛡</span> AES-256 Keystore</div>
        <div class="marquee-item"><span class="mi-icon">📈</span> ICT / SMC A+ Signals</div>
        <div class="marquee-item"><span class="mi-icon">🔄</span> Uniswap V3 + GMX V2</div>
        <div class="marquee-item"><span class="mi-icon">📱</span> Telegram Advisory Mode</div>
        <div class="marquee-item"><span class="mi-icon">🏪</span> Strategy Marketplace</div>
        <div class="marquee-item"><span class="mi-icon">🇳🇬</span> Built from Nigeria</div>
    </div>
</div>

<!-- Intro Section -->
<section style="padding:100px 0;text-align:center">
    <div class="wrap">
        <div class="section-eyebrow reveal" style="justify-content:center"><span style="display:none"></span>Verifiable AI Finance</div>
        <h2 class="section-title reveal" style="max-width:700px;margin:0 auto 16px">
            One infrastructure to<br><em>prove every decision</em>
        </h2>
        <p class="section-body reveal" style="margin:0 auto;text-align:center;max-width:560px">
            Every platform asks you to trust a black-box AI. Aletheia forces the AI to mathematically prove it followed your exact strategy — before a single dollar moves.
        </p>

        <!-- 3 pillars -->
        <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:16px;margin-top:56px">
            <div class="reveal reveal-d1" style="padding:28px;background:var(--color-surface);border:1px solid var(--color-border);border-radius:24px;text-align:left">
                <div style="font-size:2rem;margin-bottom:12px">⬡</div>
                <div style="font-size:.9rem;font-weight:700;margin-bottom:8px;color:#FAFAF8">Zero-Knowledge Proofs</div>
                <div style="font-size:.8rem;color:rgba(250,250,248,.45);line-height:1.6">RISC Zero zkVM generates mathematical proof that your strategy was followed — no trust required.</div>
            </div>
            <div class="reveal reveal-d2" style="padding:28px;background:var(--color-surface);border:1px solid var(--color-border);border-radius:24px;text-align:left">
                <div style="font-size:2rem;margin-bottom:12px">🔒</div>
                <div style="font-size:.9rem;font-weight:700;margin-bottom:8px;color:#FAFAF8">Non-Custodial Vaults</div>
                <div style="font-size:.8rem;color:rgba(250,250,248,.45);line-height:1.6">Your funds never leave your control. Smart Contract Vaults ensure Aletheia never touches your money.</div>
            </div>
            <div class="reveal reveal-d3" style="padding:28px;background:var(--color-surface);border:1px solid var(--color-border);border-radius:24px;text-align:left">
                <div style="font-size:2rem;margin-bottom:12px">⚡</div>
                <div style="font-size:.9rem;font-weight:700;margin-bottom:8px;color:#FAFAF8">Dual-Engine Power</div>
                <div style="font-size:.8rem;color:rgba(250,250,248,.45);line-height:1.6">Trade DeFi (Ethereum, Solana) and TradFi (Forex) from one unified platform with unified proof.</div>
            </div>
        </div>
    </div>
</section>

<!-- Proof Chain Feature Section -->
<section id="proof" class="feat-section">
    <div class="wrap">
        <div class="feat-inner">
            <div>
                <div class="feat-tag">⬡ Core Technology</div>
                <h2 class="feat-title">The <em>Triple Proof Chain</em></h2>
                <p class="feat-body">Before Aletheia executes any trade, it forces the decision through three cryptographic verification layers. If any layer fails, execution is instantly aborted.</p>
                <div class="feat-checks">
                    <div class="feat-check">
                        <div class="check-icon">✓</div>
                        <span>Proof of Source — verifies market signals from multiple sources</span>
                    </div>
                    <div class="feat-check">
                        <div class="check-icon">✓</div>
                        <span>Proof of Inference — confirms AI model execution without hallucination</span>
                    </div>
                    <div class="feat-check">
                        <div class="check-icon">✓</div>
                        <span>Proof of Rulebook — validates strategy adherence before execution</span>
                    </div>
                </div>
            </div>
            <div class="feat-panel">
                <div class="fp-header">
                    <div class="fp-dots">
                        <div class="fp-dot" style="background:#FF5F57"></div>
                        <div class="fp-dot" style="background:#FFBC2E"></div>
                        <div class="fp-dot" style="background:#28C840"></div>
                    </div>
                    <div class="fp-title">Triple Proof Pipeline</div>
                </div>
                <div class="fp-body">
                    <div class="triple-proof">
                        <div class="tp-step">
                            <div class="tp-line"></div>
                            <div class="tp-num">1</div>
                            <div class="tp-content">
                                <div class="tp-name">Proof of Source</div>
                                <div class="tp-desc">Verifies market signal authenticity across X, Telegram, on-chain data</div>
                            </div>
                            <span class="tp-status" style="background:rgba(45,212,191,.1);color:#2DD4BF;border:1px solid rgba(45,212,191,.2)">ACTIVE</span>
                        </div>
                        <div class="tp-step">
                            <div class="tp-line"></div>
                            <div class="tp-num">2</div>
                            <div class="tp-content">
                                <div class="tp-name">Proof of Inference</div>
                                <div class="tp-desc">RISC Zero zkVM proves AI inference was executed correctly</div>
                            </div>
                            <span class="tp-status" style="background:rgba(31,75,255,.1);color:#1F4BFF;border:1px solid rgba(31,75,255,.2)">PENDING</span>
                        </div>
                        <div class="tp-step">
                            <div class="tp-num">3</div>
                            <div class="tp-content">
                                <div class="tp-name">Proof of Rulebook</div>
                                <div class="tp-desc">Validates strategy rulebook compliance before execution</div>
                            </div>
                            <span class="tp-status" style="background:var(--color-surface3);color:rgba(250,250,248,.25);border:1px solid var(--color-border)">WAITING</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Dual Engine Feature Section -->
<section id="engines" class="feat-section">
    <div class="wrap">
        <div class="feat-inner reverse">
            <div>
                <div class="feat-tag">💱 Dual Engine</div>
                <h2 class="feat-title"><em>DeFi + TradFi</em>, unified</h2>
                <p class="feat-body">Most platforms force you to choose between crypto or forex. Aletheia gives you both — with the same cryptographic proof standard applied to every trade, regardless of market.</p>
                <div class="feat-checks">
                    <div class="feat-check">
                        <div class="check-icon">✓</div>
                        <span>Ethereum, Solana, Base, Arbitrum — full DeFi support</span>
                    </div>
                    <div class="feat-check">
                        <div class="check-icon">✓</div>
                        <span>OANDA Forex integration for traditional markets</span>
                    </div>
                    <div class="feat-check">
                        <div class="check-icon">✓</div>
                        <span>Unified strategy execution across all markets</span>
                    </div>
                </div>
            </div>
            <div class="feat-panel">
                <div class="fp-header">
                    <div class="fp-dots">
                        <div class="fp-dot" style="background:#FF5F57"></div>
                        <div class="fp-dot" style="background:#FFBC2E"></div>
                        <div class="fp-dot" style="background:#28C840"></div>
                    </div>
                    <div class="fp-title">Market Coverage</div>
                </div>
                <div class="fp-body" style="display:grid;grid-template-columns:1fr 1fr;gap:12px">
                    <div style="padding:16px;background:var(--color-surface2);border:1px solid var(--color-border);border-radius:12px;text-align:center">
                        <div style="font-size:1.5rem;margin-bottom:8px">🔷</div>
                        <div style="font-size:.8rem;font-weight:700;color:#FAFAF8">Ethereum</div>
                        <div style="font-size:.65rem;color:rgba(250,250,248,.45)">DeFi Engine</div>
                    </div>
                    <div style="padding:16px;background:var(--color-surface2);border:1px solid var(--color-border);border-radius:12px;text-align:center">
                        <div style="font-size:1.5rem;margin-bottom:8px">◎</div>
                        <div style="font-size:.8rem;font-weight:700;color:#FAFAF8">Solana</div>
                        <div style="font-size:.65rem;color:rgba(250,250,248,.45)">DeFi Engine</div>
                    </div>
                    <div style="padding:16px;background:var(--color-surface2);border:1px solid var(--color-border);border-radius:12px;text-align:center">
                        <div style="font-size:1.5rem;margin-bottom:8px">💱</div>
                        <div style="font-size:.8rem;font-weight:700;color:#FAFAF8">Forex</div>
                        <div style="font-size:.65rem;color:rgba(250,250,248,.45)">TradFi Engine</div>
                    </div>
                    <div style="padding:16px;background:var(--color-surface2);border:1px solid var(--color-border);border-radius:12px;text-align:center">
                        <div style="font-size:1.5rem;margin-bottom:8px">🌐</div>
                        <div style="font-size:.8rem;font-weight:700;color:#FAFAF8">0G Network</div>
                        <div style="font-size:.65rem;color:rgba(250,250,248,.45)">Storage Layer</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section id="waitlist" class="cta-section">
    <div class="cta-orb"></div>
    <div class="cta-inner wrap">
        <h2>Join the <em>Waitlist</em></h2>
        <p>Be among the first to experience verifiable AI trading. We're onboarding users in Phase 10.</p>
        <form class="cta-form">
            <input type="email" placeholder="Enter your email" class="cta-input">
            <button type="submit" class="btn-primary">Join Waitlist →</button>
        </form>
        <p class="cta-note">No spam. Only product updates and launch announcements.</p>
    </div>
</section>

<!-- Footer -->
<footer>
    <div class="wrap">
        <div class="footer-inner">
            <div class="footer-brand">
                <div class="footer-brand-logo">
                    <svg width="24" height="24" viewBox="0 0 28 28" fill="none">
                        <polygon points="14,2 26,24 2,24" stroke="#1F4BFF" stroke-width="1.5" fill="none"/>
                        <circle cx="14" cy="18" r="1.8" fill="#1F4BFF"/>
                    </svg>
                    <span>Aletheia<span style="color:#1F4BFF">.</span></span>
                </div>
                <p>The world's first Verifiable AI Trading Infrastructure. Cryptographic proof for every trade decision.</p>
            </div>
            <div class="footer-col">
                <h4>Product</h4>
                <ul>
                    <li><a href="#proof">Proof Chain</a></li>
                    <li><a href="#engines">Dual Engine</a></li>
                    <li><a href="#tech">Architecture</a></li>
                    <li><a href="#faq">FAQ</a></li>
                </ul>
            </div>
            <div class="footer-col">
                <h4>Company</h4>
                <ul>
                    <li><a href="#">About</a></li>
                    <li><a href="#">Blog</a></li>
                    <li><a href="#">Careers</a></li>
                    <li><a href="#">Contact</a></li>
                </ul>
            </div>
            <div class="footer-col">
                <h4>Legal</h4>
                <ul>
                    <li><a href="#">Privacy</a></li>
                    <li><a href="#">Terms</a></li>
                    <li><a href="#">Security</a></li>
                </ul>
            </div>
        </div>
        <div class="footer-bottom">
            <p>© 2024 Aletheia Finance. All rights reserved.</p>
            <a href="#">Built from Nigeria 🇳🇬 for the World</a>
        </div>
    </div>
</footer>

<script>
    // Navigation scroll effect
    const nav = document.getElementById('nav');
    window.addEventListener('scroll', () => {
        if (window.scrollY > 50) {
            nav.classList.add('scrolled');
        } else {
            nav.classList.remove('scrolled');
        }
    });

    // Scroll reveal animation
    const revealElements = document.querySelectorAll('.reveal');
    const revealObserver = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('in');
            }
        });
    }, { threshold: 0.1 });

    revealElements.forEach(el => revealObserver.observe(el));

    // Animate hero proof chain
    const heroStep3 = document.getElementById('hero-step-3');
    const heroStep3Num = document.getElementById('hero-step-3-num');
    const heroStep3Badge = document.getElementById('hero-step-3-badge');
    const zkHashText = document.getElementById('zk-hash-text');

    setInterval(() => {
        // Simulate running state
        heroStep3.classList.add('active');
        heroStep3Num.textContent = '◎';
        heroStep3Badge.textContent = 'RUNNING';
        heroStep3Badge.className = 'pv-badge badge-run';
        zkHashText.textContent = 'Awaiting final proof... 0x0000000000000000000000000000';

        // After delay, show verified
        setTimeout(() => {
            heroStep3.classList.remove('active');
            heroStep3.classList.add('verified');
            heroStep3Num.textContent = '✓';
            heroStep3Num.className = 'pv-num done';
            heroStep3Badge.textContent = 'VERIFIED';
            heroStep3Badge.className = 'pv-badge badge-done';
            zkHashText.textContent = '0x7f3a9c2d1e8b4f6a3c9d2e1f8b4a6c3d9e2f1a8b4c6d3e9f2a1b8c4d6e3f9';
        }, 3000);

        // Reset after another delay
        setTimeout(() => {
            heroStep3.classList.remove('verified');
            heroStep3Num.textContent = '◎';
            heroStep3Num.className = 'pv-num running';
            heroStep3Badge.textContent = 'RUNNING';
            heroStep3Badge.className = 'pv-badge badge-run';
        }, 6000);
    }, 7000);
</script>

</body>
</html>
