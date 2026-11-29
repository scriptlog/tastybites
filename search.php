<?php
defined('SCRIPTLOG') || die('Direct access not permitted');

$searchResults = isset($GLOBALS['search_results']) ? $GLOBALS['search_results'] : [];
$searchKeyword = isset($GLOBALS['search_keyword']) ? theme_escape_html($GLOBALS['search_keyword']) : '';

$results = isset($searchResults['results']) ? $searchResults['results'] : [];
$totalRows = isset($searchResults['totalRows']) ? (int)$searchResults['totalRows'] : 0;
?>
<div class="container mt-5">
    <div id="content">
        <div class="row">
            <div class="col-lg-8">

                <div class="archive-header mb-5">
                    <h1><?= t('search.title', ['keyword' => $searchKeyword]); ?></h1>
                    <?php if (!empty($searchKeyword)) : ?>
                        <p class="text-muted">
                            <?php if ($totalRows > 0) : ?>
                                <?= t('search.found_results', ['count' => $totalRows, 'keyword' => $searchKeyword]); ?>
                            <?php else : ?>
                                <?= t('search.no_results', ['keyword' => $searchKeyword]); ?>
                            <?php endif; ?>
                        </p>
                    <?php endif; ?>
                </div>

                <?php if (!empty($searchKeyword) && !empty($results)) : ?>
                    <div class="search-results-list">
                        <?php foreach ($results as $item) :
                            $itemId = isset($item->ID) ? (int)$item->ID : 0;
                            $itemTitle = isset($item->post_title) ? theme_escape_title($item->post_title) : '';
                            $itemType = isset($item->post_type) ? theme_escape_html($item->post_type) : 'blog';
                            $itemDate = isset($item->post_date) ? theme_escape_html(make_date($item->post_date)) : '';
                            $itemExcerpt = isset($item->post_content) ? paragraph_l2br(theme_escape_title(paragraph_trim($item->post_content))) : '';

                            if ($itemType === 'page') {
                                $itemUrl = permalinks($itemId)['page'];
                            } else {
                                $itemUrl = permalinks($itemId)['post'];
                            }
                            ?>
                        <article class="search-result-item media mb-4 pb-4 border-bottom">
                            <div class="media-body">
                                <h3 class="h5 mt-0">
                                    <a href="<?= $itemUrl; ?>"><?= $itemTitle; ?></a>
                                </h3>
                                <div class="text-muted small mb-2">
                                    <span class="badge badge-secondary"><?= ucfirst($itemType); ?></span>
                                    <span class="ml-2"><?= $itemDate; ?></span>
                                </div>
                                <p><?= $itemExcerpt; ?></p>
                                <a href="<?= $itemUrl; ?>" class="btn btn-sm btn-outline-primary" aria-label="<?= t('search.read_more'); ?> about <?= $itemTitle; ?>"><?= t('search.read_more'); ?></a>
                            </div>
                        </article>
                        <?php endforeach; ?>
                    </div>
                <?php elseif (!empty($searchKeyword)) : ?>
                    <div class="alert alert-info">
                        <?= t('search.try_different_keywords'); ?>
                    </div>
                <?php else : ?>
                    <div class="alert alert-info">
                        <?= t('search.enter_keyword'); ?>
                    </div>
                <?php endif; ?>

                <div class="mt-4 mb-5">
                    <div class="input-group">
                        <label for="search-page-input" class="sr-only"><?= t('sidebar.search.placeholder'); ?></label>
                        <input type="search" id="search-page-input" class="form-control form-control-lg" placeholder="<?= t('sidebar.search.placeholder'); ?>" value="<?= $searchKeyword; ?>" minlength="2">
                        <div class="input-group-append">
                            <button type="button" class="btn btn-primary" id="search-page-btn"><?= t('sidebar.search.submit'); ?></button>
                        </div>
                    </div>
                    <div id="search-page-results" class="mt-3" aria-live="polite"></div>
                </div>

            </div>
            <?php include __DIR__ . '/sidebar.php'; ?>
        </div>
    </div>
</div>
<script nonce="<?= defined('CSP_NONCE') ? theme_escape_html(CSP_NONCE) : ''; ?>">
document.addEventListener('DOMContentLoaded', function() {
    var input = document.getElementById('search-page-input');
    var btn = document.getElementById('search-page-btn');
    var resultsDiv = document.getElementById('search-page-results');

    function doSearch() {
        var keyword = input.value.trim();
        if (keyword.length < 2) { resultsDiv.innerHTML = '<div class="alert alert-warning">Please enter at least 2 characters.</div>'; return; }
        resultsDiv.innerHTML = '<div class="text-center"><i class="fa fa-spinner fa-spin"></i> Searching...</div>';
        var url = (typeof scriptlog_vars !== 'undefined' ? scriptlog_vars.api_url : '<?= app_url(); ?>/api/v1') + '/search?q=' + encodeURIComponent(keyword) + '&type=all';
        fetch(url, { headers: { 'Accept': 'application/json' } })
            .then(function(r) { return r.json(); })
            .then(function(response) {
                if (response.success && response.data && response.data.results && response.data.results.length > 0) {
                    var html = '<div class="search-result-count mb-2">Found ' + response.data.total + ' result(s)</div>';
                    response.data.results.forEach(function(item) {
                        var typeLabel = item.type === 'page' ? 'Page' : 'Post';
                        html += '<article class="search-result-item media mb-4 pb-4 border-bottom"><div class="media-body"><h3 class="h5 mt-0"><a href="' + item.url + '">' + item.title + '</a></h3><div class="text-muted small mb-2"><span class="badge badge-secondary">' + typeLabel + '</span><span class="ml-2">' + (item.date || '') + '</span></div><p>' + (item.excerpt || '') + '</p><a href="' + item.url + '" class="btn btn-sm btn-outline-primary" aria-label="Read more about ' + item.title + '">Read More</a></div></article>';
                    });
                    resultsDiv.innerHTML = html;
                } else {
                    resultsDiv.innerHTML = '<div class="alert alert-info">No results found for "<strong>' + keyword + '</strong>". Please try different keywords.</div>';
                }
            })
            .catch(function() {
                resultsDiv.innerHTML = '<div class="alert alert-warning">Search failed. Please try again.</div>';
            });
    }

    btn.addEventListener('click', doSearch);
    input.addEventListener('keydown', function(e) { if (e.key === 'Enter') { e.preventDefault(); doSearch(); } });
});
</script>
