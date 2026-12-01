<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
  <meta charset="<?php bloginfo( 'charset' ); ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <?php wp_head(); ?>
</head>
<body <?php body_class( 'bg-slate-950 text-white font-sans antialiased selection:bg-teal-500 selection:text-black overflow-x-hidden' ); ?>>
<?php wp_body_open(); ?>

  <!-- HEADER / NAVIGATION BAR -->
  <header id="header" style="height: 130px;" class="fixed top-0 left-0 w-full z-40 transition-all duration-300 bg-gradient-to-b from-black/80 via-black/40 to-transparent backdrop-blur-[2px]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-24 flex items-center justify-between">
      
      <!-- LOGO -->
      <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="flex items-center gap-3 group">
         <img src="<?php echo esc_url( get_template_directory_uri() . '/images/smashenpumplogo.png' ); ?>" class="myLogo" alt="<?php bloginfo( 'name' ); ?>"/>
      </a>

 <!-- DESKTOP NAVIGATION LINKS (Dynamic from WordPress Menu) -->
      <nav class="hidden md:flex items-center gap-8 text-sm font-medium text-slate-200">
        <?php
        $menu_locations = get_nav_menu_locations();
        if ( isset( $menu_locations['primary'] ) ) {
            $menu_items = wp_get_nav_menu_items( $menu_locations['primary'] );
            if ( $menu_items ) {
                $current_url = home_url( add_query_arg( array(), $GLOBALS['wp']->request ) );
                // Ensure trailing slash consistency
                $current_url = trailingslashit( strtok( $current_url, '?' ) );

                foreach ( $menu_items as $menu_item ) {
                    $item_url = trailingslashit( strtok( $menu_item->url, '?' ) );
                    
                    // Check if current URL matches the menu item URL
                    $is_current = ( $current_url === $item_url );

                    $link_class = $is_current 
                        ? 'text-white relative after:content-[\'\'] after:absolute after:-bottom-1 after:left-0 after:w-full after:h-0.5 after:bg-teal-400' 
                        : 'hover:text-teal-300 transition-colors';
                    
                    echo '<a href="' . esc_url( $menu_item->url ) . '" class="' . $link_class . '">' . esc_html( $menu_item->title ) . '</a>';
                }
            }
        }
        ?>
      </nav>

     <!-- RIGHT CTA BUTTON -->
      <div class=" md:flex items-center">
        <button onclick="openModal('Book a Court')" class="px-6 py-2.5 rounded-full bg-teal-400 border border-teal-400 text-slate-950 text-xs sm:text-sm font-bold tracking-wider uppercase transition-all duration-300 shadow-[0_0_20px_rgba(45,212,191,0.6)] animate-pulse hover:bg-teal-300 hover:shadow-[0_0_25px_rgba(45,212,191,0.9)]">
          Book a Court
        </button>
      </div>

      <!-- MOBILE MENU BUTTON -->
       
      <button id="mobile-menu-btn" class="md:hidden p-2 rounded-lg text-slate-300 hover:text-white focus:outline-none" aria-label="Toggle Navigation">
        <svg id="menu-icon" class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
        </svg>
      </button>
    </div>
  </header>

  <!-- MOBILE SIDE DRAWER MENU (Guaranteed topmost layer via z-index: 9999) -->
  <div id="mobile-menu" style="z-index: 9999;" class="hidden fixed inset-0 bg-slate-950/95 backdrop-blur-xl p-6 shadow-2xl flex flex-col justify-between overflow-y-auto">
    <div>
      <!-- Drawer Header with Close Button -->
      <div class="flex items-center justify-between pb-6 mb-6 border-b border-slate-800">
        <span class="font-display font-bold text-white text-lg">Menu</span>
        <button id="close-mobile-menu" type="button" class="text-slate-400 hover:text-white p-2">
          <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
          </svg>
        </button>
      </div>

      <!-- Navigation Links inside Drawer (Dynamic from WordPress Menu) -->
      <nav class="flex flex-col space-y-4">
        <?php
        if ( isset( $menu_locations['primary'] ) && ! empty( $menu_items ) ) {
            foreach ( $menu_items as $menu_item ) {
                $is_current = ( $menu_item->object_id == get_queried_object_id() );
                $mobile_link_class = $is_current 
                    ? 'text-teal-400 font-semibold text-base py-2 transition-colors' 
                    : 'text-slate-200 hover:text-teal-300 font-semibold text-base py-2 transition-colors';
                
                echo '<a href="' . esc_url( $menu_item->url ) . '" class="' . $mobile_link_class . '">' . esc_html( $menu_item->title ) . '</a>';
            }
        }
        ?>
        <a href="<?php echo esc_url( home_url( '/court-schedule' ) ); ?>" class="text-teal-300 hover:text-teal-200 font-semibold text-base py-2 transition-colors">Schedule Dashboard</a>
      </nav>
    </div>

    <!-- Call-to-Action inside Drawer Bottom -->
    <div class="flex flex-col gap-3 pt-6 border-t border-slate-800">
      <button onclick="openModal('Book a Court')" class="w-full py-3 rounded-full bg-teal-400 border border-teal-400 text-slate-950 text-sm font-bold tracking-wider uppercase transition-all duration-300 shadow-[0_0_20px_rgba(45,212,191,0.6)] hover:bg-teal-300">
        Book a Court
      </button>
    </div>
  </div>