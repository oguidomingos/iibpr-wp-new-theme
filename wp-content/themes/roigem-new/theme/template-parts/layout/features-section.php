<?php
/**
 * Template part for displaying the features section
 *
 * @package roigem
 */
?>
<section
    class="py-24 lg:py-32 bg-white dark:bg-[#030303] transition-colors duration-300 px-4 lg:px-8 mx-auto max-w-screen-xl overflow-x-hidden max-w-full">
    <div class="container mx-auto px-6">
        <!-- Cabeçalho -->
        <div class="text-center max-w-2xl mx-auto mb-12">
            <span
                class="inline-block rounded-full bg-gray-100 dark:bg-white/10 px-3 py-1 text-sm font-medium text-gray-700 dark:text-white/70">Funcionalidades
                em Destaque</span>
            <h2 class="mt-4 text-4xl md:text-5xl font-semibold text-gray-900 dark:text-white">Transformando suas
                campanhas
                em insights reais</h2>
            <p class="mt-4 text-gray-600 dark:text-white/50 text-lg">Benefícios da ROIGem para o seu negócio.</p>
        </div>

        <!-- Tabs -->
        <div class="flex flex-col items-center md:flex-row md:justify-center gap-6 mb-12" id="tabTriggers">
            <button data-tab="tab1"
                class="bg-pink-500/20 text-pink-400 px-6 py-3 rounded-full text-sm font-medium transition-all duration-300 hover:bg-pink-500/30 hover:scale-105">🚀
                Aumente seu ROI sem gastar mais</button>
            <button data-tab="tab2"
                class="bg-gray-100 dark:bg-white/10 text-gray-700 dark:text-white/70 px-6 py-3 rounded-full text-sm font-medium transition-all duration-300 hover:scale-105">📊
                Reduza seu CAC rapidamente</button>
            <button data-tab="tab3"
                class="bg-gray-100 dark:bg-white/10 text-gray-700 dark:text-white/70 px-6 py-3 rounded-full text-sm font-medium transition-all duration-300 hover:scale-105">🧠
                Tome decisões com confiança</button>
        </div>

        <!-- Conteúdo das Tabs -->
        <div class="relative p-8 lg:p-14 max-w-screen-xl mx-auto border-gradient-container z-10 max-h-[600px]"
            id="tabContents">
            <!-- Tab 1 -->
            <div class="tab-content block h-full" data-content="tab1">
                <div class="grid gap-10 lg:grid-cols-2 items-stretch h-full min-h-[500px]">
                    <div class="pt-8">
                        <span
                            class="inline-block px-3 py-2 text-sm mb-3 tag-gradient text-gradient-main text-gray-300">Otimização
                            de
                            Investimentos</span>
                        <h3 class="text-3xl md:text-4xl font-semibold text-gradient-main animate-glow">Escale seus
                            resultados com
                            o que você já investe</h3>
                        <p class="mt-4 text-gray-600 dark:text-white/50"><b>Não é sobre investir mais — é sobre investir
                                melhor.</b>
                            Com a análise estratégica da ROIGem, você descobre quais campanhas realmente trazem retorno,
                            onde está
                            perdendo verba e como redirecionar seu orçamento para escalar com eficiência.
                            Receba um plano de ação focado em margem, performance e lucro real.</p>
                        <button
                            class="mt-6 inline-flex items-center px-6 py-3 text-sm font-medium rounded-full bg-pink-500/20 text-pink-400 transition-all duration-300 hover:bg-pink-500/30 hover:scale-105">
                            Ver Planos
                        </button>
                    </div>

                    <!-- Illustration -->
                    <div
                        class="relative min-h-[300px] md:min-h-[500px] h-full max-h-[500px] bg-[#0B0B0B] p-4 md:p-6 flex items-center justify-center overflow-hidden rounded-xl hidden md:flex">
                        <!-- Main Character -->
                        <div class="absolute floating w-full max-w-[180px] md:max-w-[300px] mx-auto">
                            <div class="relative z-10">
                                <!-- Head -->
                                <div class="w-24 h-24 rounded-full bg-gray-200 mx-auto"></div>
                                <!-- Arms -->
                                <div
                                    class="absolute top-16 -left-4 w-8 h-20 bg-pink-600 rounded-full transform -rotate-45 -z-10">
                                </div>
                                <div
                                    class="absolute top-16 -right-4 w-8 h-20 bg-pink-600 rounded-full transform rotate-45 -z-10">
                                </div>
                                <!-- Body -->
                                <div
                                    class="relative w-32 h-40 bg-gradient-to-b from-pink-500 to-pink-700 rounded-lg mx-auto -mt-2 z-0">
                                </div>
                            </div>
                        </div>

                        <!-- Floating Elements -->
                        <div class="absolute top-[10%] left-[5%] md:top-1/6 md:left-1/6 floating-2 z-20">
                            <div
                                class="w-10 h-10 md:w-16 md:h-16 bg-pink-500/20 backdrop-blur-sm rounded-lg flex items-center justify-center">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor"
                                    class="w-6 h-6 text-pink-500">
                                    <path
                                        d="M18.375 2.25c-1.035 0-1.875.84-1.875 1.875v15.75c0 1.035.84 1.875 1.875 1.875h.75c1.035 0 1.875-.84 1.875-1.875V4.125c0-1.036-.84-1.875-1.875-1.875h-.75zM9.75 8.625c0-1.036.84-1.875 1.875-1.875h.75c1.036 0 1.875.84 1.875 1.875v11.25c0 1.035-.84 1.875-1.875 1.875h-.75a1.875 1.875 0 01-1.875-1.875V8.625zM3 13.125c0-1.036.84-1.875 1.875-1.875h.75c1.036 0 1.875.84 1.875 1.875v6.75c0 1.035-.84 1.875-1.875 1.875h-.75A1.875 1.875 0 013 19.875v-6.75z" />
                                </svg>
                            </div>
                        </div>

                        <div class="absolute top-[30%] right-[5%] md:top-1/3 md:right-1/6 floating-3 z-20">
                            <div
                                class="w-10 h-10 md:w-16 md:h-16 bg-purple-500/20 backdrop-blur-sm rounded-lg flex items-center justify-center">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor"
                                    class="w-6 h-6 text-purple-400">
                                    <path d="M12 15a3 3 0 100-6 3 3 0 000 6z" />
                                    <path fill-rule="evenodd"
                                        d="M1.323 11.447C2.811 6.976 7.028 3.75 12.001 3.75c4.97 0 9.185 3.223 10.675 7.69.12.362.12.752 0 1.113-1.487 4.471-5.705 7.697-10.677 7.697-4.97 0-9.186-3.223-10.675-7.69a1.762 1.762 0 010-1.113zM17.25 12a5.25 5.25 0 11-10.5 0 5.25 5.25 0 0110.5 0z"
                                        clip-rule="evenodd" />
                                </svg>
                            </div>
                        </div>

                        <div class="absolute bottom-[10%] left-[15%] md:bottom-1/6 md:left-1/4 floating z-20">
                            <div
                                class="w-10 h-10 md:w-16 md:h-16 bg-green-500/20 backdrop-blur-sm rounded-lg flex items-center justify-center">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor"
                                    class="w-6 h-6 text-green-400">
                                    <path fill-rule="evenodd"
                                        d="M11.47 2.47a.75.75 0 011.06 0l7.5 7.5a.75.75 0 11-1.06 1.06l-6.22-6.22V21a.75.75 0 01-1.5 0V4.81l-6.22 6.22a.75.75 0 11-1.06-1.06l7.5-7.5z"
                                        clip-rule="evenodd" />
                                </svg>
                            </div>
                        </div>

                        <div class="absolute bottom-[25%] right-[15%] md:bottom-1/3 md:right-1/4 floating-2 z-20">
                            <div
                                class="w-10 h-10 md:w-16 md:h-16 bg-blue-500/20 backdrop-blur-sm rounded-lg flex items-center justify-center">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor"
                                    class="w-6 h-6 text-blue-400">
                                    <path
                                        d="M10.464 8.746c.227-.18.497-.311.786-.394v2.795a2.252 2.252 0 01-.786-.393c-.394-.313-.546-.681-.546-1.004 0-.323.152-.691.546-1.004zM12.75 15.662v-2.824c.347.085.664.228.921.421.427.32.579.686.579.991 0 .305-.152.671-.579.991a2.534 2.534 0 01-.921.42z" />
                                    <path fill-rule="evenodd"
                                        d="M12 2.25c-5.385 0-9.75 4.365-9.75 9.75s4.365 9.75 9.75 9.75 9.75-4.365 9.75-9.75S17.385 2.25 12 2.25zM12.75 6a.75.75 0 00-1.5 0v.816a3.836 3.836 0 00-1.72.756c-.712.566-1.112 1.35-1.112 2.178 0 .829.4 1.612 1.113 2.178.502.4 1.102.647 1.719.756v2.978a2.536 2.536 0 01-.921-.421l-.879-.66a.75.75 0 00-.9 1.2l.879.66c.533.4 1.169.645 1.821.75V18a.75.75 0 001.5 0v-.81a4.124 4.124 0 001.821-.749c.745-.559 1.179-1.344 1.179-2.191 0-.847-.434-1.632-1.179-2.191a4.122 4.122 0 00-1.821-.75V8.354c.29.082.559.213.786.393l.415.33a.75.75 0 00.933-1.175l-.415-.33a3.836 3.836 0 00-1.719-.755V6z"
                                        clip-rule="evenodd" />
                                </svg>
                            </div>
                        </div>

                        <div class="absolute top-[10%] right-[5%] md:top-1/6 md:right-1/6 floating-3 z-20">
                            <div
                                class="w-14 h-7 md:w-20 md:h-10 bg-yellow-500/20 backdrop-blur-sm rounded-lg flex items-center justify-center">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor"
                                    class="w-5 h-5 text-yellow-400">
                                    <path fill-rule="evenodd"
                                        d="M12 6.75a5.25 5.25 0 016.775-5.025.75.75 0 01.313 1.248l-3.32 3.319c.063.475.276.934.641 1.299.365.365.824.578 1.3.64l3.318-3.319a.75.75 0 011.248.313 5.25 5.25 0 01-5.472 6.756c-1.018-.086-1.87.1-2.309.634L7.344 21.3A3.298 3.298 0 112.7 16.657l8.684-7.151c.533-.44.72-1.291.634-2.309A5.342 5.342 0 0112 6.75zM4.117 19.125a.75.75 0 01.75-.75h.008a.75.75 0 01.75.75v.008a.75.75 0 01-.75.75h-.008a.75.75 0 01-.75-.75v-.008z"
                                        clip-rule="evenodd" />
                                    <path
                                        d="M10.076 8.64l-2.201-2.2V4.874a.75.75 0 00-.364-.643l-3.75-2.25a.75.75 0 00-.916.113l-.75.75a.75.75 0 00-.113.916l2.25 3.75a.75.75 0 00.643.364h1.564l2.062 2.062 1.575-1.297z" />
                                    <path fill-rule="evenodd"
                                        d="M12.556 17.329l4.183 4.182a3.375 3.375 0 004.773-4.773l-3.306-3.305a6.803 6.803 0 01-1.53.043c-.394-.034-.682-.006-.867.042a.589.589 0 00-.167.063l-3.086 3.748zm3.414-1.36a.75.75 0 011.06 0l1.875 1.876a.75.75 0 11-1.06 1.06L15.97 17.03a.75.75 0 010-1.06z"
                                        clip-rule="evenodd" />
                                </svg>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Tab 2 -->
            <div class="tab-content hidden h-full" data-content="tab2">
                <div class="grid gap-10 lg:grid-cols-2 items-center">
                    <div>
                        <span
                            class="inline-block px-3 py-2 text-sm mb-3 tag-gradient text-gradient-main text-gray-300">Performance
                            de
                            Campanhas</span>
                        <h3 class="text-3xl md:text-4xl font-semibold text-gradient-main animate-glow">Diminua seu custo
                            por
                            aquisição sem comprometer alcance</h3>
                        <p class="mt-4 text-gray-600 dark:text-white/50"><b>Campanhas desajustadas fazem você pagar mais
                                caro por
                                cada cliente.</b>
                            A ROIGem identifica os gargalos no seu funil e nas suas segmentações, melhora a qualificação
                            de tráfego
                            e aponta onde você pode trazer mais leads gastando menos.</p>
                        <button
                            class="mt-6 inline-flex items-center px-6 py-3 text-sm font-medium rounded-full bg-pink-500/20 text-pink-400 transition-all duration-300 hover:bg-pink-500/30 hover:scale-105">
                            Ver Ferramentas
                        </button>
                    </div>
                    <style>
                        /* Floating animation - smoother with cubic-bezier */
                        @keyframes float {

                            0%,
                            100% {
                                transform: translateY(0px);
                                animation-timing-function: cubic-bezier(0.45, 0, 0.55, 1);
                            }

                            50% {
                                transform: translateY(-12px);
                                animation-timing-function: cubic-bezier(0.45, 0, 0.55, 1);
                            }
                        }

                        .floating {
                            animation: float 5s ease-in-out infinite;
                            will-change: transform;
                        }

                        .floating-2 {
                            animation: float 5s ease-in-out infinite 0.5s;
                            will-change: transform;
                        }

                        .floating-3 {
                            animation: float 5s ease-in-out infinite 1s;
                            will-change: transform;
                        }

                        /* Dashboard styling */
                        .dashboard {
                            width: 220px;
                            height: 160px;
                            background: rgba(30, 30, 30, 0.8);
                            backdrop-filter: blur(5px);
                            border: 1px solid rgba(236, 64, 122, 0.3);
                        }

                        /* Graph styling */
                        .graph-bar {
                            width: 15px;
                            background: linear-gradient(to top, #4caf50, #8bc34a);
                        }

                        .graph-bar.adjusting {
                            background: linear-gradient(to top, #f44336, #ff9800);
                            animation: barAdjust 2s ease-in-out infinite;
                        }

                        @keyframes barAdjust {
                            0% {
                                height: 40px;
                            }

                            50% {
                                height: 70px;
                            }

                            100% {
                                height: 40px;
                            }

                            .dark-bg {
                                background-color: #0f172a;
                            }

                            .dashboard-bg {
                                background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
                            }

                            .neon-pink {
                                color: #ec4899;
                            }

                            .neon-pink-bg {
                                background-color: #ec4899;
                            }

                            .lilac {
                                color: #a855f7;
                            }

                            .lilac-bg {
                                background-color: #a855f7;
                            }

                            .pink-glow {
                                box-shadow: 0 0 15px rgba(236, 72, 153, 0.3);
                            }

                            /* Graph animation - smoother drawing */
                            @keyframes draw {
                                0% {
                                    stroke-dashoffset: 1000;
                                    stroke-opacity: 0;
                                }

                                30% {
                                    stroke-opacity: 1;
                                }

                                100% {
                                    stroke-dashoffset: 0;
                                    stroke-opacity: 1;
                                }
                            }

                            /* Floating animation - consistent with main float */
                            @keyframes float {

                                0%,
                                100% {
                                    transform: translateY(0px);
                                    animation-timing-function: cubic-bezier(0.45, 0, 0.55, 1);
                                }

                                50% {
                                    transform: translateY(-12px);
                                    animation-timing-function: cubic-bezier(0.45, 0, 0.55, 1);
                                }
                            }

                            .floating {
                                animation: float 5s ease-in-out infinite;
                                will-change: transform;
                            }

                            /* Custom scrollbar */
                            ::-webkit-scrollbar {
                                width: 6px;
                                height: 6px;
                            }

                            ::-webkit-scrollbar-track {
                                background: #1e293b;
                            }

                            ::-webkit-scrollbar-thumb {
                                background: #a855f7;
                                border-radius: 3px;
                            }

                            /* Z-index layers */
                            .z-graph {
                                z-index: 10;
                            }

                            .z-graph-elements {
                                z-index: 20;
                            }

                            .z-controls {
                                z-index: 30;
                            }

                            .z-actions {
                                z-index: 40;
                            }

                        }
                    </style>
                    <!-- Main Illustration Container -->
                    <div class="relative w-full max-w-4xl mx-auto p-8 md:p-12 hidden md:flex">
                        <!-- Background Glow -->
                        <div class="absolute inset-0 rounded-xl pink-glow opacity-30"></div>

                        <!-- Main Illustration -->
                        <div class="relative z-10">
                            <!-- Illustration Container -->
                            <div class="relative h-96 md:h-[500px]">

                                <!-- Floating Dashboard -->
                                <div
                                    class="dashboard rounded-lg absolute left-1/2 top-1/4 -translate-x-1/2 z-10 floating">
                                    <div class="p-3 h-full flex flex-col">
                                        <!-- Dashboard Header -->
                                        <div class="flex justify-between items-center mb-2">
                                            <span class="text-xs font-bold text-pink-400">ANÁLISE DE CAMPANHA</span>
                                            <div class="flex space-x-1">
                                                <div class="w-2 h-2 rounded-full bg-green-400"></div>
                                                <div class="w-2 h-2 rounded-full bg-yellow-400"></div>
                                                <div class="w-2 h-2 rounded-full bg-red-400"></div>
                                            </div>
                                        </div>

                                        <!-- Graph -->
                                        <div class="flex-1 flex items-end space-x-3 px-2">
                                            <div class="graph-bar rounded-t" style="height: 60px;"></div>
                                            <div class="graph-bar rounded-t" style="height: 40px;"></div>
                                            <div class="graph-bar adjusting rounded-t" style="height: 40px;"></div>
                                            <div class="graph-bar rounded-t" style="height: 30px;"></div>
                                            <div class="graph-bar rounded-t" style="height: 50px;"></div>
                                        </div>

                                        <!-- CAC Indicator -->
                                        <div class="mt-2 flex justify-between items-center text-xs">
                                            <span class="text-green-400">CAC <i class="fas fa-arrow-down"></i>
                                                42%</span>
                                            <span class="text-pink-400">ROI <i class="fas fa-arrow-up"></i> 68%</span>
                                        </div>
                                    </div>
                                </div>

                                <!-- Floating Elements -->
                                <!-- Target Audience -->
                                <div
                                    class="absolute left-[10%] top-[10%] bg-gray-800/80 rounded-lg p-3 w-16 h-16 flex flex-col items-center justify-center floating-2 border border-purple-400/30">
                                    <i class="fas fa-bullseye text-2xl text-purple-400"></i>
                                    <span class="text-xs mt-1 text-purple-300">Alvo</span>
                                </div>

                                <!-- CAC Reduction -->
                                <div
                                    class="absolute right-[10%] top-[15%] bg-gray-800/80 rounded-lg p-3 w-16 h-16 flex flex-col items-center justify-center floating border border-green-400/30">
                                    <i class="fas fa-dollar-sign text-2xl text-green-400"></i>
                                    <span class="text-xs mt-1 text-green-300">CAC ↓</span>
                                </div>

                                <!-- Error Fix -->
                                <div
                                    class="absolute left-[20%] bottom-[20%] bg-gray-800/80 rounded-lg p-3 w-16 h-16 flex flex-col items-center justify-center floating-3 border border-yellow-400/30">
                                    <div class="relative">
                                        <i class="fas fa-exclamation-triangle text-2xl text-yellow-400 opacity-30"></i>
                                        <i class="fas fa-check absolute inset-0 text-2xl text-green-400"></i>
                                    </div>
                                    <span class="text-xs mt-1 text-yellow-300">Corrigido</span>
                                </div>

                                <!-- Audience Radar -->
                                <div
                                    class="absolute right-[20%] bottom-[25%] bg-gray-800/80 rounded-lg p-3 w-16 h-16 flex flex-col items-center justify-center floating-2 border border-blue-400/30">
                                    <i class="fas fa-broadcast-tower text-2xl text-blue-400"></i>
                                    <span class="text-xs mt-1 text-blue-300">Público</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <script>
                        // Smoother animation for adjusting graph bar
                        document.addEventListener('DOMContentLoaded', function () {
                            const adjustingBar = document.querySelector('.graph-bar.adjusting');

                            function animateBar() {
                                adjustingBar.animate([
                                    { height: '40px', background: 'linear-gradient(to top, #f44336, #ff9800)' },
                                    { height: '70px', background: 'linear-gradient(to top, #ff9800, #ffeb3b)' },
                                    { height: '40px', background: 'linear-gradient(to top, #f44336, #ff9800)' }
                                ], {
                                    duration: 2000,
                                    easing: 'ease-in-out',
                                    iterations: Infinity
                                });
                            }
                            animateBar();
                        });
                    </script>
                </div>
            </div>

            <!-- Tab 3 -->
            <div class="tab-content hidden" data-content="tab3">
                <div class="grid gap-10 lg:grid-cols-2 items-center">
                    <div>
                        <span
                            class="inline-block px-3 py-2 text-sm mb-3 tag-gradient text-gradient-main text-gray-300">Clareza
                            Estratégica</span>
                        <h3 class="text-3xl md:text-4xl font-semibold text-gradient-main animate-glow">Entenda o que
                            funciona. Aja
                            com segurança.</h3>
                        <p class="mt-4 text-gray-600 dark:text-white/50">Na ROIGem, você para de depender de achismos ou
                            relatórios confusos.
                            Entregamos dashboards simples, relatórios quinzenais e um plano estratégico que traduz seus
                            dados em
                            ações práticas e seguras para sua equipe ou agência aplicar.</p>
                        <button
                            class="mt-6 inline-flex items-center px-6 py-3 text-sm font-medium rounded-full bg-pink-500/20 text-pink-400 transition-all duration-300 hover:bg-pink-500/30 hover:scale-105">
                            Ver Soluções
                        </button>
                    </div>
                    <!-- Main Graph Container -->
                    <div
                        class="relative w-full max-w-4xl mx-auto p-6 md:p-10 h-[400px] rounded-2xl shadow-xl bg-gradient-to-br from-slate-900 to-gray-900 text-white overflow-hidden hidden md:flex">
                        <!-- Header -->
                        <div class="flex justify-between items-center px-4 mb-2">
                            <div class="flex space-x-2">
                                <div class="w-3 h-3 rounded-full bg-red-500"></div>
                                <div class="w-3 h-3 rounded-full bg-yellow-400"></div>
                                <div class="w-3 h-3 rounded-full bg-green-400"></div>
                            </div>
                            <h4 class="text-xs tracking-widest text-gray-400">ROIGEM ANALYTICS</h4>
                            <span class="text-xs font-semibold text-pink-400">LIVE DATA</span>
                        </div>

                        <!-- Graph Area -->
                        <div class="relative w-full h-full">
                            <svg viewBox="0 0 500 200" class="w-full h-full absolute inset-0">
                                <!-- Grid lines -->
                                <g stroke="#334155" stroke-width="1" stroke-dasharray="5,5">
                                    <line x1="0" y1="40" x2="500" y2="40" />
                                    <line x1="0" y1="80" x2="500" y2="80" />
                                    <line x1="0" y1="120" x2="500" y2="120" />
                                    <line x1="0" y1="160" x2="500" y2="160" />
                                </g>

                                <!-- ROI Path -->
                                <path d="M50,160 C100,120 150,140 200,100 C250,60 300,80 350,40 C400,20 450,60 480,40"
                                    stroke="#ec4899" stroke-width="3" fill="none" stroke-linecap="round"
                                    stroke-dasharray="1000" stroke-dashoffset="1000"
                                    style="animation: draw 2s ease-out forwards 0.2s;" />

                                <!-- CAC Path -->
                                <path d="M50,140 C100,100 150,120 200,80 C250,40 300,60 350,20 C400,40 450,80 480,60"
                                    stroke="#a855f7" stroke-width="3" fill="none" stroke-linecap="round"
                                    stroke-dasharray="1000" stroke-dashoffset="1000"
                                    style="animation: draw 2s ease-out forwards 0.4s;" />
                            </svg>

                            <!-- Labels -->
                            <div class="absolute top-2 left-4 text-xs text-white">
                                <span class="text-pink-400">● ROI</span>
                                <span class="text-purple-400 ml-4">● CAC</span>
                            </div>

                            <!-- Indicators -->
                            <div class="absolute bottom-4 left-4 flex gap-4 text-xs py-4">
                                <div class="bg-gray-800/80 px-2 py-1 rounded text-pink-400">▲ 68% ROI</div>
                                <div class="bg-gray-800/80 px-2 py-1 rounded text-purple-400">▼ 22% CAC</div>
                            </div>

                            <!-- Months -->
                            <div
                                class="absolute bottom-1 left-4 right-4 flex justify-between text-xs text-gray-400 px-4">
                                <span>Jan</span><span>Mar</span><span>May</span><span>Jul</span><span>Sep</span><span>Nov</span>
                            </div>
                        </div>
                    </div>

                    <!-- Animation keyframe -->
                    <style>
                        @keyframes draw {
                            from {
                                stroke-dashoffset: 1000;
                                opacity: 0;
                            }

                            to {
                                stroke-dashoffset: 0;
                                opacity: 1;
                            }
                        }
                    </style>

                </div>
            </div>
        </div>
    </div>

    <!-- Script das Tabs -->
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const tabs = document.querySelectorAll('#tabTriggers button');
            const contents = document.querySelectorAll('.tab-content');

            tabs.forEach(tab => {
                tab.addEventListener('click', () => {
                    // Remove active state from all tabs
                    tabs.forEach(btn => {
                        btn.classList.remove('bg-pink-500/20', 'text-pink-400', 'hover:bg-pink-500/30');
                        btn.classList.add('bg-gray-100', 'dark:bg-white/10', 'text-gray-700', 'dark:text-white/70');
                    });

                    // Add active state to clicked tab
                    tab.classList.remove('bg-gray-100', 'dark:bg-white/10', 'text-gray-700', 'dark:text-white/70');
                    tab.classList.add('bg-pink-500/20', 'text-pink-400', 'hover:bg-pink-500/30');

                    // Hide all content
                    contents.forEach(content => content.classList.add('hidden'));

                    // Show selected content
                    const target = tab.getAttribute('data-tab');
                    document.querySelector(`[data-content="${target}"]`).classList.remove('hidden');
                });
            });
        });
    </script>
</section>