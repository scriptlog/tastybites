<?php
defined('SCRIPTLOG') || die('Direct access not permitted');
?>

<div class="container mt-5">
    <div id="content">

<?php
$featured_hero_img = "";
$featured_hero_title = "";

if (function_exists('featured_post')) :
    foreach (featured_post() as $hero_headline) {
        $featured_hero_id = isset($hero_headline['ID']) ? (int)$hero_headline['ID'] : "";
        $featured_hero_img = ((isset($hero_headline['media_filename'])) && ($hero_headline['media_filename'] !== "") ? theme_escape_html($hero_headline['media_filename']) : "");
        $featured_hero_title = isset($hero_headline['post_title']) ? theme_escape_title($hero_headline['post_title']) : "";
    }
    ?>

<section class="hero"
    style="background-image: linear-gradient(rgba(29,53,87,0.8),rgba(29,53,87,0.8)),url('<?= !empty($featured_hero_img) ? rawurlencode(invoke_frontimg($featured_hero_img, false)) : 'https://images.unsplash.com/photo-1504674900247-0877df9cc836?w=1920&q=80'; ?>')"
    role="img" aria-label="<?= isset($featured_hero_title) && $featured_hero_title !== '' ? $featured_hero_title : 'TastyBites Hero'; ?>">
    <div class="container">
        <?php if (isset($featured_hero_title)) : ?>
            <h1><?= $featured_hero_title; ?></h1>
        <?php else : ?>
            <h1>Welcome to TastyBites</h1>
        <?php endif; ?>
        <p>Discover delicious recipes, cooking tips, and food stories from our kitchen to yours. Join us on a culinary journey!</p>
        <form action="#" method="GET" role="search" class="hero-search-form mt-4" id="hero-search-form">
            <div class="form-row justify-content-center">
                <div class="col-sm-8 col-md-6 mb-2 mb-sm-0">
                    <label for="hero-search-input" class="sr-only">Search</label>
                    <input type="search" id="hero-search-input" name="q" class="form-control form-control-lg" placeholder="Search recipes..." autocomplete="off" minlength="2" required>
                </div>
                <div class="col-sm-4 col-md-3">
                    <button type="submit" class="btn btn-primary btn-lg btn-block">Search</button>
                </div>
            </div>
            <div id="hero-search-results" class="hero-search-results mt-3" aria-live="polite" aria-atomic="true" style="display:none;"></div>
        </form>
        <script nonce="<?= defined('CSP_NONCE') ? theme_escape_html(CSP_NONCE) : ''; ?>">
        document.addEventListener('DOMContentLoaded', function() {
            var form = document.getElementById('hero-search-form');
            var input = document.getElementById('hero-search-input');
            var results = document.getElementById('hero-search-results');
            var timer = null;
            var minLength = 2;
            var delay = 300;

            function performSearch(keyword) {
                results.style.display = 'block';
                results.innerHTML = '<div class="text-center"><i class="fa fa-spinner fa-spin"></i> Searching...</div>';
                var url = (typeof scriptlog_vars !== 'undefined' ? scriptlog_vars.api_url : '<?= app_url(); ?>/api/v1') + '/search?q=' + encodeURIComponent(keyword) + '&type=all';
                fetch(url, { headers: { 'Accept': 'application/json' } })
                    .then(function(r) { return r.json(); })
                    .then(function(response) {
                        if (response.success && response.data && response.data.results && response.data.results.length > 0) {
                            var html = '<div class="search-result-count text-white mb-2">Found ' + response.data.total + ' result(s)</div>';
                            response.data.results.slice(0, 5).forEach(function(item) {
                                var typeLabel = item.type === 'page' ? 'Page' : 'Post';
                                html += '<div class="hero-search-item"><a href="' + item.url + '" class="hero-search-link"><strong>' + item.title + '</strong><br><span class="small opacity-75">' + typeLabel + '</span></a></div>';
                            });
                            results.innerHTML = html;
                        } else {
                            results.innerHTML = '<div class="text-white-50">No results found for "<strong>' + keyword + '</strong>"</div>';
                        }
                    })
                    .catch(function() {
                        results.innerHTML = '<div class="text-warning">Search failed. Please try again.</div>';
                    });
            }

            input.addEventListener('input', function() {
                clearTimeout(timer);
                var keyword = this.value.trim();
                if (keyword.length < minLength) { results.style.display = 'none'; return; }
                timer = setTimeout(function() { performSearch(keyword); }, delay);
            });

            form.addEventListener('submit', function(e) {
                e.preventDefault();
                var keyword = input.value.trim();
                if (keyword.length >= minLength) { performSearch(keyword); }
            });

            document.addEventListener('click', function(e) {
                if (!form.contains(e.target)) { results.style.display = 'none'; }
            });
        });
        </script>
    </div>
