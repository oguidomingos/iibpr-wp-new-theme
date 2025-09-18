<!-- Transition Section 3 - Binah Landing Page -->
<section class="bg-cosmic-deep py-16 md:py-24 px-4 relative">
  <!-- Fundo escuro com mapa estelar -->
  <div class="absolute inset-0 bg-black">
    <!-- Constelações -->
    <div class="absolute inset-0">
      <?php for ($i = 0; $i < 50; $i++): ?>
        <div class="absolute rounded-full bg-cosmic-ethereal opacity-60 <?php echo ($i % 4 === 0) ? 'w-1 h-1' : (($i % 4 === 1) ? 'w-0.5 h-0.5' : (($i % 4 === 2) ? 'w-1.5 h-1.5' : 'w-2 h-2')); ?>" style="left: <?php echo 5 + ($i * 1.8); ?>%; top: <?php echo 10 + ($i * 1.5); ?>%; animation: float <?php echo 6 + ($i * 0.1); ?>s ease-in-out infinite; animation-delay: <?php echo $i * 0.1; ?>s;"></div>
      <?php endfor; ?>
    </div>
    <!-- Linhas conectadas -->
    <div class="absolute inset-0 opacity-40">
      <svg class="w-full h-full" viewBox="0 0 1200 800">
        <path d="M100,150 Q300,100 500,150 T900,200" stroke="rgba(167, 240, 186, 0.6)" stroke-width="0.5" fill="none" class="animate-pulse" style="animation-duration:4s" />
        <path d="M150,300 Q350,250 550,300 T950,350" stroke="rgba(156, 187, 255, 0.6)" stroke-width="0.5" fill="none" class="animate-pulse" style="animation-duration:5s; animation-delay:1s" />
        <path d="M50,450 Q250,400 450,450 T850,500" stroke="rgba(234, 211, 255, 0.6)" stroke-width="0.5" fill="none" class="animate-pulse" style="animation-duration:6s; animation-delay:2s" />
        <?php for ($i = 0; $i < 8; $i++): ?>
          <line x1="<?php echo 200 + $i * 100; ?>" y1="150" x2="<?php echo 180 + $i * 100; ?>" y2="300" stroke="rgba(255, 231, 122, 0.4)" stroke-width="0.5" style="opacity:0.5; stroke-dasharray:5,5;" />
        <?php endfor; ?>
      </svg>
    </div>
    <!-- Animação do labirinto -->
    <div class="absolute inset-0 flex items-center justify-center opacity-30">
      <div class="relative w-96 h-96">
        <svg class="w-full h-full" viewBox="0 0 400 400">
          <path d="M50,50 L350,50 L350,350 L50,350 Z M100,100 L300,100 L300,300 L100,300 Z M150,150 L250,150 L250,250 L150,250 Z" stroke="rgba(167, 240, 186, 0.4)" stroke-width="2" fill="none" stroke-dasharray="800" stroke-dashoffset="0" class="transition-all duration-100" />
          <path d="M50,50 L200,50 L200,200 L200,200 L350,200 L350,350" stroke="rgba(255, 231, 122, 0.8)" stroke-width="3" fill="none" stroke-dasharray="500" stroke-dashoffset="0" class="transition-all duration-100" style="filter: drop-shadow(0 0 10px rgba(255, 231, 122, 0.5));" />
        </svg>
        <div class="absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 w-4 h-4 bg-cosmic-solar rounded-full animate-glow-pulse" style="box-shadow: 0 0 20px rgba(255, 231, 122, 0.8);"></div>
      </div>
    </div>
  </div>
  <div class="container mx-auto max-w-6xl relative z-10">
    <!-- Storytelling principal -->
    <div class="text-center mb-16 px-8">
      <div class="space-y-12">
        <div class="space-y-6">
          <p class="text-2xl md:text-3xl lg:text-4xl font-fraunces text-cosmic-ethereal leading-relaxed">
            "Seu negócio é como um <span class="text-cosmic-solar font-bold">sistema vivo</span>.<br />
            Mas se não há clareza estrutural, ele <span class="text-cosmic-radiant animate-pulse">implode</span>."
          </p>
          <p class="text-xl md:text-2xl font-inter text-cosmic-light leading-relaxed">
            A maioria dos profissionais atua como se estivessem apagando incêndios<br />
            — e não operando uma <span class="text-cosmic-radiant font-semibold">arquitetura de valor</span>.
          </p>
        </div>
        <div class="h-px w-full bg-gradient-to-r from-transparent via-cosmic-ethereal/50 to-transparent"></div>
        <div class="space-y-6">
          <p class="text-2xl md:text-3xl lg:text-4xl font-fraunces text-white leading-relaxed">
            "Na <span class="text-cosmic-solar font-bold">Sessão de Clareza Binah</span>, entregamos um mapa."
          </p>
          <p class="text-xl md:text-2xl font-inter text-cosmic-light leading-relaxed">
            Um <span class="text-cosmic-ethereal font-semibold">mapa invisível</span> que te mostra:
          </p>
        </div>
      </div>
    </div>
    <!-- Os três pontos do mapa -->
    <div class="grid md:grid-cols-3 gap-8 mb-16 px-8">
      <div class="backdrop-blur-lg bg-white/10 border border-cosmic-light/20 rounded-2xl shadow-2xl p-8 text-center">
        <div class="w-12 h-12 mx-auto mb-4 rounded-full bg-cosmic-radiant/20 border-2 border-cosmic-radiant flex items-center justify-center">
          <div class="w-2 h-2 bg-cosmic-radiant rounded-full animate-pulse"></div>
        </div>
        <p class="text-lg md:text-xl font-space text-cosmic-radiant font-semibold mb-2">Onde está o ruído</p>
        <p class="text-sm text-gray-300">Os pontos de atrito que drenam sua energia</p>
      </div>
      <div class="backdrop-blur-lg bg-white/10 border border-cosmic-light/20 rounded-2xl shadow-2xl p-8 text-center">
        <div class="w-12 h-12 mx-auto mb-4 rounded-full bg-cosmic-solar/20 border-2 border-cosmic-solar flex items-center justify-center">
          <div class="w-2 h-2 bg-cosmic-solar rounded-full animate-glow-pulse"></div>
        </div>
        <p class="text-lg md:text-xl font-space text-cosmic-solar font-semibold mb-2">Onde nasce a potência</p>
        <p class="text-sm text-gray-300">Seus pontos únicos de força e vantagem</p>
      </div>
      <div class="backdrop-blur-lg bg-white/10 border border-cosmic-light/20 rounded-2xl shadow-2xl p-8 text-center">
        <div class="w-12 h-12 mx-auto mb-4 rounded-full bg-cosmic-light/20 border-2 border-cosmic-light flex items-center justify-center">
          <div class="w-2 h-2 bg-cosmic-light rounded-full animate-pulse"></div>
        </div>
        <p class="text-lg md:text-xl font-space text-cosmic-light font-semibold mb-2">Onde aplicar inteligência</p>
        <p class="text-sm text-gray-300">As alavancas certas para maximizar resultados</p>
      </div>
    </div>
    <!-- CTA central -->
    <div class="flex justify-center px-8">
      <div class="backdrop-blur-md bg-gradient-to-br from-cosmic-deep/40 to-cosmic-violet/40 border border-cosmic-ethereal/30 rounded-3xl p-12 text-center max-w-2xl shadow-2xl">
        <div class="space-y-6">
          <h3 class="text-2xl md:text-3xl font-fraunces text-white font-bold">Seu mapa está esperando por você</h3>
          <p class="text-lg text-cosmic-light">Transforme a complexidade em clareza estratégica</p>
          <button type="button" class="bg-gradient-to-r from-cosmic-solar to-cosmic-radiant text-black font-space font-bold text-lg px-12 py-4 rounded-full hover:scale-105 transition-all duration-300 shadow-lg" style="box-shadow: 0 10px 30px rgba(255, 231, 122, 0.3);">Quero meu Mapa de Clareza</button>
        </div>
      </div>
    </div>
  </div>
</section> 