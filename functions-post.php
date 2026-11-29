<?php

/**
 * Tastybites Theme Post Helpers
 *
 * Post/page/archive/topic/tag retrieval helpers for the Bootstrap Tastybites
 * theme. Extracted from the monolithic functions.php (module split
 * remediation). All functions use function_exists() guards to avoid
 * redeclaration errors.
 *
 * @category Theme Function
 * @package Scriptlog
 */

defined('SCRIPTLOG') || die('Direct access not permitted');

/**
 * initialize_page()
 */
if (!function_exists('initialize_page')) {
    function initialize_page()
    {
        return class_exists('PageModel') ? new PageModel() : "";
    }
}

/**
 * initialize_post()
 */
if (!function_exists('initialize_post')) {
    function initialize_post()
    {
        return class_exists('PostModel') ? new PostModel() : "";
    }
}

/**
 * initialize_comment()
 */
if (!function_exists('initialize_comment')) {
    function initialize_comment()
    {
        return class_exists('CommentModel') ? new CommentModel() : "";
    }
}

/**
 * initialize_archive()
 */
if (!function_exists('initialize_archive')) {
    function initialize_archive()
    {
        return class_exists('ArchivesModel') ? new ArchivesModel() : "";
    }
}

/**
 * initialize_topic()
 */
if (!function_exists('initialize_topic')) {
    function initialize_topic()
    {
        return class_exists('TopicModel') ? new TopicModel() : "";
    }
}

/**
 * initialize_tag()
 */
if (!function_exists('initialize_tag')) {
    function initialize_tag()
    {
        return class_exists('TagModel') ? new TagModel() : "";
    }
}

/**
 * initialize_gallery()
 */
if (!function_exists('initialize_gallery')) {
    function initialize_gallery()
    {
        return class_exists('GalleryModel') ? new GalleryModel() : "";
    }
}

/**
 * featured_post() - Get random headline posts
 */
if (!function_exists('featured_post')) {
    function featured_post()
    {
        $headlines = class_exists('FrontContentModel') ? FrontContentModel::frontRandomHeadlines(initialize_post()) : "";
        return is_iterable($headlines) ? $headlines : array();
    }
}

/**
 * sticky_page() - Get random sticky page
 */
if (!function_exists('sticky_page')) {
    function sticky_page()
    {
        $sticky_page = class_exists('FrontContentModel') ? FrontContentModel::frontRandomStickyPage(initialize_page()) : "";
        return is_iterable($sticky_page) ? $sticky_page : array();
    }
}

/**
 * random_posts() - Get random posts
 */
if (!function_exists('random_posts')) {
    function random_posts($start, $end)
    {
        $random_posts = class_exists('FrontContentModel') ? FrontContentModel::frontRandomPosts($start, $end, initialize_post()) : "";
        return is_iterable($random_posts) ? $random_posts : array();
    }
}

/**
 * latest_posts() - Get latest posts
 */
if (!function_exists('latest_posts')) {
    function latest_posts($limit, $position = null)
    {
        $latest_posts = class_exists('FrontContentModel') ? FrontContentModel::frontLatestPosts($limit, initialize_post(), $position) : "";
        return is_iterable($latest_posts) ? $latest_posts : array();
    }
}

if (!function_exists('format_topics')) {
/**
 * Format topics data into HTML category links
 *
 * Parses pipe-delimited topic strings (id:title:slug) from the database
 * and returns comma-separated HTML anchor links. Handles colons in
 * topic titles by extracting ID from the start and slug from the end.
 *
 * @param string|null $topics_data Pipe-delimited topic data from GROUP_CONCAT
 * @return string HTML links joined by ', ' or empty string
 */
    function format_topics($topics_data)
    {
        if (empty($topics_data)) {
            return "";
        }

        $topics = explode('|', $topics_data);
        $links = [];

        foreach ($topics as $topic) {
            $topic = trim($topic);

            if ($topic === '') {
                continue;
            }

            $parts = explode(':', $topic);

            if (count($parts) < 3) {
                continue;
            }

            $id = array_shift($parts);
            $slug = array_pop($parts);
            $title = implode(':', $parts);

            if ($id === '' || $slug === '') {
                continue;
            }

            $permalink = (function_exists('rewrite_status') && rewrite_status() === 'yes')
            ? permalinks($slug)['cat']
            : permalinks($id)['cat'];

            $title_esc = htmlspecialchars($title, ENT_QUOTES, 'UTF-8');
            $permalink_esc = htmlspecialchars($permalink, ENT_QUOTES, 'UTF-8');
            $links[] = "<a href='{$permalink_esc}'>{$title_esc}</a>";
        }

        return $links ? implode(' ', $links) : "";
    }
}

