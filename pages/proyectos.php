<?php
$page_title = "Proyectos";
$page_active = "proyectos";
require_once '../includes/config.php';
require_once '../includes/header.php';
?>

    <main class="flex-1">
      <!-- Page Header -->
      <section class="relative overflow-hidden bg-light-surface-container-low dark:bg-dark-surface-container-low border-b border-light-outline-variant dark:border-dark-outline-variant">
        <div class="absolute inset-0">
          <img src="https://images.unsplash.com/photo-1541888946425-d81bb19240f5?w=1600&q=80" alt="Obra en construcción" class="w-full h-full object-cover object-center opacity-20">
          <div class="absolute inset-0 bg-gradient-to-r from-dark-surface via-dark-surface/90 to-dark-surface/70"></div>
        </div>
        <div class="relative z-10 max-w-6xl mx-auto px-gutter-md md:px-gutter-xl py-16 md:py-24 reveal">
          <p class="font-label text-label-lg text-accent uppercase tracking-wider mb-gutter-sm">Portafolio</p>
          <h1 class="font-display text-display-lg-mobile md:text-display-lg text-dark-on-surface uppercase text-balance">
            <span data-design-text-token="display-lg">Nuestros Proyectos</span>
          </h1>
          <p class="mt-gutter-md font-body text-body-lg text-dark-on-surface-variant max-w-2xl text-pretty">
            Obras que reflejan nuestro compromiso con la precisión, la calidad y la entrega confiable.
          </p>
        </div>
      </section>

      <!-- Filterable Project Gallery -->
      <section class="max-w-6xl mx-auto px-gutter-md md:px-gutter-xl py-section">
        <div data-component-id="tabs-horizontal" data-component-type="tabs" data-component-variant="horizontal" class="flex flex-col gap-gutter-xl reveal">
          <div role="tablist" aria-label="Categorías de proyectos" class="flex flex-wrap items-center justify-center gap-gutter-lg md:gap-gutter-xl border-b border-light-outline-variant dark:border-dark-outline-variant">
            <button role="tab" type="button" data-category="todos" aria-selected="true" tabindex="0" class="gallery-tab pb-3 border-b-2 border-accent text-light-on-surface dark:text-dark-on-surface font-label text-label-lg uppercase tracking-wider transition-colors duration-state-change">
              <span data-design-text-token="label-lg">Todos</span>
            </button>
            <button role="tab" type="button" data-category="residencial" aria-selected="false" tabindex="-1" class="gallery-tab pb-3 border-b-2 border-transparent text-light-on-surface-variant dark:text-dark-on-surface-variant hover:text-light-on-surface dark:hover:text-dark-on-surface font-label text-label-lg uppercase tracking-wider transition-colors duration-state-change">
              <span data-design-text-token="label-lg">Residencial</span>
            </button>
            <button role="tab" type="button" data-category="comercial" aria-selected="false" tabindex="-1" class="gallery-tab pb-3 border-b-2 border-transparent text-light-on-surface-variant dark:text-dark-on-surface-variant hover:text-light-on-surface dark:hover:text-dark-on-surface font-label text-label-lg uppercase tracking-wider transition-colors duration-state-change">
              <span data-design-text-token="label-lg">Comercial</span>
            </button>
            <button role="tab" type="button" data-category="industrial" aria-selected="false" tabindex="-1" class="gallery-tab pb-3 border-b-2 border-transparent text-light-on-surface-variant dark:text-dark-on-surface-variant hover:text-light-on-surface dark:hover:text-dark-on-surface font-label text-label-lg uppercase tracking-wider transition-colors duration-state-change">
              <span data-design-text-token="label-lg">Industrial</span>
            </button>
            <button role="tab" type="button" data-category="civil" aria-selected="false" tabindex="-1" class="gallery-tab pb-3 border-b-2 border-transparent text-light-on-surface-variant dark:text-dark-on-surface-variant hover:text-light-on-surface dark:hover:text-dark-on-surface font-label text-label-lg uppercase tracking-wider transition-colors duration-state-change">
              <span data-design-text-token="label-lg">Obra Civil</span>
            </button>
          </div>

          <div id="gallery-grid" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-gutter-md">
            <article data-project-category="residencial" class="reveal reveal-delay-1 group overflow-hidden rounded bg-light-surface-container dark:bg-dark-surface-container border border-light-outline-variant dark:border-dark-outline-variant transition-colors duration-state-change hover:border-accent">
              <div class="aspect-[4/3] overflow-hidden bg-light-surface-container-highest dark:bg-dark-surface-container-highest">
                <img src="https://images.unsplash.com/photo-1613490493576-7fde63acd811?w=800&q=80" alt="Residencia Los Pinos" class="w-full h-full object-cover transition-transform duration-surface-enter group-hover:scale-105">
              </div>
              <div class="p-gutter-md">
                <h3 data-design-text-token="title-md" class="font-title text-title-md text-light-on-surface dark:text-dark-on-surface">Residencia Los Pinos</h3>
                <p data-design-text-token="label-sm" class="font-label text-label-sm text-light-on-surface-variant dark:text-dark-on-surface-variant mt-1">Residencial • Villa de lujo</p>
              </div>
            </article>

            <article data-project-category="comercial" class="reveal reveal-delay-1 group overflow-hidden rounded bg-light-surface-container dark:bg-dark-surface-container border border-light-outline-variant dark:border-dark-outline-variant transition-colors duration-state-change hover:border-accent">
              <div class="aspect-[4/3] overflow-hidden bg-light-surface-container-highest dark:bg-dark-surface-container-highest">
                <img src="https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?w=800&q=80" alt="Torre Corporativa TGV" class="w-full h-full object-cover transition-transform duration-surface-enter group-hover:scale-105">
              </div>
              <div class="p-gutter-md">
                <h3 data-design-text-token="title-md" class="font-title text-title-md text-light-on-surface dark:text-dark-on-surface">Torre Corporativa TGV</h3>
                <p data-design-text-token="label-sm" class="font-label text-label-sm text-light-on-surface-variant dark:text-dark-on-surface-variant mt-1">Comercial • 15 pisos</p>
              </div>
            </article>

            <article data-project-category="industrial" class="reveal reveal-delay-1 group overflow-hidden rounded bg-light-surface-container dark:bg-dark-surface-container border border-light-outline-variant dark:border-dark-outline-variant transition-colors duration-state-change hover:border-accent">
              <div class="aspect-[4/3] overflow-hidden bg-light-surface-container-highest dark:bg-dark-surface-container-highest">
                <img src="https://images.unsplash.com/photo-1565008447742-97f6f38c985c?w=800&q=80" alt="Planta Manufacturing" class="w-full h-full object-cover transition-transform duration-surface-enter group-hover:scale-105">
              </div>
              <div class="p-gutter-md">
                <h3 data-design-text-token="title-md" class="font-title text-title-md text-light-on-surface dark:text-dark-on-surface">Planta Manufacturing</h3>
                <p data-design-text-token="label-sm" class="font-label text-label-sm text-light-on-surface-variant dark:text-dark-on-surface-variant mt-1">Industrial • 50,000 m²</p>
              </div>
            </article>

            <article data-project-category="residencial" class="reveal reveal-delay-1 group overflow-hidden rounded bg-light-surface-container dark:bg-dark-surface-container border border-light-outline-variant dark:border-dark-outline-variant transition-colors duration-state-change hover:border-accent">
              <div class="aspect-[4/3] overflow-hidden bg-light-surface-container-highest dark:bg-dark-surface-container-highest">
                <img src="https://images.unsplash.com/photo-1600596542815-ffad4c1539a9?w=800&q=80" alt="Condominio Vista Verde" class="w-full h-full object-cover transition-transform duration-surface-enter group-hover:scale-105">
              </div>
              <div class="p-gutter-md">
                <h3 data-design-text-token="title-md" class="font-title text-title-md text-light-on-surface dark:text-dark-on-surface">Condominio Vista Verde</h3>
                <p data-design-text-token="label-sm" class="font-label text-label-sm text-light-on-surface-variant dark:text-dark-on-surface-variant mt-1">Residencial • 120 unidades</p>
              </div>
            </article>

            <article data-project-category="comercial" class="reveal reveal-delay-1 group overflow-hidden rounded bg-light-surface-container dark:bg-dark-surface-container border border-light-outline-variant dark:border-dark-outline-variant transition-colors duration-state-change hover:border-accent">
              <div class="aspect-[4/3] overflow-hidden bg-light-surface-container-highest dark:bg-dark-surface-container-highest">
                <img src="https://images.unsplash.com/photo-1481437156560-3205f6a55735?w=800&q=80" alt="Plaza Comercial Elite" class="w-full h-full object-cover transition-transform duration-surface-enter group-hover:scale-105">
              </div>
              <div class="p-gutter-md">
                <h3 data-design-text-token="title-md" class="font-title text-title-md text-light-on-surface dark:text-dark-on-surface">Plaza Comercial Elite</h3>
                <p data-design-text-token="label-sm" class="font-label text-label-sm text-light-on-surface-variant dark:text-dark-on-surface-variant mt-1">Comercial • Centro comercial</p>
              </div>
            </article>

            <article data-project-category="industrial" class="reveal reveal-delay-1 group overflow-hidden rounded bg-light-surface-container dark:bg-dark-surface-container border border-light-outline-variant dark:border-dark-outline-variant transition-colors duration-state-change hover:border-accent">
              <div class="aspect-[4/3] overflow-hidden bg-light-surface-container-highest dark:bg-dark-surface-container-highest">
                <img src="https://images.unsplash.com/photo-1513467535987-fd81bc7d62f8?w=800&q=80" alt="Centro Logístico TGV" class="w-full h-full object-cover transition-transform duration-surface-enter group-hover:scale-105">
              </div>
              <div class="p-gutter-md">
                <h3 data-design-text-token="title-md" class="font-title text-title-md text-light-on-surface dark:text-dark-on-surface">Centro Logístico TGV</h3>
                <p data-design-text-token="label-sm" class="font-label text-label-sm text-light-on-surface-variant dark:text-dark-on-surface-variant mt-1">Industrial • Última milla</p>
              </div>
            </article>

            <article data-project-category="civil" class="reveal reveal-delay-1 group overflow-hidden rounded bg-light-surface-container dark:bg-dark-surface-container border border-light-outline-variant dark:border-dark-outline-variant transition-colors duration-state-change hover:border-accent">
              <div class="aspect-[4/3] overflow-hidden bg-light-surface-container-highest dark:bg-dark-surface-container-highest">
                <img src="https://images.unsplash.com/photo-1586773860418-d37222d8fce3?w=800&q=80" alt="Hospital Regional" class="w-full h-full object-cover transition-transform duration-surface-enter group-hover:scale-105">
              </div>
              <div class="p-gutter-md">
                <h3 data-design-text-token="title-md" class="font-title text-title-md text-light-on-surface dark:text-dark-on-surface">Hospital Regional</h3>
                <p data-design-text-token="label-sm" class="font-label text-label-sm text-light-on-surface-variant dark:text-dark-on-surface-variant mt-1">Obra Civil • 200 camas</p>
              </div>
            </article>

            <article data-project-category="residencial" class="reveal reveal-delay-1 group overflow-hidden rounded bg-light-surface-container dark:bg-dark-surface-container border border-light-outline-variant dark:border-dark-outline-variant transition-colors duration-state-change hover:border-accent">
              <div class="aspect-[4/3] overflow-hidden bg-light-surface-container-highest dark:bg-dark-surface-container-highest">
                <img src="https://images.unsplash.com/photo-1512917774080-9991f1c4c750?w=800&q=80" alt="Residencias del Valle" class="w-full h-full object-cover transition-transform duration-surface-enter group-hover:scale-105">
              </div>
              <div class="p-gutter-md">
                <h3 data-design-text-token="title-md" class="font-title text-title-md text-light-on-surface dark:text-dark-on-surface">Residencias del Valle</h3>
                <p data-design-text-token="label-sm" class="font-label text-label-sm text-light-on-surface-variant dark:text-dark-on-surface-variant mt-1">Residencial • Complejo de lujo</p>
              </div>
            </article>
          </div>
        </div>
      </section>

      <!-- CTA strip -->
      <section class="border-t border-light-outline-variant dark:border-dark-outline-variant bg-light-surface-container-low dark:bg-dark-surface-container-low">
        <div class="max-w-6xl mx-auto px-gutter-md md:px-gutter-xl py-gutter-xl flex flex-col md:flex-row items-start md:items-center justify-between gap-gutter-lg reveal">
          <div>
            <h2 class="font-headline text-headline-md text-light-on-surface dark:text-dark-on-surface">¿Listo para construir tu próximo proyecto?</h2>
            <p class="mt-2 font-body text-body-md text-light-on-surface-variant dark:text-dark-on-surface-variant">Solicita una cotización técnica y recibe una propuesta a tu medida.</p>
          </div>
          <a href="<?php echo $base_url; ?>/pages/contacto.php" class="inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-3 rounded bg-accent text-on-accent font-label text-label-lg uppercase tracking-wider transition-colors duration-state-change ease-state-change hover:bg-light-primary-container dark:hover:bg-dark-primary focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-accent shrink-0">
            <span data-design-text-token="label-lg">Solicitar Cotización</span>
          </a>
        </div>
      </section>
    </main>

<?php require_once '../includes/footer.php'; ?>
