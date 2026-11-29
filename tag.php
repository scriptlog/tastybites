<?php
defined('SCRIPTLOG') || die('Direct access not permitted');

$tagSlug = "";

if (function_exists('is_permalink_enabled') && is_permalink_enabled() === 'yes') {
    if (function_exists('request_path')) {
        $requestPath = request_path();
        if (isset($requestPath->tag) && $requestPath->tag !== '') {
            $tagSlug = $requestPath->tag;
        } elseif (isset($requestPath->param1) && $requestPath->param1 !== '') {
            $tagSlug = $requestPath->param1;
        }
    }
} else {
    $query_param = class_exists('HandleRequest') ? HandleRequest::isQueryStringRequested()['value'] : "";
    $tagSlug = $query_param;
}

$sanitizedTagSlug = !empty($tagSlug) ? trim($tagSlug) : "";

$entries = function_exists('posts_by_tag') ? posts_by_tag($sanitizedTagSlug) : [];
$posts = !empty($entries) && isset($entries['postsByTag']) ? $entries['postsByTag'] : [];
$pagination = !empty($entries) && isset($entries['paginationLink']) ? $entries['paginationLink'] : "";

$placeholder_svg = 'data:image/svg+xml,' . rawurlencode('<svg xmlns="http://www.w3.org/2000/svg" width="640" height="450" viewBox="0 0 640 450"><rect fill="#f1faee" width="640" height="450"/><text fill="#e63946" font-family="Playfair Display, serif" font-size="28" font-weight="700" text-anchor="middle" x="320" y="225">TastyBites</text></svg>');
?>

<div class="container mt-4">
    <div class="row">
        <div class="posts-listing col-lg-8">

            <div class="archive-header">
                <h1><?= !empty($sanitizedTagSlug) ? theme_escape_title($sanitizedTagSlug) : t('blog.title'); ?></h1>
                <?php if (!empty($posts)) : ?>
                <p class="archive-description"><?= sprintf(t('archive.posts_count'), count($posts)); ?></p>
                <?php endif; ?>
            </div>

            <div class="row">

                <?php
                if (!empty($posts)) :
                    foreach ($posts as $entry) :
                        $entry_id = isset($entry['ID']) ? (int)$entry['ID'] : 0;
                        $entry_title = isset($entry['post_title']) ? theme_escape_title($entry['post_title']) : "";
                        $entry_content = isset($entry['post_content']) ? paragraph_l2br(theme_escape_title(paragraph_trim($entry['post_content']))) : "";
                        $entry_img = ((isset($entry['media_filename'])) && ($entry['media_filename'] !== '') ? theme_escape_html($entry['media_filename']) : "");
                        $entry_created = isset($entry['created_at']) ? theme_escape_html(make_date($entry['created_at'])) : (isset($entry['modified_at']) ? theme_escape_html(make_date($entry['modified_at'])) : "");
                        $entry_author = isset($entry['user_fullname']) ? theme_escape_title($entry['user_fullname']) : (isset($entry['user_login']) ? theme_escape_title($entry['user_login']) : "");
                        $total_comment = isset($entry['total_comments']) ? (int)$entry['total_comments'] : 0;

                        $post_url = !empty($entry_id) && function_exists('permalinks') ? permalinks($entry_id)['post'] : "#";
                        ?>

                        <div class="post col-xl-6">
                            <div class="post-thumbnail">
                                <a href="<?= $post_url; ?>" tabindex="-1" aria-hidden="true">
                                    <?php if (!empty($entry_img)) : ?>
                                        <?= invoke_responsive_image($entry_img, 'thumbnail', true, !empty($entry['media_caption']) ? theme_text($entry['media_caption']) : theme_text($entry['post_title']), 'img-fluid'); ?>
                                    <?php else : ?>
                                        <img src="<?= $placeholder_svg; ?>" alt="" width="640" height="450" class="img-fluid" loading="lazy" decoding="async">
                                    <?php endif; ?>
                                </a>
                            </div>
                            <div class="post-details">
                                <div class="post-meta d-flex justify-content-between">
                                    <div class="date meta-last"><?= $entry_created; ?></div>
                                    <div class="category"><?= isset($entry['topics_data']) ? format_topics($entry['topics_data']) : ""; ?></div>
                                </div>
                                <a href="<?= $post_url; ?>" title="<?= $entry_title; ?>">
                                    <h3 class="h4"><?= $entry_title; ?></h3>
                                </a>
                                <p class="text-muted"><?= $entry_content; ?></p>
                                <footer class="post-footer d-flex align-items-center">
                                    <span class="author d-flex align-items-center flex-wrap">
                                        <span class="title">
                                            <i class="fa fa-user-circle" aria-hidden="true"></i>
                                            <span class="sr-only"><?= t('nav.author'); ?> </span><?= $entry_author; ?>
                                        </span>
                                    </span>
                                    <span class="date">
                                        <i class="fa fa-calendar" aria-hidden="true"></i>
                                        <span class="sr-only"><?= t('nav.posted_on'); ?> </span><?= $entry_created; ?>
                                    </span>
                                    <span class="comments meta-last">
                                        <i class="fa fa-comment-o" aria-hidden="true"></i>
                                        <span class="sr-only"><?= t('nav.comments'); ?> </span><?= $total_comment; ?>
                                    </span>
                                </footer>
                            </div>
                        </div>

                        <?php
                    endforeach;
                else :
                    ?>
                <div class="col-12">
                    <div class="widget text-center py-5">
                        <i class="fa fa-folder-open-o fa-3x text-muted mb-3" aria-hidden="true"></i>
                        <p class="text-muted"><?= t('archive.empty'); ?></p>
                    </div>
                </div>
                    <?php
                endif;
                ?>

            </div>

            <?php if (!empty($pagination)) : ?>
            <nav aria-label="<?= t('pagination.navigation'); ?>">
                <ul class="pagination pagination-template d-flex justify-content-center">
                    <?= $pagination; ?>
                </ul>
            </nav>
            <?php endif; ?>

        </div>

        <?php
          include dirname(__FILE__) . '/sidebar.php';
        ?>

    </div>
</div>
