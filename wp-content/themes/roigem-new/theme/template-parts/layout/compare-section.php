<section class="w-full py-24 lg:py-32 bg-white dark:bg-[#030303] transition-colors duration-300 px-4 lg:px-8 mx-auto max-w-screen-xl">
    <div class="container mx-auto px-6">
      <div class="flex flex-col gap-6 max-w-2xl mb-12 mx-auto text-center">
        <span class="inline-block bg-gray-100 dark:bg-white/10 text-gray-800 dark:text-white/70 text-sm font-medium px-3 py-1 rounded-full w-fit mx-auto">
          Exemplo Prático
        </span>
        <h2 class="text-3xl md:text-5xl font-semibold text-gray-900 dark:text-white tracking-tight">
          Nossa Solução
        </h2>
        <p class="text-lg text-gray-600 dark:text-white/50 leading-relaxed tracking-tight">
          Veja como pequenas mudanças nas decisões de marketing e dados podem transformar seu resultado.
        </p>
      </div>

      <div class="image-comparison relative aspect-video w-[70%] mx-auto">
        <img src="wp-content/themes/roigem-new/theme/assets/images/Frame 11comparison.png" alt="Antes" class="image-before">
        <img src="wp-content/themes/roigem-new/theme/assets/images/Frame 12comparison.png" alt="Depois" class="image-after">
        <input type="range" class="slider" min="0" max="100" value="50">
        <div class="slider-button"></div>
      </div>

      <p class="mt-4 max-w-xl mx-auto text-gray-100 dark:text-white/50 text-lg leading-relaxed text-center">
        <br>
        <span class="text-gradient-main animate-glow sm:text-normal md:text-normal transition-colors duration-300">
          Não é sobre gastar mais. É sobre entender e ajustar o que já está rodando.
        </span>
      </p>
    </div>
</section>

<style>
.image-comparison {
  position: relative;
  width: 100%;
  overflow: hidden;
}

.image-comparison img {
  width: 100%;
  height: 100%;
  object-fit: cover;
  position: absolute;
  top: 0;
  left: 0;
}

.image-before, .image-after {
  width: 100%;
  height: 100%;
  transition: opacity 0.3s ease;
}

.image-after {
  opacity: 0;
}

.slider {
  position: absolute;
  width: 100%;
  height: 100%;
  opacity: 0;
  z-index: 3;
  cursor: pointer;
}

.slider-button {
  position: absolute;
  width: 4px;
  height: 100%;
  background: white;
  left: 50%;
  transform: translateX(-50%);
  z-index: 2;
  pointer-events: none;
  transition: left 0.3s ease;
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
  const slider = document.querySelector('.image-comparison .slider');
  const beforeImage = document.querySelector('.image-comparison .image-before');
  const afterImage = document.querySelector('.image-comparison .image-after');
  let autoSlideInterval;
  let isAutoSliding = true;

  function updateSlider(value) {
    const percentage = value / 100;
    
    if (percentage <= 0.5) {
      beforeImage.style.opacity = 1;
      afterImage.style.opacity = 0;
    } else {
      beforeImage.style.opacity = 0;
      afterImage.style.opacity = 1;
    }
    
    document.querySelector('.slider-button').style.left = `${value}%`;
    slider.value = value;
  }

  function startAutoSlide() {
    autoSlideInterval = setInterval(() => {
      if (isAutoSliding) {
        const currentValue = parseInt(slider.value);
        const newValue = currentValue === 0 ? 100 : 0;
        updateSlider(newValue);
      }
    }, 3000);
  }

  slider.addEventListener('input', function(e) {
    isAutoSliding = false;
    clearInterval(autoSlideInterval);
    updateSlider(e.target.value);
    
    // Reinicia o auto slide após 10 segundos sem interação
    setTimeout(() => {
      isAutoSliding = true;
      startAutoSlide();
    }, 10000);
  });

  // Inicia o auto slide
  updateSlider(0);
  startAutoSlide();
});
</script>