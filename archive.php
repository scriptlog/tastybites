<?php
defined('SCRIPTLOG') || die('Direct access not permitted');

$grab_month = "";
$grab_year = "";

if (function_exists('is_permalink_enabled') && is_permalink_enabled() === 'yes') {
    if (function_exists('request_path')) {
        $requestPath = request_path();
        if (isset($requestPath->param1) && isset($requestPath->param2)) {
            $grab_month = $requestPath->param1;
            $grab_year = $requestPath->param2;
        }
    }
} else {
    $query_param = class_exists('HandleRequest') ? HandleRequest::isQueryStringRequested()['value'] : "";

    if (!empty($query_param)) {
        $archive_requested = preg_split("//", $query_param, -1, PREG_SPLIT_NO_EMPTY);

        $yearPart = "";
        for ($i = 0; $i < 4; $i++) {
            if (isset($archive_requested[$i])) {
                $yearPart .= $archive_requested[$i];
            }
        }
        $grab_year = $yearPart;

        $monthPart = "";
        for ($i = 4; $i < 6; $i++) {
            if (isset($archive_requested[$i])) {
                $monthPart .= $archive_requested[$i];
            }
        }
        $grab_month = str_pad($monthPart, 2, '0', STR_PAD_LEFT);
    }
}

$values = ['month_archive' => $grab_month, 'year_archive' => $grab_year];

$archives = function_exists('posts_by_archive') ? posts_by_archive($values) : [];
$entries = !empty($archives) && isset($archives['archivesPublished']) ? $archives['archivesPublished'] : [];
$pagination = !empty($archives) && isset($archives['paginationLink']) ? $archives['paginationLink'] : "";

$month_name = '';
if (!empty($grab_month)) {
    $monthObj = DateTime::createFromFormat('!m', $grab_month);
    $month_name = $monthObj instanceof DateTime ? $monthObj->format('F') : $grab_month;
}

$archive_title = '';
if (!empty($month_name) && !empty($grab_year)) {
    $archive_title = t('archive.title', ['month' => $month_name, 'year' => $grab_year]);
}

$placeholder_svg = 'data:image/svg+xml,' . rawurlencode('<svg xmlns="http://www.w3.org/2000/svg" width="640" height="450" viewBox="0 0 640 450"><rect fill="#f1faee" width="640" height="450"/><text fill="#e63946" font-family="Playfair Display, serif" font-size="28" font-weight="700" text-anchor="middle" x="320" y="225">TastyBites</text></svg>');
?>

<div class="container mt-4">
    <div class="row">
        <div class="posts-listing col-lg-8">

            <?php if (!empty($archive_title)) : ?>
            <div class="archive-header">
                <h1><?= theme_escape_title($archive_title); ?></h1>
                <?php if (!empty($entries)) : ?>
                <p class="archive-description"><?= sprintf(t('archive.posts_count'), count($entries)); ?></p>
                <?php endif; ?>
            </div>
            <?php endif; ?>

            <div class="row">

                <?php
                if (!empty($entries)) :
                    foreach ($entries as $entry) :
                        $entry_id = isset($entry['ID']) ? (int)$entry['ID'] : 0;
                        $entry_title = isset($entry['post_title']) ? theme_escape_title($entry['post_title']) : "";
                        $entry_content = isset($entry['post_content']) ? paragraph_l2br(theme_escape_title(paragraph_trim($entry['post_content']))) : "";
                        $entry_img = ((isset($entry['media_filename'])) && ($entry['media_filename'] !== '') ? theme_escape_html($entry['media_filename']) : "");
                        $entry_img_caption = isset($entry['media_caption']) ? theme_escape_title($entry['media_caption']) : "";
                        $entry_created = isset($entry['created_at']) ? theme_escape_html(make_date($entry['created_at'])) : (isset($entry['modified_at']) ? theme_escape_html(make_date($entry['modified_at'])) : "");
                        $entry_author = isset($entry['user_fullname']) ? theme_escape_title($entry['user_fullname']) : (isset($entry['user_login']) ? theme_escape_title($entry['user_login']) : "");
                        $total_comment = isset($entry['total_comments']) ? (int)$entry['total_comments'] : 0;

                        $post_url = isset($entry_id) && function_exists('permalinks') ? permalinks($entry_id)['post'] : "#";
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
                        <i class="fa fa-calendar-o fa-3x text-muted mb-3" aria-hidden="true"></i>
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
