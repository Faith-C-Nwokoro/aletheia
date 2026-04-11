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
                <div style="font-size:1.8rem;margin-bottom:16px">🔍</div>
                <div style="font-weight:700;margin-bottom:8px">Verify the Signal</div>
                <div style="font-size:.88rem;color:rgba(250,250,248,.45);line-height:1.65">Multi-source cross-validation. If the data isn't clean, it never reaches your strategy.</div>
            </div>
            <div class="reveal reveal-d2" style="padding:28px;background:var(--color-surface);border:1px solid rgba(31,75,255,.2);border-radius:24px;text-align:left;background:linear-gradient(135deg,var(--color-surface),rgba(31,75,255,.04))">
                <div style="font-size:1.8rem;margin-bottom:16px">⬡</div>
                <div style="font-weight:700;margin-bottom:8px">Prove the Decision</div>
                <div style="font-size:.88rem;color:rgba(250,250,248,.45);line-height:1.65">RISC Zero zkVM generates a mathematical receipt. The vault checks it on-chain before executing.</div>
            </div>
            <div class="reveal reveal-d3" style="padding:28px;background:var(--color-surface);border:1px solid var(--color-border);border-radius:24px;text-align:left">
                <div style="font-size:1.8rem;margin-bottom:16px">📜</div>
                <div style="font-weight:700;margin-bottom:8px">Publish the Receipt</div>
                <div style="font-size:.88rem;color:rgba(250,250,248,.45);line-height:1.65">Every trade leaves a permanent, publicly verifiable ZK-SNARK receipt on the 0G blockchain.</div>
            </div>
        </div>
    </div>
</section>

<!-- Proof Chain Feature Section -->
<section id="proof" class="feat-section">
    <div class="wrap">
        <div class="feat-inner">
            <div class="reveal">
                <div class="feat-tag">⬡ The Verification Engine</div>
                <h2 class="feat-title">The Triple<br><em>Proof Chain</em></h2>
                <p class="feat-body">Before Aletheia moves a single token, the trade must pass three cryptographic checkpoints. Any failure instantly aborts execution. Your rules, enforced in math — not trust.</p>
                <div class="feat-checks">
                    <div class="feat-check"><div class="check-icon">✓</div>Signal verified across multiple independent sources before it's considered actionable</div>
                    <div class="feat-check"><div class="check-icon">✓</div>RISC Zero zkVM seals a mathematical proof that the correct AI ran correctly</div>
                    <div class="feat-check"><div class="check-icon">✓</div>AletheiaVault enforces your personal rulebook on-chain — no trust required</div>
                    <div class="feat-check"><div class="check-icon">✓</div>ZK-SNARK receipt published to 0G blockchain — auditable by anyone, forever</div>
                </div>
            </div>
            <div class="feat-panel reveal reveal-d2">
                <div class="fp-header">
                    <div class="fp-dots">
                        <div class="fp-dot" style="background:#FF5F57"></div>
                        <div class="fp-dot" style="background:#FFBC2E"></div>
                        <div class="fp-dot" style="background:#28C840"></div>
                    </div>
                    <div class="fp-title">aletheia_vault.sol · proof_chain()</div>
                    <div style="font-size:.62rem;color:#2DD4BF;display:flex;align-items:center;gap:4px"><span style="width:5px;height:5px;background:#2DD4BF;border-radius:50%;display:inline-block"></span>LIVE</div>
                </div>
                <div class="fp-body">
                    <div class="triple-proof">
                        <div class="tp-step" style="padding-top:0">
                            <div class="tp-line"></div>
                            <div class="tp-num">1</div>
                            <div class="tp-content">
                                <div class="tp-name">Proof of Source</div>
                                <div class="tp-desc">ETH/USD FVG · X + on-chain · A+ grade<br>signal_hash: 0xa3f8...d9c1</div>
                            </div>
                            <span class="tp-status badge-done">VERIFIED ✓</span>
                        </div>
                        <div class="tp-step">
                            <div class="tp-line"></div>
                            <div class="tp-num">2</div>
                            <div class="tp-content">
                                <div class="tp-name">Proof of Inference</div>
                                <div class="tp-desc">RISC Zero zkVM · no drift · sealed<br>receipt: 0x7b2e...f4a0</div>
                            </div>
                            <span class="tp-status badge-done">VERIFIED ✓</span>
                        </div>
                        <div class="tp-step">
                            <div class="tp-num">3</div>
                            <div class="tp-content">
                                <div class="tp-name">Proof of Rulebook</div>
                                <div class="tp-desc">rulebook: 0x9f3c...a721 · ≤2% risk<br>AletheiaVault enforcing...</div>
                            </div>
                            <span class="tp-status badge-run">ENFORCING ◎</span>
                        </div>
                    </div>
                    <div style="margin-top:20px;padding:14px;background:linear-gradient(135deg,rgba(45,212,191,.05),rgba(31,75,255,.05));border:1px solid rgba(45,212,191,.2);border-radius:12px">
                        <div style="font-size:.65rem;font-weight:700;color:#2DD4BF;margin-bottom:6px">⬡ ZK-SNARK Receipt · 0G Network</div>
                        <div style="font-size:.58rem;color:rgba(250,250,248,.25);font-family:monospace;line-height:1.7">proof_hash: 0xa3f8d2e7c94b1f65a2d8e3c7b9f...<br>timestamp: 2026-04-11T13:42:08Z<br>status: immutable · publicly verifiable</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Dual Engine Feature Section -->
