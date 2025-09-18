<!-- Transition Section 4 - Binah Landing Page -->
<section class="bg-cosmic-deep py-16 md:py-24 px-4 relative">
  <!-- Fundo com gradiente dramático -->
  <div class="absolute inset-0 bg-gradient-to-br from-cosmic-deep via-cosmic-violet to-cosmic-ethereal">
    <!-- Partículas flutuantes -->
    <div class="absolute inset-0">
      <?php for ($i = 0; $i < 30; $i++): ?>
        <div class="absolute rounded-full <?php echo ($i % 2 === 0) ? 'bg-cosmic-radiant/30' : 'bg-cosmic-ethereal/30'; ?> <?php echo ($i % 4 === 0) ? 'w-1 h-1' : (($i % 4 === 1) ? 'w-0.5 h-0.5' : (($i % 4 === 2) ? 'w-2 h-2' : 'w-1.5 h-1.5')); ?>" style="left: <?php echo 10 + ($i * 2.5); ?>%; top: <?php echo 15 + ($i * 2); ?>%; animation: float <?php echo 4 + ($i * 0.1); ?>s ease-in-out infinite; animation-delay: <?php echo $i * 0.2; ?>s;"></div>
      <?php endfor; ?>
    </div>
    <!-- Linha divisória animada no centro -->
    <div class="absolute left-1/2 top-0 bottom-0 w-px opacity-50">
      <div class="w-full bg-gradient-to-b from-transparent via-white to-transparent h-full"></div>
    </div>
  </div>
  <div class="container mx-auto max-w-6xl relative z-10">
    <!-- Narrativa introdutória -->
    <div class="text-center mb-20">
      <h2 class="text-4xl md:text-5xl lg:text-6xl font-fraunces text-white font-bold mb-8 leading-tight">
        A <span class="text-cosmic-solar">Escolha</span>
      </h2>
      <div class="space-y-6 max-w-4xl mx-auto">
        <p class="text-2xl md:text-3xl font-fraunces text-cosmic-light leading-relaxed">
          "Todo avanço começa com uma <span class="text-white font-bold">escolha</span>."
        </p>
        <p class="text-xl md:text-2xl font-inter text-gray-300">
          A escolha de <span class="text-cosmic-radiant">parar</span>.<br />
          A escolha de <span class="text-cosmic-ethereal">ver</span>.<br />
          A escolha de <span class="text-cosmic-solar">redesenhar</span> sua estrutura.
        </p>
      </div>
    </div>
    <!-- Dois caminhos visuais -->
    <div class="grid md:grid-cols-2 gap-12 mb-20">
      <!-- Caminho 1 - Barulho -->
      <div class="relative">
        <div class="backdrop-blur-sm bg-cosmic-radiant/10 border border-cosmic-radiant/30 rounded-3xl p-8 hover:bg-cosmic-radiant/20 transition-all duration-500">
          <div class="text-center mb-8">
            <div class="w-16 h-16 mx-auto mb-4 rounded-full bg-cosmic-radiant/20 border-2 border-cosmic-radiant flex items-center justify-center">
              <div class="text-3xl">🌪️</div>
            </div>
            <h3 class="text-2xl font-fraunces text-cosmic-radiant font-bold mb-6">Caminho 1</h3>
          </div>
          <div class="space-y-4">
            <div class="flex items-center gap-3 p-3 bg-cosmic-radiant/10 rounded-lg border border-cosmic-radiant/20">
              <div class="w-2 h-2 bg-cosmic-radiant rounded-full animate-pulse"></div>
              <span class="text-cosmic-radiant font-space text-lg">Barulho</span>
            </div>
            <div class="flex items-center gap-3 p-3 bg-cosmic-radiant/10 rounded-lg border border-cosmic-radiant/20">
              <div class="w-2 h-2 bg-cosmic-radiant rounded-full animate-pulse"></div>
              <span class="text-cosmic-radiant font-space text-lg">Repetição</span>
            </div>
            <div class="flex items-center gap-3 p-3 bg-cosmic-radiant/10 rounded-lg border border-cosmic-radiant/20">
              <div class="w-2 h-2 bg-cosmic-radiant rounded-full animate-pulse"></div>
              <span class="text-cosmic-radiant font-space text-lg">Exaustão</span>
            </div>
            <div class="flex items-center gap-3 p-3 bg-cosmic-radiant/10 rounded-lg border border-cosmic-radiant/20">
              <div class="w-2 h-2 bg-cosmic-radiant rounded-full animate-pulse"></div>
              <span class="text-cosmic-radiant font-space text-lg">Scripts</span>
            </div>
            <div class="flex items-center gap-3 p-3 bg-cosmic-radiant/10 rounded-lg border border-cosmic-radiant/20">
              <div class="w-2 h-2 bg-cosmic-radiant rounded-full animate-pulse"></div>
              <span class="text-cosmic-radiant font-space text-lg">IA rasa</span>
            </div>
          </div>
        </div>
        <div class="absolute inset-0 rounded-3xl bg-cosmic-radiant/5 blur-sm pointer-events-none"></div>
      </div>
      <!-- Caminho 2 - Clareza -->
      <div class="relative">
        <div class="backdrop-blur-sm bg-cosmic-ethereal/10 border border-cosmic-ethereal/30 rounded-3xl p-8 hover:bg-cosmic-ethereal/20 transition-all duration-500 hover:scale-105">
          <div class="text-center mb-8">
            <div class="w-16 h-16 mx-auto mb-4 rounded-full bg-cosmic-ethereal/20 border-2 border-cosmic-ethereal flex items-center justify-center animate-glow-pulse">
              <div class="text-3xl">🌟</div>
            </div>
            <h3 class="text-2xl font-fraunces text-cosmic-ethereal font-bold mb-6">Caminho 2</h3>
          </div>
          <div class="space-y-4">
            <div class="flex items-center gap-3 p-3 bg-cosmic-ethereal/10 rounded-lg border border-cosmic-ethereal/20 hover:bg-cosmic-ethereal/20 transition-all duration-300">
              <div class="w-2 h-2 bg-cosmic-ethereal rounded-full animate-glow-pulse"></div>
              <span class="text-white font-space text-lg font-medium">Clareza</span>
            </div>
            <div class="flex items-center gap-3 p-3 bg-cosmic-ethereal/10 rounded-lg border border-cosmic-ethereal/20 hover:bg-cosmic-ethereal/20 transition-all duration-300">
              <div class="w-2 h-2 bg-cosmic-ethereal rounded-full animate-glow-pulse"></div>
              <span class="text-white font-space text-lg font-medium">Estrutura</span>
            </div>
            <div class="flex items-center gap-3 p-3 bg-cosmic-ethereal/10 rounded-lg border border-cosmic-ethereal/20 hover:bg-cosmic-ethereal/20 transition-all duration-300">
              <div class="w-2 h-2 bg-cosmic-ethereal rounded-full animate-glow-pulse"></div>
              <span class="text-white font-space text-lg font-medium">Inteligência aplicada</span>
            </div>
            <div class="flex items-center gap-3 p-3 bg-cosmic-ethereal/10 rounded-lg border border-cosmic-ethereal/20 hover:bg-cosmic-ethereal/20 transition-all duration-300">
              <div class="w-2 h-2 bg-cosmic-ethereal rounded-full animate-glow-pulse"></div>
              <span class="text-white font-space text-lg font-medium">Posicionamento com essência</span>
            </div>
            <div class="flex items-center gap-3 p-3 bg-cosmic-ethereal/10 rounded-lg border border-cosmic-ethereal/20 hover:bg-cosmic-ethereal/20 transition-all duration-300">
              <div class="w-2 h-2 bg-cosmic-ethereal rounded-full animate-glow-pulse"></div>
              <span class="text-white font-space text-lg font-medium">IA com alma</span>
            </div>
          </div>
        </div>
        <div class="absolute inset-0 rounded-3xl bg-cosmic-ethereal/5 blur-md pointer-events-none animate-glow-pulse"></div>
      </div>
    </div>
    <!-- Seta de transição -->
    <div class="flex justify-center mb-12">
      <svg class="w-12 h-12 text-cosmic-solar animate-float" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M5 12h14M13 18l6-6-6-6"/></svg>
    </div>
    <!-- Mensagem final -->
    <div class="text-center mb-16">
      <p class="text-2xl md:text-3xl lg:text-4xl font-fraunces text-white leading-relaxed mb-8">
        "Você não precisa de mais <span class="text-cosmic-radiant line-through">promessas</span>.<br />
        Você precisa de <span class="text-cosmic-ethereal font-bold">estrutura com alma</span>."
      </p>
    </div>
    <!-- CTA Final -->
    <div class="flex justify-center">
      <div class="backdrop-blur-lg bg-white/10 border border-cosmic-light/20 rounded-2xl shadow-2xl p-12 text-center max-w-2xl">
        <button type="button" class="bg-gradient-to-r from-cosmic-ethereal to-cosmic-light text-cosmic-deep hover:from-cosmic-light hover:to-cosmic-ethereal font-space font-bold text-xl px-16 py-8 rounded-full shadow-2xl hover:shadow-cosmic-ethereal/50 transition-all duration-300 transform hover:scale-105 animate-glow-pulse">SIM, quero destravar minha clareza agora</button>
      </div>
    </div>
  </div>
</section> 