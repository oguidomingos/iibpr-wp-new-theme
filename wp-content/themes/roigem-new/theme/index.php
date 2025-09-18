<?php
/**
 * The main template file
 *
 * This is the most generic template file in a WordPress theme
 * It is used to display a page when nothing more specific matches a query.
 * E.g., it puts together the home page when no `home.php` file exists.
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package roigem
 */

get_header();
?>

<main id="main" class="bg-[#030303]">

  <section id="inicio" class="bg-white dark:bg-[#030303] text-gray-900 dark:text-white transition-colors duration-300 relative py-2 px-4 lg:px-8 mx-auto max-w-screen-xl">
    <div class="relative flex min-h-screen flex-col items-center justify-center px-4 text-center z-10">
      <img src="<?php echo get_template_directory_uri(); ?>/assets/images/roigem-logo.svg" alt="ROI Gem Logo"
        class="w-32 h-auto mb-8 mx-auto" />

      <h1 class="text-4xl sm:text-6xl md:text-7xl font-bold tracking-tight leading-tight mb-6">
        <span
          class="bg-gradient-to-b from-gray-900 dark:from-white to-gray-600 dark:to-white/80 bg-clip-text text-transparent transition-colors duration-300">
          Você já investe em mídia.
        </span>
        <br />
        <span
          class="bg-gradient-to-r s sm:text-4xl md:text-7xl from-pink-300 via-gray-900 dark:via-white/90 to-purple-300 bg-clip-text text-transparent transition-colors duration-300">
          Agora é hora de entender o que funciona de verdade.
        </span>
      </h1>

      <p
        class="mx-auto max-w-xl text-base sm:text-lg md:text-2xl leading-relaxed font-light tracking-wide text-gray-300 dark:text-white/60 px-4 transition-colors duration-300">
        Na ROIGem, transformamos seus dados brutos em decisões estratégicas com foco em ROI — sem alterar sua operação
        atual.
      </p>
      <button class="px-16 py-6 my-12 font-medium border-gradient-card rounded-3xl tracking-wide text-pink-400 transition-all duration-300 transform hover:bg-gray-300 hover:text-gradient-main hover:scale-105 focus:outline-none focus:ring focus:ring-blue-300 focus:ring-opacity-80">
    Teste agora grátis
