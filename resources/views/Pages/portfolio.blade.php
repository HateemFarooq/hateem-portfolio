<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hateem Farooq – Laravel Developer & AI Automation Specialist</title>

    <!-- Tailwind CDN -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Font -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: { sans: ['Inter', 'system-ui', 'sans-serif'] },
                    colors: {
                        accent: '#facc15',
                        dark: { 900: '#050505', 800: '#111111', 700: '#18181b', 600: '#262626' }
                    }
                }
            }
        }
    </script>

    <style>
        * {
    box-sizing: border-box;
}

/* MAIN BACKGROUND – smoother & richer, like a landing page */
body {
    scroll-behavior: smooth;
    font-family: 'Inter', system-ui, sans-serif;
    color: #fafafa;
    min-height: 100vh;
    position: relative;
    overflow-x: hidden;
    background:
        radial-gradient(circle at 50% -28%, rgba(250, 204, 21, 0.38), transparent 55%),
        radial-gradient(circle at 100% 110%, rgba(250, 204, 21, 0.16), transparent 55%),
        linear-gradient(180deg, #020617 0%, #020202 100%);
}

/* subtle grid overlay */
body::after {
    content: "";
    position: fixed;
    inset: 0;
    pointer-events: none;
    background-image:
        linear-gradient(rgba(148,163,184,0.05) 1px, transparent 1px),
        linear-gradient(90deg, rgba(148,163,184,0.05) 1px, transparent 1px);
    background-size: 70px 70px;
    mix-blend-mode: soft-light;
    opacity: 0.7;
    z-index: -1;
}

/* soft fade under hero so it blends into stats */
#home::after {
    content: "";
    position: absolute;
    bottom: -220px;
    left: 0;
    right: 0;
    height: 420px;
    background: linear-gradient(to bottom, transparent, #020617 65%);
    pointer-events: none;
}

/* HERO HEADING GLOW – more controlled, professional */
.hero-glow {
    background: linear-gradient(90deg, #facc15, #fbbf24, #fde047);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    text-shadow:
        0 0 16px rgba(250,204,21,0.75),
        0 0 34px rgba(250,204,21,0.55),
        0 0 70px rgba(250,204,21,0.45);
}

/* STATUS BADGE */
.status-badge {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 8px 22px;
    border-radius: 9999px;
    background: radial-gradient(circle at 0% 0%, rgba(250,204,21,0.22), rgba(15,15,15,0.96));
    border: 1px solid rgba(250, 204, 21, 0.7);
    box-shadow:
        0 0 18px rgba(250,204,21,0.45),
        0 22px 45px rgba(0,0,0,0.85);
    font-size: 13px;
    font-weight: 500;
}

.status-badge .dot {
    width: 9px;
    height: 9px;
    border-radius: 999px;
    background: #4ade80;
    box-shadow: 0 0 16px #4ade80;
    animation: pulse 2s infinite;
}

@keyframes pulse {
    0%, 100% { opacity: 1; transform: scale(1); }
    50% { opacity: 0.6; transform: scale(0.85); }
}

/* BUTTONS */
.btn-primary {
    background: radial-gradient(circle at 20% 0%, #fef08a, #facc15);
    color: #020617;
    font-weight: 600;
    transition: all 0.25s ease;
    box-shadow:
        0 15px 40px rgba(250,204,21,0.4),
        0 0 0 1px rgba(0,0,0,0.85);
}

.btn-primary:hover {
    transform: translateY(-3px) scale(1.02);
    box-shadow:
        0 22px 55px rgba(250,204,21,0.55),
        0 0 0 1px rgba(0,0,0,0.9);
}

.btn-outline {
    border: 1px solid rgba(148,163,184,0.55);
    color: #e5e7eb;
    background: rgba(15,23,42,0.7);
    backdrop-filter: blur(16px);
    transition: all 0.25s ease;
}

.btn-outline:hover {
    border-color: #facc15;
    background: radial-gradient(circle at 10% 0%, rgba(250,204,21,0.25), rgba(15,23,42,0.98));
    color: #fefce8;
    box-shadow: 0 18px 40px rgba(250,204,21,0.3);
}

/* CARDS – global */
.card-dark {
    background: rgba(15,23,42,0.96);
    backdrop-filter: blur(18px);
    border-radius: 28px;
    border: 1px solid rgba(30,64,175,0.55);
    transition: all 0.28s ease;
}

.card-dark:hover {
    border-color: rgba(250,204,21,0.7);
    box-shadow:
        0 22px 70px rgba(0,0,0,0.95),
        0 0 40px rgba(250,204,21,0.18);
    transform: translateY(-4px);
}

/* About section background panel (to avoid flat brown) */
#about {
    background: radial-gradient(circle at 0% 0%, rgba(250,204,21,0.08), transparent 55%);
}

/* Stats bar styling to look more premium */
.stats-bar {
    background: radial-gradient(circle at 50% 0%, rgba(250,204,21,0.12), rgba(0,0,0,0.98));
}

/* CHIP / TECH BADGE */
.tech-badge {
    background: radial-gradient(circle at 30% 0%, rgba(250,204,21,0.38), rgba(15,23,42,0.98));
    color: #fef9c3;
    border-radius: 9999px;
    border: 1px solid rgba(250,204,21,0.45);
    box-shadow:
        0 0 0 1px rgba(15,23,42,1),
        0 12px 30px rgba(0,0,0,0.85);
    font-size: 12px;
    font-weight: 500;
}

/* Text helpers */
.text-muted { color: #9ca3af; }
.section-title { color: #f9fafb; }

/* SCROLL ANIMATIONS */
[data-animate] {
    opacity: 0;
    transform: translateY(30px);
    transition: opacity 0.6s ease-out, transform 0.6s ease-out;
}
[data-animate].show {
    opacity: 1;
    transform: translateY(0);
}
[data-animate-stagger] {
    opacity: 0;
    transform: translateY(20px);
    transition: opacity 0.5s ease-out, transform 0.5s ease-out;
}
[data-animate-stagger].show {
    opacity: 1;
    transform: translateY(0);
}

.fade-in { opacity: 0; animation: fadeIn 0.9s ease-out forwards; }
.fade-in.delay-1 { animation-delay: 0.15s; }
.fade-in.delay-2 { animation-delay: 0.3s; }
.fade-in.delay-3 { animation-delay: 0.45s; }
.fade-in.delay-4 { animation-delay: 0.6s; }
.fade-in.delay-5 { animation-delay: 0.75s; }
@keyframes fadeIn {
    to { opacity: 1; transform: translateY(0); }
}

/* BOTTOM NAV DOCK – more glassy + cleaner focus ring */
.nav-dock {
    background: radial-gradient(circle at 50% 0%, rgba(250,204,21,0.15), rgba(15,23,42,0.98));
    backdrop-filter: blur(22px);
    border-radius: 999px;
    border: 1px solid rgba(148,163,184,0.4);
    padding: 6px 10px;
    display: flex;
    align-items: center;
    gap: 4px;
}

.nav-dock a {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 4px;
    padding: 10px 16px;
    border-radius: 18px;
    color: #9ca3af;
    font-size: 11px;
    font-weight: 500;
    text-decoration: none;
    transition: all 0.16s;
}

.nav-dock a:hover {
    color: #f9fafb;
    background: rgba(15,23,42,0.75);
}

.nav-dock a.active {
    background: #facc15;
    color: #020617;
    font-weight: 700;
    box-shadow:
        0 14px 40px rgba(250,204,21,0.7),
        0 0 0 1px rgba(0,0,0,0.86);
}
    </style>
</head>
<body class="antialiased overflow-x-hidden min-h-screen">

<!-- ================= HERO ================= -->
<section id="home" class="relative min-h-screen flex flex-col justify-center items-center text-center px-6 pt-20 pb-28">
    <div class="status-badge mb-8 fade-in">
        <span class="dot"></span>
        Laravel Developer &amp; AI Automation Specialist
    </div>

    <h1 class="text-[40px] sm:text-6xl md:text-7xl lg:text-8xl xl:text-[88px] font-extrabold tracking-tight leading-tight mb-7">
        <span class="block text-[#f9fafb] fade-in delay-1">Transforming Ideas</span>
        <span class="block text-[#f9fafb] fade-in delay-2">Into</span>
        <span class="block text-[#f9fafb] fade-in delay-3">Intelligent Systems</span>
        <span class="block hero-glow fade-in delay-4">That Drive Results</span>
    </h1>

    <p class="text-base md:text-lg text-muted max-w-2xl mx-auto mb-10 fade-in delay-5">
        Specializing in Laravel development, AI-powered applications, and backend architecture — I build smart, scalable solutions that streamline operations and drive business growth.
    </p>

    <div class="flex flex-wrap justify-center gap-4 fade-in delay-5">
        <a href="#portfolio" class="btn-outline px-8 py-3.5 rounded-2xl font-semibold">
            Explore Portfolio
        </a>
        <a href="https://wa.me/923143400227" target="_blank" class="btn-outline px-8 py-3.5 rounded-2xl font-semibold">
            Message on WhatsApp
        </a>
        <a href="#" class="btn-outline px-8 py-3.5 rounded-2xl font-semibold">
            View Full Portfolio
        </a>
    </div>
</section>



<!-- ================= TECHNOLOGY ARSENAL ================= -->
<section id="technology-arsenal" class="relative py-28 px-6 overflow-hidden" data-animate>
    <!-- golden glow backing -->
    <div class="pointer-events-none absolute inset-0"
         style="
            background:
                radial-gradient(circle at 50% -10%, rgba(250, 204, 21, 0.5), transparent 60%),
                radial-gradient(circle at 90% 90%, rgba(250, 204, 21, 0.22), transparent 55%);
            opacity: 0.9;
         ">
    </div>
    <!-- dark veil for legibility -->
    <div class="absolute inset-0 bg-gradient-to-b from-black/70 via-black/80 to-black/95"></div>

    <div class="relative max-w-6xl mx-auto text-center">
        <!-- label -->
        <div class="inline-flex items-center px-5 py-1.5 mx-auto rounded-full border border-yellow-400/40 bg-yellow-400/10 mb-5 shadow-[0_0_26px_rgba(250,204,21,0.8)]">
            <span class="text-[11px] font-semibold tracking-[0.2em] text-yellow-300 uppercase">
                Technology Arsenal
            </span>
        </div>

        <!-- heading -->
        <h2 class="text-3xl sm:text-4xl md:text-5xl font-extrabold mb-4 leading-tight"
            style="
        color:#facc15;
        text-shadow:
            0 0 20px rgba(250, 204, 21, 0.8),
            0 0 42px rgba(250, 204, 21, 0.6);
    ">
            Powered By World‑Class<br class="hidden sm:block"> Technologies
        </h2>

        <p class="text-sm sm:text-base text-[#fef9c3]/85 max-w-2xl mb-14 mx-auto">
            Building cutting‑edge solutions with industry‑leading tools and platforms trusted by top companies worldwide.
        </p>

        <!-- cards -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 lg:gap-9">
            <!-- AI & Backend -->
            <div class="relative rounded-[32px] px-7 py-8 card-dark"
                 style="background:radial-gradient(circle at 10% 0%,rgba(250,204,21,0.14),transparent 55%),rgba(15,15,15,0.97);
                        box-shadow:0 26px 60px rgba(0,0,0,0.95),0 0 0 1px rgba(250,204,21,0.12);"
                 data-animate-stagger>
                <div class="flex items-center gap-3 mb-4">
                    <span class="inline-flex items-center justify-center w-9 h-9 rounded-2xl bg-yellow-400/10 text-yellow-300">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24"
                             stroke="currentColor" stroke-width="1.7">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  d="M4 5h16a1 1 0 0 1 1 1v9a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1V6a1 1 0 0 1 1-1z"/>
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  d="M9 18h6m-3-2v2"/>
                        </svg>
                    </span>
                    <div>
                        <h3 class="text-[17px] sm:text-lg font-semibold text-[#fefce8]">AI &amp; Backend</h3>
                        <div class="mt-1 h-[2px] w-10 bg-gradient-to-r from-yellow-400 to-yellow-200 rounded-full"></div>
                    </div>
                </div>

                <div class="flex flex-wrap gap-2.5 mt-5">
                    @foreach(['Python','Django','FastAPI','LangChain','OpenAI','Anthropic','Node.js','Express','Laravel'] as $tech)
                        <span class="tech-badge px-3 py-1">{{ $tech }}</span>
                    @endforeach
                </div>
            </div>

            <!-- Databases & Cloud -->
            <div class="relative rounded-[32px] px-7 py-8 card-dark"
                 style="background:radial-gradient(circle at 10% 0%,rgba(250,204,21,0.14),transparent 55%),rgba(15,15,15,0.97);
                        box-shadow:0 26px 60px rgba(0,0,0,0.95),0 0 0 1px rgba(250,204,21,0.12);"
                 data-animate-stagger>
                <div class="flex items-center gap-3 mb-4">
                    <span class="inline-flex items-center justify-center w-9 h-9 rounded-2xl bg-yellow-400/10 text-yellow-300">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24"
                             stroke="currentColor" stroke-width="1.7">
                            <ellipse cx="12" cy="5" rx="7" ry="3"/>
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  d="M5 5v14c0 1.66 3.134 3 7 3s7-1.34 7-3V5M5 12c0 1.66 3.134 3 7 3s7-1.34 7-3"/>
                        </svg>
                    </span>
                    <div>
                        <h3 class="text-[17px] sm:text-lg font-semibold text-[#fefce8]">Databases &amp; Cloud</h3>
                        <div class="mt-1 h-[2px] w-10 bg-gradient-to-r from-yellow-400 to-yellow-200 rounded-full"></div>
                    </div>
                </div>

                <div class="flex flex-wrap gap-2.5 mt-5">
                    @foreach(['PostgreSQL','MongoDB','Redis','Pinecone','FAISS','Docker','Kubernetes','GCP','AWS','SQLLite','MySql'] as $tech)
                        <span class="tech-badge px-3 py-1">{{ $tech }}</span>
                    @endforeach
                </div>
            </div>

            <!-- Frontend & UI -->
            <div class="relative rounded-[32px] px-7 py-8 card-dark"
                 style="background:radial-gradient(circle at 10% 0%,rgba(250,204,21,0.14),transparent 55%),rgba(15,15,15,0.97);
                        box-shadow:0 26px 60px rgba(0,0,0,0.95),0 0 0 1px rgba(250,204,21,0.12);"
                 data-animate-stagger>
                <div class="flex items-center gap-3 mb-4">
                    <span class="inline-flex items-center justify-center w-9 h-9 rounded-2xl bg-yellow-400/10 text-yellow-300">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24"
                             stroke="currentColor" stroke-width="1.7">
                            <rect x="3" y="4" width="18" height="6" rx="1"/>
                            <rect x="3" y="12" width="8" height="8" rx="1"/>
                            <rect x="13" y="12" width="8" height="8" rx="1"/>
                        </svg>
                    </span>
                    <div>
                        <h3 class="text-[17px] sm:text-lg font-semibold text-[#fefce8]">Frontend &amp; UI</h3>
                        <div class="mt-1 h-[2px] w-10 bg-gradient-to-r from-yellow-400 to-yellow-200 rounded-full"></div>
                    </div>
                </div>

                <div class="flex flex-wrap gap-2.5 mt-5">
                    @foreach(['React','Next.js','TypeScript','Tailwind CSS','JavaScript','Vue.js'] as $tech)
                        <span class="tech-badge px-3 py-1">{{ $tech }}</span>
                    @endforeach
                </div>
            </div>

            <!-- No‑Code & Automation -->
            <div class="relative rounded-[32px] px-7 py-8 card-dark md:col-span-2 lg:col-span-1"
                 style="background:radial-gradient(circle at 10% 0%,rgba(250,204,21,0.14),transparent 55%),rgba(15,15,15,0.97);
                        box-shadow:0 26px 60px rgba(0,0,0,0.95),0 0 0 1px rgba(250,204,21,0.12);"
                 data-animate-stagger>
                <div class="flex items-center gap-3 mb-4">
                    <span class="inline-flex items-center justify-center w-9 h-9 rounded-2xl bg-yellow-400/10 text-yellow-300">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24"
                             stroke="currentColor" stroke-width="1.7">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37a1.724 1.724 0 002.572-1.065z"/>
                        </svg>
                    </span>
                    <div>
                        <h3 class="text-[17px] sm:text-lg font-semibold text-[#fefce8]">No‑Code &amp; Automation</h3>
                        <div class="mt-1 h-[2px] w-10 bg-gradient-to-r from-yellow-400 to-yellow-200 rounded-full"></div>
                    </div>
                </div>

                <div class="flex flex-wrap gap-2.5 mt-5">
                    @foreach(['N8N','Zapier','Make','GoHighLevel','Retell AI','Vapi AI','Bubble','Webflow','Airtable','Notion'] as $tech)
                        <span class="tech-badge px-3 py-1">{{ $tech }}</span>
                    @endforeach
                </div>
            </div>

            <!-- Voice & Messaging -->
            <div class="relative rounded-[32px] px-7 py-8 card-dark md:col-span-2 lg:col-span-2"
                 style="background:radial-gradient(circle at 10% 0%,rgba(250,204,21,0.14),transparent 55%),rgba(15,15,15,0.97);
                        box-shadow:0 26px 60px rgba(0,0,0,0.95),0 0 0 1px rgba(250,204,21,0.12);"
                 data-animate-stagger>
                <div class="flex items-center gap-3 mb-4">
                    <span class="inline-flex items-center justify-center w-9 h-9 rounded-2xl bg-yellow-400/10 text-yellow-300">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24"
                             stroke="currentColor" stroke-width="1.7">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  d="M8 10h.01M12 10h.01M16 10h.01M21 11.5a8.38 8.38 0 01-.9 3.8 8.5 8.5 0 01-7.6 4.7A8.38 8.38 0 018.7 19L3 21l2-5.7A8.5 8.5 0 1121 11.5z"/>
                        </svg>
                    </span>
                    <div>
                        <h3 class="text-[17px] sm:text-lg font-semibold text-[#fefce8]">Voice &amp; Messaging</h3>
                        <div class="mt-1 h-[2px] w-10 bg-gradient-to-r from-yellow-400 to-yellow-200 rounded-full"></div>
                    </div>
                </div>

                <div class="flex flex-wrap gap-2.5 mt-5">
                    @foreach(['Twilio','WhatsApp API','Telegram Bot','Azure Speech','ElevenLabs','Deepgram'] as $tech)
                        <span class="tech-badge px-3 py-1">{{ $tech }}</span>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>

<section id="about" class="relative py-32 px-6 overflow-hidden bg-[#050505]" data-animate>
    <div class="absolute top-0 left-1/4 w-96 h-96 bg-yellow-500/5 rounded-full blur-[120px] pointer-events-none"></div>
    <div class="absolute bottom-0 right-1/4 w-96 h-96 bg-blue-500/5 rounded-full blur-[120px] pointer-events-none"></div>

    <div class="max-w-6xl mx-auto relative z-10">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-16 items-start">
            
            <div class="lg:col-span-5">
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full border border-yellow-500/20 bg-yellow-500/5 mb-6">
                    <span class="relative flex h-2 w-2">
                        <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-yellow-400 opacity-75"></span>
                        <span class="relative inline-flex rounded-full h-2 w-2 bg-yellow-500"></span>
                    </span>
                    <span class="text-[10px] font-bold uppercase tracking-[0.2em] text-yellow-500/80">About Me</span>
                </div>
                
                <h2 class="text-4xl md:text-5xl lg:text-6xl font-black text-white leading-tight tracking-tighter">
                    Innovate with <span class="text-transparent bg-clip-text bg-gradient-to-r from-yellow-200 via-yellow-500 to-yellow-700">Intelligence.</span>
                </h2>
                
                <div class="mt-8 h-1 w-20 bg-gradient-to-r from-yellow-500 to-transparent rounded-full"></div>
            </div>

            <div class="lg:col-span-7 space-y-8">
                <div class="space-y-6 text-lg leading-relaxed text-gray-400 font-light">
                    <p>
                        I'm <strong class="text-white font-semibold">Hateem Farooq</strong>, a Laravel Developer and AI Automation Specialist. I bridge the gap between robust backend engineering and the cutting-edge world of Artificial Intelligence.
                    </p>
                    <p>
                        My expertise lies in architecting <strong class="text-white font-semibold underline decoration-yellow-500/30 underline-offset-4">AI-powered backends</strong> and seamless workflow automations. I don't just write code; I build smart systems that eliminate friction and drive revenue.
                    </p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 pt-8">
                    <div class="group p-6 rounded-2xl border border-white/5 bg-white/[0.02] hover:bg-white/[0.04] hover:border-white/10 transition-all duration-500">
                        <div class="flex items-center gap-4">
                            <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-yellow-500/10 text-yellow-500 group-hover:scale-110 transition-transform">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 18.75a6 6 0 0 0 6-6v-1.5m-6 7.5a6 6 0 0 1-6-6v-1.5m6 7.5v3.75m-3.75 0h7.5M12 15.75a3 3 0 0 1-3-3V4.5a3 3 0 1 1 6 0v8.25a3 3 0 0 1-3 3Z" />
                                </svg>
                            </div>
                            <div>
                                <h4 class="font-bold text-white tracking-wide">Innovation</h4>
                                <p class="text-xs text-gray-500 uppercase tracking-widest mt-1">Creative AI Solutions</p>
                            </div>
                        </div>
                    </div>

                    <div class="group p-6 rounded-2xl border border-white/5 bg-white/[0.02] hover:bg-white/[0.04] hover:border-white/10 transition-all duration-500">
                        <div class="flex items-center gap-4">
                            <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-blue-500/10 text-blue-400 group-hover:scale-110 transition-transform">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
                                </svg>
                            </div>
                            <div>
                                <h4 class="font-bold text-white tracking-wide">Precision</h4>
                                <p class="text-xs text-gray-500 uppercase tracking-widest mt-1">Clean & Scalable Code</p>
                            </div>
                        </div>
                    </div>

                    <div class="group p-6 rounded-2xl border border-white/5 bg-white/[0.02] hover:bg-white/[0.04] hover:border-white/10 transition-all duration-500">
                        <div class="flex items-center gap-4">
                            <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-emerald-500/10 text-emerald-400 group-hover:scale-110 transition-transform">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M18 18.72a9.094 9.094 0 0 0 3.741-.479 3 3 0 0 0-4.682-2.72m.94 3.198.001.031c0 .225-.012.447-.037.666A11.944 11.944 0 0 1 12 21c-2.17 0-4.207-.576-5.963-1.584A6.062 6.062 0 0 1 6 18.719m12 0a5.971 5.971 0 0 0-.941-3.197m0 0a5.995 5.995 0 0 0-4.058-2.932m0 0a3 3 0 1 0-3.688-3.689m3.688 3.689a5.98 5.98 0 0 1 4.058 2.932m0 0a5.995 5.995 0 0 1-1.157 3.451m-6.442-7.709a3 3 0 1 1 3.688 3.689m-3.688-3.689a5.98 5.98 0 0 0-4.058 2.932m0 0a5.995 5.995 0 0 0 1.157 3.451m0 0a6.01 6.01 0 0 0 1.491 2.141" />
                                </svg>
                            </div>
                            <div>
                                <h4 class="font-bold text-white tracking-wide">Collaboration</h4>
                                <p class="text-xs text-gray-500 uppercase tracking-widest mt-1">Partnership Focused</p>
                            </div>
                        </div>
                    </div>

                    <div class="group p-6 rounded-2xl border border-white/5 bg-white/[0.02] hover:bg-white/[0.04] hover:border-white/10 transition-all duration-500">
                        <div class="flex items-center gap-4">
                            <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-purple-500/10 text-purple-400 group-hover:scale-110 transition-transform">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 13.5l10.5-11.25L12 10.5h8.25L9.75 21.75 12 13.5H3.75z" />
                                </svg>
                            </div>
                            <div>
                                <h4 class="font-bold text-white tracking-wide">Impact</h4>
                                <p class="text-xs text-gray-500 uppercase tracking-widest mt-1">Results Driven</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section id="services" class="relative py-28 px-6 overflow-hidden bg-black" data-animate>
    
    <div class="pointer-events-none absolute inset-0"
         style="background: radial-gradient(circle at 50% 50%, rgba(250, 204, 21, 0.15), transparent 70%); opacity: 0.8;">
    </div>

    <div class="relative max-w-6xl mx-auto text-center">
        
        <div class="inline-flex items-center px-5 py-1.5 mx-auto rounded-full border border-yellow-400/40 bg-yellow-400/10 mb-6 shadow-[0_0_20px_rgba(250,204,21,0.4)]">
            <span class="text-[11px] font-bold tracking-[0.2em] text-yellow-300 uppercase">
                My Expertise
            </span>
        </div>

        <h2 class="text-4xl md:text-5xl lg:text-6xl font-extrabold mb-6 leading-tight text-white tracking-tighter">
            Full-Stack <span style="color:#facc15; text-shadow: 0 0 20px rgba(250, 204, 21, 0.8);">AI & Automation</span>
        </h2>

        <p class="text-gray-400 max-w-2xl mb-16 mx-auto text-lg">
            Delivering scalable, intelligent solutions designed to drive results and streamline operations.
        </p>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            
            @foreach([
                ['title' => 'Agentic AI & LLMs', 'desc' => 'Multi-agent systems and conversational AI that automate complex decision-making.', 'icon' => 'M9.75 3.104v1.244c0 .892-.606 1.668-1.429 2.012a9.044 9.044 0 0 0-3.478 2.447m14.418-4.46'],
                ['title' => 'Backend Systems', 'desc' => 'Robust RESTful APIs using Laravel and Python, designed for global scalability.', 'icon' => 'M17.25 6.75L22.5 12l-5.25 5.25m-10.5 0L1.5 12l5.25-5.25m7.5-3l-4.5 16.5'],
                ['title' => 'Messaging Agents', 'desc' => 'Intelligent Voice & WhatsApp bots using Twilio to handle bookings and sales.', 'icon' => 'M8 10h.01M12 10h.01M16 10h.01M21 11.5a8.38 8.38 0 01-.9 3.8'],
                ['title' => 'Workflow Automation', 'desc' => 'Hyper-automation using N8N and Zapier to eliminate manual business work.', 'icon' => 'M3.75 13.5l10.5-11.25L12 10.5h8.25L9.75 21.75 12 13.5H3.75z'],
                ['title' => 'Vector DBs & RAG', 'desc' => 'Semantic search and data retrieval using Pinecone for hyper-accurate AI context.', 'icon' => 'M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z'],
                ['title' => 'Cloud & DevOps', 'desc' => 'Containerized deployments on AWS/GCP with Docker for zero-downtime shipping.', 'icon' => 'M5.25 14.25h13.5m-13.5 0a3 3 0 0 1-3-3V7.5a3 3 0 0 1 3-3h13.5']
            ] as $service)
            <div class="group relative rounded-[32px] p-8 transition-all duration-500 hover:-translate-y-2"
                 style="background: rgba(15, 15, 15, 0.95); border: 1px solid rgba(250, 204, 21, 0.12); box-shadow: 0 20px 40px rgba(0,0,0,0.6);">
                
                <div class="absolute inset-0 rounded-[32px] opacity-0 group-hover:opacity-100 transition-opacity duration-500 pointer-events-none"
                     style="box-shadow: inset 0 0 20px rgba(250, 204, 21, 0.1), 0 0 30px rgba(250, 204, 21, 0.1);"></div>

                <div class="relative z-10 text-left">
                    <div class="w-12 h-12 rounded-2xl bg-yellow-400/10 flex items-center justify-center text-yellow-400 mb-6 group-hover:bg-yellow-400 group-hover:text-black transition-all duration-500 shadow-[0_0_15px_rgba(250,204,21,0.2)]">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="{{ $service['icon'] }}"></path>
                        </svg>
                    </div>
                    
                    <h3 class="text-xl font-bold text-white mb-3 group-hover:text-yellow-400 transition-colors">
                        {{ $service['title'] }}
                    </h3>
                    
                    <p class="text-gray-500 text-sm leading-relaxed group-hover:text-gray-300 transition-colors">
                        {{ $service['desc'] }}
                    </p>

                    <div class="mt-6 h-[1px] w-0 bg-yellow-400/50 group-hover:w-full transition-all duration-700"></div>
                </div>
            </div>
            @endforeach

        </div>
    </div>
</section>

<section id="portfolio" class="relative py-32 px-6 bg-[#050505]" data-animate>
    
    <div class="max-w-6xl mx-auto relative z-10">
        
        <div class="mb-16">
            <div class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full border border-yellow-500/20 bg-yellow-500/5 mb-6">
                <span class="text-[10px] font-bold uppercase tracking-[0.2em] text-yellow-500">Case Studies</span>
            </div>
            <h2 class="text-4xl md:text-6xl font-black text-white tracking-tighter mb-4 leading-none">
                Featured <span class="text-transparent bg-clip-text bg-gradient-to-r from-gray-100 via-gray-400 to-gray-700">Projects</span>
            </h2>
            <p class="text-gray-500 max-w-2xl text-lg font-light">
                Engineering intelligent systems that bridge the gap between complex data and seamless user experiences.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-10">
            
            <div class="group relative rounded-[2.5rem] border border-white/10 bg-[#0A0A0A] overflow-hidden transition-all duration-700 hover:border-yellow-500/40">
                <div class="relative h-80 overflow-hidden bg-white/5">
                    <div class="flex w-[300%] h-full animate-slide">
                        <img src="https://images.unsplash.com/photo-1531482615713-2afd69097998?auto=format&fit=crop&q=80&w=800" class="w-1/3 h-full object-cover grayscale group-hover:grayscale-0 transition-all duration-700" alt="Recruitment AI 1">
                        <img src="https://images.unsplash.com/photo-1522071820081-009f0129c71c?auto=format&fit=crop&q=80&w=800" class="w-1/3 h-full object-cover grayscale group-hover:grayscale-0 transition-all duration-700" alt="Recruitment AI 2">
                        <img src="https://images.unsplash.com/photo-1516321318423-f06f85e504b3?auto=format&fit=crop&q=80&w=800" class="w-1/3 h-full object-cover grayscale group-hover:grayscale-0 transition-all duration-700" alt="Recruitment AI 3">
                    </div>
                    <div class="absolute inset-0 bg-gradient-to-t from-[#0A0A0A] via-transparent to-transparent"></div>
                    <div class="absolute top-6 left-6"><span class="px-3 py-1 rounded-full bg-yellow-500 text-[10px] font-black text-black uppercase tracking-widest">AI & Recruitment</span></div>
                </div>
                <div class="p-10">
                    <h3 class="text-2xl font-bold text-white mb-4 group-hover:text-yellow-500 transition-colors">AI Powered Interview Portal</h3>
                    <p class="text-gray-400 font-light leading-relaxed mb-6">A full-stack screening ecosystem using FastAPI and OpenAI to conduct, transcribe, and score candidate interviews automatically.</p>
                    <div class="flex items-center gap-2 text-sm font-bold text-yellow-500 tracking-tighter">
                        <div class="h-1.5 w-1.5 rounded-full bg-yellow-500 animate-pulse"></div>
                        70% TIME SAVED • 100+ AUTOMATED INTERVIEWS
                    </div>
                </div>
            </div>

            <div class="group relative rounded-[2.5rem] border border-white/10 bg-[#0A0A0A] overflow-hidden transition-all duration-700 hover:border-blue-500/40">
                <div class="relative h-80 overflow-hidden bg-white/5">
                    <img src="https://images.unsplash.com/photo-1460925895917-afdab827c52f?auto=format&fit=crop&q=80&w=800" class="w-full h-full object-cover grayscale group-hover:grayscale-0 group-hover:scale-105 transition-all duration-1000">
                    <div class="absolute inset-0 bg-gradient-to-t from-[#0A0A0A] via-transparent to-transparent"></div>
                    <div class="absolute top-6 left-6"><span class="px-3 py-1 rounded-full bg-blue-500 text-[10px] font-black text-white uppercase tracking-widest">Automation</span></div>
                </div>
                <div class="p-10">
                    <h3 class="text-2xl font-bold text-white mb-4 group-hover:text-blue-400 transition-colors">Lead Intelligence System</h3>
                    <p class="text-gray-400 font-light leading-relaxed mb-6">End-to-end CRM pipelines with intelligent webhooks that qualify leads in real-time and trigger personalized outreach.</p>
                    <div class="flex items-center gap-2 text-sm font-bold text-blue-400 tracking-tighter">
                        <div class="h-1.5 w-1.5 rounded-full bg-blue-400 animate-pulse"></div>
                        50% CONVERSION INCREASE • ZERO MANUAL ENTRY
                    </div>
                </div>
            </div>

            <div class="group relative rounded-[2.5rem] border border-white/10 bg-[#0A0A0A] overflow-hidden transition-all duration-700 hover:border-emerald-500/40">
                <div class="relative h-80 overflow-hidden bg-white/5">
                    <img src="https://images.unsplash.com/photo-1589254065878-42c9da997008?auto=format&fit=crop&q=80&w=800" class="w-full h-full object-cover grayscale group-hover:grayscale-0 transition-all duration-700">
                    <div class="absolute inset-0 bg-gradient-to-t from-[#0A0A0A] via-transparent to-transparent"></div>
                    <div class="absolute top-6 left-6"><span class="px-3 py-1 rounded-full bg-emerald-500 text-[10px] font-black text-black uppercase tracking-widest">Voice AI</span></div>
                </div>
                <div class="p-10">
                    <h3 class="text-2xl font-bold text-white mb-4 group-hover:text-emerald-400 transition-colors">AI Voice Booking Assistant</h3>
                    <p class="text-gray-400 font-light leading-relaxed mb-6">Low-latency voice assistant using Retell AI and FastAPI to manage clinic bookings and inbound inquiries seamlessly.</p>
                    <div class="flex flex-wrap gap-2"><span class="text-[10px] px-3 py-1 rounded-md border border-white/5 bg-white/5 text-gray-400 font-medium uppercase">Retell AI</span><span class="text-[10px] px-3 py-1 rounded-md border border-white/5 bg-white/5 text-gray-400 font-medium uppercase">FastAPI</span></div>
                </div>
            </div>

            <div class="group relative rounded-[2.5rem] border border-white/10 bg-[#0A0A0A] overflow-hidden transition-all duration-700 hover:border-purple-500/40">
                <div class="relative h-80 overflow-hidden bg-white/5">
                    <img src="https://images.unsplash.com/photo-1560518883-ce09059eeffa?auto=format&fit=crop&q=80&w=800" 
                         class="w-full h-full object-cover grayscale group-hover:grayscale-0 group-hover:scale-105 transition-all duration-700"
                         alt="Real Estate AI">
                    
                    <div class="absolute inset-0 bg-gradient-to-t from-[#0A0A0A] via-transparent to-transparent"></div>
                    
                    <div class="absolute top-6 left-6">
                        <span class="px-3 py-1 rounded-full bg-purple-500 text-[10px] font-black text-white uppercase tracking-widest">NLP / RAG</span>
                    </div>
                </div>
                <div class="p-10">
                    <h3 class="text-2xl font-bold text-white mb-4 group-hover:text-purple-400 transition-colors">Semantic Property Matcher</h3>
                    <p class="text-gray-400 font-light leading-relaxed mb-6">A WhatsApp bot that uses Vector Databases (Pinecone) to match buyer preferences with active real-estate listings.</p>
                    <div class="flex flex-wrap gap-2">
                        <span class="text-[10px] px-3 py-1 rounded-md border border-white/5 bg-white/5 text-gray-400 font-medium uppercase">LangChain</span>
                        <span class="text-[10px] px-3 py-1 rounded-md border border-white/5 bg-white/5 text-gray-400 font-medium uppercase">Pinecone</span>
                    </div>
                </div>
            </div>

        </div>

        <div class="mt-20 text-center">
            <a href="#" class="inline-flex items-center gap-2 text-white font-bold tracking-[0.3em] uppercase text-[10px] border border-white/10 px-8 py-4 rounded-full hover:bg-white hover:text-black transition-all group">
                Explore Full Portfolio
                <span class="group-hover:translate-x-2 transition-transform">→</span>
            </a>
        </div>
    </div>

    <style>
        @keyframes slide {
            0% { transform: translateX(0); }
            30% { transform: translateX(0); }
            33% { transform: translateX(-33.33%); }
            63% { transform: translateX(-33.33%); }
            66% { transform: translateX(-66.66%); }
            96% { transform: translateX(-66.66%); }
            100% { transform: translateX(0); }
        }
        .animate-slide {
            animation: slide 12s infinite ease-in-out;
        }
    </style>
</section>


<!-- ================= HOW I WORK ================= -->
<section id="how-i-work" class="relative py-32 px-6 bg-[#050505] overflow-hidden" data-animate>
    
    <div class="absolute top-0 right-0 w-[500px] h-[500px] bg-yellow-500/5 rounded-full blur-[120px] -z-10"></div>
    <div class="absolute bottom-0 left-0 w-[500px] h-[500px] bg-blue-500/5 rounded-full blur-[120px] -z-10"></div>

    <div class="max-w-6xl mx-auto relative z-10">
        
        <div class="mb-20">
            <div class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full border border-white/10 bg-white/5 mb-6">
                <span class="text-[10px] font-bold uppercase tracking-[0.2em] text-gray-400">Process</span>
            </div>
            <h2 class="text-4xl md:text-6xl font-black text-white tracking-tighter mb-6 leading-none">
                A Streamlined <span class="text-transparent bg-clip-text bg-gradient-to-r from-yellow-200 via-yellow-500 to-yellow-700">Workflow</span>
            </h2>
            <p class="text-gray-500 max-w-xl text-lg font-light">
                From initial discovery to final scaling, I follow a rigorous methodology to ensure your project is delivered with surgical precision.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            
            <div class="group relative p-8 rounded-[2rem] border border-white/5 bg-[#0A0A0A] hover:bg-[#0f0f0f] transition-all duration-500">
                <div class="absolute top-8 right-8 text-5xl font-black text-white/5 group-hover:text-yellow-500/10 transition-colors">01</div>
                <div class="w-12 h-12 rounded-2xl bg-yellow-500/10 border border-yellow-500/20 flex items-center justify-center mb-6 group-hover:scale-110 transition-transform">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6 text-yellow-500">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 18v-5.25m0 0a6.01 6.01 0 0 0 1.5-.189m-1.5.189a6.01 6.01 0 0 1-1.5-.189m3.75 7.478a12.06 12.06 0 0 1-4.5 0m3.75 2.383a14.406 14.406 0 0 1-3 0M14.25 18v-.192c0-.983.658-1.823 1.508-2.316a7.5 7.5 0 1 0-7.517 0c.85.493 1.509 1.333 1.509 2.316V18" />
                    </svg>
                </div>
                <h3 class="text-xl font-bold text-white mb-3">Strategize</h3>
                <p class="text-gray-500 text-sm leading-relaxed">
                    We begin with a deep dive into your business goals, constraints, and KPIs to define a clear roadmap for success.
                </p>
            </div>

            <div class="group relative p-8 rounded-[2rem] border border-white/5 bg-[#0A0A0A] hover:bg-[#0f0f0f] transition-all duration-500">
                <div class="absolute top-8 right-8 text-5xl font-black text-white/5 group-hover:text-blue-500/10 transition-colors">02</div>
                <div class="w-12 h-12 rounded-2xl bg-blue-500/10 border border-blue-500/20 flex items-center justify-center mb-6 group-hover:scale-110 transition-transform">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6 text-blue-500">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9.53 16.122l9.37-9.37a.9.9 0 111.28 1.28l-10.01 10.01a.9.9 0 01-1.28 0l-5.34-5.34a.9.9 0 111.28-1.28l4.7 4.7z" />
                    </svg>
                </div>
                <h3 class="text-xl font-bold text-white mb-3">Design</h3>
                <p class="text-gray-500 text-sm leading-relaxed">
                    Architecting high-fidelity system flows and user interfaces that ensure the experience is as seamless as the logic.
                </p>
            </div>

            <div class="group relative p-8 rounded-[2rem] border border-white/5 bg-[#0A0A0A] hover:bg-[#0f0f0f] transition-all duration-500">
                <div class="absolute top-8 right-8 text-5xl font-black text-white/5 group-hover:text-emerald-500/10 transition-colors">03</div>
                <div class="w-12 h-12 rounded-2xl bg-emerald-500/10 border border-emerald-500/20 flex items-center justify-center mb-6 group-hover:scale-110 transition-transform">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6 text-emerald-500">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M17.25 6.75 22.5 12l-5.25 5.25m-10.5 0L1.5 12l5.25-5.25m7.5-3-4.5 16.5" />
                    </svg>
                </div>
                <h3 class="text-xl font-bold text-white mb-3">Develop</h3>
                <p class="text-gray-500 text-sm leading-relaxed">
                    Implementing robust, modular code using modern stacks like FastAPI and React, optimized for speed and reliability.
                </p>
            </div>

            <div class="group relative p-8 rounded-[2rem] border border-white/5 bg-[#0A0A0A] hover:bg-[#0f0f0f] transition-all duration-500">
                <div class="absolute top-8 right-8 text-5xl font-black text-white/5 group-hover:text-purple-500/10 transition-colors">04</div>
                <div class="w-12 h-12 rounded-2xl bg-purple-500/10 border border-purple-500/20 flex items-center justify-center mb-6 group-hover:scale-110 transition-transform">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6 text-purple-500">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12c0 1.268-.63 2.39-1.593 3.068a3.745 3.745 0 0 1-1.043 3.296 3.745 3.745 0 0 1-3.296 1.043A3.745 3.745 0 0 1 12 21c-1.268 0-2.39-.63-3.068-1.593a3.746 3.746 0 0 1-3.296-1.043 3.745 3.745 0 0 1-1.043-3.296A3.745 3.745 0 0 1 3 12c0-1.268.63-2.39 1.593-3.068a3.745 3.745 0 0 1 1.043-3.296 3.745 3.745 0 0 1 3.296-1.043A3.746 3.746 0 0 1 12 3c1.268 0 2.39.63 3.068 1.593a3.746 3.746 0 0 1 3.296 1.043 3.746 3.746 0 0 1 1.043 3.296A3.745 3.745 0 0 1 21 12Z" />
                    </svg>
                </div>
                <h3 class="text-xl font-bold text-white mb-3">Test</h3>
                <p class="text-gray-500 text-sm leading-relaxed">
                    Rigorous quality assurance, from unit tests to edge-case simulations, ensuring your system performs under load.
                </p>
            </div>

            <div class="group relative p-8 rounded-[2rem] border border-white/5 bg-[#0A0A0A] hover:bg-[#0f0f0f] transition-all duration-500">
                <div class="absolute top-8 right-8 text-5xl font-black text-white/5 group-hover:text-orange-500/10 transition-colors">05</div>
                <div class="w-12 h-12 rounded-2xl bg-orange-500/10 border border-orange-500/20 flex items-center justify-center mb-6 group-hover:scale-110 transition-transform">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6 text-orange-500">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.59 14.37a6 6 0 0 1-5.84 7.38v-4.8m5.84-2.58a14.98 14.98 0 0 0 6.16-12.12A14.98 14.98 0 0 0 9.631 8.41m5.96 5.96a14.926 14.926 0 0 1-5.841 2.58m-.119-8.54a6 6 0 0 0-7.381 5.84h4.8m2.581-5.84a14.927 14.927 0 0 0-2.58 5.84m2.699-2.7c-.91.317-1.744.757-2.486 1.305m0 0a15.098 15.098 0 0 1 2.486-1.305m3.58 3.58a15.097 15.097 0 0 1-1.305 2.486m0 0a15.098 15.098 0 0 1 1.305-2.486M16 8a2 2 0 1 1-4 0 2 2 0 0 1 4 0Z" />
                    </svg>
                </div>
                <h3 class="text-xl font-bold text-white mb-3">Launch</h3>
                <p class="text-gray-500 text-sm leading-relaxed">
                    A smooth deployment phase including server optimization, rollback protocols, and comprehensive handover.
                </p>
            </div>

            <div class="group relative p-8 rounded-[2rem] border border-white/5 bg-[#0A0A0A] hover:bg-[#0f0f0f] transition-all duration-500">
                <div class="absolute top-8 right-8 text-5xl font-black text-white/5 group-hover:text-red-500/10 transition-colors">06</div>
                <div class="w-12 h-12 rounded-2xl bg-red-500/10 border border-red-500/20 flex items-center justify-center mb-6 group-hover:scale-110 transition-transform">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6 text-red-500">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18 9 11.25l4.306 4.307a11.95 11.95 0 0 1 5.814-5.518l2.74-1.22m-.921 6.512 3.32.59a.75.75 0 0 0 .879-.879l-.59-3.32a.75.75 0 0 0-1.28-.371l-1.058 1.058-4.626-4.626a.75.75 0 0 0-1.06 0l-4.306 4.307L2.78 4.856a.75.75 0 1 0-1.06 1.06l7.5 7.5a.75.75 0 0 0 1.06 0l4.306-4.307 3.623 3.623-1.058 1.058a.75.75 0 0 0 .371 1.28Z" />
                    </svg>
                </div>
                <h3 class="text-xl font-bold text-white mb-3">Scale</h3>
                <p class="text-gray-500 text-sm leading-relaxed">
                    Ongoing monitoring and iteration based on real-world data to grow your system as your business expands.
                </p>
            </div>

        </div>
    </div>
</section>

<!-- ================= EXPERIENCE ================= -->
<section id="experience" class="relative py-32 px-6 bg-[#050505] overflow-hidden" data-animate>
    
    <div class="absolute top-1/2 left-0 w-[400px] h-[400px] bg-yellow-500/5 rounded-full blur-[120px] -z-10"></div>

    <div class="max-w-6xl mx-auto relative z-10">
        
        <div class="mb-20">
            <div class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full border border-yellow-500/20 bg-yellow-500/5 mb-6">
                <span class="text-[10px] font-bold uppercase tracking-[0.2em] text-yellow-500">Career Journey</span>
            </div>
            <h2 class="text-4xl md:text-6xl font-black text-white tracking-tighter mb-4">
                Professional <span class="text-transparent bg-clip-text bg-gradient-to-r from-gray-100 to-gray-500">Experience</span>
            </h2>
        </div>

        <div class="relative space-y-8 before:absolute before:inset-0 before:ml-8 before:-translate-x-px md:before:mx-auto md:before:translate-x-0 before:h-full before:w-0.5 before:bg-gradient-to-b before:from-transparent before:via-white/10 before:to-transparent">
            
            <div class="relative flex items-center justify-between md:justify-normal md:odd:flex-row-reverse group">
                <div class="flex items-center justify-center w-10 h-10 rounded-full border border-white/10 bg-black text-yellow-500 shadow shrink-0 md:order-1 md:group-odd:-translate-x-1/2 md:group-even:translate-x-1/2 absolute left-3 md:left-1/2 -translate-x-1/2">
                    <div class="w-2 h-2 rounded-full bg-yellow-500 animate-pulse"></div>
                </div>
                <div class="w-[calc(100%-4rem)] md:w-[45%] p-8 rounded-[2rem] border border-white/5 bg-[#0A0A0A] hover:border-yellow-500/30 transition-all duration-500 shadow-2xl">
                    <div class="flex items-center justify-between mb-4">
                        <span class="text-xs font-bold text-yellow-500 tracking-widest uppercase">2024 — Present</span>
                        <div class="px-3 py-1 rounded-full bg-yellow-500/10 border border-yellow-500/20 text-[10px] font-bold text-yellow-500 uppercase">Consultant</div>
                    </div>
                    <h3 class="text-2xl font-bold text-white mb-1">Lead AI Solutions Architect</h3>
                    <p class="text-gray-400 font-medium mb-4">Apex Intelligence Ops</p>
                    <p class="text-gray-500 text-sm font-light leading-relaxed mb-6">
                        Designing enterprise-grade RAG pipelines and multi-agent swarms using LangChain and CrewAI to automate complex decision-making processes.
                    </p>
                    <div class="flex items-center gap-2 text-xs font-bold text-yellow-500 tracking-tight italic">
                        🚀 90% Accuracy in Automated Decision Engines
                    </div>
                </div>
            </div>

            <div class="relative flex items-center justify-between md:justify-normal md:odd:flex-row-reverse group">
                <div class="flex items-center justify-center w-10 h-10 rounded-full border border-white/10 bg-black text-white absolute left-3 md:left-1/2 -translate-x-1/2 shadow shrink-0 md:order-1 md:group-odd:-translate-x-1/2 md:group-even:translate-x-1/2">
                    <span class="text-[10px] font-bold uppercase">BL</span>
                </div>
                <div class="w-[calc(100%-4rem)] md:w-[45%] p-8 rounded-[2rem] border border-white/5 bg-[#0A0A0A] hover:border-blue-500/30 transition-all duration-500">
                    <div class="flex items-center justify-between mb-4">
                        <span class="text-xs font-bold text-blue-400 tracking-widest uppercase">2023 — 2024</span>
                    </div>
                    <h3 class="text-2xl font-bold text-white mb-1">AI Engineer</h3>
                    <p class="text-gray-400 font-medium mb-4">Bluelake</p>
                    <ul class="text-gray-500 text-sm font-light space-y-2 mb-6">
                        <li class="flex items-start gap-2"><span class="text-blue-400 mt-1.5 w-1 h-1 rounded-full bg-blue-400 shrink-0"></span> Created multi-agent architectures for hyper-personalized real estate discovery.</li>
                        <li class="flex items-start gap-2"><span class="text-blue-400 mt-1.5 w-1 h-1 rounded-full bg-blue-400 shrink-0"></span> Integrated Pinecone vector databases for semantic listing matching.</li>
                    </ul>
                    <div class="inline-block px-4 py-1.5 rounded-xl bg-blue-500/5 border border-blue-500/20 text-blue-400 text-xs font-bold">
                        ⚡ 65% Workflow Efficiency Boost
                    </div>
                </div>
            </div>

            <div class="relative flex items-center justify-between md:justify-normal md:odd:flex-row-reverse group">
                <div class="flex items-center justify-center w-10 h-10 rounded-full border border-white/10 bg-black text-white absolute left-3 md:left-1/2 -translate-x-1/2 shadow shrink-0 md:order-1 md:group-odd:-translate-x-1/2 md:group-even:translate-x-1/2">
                    <span class="text-[10px] font-bold uppercase">A3</span>
                </div>
                <div class="w-[calc(100%-4rem)] md:w-[45%] p-8 rounded-[2rem] border border-white/5 bg-[#0A0A0A] hover:border-emerald-500/30 transition-all duration-500">
                    <div class="flex items-center justify-between mb-4">
                        <span class="text-xs font-bold text-emerald-400 tracking-widest uppercase">2022 — 2023</span>
                    </div>
                    <h3 class="text-2xl font-bold text-white mb-1">AI Engineer</h3>
                    <p class="text-gray-400 font-medium mb-4">A3TechVerse</p>
                    <p class="text-gray-500 text-sm font-light leading-relaxed mb-6">Developed advanced voice agents using Retell AI and Twilio, increasing client booking rates by 50% through zero-latency automation.</p>
                    <div class="inline-block px-4 py-1.5 rounded-xl bg-emerald-500/5 border border-emerald-500/20 text-emerald-400 text-xs font-bold">
                        📈 50% Booking Rate Increase
                    </div>
                </div>
            </div>

            <div class="relative flex items-center justify-between md:justify-normal md:odd:flex-row-reverse group">
                <div class="flex items-center justify-center w-10 h-10 rounded-full border border-white/10 bg-black text-white absolute left-3 md:left-1/2 -translate-x-1/2 shadow shrink-0 md:order-1 md:group-odd:-translate-x-1/2 md:group-even:translate-x-1/2">
                    <span class="text-[10px] font-bold uppercase">SS</span>
                </div>
                <div class="w-[calc(100%-4rem)] md:w-[45%] p-8 rounded-[2rem] border border-white/5 bg-[#0A0A0A] hover:border-purple-500/30 transition-all duration-500">
                    <div class="flex items-center justify-between mb-4">
                        <span class="text-xs font-bold text-purple-400 tracking-widest uppercase">2021 — 2022</span>
                    </div>
                    <h3 class="text-2xl font-bold text-white mb-1">Backend Developer</h3>
                    <p class="text-gray-400 font-medium mb-4">Selteq Solutions</p>
                    <p class="text-gray-500 text-sm font-light leading-relaxed mb-6">Engineered high-performance RESTful APIs in Django, reducing response latency by 30% through database query optimization and Redis caching.</p>
                    <div class="inline-block px-4 py-1.5 rounded-xl bg-purple-500/5 border border-purple-500/20 text-purple-400 text-xs font-bold">
                        🕒 30% Lower Latency
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- ================= CONTACT ================= -->


<section id="contact" class="relative py-32 px-6 bg-[#030303] overflow-hidden" data-animate>
    
    <div class="absolute top-0 right-[-10%] w-[600px] h-[600px] bg-yellow-500/10 rounded-full blur-[140px] -z-10 animate-pulse"></div>
    <div class="absolute bottom-[-10%] left-[-10%] w-[600px] h-[600px] bg-blue-500/5 rounded-full blur-[140px] -z-10"></div>

    <div class="max-w-7xl mx-auto relative z-10">
        
        <div class="mb-20 text-center lg:text-left">
            <div class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full border border-yellow-500/20 bg-yellow-500/5 mb-6">
                <span class="w-2 h-2 rounded-full bg-green-500 animate-ping"></span>
                <span class="text-[10px] font-bold uppercase tracking-[0.2em] text-yellow-500">Available for New Projects</span>
            </div>
            <h2 class="text-5xl md:text-7xl font-black text-white tracking-tighter mb-6 leading-[0.9]">
                Let’s build something <br>
                <span class="text-transparent bg-clip-text bg-gradient-to-r from-yellow-200 via-yellow-500 to-yellow-800">Extraordinary.</span>
            </h2>
            <p class="text-gray-500 max-w-2xl text-lg font-light lg:mx-0 mx-auto">
                Ready to transform your vision into a high-performance reality? Choose your preferred channel. I typically respond within <span class="text-white font-semibold">2 hours</span>.
            </p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12">
            
            <div class="lg:col-span-4 space-y-6">
                <div class="p-8 rounded-[2.5rem] bg-gradient-to-br from-[#0A0A0A] to-[#050505] border border-white/5 shadow-2xl">
                    <h3 class="text-xl font-bold text-white mb-6">The Partnership</h3>
                    <ul class="space-y-5">
                        <li class="flex items-start gap-4 group">
                            <div class="w-6 h-6 rounded-full bg-yellow-500/10 border border-yellow-500/20 flex items-center justify-center shrink-0 group-hover:bg-yellow-500 transition-colors">
                                <svg class="w-3 h-3 text-yellow-500 group-hover:text-black" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>
                            </div>
                            <p class="text-gray-400 text-sm leading-relaxed"><span class="text-white font-medium">Fast Turnaround:</span> Focused on rapid deployment and modular architecture.</p>
                        </li>
                        <li class="flex items-start gap-4 group">
                            <div class="w-6 h-6 rounded-full bg-yellow-500/10 border border-yellow-500/20 flex items-center justify-center shrink-0 group-hover:bg-yellow-500 transition-colors">
                                <svg class="w-3 h-3 text-yellow-500 group-hover:text-black" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>
                            </div>
                            <p class="text-gray-400 text-sm leading-relaxed"><span class="text-white font-medium">Full Ownership:</span> From RAG architecture to cloud scaling, I handle the stack.</p>
                        </li>
                    </ul>

                    <div class="mt-10 pt-8 border-t border-white/5 space-y-4">
                        <div class="flex items-center gap-4">
                            <div class="w-10 h-10 rounded-full bg-white/5 flex items-center justify-center text-lg">🌍</div>
                            <div>
                                <p class="text-[10px] uppercase tracking-widest text-gray-500 font-bold">Location</p>
                                <p class="text-white font-medium text-sm">Faisalabad, PK (UTC+5)</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="lg:col-span-8">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    
                    <a href="mailto:hateemfarooq100@gmail.com" class="group relative p-8 rounded-[2rem] bg-[#0A0A0A] border border-white/5 overflow-hidden transition-all duration-500 hover:border-yellow-500/40 hover:-translate-y-1">
                        <div class="absolute top-0 right-0 p-4 opacity-10 group-hover:opacity-100 transition-opacity">
                            <svg class="w-12 h-12 text-yellow-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 5h14a2 2 0 012 2v10a2 2 0 01-2 2H5a2 2 0 01-2-2V7a2 2 0 012-2z"></path></svg>
                        </div>
                        <p class="text-[10px] font-black uppercase tracking-[0.2em] text-gray-500 mb-2">Email</p>
                        <h4 class="text-white text-lg font-bold mb-1">Official Inquiry</h4>
                        <p class="text-yellow-500/80 text-sm font-medium mb-4">hateemfarooq100@gmail.com</p>
                        <div class="flex items-center gap-2 text-[10px] font-bold text-white uppercase tracking-wider opacity-0 group-hover:opacity-100 transition-all">
                            Send Message <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
                        </div>
                    </a>

                    <a href="https://linkedin.com/in/hateemfarooq" target="_blank" class="group relative p-8 rounded-[2rem] bg-[#0A0A0A] border border-white/5 overflow-hidden transition-all duration-500 hover:border-blue-500/40 hover:-translate-y-1">
                        <div class="absolute top-0 right-0 p-4 opacity-10 group-hover:opacity-100 transition-opacity text-blue-500">
                            <svg class="w-12 h-12" fill="currentColor" viewBox="0 0 24 24"><path d="M19 0h-14c-2.761 0-5 2.239-5 5v14c0 2.761 2.239 5 5 5h14c2.762 0 5-2.239 5-5v-14c0-2.761-2.238-5-5-5zm-11 19h-3v-11h3v11zm-1.5-12.268c-.966 0-1.75-.79-1.75-1.764s.784-1.764 1.75-1.764 1.75.79 1.75 1.764-.783 1.764-1.75 1.764zm13.5 12.268h-3v-5.604c0-3.368-4-3.113-4 0v5.604h-3v-11h3v1.765c1.396-2.586 7-2.777 7 2.476v6.759z"/></svg>
                        </div>
                        <p class="text-[10px] font-black uppercase tracking-[0.2em] text-gray-500 mb-2">LinkedIn</p>
                        <h4 class="text-white text-lg font-bold mb-1">Professional Network</h4>
                        <p class="text-blue-400 text-sm font-medium mb-4">in/hateemfarooq</p>
                        <div class="flex items-center gap-2 text-[10px] font-bold text-white uppercase tracking-wider opacity-0 group-hover:opacity-100 transition-all">
                            Connect <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
                        </div>
                    </a>

                    <a href="https://wa.me/923143400227" target="_blank" class="group relative p-8 rounded-[2rem] bg-[#0A0A0A] border border-white/5 overflow-hidden transition-all duration-500 hover:border-emerald-500/40 hover:-translate-y-1">
                        <div class="absolute top-0 right-0 p-4 opacity-10 group-hover:opacity-100 transition-opacity text-emerald-500">
                             <svg class="w-12 h-12" fill="currentColor" viewBox="0 0 24 24"><path d="M12.04 2C6.6 2 2.2 6.29 2.2 11.6c0 2.07.66 3.99 1.78 5.58L2 22l5-1.64a9.9 9.9 0 005.04 1.37c5.44 0 9.84-4.29 9.84-9.6C21.88 6.29 17.48 2 12.04 2z"/></svg>
                        </div>
                        <p class="text-[10px] font-black uppercase tracking-[0.2em] text-gray-500 mb-2">WhatsApp</p>
                        <h4 class="text-white text-lg font-bold mb-1">Instant Messaging</h4>
                        <p class="text-emerald-500 text-sm font-medium mb-4">+92 314 3400227</p>
                        <div class="flex items-center gap-2 text-[10px] font-bold text-white uppercase tracking-wider opacity-0 group-hover:opacity-100 transition-all">
                            Start Chat <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
                        </div>
                    </a>

                </div>
            </div>
        </div>
    </div>
</section>

<!-- ================= FOOTER ================= -->
<footer class="relative py-20 px-6 bg-[#030303] border-t border-white/5 overflow-hidden">
    
    <div class="absolute bottom-0 left-1/2 -translate-x-1/2 w-full h-[300px] bg-yellow-500/[0.03] blur-[120px] pointer-events-none"></div>

    <div class="max-w-7xl mx-auto relative z-10">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-16 pb-16 border-b border-white/5">
            
            <div class="lg:col-span-5 space-y-6">
                <div class="flex items-center gap-4 group cursor-default">
                    <div class="w-14 h-14 rounded-2xl bg-yellow-400/10 flex items-center justify-center font-black text-yellow-400 text-xl border border-yellow-400/20 shadow-[0_0_20px_rgba(250,204,21,0.1)] group-hover:shadow-[0_0_30px_rgba(250,204,21,0.3)] transition-all duration-500">
                        HF
                    </div>
                    <div>
                        <h3 class="text-white font-bold text-lg tracking-tight">Hateem Farooq</h3>
                        <p class="text-yellow-500/80 text-xs font-semibold uppercase tracking-[0.2em]">AI Automation Architect</p>
                    </div>
                </div>
                <p class="text-gray-500 max-w-sm leading-relaxed font-light">
                    Specializing in Laravel development and AI-powered systems. I build intelligent solutions that streamline operations and drive business growth.
                </p>
            </div>

            <div class="lg:col-span-7 grid grid-cols-2 md:grid-cols-3 gap-10">
                <div class="space-y-6">
                    <h4 class="text-white font-bold text-sm uppercase tracking-widest">Navigation</h4>
                    <ul class="space-y-4">
                        <li><a href="#home" class="text-gray-500 hover:text-yellow-400 transition-colors text-sm">Home</a></li>
                        <li><a href="#about" class="text-gray-500 hover:text-yellow-400 transition-colors text-sm">About</a></li>
                        <li><a href="#services" class="text-gray-500 hover:text-yellow-400 transition-colors text-sm">Services</a></li>
                        <li><a href="#portfolio" class="text-gray-500 hover:text-yellow-400 transition-colors text-sm">Portfolio</a></li>
                    </ul>
                </div>

                <div class="space-y-6">
                    <h4 class="text-white font-bold text-sm uppercase tracking-widest">Expertise</h4>
                    <ul class="space-y-4 text-sm text-gray-500">
                        <li class="cursor-default hover:text-gray-300">Agentic AI</li>
                        <li class="cursor-default hover:text-gray-300">Backend Systems</li>
                        <li class="cursor-default hover:text-gray-300">SaaS Development</li>
                        <li class="cursor-default hover:text-gray-300">Workflow Automation</li>
                    </ul>
                </div>

                <div class="space-y-6">
                    <h4 class="text-white font-bold text-sm uppercase tracking-widest">Connect</h4>
                    <div class="flex flex-col gap-4">
                        <a href="mailto:hateemfarooq100@gmail.com" class="inline-flex items-center gap-2 text-gray-500 hover:text-yellow-400 transition-colors text-sm group">
                            <span class="p-2 rounded-lg bg-white/5 group-hover:bg-yellow-400/10 transition-colors">@</span>
                            Email Me
                        </a>
                        <a href="https://wa.me/923143400227" class="inline-flex items-center gap-2 text-gray-500 hover:text-yellow-400 transition-colors text-sm group">
                            <span class="p-2 rounded-lg bg-white/5 group-hover:bg-yellow-400/10 transition-colors">#</span>
                            WhatsApp
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <div class="pt-10 flex flex-col md:flex-row justify-between items-center gap-6">
            <p class="text-gray-600 text-[13px] font-light">
                © 2026 Hateem Farooq. Built with <span class="text-yellow-500/50">Laravel & AI</span>.
            </p>
            <div class="flex items-center gap-8">
                <a href="#" class="text-gray-600 hover:text-white transition-colors text-[13px]">Privacy Policy</a>
                <a href="#" class="text-gray-600 hover:text-white transition-colors text-[13px]">Terms of Service</a>
            </div>
        </div>
    </div>
</footer>

<!-- ================= BOTTOM NAV DOCK ================= -->
<nav id="bottomDock"
     class="fixed bottom-6 left-1/2 -translate-x-1/2 z-50 w-[90%] max-w-fit transition-all duration-300 ease-out"
     aria-label="Main">
    <div class="nav-dock shadow-2xl shadow-black/40 transition-all duration-300">
        <a href="#home" class="nav-dock-link" data-dock="home" title="Home">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
            </svg>
            <span>Home</span>
        </a>
        <a href="#about" class="nav-dock-link" data-dock="about" title="About">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
            </svg>
            <span>About</span>
        </a>
        <a href="#services" class="nav-dock-link" data-dock="services" title="Services">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/>
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
            </svg>
            <span>Services</span>
        </a>
        <a href="#portfolio" class="nav-dock-link" data-dock="portfolio" title="Portfolio">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
            </svg>
            <span>Portfolio</span>
        </a>
        <a href="#experience" class="nav-dock-link" data-dock="experience" title="Experience">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
            </svg>
            <span>Experience</span>
        </a>
        <a href="#contact" class="nav-dock-link" data-dock="contact" title="Contact">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
            </svg>
            <span>Contact</span>
        </a>
    </div>
</nav>

<!-- ================= SCRIPTS ================= -->
<script>
    // Scroll‑triggered animations
    const observer = new IntersectionObserver(entries => {
    entries.forEach(entry => {
        if (entry.isIntersecting) {
            entry.target.classList.add('show');
            const children = entry.target.querySelectorAll('[data-animate-stagger]');
            children.forEach((child, i) => {
                child.style.transitionDelay = `${i * 0.08}s`;
                child.classList.add('show');
            });
        }
    });
}, { threshold: 0.2, rootMargin: '0px 0px -80px 0px' });

    document.querySelectorAll('[data-animate]').forEach(el => observer.observe(el));

    // Bottom nav dock active state
    const sections = [
        'home','about','services','portfolio','experience','contact'
    ].map(id => ({ id, el: document.getElementById(id) })).filter(s => s.el);

    const dockLinks = document.querySelectorAll('.nav-dock-link');

    function setActiveDock() {
        const scrollY = window.scrollY + window.innerHeight / 2;
        let current = 'home';
        sections.forEach(({ id, el }) => {
            if (el.offsetTop <= scrollY) current = id;
        });
        dockLinks.forEach(link => {
            link.classList.toggle('active', link.getAttribute('data-dock') === current);
        });
    }

    window.addEventListener('scroll', setActiveDock);
    window.addEventListener('load', setActiveDock);
</script>
<script>
let lastScroll = 0;
const dock = document.getElementById('bottomDock');

window.addEventListener('scroll', () => {
    const currentScroll = window.pageYOffset;

    // scrolling down → hide
    if (currentScroll > lastScroll && currentScroll > 100) {
        dock.style.opacity = '0';
        dock.style.transform = 'translate(-50%, 20px)';
        dock.style.pointerEvents = 'none';
    } 
    // scrolling up → show
    else {
        dock.style.opacity = '1';
        dock.style.transform = 'translate(-50%, 0)';
        dock.style.pointerEvents = 'auto';
    }

    lastScroll = currentScroll;
});
</script>
</body>
</html>