</section>

    <?php
endif;
?>

<section class="latest-posts mt-5">
    <h2 class="mb-4">Latest Recipes</h2>
    <div class="row">

<?php
if (function_exists('latest_posts') && function_exists('app_reading_setting')) :
    $limit = isset(app_reading_setting()['post_per_page']) ? app_reading_setting()['post_per_page'] : 6;
    $posts = latest_posts($limit, 0);

    if ($posts) :
        foreach ($posts as $post) :
            $post_id = isset($post['ID']) ? (int)$post['ID'] : 0;
            $post_img = ((isset($post['media_filename'])) && ($post['media_filename'] !== "") ? theme_escape_html($post['media_filename']) : "");
            $post_author = isset($post['user_login']) ? theme_escape_title($post['user_login']) : (isset($post['user_fullname']) ? theme_escape_title($post['user_fullname']) : "");
            $post_title = isset($post['post_title']) ? theme_escape_title($post['post_title']) : "";
            $post_excerpt = isset($post['post_content']) ? paragraph_l2br(theme_escape_title(paragraph_trim($post['post_content']))) : "";
            $post_created = isset($post['modified_at']) ? theme_escape_html(make_date($post['modified_at'])) : (isset($post['created_at']) ? theme_escape_html(make_date($post['created_at'])) : "");
            $post_categories = isset($post['topics_data']) ? $post['topics_data'] : "";
            ?>

            <div class="col-lg-4 col-md-6">
                <div class="card">
                    <?php if (!empty($post_img)) : ?>
                        <a href="<?= permalinks($post_id)['post']; ?>">
                            <?= invoke_responsive_image($post_img, 'medium', true, isset($post['post_title']) ? theme_text($post['post_title']) : '', 'card-img-top'); ?>
                        </a>
                    <?php else : ?>
                        <img src="https://placehold.co/800x600/f1faee/e63946?text=TastyBites" class="card-img-top" alt="<?= $post_title; ?>">
                    <?php endif; ?>
                    <div class="card-body">
                        <div class="post-meta">
                            <span class="category-badge"><?= isset($post['topics_data']) ? format_topics($post['topics_data']) : 'Uncategorized'; ?></span>
                            <span class="ml-2"><?= $post_created; ?> by <?= $post_author; ?></span>
                        </div>
                        <h5 class="card-title">
                            <a href="<?= permalinks($post_id)['post']; ?>"><?= $post_title; ?></a>
                        </h5>
                        <p class="card-text"><?= $post_excerpt; ?></p>
                        <a href="<?= permalinks($post_id)['post']; ?>" class="btn btn-outline-primary" aria-label="Read more about <?= $post_title; ?>">Read More</a>
                    </div>
                </div>
            </div>

            <?php
        endforeach;
    else :
        echo '<div class="col-12"><div class="alert alert-info">' . (function_exists('nothing_found') ? nothing_found() : 'No posts found.') . '</div></div>';
    endif;
else :
    echo '<div class="col-12"><div class="alert alert-warning">' . (function_exists('nothing_found') ? nothing_found() : 'No posts found.') . '</div></div>';
endif;
?>

    </div>
</section>

<?php
$galleries = function_exists('display_galleries') ? display_galleries(0, 4) : "";

if ($galleries) :
    ?>

<section class="gallery no-padding">
    <div class="container-fluid px-0">
        <div class="row">
            <?php foreach ($galleries as $gallery) :
                $img_filename = isset($gallery['media_filename']) ? theme_escape_html($gallery['media_filename']) : "";
                $img_alt = isset($gallery['media_caption']) ? theme_text($gallery['media_caption']) : "";
                ?>
            <div class="mix col-lg-3 col-md-3 col-sm-6">
                <div class="item">
                    <a href="<?= isset($img_filename) ? (function_exists('invoke_webp_image') ? invoke_webp_image($img_filename, false) : $img_filename) : "https://via.placeholder.com/640x450"; ?>"
                        data-fancybox="gallery" class="image">
                        <?= isset($img_filename) ? invoke_gallery_image($img_filename, isset($img_alt) ? $img_alt : "") : '<img src="https://via.placeholder.com/640x450" alt="" class="img-fluid" width="640" height="450" loading="lazy" decoding="async">' ?>
                        <div class="overlay d-flex align-items-center justify-content-center"><i class="fa fa-search"
                                aria-hidden="true"></i></div>
                    </a>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php endif; ?>

    </div>
</div>
