<?php
$page_title = "Nosotros";
$page_active = "nosotros";
require_once '../includes/config.php';
require_once '../includes/header.php';
?>

    <main class="flex-1">
      <!-- Page Header -->
      <section class="relative overflow-hidden bg-light-surface-container-low dark:bg-dark-surface-container-low border-b border-light-outline-variant dark:border-dark-outline-variant">
        <div class="absolute inset-0">
          <img src="https://images.unsplash.com/photo-1541888946425-d81bb19240f5?w=1600&q=80" alt="Equipo de construcción en obra" class="w-full h-full object-cover object-center opacity-20">
          <div class="absolute inset-0 bg-gradient-to-r from-dark-surface via-dark-surface/90 to-dark-surface/70"></div>
        </div>
        <div class="relative z-10 max-w-6xl mx-auto px-gutter-md md:px-gutter-xl py-16 md:py-24 reveal">
          <p class="font-label text-label-lg text-accent uppercase tracking-wider mb-gutter-sm">Nosotros</p>
          <h1 class="font-display text-display-lg-mobile md:text-display-lg text-dark-on-surface uppercase text-balance">
            <span data-design-text-token="display-lg">Construimos con Precisión</span>
          </h1>
          <p class="mt-gutter-md font-body text-body-lg text-dark-on-surface-variant max-w-2xl text-pretty">
            Más de 20 años transformando proyectos en obras sólidas, funcionales y entregadas con respaldo técnico.
          </p>
        </div>
      </section>

      <!-- About Content -->
      <section class="max-w-6xl mx-auto px-gutter-md md:px-gutter-xl py-section">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-start">
          <div class="lg:col-span-6 reveal">
            <div class="rounded-md overflow-hidden border border-light-outline-variant dark:border-dark-outline-variant bg-light-surface-container dark:bg-dark-surface-container">
              <img src="https://images.unsplash.com/photo-1504307651254-35680f356dfd?w=1200&q=80" alt="Construcción TGV Manofacturación" class="w-full h-full object-cover aspect-[4/3]">
            </div>
          </div>
          <div class="lg:col-span-6 flex flex-col gap-gutter-md reveal reveal-delay-1">
            <p class="font-label text-label-lg text-accent uppercase tracking-wider">Quiénes somos</p>
            <h2 class="font-headline text-headline-lg text-light-on-surface dark:text-dark-on-surface text-balance">Ingeniería y manufactura al servicio de tu obra</h2>
            <p class="font-body text-body-md text-light-on-surface-variant dark:text-dark-on-surface-variant text-pretty">
              En TGV Manofacturación desarrollamos proyectos residenciales, comerciales, industriales y de obra civil con un enfoque claro: calidad constructiva, cumplimiento y soluciones técnicas bien ejecutadas.
            </p>
            <p class="font-body text-body-md text-light-on-surface-variant dark:text-dark-on-surface-variant text-pretty">
              Nuestro equipo combina experiencia en campo, planeación y manufactura estructural para entregar resultados confiables, desde la cotización hasta la entrega final.
            </p>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md pt-gutter-sm">
              <div class="rounded bg-light-surface-container dark:bg-dark-surface-container border border-light-outline-variant dark:border-dark-outline-variant p-gutter-md">
                <p class="font-display text-headline-lg text-accent">20+</p>
                <p class="mt-1 font-label text-label-md text-light-on-surface-variant dark:text-dark-on-surface-variant uppercase tracking-wider">Años de experiencia</p>
              </div>
              <div class="rounded bg-light-surface-container dark:bg-dark-surface-container border border-light-outline-variant dark:border-dark-outline-variant p-gutter-md">
                <p class="font-display text-headline-lg text-accent">350+</p>
                <p class="mt-1 font-label text-label-md text-light-on-surface-variant dark:text-dark-on-surface-variant uppercase tracking-wider">Proyectos entregados</p>
              </div>
            </div>
          </div>
        </div>
      </section>

      <!-- Values -->
      <section class="border-t border-light-outline-variant dark:border-dark-outline-variant bg-light-surface-container-low dark:bg-dark-surface-container-low">
        <div class="max-w-6xl mx-auto px-gutter-md md:px-gutter-xl py-section">
          <div class="max-w-2xl mb-gutter-xl reveal">
            <p class="font-label text-label-lg text-accent uppercase tracking-wider mb-gutter-sm">Nuestro enfoque</p>
            <h2 class="font-headline text-headline-lg text-light-on-surface dark:text-dark-on-surface">Lo que nos define</h2>
          </div>

          <div class="grid grid-cols-1 md:grid-cols-3 gap-gutter-md">
            <article class="reveal reveal-delay-1 rounded-md bg-light-surface-container dark:bg-dark-surface-container border border-light-outline-variant dark:border-dark-outline-variant p-gutter-lg flex flex-col gap-gutter-sm">
              <span class="material-symbols-outlined text-accent text-headline-lg" aria-hidden="true">verified_user</span>
              <h3 class="font-title text-title-lg text-light-on-surface dark:text-dark-on-surface">Calidad y seguridad</h3>
              <p class="font-body text-body-md text-light-on-surface-variant dark:text-dark-on-surface-variant">Procesos constructivos controlados, materiales confiables y ejecución responsable en cada obra.</p>
            </article>

            <article class="reveal reveal-delay-2 rounded-md bg-light-surface-container dark:bg-dark-surface-container border border-light-outline-variant dark:border-dark-outline-variant p-gutter-lg flex flex-col gap-gutter-sm">
              <span class="material-symbols-outlined text-accent text-headline-lg" aria-hidden="true">engineering</span>
              <h3 class="font-title text-title-lg text-light-on-surface dark:text-dark-on-surface">Respaldo técnico</h3>
              <p class="font-body text-body-md text-light-on-surface-variant dark:text-dark-on-surface-variant">Acompañamiento profesional desde la planeación hasta la entrega para tomar decisiones acertadas.</p>
            </article>

            <article class="reveal reveal-delay-3 rounded-md bg-light-surface-container dark:bg-dark-surface-container border border-light-outline-variant dark:border-dark-outline-variant p-gutter-lg flex flex-col gap-gutter-sm">
              <span class="material-symbols-outlined text-accent text-headline-lg" aria-hidden="true">schedule</span>
              <h3 class="font-title text-title-lg text-light-on-surface dark:text-dark-on-surface">Compromiso en entrega</h3>
              <p class="font-body text-body-md text-light-on-surface-variant dark:text-dark-on-surface-variant">Planeamos y ejecutamos con claridad para cumplir tiempos y objetivos sin sacrificar calidad.</p>
            </article>
          </div>
        </div>
      </section>

      <!-- Trust Badges Bar -->
      <section class="border-t border-light-outline-variant dark:border-dark-outline-variant bg-light-surface dark:bg-dark-surface">
        <div class="max-w-4xl mx-auto px-gutter-md md:px-gutter-xl py-gutter-xl flex flex-wrap items-center justify-center gap-gutter-xl md:gap-section reveal">
          <div class="flex items-center gap-gutter-sm">
            <span class="material-symbols-outlined text-accent text-headline-md" aria-hidden="true">verified_user</span>
            <span data-design-text-token="label-lg" class="font-label text-label-lg text-light-on-surface dark:text-dark-on-surface">Certificados y Asegurados</span>
          </div>
          <div class="flex items-center gap-gutter-sm">
            <span class="material-symbols-outlined text-accent text-headline-md" aria-hidden="true">star</span>
            <span data-design-text-token="label-lg" class="font-label text-label-lg text-light-on-surface dark:text-dark-on-surface">Calificación 5 Estrellas</span>
          </div>
          <div class="flex items-center gap-gutter-sm">
            <span class="material-symbols-outlined text-accent text-headline-md" aria-hidden="true">engineering</span>
            <span data-design-text-token="label-lg" class="font-label text-label-lg text-light-on-surface dark:text-dark-on-surface">Inspección Técnica Gratuita</span>
          </div>
        </div>
      </section>

      <!-- CTA strip -->
      <section class="border-t border-light-outline-variant dark:border-dark-outline-variant bg-light-surface-container-low dark:bg-dark-surface-container-low">
        <div class="max-w-6xl mx-auto px-gutter-md md:px-gutter-xl py-gutter-xl flex flex-col md:flex-row items-start md:items-center justify-between gap-gutter-lg reveal">
          <div>
            <h2 class="font-headline text-headline-md text-light-on-surface dark:text-dark-on-surface">Construyamos tu próximo proyecto</h2>
            <p class="mt-2 font-body text-body-md text-light-on-surface-variant dark:text-dark-on-surface-variant">Solicita una cotización y recibe atención técnica personalizada.</p>
          </div>
          <a href="<?php echo $base_url; ?>/index.php#cotizar" class="inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-3 rounded bg-accent text-on-accent font-label text-label-lg uppercase tracking-wider transition-colors duration-state-change ease-state-change hover:bg-light-primary-container dark:hover:bg-dark-primary focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-accent shrink-0">
            <span data-design-text-token="label-lg">Cotizar Obra</span>
          </a>
        </div>
      </section>
    </main>

<?php require_once '../includes/footer.php'; ?>