/**
 * retrieves_topic_simple() - Get topic links for post
 */
if (!function_exists('retrieves_topic_simple')) {
    function retrieves_topic_simple($id)
    {
        $categories = array();

        $sql = "SELECT tbl_topics.ID, tbl_topics.topic_title, tbl_topics.topic_slug
          FROM tbl_topics, tbl_post_topic WHERE tbl_topics.ID = tbl_post_topic.topic_id
          AND tbl_topics.topic_status = 'Y' AND tbl_post_topic.post_id = ? ";

        $stmt = db_prepared_query($sql, [$id], 'i');

        if ($stmt) {
            while ($result = $stmt->fetch()) {
                $permalinks = (function_exists('rewrite_status') && rewrite_status() === 'yes')
                ? (permalinks($result['topic_slug'])['cat'] ?? '#')
                : (permalinks($result['ID'])['cat'] ?? '#');

                $topic_title = htmlspecialchars($result['topic_title'], ENT_QUOTES, 'UTF-8');

                $categories[] = "<a href='{$permalinks}'>{$topic_title}</a>";
            }
        }

        return implode("", $categories);
    }
}

/**
 * retrieves_topic_prepared() - Get topic links with status check
 */
if (!function_exists('retrieves_topic_prepared')) {
    function retrieves_topic_prepared($id)
    {
        $topics = null;
        $sql = "SELECT tbl_topics.ID, tbl_topics.topic_title, tbl_topics.topic_slug, tbl_topics.topic_status
          FROM tbl_topics, tbl_post_topic
          WHERE tbl_topics.ID = tbl_post_topic.topic_id 
          AND tbl_topics.topic_status = 'Y' 
          AND tbl_post_topic.post_id = ? ";

        $items = db_prepared_query($sql, [$id], 'i');

        while ($item = $items->fetch()) {
            $permalinks = ((function_exists('rewrite_status')) && (rewrite_status() === 'yes') ? permalinks($item['topic_slug'])['cat'] : permalinks($item['ID'])['cat']);
            $topics[] = "<a href='" . $permalinks . "'>" . htmlspecialchars($item['topic_title'], ENT_QUOTES, 'UTF-8') . "</a>";
        }

        return implode("", $topics ?? []);
    }
}

/**
 * sidebar_topics() - Get topics for sidebar
 */
if (!function_exists('sidebar_topics')) {
    function sidebar_topics()
    {
        $sidebar_topics = class_exists('FrontContentModel') ? FrontContentModel::frontSidebarTopics(initialize_topic()) : "";
        return is_iterable($sidebar_topics) ? $sidebar_topics : array();
    }
}

/**
 * retrieve_tags() - Get tags for sidebar
 */
if (!function_exists('retrieve_tags')) {
    function retrieve_tags()
    {
        return (function_exists('outputting_tags')) ? outputting_tags() : "";
    }
}

/**
 * link_tag() - Generate tag links
 */
if (!function_exists('link_tag')) {
    function link_tag($id)
    {
        return (class_exists('FrontContentModel')) ? FrontContentModel::frontLinkTag($id, initialize_tag()) : "";
    }
}

/**
 * link_topic() - Generate topic link
 */
if (!function_exists('link_topic')) {
    function link_topic($id)
    {
        return (class_exists('FrontContentModel')) ? FrontContentModel::frontLinkTopic($id, initialize_topic()) : "";
    }
}

