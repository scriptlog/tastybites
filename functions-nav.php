<?php

/**
 * Tastybites Theme Navigation Helpers
 *
 * Navigation and menu helpers for the Bootstrap Tastybites theme.
 * Extracted from the monolithic functions.php (module split remediation).
 * All functions use function_exists() guards to avoid redeclaration errors.
 *
 * @category Theme Function
 * @package Scriptlog
 */

defined('SCRIPTLOG') || die('Direct access not permitted');

/**
 * request_path() - Get request path object
 */
if (!function_exists('request_path')) {
    function request_path()
    {
        return class_exists('RequestPath') ? new RequestPath() : "";
    }
}

/**
 * convert_menu_link() - Convert menu link between URL formats
 */
if (!function_exists('convert_menu_link')) {
    function convert_menu_link(string $link, bool $permalinkEnabled): string
    {
        if (empty($link) || $link === '#' || strpos($link, '://') !== false || strpos($link, 'mailto:') !== false || strpos($link, '#') === 0) {
            return $link;
        }

        if (strpos($link, 'http://') === 0 || strpos($link, 'https://') === 0) {
            return $link;
        }

        if ($permalinkEnabled) {
            if (preg_match('/^\?p=(\d+)$/', $link, $matches)) {
                $id = $matches[1];
                $converted = permalinks($id);
                return $converted['post'] ?? $link;
            }

            if (preg_match('/^\?pg=(\d+)$/', $link, $matches)) {
                $id = $matches[1];
                $converted = permalinks($id);
                return $converted['page'] ?? $link;
            }

            if (preg_match('/^\?cat=(\d+)$/', $link, $matches)) {
                $id = $matches[1];
                $converted = permalinks($id);
                return $converted['cat'] ?? $link;
            }

            if (preg_match('/^\?a=(\d+)$/', $link, $matches)) {
                $id = $matches[1];
                $converted = permalinks($id);
                return $converted['archive'] ?? $link;
            }

            if (strpos($link, '/') === 0) {
                return $link;
            }

            $cleanLink = str_replace('.php', '', $link);
            if (strpos($cleanLink, '/') !== 0) {
                $cleanLink = '/' . $cleanLink;
            }

            return $cleanLink;
        } else {
            if (preg_match('/^\/post\/(\d+)\/[\w-]+$/', $link, $matches)) {
                return '?p=' . $matches[1];
            }

            if (preg_match('/^\/page\/([\w-]+)$/', $link, $matches)) {
                $frontService = function_exists('front_service') ? front_service() : null;
                if ($frontService) {
                    $page = $frontService->getPublishedPage($matches[1]);
                    return '?pg=' . ($page['ID'] ?? 1);
                }
                return '?pg=1';
            }

            if (preg_match('/^\/category\/([\w-]+)$/', $link, $matches)) {
                $frontService = function_exists('front_service') ? front_service() : null;
                if ($frontService) {
                    $cat = $frontService->getPublishedTopic($matches[1]);
                    return '?cat=' . ($cat['ID'] ?? 1);
                }
                return '?cat=1';
            }

            if (preg_match('/^\/archive\/(\d{2})\/(\d{4})$/', $link, $matches)) {
                return '?a=' . $matches[2] . $matches[1];
            }

            if (strpos($link, '/') === 0) {
                return '?' . ltrim($link, '/');
            }

            return $link;
        }
    }
}

/**
 * front_navigation() - Render navigation menu
 */
if (!function_exists('front_navigation')) {
    function front_navigation($parent, $menu)
    {
        $html = "";
        $permalinkEnabled = function_exists('is_permalink_enabled') && is_permalink_enabled() === 'yes';

        if (isset($menu['parents'][$parent])) {
            foreach ($menu['parents'][$parent] as $itemId) {
                $item = $menu['items'][$itemId];
                $link = $item['menu_link'];
                $label = $item['menu_label'];

                $convertedLink = convert_menu_link($link, $permalinkEnabled);

                if (!isset($menu['parents'][$itemId])) {
                    $html .= "<li><a href='" . htmlspecialchars($convertedLink, ENT_QUOTES, 'UTF-8') . "'>" . htmlspecialchars($label, ENT_QUOTES, 'UTF-8') . "</a></li>";
                }
                if (isset($menu['parents'][$itemId])) {
                    $html .= "<li class='dropdown'><a class='dropdown-toggle' data-toggle='dropdown' href='" . htmlspecialchars($convertedLink, ENT_QUOTES, 'UTF-8') . "'>" . htmlspecialchars($label, ENT_QUOTES, 'UTF-8') . "</a>";
                    $html .= '<ul class="dropdown-menu">';
                    $html .= front_navigation($itemId, $menu);
                    $html .= '</ul>';
                    $html .= "</li>";
                }
            }
        }

        return $html;
    }
}

/**
 * theme_navigation() - Retrieve navigation menu items filtered by visibility
 * and current locale
 *
 * Local fallback that mirrors the shared lib/utility/theme-navigation.php
 * helper. The global helper is loaded during bootstrap ahead of the theme,
 * so this guarded definition only activates when the theme is rendered
 * standalone (e.g. isolated template tests). Returns the same
 * ['items' => ID => row, 'parents' => parent_id => [child IDs]] shape that
 * front_navigation() and footer.php consume.
 *
 * @param string $visibility
 * @return array
 */
if (!function_exists('theme_navigation')) {
    function theme_navigation($visibility)
    {
        $currentLocale = function_exists('get_locale') ? get_locale() : 'en';

        $sql = "SELECT ID, menu_label, menu_link, menu_status, menu_visibility, parent_id, menu_sort, menu_locale 
             FROM tbl_menu 
             WHERE menu_status = 'Y' 
               AND menu_visibility = ? 
               AND (menu_locale = ? OR menu_locale IS NULL OR menu_locale = '')
             ORDER BY menu_sort ASC, menu_label";

        $menus = array(
            'items' => array(),
            'parents' => array()
        );

        if (!function_exists('db_instance')) {
            return $menus;
        }

        $db = db_instance();

        if (method_exists($db, 'dbQuery')) {
            $stmt = $db->dbQuery($sql, [$visibility, $currentLocale]);

            if ($stmt && $stmt->rowCount() > 0) {
                while ($items = $stmt->fetch(PDO::FETCH_ASSOC)) {
                    $menus['items'][$items['ID']] = $items;
                    $menus['parents'][$items['parent_id']][] = $items['ID'];
                }
            }
        }

        return $menus;
    }
}

/**
 * retrieve_site_url() - Get site URL from config
 */
if (!function_exists('retrieve_site_url')) {
    function retrieve_site_url()
    {
        $config_file = read_config(invoke_config());
        return isset($config_file['app']['url']) ? $config_file['app']['url'] : "";
    }
}
