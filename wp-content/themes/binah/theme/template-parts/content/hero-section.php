<!-- Hero Section - Binah Landing Page -->
<section class="min-h-screen flex items-center justify-center px-4 py-16 relative bg-gradient-to-br from-cosmic-deep via-cosmic-violet to-cosmic-deep overflow-hidden">
  <!-- Stellar Grid Background -->
  <div class="absolute inset-0 opacity-10 pointer-events-none">
    <div class="grid grid-cols-8 md:grid-cols-12 gap-2 md:gap-4 h-full">
      <?php for ($i = 0; $i < 96; $i++): ?>
        <div class="border border-cosmic-ethereal/20 rounded-sm"></div>
      <?php endfor; ?>
    </div>
  </div>

  <div class="container mx-auto text-center relative z-10 max-w-4xl">
    <!-- Logo/Brand -->
    <div class="mb-6 md:mb-8 animate-fade-in-up">
      <div class="inline-flex items-center gap-2 md:gap-3 mb-4 md:mb-6">
        <div class="w-10 h-10 md:w-12 md:h-12 bg-gradient-to-br from-cosmic-ethereal to-cosmic-light rounded-full flex items-center justify-center animate-glow-pulse">
          <!-- Ícone Brain (SVG) -->
          <svg class="w-5 h-5 md:w-6 md:h-6 text-cosmic-deep" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M17 7a5 5 0 0 0-10 0v10a5 5 0 0 0 10 0V7z"/></svg>
        </div>
        <h1 class="text-2xl md:text-3xl font-fraunces font-bold text-white">Binah</h1>
      </div>
    </div>

    <!-- Main Headline -->
    <div class="mb-8 md:mb-12 animate-fade-in-up" style="animation-delay: 0.3s;">
      <h2 class="text-3xl sm:text-4xl md:text-6xl lg:text-7xl font-fraunces font-bold text-white leading-tight mb-4 md:mb-6">
        Desbloqueie o <span class="text-transparent bg-gradient-to-r from-cosmic-ethereal to-cosmic-light bg-clip-text">potencial real</span> do seu negócio
      </h2>
      <p class="text-lg sm:text-xl md:text-2xl font-inter text-gray-300 leading-relaxed px-2">
        com clareza estratégica, estrutura leve e inteligência artificial aplicada.
      </p>
    </div>

    <!-- Subtitle -->
    <div class="mb-8 md:mb-12 animate-fade-in-up" style="animation-delay: 0.6s;">
      <p class="text-base md:text-lg font-inter text-gray-400 leading-relaxed px-2">
        Uma sessão de 90 minutos para transformar caos em ordem, travas em oportunidades 
        e ideias em sistemas que funcionam — <span class="text-cosmic-solar">sem fórmulas, sem exageros, sem perder sua alma.</span>
      </p>
    </div>

    <!-- CTA Button -->
    <div class="mb-12 md:mb-16 animate-fade-in-up flex justify-center" style="animation-delay: 0.9s;">
      <button 
        type="button"
        class="bg-gradient-to-r from-cosmic-ethereal to-cosmic-light text-cosmic-deep hover:from-cosmic-light hover:to-cosmic-ethereal font-space font-semibold text-base md:text-lg px-8 md:px-12 py-4 md:py-6 rounded-full shadow-2xl hover:shadow-cosmic-ethereal/50 transition-all duration-300 transform hover:scale-105 w-full sm:w-auto flex items-center justify-center gap-2"
        onclick="document.getElementById('lead-modal').classList.remove('hidden');"
      >
        <!-- Ícone Sparkles (SVG) -->
        <svg class="w-4 h-4 md:w-5 md:h-5 mr-2" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M12 2v2m0 16v2m10-10h-2M4 12H2m15.07-7.07l-1.41 1.41M6.34 17.66l-1.41 1.41m12.02 0l-1.41-1.41M6.34 6.34L4.93 4.93"/></svg>
        Agende sua Sessão de Clareza
      </button>
    </div>

    <!-- Features -->
    <div class="animate-fade-in-up" style="animation-delay: 1.2s;">
      <div class="flex flex-col sm:flex-row items-center justify-center gap-4 sm:gap-8 text-sm font-space text-gray-400">
        <div class="flex items-center gap-2">
          <div class="w-2 h-2 bg-cosmic-ethereal rounded-full"></div>
          <span>Sessão 1:1</span>
        </div>
        <div class="flex items-center gap-2">
          <div class="w-2 h-2 bg-cosmic-light rounded-full"></div>
          <span>Mapa Visual</span>
        </div>
        <div class="flex items-center gap-2">
          <div class="w-2 h-2 bg-cosmic-radiant rounded-full"></div>
          <span>Diagnóstico Estratégico com IA</span>
        </div>
      </div>
    </div>
  </div>
</section> 