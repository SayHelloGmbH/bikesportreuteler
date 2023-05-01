<section id="footer">
    <footer>
        <img src="<?php echo get_template_directory_uri() . '/img/footer_mountains.png'; ?>" alt="">
        <p class="copyright">© <?php echo (date('Y') == '2016' ? '2016' : '2016 &ndash; ' . date('Y')); ?> by Bikesport Reuteler GmbH | <a href="<?php echo get_permalink(get_page_by_path('impressum')->ID); ?>">Impressum</a> | <a href="<?php echo get_permalink(get_page_by_path('datenschutzerklaerung')->ID); ?>">Datenschutzerklärung</a> | <?php printf(__('Design & Entwicklung: %s', dmf), '<a target="_blank" href="https://sayhello.ch">Say Hello GmbH</a>'); ?></p>
    </footer>
</section>
<section id="footer_gallery"></section>
<script type="text/javascript">
    <?php
    $images = explode(',', get_option(dm . '_footer_img_gal', ''));
    foreach ($images as $i) {
        if ($i == '') {
            continue;
        }
        $urls[] = '"' . wp_get_attachment_image_src($i, 'full')[0] . '"';
    }
    ?>

    $(function() {
        $('#footer_gallery').bkgimageslider({
            images: [<?php echo implode(',', $urls); ?>],
            nextContent: '<i class="fa fa-chevron-right"></i>',
            prevContent: '<i class="fa fa-chevron-left"></i>'
        });
    });
</script>

<?php wp_footer(); ?>

<noscript>
    <div id="header_warning">
        <p><?php _e('JavaScript ist deaktiviert. Bitte aktivieren Sie JavaScript um alle Funktionen der Seite nutzen zu können', dmf); ?></p>
    </div>
</noscript>
<div class="outdated">
    <div id="header_warning">
        <p><?php _e('Sie nutzen einen veralteten Browser. Einige Inhalte können daher nicht richtig angezeigt werden. Bitte updaten Sie Ihren Browser:', dmf); ?> <a href="http://browsehappy.com/">http://browsehappy.com</a></p>
    </div>
</div>

<?php $sizes = array('xs', 'sm', 'md', 'lg', 'xl');
if (get_current_user_ID() == 1) {
    foreach ($sizes as $size) {
        echo '<div class="visible-' . $size . ' visible-debug">' . $size . '</div>';
    }
}
?>
<?php if (in_array($_SERVER['REMOTE_ADDR'], array('127.0.0.1', '::1'))) { ?>
    <script>
        document.write('<script src="http://' + (location.host || 'localhost').split(':')[0] + ':35729/livereload.js?snipver=1"></' + 'script>')
    </script>
<?php } ?>

</body>

</html>