</button>
    </div>
    <section id="por-que" class="mx-auto max-w-6xl px-6 py-24 lg:py-32">
      <!-- Cabeçalho -->
      <div class="mb-12 text-center">
        <div
          class="inline-block rounded-full bg-gray-100 dark:bg-white/10 px-3 py-1 text-sm font-medium text-gray-600 dark:text-white/70">
          Por que a ROIGem
        </div>
        <h2 class="my-8 text-4xl md:text-5xl font-semibold text-gray-900 dark:text-white tracking-tight">
          A maioria das empresas investe em marketing sem saber o que funciona.
        </h2>
        <p class="my-12 max-w-xl mx-auto text-gray-100 dark:text-white/50 text-lg leading-relaxed">
          E isso custa caro.
          <br> <span
            class="my-6 text-gradient-main animate-glow s sm:text-3xl md:text-3xl transition-colors duration-300">
            A ROIGem entra como camada de inteligência para mostrar: </span>
        </p>




      </div>

      <!-- Grid de funcionalidades -->
      <div class="my-40 grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">
        <div class="flex flex-col justify-end p-6 h-52 transition border-gradient-card hover-gradient-card">
          <h3 class="text-lg font-semibold text-gradient-main animate-glow">O que está dando retorno</h3>
          <p class="mt-2 text-sm text-gray-600 dark:text-white/50">Crie estruturas claras e otimizadas sem complicação.
          </p>
        </div>
        <div class="flex flex-col justify-end p-6 h-52 transition border-gradient-card hover-gradient-card">
          <h3 class="text-lg font-semibold text-gradient-main animate-glow">Onde está o desperdício</h3>
          <p class="mt-2 text-sm text-gray-600 dark:text-white/50">Direcione orçamento com maior precisão e
            previsibilidade.</p>
        </div>
        <div class="flex flex-col justify-end p-6 h-52 transition border-gradient-card hover-gradient-card sm:col-span-2 lg:col-span-1">
          <h3 class="text-lg font-semibold text-gradient-main animate-glow">Como escalar com previsibilidade</h3>
          <p class="mt-2 text-sm text-gray-600 dark:text-white/50">Tenha insights de performance sempre atualizados.</p>
        </div>
      </div>
      <p class="mt-4 max-w-xl mx-auto text-center text-gray-100 dark:text-white/50 text-lg leading-relaxed">
        <span class="text-gradient-main animate-glow sm:text-4xl md:text-4xl transition-colors duration-300"> Sem
          conflito com sua agência ou marketing interno. <b>Sem achismo. Só estratégia.</b></span>
      </p>
    </section>
  </section>
  <section id="clientes" class="text-center py-24 lg:py-32 bg-[#030303] transition-colors duration-300 mx-auto">
   <div class="">
    <p class="text-white/80 text-xl font-medium mb-2">Empresas que já usaram inteligência ROI Gem</p>
    <h2 class="text-4xl md:text-5xl font-bold tracking-tight text-white">
      Junte-se à nova era
    </h2>

    <!-- Grid de 3 containers com logos -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-8 max-w-4xl mt-6 mx-auto snap-center justify-items-center">
      <!-- Container 1 -->
      <div class="logo-container w-72 h-72">
        <div class="logo-wrapper">
          <img src="<?php echo get_theme_file_uri('assets/images/roigem_logos/Brand 115x24logos.png'); ?>" alt="Brand Logo"
            class="logo active h-auto w-max mx-auto opacity-80" />
          <img src="<?php echo get_theme_file_uri('assets/images/roigem_logos/Logo Brancologos.png'); ?>" alt="Logo Branco"
            class="logo h-auto w-max mx-auto opacity-0" />
        </div>
      </div>

      <!-- Container 2 -->
      <div class="logo-container w-72 h-72">
        <div class="logo-wrapper flex" data-delay="0.5">
          <img src="<?php echo get_theme_file_uri('assets/images/roigem_logos/Continental Saude Variacao (1)logos.png'); ?>" alt="Continental Saude"
            class="logo active h-auto w-max mx-auto opacity-80" />
          <img src="<?php echo get_theme_file_uri('assets/images/roigem_logos/Logo 258x107logos.png'); ?>" alt="Logo"
            class="logo h-auto w-max mx-auto opacity-0" />
        </div>
      </div>

      <!-- Container 3 -->
      <div class="logo-container w-72 h-72">
        <div class="logo-wrapper flex" data-delay="1">
          <img src="<?php echo get_theme_file_uri('assets/images/roigem_logos/image 1logos.png'); ?>" alt="Client Logo"
            class="logo active h-auto w-max mx-auto opacity-80" />
          <img src="<?php echo get_theme_file_uri('assets/images/roigem_logos/Logo Brancologos.png'); ?>" alt="Logo Branco"
            class="logo h-auto w-max mx-auto opacity-0" />
        </div>
      </div>
    </div>
  </section>
</section>