<section id="engines" class="feat-section" style="background:var(--color-deep)">
    <div class="wrap">
        <div class="feat-inner reverse">
            <div class="feat-panel reveal">
                <div class="fp-header">
                    <div class="fp-dots">
                        <div class="fp-dot" style="background:#FF5F57"></div>
                        <div class="fp-dot" style="background:#FFBC2E"></div>
                        <div class="fp-dot" style="background:#28C840"></div>
                    </div>
                    <div class="fp-title">AletheiaVault · Non-Custodial</div>
                </div>
                <div class="vault-panel">
                    <div class="vault-header">
                        <div class="vault-title">My Vault · 0x4F2a...C81D</div>
                        <div class="vault-status"><span style="width:5px;height:5px;background:#2DD4BF;border-radius:50%;display:inline-block"></span>ZK-Protected</div>
                    </div>
                    <div class="vault-balance">
                        <div class="vb-label">Total Portfolio Value</div>
                        <div class="vb-amount">$24,812</div>
                        <div class="vb-sub">↑ +14.2% this month</div>
                    </div>
                    <div class="vault-chains">
                        <div class="chain-row">
                            <div class="chain-info">
                                <div class="chain-badge" style="background:rgba(98,126,234,.15);color:#627eea">Ξ</div>
                                Ethereum
                            </div>
                            <div>
                                <div class="chain-amount">2.4 ETH</div>
                                <div class="chain-change up">+8.1%</div>
                            </div>
                        </div>
                        <div class="chain-row">
                            <div class="chain-info">
                                <div class="chain-badge" style="background:rgba(0,82,255,.12);color:#0052ff">B</div>
                                Base
                            </div>
                            <div>
                                <div class="chain-amount">$5,200</div>
                                <div class="chain-change up">+3.4%</div>
                            </div>
                        </div>
                        <div class="chain-row" style="border:1px solid rgba(31,75,255,.25)">
                            <div class="chain-info">
                                <div class="chain-badge" style="background:rgba(31,75,255,.15);color:#1F4BFF">0G</div>
                                0G + OANDA Forex
                            </div>
                            <div>
                                <div class="chain-amount">$8,100</div>
                                <div class="chain-change up" style="color:#1F4BFF">ZK anchored ⬡</div>
                            </div>
                        </div>
                    </div>
                    <button class="execute-btn">Execute ZK-Verified Trade →</button>
                </div>
            </div>
            <div class="reveal reveal-d2">
                <div class="feat-tag">⚡ Two Engines, One Brain</div>
                <h2 class="feat-title">Crypto <em>+</em> Forex.<br>Same proof.</h2>
                <p class="feat-body">The same AI intelligence and ZK verification that powers on-chain crypto trades now extends to the $7.5 trillion-a-day Forex market — the first protocol in the world to bridge both.</p>
                <div class="feat-checks">
                    <div class="feat-check"><div class="check-icon">✓</div>Engine A: Non-custodial AletheiaVault on Ethereum, Base, Arbitrum & 0G</div>
                    <div class="feat-check"><div class="check-icon">✓</div>Engine B: OANDA Forex execution with ZK receipts anchored to 0G blockchain</div>
                    <div class="feat-check"><div class="check-icon">✓</div>ForexAuditRegistry.sol — the world's first on-chain Forex ZK audit trail</div>
                    <div class="feat-check"><div class="check-icon">✓</div>Solana/Phantom integration for memecoin trading in Phase 10</div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Feature 3: Intelligence Chat -->
