    <!-- Footer -->
    <footer class="border-t border-light-outline-variant dark:border-dark-outline-variant bg-light-surface dark:bg-dark-surface py-gutter-lg px-gutter-md md:px-gutter-xl">
      <div class="max-w-6xl mx-auto flex flex-col sm:flex-row items-center justify-between gap-gutter-md">
        <p data-design-text-token="label-sm" class="font-label text-label-sm text-light-on-surface-variant dark:text-dark-on-surface-variant">
          © <?php echo date('Y'); ?> <?php echo htmlspecialchars($site_name); ?>. Todos los derechos reservados.
        </p>
        <p data-design-text-token="mono-md" class="font-mono text-mono-md text-light-on-surface-variant dark:text-dark-on-surface-variant tabular-nums">
          <a href="tel:<?php echo htmlspecialchars($site_phone_tel); ?>" class="hover:text-accent transition-colors duration-state-change"><?php echo htmlspecialchars($site_phone); ?></a>
          <span class="mx-1">•</span>
          <a href="mailto:<?php echo htmlspecialchars($site_email); ?>" class="hover:text-accent transition-colors duration-state-change"><?php echo htmlspecialchars($site_email); ?></a>
        </p>
      </div>
    </footer>

  </div>

  <script src="<?php echo $base_url; ?>/js/main.js"></script>
</body>
</html>
