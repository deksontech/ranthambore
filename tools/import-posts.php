<?php
/**
 * One-time import of the old WordPress blog posts. Runs only on localhost
 * (http://localhost:8000/import-posts/). Saves data/import/posts.json and each
 * post's featured image into data/import/images/. Safe to delete afterwards.
 */
if (!in_array($_SERVER['REMOTE_ADDR'] ?? '', ['127.0.0.1', '::1'], true)) { http_response_code(404); exit; }
set_time_limit(600);
header('Content-Type: text/plain; charset=utf-8');

$base = 'https://ranthamborenaturecamp.com/wp-json/wp/v2/posts?per_page=100&_embed=wp:featuredmedia,wp:term';
$ctx = stream_context_create(['http' => ['timeout' => 60, 'header' => "User-Agent: Mozilla/5.0 (site migration)\r\n"]]);
$json = @file_get_contents($base, false, $ctx);
if (!$json) { echo "Could not reach the live site. Is the internet on, and is PHP's openssl extension enabled?\n"; exit; }
$posts = json_decode($json, true);
$dir = __DIR__ . '/../data/import';
@mkdir($dir . '/images', 0775, true);

$out = [];
foreach ($posts as $p) {
    $media = $p['_embedded']['wp:featuredmedia'][0] ?? null;
    $imgUrl = $media['source_url'] ?? '';
    $imgFile = '';
    if ($imgUrl) {
        $ext = strtolower(pathinfo(parse_url($imgUrl, PHP_URL_PATH), PATHINFO_EXTENSION)) ?: 'jpg';
        $imgFile = $p['slug'] . '.' . $ext;
        if (!is_file("$dir/images/$imgFile")) {
            $bin = @file_get_contents($imgUrl, false, $ctx);
            if ($bin) file_put_contents("$dir/images/$imgFile", $bin); else $imgFile = '';
        }
    }
    // Images inside the post body
    @mkdir($dir . '/inline', 0775, true);
    if (preg_match_all('#<img[^>]+src="(https://ranthamborenaturecamp\.com/wp-content/uploads/[^"]+)"#i', $p['content']['rendered'], $mm)) {
        foreach (array_unique($mm[1]) as $u) {
            $name = basename(parse_url($u, PHP_URL_PATH));
            // Prefer the full-size original over WordPress's resized copy
            $full = preg_replace('#-\d+x\d+(\.[a-z]+)$#i', '$1', $u);
            if (is_file("$dir/inline/$name")) continue;
            $bin = @file_get_contents($full, false, $ctx) ?: @file_get_contents($u, false, $ctx);
            if ($bin) file_put_contents("$dir/inline/$name", $bin);
        }
    }
    $cats = [];
    foreach (($p['_embedded']['wp:term'] ?? []) as $group) foreach ($group as $t) $cats[] = $t['name'];
    $out[] = [
        'slug' => $p['slug'],
        'date' => substr($p['date'], 0, 10),
        'modified' => substr($p['modified'], 0, 10),
        'title' => html_entity_decode($p['title']['rendered'], ENT_QUOTES | ENT_HTML5, 'UTF-8'),
        'excerpt' => trim(html_entity_decode(strip_tags($p['excerpt']['rendered']), ENT_QUOTES | ENT_HTML5, 'UTF-8')),
        'description' => $p['yoast_head_json']['description'] ?? '',
        'image' => $imgFile,
        'image_alt' => $media['alt_text'] ?? '',
        'terms' => $cats,
        'content' => $p['content']['rendered'],
    ];
    echo "OK  {$p['slug']}" . ($imgFile ? "  (image saved)" : "  (no image)") . "\n";
    flush();
}
file_put_contents("$dir/posts.json", json_encode($out, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));
echo "\nDone: " . count($out) . " posts saved to data/import/posts.json\n";