<section class="feat-section">
    <div class="wrap">
        <div class="feat-inner">
            <div class="reveal">
                <div class="feat-tag">🤖 Intelligence Layer</div>
                <h2 class="feat-title">Talk to your<br><em>trading infrastructure</em></h2>
                <p class="feat-body">Powered by Gemini 1.5 Pro. Ask about signals, create strategies, check your vault — all in plain English. Zero coding required. Every action backed by the Triple Proof Chain.</p>
                <div class="feat-checks">
                    <div class="feat-check"><div class="check-icon">✓</div>Natural language strategy creation — describe your rules, Aletheia compiles them</div>
                    <div class="feat-check"><div class="check-icon">✓</div>Live portfolio queries — "What are my active signals?" answered instantly</div>
                    <div class="feat-check"><div class="check-icon">✓</div>Function calling — intent maps directly to ZK execution pipeline</div>
                    <div class="feat-check"><div class="check-icon">✓</div>Advisory Mode approvals via Telegram — inline approve / reject buttons</div>
                </div>
            </div>
            <div class="chat-demo-panel reveal reveal-d2">
                <div class="cdp-header">
                    <svg width="18" height="18" viewBox="0 0 28 28" fill="none">
                        <polygon points="14,2 26,24 2,24" stroke="#1F4BFF" stroke-width="1.8" fill="none"/>
                        <circle cx="14" cy="18" r="1.8" fill="#1F4BFF"/>
                    </svg>
                    <span class="cdp-title">Aletheia Intelligence · Gemini 1.5 Pro</span>
                    <div class="cdp-status"><span style="width:5px;height:5px;background:#2DD4BF;border-radius:50%;display:inline-block"></span>Online</div>
                </div>
                <div class="cdp-messages" id="chat-messages">
                    <div class="msg user">
                        <div class="msg-avatar avatar-user">Y</div>
                        <div class="msg-bubble bubble-user">What are my active signals right now?</div>
                    </div>
                    <div class="msg">
                        <div class="msg-avatar avatar-ai">A</div>
                        <div class="msg-bubble bubble-ai">
                            Scanning Watcher AI... Found <strong>2 A+ signals</strong>:<br><br>
                            • <strong>ETH/USD</strong> — FVG @ $3,842 · Bullish block structure confirmed<br>
                            • <strong>SOL/USD</strong> — Liquidity sweep + sentiment surge on X<br><br>
                            Both have passed Proof of Source. Want me to prepare a ZK-verified trade?
                        </div>
                    </div>
                    <div class="msg user">
                        <div class="msg-avatar avatar-user">Y</div>
                        <div class="msg-bubble bubble-user">Create a strategy: buy ETH when FVG hits, max 2% risk</div>
                    </div>
                    <div class="msg" id="typing-msg">
                        <div class="msg-avatar avatar-ai">A</div>
                        <div class="msg-bubble bubble-ai" style="padding:10px 14px">
                            <div class="typing"><span></span><span></span><span></span></div>
                        </div>
                    </div>
                </div>
                <div class="cdp-input-row">
                    <input type="text" class="cdp-field" placeholder="Ask about signals, vaults, strategies..." id="chat-input" />
                    <button class="cdp-send" id="chat-send">→</button>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Feature 4: Advisory Mode (reversed) -->
<section class="feat-section" style="background:var(--color-deep)">
    <div class="wrap">
        <div class="feat-inner reverse">
            <div class="feat-panel reveal" style="max-width:400px">
                <div class="fp-header">
                    <div class="fp-dots">
                        <div class="fp-dot" style="background:#FF5F57"></div>
                        <div class="fp-dot" style="background:#FFBC2E"></div>
                        <div class="fp-dot" style="background:#28C840"></div>
                    </div>
                    <div class="fp-title">Advisory Mode · Telegram Alert</div>
                </div>
                <div class="fp-body">
                    <div style="display:flex;align-items:center;justify-content:space-between;padding:14px;background:var(--color-surface2);border:1px solid var(--color-border);border-radius:12px;margin-bottom:16px">
                        <div>
                            <div style="font-size:.82rem;font-weight:700;margin-bottom:2px">Advisory Mode</div>
                            <div style="font-size:.7rem;color:rgba(250,250,248,.45)">Human approval required</div>
                        </div>
                        <div style="width:44px;height:24px;background:#1F4BFF;border-radius:999px;position:relative;cursor:pointer;">
                            <div style="width:18px;height:18px;background:white;border-radius:50%;position:absolute;top:3px;right:3px;box-shadow:0 1px 4px rgba(0,0,0,.3)"></div>
                        </div>
                    </div>
                    <div style="background:#1E2A35;border-radius:16px;padding:16px;border:1px solid rgba(255,255,255,.08)">
                        <div style="display:flex;align-items:center;gap:8px;margin-bottom:12px;padding-bottom:12px;border-bottom:1px solid rgba(255,255,255,.08)">
                            <div style="width:32px;height:32px;border-radius:50%;background:rgba(31,75,255,.2);display:flex;align-items:center;justify-content:center;font-size:.9rem">⬡</div>
                            <div>
                                <div style="font-size:.78rem;font-weight:700">Aletheia Finance</div>
                                <div style="font-size:.65rem;color:rgba(255,255,255,.4)">bot · just now</div>
                            </div>
                        </div>
                        <div style="font-size:.78rem;line-height:1.6;color:rgba(255,255,255,.85);margin-bottom:14px">
                            🔔 <strong>Trade Ready for Approval</strong><br><br>
                            Asset: <strong>ETH/USD</strong><br>
                            Action: BUY · $840 (2% of vault)<br>
                            Signal Grade: <strong style="color:#1F4BFF">A+</strong><br>
                            ZK Proof: <strong style="color:#2DD4BF">✓ Verified</strong><br>
                            Slippage Bound: 0.3% max
                        </div>
                        <div style="display:flex;gap:8px">
                            <button style="flex:1;padding:10px;background:#2DD4BF;color:#000;border-radius:8px;font-size:.8rem;font-weight:700;border:none;cursor:pointer">✓ APPROVE</button>
                            <button style="flex:1;padding:10px;background:rgba(248,113,113,.15);color:#F87171;border-radius:8px;font-size:.8rem;font-weight:600;border:1px solid rgba(248,113,113,.2);cursor:pointer">✗ REJECT</button>
                        </div>
                    </div>
                </div>
            </div>
            <div class="reveal reveal-d2">
                <div class="feat-tag">🛡 Human in the Loop</div>
                <h2 class="feat-title">Trade with<br><em>confidence</em></h2>
                <p class="feat-body">When markets look dangerous, toggle Advisory Mode. Aletheia still does all the research and generates the ZK proof — but won't move a dollar until you click Approve on your phone.</p>
                <div class="feat-checks">
                    <div class="feat-check"><div class="check-icon">✓</div>Full automation or human-approval — one toggle, instant switch</div>
                    <div class="feat-check"><div class="check-icon">✓</div>Telegram push notifications with Approve / Reject inline buttons</div>
                    <div class="feat-check"><div class="check-icon">✓</div>ZK proof is already generated and ready — zero delay when you approve</div>
                    <div class="feat-check"><div class="check-icon">✓</div>Black Swan protection — never let emotion override a volatile market</div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Chains Section -->