/**
 * retrieve_blog_posts() - Get all blog posts
 */
if (!function_exists('retrieve_blog_posts')) {
    function retrieve_blog_posts()
    {
        $posts = class_exists('FrontContentModel') ? FrontContentModel::frontBlogPosts(initialize_post()) : "";
        return is_iterable($posts) ? $posts : array();
    }
}

/**
 * retrieve_detail_post() - Get single post by ID
 */
if (!function_exists('retrieve_detail_post')) {
    function retrieve_detail_post($id)
    {
        $detail_post = class_exists('FrontContentModel') ? FrontContentModel::frontPostById($id, initialize_post()) : "";
        return is_iterable($detail_post) ? $detail_post : array();
    }
}

/**
 * posts_by_archive() - Get posts by archive
 */
if (!function_exists('posts_by_archive')) {
    function posts_by_archive(array $values)
    {
        $archives = class_exists('FrontContentModel') ? FrontContentModel::frontPostsByArchive($values, initialize_archive()) : "";
        return is_iterable($archives) ? $archives : array();
    }
}

/**
 * archive_index() - Get all archives for index
 */
if (!function_exists('archive_index')) {
    function archive_index()
    {
        $archives = class_exists('FrontContentModel') ? FrontContentModel::frontArchiveIndex(initialize_archive()) : "";
        return is_iterable($archives) ? $archives : array();
    }
}

/**
 * posts_by_tag() - Get posts by tag
 */
if (!function_exists('posts_by_tag')) {
    function posts_by_tag($tag)
    {
        $tags = class_exists('FrontContentModel') ? FrontContentModel::frontPostsByTag($tag, initialize_tag()) : "";
        return is_iterable($tags) ? $tags : array();
    }
}

/**
 * searching_by_tag() - Full-text tag search
 */
if (!function_exists('searching_by_tag')) {
    function searching_by_tag($tag)
    {
        $frontService = function_exists('front_service') ? front_service() : null;
        $tags = $frontService ? $frontService->searchTag($tag) : "";
        return is_iterable($tags) ? $tags : array();
    }
}

/**
 * posts_by_category() - Get posts by category
 */
if (!function_exists('posts_by_category')) {
    function posts_by_category($topicId)
    {
        $entries = FrontContentModel::frontPostsByTopic($topicId, initialize_topic())['entries'];
        $pagination = FrontContentModel::frontPostsByTopic($topicId, initialize_topic())['pagination'];

        return is_iterable($entries) ? array('entries' => $entries, 'pagination' => $pagination) : array();
    }
}

/**
 * retrieve_archives() - Get archives for sidebar
 */
if (!function_exists('retrieve_archives')) {
    function retrieve_archives()
    {
        $archives = class_exists('FrontContentModel') ? FrontContentModel::frontSidebarArchives(initialize_archive()) : "";
        return is_iterable($archives) ? $archives : array();
    }
}

/**
 * retrieve_page() - Get page by ID or slug
 */
if (!function_exists('retrieve_page')) {
    function retrieve_page($arg, $rewrite)
    {
        if ($rewrite == 'no') {
            $page = class_exists('FrontContentModel') ? FrontContentModel::frontPageById($arg, initialize_page()) : "";
            return is_iterable($page) ? $page : [];
        } else {
            $page = class_exists('FrontContentModel') ? FrontContentModel::frontPageBySlug($arg, initialize_page()) : "";
            return is_iterable($page) ? $page : [];
        }
    }
}

/**
 * nothing_found() - Display "no posts" message
 */
if (!function_exists('nothing_found')) {
    function nothing_found()
    {
        $site_url = function_exists('app_url') ? app_url() . "/admin/login.php" : "";

        return <<<_NOTHING_FOUND
<div class="alert alert-warning" role="alert">
  <h4 class="alert-heading">Whoops!</h4>
  <p>I haven't posted to my blog yet!</p>
  <hr>
  <p class="mb-0">Please go to <a href="$site_url" target="_blank" rel="noopener noreferrer" title="administrator panel">administrator panel</a> to populate your blog.</p>
</div>
_NOTHING_FOUND;
    }
}

