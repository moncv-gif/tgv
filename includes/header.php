<!DOCTYPE html>
<html lang="es" class="dark scroll-smooth">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="<?php echo htmlspecialchars($site_description); ?>">
  <title><?php echo isset($page_title) ? htmlspecialchars($page_title) . ' | ' . htmlspecialchars($site_name) : htmlspecialchars($site_name) . ' - ' . htmlspecialchars($site_tagline); ?></title>

  <link rel="icon" type="image/png" sizes="32x32" href="<?php echo $base_url; ?>/images/favicon-32x32.png">
  <link rel="icon" type="image/png" sizes="16x16" href="<?php echo $base_url; ?>/images/favicon-16x16.png">
  <link rel="apple-touch-icon" sizes="180x180" href="<?php echo $base_url; ?>/images/apple-touch-icon.png">

  <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
  <script id="tailwind-config">/** @type {import('tailwindcss').Config} */
globalThis.tailwind = globalThis.tailwind || {};
globalThis.tailwind.config = {
  darkMode: 'class',
  theme: {
    extend: {
      colors: {
        'accent': '#F59E0B',
        'on-accent': '#1F1300',
        'success': '#22C55E',
        'warning': '#F59E0B',
        'light-primary': '#855300',
        'light-on-primary': '#FFFFFF',
        'light-primary-container': '#F59E0B',
        'light-on-primary-container': '#2A1700',
        'light-secondary': '#7D5725',
        'light-on-secondary': '#FFFFFF',
        'light-secondary-container': '#FFCB8F',
        'light-on-secondary-container': '#2A1700',
        'light-tertiary': '#00658B',
        'light-on-tertiary': '#FFFFFF',
        'light-error': '#BA1A1A',
        'light-on-error': '#FFFFFF',
        'light-background': '#F9F9FF',
        'light-on-background': '#111C2D',
        'light-surface': '#F9F9FF',
        'light-surface-container-low': '#F0F3FF',
        'light-surface-container': '#E7EEFF',
        'light-surface-container-high': '#DEE8FF',
        'light-surface-container-highest': '#D8E3FB',
        'light-on-surface': '#111C2D',
        'light-on-surface-variant': '#3C475A',
        'light-outline': '#6C778D',
        'light-outline-variant': '#BCC7DE',
        'dark-primary': '#FFB95F',
        'dark-on-primary': '#2A1700',
        'dark-primary-container': '#F59E0B',
        'dark-on-primary-container': '#2A1700',
        'dark-secondary': '#F0BD82',
        'dark-on-secondary': '#2A1700',
        'dark-secondary-container': '#62400F',
        'dark-on-secondary-container': '#FFDDB8',
        'dark-tertiary': '#8FD5FF',
        'dark-on-tertiary': '#00344A',
        'dark-error': '#FFB4AB',
        'dark-on-error': '#690005',
        'dark-background': '#081425',
        'dark-on-background': '#E8EFFD',
        'dark-surface': '#081425',
        'dark-surface-container-low': '#111C2D',
        'dark-surface-container': '#152031',
        'dark-surface-container-high': '#1F2A3C',
        'dark-surface-container-highest': '#2A3548',
        'dark-on-surface': '#F1F5F9',
        'dark-on-surface-variant': '#A0ACC2',
        'dark-outline': '#8691A7',
        'dark-outline-variant': '#3C475A',
      },
      borderRadius: {
        'sm': '4px',
        'DEFAULT': '6px',
        'md': '12px',
        'lg': '16px',
        'full': '9999px',
      },
      spacing: {
        'gutter-xs': '4px',
        'gutter-sm': '8px',
        'gutter-md': '16px',
        'gutter-lg': '24px',
        'gutter-xl': '32px',
        'section': '64px',
        'page-margin': '32px',
      },
      fontFamily: {
        'display': ['"Alata"', 'sans-serif'],
        'headline': ['"Alata"', 'sans-serif'],
        'title': ['"Instrument Sans"', 'sans-serif'],
        'body': ['"Instrument Sans"', 'sans-serif'],
        'label': ['"Instrument Sans"', 'sans-serif'],
        'mono': ['"Source Code Pro"', 'monospace'],
      },
      fontSize: {
        'display-lg': ['48px', { lineHeight: '54px', letterSpacing: '0.5px', fontWeight: '400' }],
        'display-lg-mobile': ['32px', { lineHeight: '38px', letterSpacing: '0.25px', fontWeight: '400' }],
        'headline-lg': ['32px', { lineHeight: '40px', letterSpacing: '0px', fontWeight: '400' }],
        'headline-md': ['24px', { lineHeight: '32px', letterSpacing: '0px', fontWeight: '400' }],
        'title-lg': ['20px', { lineHeight: '28px', letterSpacing: '0px', fontWeight: '600' }],
        'title-md': ['16px', { lineHeight: '24px', letterSpacing: '0.1px', fontWeight: '600' }],
        'body-lg': ['16px', { lineHeight: '24px', letterSpacing: '0px', fontWeight: '400' }],
        'body-md': ['14px', { lineHeight: '22px', letterSpacing: '0px', fontWeight: '400' }],
        'label-lg': ['14px', { lineHeight: '20px', letterSpacing: '0.4px', fontWeight: '600' }],
        'label-md': ['12px', { lineHeight: '16px', letterSpacing: '0.5px', fontWeight: '600' }],
        'label-sm': ['12px', { lineHeight: '16px', letterSpacing: '0.4px', fontWeight: '500' }],
        'mono-md': ['14px', { lineHeight: '20px', letterSpacing: '0px', fontWeight: '500' }],
      },
      transitionDuration: {
        'state-change': '150ms',
        'surface-enter': '250ms',
      },
      transitionDelay: {
        'state-change': '0ms',
        'surface-enter': '0ms',
      },
      transitionTimingFunction: {
        'state-change': 'ease-out',
        'surface-enter': 'cubic-bezier(0.2, 0, 0, 1)',
      },
    },
  },
};
if (typeof module !== 'undefined') module.exports = globalThis.tailwind.config;
  </script>
  <link href="https://fonts.googleapis.com/css2?family=Alata&amp;display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Instrument+Sans:wght@400;500;600&amp;display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Source+Code+Pro:wght@500&amp;display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=block" rel="stylesheet">
  <link rel="stylesheet" href="<?php echo $base_url; ?>/css/style.css">