<section class="chains-section" id="chains">
    <div class="wrap">
        <div class="section-eyebrow reveal" style="justify-content:center;display:inline-flex"><span style="width:0"></span>Multichain</div>
        <h2 class="chains-title reveal">Transact across<br><em>every chain</em></h2>
        <p class="chains-sub reveal">Engine A covers EVM. Engine B covers Forex. Solana coming Phase 10.</p>
        <div class="chains-grid reveal">
            <div class="chain-pill gold">
                <span class="cp-icon">Ξ</span> Ethereum
            </div>
            <div class="chain-pill gold">
                <span class="cp-icon">🔵</span> Base
            </div>
            <div class="chain-pill gold">
                <span class="cp-icon">🔵</span> Arbitrum
            </div>
            <div class="chain-pill gold">
                <span class="cp-icon">⚪</span> 0G Network
            </div>
            <div class="chain-pill">
                <span class="cp-icon">🟣</span> Polygon <span style="font-size:.65rem;color:rgba(250,250,248,.45);font-weight:400">· soon</span>
            </div>
            <div class="chain-pill">
                <span class="cp-icon">🟣</span> Solana <span style="font-size:.65rem;color:rgba(250,250,248,.45);font-weight:400">· Phase 10</span>
            </div>
            <div class="chain-pill">
                <span class="cp-icon">💱</span> OANDA Forex
            </div>
            <div class="chain-pill">
                <span class="cp-icon">📊</span> MetaTrader 5
            </div>
        </div>
    </div>
</section>

