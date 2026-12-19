<?php
/**
 * Simple English / Amharic (አማርኛ) language support.
 *
 *  - lang()           current language code: 'en' or 'am'
 *  - t($text, ...$a)  translate a string (English text is the key, sprintf-style args allowed)
 *  - i18n_start()     call once before page HTML is printed; in Amharic mode it translates
 *                     the fixed text of the finished page using includes/lang/am.php
 *
 * Switch language with ?lang=en or ?lang=am. The choice is kept in the session and a cookie.
 */

const SUPPORTED_LANGS = ['en', 'am'];

// Handle the language switch (e.g. ?lang=am) and remember the choice.
if (isset($_GET['lang']) && in_array($_GET['lang'], SUPPORTED_LANGS, true)) {
    $_SESSION['lang'] = $_GET['lang'];
    setcookie('nexa_lang', $_GET['lang'], ['expires' => time() + 31536000, 'path' => '/', 'samesite' => 'Lax']);
    if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'GET' && PHP_SAPI !== 'cli') {
        $q = $_GET;
        unset($q['lang']);
        $path = strtok($_SERVER['REQUEST_URI'] ?? '/', '?');
        header('Location: ' . $path . ($q ? '?' . http_build_query($q) : ''));
        exit;
    }
}

function lang(): string {
    $l = $_SESSION['lang'] ?? ($_COOKIE['nexa_lang'] ?? 'en');
    return in_array($l, SUPPORTED_LANGS, true) ? $l : 'en';
}

function lang_dict(): array {
    static $dict = null;
    if ($dict === null) $dict = require __DIR__ . '/lang/am.php';
    return $dict;
}

/** Translate one string. English is the default and the lookup key. */
function t(string $text, ...$args): string {
    if (lang() === 'am') {
        $text = lang_dict()[$text] ?? $text;
    }
    return $args ? vsprintf($text, $args) : $text;
}

/** Link that switches language but stays on the same page. */
function lang_url(string $code): string {
    $q = $_GET;
    $q['lang'] = $code;
    return strtok($_SERVER['REQUEST_URI'] ?? '', '?') . '?' . http_build_query($q);
}

/** Translate a piece of already-rendered text, or return null when there is no translation. */
function i18n_lookup(string $text): ?string {
    $d = lang_dict();
    if (isset($d[$text])) return $d[$text];

    // Required-field markers: "Label *"
    if (str_ends_with($text, ' *') && isset($d[substr($text, 0, -2)])) {
        return $d[substr($text, 0, -2)] . ' *';
    }

    // Texts saved in the database by log_activity()
    if (preg_match('/^(Create|Update|Delete) (.+)$/', $text, $m) && isset($d[$m[2]])) {
        $verb = ['Create' => 'መፍጠር', 'Update' => 'ማዘመን', 'Delete' => 'መሰረዝ'][$m[1]];
        return $d[$m[2]] . ' ' . $verb;
    }
    if (preg_match('/^Record #(\d+) (updated|deleted)$/', $text, $m)) {
        return 'መዝገብ #' . $m[1] . ($m[2] === 'updated' ? ' ተዘምኗል' : ' ተሰርዟል');
    }
    if (preg_match('/^User #(\d+)( status changed)?$/', $text, $m)) {
        return 'ተጠቃሚ #' . $m[1] . (!empty($m[2]) ? ' ሁኔታ ተቀይሯል' : '');
    }

    // Several sentences in one text node (e.g. several error messages joined together)
    $parts = preg_split('/(?<=[.!?])\s+/u', $text);
    if (count($parts) > 1) {
        $out = []; $hit = false;
        foreach ($parts as $p) {
            $tr = i18n_lookup($p);
            if ($tr !== null) $hit = true;
            $out[] = $tr ?? $p;
        }
        return $hit ? implode(' ', $out) : null;
    }
    return null;
}

function i18n_text_node(string $raw): string {
    $trim = trim($raw);
    if ($trim === '') return $raw;
    $plain = html_entity_decode($trim, ENT_QUOTES | ENT_HTML5, 'UTF-8');
    $tr = i18n_lookup($plain);
    if ($tr === null) return $raw;
    $lead  = substr($raw, 0, strlen($raw) - strlen(ltrim($raw)));
    $trail = substr($raw, strlen(rtrim($raw)));
    return $lead . htmlspecialchars($tr, ENT_NOQUOTES, 'UTF-8') . $trail;
}

/** Output filter: translates fixed text, placeholders and titles of the rendered HTML page. */
function i18n_filter(string $html): string {
    if (lang() === 'en') return $html;
    foreach (headers_list() as $h) {                      // never touch images, downloads, JSON...
        if (stripos($h, 'content-type:') === 0 && stripos($h, 'text/html') === false) return $html;
    }
    $chunks = preg_split('~(<script\b.*?</script>|<style\b.*?</style>)~is', $html, -1, PREG_SPLIT_DELIM_CAPTURE);
    foreach ($chunks as $i => $chunk) {
        if ($i % 2 === 1) continue;                       // script/style blocks stay as they are
        $chunk = preg_replace_callback('/>([^<>]+)</u', fn($m) => '>' . i18n_text_node($m[1]) . '<', $chunk);
        $chunk = preg_replace_callback(
            '/\b(placeholder|title|alt|aria-label|data-confirm|data-toast)="([^"]*)"/u',
            function ($m) {
                $tr = i18n_lookup(html_entity_decode($m[2], ENT_QUOTES | ENT_HTML5, 'UTF-8'));
                return $tr === null ? $m[0] : $m[1] . '="' . htmlspecialchars($tr, ENT_QUOTES, 'UTF-8') . '"';
            }, $chunk);
        $chunk = preg_replace_callback("/confirm\('([^']*)'\)/u", function ($m) {
            $tr = i18n_lookup($m[1]);
            return $tr === null ? $m[0] : "confirm('" . addslashes($tr) . "')";
        }, $chunk);
        $chunks[$i] = $chunk;
    }
    return implode('', $chunks);
}

function i18n_start(): void {
    if (lang() === 'am') ob_start('i18n_filter');
}
