<?php
/**
 * Template part for displaying the header content
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package roigem
 */

?>

<header id="masthead" class="fixed w-full z-50 transition-all duration-300 mt-6">
  <nav class="relative max-w-[33%] w-full md:max-w-5xl md:flex md:items-center md:justify-between md:gap-3 px-3 mx-auto py-1 rounded-full backdrop-blur-md bg-white/10 shadow-lg">
    <!-- Logo w/ Collapse Button -->
    <div class="flex items-center justify-between gap-2">
      <a class="flex-none text-white" href="#" aria-label="ROIGem">
        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/roigem-newlogo.png" alt="ROIGem Logo" class="h-8 w-auto">
      </a>

      <!-- Collapse Button -->
      <div class="md:hidden">
        <button type="button" class="hs-collapse-toggle relative size-9 flex justify-center items-center text-sm font-semibold rounded-full border border-white/20 text-white hover:bg-white/10 focus:outline-hidden focus:bg-white/10" id="hs-header-classic-collapse" aria-controls="hs-header-classic" aria-label="Toggle navigation" data-hs-collapse="#hs-header-classic">
          <svg class="hs-collapse-open:hidden size-4" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <line x1="3" x2="21" y1="6" y2="6"></line>
            <line x1="3" x2="21" y1="12" y2="12"></line>
            <line x1="3" x2="21" y1="18" y2="18"></line>
          </svg>
          <svg class="hs-collapse-open:block hidden size-4" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M18 6 6 18"></path>
            <path d="m6 6 12 12"></path>
          </svg>
        </button>
      </div>
    </div>

    <!-- Collapse -->
    <div id="hs-header-classic" class="hs-collapse hidden overflow-hidden transition-all duration-300 basis-full grow md:block">
      <div class="overflow-hidden overflow-y-auto max-h-[75vh] md:overflow-visible">
        <div class="py-2 md:py-0 flex flex-col md:flex-row md:items-center md:justify-end gap-0.5 md:gap-6">
          <!-- Mobile Menu Background -->
          <div class="md:hidden fixed inset-0 bg-black/60 backdrop-blur-sm transition-opacity opacity-0 pointer-events-none" id="mobile-menu-backdrop"></div>
          
          <!-- Menu Items Container -->
          <div class="md:relative md:bg-transparent bg-black/90 md:p-0 p-6 rounded-2xl md:flex md:space-x-4 z-[60] relative">
            <a class="p-2 my-1 flex items-center justify-center text-sm text-white hover:text-white/80 focus:outline-hidden transition-colors" href="#inicio">
              Início
            </a>
            <a class="p-2 my-1 flex items-center justify-center text-sm text-white hover:text-white/80 focus:outline-hidden transition-colors" href="#por-que">
              Por que a ROIGem
            </a>
            <a class="p-2 my-1 flex items-center justify-center text-sm text-white hover:text-white/80 focus:outline-hidden transition-colors" href="#clientes">
              Clientes
            </a>
            <a class="p-2 my-1 flex items-center justify-center text-sm text-white hover:text-white/80 focus:outline-hidden transition-colors" href="#jornada">
              Sua Jornada
            </a>
            <a class="p-2 my-1 flex items-center justify-center text-sm text-white hover:text-white/80 focus:outline-hidden transition-colors" href="#features">
              Features
            </a>
            <div class="md:ps-2.5 md:ms-1.5">
              <a class="px-6 py-2 my-1 flex items-center justify-center text-sm font-medium rounded-full bg-pink-500/20 text-pink-400 transition-all duration-300 transform hover:bg-pink-500/30 hover:scale-105 focus:outline-none" href="#contato">
                Comece Agora
              </a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </nav>
</header>

<script>
document.addEventListener('DOMContentLoaded', function() {
  const header = document.getElementById("masthead");
  const collapseButton = document.querySelector('.hs-collapse-toggle');
  const mobileMenu = document.getElementById('hs-header-classic');
  const backdrop = document.getElementById('mobile-menu-backdrop');
  let prevScrollpos = window.pageYOffset;
  let hasScrolled = false;

  // Mostrar o header inicialmente
  header.style.transform = "translateY(0)";
  header.style.opacity = "1";

  // Toggle menu mobile
  collapseButton.addEventListener('click', function() {
    const isExpanded = this.getAttribute('aria-expanded') === 'true';
    this.setAttribute('aria-expanded', !isExpanded);
    mobileMenu.classList.toggle('hidden');
    backdrop.classList.toggle('opacity-0');
    backdrop.classList.toggle('pointer-events-none');
    document.body.classList.toggle('overflow-hidden');
  });

  // Fechar menu ao clicar no backdrop
  backdrop.addEventListener('click', function() {
    collapseButton.click();
  });

  window.onscroll = function() {
    let currentScrollPos = window.pageYOffset;
    
    // Só começa a esconder após rolar 100px
    if (currentScrollPos > 100) {
      hasScrolled = true;
    }

    if (hasScrolled) {
      if (prevScrollpos > currentScrollPos) {
        // Scrolling up - show header
        header.style.transform = "translateY(0)";
        header.style.opacity = "1";
      } else {
        // Scrolling down - hide header
        header.style.transform = "translateY(-150%)";
        header.style.opacity = "0";
      }
    }

    prevScrollpos = currentScrollPos;
  };

  // Fechar menu ao clicar em um link
  const mobileLinks = mobileMenu.querySelectorAll('a');
  mobileLinks.forEach(link => {
    link.addEventListener('click', () => {
      if (window.innerWidth < 768) { // Só fecha se estiver em mobile
        collapseButton.click();
      }
    });
  });
});
</script>

<style>
#masthead {
  width: 100%;
  display: flex;
  justify-content: center;
}

#masthead::before {
  content: '';
  position: absolute;
  top: 0;
  left: 0;
  right: 0;
  height: 100%;
  backdrop-filter: blur(12px);
  -webkit-backdrop-filter: blur(12px);
  width: 33%;
  margin: 0 auto;
  border-radius: 9999px;
}

@media (min-width: 768px) {
  #masthead::before {
    width: 80rem;
    max-width: 80rem;
  }
}

@supports not (backdrop-filter: blur(12px)) {
  #masthead nav {
    background-color: rgba(0, 0, 0, 0.8);
  }
}

/* Animação do menu mobile */
@media (max-width: 767px) {
  #hs-header-classic {
    position: fixed;
    top: 5rem;
    left: 50%;
    transform: translateX(-50%);
    width: 90%;
    max-width: 20rem;
    transition: all 0.3s ease-in-out;
  }

  #hs-header-classic:not(.hidden) {
    animation: slideIn 0.3s ease-out forwards;
  }
}

@keyframes slideIn {
  from {
    opacity: 0;
    transform: translate(-50%, -1rem);
  }
  to {
    opacity: 1;
    transform: translate(-50%, 0);
  }
}
</style>