<!-- Tech Architecture -->
<section class="tech-section" id="tech">
    <div class="wrap">
        <div class="tech-inner">
            <div class="reveal">
                <div class="section-eyebrow">Architecture</div>
                <h2 class="section-title" style="margin-bottom:8px">The <em>stack</em><br>explained</h2>
                <p class="section-body" style="margin-bottom:32px">Five languages. One pipeline. Polyglot infrastructure purpose-built for low-latency, ZK-verified execution.</p>
                <div class="tech-list">
                    <div class="tl-item">
                        <div class="tl-icon">👁</div>
                        <div>
                            <div class="tl-title">Watcher AI — Python</div>
                            <div class="tl-desc">Monitors FVGs, Block Structures, Liquidity Sweeps across X, Telegram, on-chain. Strict A+/A grading. Grade B or lower → discarded instantly.</div>
                        </div>
                    </div>
                    <div class="tl-item">
                        <div class="tl-icon">⚡</div>
                        <div>
                            <div class="tl-title">Orchestrator — Golang</div>
                            <div class="tl-desc">Lightning-fast execution commander. AES-256 encrypted local keystore. Bundles trade params + ZK receipts into ECDSA-signed payloads.</div>
                        </div>
                    </div>
                    <div class="tl-item">
                        <div class="tl-icon">⬡</div>
                        <div>
                            <div class="tl-title">ZK Prover — Rust + RISC Zero</div>
                            <div class="tl-desc">Generates ZK-SNARK receipts inside the RISC Zero zkVM. The receipt is what the AletheiaVault checks before authorising any capital movement.</div>
                        </div>
                    </div>
                    <div class="tl-item">
                        <div class="tl-icon">🔒</div>
                        <div>
                            <div class="tl-title">AletheiaVault — Solidity</div>
                            <div class="tl-desc">Non-custodial smart contract you own and deploy. Verifies ZK proof on-chain, integrates Uniswap V3 + GMX V2, stores receipts on 0G forever.</div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="arch-visual reveal reveal-d2">
                <div class="arch-header">
                    <span style="font-size:.75rem">⬡</span>
                    <span class="arch-title">aletheia_stack · execution_pipeline</span>
                </div>
                <div class="arch-body">
                    <div class="layer-node">
                        <div class="ln-icon" style="background:rgba(45,212,191,.08);border:1px solid rgba(45,212,191,.15)">🌐</div>
                        <div class="ln-content">
                            <div class="ln-name">Market Data Sources</div>
                            <div class="ln-tech">X/Twitter · Telegram · on-chain price feeds</div>
                        </div>
                        <div class="ln-arrow">→</div>
                    </div>
                    <div class="arch-arrow">↓</div>
                    <div class="layer-node">
                        <div class="ln-icon" style="background:rgba(31,75,255,.08);border:1px solid rgba(31,75,255,.15)">👁</div>
                        <div class="ln-content">
                            <div class="ln-name">Watcher AI Engine</div>
                            <div class="ln-tech">Python · ICT/SMC · A+/A grading</div>
                        </div>
                    </div>
                    <div class="arch-arrow">↓</div>
                    <div class="layer-node" style="border-color:rgba(31,75,255,.25)">
                        <div class="ln-icon" style="background:rgba(31,75,255,.1);border:1px solid rgba(31,75,255,.25)">⬡</div>
                        <div class="ln-content">
                            <div class="ln-name">ZK Prover Node</div>
                            <div class="ln-tech">Rust · RISC Zero zkVM · ZK-SNARK receipt</div>
                        </div>
                    </div>
                    <div class="arch-arrow">↓</div>
                    <div class="layer-node">
                        <div class="ln-icon" style="background:rgba(139,92,246,.08);border:1px solid rgba(139,92,246,.15)">⚡</div>
                        <div class="ln-content">
                            <div class="ln-name">Go Orchestrator</div>
                            <div class="ln-tech">Golang · AES-256 keystore · ECDSA signing</div>
                        </div>
                    </div>
                    <div class="arch-arrow">↓ ↘</div>
                    <div style="display:grid;grid-template-columns:1fr 1fr;gap:6px">
                        <div class="layer-node" style="border-color:rgba(45,212,191,.2)">
                            <div class="ln-icon" style="background:rgba(45,212,191,.08);border:1px solid rgba(45,212,191,.15);width:28px;height:28px;font-size:.75rem">⛓</div>
                            <div class="ln-content">
                                <div class="ln-name" style="font-size:.72rem">AletheiaVault</div>
                                <div class="ln-tech" style="font-size:.58rem">Solidity · EVM</div>
                            </div>
                        </div>
                        <div class="layer-node" style="border-color:rgba(31,75,255,.2)">
                            <div class="ln-icon" style="background:rgba(31,75,255,.08);border:1px solid rgba(31,75,255,.15);width:28px;height:28px;font-size:.75rem">💱</div>
                            <div class="ln-content">
                                <div class="ln-name" style="font-size:.72rem">OANDA Broker</div>
                                <div class="ln-tech" style="font-size:.58rem">REST API · Forex</div>
                            </div>
                        </div>
                    </div>
                    <div class="arch-arrow">↓</div>
                    <div class="layer-node" style="background:rgba(31,75,255,.04);border-color:rgba(31,75,255,.25)">
                        <div class="ln-icon" style="background:rgba(31,75,255,.1);border:1px solid rgba(31,75,255,.3)">📜</div>
                        <div class="ln-content">
                            <div class="ln-name">0G Blockchain</div>
                            <div class="ln-tech">ZK receipts · immutable · public · forever</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- FAQ Section -->
