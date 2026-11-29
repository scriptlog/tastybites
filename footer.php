<?php
defined('SCRIPTLOG') || die('Direct access not permitted');
?>
</main>

<footer class="main-footer" role="contentinfo">
    <div class="container">
        <?php
        $footerMenus = theme_navigation('public');
        $footerMenuItems = [];

        if (isset($footerMenus['items']) && !empty($footerMenus['items'])) {
            $footerMenuItems = array_values($footerMenus['items']);
        }
        ?>

        <?php if (!empty($footerMenuItems)) : ?>
        <div class="row footer-navigation" role="navigation" aria-label="<?= t('footer.navigation.aria_label'); ?>">
            <div class="col-12">
                <ul class="footer-nav list-inline text-center mb-4">
                    <?php foreach ($footerMenuItems as $item) :
                        $isParent = false;
                        foreach ($footerMenuItems as $checkItem) {
                            if (isset($checkItem['parent_id']) && $checkItem['parent_id'] == $item['ID']) {
                                $isParent = true;
                                break;
                            }
                        }
                        if ($isParent) {
                            continue;
                        }
                        ?>
                    <li class="list-inline-item">
                        <a href="<?= theme_escape_html($item['menu_link'] ?? '#'); ?>" class="footer-nav-link"><?= theme_escape_title($item['menu_label'] ?? ''); ?></a>
                    </li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </div>
        <hr class="footer-divider">
        <?php endif; ?>

        <div class="row">
            <div class="col-lg-4 mb-4">
                <h5><?php
                $siteName = function_exists('app_sitename') ? app_sitename() : '';
                echo !empty($siteName) && $siteName !== 'Scriptlog 1.0' ? theme_escape_title($siteName) : 'TastyBites';
                ?></h5>
                <p><?php
                $tagline = function_exists('app_tagline') ? app_tagline() : '';
                echo !empty($tagline) && $tagline !== 'Just another personal weblog' ? theme_escape_title($tagline) : 'Sharing delicious recipes and food stories';
                ?></p>
                <div class="social-links">
                    <a href="#" aria-label="Facebook"><i class="fa fa-facebook"></i></a>
                    <a href="#" aria-label="Twitter"><i class="fa fa-twitter"></i></a>
                    <a href="#" aria-label="Instagram"><i class="fa fa-instagram"></i></a>
                    <a href="#" aria-label="LinkedIn"><i class="fa fa-linkedin"></i></a>
                </div>
            </div>
            <div class="col-lg-4 col-md-6 mb-4">
                <h6><?= t('nav.categories'); ?></h6>
                <ul class="footer-links">
                    <?php
                    $categories = sidebar_topics();
                    foreach ($categories as $cat) :
                        ?>
                    <li><a href="<?= permalinks($cat['ID'])['cat']; ?>"><?= theme_escape_title($cat['topic_title']); ?></a></li>
                    <?php endforeach; ?>
                </ul>
            </div>
            <div class="col-lg-4 col-md-6 mb-4">
                <h6><?= t('nav.menu'); ?></h6>
                <ul class="footer-links list-unstyled">
                    <?php
                    $footerNav = theme_navigation('footer');
                    echo front_navigation(0, $footerNav);
                    ?>
                </ul>
            </div>
        </div>
        <div class="copyright">
            &copy; <?= date('Y'); ?> <?php
            $siteName = function_exists('app_sitename') ? app_sitename() : '';
            echo !empty($siteName) && $siteName !== 'Scriptlog 1.0' ? theme_escape_title($siteName) : 'TastyBites';
            ?>. <?= t('footer.powered_by'); ?>.
        </div>
    </div>
</footer>

<?php if (function_exists('theme_dir')) : ?>
<script src="<?= theme_dir(); ?>assets/vendor/jquery/jquery.min.js"></script>
<script src="<?= theme_dir(); ?>assets/vendor/popper.js/umd/popper.min.js" defer></script>
<script src="<?= theme_dir(); ?>assets/vendor/bootstrap/js/bootstrap.min.js" defer></script>
<script src="<?= theme_dir(); ?>assets/js/validator.min.js" integrity="sha384-IVLGjVZ5yAK+F5rq00pVxaH2zVPOHaexaLQTy+iLpU8XTO4vdBpAxwX3VvilNzFe" crossorigin="anonymous" defer></script>
<script src="<?= theme_dir(); ?>assets/js/front.min.js" defer></script>
<script src="<?= theme_dir(); ?>assets/vendor/@fancyapps/fancybox/jquery.fancybox.min.js" defer></script>
<script src="<?= theme_dir(); ?>assets/js/search.min.js" defer></script>
<script src="<?= theme_dir(); ?>assets/js/unlock-post.min.js" defer></script>
<script src="<?= theme_dir(); ?>assets/js/comment-submission.min.js" defer></script>
<script src="<?= theme_dir(); ?>assets/js/load-comment.min.js" defer></script>
<script src="<?= theme_dir(); ?>assets/js/cookie-consent.min.js" defer></script>
    <?php if (is_rtl()) : ?>
<script src="<?= theme_dir(); ?>assets/js/rtl.min.js" defer></script>
    <?php endif; ?>
<?php endif; ?>

<?php
if (function_exists('should_show_consent_banner') && should_show_consent_banner()) {
    if (file_exists(__DIR__ . '/cookie-consent.php')) {
        include __DIR__ . '/cookie-consent.php';
    }
}
?>

</body>
</html>