/**
 * previous_post() - Get previous post link
 */
if (!function_exists('previous_post')) {
    function previous_post($id)
    {
        $html = null;

        $postDao = class_exists('PostDao') ? new PostDao() : null;
        if (!$postDao) {
            return $html;
        }

        $row = $postDao->findAdjacentPost((int)$id, 'previous');

        if (!empty($row)) {
            $html .= '<a href="' . permalinks($row['ID'])['post'] . '" class="prev-post text-left d-flex align-items-center">';
            $html .= '<div class="icon prev"><i class="fa fa-angle-left" aria-hidden="true"></i></div>';
            $html .= '<div class="text"><strong class="text-primary">Previous Post </strong>';
            $html .= '<h6>' . theme_escape_html($row['post_title']) . '</h6>';
            $html .= '</div>';
            $html .= '</a>';
        }

        return $html;
    }
}

/**
 * next_post() - Get next post link
 */
if (!function_exists('next_post')) {
    function next_post($id)
    {
        $html = null;

        $postDao = class_exists('PostDao') ? new PostDao() : null;
        if (!$postDao) {
            return $html;
        }

        $row = $postDao->findAdjacentPost((int)$id, 'next');

        if (!empty($row)) {
            $html .= '<a href="' . permalinks($row['ID'])['post'] . '"  class="next-post text-right d-flex align-items-center justify-content-end">';
            $html .= '<div class="text"><strong class="text-primary">Next Post </strong>';
            $html .= '<h6>' . theme_escape_html($row['post_title']) . '</h6>';
            $html .= '</div>';
            $html .= '<div class="icon next"><i class="fa fa-angle-right" aria-hidden="true"></i></div>';
            $html .= '</a>';
        }

        return $html;
    }
}

/**
 * make_date() - Format date for display
 */
if (!function_exists('make_date')) {
    function make_date(string $timestamp): string
    {
        if (empty($timestamp)) {
            return '';
        }
        return date('F j, Y', strtotime($timestamp));
    }
}

/**
 * htmlout() - Escape HTML output
 *
 * Temporary compatibility shim kept during the template migration to
 * theme_escape_html(); removed once no template calls it remain.
 */
if (!function_exists('htmlout')) {
    function htmlout(string $string): string
    {
        return htmlspecialchars($string, ENT_QUOTES, 'UTF-8');
    }
}

if (!function_exists('theme_text')) {
    /**
     * Return a post-row text value with stored character references decoded.
     *
     * Titles, captions, and alt text saved through the editor may already
     * contain HTML entities (e.g. &apos;). Helpers that escape internally
     * (invoke_responsive_image) must receive the decoded form so the entity
     * is not encoded a second time. The return value is NOT escaped; code
     * that echoes it directly must use theme_escape_title() instead.
     *
     * @param mixed $value Raw value from a post row (title, caption, alt).
     * @return string Entity-decoded plain text.
     */
    function theme_text($value)
    {
        $text = (string)$value;
        // Normalise the most common character references first so decoding
        // cannot silently fail regardless of the runtime's entity table.
        $text = str_replace(
            ['&apos;', '&#039;', '&#39;', '&quot;', '&#34;', '&amp;'],
            ["'", "'", "'", '"', '"', '&AMP;'],
            $text
        );
        $text = html_entity_decode($text, ENT_QUOTES | ENT_HTML5, 'UTF-8');

        return str_replace('&AMP;', '&', $text);
    }
}

if (!function_exists('theme_escape_title')) {
    /**
     * Escape a post-row text value once for safe HTML output.
     *
     * Decodes pre-existing character references before escaping so values
     * stored as entities (e.g. &apos;) render as their intended characters
     * instead of being double-encoded into visible "&amp;apos;" text.
     *
     * @param mixed $value Raw value from a post row.
     * @return string Single-escaped, browser-safe text.
     */
    function theme_escape_title($value)
    {
        return theme_escape_html(theme_text($value));
    }
}