<section class="faq-section" id="faq">
    <div class="wrap">
        <div class="faq-inner">
            <div class="faq-intro reveal">
                <div class="section-eyebrow">FAQ</div>
                <h2 class="section-title" style="font-size:clamp(1.8rem,3.5vw,2.6rem)">Frequently<br>asked<br>questions</h2>
                <p>Got more questions? Reach out in our community — or <a href="https://github.com/MaxCybOps/Aletheia" target="_blank">read the code</a> directly.</p>
            </div>
            <div class="faq-list reveal reveal-d2">
                <div class="faq-item open">
                    <button class="faq-q" onclick="toggleFaq(this)">
                        What is Aletheia and how is it different?
                        <div class="faq-icon">+</div>
                    </button>
                    <div class="faq-a">Aletheia is not a trading bot — it's a Verifiable AI Trading Infrastructure. The core difference: every other platform asks you to blindly trust their AI. Aletheia forces the AI to mathematically prove (via ZK-SNARK cryptography) that it followed your exact strategy before executing. No other platform has built this.</div>
                </div>
                <div class="faq-item">
                    <button class="faq-q" onclick="toggleFaq(this)">
                        Is Aletheia custodial? Does it hold my funds?
                        <div class="faq-icon">+</div>
                    </button>
                    <div class="faq-a">Never. Aletheia is 100% non-custodial. Every user deploys their own personal AletheiaVault smart contract on-chain — owned exclusively by them. Aletheia's Orchestrator sends signed proofs to your vault, but it never holds or controls your funds directly.</div>
                </div>
                <div class="faq-item">
                    <button class="faq-q" onclick="toggleFaq(this)">
                        What blockchains does Aletheia support?
                        <div class="faq-icon">+</div>
                    </button>
                    <div class="faq-a">Currently: Ethereum, Base, Arbitrum, and 0G Testnet for on-chain crypto trading (Engine A). OANDA Forex via Engine B, with ZK receipts anchored to 0G. Solana and Phantom wallet support are in active development for Phase 10, and Polygon can be added easily as it's EVM-compatible.</div>
                </div>
                <div class="faq-item">
                    <button class="faq-q" onclick="toggleFaq(this)">
                        What is the Triple Proof Chain?
                        <div class="faq-icon">+</div>
                    </button>
                    <div class="faq-a">Before any trade executes, it must pass three cryptographic verification layers: (1) Proof of Source — the market signal is real and multi-source verified; (2) Proof of Inference — the correct AI ran correctly with no hallucination; (3) Proof of Rulebook — your personal strategy was followed exactly. Any failure instantly aborts execution.</div>
                </div>
                <div class="faq-item">
                    <button class="faq-q" onclick="toggleFaq(this)">
                        What is Advisory Mode?
                        <div class="faq-icon">+</div>
                    </button>
                    <div class="faq-a">Advisory Mode pauses automated execution and routes trade approvals to your phone via Telegram. The AI still does all the analysis and generates the ZK proof — but won't move a dollar until you tap Approve. Useful during volatile markets or for newer traders who want human oversight.</div>
                </div>
                <div class="faq-item">
                    <button class="faq-q" onclick="toggleFaq(this)">
                        Does Aletheia trade Forex? How?
                        <div class="faq-icon">+</div>
                    </button>
                    <div class="faq-a">Yes — this is unique in the world. Engine B connects to OANDA's broker API to execute Forex trades (EUR/USD, GBP/USD, BTC/USD, etc.). Simultaneously, the Zero-Knowledge receipt for each Forex trade is published to the 0G blockchain. The ForexAuditRegistry.sol smart contract creates an immutable, public audit trail for every off-chain Forex trade — Web3 transparency for Web2 markets.</div>
                </div>
                <div class="faq-item">
                    <button class="faq-q" onclick="toggleFaq(this)">
                        When is the token launching?
                        <div class="faq-icon">+</div>
                    </button>
                    <div class="faq-a">Aletheia does not have a public token yet. This is a deliberate choice — we're building real infrastructure with real users before any token launch. When and if a token is released, it will be backed by a working product with verifiable on-chain proof of every trade ever made.</div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Community Section -->