<section id="jornada" class="timeline-section relative w-full py-12 lg:py-20 bg-white dark:bg-[#030303] text-gray-900 dark:text-white px-4 lg:px-8 mx-auto max-w-screen-xl">
  <div class="container mx-auto px-6">
    <div class="text-center max-w-2xl mx-auto mb-16">
      <h2 class="text-4xl md:text-5xl font-bold mb-4">
        <span class="text-gradient-main animate-glow">Sua jornada com a ROIGem</span>
      </h2>
      <p class="text-lg text-gray-600 dark:text-white/60">
        Descubra como entregamos valor desde o primeiro contato — com etapas pensadas para clareza, agilidade e resultados reais.
      </p>
    </div>

    <div class="max-w-3xl mx-auto relative">
      <!-- Barra de Progresso -->
      <div class="absolute left-0 w-0.5 bg-pink-200/20 dark:bg-pink-500/20 h-full">
        <div class="progress-line absolute top-0 left-0 w-full bg-gradient-to-b from-pink-500/90 to-pink-400 transition-all duration-1000 glow-effect" style="height: 0%">
        </div>
      </div>

      <!-- Etapas -->
      <div class="space-y-32 relative pl-8">
        <!-- Etapa 1 -->
        <div class="timeline-item relative" data-aos="fade-up">
          <h3 class="text-2xl font-semibold mb-4 text-gradient-main animate-glow">Dia 0 — Primeiro Contato</h3>
          <p class="text-gray-600 dark:text-white/60 text-lg leading-relaxed max-w-2xl">
            Você demonstra interesse e em até <strong>8h úteis</strong> recebe um contato por WhatsApp e ligação para iniciarmos.
          </p>
        </div>

        <!-- Etapa 2 -->
        <div class="timeline-item relative" data-aos="fade-up" data-aos-delay="100">
          <h3 class="text-2xl font-semibold mb-4 text-gradient-main animate-glow">Dia 1 — Onboarding Inteligente</h3>
          <p class="text-gray-600 dark:text-white/60 text-lg leading-relaxed max-w-2xl">
            Coletamos os dados-chave do seu negócio. <br />Você já recebe um diagnóstico gratuito da sua operação atual.
          </p>
        </div>

        <!-- Etapa 3 -->
        <div class="timeline-item relative" data-aos="fade-up" data-aos-delay="200">
          <h3 class="text-2xl font-semibold mb-4 text-gradient-main animate-glow">Dia 3 a 5 — Diagnóstico Profundo</h3>
          <p class="text-gray-600 dark:text-white/60 text-lg leading-relaxed max-w-2xl">
            Entregamos um raio-x estratégico: o que funciona, o que não funciona e onde estão as oportunidades.
          </p>
        </div>

        <!-- Etapa 4 -->
        <div class="timeline-item relative" data-aos="fade-up" data-aos-delay="300">
          <h3 class="text-2xl font-semibold mb-4 text-gradient-main animate-glow">Dia 6 a 8 — Plano & Funis Prontos</h3>
          <p class="text-gray-600 dark:text-white/60 text-lg leading-relaxed max-w-2xl">
            Entregamos seu <strong>Plano Estratégico de 12 meses</strong>, campanhas de <strong>Topo de Funil</strong> e <strong>Demanda Pronta</strong> com:
          </p>
          <ul class="mt-6 space-y-2 text-white/70">
            <li class="flex items-center gap-2">
              <span class="text-green-500">✓</span> Roteiros de anúncio + storyboard
            </li>
            <li class="flex items-center gap-2">
              <span class="text-green-500">✓</span> Públicos, criativos, objetivos e segmentações
            </li>
            <li class="flex items-center gap-2">
              <span class="text-green-500">✓</span> Estratégia de tráfego e remarketing integrada
            </li>
          </ul>
        </div>

        <!-- Changelog -->
        <div class="timeline-item relative" data-aos="fade-up" data-aos-delay="400">
          <h3 class="text-2xl font-semibold mb-4 text-gradient-main animate-glow">Primeiras Entregas + Recorrência</h3>
          <ul class="space-y-4 text-base text-white/80">
            <li class="flex items-center gap-3">
              <span class="">📊</span>
              <span class="animate-glow">Dashboard com KPIs em tempo real</span>
            </li>
            <li class="flex items-center gap-3">
              <span>📈</span>
              <span class="animate-glow">Relatórios mensais com análises e ajustes</span>
            </li>
            <li class="flex items-center gap-3">
              <span>🤖</span>
              <span class="animate-glow">Sugestões automáticas com IA</span>
            </li>
            <li class="flex items-center gap-3">
              <span>🧑‍🏫</span>
              <span class="animate-glow">Treinamentos sob demanda para sua equipe</span>
            </li>
            <li class="flex items-center gap-3">
              <span>🎯</span>
              <span class="animate-glow">Reuniões estratégicas mensais</span>
            </li>
            <li class="flex items-center gap-3">
              <span>🔄</span>
              <span class="animate-glow">Atualização contínua dos funis</span>
            </li>
          </ul>

          <div class="mt-12 grid grid-cols-1 sm:grid-cols-2 gap-8">
            <img src="wp-content/themes/roigem-new/theme/assets/images/1.png" class="rounded-xl shadow-xl object-cover w-full hover:scale-105 transition-transform duration-300" />
                        <img src="wp-content/themes/roigem-new/theme/assets/images/2.png" class="rounded-xl shadow-xl object-cover w-full hover:scale-105 transition-transform duration-300" />
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Script para controlar a barra de progresso -->
  <script>
    document.addEventListener('DOMContentLoaded', function() {
      const progressLine = document.querySelector('.progress-line');
      const timelineSection = document.querySelector('.timeline-section');

      const observer = new IntersectionObserver(entries => {
        entries.forEach(entry => {
          if (entry.isIntersecting) {
            updateProgress();
            window.addEventListener('scroll', updateProgress);
          } else {
            window.removeEventListener('scroll', updateProgress);
            progressLine.style.height = '0%';
          }
        });
      }, { threshold: 0 });

      observer.observe(timelineSection);

      function updateProgress() {
        const sectionRect = timelineSection.getBoundingClientRect();
        const viewportHeight = window.innerHeight;
        const sectionHeight = sectionRect.height;
        const scrolled = -sectionRect.top;

        // Calcula o progresso baseado na posição da seção
        const totalScroll = sectionHeight - viewportHeight;
        let progress = Math.min(100, Math.max(0, (scrolled / totalScroll) * 100));
        progressLine.style.height = `${progress}%`;
      }

      // Atualiza no scroll com throttle para performance
      let ticking = false;
      window.addEventListener('scroll', () => {
        if (!ticking) {
          window.requestAnimationFrame(() => {
            updateProgress();
            ticking = false;
          });
          ticking = true;
        }
      });
      
      // Atualiza o progresso inicial
      updateProgress();
    });
  </script>

  <style>
    .progress-line {
      position: absolute;
      width: 2px;
      transition: height 0.1s linear;
    }

    .glow-effect {
      box-shadow: 0 0 15px rgba(236, 72, 153, 0.6),
                  0 0 30px rgba(236, 72, 153, 0.3);
    }
  </style>
