<!-- Transition Section - Binah Landing Page -->
<section class="bg-cosmic-deep min-h-screen flex items-center justify-center px-4 py-16 relative bg-gradient-to-br from-cosmic-deep via-cosmic-violet to-cosmic-deep overflow-hidden">
  <!-- Enhanced fluid dark gradient background -->
  <div class="absolute inset-0 bg-gradient-to-br from-cosmic-violet via-cosmic-deep to-black">
    <!-- Improved flowing veil -->
    <div class="absolute inset-0 opacity-30 md:opacity-40" style="background: radial-gradient(ellipse 800px 400px at 30% 40%, rgba(167, 240, 186, 0.15) 0%, rgba(156, 187, 255, 0.08) 30%, transparent 70%), radial-gradient(ellipse 600px 300px at 70% 60%, rgba(234, 211, 255, 0.12) 0%, rgba(255, 232, 122, 0.06) 40%, transparent 80%); animation: float 12s ease-in-out infinite;"></div>
    <!-- Mystical particles -->
    <div class="absolute inset-0">
      <?php for ($i = 0; $i < 15; $i++): ?>
        <div class="absolute rounded-full animate-float <?php echo ($i % 4 === 0) ? 'w-1.5 h-1.5 md:w-2 md:h-2 bg-cosmic-ethereal/30' : (($i % 4 === 1) ? 'w-0.5 h-0.5 md:w-1 md:h-1 bg-cosmic-light/40' : (($i % 4 === 2) ? 'w-1 h-1 md:w-1.5 md:h-1.5 bg-cosmic-radiant/25' : 'w-0.5 h-0.5 bg-cosmic-solar/35')); ?>" style="left: <?php echo 15 + ($i * 4.5); ?>%; top: <?php echo 20 + ($i * 3.8); ?>%; animation-delay: <?php echo $i * 0.7; ?>s; animation-duration: <?php echo 6 + ($i * 0.4); ?>s;"></div>
      <?php endfor; ?>
    </div>
  </div>

  <div class="container mx-auto max-w-4xl relative z-10">
    <!-- Opening quote -->
    <div class="text-center mb-12 md:mb-20 px-4">
      <blockquote class="text-xl sm:text-2xl md:text-3xl lg:text-4xl font-fraunces italic text-cosmic-ethereal leading-relaxed">
        "Você vive num mundo que premia o barulho e penaliza a clareza.<br class="hidden sm:block" />
        Mas o que constrói futuro é <span class="text-cosmic-radiant font-semibold">visão</span>, e não volume."
      </blockquote>
    </div>
    <!-- Animated central text (estático para WordPress) -->
    <div class="text-center min-h-[120px] md:min-h-[200px] flex items-center justify-center px-4">
      <div class="relative w-full">
        <div class="absolute inset-0 flex items-center justify-center w-full opacity-100 scale-100 text-2xl sm:text-3xl md:text-4xl lg:text-5xl font-fraunces text-transparent bg-gradient-to-r from-cosmic-ethereal to-cosmic-light bg-clip-text">
          <span class="text-center w-full px-2">Ou talvez… clareza.</span>
        </div>
      </div>
    </div>
    <!-- Final transition text -->
    <div class="text-center mt-12 md:mt-16 animate-fade-in-up px-4" style="animation-delay: 1s;">
      <div class="backdrop-blur-lg bg-white/10 border border-cosmic-light/20 rounded-2xl p-6 md:p-8 shadow-2xl">
        <p class="text-base sm:text-lg md:text-xl lg:text-2xl font-inter text-white leading-relaxed mb-3 md:mb-4">
          Esse não é mais um lugar com fórmulas.
        </p>
        <p class="text-lg sm:text-xl md:text-2xl lg:text-3xl font-fraunces font-semibold text-transparent bg-gradient-to-r from-cosmic-solar to-cosmic-radiant bg-clip-text">
          É o fim do ruído. É o início da clareza.
        </p>
      </div>
    </div>
  </div>
</section> 