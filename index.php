<?php
/**
 * Main Template File
 */
get_header(); ?>

  <!-- HERO SECTION -->
  <section id="home" class="relative w-full min-h-screen flex items-center justify-start overflow-hidden pt-20">
    
    <!-- Hero Background Image -->
    <div class="absolute inset-0 z-0">
      <img 
        src="<?php echo esc_url( get_template_directory_uri() . '/images/hero.jpg' ); ?>" 
        alt="Smash En Pump Garden Pickleball Court" 
        class="w-full h-full object-cover object-center scale-105 filter brightness-90 contrast-105"
        onerror="this.onerror=null; this.src='https://placehold.co/1920x1080/0f172a/2dd4bf?text=Smash+En+Pump+Courts';"
      />
      <!-- Vignette & Dark Gradient Overlay -->
      <div class="absolute inset-0 bg-gradient-to-t from-slate-950/80 via-transparent to-transparent"></div>
      <div class="absolute inset-0 bg-gradient-to-t from-slate-950 via-transparent to-black/40"></div>
    </div>

    <!-- Hero Content Container -->
    <div class="relative z-10 max-w-7xl mx-auto px-6 sm:px-12 lg:px-16 w-full py-16 flex flex-col justify-center min-h-[calc(100vh-5rem)]">
      
      <div class="max-w-2xl space-y-6">
        <!-- Main Headline -->
        <h1 class="font-display font-black text-4xl sm:text-6xl md:text-7xl lg:text-8xl text-white uppercase leading-[0.95] drop-shadow-md">
          UNLEASHqq11 <br/>YOUR
          <span class="text-white">PADDLE PASSION</span>
        </h1>

        <!-- Subtitle -->
        <p class="text-base sm:text-lg md:text-xl text-slate-200 font-medium leading-relaxed max-w-xl drop-shadow">
          Experience Cebu's premier urban paddle court at Smash En Pump. Game on!
        </p>

        <!-- Primary CTA Button -->
        <div class="pt-4">
          <div class="hidden md:flex items-center">
            <button onclick="openModal('Book a Court')" class="px-6 py-2.5 rounded-full bg-slate-300/20 backdrop-blur-md border border-slate-300/40 hover:bg-teal-400 hover:border-teal-400 hover:text-slate-950 text-white text-xs sm:text-sm font-bold tracking-wider uppercase transition-all duration-300 shadow-lg hover:shadow-teal-400/30">
              Book a Court
            </button>
          </div>
        </div>
      </div>
    </div>

    <!-- Scroll Down Arrow Indicator -->
    <a href="#courts-overview" class="absolute bottom-8 left-1/2 -translate-x-1/2 z-20 text-white/80 hover:text-teal-400 transition-colors p-2 animate-bounce-slow">
      <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"></path>
      </svg>
    </a>
  </section>

  <!-- COURTS OVERVIEW SECTION -->
  <section id="courts-overview" class="py-24 bg-slate-900 border-t border-slate-800 relative z-10">
    <div class="max-w-7xl mx-auto px-6 lg:px-8">
      <div class="text-center max-w-3xl mx-auto space-y-4 mb-16">
        <h2 class="font-display font-black text-3xl sm:text-5xl uppercase tracking-tight text-white">
          World-Class Garden Courts
        </h2>
        <p class="text-slate-400 text-base sm:text-lg">
          Surrounded by lush greenery and built with professional tournament surfaces, shaded seating, and ambient evening lighting.
        </p>
      </div>

      <!-- Feature Grid -->
      <div class="grid md:grid-cols-3 gap-8">
        <!-- Feature 1 -->
        <div class="p-8 rounded-2xl bg-slate-950 border border-slate-800 hover:border-teal-500/50 transition-all duration-300 group">
          <div class="w-12 h-12 rounded-xl bg-teal-500/10 text-teal-400 flex items-center justify-center mb-6 group-hover:scale-110 transition-transform">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
            </svg>
          </div>
          <h3 class="text-xl font-bold text-white mb-2">Pro Turf Surfaces</h3>
          <p class="text-slate-400 text-sm leading-relaxed">High-grip cushioned multi-layer courts for optimal ball bounce and knee joint comfort.</p>
        </div>

        <!-- Feature 2 -->
        <div class="p-8 rounded-2xl bg-slate-950 border border-slate-800 hover:border-teal-500/50 transition-all duration-300 group">
          <div class="w-12 h-12 rounded-xl bg-teal-500/10 text-teal-400 flex items-center justify-center mb-6 group-hover:scale-110 transition-transform">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707"/>
            </svg>
          </div>
          <h3 class="text-xl font-bold text-white mb-2">Night Play Floodlights</h3>
          <p class="text-slate-400 text-sm leading-relaxed">Play comfortably late into the evening with glare-free LED stadium lighting throughout the venue.</p>
        </div>

        <!-- Feature 3 -->
        <div class="p-8 rounded-2xl bg-slate-950 border border-slate-800 hover:border-teal-500/50 transition-all duration-300 group">
          <div class="w-12 h-12 rounded-xl bg-teal-500/10 text-teal-400 flex items-center justify-center mb-6 group-hover:scale-110 transition-transform">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
            </svg>
          </div>
          <h3 class="text-xl font-bold text-white mb-2">Garden Lounge & Cafe</h3>
          <p class="text-slate-400 text-sm leading-relaxed">Relax between games in our outdoor garden cafe with coffee, fresh drinks, and social seating.</p>
        </div>
      </div>
    </div>
  </section>

<?php get_footer(); ?>