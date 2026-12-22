<?php
$page_title = "Servicios";
$page_active = "servicios";
require_once '../includes/config.php';
require_once '../includes/header.php';
?>

    <main class="flex-1">
      <!-- Page Header -->
      <section class="relative overflow-hidden bg-light-surface-container-low dark:bg-dark-surface-container-low border-b border-light-outline-variant dark:border-dark-outline-variant">
        <div class="absolute inset-0">
          <img src="https://images.unsplash.com/photo-1504307651254-35680f356dfd?w=1600&q=80" alt="Estructura industrial en construcción" class="w-full h-full object-cover object-center opacity-20">
          <div class="absolute inset-0 bg-gradient-to-r from-dark-surface via-dark-surface/90 to-dark-surface/70"></div>
        </div>
        <div class="relative z-10 max-w-6xl mx-auto px-gutter-md md:px-gutter-xl py-16 md:py-24 reveal">
          <p class="font-label text-label-lg text-accent uppercase tracking-wider mb-gutter-sm">Servicios</p>
          <h1 class="font-display text-display-lg-mobile md:text-display-lg text-dark-on-surface uppercase text-balance">
            <span data-design-text-token="display-lg">Soluciones de Construcción</span>
          </h1>
          <p class="mt-gutter-md font-body text-body-lg text-dark-on-surface-variant max-w-2xl text-pretty">
            Ejecutamos proyectos con ingeniería precisa, manufactura estructural y control técnico en cada etapa.
          </p>
        </div>
      </section>

      <!-- Services Grid -->
      <section class="max-w-6xl mx-auto px-gutter-md md:px-gutter-xl py-section">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-gutter-lg">
          <article class="reveal reveal-delay-1 group overflow-hidden rounded-md bg-light-surface-container dark:bg-dark-surface-container border border-light-outline-variant dark:border-dark-outline-variant transition-colors duration-state-change hover:border-accent">
            <div class="aspect-[16/9] overflow-hidden bg-light-surface-container-highest dark:bg-dark-surface-container-highest">
              <img src="https://images.unsplash.com/photo-1565008447742-97f6f38c985c?w=1000&q=80" alt="Nave industrial" class="w-full h-full object-cover transition-transform duration-surface-enter group-hover:scale-105">
            </div>
            <div class="p-gutter-lg flex flex-col gap-gutter-sm">
              <div class="flex items-center gap-gutter-sm">
                <span class="material-symbols-outlined text-accent text-headline-md" aria-hidden="true">factory</span>
                <p class="font-label text-label-md text-accent uppercase tracking-wider">Industrial</p>
              </div>
              <h2 class="font-headline text-headline-md text-light-on-surface dark:text-dark-on-surface">Naves Industriales y Manufactura</h2>
              <p class="font-body text-body-md text-light-on-surface-variant dark:text-dark-on-surface-variant">Diseño y construcción de naves, plantas y espacios productivos con estructura metálica y soluciones a la medida.</p>
            </div>
          </article>

          <article class="reveal reveal-delay-1 group overflow-hidden rounded-md bg-light-surface-container dark:bg-dark-surface-container border border-light-outline-variant dark:border-dark-outline-variant transition-colors duration-state-change hover:border-accent">
            <div class="aspect-[16/9] overflow-hidden bg-light-surface-container-highest dark:bg-dark-surface-container-highest">
              <img src="https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?w=1000&q=80" alt="Edificio comercial" class="w-full h-full object-cover transition-transform duration-surface-enter group-hover:scale-105">
            </div>
            <div class="p-gutter-lg flex flex-col gap-gutter-sm">
              <div class="flex items-center gap-gutter-sm">
                <span class="material-symbols-outlined text-accent text-headline-md" aria-hidden="true">apartment</span>
                <p class="font-label text-label-md text-accent uppercase tracking-wider">Comercial</p>
              </div>
              <h2 class="font-headline text-headline-md text-light-on-surface dark:text-dark-on-surface">Edificación Comercial</h2>
              <p class="font-body text-body-md text-light-on-surface-variant dark:text-dark-on-surface-variant">Oficinas, plazas y espacios corporativos con acabados de alto desempeño y ejecución eficiente.</p>
            </div>
          </article>

          <article class="reveal reveal-delay-1 group overflow-hidden rounded-md bg-light-surface-container dark:bg-dark-surface-container border border-light-outline-variant dark:border-dark-outline-variant transition-colors duration-state-change hover:border-accent">
            <div class="aspect-[16/9] overflow-hidden bg-light-surface-container-highest dark:bg-dark-surface-container-highest">
              <img src="https://images.unsplash.com/photo-1613490493576-7fde63acd811?w=1000&q=80" alt="Residencia moderna" class="w-full h-full object-cover transition-transform duration-surface-enter group-hover:scale-105">
            </div>
            <div class="p-gutter-lg flex flex-col gap-gutter-sm">
              <div class="flex items-center gap-gutter-sm">
                <span class="material-symbols-outlined text-accent text-headline-md" aria-hidden="true">home</span>
                <p class="font-label text-label-md text-accent uppercase tracking-wider">Residencial</p>
              </div>
              <h2 class="font-headline text-headline-md text-light-on-surface dark:text-dark-on-surface">Construcción Residencial</h2>
              <p class="font-body text-body-md text-light-on-surface-variant dark:text-dark-on-surface-variant">Viviendas y desarrollos residenciales con diseño funcional, materiales de calidad y control de obra.</p>
            </div>
          </article>

          <article class="reveal reveal-delay-1 group overflow-hidden rounded-md bg-light-surface-container dark:bg-dark-surface-container border border-light-outline-variant dark:border-dark-outline-variant transition-colors duration-state-change hover:border-accent">
            <div class="aspect-[16/9] overflow-hidden bg-light-surface-container-highest dark:bg-dark-surface-container-highest">
              <img src="https://images.unsplash.com/photo-1590496793929-36417d3117de?w=1000&q=80" alt="Obra civil e infraestructura" class="w-full h-full object-cover transition-transform duration-surface-enter group-hover:scale-105">
            </div>
            <div class="p-gutter-lg flex flex-col gap-gutter-sm">
              <div class="flex items-center gap-gutter-sm">
                <span class="material-symbols-outlined text-accent text-headline-md" aria-hidden="true">construction</span>
                <p class="font-label text-label-md text-accent uppercase tracking-wider">Obra Civil</p>
              </div>
              <h2 class="font-headline text-headline-md text-light-on-surface dark:text-dark-on-surface">Obra Civil e Infraestructura</h2>
              <p class="font-body text-body-md text-light-on-surface-variant dark:text-dark-on-surface-variant">Cimentaciones, estructura, urbanización e infraestructura con respaldo técnico y seguridad en campo.</p>
            </div>
          </article>
        </div>
      </section>

      <!-- Trust Badges Bar -->
      <section class="border-t border-light-outline-variant dark:border-dark-outline-variant bg-light-surface-container-low dark:bg-dark-surface-container-low">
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
      <section class="border-t border-light-outline-variant dark:border-dark-outline-variant bg-light-surface dark:bg-dark-surface">
        <div class="max-w-6xl mx-auto px-gutter-md md:px-gutter-xl py-gutter-xl flex flex-col md:flex-row items-start md:items-center justify-between gap-gutter-lg reveal">
          <div>
            <h2 class="font-headline text-headline-md text-light-on-surface dark:text-dark-on-surface">¿Tienes un proyecto en mente?</h2>
            <p class="mt-2 font-body text-body-md text-light-on-surface-variant dark:text-dark-on-surface-variant">Recibe una cotización clara y un plan de ejecución profesional.</p>
          </div>
          <a href="<?php echo $base_url; ?>/index.php#cotizar" class="inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-3 rounded bg-accent text-on-accent font-label text-label-lg uppercase tracking-wider transition-colors duration-state-change ease-state-change hover:bg-light-primary-container dark:hover:bg-dark-primary focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-accent shrink-0">
            <span data-design-text-token="label-lg">Cotizar Obra</span>
          </a>
        </div>
      </section>
    </main>

<?php require_once '../includes/footer.php'; ?>
