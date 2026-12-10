</main>
<?php if ( ! function_exists( 'elementor_theme_do_location' ) || ! elementor_theme_do_location( 'footer' ) ) : ?>
<footer class="site-foot">
  <div class="wrap">
    <div class="foot-grid">
      <div class="foot-brand">
        <a class="brand" href="<?php echo esc_url( home_url( '/' ) ); ?>">
          <img class="brand-logo" src="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/img/logo-mark.webp" width="400" height="229" alt="">
          <span class="brand-name">
            <b>ВЕРШИНА</b>
            <span>Приватна школа · Бровари</span>
          </span>
        </a>
        <p>Безпечне християнське середовище для всебічного розвитку. З нами діти полюбляють навчатись і вірять у себе.</p>
      </div>
      <div class="foot-col">
        <h5>Школа</h5>
        <ul>
          <li><a href="/pro-shkolu/">Про школу</a></li>
          <li><a href="/vstup/#preschool">Дошкільна підготовка</a></li>
          <li><a href="/vstup/#primary">Початкова школа</a></li>
          <li><a href="/vchyteli/">Вчителі</a></li>
          <li><a href="/novyny/">Новини</a></li>
        </ul>
      </div>
      <div class="foot-col">
        <h5>Вступ</h5>
        <ul>
          <li><a href="/vstup/">Набір 2026—2027</a></li>
          <li><a href="/#contact">Записатись на зустріч</a></li>
          <li><a href="/vstup/#family">Допомога з навчанням</a></li>
          <li><a href="#">Документи</a></li>
        </ul>
      </div>
      <div class="foot-contact foot-col">
        <h5>Контакти</h5>
        <a class="big" href="tel:+380635630030">+38 063 563 00 30</a>
        <span style="font-size: 13px; color: rgba(246,239,224,.55);">Оксана Анатоліївна</span>
        <ul style="margin-top: 18px;">
          <li><a href="mailto:hello@vershyna.school">hello@vershyna.school</a></li>
          <li><a href="/kontakty/">м. Бровари, вул. Переяславський шлях, 17 →</a></li>
        </ul>
        <div class="util-socials" style="margin-top: 16px;">
          <a href="#" aria-label="Facebook"><svg class="ico" viewBox="0 0 24 24" fill="currentColor"><path d="M22 12a10 10 0 1 0-11.56 9.88v-6.99H7.9V12h2.54V9.8c0-2.5 1.49-3.89 3.78-3.89 1.09 0 2.24.2 2.24.2v2.46h-1.27c-1.24 0-1.63.77-1.63 1.56V12h2.77l-.44 2.89h-2.33v6.99A10 10 0 0 0 22 12Z"/></svg></a>
          <a href="#" aria-label="Instagram"><svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"><rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.5" cy="6.5" r="1" fill="currentColor"/></svg></a>
          <a href="#" aria-label="Telegram"><svg class="ico" viewBox="0 0 24 24" fill="currentColor"><path d="M9.78 18.65 10.06 14.4l7.74-6.98c.34-.31-.07-.46-.52-.19L7.74 13.3 3.64 12c-.88-.25-.89-.86.2-1.3l15.97-6.16c.73-.33 1.43.18 1.15 1.3l-2.72 12.81c-.19.91-.74 1.13-1.5.71L12.6 16.3l-1.99 1.93c-.23.23-.42.42-.83.42Z"/></svg></a>
        </div>
      </div>
    </div>
    <div class="foot-bottom">
      <span>© <?php echo esc_html( gmdate( 'Y' ) ); ?> Школа "Вершина" · Усі права застережено</span>
      <span class="script">Тільки вгору!</span>
    </div>
  </div>
</footer>
<?php endif; ?>
<div class="mascot-companion" aria-label="Маскот Орлик — натисніть, щоб записатись на зустріч">
  <div class="bubble">Привіт! 👋</div>
  <div class="body"><img src="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/img/orlyk-mascot.webp" alt="" /></div>
</div>
<?php wp_footer(); ?>
</body>
</html>
