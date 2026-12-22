<?php
$page_active = 'inicio';
require_once 'includes/config.php';
require_once 'includes/header.php';
?>

    <main class="flex-1">
      <!-- Hero Section -->
      <section id="inicio" class="relative overflow-hidden bg-light-surface-container-low dark:bg-dark-surface-container-low">
        <div class="absolute inset-0">
          <img src="<?php echo $base_url; ?>/images/edificio1.jpg" alt="Complejo arquitectónico moderno construido por TGV Manofacturación al anochecer" class="w-full h-full object-cover object-center">
          <div class="absolute inset-0 bg-gradient-to-r from-dark-surface via-dark-surface/80 to-dark-surface/35"></div>
          <div class="absolute inset-0 bg-gradient-to-t from-dark-surface via-transparent to-dark-surface/40"></div>
        </div>

        <div class="relative z-10 max-w-6xl mx-auto px-gutter-md md:px-gutter-xl pt-16 pb-36 md:pt-24 md:pb-44">
          <div class="max-w-xl flex flex-col gap-gutter-md reveal">
            <h1 class="font-display text-display-lg-mobile md:text-display-lg text-dark-on-surface uppercase text-balance">
              <span data-design-text-token="display-lg">Construcción e Ingeniería de Precisión</span>
            </h1>

            <p class="font-title text-title-lg text-dark-on-surface text-pretty">
              <span data-design-text-token="title-lg">Construidos para durar. Respaldo técnico en cada obra.</span>
            </p>

            <p class="font-body text-body-md text-dark-on-surface-variant text-pretty max-w-prose">
              <span data-design-text-token="body-md">Naves industriales, edificaciones comerciales y proyectos residenciales llave en mano con manufactura estructural propia.</span>
            </p>

            <div class="flex flex-wrap items-center gap-gutter-md pt-gutter-sm">
              <a href="#cotizar" data-component-id="button-primary" data-component-type="button" data-component-variant="primary" class="inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-3 rounded bg-accent text-on-accent font-label text-label-lg uppercase tracking-wider transition-colors duration-state-change ease-state-change hover:bg-light-primary-container dark:hover:bg-dark-primary focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-accent">
                <span data-design-text-token="label-lg">Solicitar Cotización</span>
              </a>

              <a href="#proyectos" data-component-id="button-secondary" data-component-type="button" data-component-variant="secondary" class="inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-3 rounded border border-accent text-accent bg-dark-surface/60 font-label text-label-lg uppercase tracking-wider transition-colors duration-state-change ease-state-change hover:bg-accent/15 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-accent">
                <span data-design-text-token="label-lg">Nuestros Proyectos</span>
              </a>
            </div>
          </div>
        </div>
      </section>

      <!-- Overlapping Estimate Request Card -->
      <section id="cotizar" class="relative z-20 -mt-24 px-gutter-md md:px-gutter-xl">
        <div class="max-w-5xl mx-auto">
          <article data-component-id="card-elevated" data-component-type="card" data-component-variant="elevated" class="reveal rounded-md bg-light-surface-container-high dark:bg-dark-surface-container-high border border-light-outline-variant dark:border-dark-outline-variant p-gutter-lg md:p-gutter-xl shadow-2xl">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-center">
              <!-- Left Copy -->
              <div class="lg:col-span-5 flex flex-col gap-gutter-md">
                <h2 class="font-headline text-headline-lg text-light-on-surface dark:text-dark-on-surface text-balance">
                  <span data-design-text-token="headline-lg">Solicita tu Cotización</span>
                </h2>
                <p class="font-body text-body-md text-light-on-surface-variant dark:text-dark-on-surface-variant text-pretty">
                  <span data-design-text-token="body-md">Recibe una evaluación técnica y presupuesto detallado para tu obra civil, nave industrial o desarrollo comercial.</span>
                </p>
                <div class="pt-gutter-xs">
                  <a href="<?php echo $base_url; ?>/pages/proyectos.php" data-component-id="button-secondary" data-component-type="button" data-component-variant="secondary" class="inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-2.5 rounded border border-accent text-accent bg-transparent font-label text-label-lg uppercase tracking-wider transition-colors duration-state-change ease-state-change hover:bg-accent/10">
                    <span data-design-text-token="label-lg">Ver Portafolio</span>
                  </a>
                </div>
              </div>

              <!-- Right Form -->
              <div class="lg:col-span-7">
                <form id="quote-form" data-fake-form data-confirmation="quote-confirmation" class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md">
                  <label data-component-id="input-field-text" data-component-type="input-field" data-component-variant="text" class="flex flex-col gap-gutter-xs">
                    <span data-design-text-token="label-md" class="font-label text-label-md text-light-on-surface-variant dark:text-dark-on-surface-variant">Nombre</span>
                    <input type="text" name="nombre" required placeholder="Nombre o empresa" class="w-full px-3 py-2.5 rounded bg-light-surface-container-low dark:bg-dark-surface-container-low border border-light-outline-variant dark:border-dark-outline-variant text-light-on-surface dark:text-dark-on-surface placeholder:text-light-outline dark:placeholder:text-dark-outline font-body text-body-md focus:border-accent focus:ring-1 focus:ring-accent focus:outline-none transition-colors duration-state-change">
                  </label>

                  <label data-component-id="input-field-tel" data-component-type="input-field" data-component-variant="text" class="flex flex-col gap-gutter-xs">
                    <span data-design-text-token="label-md" class="font-label text-label-md text-light-on-surface-variant dark:text-dark-on-surface-variant">Teléfono</span>
                    <input type="tel" name="telefono" required inputmode="numeric" placeholder="<?php echo htmlspecialchars($site_phone); ?>" class="w-full px-3 py-2.5 rounded bg-light-surface-container-low dark:bg-dark-surface-container-low border border-light-outline-variant dark:border-dark-outline-variant text-light-on-surface dark:text-dark-on-surface placeholder:text-light-outline dark:placeholder:text-dark-outline font-mono text-mono-md focus:border-accent focus:ring-1 focus:ring-accent focus:outline-none transition-colors duration-state-change">
                  </label>

                  <label data-component-id="input-field-text" data-component-type="input-field" data-component-variant="text" class="sm:col-span-2 flex flex-col gap-gutter-xs">
                    <span data-design-text-token="label-md" class="font-label text-label-md text-light-on-surface-variant dark:text-dark-on-surface-variant">Tipo de Proyecto</span>
                    <select name="servicio" class="w-full px-3 py-2.5 rounded bg-light-surface-container-low dark:bg-dark-surface-container-low border border-light-outline-variant dark:border-dark-outline-variant text-light-on-surface dark:text-dark-on-surface font-body text-body-md focus:border-accent focus:ring-1 focus:ring-accent focus:outline-none transition-colors duration-state-change">
                      <option value="industrial">Nave Industrial y Manufactura</option>
                      <option value="comercial">Edificación Comercial</option>
                      <option value="residencial">Construcción Residencial</option>
                      <option value="civil">Obra Civil e Infraestructura</option>
                    </select>
                  </label>

                  <div class="sm:col-span-2 pt-gutter-xs">
                    <button data-component-id="button-primary" data-component-type="button" data-component-variant="primary" type="submit" class="w-full inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-3 rounded bg-accent text-on-accent font-label text-label-lg transition-colors duration-state-change ease-state-change hover:bg-light-primary-container dark:hover:bg-dark-primary focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-accent">
                      <span data-design-text-token="label-lg">Enviar Solicitud</span>
                    </button>
                  </div>
                </form>

                <!-- Inline Form Confirmation -->
                <div id="quote-confirmation" hidden class="rounded bg-light-surface-container-low dark:bg-dark-surface-container-low border border-accent p-gutter-lg flex items-start gap-gutter-md">
                  <span class="material-symbols-outlined text-accent text-headline-md shrink-0" aria-hidden="true">check_circle</span>
                  <div class="flex flex-col gap-gutter-xs">
                    <h3 data-design-text-token="title-md" class="font-title text-title-md text-light-on-surface dark:text-dark-on-surface">Solicitud recibida</h3>
                    <p data-design-text-token="body-md" class="font-body text-body-md text-light-on-surface-variant dark:text-dark-on-surface-variant">Un ingeniero de TGV Manofacturación se pondrá en contacto contigo en menos de 24 horas hábiles.</p>
                  </div>
                </div>
              </div>
            </div>
          </article>
        </div>
      </section>

      <!-- Metrics Strip -->
      <section class="border-y border-light-outline-variant dark:border-dark-outline-variant bg-light-surface dark:bg-dark-surface">
        <div class="max-w-6xl mx-auto px-gutter-md md:px-gutter-xl py-gutter-xl">
          <div class="grid grid-cols-2 md:grid-cols-4 gap-gutter-lg reveal">
            <div class="flex flex-col gap-gutter-xs">
              <p class="font-display text-headline-lg md:text-display-lg-mobile text-accent">20+</p>
              <p class="font-label text-label-md text-light-on-surface-variant dark:text-dark-on-surface-variant uppercase tracking-wider">Años de experiencia</p>
            </div>
            <div class="flex flex-col gap-gutter-xs">
              <p class="font-display text-headline-lg md:text-display-lg-mobile text-accent">350+</p>
              <p class="font-label text-label-md text-light-on-surface-variant dark:text-dark-on-surface-variant uppercase tracking-wider">Proyectos entregados</p>
            </div>
            <div class="flex flex-col gap-gutter-xs">
              <p class="font-display text-headline-lg md:text-display-lg-mobile text-accent">4</p>
              <p class="font-label text-label-md text-light-on-surface-variant dark:text-dark-on-surface-variant uppercase tracking-wider">Líneas de servicio</p>
            </div>
            <div class="flex flex-col gap-gutter-xs">
              <p class="font-display text-headline-lg md:text-display-lg-mobile text-accent">24h</p>
              <p class="font-label text-label-md text-light-on-surface-variant dark:text-dark-on-surface-variant uppercase tracking-wider">Respuesta a cotización</p>
            </div>
          </div>
        </div>
      </section>

      <!-- Services Summary -->
      <section id="servicios" class="max-w-6xl mx-auto px-gutter-md md:px-gutter-xl py-section">
        <div class="flex flex-col md:flex-row md:items-end md:justify-between gap-gutter-md mb-gutter-xl reveal">
          <div class="max-w-2xl">
            <p class="font-label text-label-lg text-accent uppercase tracking-wider mb-gutter-sm">Servicios</p>
            <h2 class="font-headline text-headline-lg text-light-on-surface dark:text-dark-on-surface text-balance">Soluciones de construcción para cada proyecto</h2>
          </div>
          <a href="<?php echo $base_url; ?>/pages/servicios.php" class="inline-flex items-center gap-gutter-xs font-label text-label-lg text-accent hover:text-light-primary-container dark:hover:text-dark-primary transition-colors duration-state-change shrink-0">
            <span data-design-text-token="label-lg">Ver todos los servicios</span>
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
          </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-gutter-md">
          <article class="reveal reveal-delay-1 rounded-md bg-light-surface-container dark:bg-dark-surface-container border border-light-outline-variant dark:border-dark-outline-variant p-gutter-lg flex flex-col gap-gutter-sm transition-colors duration-state-change hover:border-accent">
            <span class="material-symbols-outlined text-accent text-headline-lg" aria-hidden="true">factory</span>
            <p class="font-label text-label-md text-accent uppercase tracking-wider">Industrial</p>
            <h3 class="font-title text-title-lg text-light-on-surface dark:text-dark-on-surface">Naves Industriales y Manufactura</h3>
            <p class="font-body text-body-md text-light-on-surface-variant dark:text-dark-on-surface-variant">Diseño y construcción de naves, plantas y espacios productivos con estructura metálica y soluciones a la medida.</p>
          </article>

          <article class="reveal reveal-delay-2 rounded-md bg-light-surface-container dark:bg-dark-surface-container border border-light-outline-variant dark:border-dark-outline-variant p-gutter-lg flex flex-col gap-gutter-sm transition-colors duration-state-change hover:border-accent">
            <span class="material-symbols-outlined text-accent text-headline-lg" aria-hidden="true">apartment</span>
            <p class="font-label text-label-md text-accent uppercase tracking-wider">Comercial</p>
            <h3 class="font-title text-title-lg text-light-on-surface dark:text-dark-on-surface">Edificación Comercial</h3>
            <p class="font-body text-body-md text-light-on-surface-variant dark:text-dark-on-surface-variant">Oficinas, plazas y espacios corporativos con acabados de alto desempeño y ejecución eficiente.</p>
          </article>

          <article class="reveal reveal-delay-3 rounded-md bg-light-surface-container dark:bg-dark-surface-container border border-light-outline-variant dark:border-dark-outline-variant p-gutter-lg flex flex-col gap-gutter-sm transition-colors duration-state-change hover:border-accent">
            <span class="material-symbols-outlined text-accent text-headline-lg" aria-hidden="true">home</span>
            <p class="font-label text-label-md text-accent uppercase tracking-wider">Residencial</p>
            <h3 class="font-title text-title-lg text-light-on-surface dark:text-dark-on-surface">Construcción Residencial</h3>
            <p class="font-body text-body-md text-light-on-surface-variant dark:text-dark-on-surface-variant">Viviendas y desarrollos residenciales con diseño funcional, materiales de calidad y control de obra.</p>
          </article>

          <article class="reveal reveal-delay-4 rounded-md bg-light-surface-container dark:bg-dark-surface-container border border-light-outline-variant dark:border-dark-outline-variant p-gutter-lg flex flex-col gap-gutter-sm transition-colors duration-state-change hover:border-accent">
            <span class="material-symbols-outlined text-accent text-headline-lg" aria-hidden="true">construction</span>
            <p class="font-label text-label-md text-accent uppercase tracking-wider">Obra Civil</p>
            <h3 class="font-title text-title-lg text-light-on-surface dark:text-dark-on-surface">Obra Civil e Infraestructura</h3>
            <p class="font-body text-body-md text-light-on-surface-variant dark:text-dark-on-surface-variant">Cimentaciones, estructura, urbanización e infraestructura con respaldo técnico y seguridad en campo.</p>
          </article>
        </div>
      </section>

      <!-- Filterable Project Gallery -->
      <section id="proyectos" class="max-w-6xl mx-auto px-gutter-md md:px-gutter-xl py-section">
        <div data-component-id="tabs-horizontal" data-component-type="tabs" data-component-variant="horizontal" class="flex flex-col gap-gutter-xl reveal">
          <div role="tablist" aria-label="Categorías de proyectos" class="flex flex-wrap items-center justify-center gap-gutter-lg md:gap-gutter-xl border-b border-light-outline-variant dark:border-dark-outline-variant">
            <button role="tab" type="button" data-category="todos" aria-selected="true" tabindex="0" class="gallery-tab pb-3 border-b-2 border-accent text-light-on-surface dark:text-dark-on-surface font-label text-label-lg uppercase tracking-wider transition-colors duration-state-change">
              <span data-design-text-token="label-lg">Todos</span>
            </button>
            <button role="tab" type="button" data-category="residencial" aria-selected="false" tabindex="-1" class="gallery-tab pb-3 border-b-2 border-transparent text-light-on-surface-variant dark:text-dark-on-surface-variant hover:text-light-on-surface dark:hover:text-dark-on-surface font-label text-label-lg uppercase tracking-wider transition-colors duration-state-change">
              <span data-design-text-token="label-lg">Residencial</span>
            </button>
            <button role="tab" type="button" data-category="industrial" aria-selected="false" tabindex="-1" class="gallery-tab pb-3 border-b-2 border-transparent text-light-on-surface-variant dark:text-dark-on-surface-variant hover:text-light-on-surface dark:hover:text-dark-on-surface font-label text-label-lg uppercase tracking-wider transition-colors duration-state-change">
              <span data-design-text-token="label-lg">Industrial</span>
            </button>
            <button role="tab" type="button" data-category="comercial" aria-selected="false" tabindex="-1" class="gallery-tab pb-3 border-b-2 border-transparent text-light-on-surface-variant dark:text-dark-on-surface-variant hover:text-light-on-surface dark:hover:text-dark-on-surface font-label text-label-lg uppercase tracking-wider transition-colors duration-state-change">
              <span data-design-text-token="label-lg">Comercial</span>
            </button>
            <button role="tab" type="button" data-category="civil" aria-selected="false" tabindex="-1" class="gallery-tab pb-3 border-b-2 border-transparent text-light-on-surface-variant dark:text-dark-on-surface-variant hover:text-light-on-surface dark:hover:text-dark-on-surface font-label text-label-lg uppercase tracking-wider transition-colors duration-state-change">
              <span data-design-text-token="label-lg">Obra Civil</span>
            </button>
          </div>

          <!-- 4x2 Project Grid -->
          <div id="gallery-grid" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-gutter-md">
            <article data-project-category="residencial" data-component-id="card-interactive" data-component-type="card" data-component-variant="interactive" class="reveal reveal-delay-1 group overflow-hidden rounded bg-light-surface-container dark:bg-dark-surface-container border border-light-outline-variant dark:border-dark-outline-variant transition-colors duration-state-change hover:border-accent">
              <div class="aspect-[4/3] overflow-hidden bg-light-surface-container-highest dark:bg-dark-surface-container-highest">
                <img src="https://lh3.googleusercontent.com/aida/ALJJyrCiIR8mY8XnriA9k0IH5_VA85HAGyYMf9zUHAuaOOEAV6oeFn6q5pujUYJmfETplzMoRpjlHqX6JP1NlGG5FYDTKju-IaF3oMME4FhCulRBaNLxqnFZqdUUGLQ7guvb4FHWl8DhLpKmTAPVqS7Ut8YEtyf10XWu7RQzk1ZcHTa1brgVz4bSq6byOCxLsHjvrfV7fU1UBdPDABdcKSPDyXYqsMvDT45JS7-gThtR8LtU0RfGbtiGCQ" alt="Residencia Bosque Real construida en acero y madera" class="w-full h-full object-cover transition-transform duration-surface-enter group-hover:scale-105">
              </div>
              <div class="p-gutter-md">
                <h3 data-design-text-token="title-md" class="font-title text-title-md text-light-on-surface dark:text-dark-on-surface">Residencia Bosque Real</h3>
                <p data-design-text-token="label-sm" class="font-label text-label-sm text-light-on-surface-variant dark:text-dark-on-surface-variant mt-1">Residencial • 480 m²</p>
              </div>
            </article>

            <article data-project-category="industrial" data-component-id="card-interactive" data-component-type="card" data-component-variant="interactive" class="reveal reveal-delay-1 group overflow-hidden rounded bg-light-surface-container dark:bg-dark-surface-container border border-light-outline-variant dark:border-dark-outline-variant transition-colors duration-state-change hover:border-accent">
              <div class="aspect-[4/3] overflow-hidden bg-light-surface-container-highest dark:bg-dark-surface-container-highest">
                <img src="https://lh3.googleusercontent.com/aida/ALJJyrDQD6lBAD_h8S7d1tw6VPgEa83M5InAnBIbpfgeoN2739i1ODa5fCbdqF_vPPBeQNgtwBkDmwQQ7edi8scnTX0VO38ZWfLyDHhH8fxie2L1XZe-wIGXuk0TwT-BgGtV1boDGY2QM1kUgviTNFL8HORFLZXu4IuIp7hutBuT989aC4Nt5Bt2mAkmOIyr2W7NCifxk3ufTtmnh9GX2aSaIGr8Ach4mb9cZJcukgvAyZuxEwEYXRJPvw" alt="Planta Logística Norte con fachada metálica" class="w-full h-full object-cover transition-transform duration-surface-enter group-hover:scale-105">
              </div>
              <div class="p-gutter-md">
                <h3 data-design-text-token="title-md" class="font-title text-title-md text-light-on-surface dark:text-dark-on-surface">Planta Logística Norte</h3>
                <p data-design-text-token="label-sm" class="font-label text-label-sm text-light-on-surface-variant dark:text-dark-on-surface-variant mt-1">Industrial • 6,400 m²</p>
              </div>
            </article>

            <article data-project-category="comercial" data-component-id="card-interactive" data-component-type="card" data-component-variant="interactive" class="reveal reveal-delay-1 group overflow-hidden rounded bg-light-surface-container dark:bg-dark-surface-container border border-light-outline-variant dark:border-dark-outline-variant transition-colors duration-state-change hover:border-accent">
              <div class="aspect-[4/3] overflow-hidden bg-light-surface-container-highest dark:bg-dark-surface-container-highest">
                <img src="https://lh3.googleusercontent.com/aida/ALJJyrDNxk4bpvsJPETrTLLsTVsjePHfyp7937nDAFTba1OOOhDP84icFk5smpTiTVJXa8YQZLxKNxAlV3RsZ5jiG-3-xGbU_v40ilzPUrHuzi5f01VMjEw2yrWMKrLM8-Jprqv7Rq3pVvFX9PhGTZdMCYVJgSNMi3s6NbYpSSU2H_DFnKP0nsZ4-eJmmWK8sBvmNF1SPGiF9KzRf6h5YzuMUEfB5rKpLw1YLYuTsSbS6AEMFmD68iQmhg" alt="Centro Empresarial Alameda con muro cortina de vidrio" class="w-full h-full object-cover transition-transform duration-surface-enter group-hover:scale-105">
              </div>
              <div class="p-gutter-md">
                <h3 data-design-text-token="title-md" class="font-title text-title-md text-light-on-surface dark:text-dark-on-surface">Centro Empresarial Alameda</h3>
                <p data-design-text-token="label-sm" class="font-label text-label-sm text-light-on-surface-variant dark:text-dark-on-surface-variant mt-1">Comercial • 3,150 m²</p>
              </div>
            </article>

            <article data-project-category="industrial" data-component-id="card-interactive" data-component-type="card" data-component-variant="interactive" class="reveal reveal-delay-1 group overflow-hidden rounded bg-light-surface-container dark:bg-dark-surface-container border border-light-outline-variant dark:border-dark-outline-variant transition-colors duration-state-change hover:border-accent">
              <div class="aspect-[4/3] overflow-hidden bg-light-surface-container-highest dark:bg-dark-surface-container-highest">
                <img src="https://lh3.googleusercontent.com/aida/ALJJyrDbadYGeu-VBl-q-NhVRROJGiPWE0T8-0k9GvH1W_eDzA17AuCU5NpMgaEvaKY7is8Y1prqEcDKBFkgtIWMBJ3StjcNYamwqxE7gxbJYYFGyH2_tp1X3kPTKuWIBF0qZfRjhT2rmTNGukVADnf3tFz7jLnjI60DdKYEDWLP2tCsShcH0fqZYFzOvxf9J9dx7L8BXPoLt43zxumQU_bYA3RbG5SOy9GA2nTtmkscmhyiUWjI5a4Dww" alt="Nave de Manufactura Avanzada con estructura de acero" class="w-full h-full object-cover transition-transform duration-surface-enter group-hover:scale-105">
              </div>
              <div class="p-gutter-md">
                <h3 data-design-text-token="title-md" class="font-title text-title-md text-light-on-surface dark:text-dark-on-surface">Nave Manufactura Bajío</h3>
                <p data-design-text-token="label-sm" class="font-label text-label-sm text-light-on-surface-variant dark:text-dark-on-surface-variant mt-1">Industrial • 8,200 m²</p>
              </div>
            </article>

            <article data-project-category="residencial" data-component-id="card-interactive" data-component-type="card" data-component-variant="interactive" class="reveal reveal-delay-1 group overflow-hidden rounded bg-light-surface-container dark:bg-dark-surface-container border border-light-outline-variant dark:border-dark-outline-variant transition-colors duration-state-change hover:border-accent">
              <div class="aspect-[4/3] overflow-hidden bg-light-surface-container-highest dark:bg-dark-surface-container-highest">
                <img src="https://lh3.googleusercontent.com/aida/ALJJyrC874fXTD5o1D7_IWKCMbwaZEFpbdUUiVJOCUeA-OmFqc-c1Dicl8xVj8NqZz_ys3hRYph-zltCuqpkRXpZyX712gVzpPnCgsDPsSMFOSdyIcSjbh0TfVU1x7Fn5r9oNZk-pAx0guePYp-pspBAHI2TQmYJmVUfJt5ndxjkyh5WES08op96ZwZMeE8Qxcv6UvG_SNoYVMTqC_6y1k9owGW_Xi0Itz-liu2AufyzSFqX9TFkEh_Rxw" alt="Casa Mirador de concreto aparente y cristal" class="w-full h-full object-cover transition-transform duration-surface-enter group-hover:scale-105">
              </div>
              <div class="p-gutter-md">
                <h3 data-design-text-token="title-md" class="font-title text-title-md text-light-on-surface dark:text-dark-on-surface">Casa Mirador Sur</h3>
                <p data-design-text-token="label-sm" class="font-label text-label-sm text-light-on-surface-variant dark:text-dark-on-surface-variant mt-1">Residencial • 360 m²</p>
              </div>
            </article>

            <article data-project-category="comercial" data-component-id="card-interactive" data-component-type="card" data-component-variant="interactive" class="reveal reveal-delay-1 group overflow-hidden rounded bg-light-surface-container dark:bg-dark-surface-container border border-light-outline-variant dark:border-dark-outline-variant transition-colors duration-state-change hover:border-accent">
              <div class="aspect-[4/3] overflow-hidden bg-light-surface-container-highest dark:bg-dark-surface-container-highest">
                <img src="https://lh3.googleusercontent.com/aida/ALJJyrA_1LUwY7o_ItQaKlAc26vd2zu62THvE1I0e35HyHJV_dlHZQZeeKBBYH9a4SvfvSx1jER3n5ICjlfpHIZ1hX5fWxLD7Pr7e86jVBVj0Fgp13uU5gZEVCQa_uNsYRALjZ4Q0zTw18CvU60lQVLYEm7Me174ApCDln-IsrY8D2UgiwvqloRiyXji3YsCRGx4ndNGoUj1-UGNrL9hKxZo4jnUY5OmhBdPk0im81BCWIDSZS2PqVrrKg" alt="Corporativo Vértice de concreto y madera" class="w-full h-full object-cover transition-transform duration-surface-enter group-hover:scale-105">
              </div>
              <div class="p-gutter-md">
                <h3 data-design-text-token="title-md" class="font-title text-title-md text-light-on-surface dark:text-dark-on-surface">Corporativo Vértice</h3>
                <p data-design-text-token="label-sm" class="font-label text-label-sm text-light-on-surface-variant dark:text-dark-on-surface-variant mt-1">Comercial • 2,900 m²</p>
              </div>
            </article>

            <article data-project-category="civil" data-component-id="card-interactive" data-component-type="card" data-component-variant="interactive" class="reveal reveal-delay-1 group overflow-hidden rounded bg-light-surface-container dark:bg-dark-surface-container border border-light-outline-variant dark:border-dark-outline-variant transition-colors duration-state-change hover:border-accent">
              <div class="aspect-[4/3] overflow-hidden bg-light-surface-container-highest dark:bg-dark-surface-container-highest">
                <img src="https://lh3.googleusercontent.com/aida/ALJJyrD3C8KHPDbulY-UFChb-gVlnur19QiGNGSwSnJgLyWhKRArjIKVZknm_fk-aOmbbT65AHFiEX_Q5giATntZLDFuskLbwj_t--r5SzcI3ElumOpqaaMPqPH2RALN_S3bmPF5TRYz5dGBMmycolO3lhPgr6JVseuAni6cMxkY5cFFFBnMZNvbiVGDSk42wDHJAbYloGnqyU-yVRy2fGUtZ0-b-PYKYneYG1StbVYydPixh0ocRAuIqg" alt="Puente Vehicular Poniente de concreto armado" class="w-full h-full object-cover transition-transform duration-surface-enter group-hover:scale-105">
              </div>
              <div class="p-gutter-md">
                <h3 data-design-text-token="title-md" class="font-title text-title-md text-light-on-surface dark:text-dark-on-surface">Viaducto Poniente</h3>
                <p data-design-text-token="label-sm" class="font-label text-label-sm text-light-on-surface-variant dark:text-dark-on-surface-variant mt-1">Obra Civil • Infraestructura</p>
              </div>
            </article>

            <article data-project-category="civil" data-component-id="card-interactive" data-component-type="card" data-component-variant="interactive" class="reveal reveal-delay-1 group overflow-hidden rounded bg-light-surface-container dark:bg-dark-surface-container border border-light-outline-variant dark:border-dark-outline-variant transition-colors duration-state-change hover:border-accent">
              <div class="aspect-[4/3] overflow-hidden bg-light-surface-container-highest dark:bg-dark-surface-container-highest">
                <img src="https://lh3.googleusercontent.com/aida/ALJJyrAID5aveASoCK5jDgj3V-Fgg0aXYT3ydBWuZLBXrGuMniMWBKHA3K0KZUIiGJ-1OozeHBOqj1NgncJkP-iRjIAj38uRiMBgZPjEMm24Dtf0FeSo_G1Wq7tNAEMJOik0TKAVB_I37hr70OogxCHkGSCOahbkKTd6wrNmlRHKwvDC7lqlHYa4QFr9XSC4KHVjfTwGzzA8dbak6S-tUGhkTKm-TV6rn2gS-3oaklynE3iHrlv4ioXL" alt="Montaje estructural en torre comercial" class="w-full h-full object-cover transition-transform duration-surface-enter group-hover:scale-105">
              </div>
              <div class="p-gutter-md">
                <h3 data-design-text-token="title-md" class="font-title text-title-md text-light-on-surface dark:text-dark-on-surface">Torre Estructural Reforma</h3>
                <p data-design-text-token="label-sm" class="font-label text-label-sm text-light-on-surface-variant dark:text-dark-on-surface-variant mt-1">Obra Civil • Acero Estructural</p>
              </div>
            </article>
          </div>
        </div>
      </section>

      <!-- Lo que nos define -->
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

      <!-- CTA strip -->
      <section class="border-t border-light-outline-variant dark:border-dark-outline-variant bg-light-surface dark:bg-dark-surface">
        <div class="max-w-6xl mx-auto px-gutter-md md:px-gutter-xl py-gutter-xl flex flex-col md:flex-row items-start md:items-center justify-between gap-gutter-lg reveal">
          <div>
            <h2 class="font-headline text-headline-md text-light-on-surface dark:text-dark-on-surface">¿Listo para construir tu proyecto?</h2>
            <p class="mt-2 font-body text-body-md text-light-on-surface-variant dark:text-dark-on-surface-variant">Solicita una cotización y recibe atención técnica personalizada.</p>
          </div>
          <a href="<?php echo $base_url; ?>/index.php#cotizar" class="inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-3 rounded bg-accent text-on-accent font-label text-label-lg uppercase tracking-wider transition-colors duration-state-change ease-state-change hover:bg-light-primary-container dark:hover:bg-dark-primary focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-accent shrink-0">
            <span data-design-text-token="label-lg">Cotizar Obra</span>
          </a>
        </div>
      </section>
    </main>

<?php require_once 'includes/footer.php'; ?>