<section class="community-section">
    <div class="wrap">
        <div class="section-eyebrow reveal" style="justify-content:center;display:inline-flex"><span style="width:0"></span>Community</div>
        <h2 class="section-title reveal">Join the<br><em>proving grounds</em></h2>
        <p class="reveal">Built from Nigeria 🇳🇬. Growing for the world. Come build with us.</p>
        <div class="community-cards">
            <a href="https://t.me/" class="comm-card reveal reveal-d1">
                <div class="comm-icon">✈️</div>
                <div class="comm-name">Telegram</div>
                <div class="comm-count">Community</div>
            </a>
            <a href="https://x.com/" class="comm-card reveal reveal-d2">
                <div class="comm-icon">𝕏</div>
                <div class="comm-name">Twitter / X</div>
                <div class="comm-count">Follow updates</div>
            </a>
            <a href="https://github.com/MaxCybOps/Aletheia" target="_blank" class="comm-card reveal reveal-d3">
                <div class="comm-icon">⌥</div>
                <div class="comm-name">GitHub</div>
                <div class="comm-count">Open source</div>
            </a>
            <a href="https://discord.gg/" class="comm-card reveal reveal-d4">
                <div class="comm-icon">💬</div>
                <div class="comm-name">Discord</div>
                <div class="comm-count">Dev community</div>
            </a>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section id="waitlist" class="cta-section">
    <div class="cta-orb"></div>
    <div class="wrap">
        <div class="cta-inner">
            <div class="hero-badge reveal" style="display:inline-flex;justify-content:center;margin-bottom:24px"><span class="badge-dot"></span>Waitlist Now Open</div>
            <h2 class="reveal">Stop trusting.<br>Start <em>proving</em>.</h2>
            <p class="reveal">The infrastructure that gives every trader something no platform has — cryptographic proof for every decision their AI makes.</p>
            <form class="cta-form reveal" id="waitlist-form">
                <input type="email" class="cta-input" placeholder="your@email.com" required />
                <button type="submit" class="btn-primary" style="white-space:nowrap">Join Waitlist →</button>
            </form>
            <p class="cta-note reveal"><span id="success-msg" style="display:none;color:#2DD4BF">✓ You're on the list! Redirecting...</span>No spam. Unsubscribe anytime. <a href="https://github.com/MaxCybOps/Aletheia" target="_blank">View source code →</a></p>
            <div style="display:flex;align-items:center;justify-content:center;gap:8px;flex-wrap:wrap;margin-top:48px" class="reveal">
                <div style="padding:6px 14px;border-radius:999px;background:rgba(45,212,191,.08);border:1px solid rgba(45,212,191,.2);font-size:.72rem;color:#2DD4BF;font-weight:600">✓ Phase 1-6 Complete</div>
                <div style="padding:6px 14px;border-radius:999px;background:rgba(31,75,255,.08);border:1px solid rgba(31,75,255,.25);font-size:.72rem;color:#1F4BFF;font-weight:600">⚡ Phase 7 Live · 0G Testnet</div>
                <div style="padding:6px 14px;border-radius:999px;background:rgba(45,212,191,.08);border:1px solid rgba(45,212,191,.2);font-size:.72rem;color:#2DD4BF;font-weight:600">✓ Phase 8 + 9 Complete</div>
                <div style="padding:6px 14px;border-radius:999px;background:rgba(31,75,255,.08);border:1px solid rgba(31,75,255,.25);font-size:.72rem;color:#1F4BFF;font-weight:600">🔨 Phase 10 · Aletheia as a Platform</div>
            </div>
        </div>
    </div>
</section>

<!-- Footer -->
<footer>
    <div class="wrap">
        <div class="footer-inner">
            <div class="footer-brand">
                <div class="footer-brand-logo">
                    <svg width="22" height="22" viewBox="0 0 28 28" fill="none">
                        <polygon points="14,2 26,24 2,24" stroke="#1F4BFF" stroke-width="1.8" fill="none"/>
                        <circle cx="14" cy="18" r="1.8" fill="#1F4BFF"/>
                    </svg>
                    Aletheia<span style="color:#1F4BFF">.</span>
                </div>
                <p>The world's first Verifiable AI Trading Infrastructure Layer. Built from Nigeria 🇳🇬 for the world.<br><br><em style="font-size:.78rem;color:rgba(250,250,248,.25)">Aletheia (ἀλήθεια) — Greek for truth.</em></p>
            </div>
            <div class="footer-col">
                <h4>Protocol</h4>
                <ul>
                    <li><a href="#proof">Triple Proof Chain</a></li>
                    <li><a href="#engines">Dual Engine</a></li>
                    <li><a href="#tech">Architecture</a></li>
                    <li><a href="#faq">FAQ</a></li>
                </ul>
            </div>
            <div class="footer-col">
                <h4>Technical</h4>
                <ul>
                    <li><a href="https://github.com/MaxCybOps/Aletheia" target="_blank">GitHub</a></li>
                    <li><a href="#">Smart Contracts</a></li>
                    <li><a href="#">ZK Prover Docs</a></li>
                    <li><a href="#">API Reference</a></li>
                </ul>
            </div>
            <div class="footer-col">
                <h4>Community</h4>
                <ul>
                    <li><a href="https://alethia.desensational.com.ng/public/" target="_blank">Waitlist ↗</a></li>
                    <li><a href="#">Telegram</a></li>
                    <li><a href="#">Twitter / X</a></li>
                    <li><a href="#">Discord</a></li>
                </ul>
            </div>
        </div>
        <div class="footer-bottom">
            <p>© 2026 Aletheia Finance · Built by <a href="https://github.com/MaxCybOps" target="_blank">MaxCybOps</a></p>
            <span class="footer-flag">🇳🇬 Lagos, Nigeria → World</span>
        </div>
    </div>
</footer>

<script>
/* ── NAV SCROLL ── */
const nav=document.getElementById('nav');
window.addEventListener('scroll',()=>nav.classList.toggle('scrolled',window.scrollY>40));

/* ── SCROLL REVEAL ── */
const observer=new IntersectionObserver(entries=>{
  entries.forEach(e=>{if(e.isIntersecting)e.target.classList.add('in')});
},{threshold:.12});
document.querySelectorAll('.reveal').forEach(el=>observer.observe(el));