</head>
<body class="bg-light-surface dark:bg-dark-surface text-light-on-surface dark:text-dark-on-surface font-body antialiased">
  <div class="min-h-[1024px] flex flex-col bg-light-surface dark:bg-dark-surface" data-stitch-vh="min-h-[1024px]===min-h-screen">

    <!-- Top Navigation Bar -->
    <header class="sticky top-0 z-40 bg-light-surface-container-low/95 dark:bg-dark-surface-container-low/95 border-b border-light-outline-variant dark:border-dark-outline-variant">
      <div class="max-w-6xl mx-auto px-gutter-md md:px-gutter-xl h-24 flex items-center justify-between gap-gutter-md">
        <!-- Brand Logo -->
        <a href="<?php echo $base_url; ?>/" class="flex items-center shrink-0 focus-visible:outline focus-visible:outline-2 focus-visible:outline-accent rounded">
          <img src="<?php echo $base_url; ?>/images/logo.png" alt="TGV Manofacturación" class="h-16 md:h-20 w-auto brightness-0 invert">
        </a>

        <!-- Desktop Navigation -->
        <nav aria-label="Navegación principal" class="hidden md:flex items-center gap-gutter-lg">
          <?php $active = isset($page_active) ? $page_active : 'inicio'; ?>
          <a href="<?php echo $base_url; ?>/" class="py-1 border-b-2 <?php echo ($active === 'inicio') ? 'border-accent text-light-on-surface dark:text-dark-on-surface' : 'border-transparent text-light-on-surface-variant dark:text-dark-on-surface-variant hover:text-light-on-surface dark:hover:text-dark-on-surface'; ?> font-label text-label-lg transition-colors duration-state-change">
            <span data-design-text-token="label-lg">Inicio</span>
          </a>
          <a href="<?php echo $base_url; ?>/pages/nosotros.php" class="py-1 border-b-2 <?php echo ($active === 'nosotros') ? 'border-accent text-light-on-surface dark:text-dark-on-surface' : 'border-transparent text-light-on-surface-variant dark:text-dark-on-surface-variant hover:text-light-on-surface dark:hover:text-dark-on-surface'; ?> font-label text-label-lg transition-colors duration-state-change">
            <span data-design-text-token="label-lg">Nosotros</span>
          </a>
          <a href="<?php echo $base_url; ?>/pages/servicios.php" class="py-1 border-b-2 <?php echo ($active === 'servicios') ? 'border-accent text-light-on-surface dark:text-dark-on-surface' : 'border-transparent text-light-on-surface-variant dark:text-dark-on-surface-variant hover:text-light-on-surface dark:hover:text-dark-on-surface'; ?> font-label text-label-lg transition-colors duration-state-change">
            <span data-design-text-token="label-lg">Servicios</span>
          </a>
          <a href="<?php echo $base_url; ?>/pages/proyectos.php" class="py-1 border-b-2 <?php echo ($active === 'proyectos') ? 'border-accent text-light-on-surface dark:text-dark-on-surface' : 'border-transparent text-light-on-surface-variant dark:text-dark-on-surface-variant hover:text-light-on-surface dark:hover:text-dark-on-surface'; ?> font-label text-label-lg transition-colors duration-state-change">
            <span data-design-text-token="label-lg">Proyectos</span>
          </a>
          <a href="<?php echo $base_url; ?>/pages/contacto.php" class="py-1 border-b-2 <?php echo ($active === 'contacto') ? 'border-accent text-light-on-surface dark:text-dark-on-surface' : 'border-transparent text-light-on-surface-variant dark:text-dark-on-surface-variant hover:text-light-on-surface dark:hover:text-dark-on-surface'; ?> font-label text-label-lg transition-colors duration-state-change">
            <span data-design-text-token="label-lg">Contacto</span>
          </a>
        </nav>

        <!-- Header Actions -->
        <div class="flex items-center gap-gutter-sm md:gap-gutter-md shrink-0">
          <a href="tel:<?php echo htmlspecialchars($site_phone_tel); ?>" data-component-id="button-with-icon" data-component-type="button" data-component-variant="with-icon" class="hidden sm:inline-flex items-center justify-center gap-gutter-xs px-gutter-sm py-2 rounded text-light-on-surface dark:text-dark-on-surface font-label text-label-lg transition-colors duration-state-change ease-state-change hover:text-accent">
            <span class="material-symbols-outlined text-accent text-title-md" aria-hidden="true">call</span>
            <span data-design-text-token="label-lg">Llamar Ahora</span>
          </a>

          <a href="<?php echo $base_url; ?>/index.php#cotizar" data-component-id="button-primary" data-component-type="button" data-component-variant="primary" class="hidden sm:inline-flex items-center justify-center gap-gutter-sm px-gutter-md py-2.5 rounded bg-accent text-on-accent font-label text-label-lg transition-colors duration-state-change ease-state-change hover:bg-light-primary-container dark:hover:bg-dark-primary focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-accent">
            <span data-design-text-token="label-lg">Cotizar Obra</span>
          </a>

          <button id="mobileMenuToggle" type="button" class="md:hidden inline-flex items-center justify-center w-11 h-11 rounded border border-light-outline-variant dark:border-dark-outline-variant text-light-on-surface dark:text-dark-on-surface hover:text-accent transition-colors duration-state-change" aria-label="Abrir menú" aria-expanded="false" aria-controls="mobileMenu">
            <span class="material-symbols-outlined" aria-hidden="true">menu</span>
          </button>
        </div>
      </div>

      <!-- Mobile Menu -->
      <div id="mobileMenu" class="md:hidden hidden border-t border-light-outline-variant dark:border-dark-outline-variant bg-light-surface-container-low dark:bg-dark-surface-container-low">
        <nav aria-label="Navegación móvil" class="max-w-6xl mx-auto px-gutter-md py-gutter-md flex flex-col gap-gutter-sm">
          <a href="<?php echo $base_url; ?>/" class="py-2 font-label text-label-lg <?php echo ($active === 'inicio') ? 'text-accent' : 'text-light-on-surface dark:text-dark-on-surface'; ?>">Inicio</a>
          <a href="<?php echo $base_url; ?>/pages/nosotros.php" class="py-2 font-label text-label-lg <?php echo ($active === 'nosotros') ? 'text-accent' : 'text-light-on-surface dark:text-dark-on-surface'; ?>">Nosotros</a>
          <a href="<?php echo $base_url; ?>/pages/servicios.php" class="py-2 font-label text-label-lg <?php echo ($active === 'servicios') ? 'text-accent' : 'text-light-on-surface dark:text-dark-on-surface'; ?>">Servicios</a>
          <a href="<?php echo $base_url; ?>/pages/proyectos.php" class="py-2 font-label text-label-lg <?php echo ($active === 'proyectos') ? 'text-accent' : 'text-light-on-surface dark:text-dark-on-surface'; ?>">Proyectos</a>
          <a href="<?php echo $base_url; ?>/pages/contacto.php" class="py-2 font-label text-label-lg <?php echo ($active === 'contacto') ? 'text-accent' : 'text-light-on-surface dark:text-dark-on-surface'; ?>">Contacto</a>
          <div class="pt-gutter-sm flex flex-col gap-gutter-sm">
            <a href="tel:<?php echo htmlspecialchars($site_phone_tel); ?>" class="inline-flex items-center gap-gutter-xs py-2 text-light-on-surface dark:text-dark-on-surface font-label text-label-lg">
              <span class="material-symbols-outlined text-accent text-title-md" aria-hidden="true">call</span>
              <span>Llamar Ahora</span>
            </a>
            <a href="<?php echo $base_url; ?>/index.php#cotizar" class="inline-flex items-center justify-center gap-gutter-sm px-gutter-md py-2.5 rounded bg-accent text-on-accent font-label text-label-lg">
              <span>Cotizar Obra</span>
            </a>
          </div>
        </nav>
      </div>
    </header>