</section>

  <!-- Animations (coloque no seu CSS ou <style> global) -->
  <style>
    .logo-container {
      position: relative;
      display: flex;
      align-items: center;
      justify-content: center;
    }

    .logo-wrapper {
      position: relative;
      width: 100%;
      height: 100%;
    }

    .logo {
      position: absolute;
      top: 50%;
      left: 50%;
      transform: translate(-50%, -50%);
      transition: all 0.3s ease;
    }

    .logo:not(.active) {
      opacity: 0;
      transform: translate(-50%, calc(-50% + 20px));
    }

    .logo.active {
      opacity: 0.8;
      transform: translate(-50%, -50%);
    }

    .logo.active:hover {
      opacity: 1;
      transform: translate(-50%, -50%) scale(1.05);
    }
  </style>

  <script>
    document.addEventListener('DOMContentLoaded', function () {
      const wrappers = document.querySelectorAll('.logo-wrapper');

      wrappers.forEach(wrapper => {
        const logos = wrapper.querySelectorAll('.logo');
        let currentIndex = 0;
        const delay = parseFloat(wrapper.dataset.delay || 0) * 1000;

        function rotateLogo() {
          logos[currentIndex].classList.remove('active');
          currentIndex = (currentIndex + 1) % logos.length;
          logos[currentIndex].classList.add('active');
        }

        setTimeout(() => {
          setInterval(rotateLogo, 1500);
        }, delay);
      });
    });
  </script>

  <?php get_template_part('template-parts/layout/compare-section'); ?>
  <?php get_template_part('template-parts/layout/features-section'); ?>

  <!-- Script das Tabs -->
  <script>
    const tabs = document.querySelectorAll('.tab-btn');
    const contents = document.querySelectorAll('.tab-content');

    tabs.forEach(tab => {
      tab.addEventListener('click', () => {
        tabs.forEach(btn => btn.classList.remove('active-tab'));
        contents.forEach(content => content.classList.add('hidden'));

        tab.classList.add('active-tab');
        const target = tab.getAttribute('data-tab');
        document.querySelector(⁠[data - content="${target}"] ⁠).classList.remove('hidden');
      });
    });
  </script>

  <!-- Estilos das tabs -->
  <style>
    .tab-btn {
      @apply px-5 py-2 rounded-full border border-gray-200 dark:border-white/10 text-sm font-medium text-gray-700 dark:text-white/70 bg-white dark:bg-[#1a1a1a] hover:bg-gray-100 dark:hover:bg-white/10 transition;
    }

    .active-tab {
      @apply bg-indigo-600 text-white dark:text-white border-indigo-600;
    }
  </style>

  <section id="features" class="w-full py-24 lg:py-32 bg-white dark:bg-[#030303] transition-colors duration-300 px-4 lg:px-8 mx-auto max-w-screen-xl">
    <div class="container mx-auto px-6">
      <div class="flex flex-col-reverse lg:flex-row items-center gap-12">
        <!-- Coluna de Texto -->
        <div class="w-full lg:w-1/2">
          <div class="mb-4">
            <span
              class="inline-block bg-gray-100 dark:bg-white/10 text-gray-800 dark:text-white/70 text-sm font-medium px-3 py-1 rounded-full">Funcionalidade</span>
          </div>
          <h2
            class="text-3xl md:text-5xl font-semibold text-gray-900 dark:text-white leading-tight tracking-tight mb-6">
            A inteligência que faltava entre os dados e a decisão
          </h2>
          <p class="text-lg text-gray-600 dark:text-white/50 leading-relaxed tracking-tight mb-6">
            Campanhas operam, mas é a estratégia que define o resultado.
            Com a ROIGem, você conecta análise de dados, comportamento do público e objetivos de negócio — tudo em um
            plano acionável.
          </p>
          <a href="#"
            class="inline-block px-6 py-3 bg-pink-500/20 text-pink-400 font-medium rounded-full hover:bg-pink-500/30 hover:scale-105 transition-all duration-300">
            Ver soluções
          </a>
        </div>

        <!-- Imagem -->
        <div class="w-full lg:w-1/2">
          <div class="aspect-video rounded-2xl bg-gray-200 dark:bg-white/10 w-full h-auto overflow-hidden shadow-lg">
            <img src="<?php echo get_template_directory_uri(); ?>/assets/images/3.png" alt="Feature image"
              class="w-full h-full object-cover rounded-2xl" />
          </div>
        </div>
      </div>
    </div>
  </section>

  <section class="w-full py-24 lg:py-32 bg-white dark:bg-[#030303] transition-colors duration-300 px-4 lg:px-8 mx-auto max-w-screen-xl"">
    <div class="container mx-auto px-6">
      <div class="flex flex-col-reverse lg:flex-row-reverse items-center gap-12">
        <!-- Coluna de Texto -->
        <div class="w-full lg:w-1/2">
          <div class="mb-4">
            <span
              class="inline-block bg-gray-100 dark:bg-white/10 text-gray-800 dark:text-white/70 text-sm font-medium px-3 py-1 rounded-full">Funcionalidade</span>
          </div>
          <h2
            class="text-3xl md:text-5xl font-semibold text-gray-900 dark:text-white leading-tight tracking-tight mb-6">
            Otimize suas campanhas com precisão cirúrgica
          </h2>
          <p class="text-lg text-gray-600 dark:text-white/50 leading-relaxed tracking-tight mb-6">
            Nada de ajustes no escuro. Com a ROIGem, você sabe exatamente o que melhorar, onde cortar e onde investir
            mais para alcançar seus objetivos com eficiência.
          </p>
          <a href="#"
            class="inline-block px-6 py-3 bg-pink-500/20 text-pink-400 font-medium rounded-full hover:bg-pink-500/30 hover:scale-105 transition-all duration-300">
            Ver soluções
          </a>
        </div>

        <!-- Imagem -->
        <div class="w-full lg:w-1/2">
          <div class="aspect-video rounded-2xl bg-gray-200 dark:bg-white/10 w-full h-auto overflow-hidden shadow-lg">
            <img src="<?php echo get_template_directory_uri(); ?>/assets/images/4.png" alt="Feature image"
              class="w-full h-full object-cover rounded-2xl" />
          </div>
        </div>
      </div>
    </div>
  </section>

  <section class="relative h-[40rem] flex items-center justify-center bg-white dark:bg-black overflow-hidden px-4 lg:px-8 mx-auto">
    <!-- Padrão de pontos no light mode -->
    <div class="absolute inset-0 pointer-events-none opacity-70"
      style="background-image: radial-gradient(circle, rgb(212 212 212) 1px, transparent 1px); background-size: 16px 16px;">
    </div>

    <!-- Padrão de pontos no dark mode -->
    <div class="absolute inset-0 dark:opacity-70 opacity-0 pointer-events-none"
      style="background-image: radial-gradient(circle, rgb(38 38 38) 1px, transparent 1px); background-size: 16px 16px;">
    </div>

    <!-- Conteúdo Central -->
    <div class="relative z-20 text-center px-4 max-w-screen-xl">
      <h1
        class="text-4xl sm:text-6xl md:text-7xl font-bold text-gray-900 dark:text-white leading-tight tracking-tight mb-6">
        Dados brutos viram decisões estratégicas.
          <span class="inline pb-1 bg-gradient-main rounded-lg">
       E decisões estratégicas viram crescimento real.</span>
        </span>
      </h1>
      <p class="text-lg sm:text-xl text-gray-600 dark:text-white/60 max-w-2xl mx-auto">
        Descubra insights poderosos com visualização moderna e interação sutil. Clareza e tecnologia combinadas para
        impulsionar seu ROI.
      </p>
    </div>
  </section>

  <section class="py-20 my-20 text-center bg-white dark:bg-[#030303] text-gray-900 dark:text-white px-4 lg:px-8 mx-auto max-w-screen-xl">
    <h2 class="text-2xl md:text-4xl font-medium leading-tight">
      Fomos criados para <span id="typing" class="text-gradient-main animate-glow"></span><span
        class="text-gray-400">_</span>
    </h2>
  </section>

  <?php get_template_part('template-parts/layout/footer-content'); ?>

  <script>
    document.addEventListener("DOMContentLoaded", () => {
      const phrases = [
        "aumentar sua margem de lucro",
        "entregar resultados reais",
        "aprimorar sua gestão de mídias",
        "inovar sem complicação"
      ];
      const typingContainer = document.getElementById("typing");
      let currentPhraseIndex = 0;
      let currentCharIndex = 0;
      let isDeleting = false;
      let isPaused = false;
      let delta = 100;

      function type() {
        const currentPhrase = phrases[currentPhraseIndex];

        if (isDeleting) {
          typingContainer.textContent = currentPhrase.substring(0, currentCharIndex - 1);
          currentCharIndex--;
        } else {
          typingContainer.textContent = currentPhrase.substring(0, currentCharIndex + 1);
          currentCharIndex++;
        }

        if (!isDeleting && currentCharIndex === currentPhrase.length) {
          isDeleting = true;
          isPaused = true;
          delta = 2000;
        } else if (isDeleting && currentCharIndex === 0) {
          isDeleting = false;
          currentPhraseIndex = (currentPhraseIndex + 1) % phrases.length;
          delta = 500;
        } else {
          delta = isDeleting ? 50 : 100;
        }

        if (isPaused) {
          isPaused = false;
        }

        setTimeout(type, delta);
      }

      type();
    });
  </script>
</main>

<?php
get_footer();