/* ── FAQ TOGGLE ── */
function toggleFaq(btn){
  const item=btn.parentElement;
  const wasOpen=item.classList.contains('open');
  document.querySelectorAll('.faq-item.open').forEach(i=>i.classList.remove('open'));
  if(!wasOpen)item.classList.add('open');
}

/* ── HERO PROOF ANIMATION ── */
let proofDone=false;
setTimeout(()=>{
  const step3=document.getElementById('hero-step-3');
  const num3=document.getElementById('hero-step-3-num');
  const badge3=document.getElementById('hero-step-3-badge');
  const hashEl=document.getElementById('zk-hash-text');
  if(!step3)return;
  step3.classList.remove('active');step3.classList.add('verified');
  num3.textContent='✓';num3.className='pv-num done';
  badge3.textContent='VERIFIED ✓';badge3.className='pv-badge badge-done';
  const zk=document.querySelector('.zk-receipt');
  if(zk){zk.style.borderColor='rgba(45,212,191,.3)';zk.style.background='linear-gradient(135deg,rgba(45,212,191,.06),rgba(31,75,255,.04))'}
  if(hashEl)hashEl.textContent='0xa3f8d2e7c94b1f65a2d8e3c7b9f4a1e6d2c8b5f7 · 0G Network ✓';
},3000);

/* ── CHAT INTERACTION ── */
const chatInput=document.getElementById('chat-input');
const chatSend=document.getElementById('chat-send');
const chatMessages=document.getElementById('chat-messages');
const typingMsg=document.getElementById('typing-msg');

setTimeout(()=>{
  if(typingMsg){
    typingMsg.querySelector('.msg-bubble').innerHTML=`
      <strong>Strategy compiled ✓</strong><br><br>
      Name: "ETH FVG Buyer"<br>
      Entry: FVG detected · A+ grade only<br>
      Risk: ≤2% per trade<br>
      Stop Loss: -1.5% from entry<br><br>
      Strategy saved to your Rulebook and locked on 0G. The ZK Prover will enforce it on every trade. <span style="color:#2DD4BF">Ready to activate? ✓</span>
    `;
  }
},2500);

function sendChat(){
  const val=chatInput.value.trim();
  if(!val)return;
  const userMsg=document.createElement('div');
  userMsg.className='msg user';
  userMsg.innerHTML=`<div class="msg-avatar avatar-user">Y</div><div class="msg-bubble bubble-user">${val}</div>`;
  chatMessages.appendChild(userMsg);
  chatInput.value='';
  const typing=document.createElement('div');
  typing.className='msg';
  typing.innerHTML=`<div class="msg-avatar avatar-ai">A</div><div class="msg-bubble bubble-ai"><div class="typing"><span></span><span></span><span></span></div></div>`;
  chatMessages.appendChild(typing);
  chatMessages.scrollTop=chatMessages.scrollHeight;
  setTimeout(()=>{
    typing.querySelector('.msg-bubble').innerHTML=`I'm processing that request through the Watcher AI and Triple Proof Chain. Your query: "<em>${val}</em>" — I'll have a ZK-verified response ready shortly. <span style="color:#2DD4BF">Proof chain initiated ⬡</span>`;
    chatMessages.scrollTop=chatMessages.scrollHeight;
  },1400);
}

chatSend.addEventListener('click',sendChat);
chatInput.addEventListener('keydown',e=>{if(e.key==='Enter')sendChat()});

/* ── WAITLIST FORM ── */
document.getElementById('waitlist-form').addEventListener('submit',async(e)=>{
  e.preventDefault();
  const btn=e.target.querySelector('button[type=submit]');
  const succ=document.getElementById('success-msg');
  btn.textContent='Joining...';btn.disabled=true;
  await new Promise(r=>setTimeout(r,1000));
  btn.textContent='✓ You\'re in!';
  btn.style.background='linear-gradient(135deg,#2DD4BF,#059669)';
  btn.style.color='white';
  if(succ)succ.style.display='inline';
  setTimeout(()=>window.open('https://alethia.desensational.com.ng/public/','_blank'),800);
});

/* ── HAMBURGER ── */
document.getElementById('hamburger').addEventListener('click',()=>{
  const links=document.querySelector('.nav-links');
  if(!links)return;
  if(links.style.display==='flex'){
    links.style.display='none';
  }else{
    Object.assign(links.style,{display:'flex',flexDirection:'column',position:'absolute',top:'64px',left:'0',right:'0',background:'rgba(7,7,15,.97)',padding:'20px 24px',gap:'16px',backdropFilter:'blur(20px)',borderBottom:'1px solid rgba(255,255,255,.07)'});
  }
});
</script>

</body>
</html>
