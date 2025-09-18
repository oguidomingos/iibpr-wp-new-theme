<!-- Transition Section 2 - Binah Landing Page -->
<section class="bg-cosmic-deep py-16 md:py-24 px-4 relative">
  <!-- Fundo preto translúcido com camadas -->
  <div class="absolute inset-0 bg-black/80">
    <!-- Partículas flutuantes -->
    <div class="absolute inset-0">
      <?php for ($i = 0; $i < 30; $i++): ?>
        <div class="absolute rounded-full opacity-60 <?php echo ($i % 3 === 0) ? 'w-1 h-1 bg-cosmic-ethereal' : (($i % 3 === 1) ? 'w-0.5 h-0.5 bg-cosmic-light' : 'w-1.5 h-1.5 bg-cosmic-radiant'); ?>" style="left: <?php echo 10 + ($i * 2.8); ?>%; top: <?php echo 15 + ($i * 2.5); ?>%; animation: float <?php echo 8 + ($i * 0.3); ?>s ease-in-out infinite; animation-delay: <?php echo $i * 0.2; ?>s;"></div>
      <?php endfor; ?>
    </div>
    <!-- Rede de conexões - linhas animadas -->
    <div class="absolute inset-0">
      <svg class="w-full h-full opacity-30" viewBox="0 0 1200 800">
        <path d="M200,200 Q400,150 600,200 T1000,250" stroke="rgba(167, 240, 186, 0.6)" stroke-width="1" fill="none" class="animate-pulse" style="animation-duration:4s" />
        <path d="M150,400 Q350,350 550,400 T950,450" stroke="rgba(156, 187, 255, 0.6)" stroke-width="1" fill="none" class="animate-pulse" style="animation-duration:5s; animation-delay:1s" />
        <path d="M100,600 Q300,550 500,600 T900,650" stroke="rgba(234, 211, 255, 0.6)" stroke-width="1" fill="none" class="animate-pulse" style="animation-duration:6s; animation-delay:2s" />
        <line x1="300" y1="200" x2="250" y2="400" stroke="rgba(167, 240, 186, 0.3)" stroke-width="1" class="animate-pulse" />
        <line x1="600" y1="200" x2="550" y2="400" stroke="rgba(156, 187, 255, 0.3)" stroke-width="1" class="animate-pulse" />
        <line x1="550" y1="400" x2="500" y2="600" stroke="rgba(234, 211, 255, 0.3)" stroke-width="1" class="animate-pulse" />
      </svg>
    </div>
    <!-- Símbolo geométrico central -->
    <div class="absolute inset-0 flex items-center justify-center">
      <div class="relative">
        <div class="w-32 h-32 border border-cosmic-ethereal/30 rotate-0 animate-spin" style="clip-path: polygon(50% 0%, 93.3% 25%, 93.3% 75%, 50% 100%, 6.7% 75%, 6.7% 25%); animation-duration: 20s;"></div>
        <div class="absolute inset-4 border border-cosmic-light/40 rotate-12 animate-spin" style="clip-path: polygon(50% 0%, 93.3% 25%, 93.3% 75%, 50% 100%, 6.7% 75%, 6.7% 25%); animation-duration: 15s; animation-direction: reverse;"></div>
        <div class="absolute inset-8 border border-cosmic-radiant/50 rotate-24 animate-spin" style="clip-path: polygon(50% 0%, 93.3% 25%, 93.3% 75%, 50% 100%, 6.7% 75%, 6.7% 25%); animation-duration: 10s;"></div>
      </div>
    </div>
  </div>
  <div class="container mx-auto max-w-6xl relative z-10">
    <!-- Texto de narrativa principal -->
    <div class="text-center mb-16 px-8">
      <div class="space-y-8">
        <p class="text-2xl md:text-3xl lg:text-4xl font-fraunces italic text-cosmic-ethereal leading-relaxed">
          "Enquanto o mundo acelera a criação de soluções sem alma,<br />
          nós paramos para redesenhar a inteligência com ética."
        </p>
        <p class="text-xl md:text-2xl lg:text-3xl font-fraunces text-cosmic-light">
          A IA não é o fim da criatividade — é a oportunidade de organizá-la.
        </p>
      </div>
    </div>
    <!-- Blocos de transformação -->
    <div class="grid md:grid-cols-3 gap-8 mb-16 px-8">
      <div class="backdrop-blur-lg bg-white/10 border border-cosmic-light/20 rounded-2xl shadow-2xl p-6 text-center">
        <p class="text-lg font-inter text-white leading-relaxed">
          Em vez de <span class="text-gray-400 line-through">mais tarefas</span>,<br />
          <span class="text-cosmic-ethereal font-semibold">criamos sistemas</span>.
        </p>
      </div>
      <div class="backdrop-blur-lg bg-white/10 border border-cosmic-light/20 rounded-2xl shadow-2xl p-6 text-center">
        <p class="text-lg font-inter text-white leading-relaxed">
          Em vez de <span class="text-gray-400 line-through">mais conteúdo</span>,<br />
          <span class="text-cosmic-light font-semibold">ativamos canais certos</span>.
        </p>
      </div>
      <div class="backdrop-blur-lg bg-white/10 border border-cosmic-light/20 rounded-2xl shadow-2xl p-6 text-center">
        <p class="text-lg font-inter text-white leading-relaxed">
          Em vez de <span class="text-gray-400 line-through">mais esforço</span>,<br />
          <span class="text-cosmic-radiant font-semibold">ativamos alinhamento certo</span>.
        </p>
      </div>
    </div>
    <!-- Palavras-chave animadas (estático para WP) -->
    <div class="text-center mb-16 px-8">
      <div class="flex justify-center items-center space-x-8 md:space-x-16">
        <div class="transition-all duration-1000 transform text-2xl md:text-3xl lg:text-4xl text-cosmic-solar scale-110 animate-glow-pulse font-space font-bold cursor-pointer" style="text-shadow: 0 0 30px rgba(255, 231, 122, 0.8);">Estratégia</div>
        <div class="transition-all duration-1000 transform text-xl md:text-2xl text-gray-400 scale-100 font-space font-bold cursor-pointer">IA</div>
        <div class="transition-all duration-1000 transform text-xl md:text-2xl text-gray-400 scale-100 font-space font-bold cursor-pointer">Consciência</div>
      </div>
      <!-- Linhas de conexão entre palavras -->
      <div class="flex justify-center items-center mt-4">
        <div class="flex items-center space-x-4">
          <div class="h-px w-16 bg-gradient-to-r from-cosmic-solar to-cosmic-ethereal"></div>
          <div class="h-px w-16 bg-gradient-to-r from-gray-600 to-gray-500"></div>
          <div class="h-px w-16 bg-gradient-to-r from-gray-600 to-gray-500"></div>
        </div>
      </div>
    </div>
    <!-- Chamada final -->
    <div class="text-center animate-fade-in-up px-8" style="animation-delay: 2s;">
      <div class="backdrop-blur-sm bg-gradient-to-br from-cosmic-deep/50 to-cosmic-violet/50 border border-cosmic-solar/30 rounded-3xl p-8 max-w-4xl mx-auto shadow-2xl">
        <p class="text-xl md:text-2xl font-inter text-cosmic-ethereal leading-relaxed mb-4">
          E é isso que acontece na Sessão de Clareza:
        </p>
        <p class="text-2xl md:text-3xl lg:text-4xl font-fraunces font-bold text-transparent bg-gradient-to-r from-cosmic-solar via-cosmic-radiant to-cosmic-light bg-clip-text">
          Sua inteligência, sua missão e sua entrega se alinham.
        </p>
      </div>
    </div>
  </div>
</section> 