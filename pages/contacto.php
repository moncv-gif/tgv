<?php
$page_title = "Contacto";
$page_active = "contacto";
require_once '../includes/config.php';
require_once '../includes/header.php';
?>

    <main class="flex-1">
      <!-- Page Header -->
      <section class="relative overflow-hidden bg-light-surface-container-low dark:bg-dark-surface-container-low border-b border-light-outline-variant dark:border-dark-outline-variant">
        <div class="absolute inset-0">
          <img src="https://images.unsplash.com/photo-1504307651254-35680f356dfd?w=1600&q=80" alt="Proyecto de construcción" class="w-full h-full object-cover object-center opacity-20">
          <div class="absolute inset-0 bg-gradient-to-r from-dark-surface via-dark-surface/90 to-dark-surface/70"></div>
        </div>
        <div class="relative z-10 max-w-6xl mx-auto px-gutter-md md:px-gutter-xl py-16 md:py-24 reveal">
          <p class="font-label text-label-lg text-accent uppercase tracking-wider mb-gutter-sm">Contacto</p>
          <h1 class="font-display text-display-lg-mobile md:text-display-lg text-dark-on-surface uppercase text-balance">
            <span data-design-text-token="display-lg">Hablemos de tu Proyecto</span>
          </h1>
          <p class="mt-gutter-md font-body text-body-lg text-dark-on-surface-variant max-w-2xl text-pretty">
            Cuéntanos lo que necesitas y recibe una evaluación técnica con presupuesto detallado.
          </p>
        </div>
      </section>

      <!-- Contact Section -->
      <section class="max-w-6xl mx-auto px-gutter-md md:px-gutter-xl py-section">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-start">
          <!-- Contact Info -->
          <div class="lg:col-span-5 flex flex-col gap-gutter-lg reveal">
            <div>
              <h2 class="font-headline text-headline-lg text-light-on-surface dark:text-dark-on-surface">Información de contacto</h2>
              <p class="mt-gutter-sm font-body text-body-md text-light-on-surface-variant dark:text-dark-on-surface-variant">Estamos listos para atender tu obra residencial, comercial, industrial o civil.</p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-1 gap-gutter-md">
              <div class="rounded bg-light-surface-container dark:bg-dark-surface-container border border-light-outline-variant dark:border-dark-outline-variant p-gutter-md flex items-start gap-gutter-md">
                <span class="material-symbols-outlined text-accent text-headline-md shrink-0" aria-hidden="true">location_on</span>
                <div>
                  <p class="font-label text-label-md text-light-on-surface-variant dark:text-dark-on-surface-variant uppercase tracking-wider">Ubicación</p>
                  <p class="mt-1 font-body text-body-md text-light-on-surface dark:text-dark-on-surface"><?php echo htmlspecialchars($site_address); ?></p>
                </div>
              </div>

              <div class="rounded bg-light-surface-container dark:bg-dark-surface-container border border-light-outline-variant dark:border-dark-outline-variant p-gutter-md flex items-start gap-gutter-md">
                <span class="material-symbols-outlined text-accent text-headline-md shrink-0" aria-hidden="true">call</span>
                <div>
                  <p class="font-label text-label-md text-light-on-surface-variant dark:text-dark-on-surface-variant uppercase tracking-wider">Teléfono</p>
                  <a href="tel:<?php echo htmlspecialchars($site_phone_tel); ?>" class="mt-1 block font-mono text-mono-md text-light-on-surface dark:text-dark-on-surface hover:text-accent transition-colors duration-state-change"><?php echo htmlspecialchars($site_phone); ?></a>
                </div>
              </div>

              <div class="rounded bg-light-surface-container dark:bg-dark-surface-container border border-light-outline-variant dark:border-dark-outline-variant p-gutter-md flex items-start gap-gutter-md">
                <span class="material-symbols-outlined text-accent text-headline-md shrink-0" aria-hidden="true">mail</span>
                <div>
                  <p class="font-label text-label-md text-light-on-surface-variant dark:text-dark-on-surface-variant uppercase tracking-wider">Email</p>
                  <a href="mailto:<?php echo htmlspecialchars($site_email); ?>" class="mt-1 block font-body text-body-md text-light-on-surface dark:text-dark-on-surface hover:text-accent transition-colors duration-state-change break-all"><?php echo htmlspecialchars($site_email); ?></a>
                </div>
              </div>

              <div class="rounded bg-light-surface-container dark:bg-dark-surface-container border border-light-outline-variant dark:border-dark-outline-variant p-gutter-md flex items-start gap-gutter-md">
                <span class="material-symbols-outlined text-accent text-headline-md shrink-0" aria-hidden="true">schedule</span>
                <div>
                  <p class="font-label text-label-md text-light-on-surface-variant dark:text-dark-on-surface-variant uppercase tracking-wider">Horario</p>
                  <p class="mt-1 font-body text-body-md text-light-on-surface dark:text-dark-on-surface">Lunes - Viernes: 8:00 AM - 6:00 PM</p>
                </div>
              </div>
            </div>

            <div class="rounded overflow-hidden border border-light-outline-variant dark:border-dark-outline-variant bg-light-surface-container dark:bg-dark-surface-container">
              <iframe title="Mapa TGV Manofacturación Guadalajara" src="https://www.google.com/maps?q=Guadalajara,Jalisco,Mexico&output=embed" loading="lazy" referrerpolicy="no-referrer-when-downgrade" allowfullscreen class="w-full h-72 border-0"></iframe>
            </div>
          </div>

          <!-- Form -->
          <div class="lg:col-span-7 reveal reveal-delay-1">
            <article class="rounded-md bg-light-surface-container-high dark:bg-dark-surface-container-high border border-light-outline-variant dark:border-dark-outline-variant p-gutter-lg md:p-gutter-xl shadow-2xl">
              <div class="mb-gutter-lg">
                <h2 class="font-headline text-headline-lg text-light-on-surface dark:text-dark-on-surface">Solicita tu Cotización</h2>
                <p class="mt-gutter-sm font-body text-body-md text-light-on-surface-variant dark:text-dark-on-surface-variant">Completa el formulario y te responderemos lo antes posible.</p>
              </div>

              <form id="contact-form" data-fake-form data-confirmation="contact-confirmation" class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md">
                <label class="flex flex-col gap-gutter-xs">
                  <span data-design-text-token="label-md" class="font-label text-label-md text-light-on-surface-variant dark:text-dark-on-surface-variant">Nombre</span>
                  <input type="text" name="nombre" required placeholder="Nombre o empresa" class="w-full px-3 py-2.5 rounded bg-light-surface-container-low dark:bg-dark-surface-container-low border border-light-outline-variant dark:border-dark-outline-variant text-light-on-surface dark:text-dark-on-surface placeholder:text-light-outline dark:placeholder:text-dark-outline font-body text-body-md focus:border-accent focus:ring-1 focus:ring-accent focus:outline-none transition-colors duration-state-change">
                </label>

                <label class="flex flex-col gap-gutter-xs">
                  <span data-design-text-token="label-md" class="font-label text-label-md text-light-on-surface-variant dark:text-dark-on-surface-variant">Teléfono</span>
                  <input type="tel" name="telefono" required inputmode="numeric" placeholder="<?php echo htmlspecialchars($site_phone); ?>" class="w-full px-3 py-2.5 rounded bg-light-surface-container-low dark:bg-dark-surface-container-low border border-light-outline-variant dark:border-dark-outline-variant text-light-on-surface dark:text-dark-on-surface placeholder:text-light-outline dark:placeholder:text-dark-outline font-mono text-mono-md focus:border-accent focus:ring-1 focus:ring-accent focus:outline-none transition-colors duration-state-change">
                </label>

                <label class="sm:col-span-2 flex flex-col gap-gutter-xs">
                  <span data-design-text-token="label-md" class="font-label text-label-md text-light-on-surface-variant dark:text-dark-on-surface-variant">Correo electrónico</span>
                  <input type="email" name="email" placeholder="tu@correo.com" class="w-full px-3 py-2.5 rounded bg-light-surface-container-low dark:bg-dark-surface-container-low border border-light-outline-variant dark:border-dark-outline-variant text-light-on-surface dark:text-dark-on-surface placeholder:text-light-outline dark:placeholder:text-dark-outline font-body text-body-md focus:border-accent focus:ring-1 focus:ring-accent focus:outline-none transition-colors duration-state-change">
                </label>

                <label class="sm:col-span-2 flex flex-col gap-gutter-xs">
                  <span data-design-text-token="label-md" class="font-label text-label-md text-light-on-surface-variant dark:text-dark-on-surface-variant">Tipo de Proyecto</span>
                  <select name="servicio" class="w-full px-3 py-2.5 rounded bg-light-surface-container-low dark:bg-dark-surface-container-low border border-light-outline-variant dark:border-dark-outline-variant text-light-on-surface dark:text-dark-on-surface font-body text-body-md focus:border-accent focus:ring-1 focus:ring-accent focus:outline-none transition-colors duration-state-change">
                    <option value="industrial">Nave Industrial y Manufactura</option>
                    <option value="comercial">Edificación Comercial</option>
                    <option value="residencial">Construcción Residencial</option>
                    <option value="civil">Obra Civil e Infraestructura</option>
                    <option value="otro">Otro</option>
                  </select>
                </label>

                <label class="sm:col-span-2 flex flex-col gap-gutter-xs">
                  <span data-design-text-token="label-md" class="font-label text-label-md text-light-on-surface-variant dark:text-dark-on-surface-variant">Mensaje</span>
                  <textarea name="mensaje" rows="5" required placeholder="Cuéntanos sobre tu proyecto..." class="w-full px-3 py-2.5 rounded bg-light-surface-container-low dark:bg-dark-surface-container-low border border-light-outline-variant dark:border-dark-outline-variant text-light-on-surface dark:text-dark-on-surface placeholder:text-light-outline dark:placeholder:text-dark-outline font-body text-body-md focus:border-accent focus:ring-1 focus:ring-accent focus:outline-none transition-colors duration-state-change resize-y"></textarea>
                </label>

                <div class="sm:col-span-2 pt-gutter-xs">
                  <button type="submit" class="w-full inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-3 rounded bg-accent text-on-accent font-label text-label-lg transition-colors duration-state-change ease-state-change hover:bg-light-primary-container dark:hover:bg-dark-primary focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-accent">
                    <span data-design-text-token="label-lg">Enviar Solicitud</span>
                  </button>
                </div>
              </form>

              <div id="contact-confirmation" hidden class="rounded bg-light-surface-container-low dark:bg-dark-surface-container-low border border-accent p-gutter-lg flex items-start gap-gutter-md">
                <span class="material-symbols-outlined text-accent text-headline-md shrink-0" aria-hidden="true">check_circle</span>
                <div class="flex flex-col gap-gutter-xs">
                  <h3 data-design-text-token="title-md" class="font-title text-title-md text-light-on-surface dark:text-dark-on-surface">Solicitud recibida</h3>
                  <p data-design-text-token="body-md" class="font-body text-body-md text-light-on-surface-variant dark:text-dark-on-surface-variant">Un ingeniero de TGV Manofacturación se pondrá en contacto contigo en menos de 24 horas hábiles.</p>
                </div>
              </div>
            </article>
          </div>
        </div>
      </section>
    </main>

<?php require_once '../includes/footer.php'; ?>
