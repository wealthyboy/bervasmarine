<?php
declare(strict_types=1);

require_once __DIR__ . '/auth.php';

const BERVAS_EMPTY_COPY = '[[BERVAS_EMPTY_COPY]]';

/**
 * The only changes the editor can apply. Styles have fixed selectors and
 * properties; copy is rendered into fixed markup as escaped plain text.
 */
function bervas_theme_schema(): array
{
    $schema = [
        'accent' => ['label' => 'Accent color', 'type' => 'color', 'default' => '#ef782c'],
        'accent_hover' => ['label' => 'Primary button hover color', 'type' => 'color', 'default' => '#d76320'],
        'primary' => ['label' => 'Primary brand color', 'type' => 'color', 'default' => '#073e32'],
        'deep' => ['label' => 'Top information strip background', 'type' => 'color', 'default' => '#073e32'],
        'text' => ['label' => 'Body text color', 'type' => 'color', 'default' => '#152c2a'],
        'muted' => ['label' => 'Secondary text color', 'type' => 'color', 'default' => '#657370'],
        'surface' => ['label' => 'Tinted section background', 'type' => 'color', 'default' => '#f5f7f3'],
        'border' => ['label' => 'Divider color', 'type' => 'color', 'default' => '#e3e9e4'],
        'nav_background' => ['label' => 'Navigation background', 'type' => 'color', 'default' => '#ffffff'],
        'footer_background' => ['label' => 'Footer background', 'type' => 'color', 'default' => '#092b26'],
        'site_text_weight' => ['label' => 'Site-wide body font weight', 'type' => 'pixels', 'min' => 0, 'max' => 800, 'default' => 0],
        'site_heading_weight' => ['label' => 'Site-wide heading font weight', 'type' => 'pixels', 'min' => 0, 'max' => 800, 'default' => 0],
        'button_radius' => ['label' => 'Button corner radius', 'type' => 'pixels', 'min' => 0, 'max' => 32, 'default' => 5],
        'card_radius' => ['label' => 'Service card corner radius', 'type' => 'pixels', 'min' => 0, 'max' => 32, 'default' => 0],
        'section_spacing' => ['label' => 'Section vertical spacing', 'type' => 'pixels', 'min' => 32, 'max' => 140, 'default' => 100],
        'hero_height' => ['label' => 'Homepage hero minimum height', 'type' => 'pixels', 'min' => 400, 'max' => 850, 'default' => 670],
        'content_width' => ['label' => 'Maximum content width', 'type' => 'pixels', 'min' => 960, 'max' => 1440, 'default' => 1220],
        'service_gap' => ['label' => 'Service card spacing', 'type' => 'pixels', 'min' => 8, 'max' => 32, 'default' => 18],
        'nav_gap' => ['label' => 'Navigation link spacing', 'type' => 'pixels', 'min' => 10, 'max' => 32, 'default' => 30],
        'hero_overlay' => ['label' => 'Minimum homepage image shading', 'type' => 'percentage', 'min' => 20, 'max' => 88, 'default' => 20],
        'hero_kicker' => ['label' => 'Homepage hero label above the main headline', 'type' => 'copy', 'maxLength' => 90, 'default' => 'NIGERIAN MARITIME & ENERGY SUPPORT'],
        'hero_heading_first' => ['label' => 'Homepage main headline, first line', 'type' => 'copy', 'maxLength' => 90, 'default' => 'Dependable marine'],
        'hero_heading_emphasis' => ['label' => 'Homepage main headline, highlighted beginning of the second line', 'type' => 'copy', 'maxLength' => 60, 'default' => 'solutions.'],
        'hero_heading_tail' => ['label' => 'Homepage main headline, end of the second line', 'type' => 'copy', 'maxLength' => 90, 'default' => 'Built on trust.'],
        'hero_description' => ['label' => 'Homepage hero description under the main headline', 'type' => 'copy', 'maxLength' => 360, 'default' => 'Bervas Marine Services Limited provides practical support to vessels, shipowners, operators and maritime stakeholders — with a focus on safe, efficient and responsible service coordination.'],
        'hero_primary_button' => ['label' => 'Homepage main hero button label', 'type' => 'copy', 'maxLength' => 60, 'default' => 'Explore Our Services'],
        'hero_secondary_button' => ['label' => 'Homepage secondary hero button label', 'type' => 'copy', 'maxLength' => 60, 'default' => 'Discover Bervas'],
        'intro_heading_first' => ['label' => 'Homepage Who We Are heading, first line', 'type' => 'copy', 'maxLength' => 90, 'default' => 'Maritime expertise.'],
        'intro_heading_emphasis' => ['label' => 'Homepage Who We Are heading, highlighted second line', 'type' => 'copy', 'maxLength' => 90, 'default' => 'Purposeful service.'],
        'intro_lead' => ['label' => 'Homepage Who We Are opening paragraph', 'type' => 'copy', 'maxLength' => 360, 'default' => 'Bervas Marine Services Limited (BMSL) is an indigenous Nigerian marine, energy and petroleum-services company, incorporated in October 2011.'],
        'intro_body' => ['label' => 'Homepage Who We Are second paragraph', 'type' => 'copy', 'maxLength' => 480, 'default' => 'From our base in Apapa, Lagos, we focus on practical assistance for vessels, shipowners, operators, bunker traders and stakeholders who depend on reliable maritime support. Our work brings together professional relationships, local maritime understanding and careful coordination.'],
        'services_heading_start' => ['label' => 'Homepage What We Do heading, first words', 'type' => 'copy', 'maxLength' => 80, 'default' => 'Our core'],
        'services_heading_emphasis' => ['label' => 'Homepage What We Do heading, highlighted end', 'type' => 'copy', 'maxLength' => 80, 'default' => 'services.'],
        'services_intro' => ['label' => 'Homepage services section description', 'type' => 'copy', 'maxLength' => 360, 'default' => 'Four focused service areas, each planned around vessel requirements, operating conditions and the people involved.'],
        'cta_heading_first' => ['label' => 'Homepage closing contact section heading, first line', 'type' => 'copy', 'maxLength' => 90, 'default' => 'Your next marine requirement'],
        'cta_heading_emphasis' => ['label' => 'Homepage closing contact section heading, highlighted second line', 'type' => 'copy', 'maxLength' => 90, 'default' => 'starts with a conversation.'],
        'cta_description' => ['label' => 'Homepage closing contact section description', 'type' => 'copy', 'maxLength' => 360, 'default' => 'Tell us about your vessel, location, timing and service requirements. Our team can discuss the next steps.'],
        'cta_button' => ['label' => 'Homepage closing contact button label', 'type' => 'copy', 'maxLength' => 60, 'default' => 'Contact Bervas Marine'],
        'homepage_blocks' => [
            'label' => 'Ordered sections on the homepage. Include all sections that should stay visible, in their desired order.',
            'type' => 'blocks',
            'builtins' => bervas_theme_builtins(),
            'default' => bervas_theme_default_blocks(),
        ],
    ];
    foreach (bervas_theme_page_catalog() as $page => $fields) {
        foreach ($fields as $key => $value) {
            $schema[$key] = [
                'label' => ucfirst($page) . ' page ' . str_replace('_', ' ', substr($key, strlen($page) + 1)),
                'type' => 'copy',
                'maxLength' => 480,
                'default' => $value,
            ];
            if (in_array($key, bervas_theme_phone_keys(), true)) {
                $schema[$key]['label'] = $key === 'contact_landline'
                    ? 'Contact page landline. To remove or hide this number, return exactly HIDDEN.'
                    : 'Contact page mobile. To remove or hide this number, return exactly HIDDEN.';
                $schema[$key]['maxLength'] = 30;
            }
        }
        if ($page !== 'home') {
            $builtins = bervas_theme_builtins($page);
            $schema[$page . '_blocks'] = [
                'label' => 'Ordered public sections on this page',
                'type' => 'blocks', 'builtins' => $builtins, 'default' => bervas_theme_default_blocks($page),
            ];
        }
    }
    return $schema;
}

function bervas_theme_page_catalog(): array
{
    static $catalog;
    return $catalog ??= require __DIR__ . '/page-copy.php';
}

function bervas_theme_phone_keys(): array
{
    return ['contact_landline', 'contact_mobile'];
}

function bervas_theme_phone_weight_keys(): array
{
    return ['contact_landline_weight', 'contact_mobile_weight'];
}

function bervas_theme_site_weight_keys(): array
{
    return ['site_text_weight', 'site_heading_weight'];
}

function bervas_theme_bold_proposal(string $page, string $instruction, array $settings, ?string $lastPhone): ?array
{
    if (!preg_match('/\b(?:bold|bolder|unbold|font[ -]weight)\b/i', $instruction)) {
        return null;
    }
    $reset = preg_match('/\b(?:unbold|reset|normal|regular|default)\b|\b(?:not|remove|undo)\b.{0,16}\b(?:bold|font[ -]weight)\b/i', $instruction);
    if (preg_match('/\b(?:site[ -]?wide|whole site|entire (?:site|website)|all pages|across the (?:site|website))\b/i', $instruction)) {
        $heading = preg_match('/\b(?:headings?|titles?)\b/i', $instruction);
        $body = preg_match('/\b(?:body\s+(?:text|copy)|paragraphs?)\b/i', $instruction);
        $all = !$heading && !$body && preg_match('/\b(?:all|every)\s+text\b/i', $instruction);
        if (!$heading && !$body && !$all) {
            return ['settings' => [], 'summary' => 'Should headings or body text be bold site-wide? Say which one. No styles were changed.'];
        }
        $weight = $reset ? 0 : 700;
        if (!$reset && preg_match('/\b([4-8]00)\b/', $instruction, $weightMatch)) {
            $weight = (int)$weightMatch[1];
        }
        $changes = [];
        foreach (['site_text_weight' => $body || $all, 'site_heading_weight' => $heading || $all] as $key => $enabled) {
            if ($enabled && ($settings[$key] ?? 0) !== $weight) {
                $changes[$key] = $weight;
            }
        }
        return ['settings' => $changes, 'summary' => $changes
            ? 'Updated only the requested font weight across the site.'
            : 'The requested site-wide font weight is already in effect.'];
    }
    $noChange = ['settings' => [], 'summary' => 'To apply bold across the site, say “Make headings bold site-wide.” On the Contact page, you can also name a phone number.'];
    if ($page !== 'contact') {
        return $noChange;
    }
    $visible = [];
    $targeted = [];
    foreach (bervas_theme_phone_keys() as $key) {
        $value = $settings[$key] ?? bervas_theme_page_catalog()['contact'][$key];
        $href = bervas_theme_phone_href($value);
        if ($href === '') {
            continue;
        }
        $visible[] = $key;
        $kind = $key === 'contact_mobile' ? 'mobile|cell(?:phone)?' : 'landline|land line';
        $digits = preg_replace('/\D/', '', $value);
        $candidates = array_unique([$digits, preg_replace('/\D/', '', $href)]);
        foreach ($candidates as $candidate) {
            $pattern = implode('[ ().+-]*', str_split($candidate));
            if (preg_match('/(?<!\d)' . $pattern . '(?!\d)/', $instruction)) {
                $targeted[$key] = true;
            }
        }
        if (preg_match('/\b(?:' . $kind . ')\b/i', $instruction)) {
            $targeted[$key] = true;
        }
    }
    $short = preg_match('/\A\s*(?:please\s+)?(?:(?:make|set)\s+(?:it|this|that|(?:the\s+)?(?:phone\s+)?number)\s+)?(?:bold|bolder|unbold)[.!?\s]*\z/i', $instruction);
    if (!$targeted && $short) {
        if (in_array($lastPhone, $visible, true)) {
            $targeted[$lastPhone] = true;
        } elseif (count($visible) === 1) {
            $targeted[$visible[0]] = true;
        }
    }
    if (count($targeted) !== 1) {
        return ['settings' => [], 'summary' => 'Which phone number should change? Say “Make the mobile number bold” or specify the number. No site-wide styles were changed.'];
    }
    $key = array_key_first($targeted);
    $weight = $reset ? 'DEFAULT' : 'BOLD';
    if (($settings[$key . '_weight'] ?? 'DEFAULT') === $weight) {
        return ['settings' => [], 'summary' => 'That phone entry already uses the requested formatting.'];
    }
    return [
        'settings' => [$key . '_weight' => $weight],
        'summary' => $weight === 'BOLD' ? 'Made only the selected phone number bold.' : 'Restored the phone number’s original formatting.',
        'phone' => $key,
    ];
}

function bervas_theme_phone_href(string $value): string
{
    if (!preg_match('/\A\+?[0-9][0-9 ()-]{5,28}[0-9]\z/', $value)) {
        return '';
    }
    $digits = preg_replace('/[^0-9]/', '', $value);
    if (strlen($digits) < 7 || strlen($digits) > 15) {
        return '';
    }
    if ($value[0] === '+') {
        return $digits[0] === '0' ? '' : 'tel:+' . $digits;
    }
    return $digits[0] === '0' ? 'tel:+234' . substr($digits, 1) : 'tel:' . $digits;
}

function bervas_theme_contact_phones_changed(array $before, array $after): bool
{
    foreach (bervas_theme_phone_keys() as $key) {
        $default = bervas_theme_page_catalog()['contact'][$key];
        if (($before[$key] ?? $default) !== ($after[$key] ?? $default)) {
            return true;
        }
    }
    return false;
}

function bervas_theme_scope_schema(string $page): array
{
    $catalog = bervas_theme_page_catalog();
    if (!isset($catalog[$page])) {
        throw new InvalidArgumentException('Unknown public page.');
    }
    $schema = bervas_theme_schema();
    $additional = array_merge(...array_values($catalog));
    return array_filter($schema, static function (array $field, string $key) use ($page, $catalog, $additional): bool {
        if ($field['type'] === 'blocks') {
            return $key === ($page === 'home' ? 'homepage_blocks' : $page . '_blocks');
        }
        if (isset($additional[$key])) {
            return isset($catalog[$page][$key]);
        }
        if ($field['type'] === 'copy' || $field['type'] === 'blocks' || in_array($key, ['hero_height', 'hero_overlay'], true)) {
            return $page === 'home';
        }
        return true;
    }, ARRAY_FILTER_USE_BOTH);
}

function bervas_theme_builtins(string $page = 'home'): array
{
    if ($page === 'about') return ['hero' => 'About page banner', 'intro' => 'Company introduction', 'values' => 'Mission and vision', 'safety' => 'Health safety and environment', 'approach' => 'Service methodology', 'board' => 'Leadership and board'];
    if ($page === 'services') return ['hero' => 'Services page banner', 'cards' => 'Service cards', 'contact' => 'Request a quote'];
    if ($page === 'contact') return ['hero' => 'Contact page banner', 'details' => 'Office and contact details'];
    if ($page !== 'home') return ['hero' => 'Service page banner', 'details' => 'Service details and navigation'];
    return [
        'hero' => 'Hero banner and main headline',
        'intro' => 'Who We Are company introduction',
        'services' => 'What We Do core services and cards',
        'purpose' => 'Our Purpose commitments',
        'approach' => 'How We Work process',
        'contact' => 'Closing contact call to action',
    ];
}

function bervas_theme_default_blocks(string $page = 'home'): array
{
    return array_map(
        static fn(string $id): array => ['kind' => 'builtin', 'id' => $id, 'title' => null, 'body' => null],
        array_keys(bervas_theme_builtins($page))
    );
}

function bervas_theme_validate_copy($value, int $maxLength): string
{
    if (!is_string($value) || strlen($value) > $maxLength
        || !preg_match('/\A[^\s<>\p{C}\p{Z}](?:[^<>\p{Cc}\p{Cf}\p{Cs}\p{Zl}\p{Zp}]*[^\s<>\p{C}\p{Z}])?\z/u', $value)) {
        throw new InvalidArgumentException('Editable copy must be nonempty, single-line plain text.');
    }
    return $value;
}

function bervas_theme_validate_blocks($blocks, ?array $builtins = null): array
{
    if (!is_array($blocks) || !array_is_list($blocks) || count($blocks) > 20) {
        throw new InvalidArgumentException('A homepage can contain up to 20 sections.');
    }
    $builtins ??= bervas_theme_builtins();
    $seen = [];
    $validated = [];
    foreach ($blocks as $block) {
        if (!is_array($block) || count($block) !== 4
            || !array_key_exists('title', $block) || !array_key_exists('body', $block)
            || !is_string($block['kind'] ?? null) || !is_string($block['id'] ?? null)
            || !preg_match('/\A[a-z][a-z0-9-]{0,39}\z/', $block['id']) || isset($seen[$block['id']])) {
            throw new InvalidArgumentException('Invalid or duplicate homepage section.');
        }
        $kind = $block['kind'];
        $id = $block['id'];
        $title = $block['title'];
        $body = $block['body'];
        if ($kind === 'builtin' && isset($builtins[$id]) && $title === null && $body === null) {
            // Built-in markup stays in the site template.
        } elseif (in_array($kind, ['text', 'callout'], true) && !isset($builtins[$id])) {
            $title = bervas_theme_validate_copy($title, 90);
            $body = bervas_theme_validate_copy($body, 480);
        } else {
            throw new InvalidArgumentException('Unsupported homepage section.');
        }
        $validated[] = ['kind' => $kind, 'id' => $id, 'title' => $title, 'body' => $body];
        $seen[$id] = true;
    }
    return $validated;
}

function bervas_theme_validate($settings): array
{
    if (!is_array($settings)) {
        throw new InvalidArgumentException('Theme settings must be an object.');
    }
    $schema = bervas_theme_schema();
    $validated = [];
    foreach ($settings as $key => $value) {
        if (!is_string($key) || !isset($schema[$key])) {
            throw new InvalidArgumentException('Unsupported theme setting.');
        }
        $rule = $schema[$key];
        if ($rule['type'] === 'color') {
            if (!is_string($value) || !preg_match('/\A#[0-9a-f]{6}\z/i', $value)) {
                throw new InvalidArgumentException('Colors must be six-digit hex codes.');
            }
            $validated[$key] = strtolower($value);
        } elseif ($rule['type'] === 'copy') {
            $validated[$key] = $value === '' ? '' : bervas_theme_validate_copy($value, $rule['maxLength']);
            if (in_array($key, bervas_theme_phone_keys(), true) && $value !== 'HIDDEN' && bervas_theme_phone_href($value) === '') {
                throw new InvalidArgumentException('Use a valid telephone number or hide the entry.');
            }
            if (in_array($key, bervas_theme_phone_weight_keys(), true) && !in_array($value, ['DEFAULT', 'BOLD'], true)) {
                throw new InvalidArgumentException('Invalid phone weight.');
            }
        } elseif ($rule['type'] === 'blocks') {
            $validated[$key] = bervas_theme_validate_blocks($value, $rule['builtins']);
        } else {
            if (!is_int($value) || $value < $rule['min'] || $value > $rule['max']) {
                throw new InvalidArgumentException('Theme size is outside its allowed range.');
            }
            if (in_array($key, bervas_theme_site_weight_keys(), true) && !in_array($value, [0, 400, 500, 600, 700, 800], true)) {
                throw new InvalidArgumentException('Unsupported site-wide font weight.');
            }
            $validated[$key] = $value;
        }
    }
    ksort($validated);
    return $validated;
}

function bervas_theme_layout_changes(array $before, array $after): array
{
    $pages = [];
    foreach (array_keys(bervas_theme_page_catalog()) as $page) {
        $key = $page === 'home' ? 'homepage_blocks' : $page . '_blocks';
        $default = bervas_theme_default_blocks($page);
        if (($before[$key] ?? $default) !== ($after[$key] ?? $default)) $pages[] = $page;
    }
    return $pages;
}

// Only rearrange the static top-level sections inside the public main element.
// If the source template changes shape, leave its rendered output intact.
function bervas_theme_render_public_layout(string $html, string $page, array $blocks): string
{
    $ids = array_keys(bervas_theme_builtins($page));
    if (!preg_match('~\A(\s*<main id="maincontent">)(.*)(</main>\s*)\z~s', $html, $match)) return $html;
    preg_match_all('~<section\b[^>]*>(?:(?!<section\b).)*?</section>~s', $match[2], $sections);
    if (count($sections[0]) !== count($ids) || trim(preg_replace('~<section\b[^>]*>(?:(?!<section\b).)*?</section>~s', '', $match[2])) !== '') return $html;
    $existing = array_combine($ids, $sections[0]);
    $output = $match[1];
    foreach ($blocks as $block) {
        if ($block['kind'] === 'builtin') {
            $output .= $existing[$block['id']];
        } else {
            $title = htmlspecialchars($block['title'], ENT_QUOTES, 'UTF-8');
            $body = htmlspecialchars($block['body'], ENT_QUOTES, 'UTF-8');
            $output .= '<section class="section" id="bervas-block-' . $block['id'] . '"><div class="wrap"><h2>' . $title . '</h2><p>' . $body . '</p></div></section>';
        }
    }
    return $output . $match[3];
}

function bervas_theme_copy(array $settings): array
{
    $copy = [];
    foreach (bervas_theme_schema() as $key => $field) {
        if ($field['type'] === 'copy') {
            $copy[$key] = $settings[$key] ?? $field['default'];
        }
    }
    return $copy;
}

function bervas_theme_blocks(array $settings): array
{
    return $settings['homepage_blocks'] ?? bervas_theme_default_blocks();
}

function bervas_theme_page_settings(): array
{
    try {
        return bervas_theme_current()['settings'];
    } catch (Throwable $error) {
        error_log('Bervas AI Editor: could not load the published homepage.');
        return [];
    }
}

function bervas_theme_text(array $copy, string $key): string
{
    return htmlspecialchars($copy[$key], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function bervas_theme_css(array $settings): string
{
    $settings = bervas_theme_validate($settings);
    $variables = [];
    $rules = [];
    $variableNames = [
        'accent' => '--orange',
        'primary' => '--green',
        'text' => '--ink',
        'muted' => '--muted',
        'surface' => '--cream',
        'border' => '--line',
    ];
    foreach ($variableNames as $key => $variable) {
        if (isset($settings[$key])) {
            $variables[] = $variable . ':' . $settings[$key];
        }
    }
    if ($variables) {
        $rules[] = ':root{' . implode(';', $variables) . '}';
    }
    $properties = [
        'accent_hover' => ['.btn-orange:hover', 'background-color'],
        'deep' => ['.topbar', 'background-color'],
        'nav_background' => ['.site-header,.site-nav', 'background-color'],
        'footer_background' => ['.footer', 'background-color'],
        'button_radius' => ['.btn', 'border-radius'],
        'hero_height' => ['.hero', 'min-height'],
        'service_gap' => ['.services-grid', 'gap'],
    ];
    $colors = ['accent_hover', 'deep', 'nav_background', 'footer_background'];
    foreach ($properties as $key => [$selector, $property]) {
        if (isset($settings[$key])) {
            $units = in_array($key, $colors, true) ? '' : 'px';
            $safeValue = $settings[$key] . $units;
            $rules[] = $selector . '{' . $property . ':' . $safeValue . '}';
        }
    }
    // Responsive variants come after their desktop rule for equal specificity.
    if (isset($settings['hero_height'])) {
        $rules[] = '@media(max-width:760px){.hero{min-height:' . max(400, $settings['hero_height'] - 40) . 'px}}';
    }
    if (isset($settings['card_radius'])) {
        $rules[] = '.service-card{border-radius:' . $settings['card_radius'] . 'px;overflow:hidden}';
    }
    if (isset($settings['section_spacing'])) {
        $px = $settings['section_spacing'];
        $rules[] = '.section{padding-block:' . $px . 'px}';
        $rules[] = '@media(max-width:760px){.section{padding-block:' . max(26, (int)round($px * .65)) . 'px}}';
    }
    if (isset($settings['content_width'])) {
        $px = $settings['content_width'];
        $rules[] = '.wrap{width:min(' . $px . 'px,calc(100% - 64px))}';
        $rules[] = '@media(max-width:760px){.wrap{width:calc(100% - 36px)}}';
    }
    if (isset($settings['nav_gap'])) {
        $px = $settings['nav_gap'];
        $rules[] = '@media(min-width:761px){.site-nav{gap:' . $px . 'px}}';
        $rules[] = '@media(min-width:761px) and (max-width:1050px){.site-nav{gap:' . min($px, 16) . 'px}}';
    }
    if (isset($settings['hero_overlay'])) {
        $opacity = sprintf('0.%02d', $settings['hero_overlay']);
        $rules[] = '.hero-shade{background:linear-gradient(90deg,rgba(4,32,29,.96),rgba(5,42,38,.83) 42%,rgba(5,36,34,' . $opacity . ') 100%)}';
        $mobileOpacity = sprintf('0.%02d', max(65, $settings['hero_overlay']));
        $rules[] = '@media(max-width:760px){.hero-shade{background:linear-gradient(90deg,rgba(4,32,29,.94),rgba(4,32,29,' . $mobileOpacity . '))}}';
    }
    foreach (['contact_landline_weight' => 'h3', 'contact_mobile_weight' => 'p'] as $key => $tag) {
        if (($settings[$key] ?? 'DEFAULT') === 'BOLD') {
            $rules[] = '.contact-panel ' . $tag . ' a[href^="tel:"]{font-weight:800}';
        }
    }
    if (!empty($settings['site_text_weight'])) {
        $rules[] = 'main#maincontent p,body .topbar,body .site-nav a,body .footer p{font-weight:' . $settings['site_text_weight'] . '}';
    }
    if (!empty($settings['site_heading_weight'])) {
        $rules[] = 'main#maincontent :is(h1,h2,h3,h4,h5,h6),body .footer h4{font-weight:' . $settings['site_heading_weight'] . '}';
    }
    return $rules ? implode("\n", $rules) . "\n" : '';
}

function bervas_theme_read(): array
{
    $file = BERVAS_AI_STORAGE . '/theme.json';
    clearstatcache(true, $file);
    if (!file_exists($file)) {
        return ['version' => str_repeat('0', 64), 'settings' => [], 'previous' => null];
    }
    $json = @file_get_contents($file, false, null, 0, 65537);
    if (is_string($json) && strlen($json) > 65536) {
        throw new RuntimeException('Published theme data is too large.');
    }
    $data = $json !== false ? json_decode($json, true) : null;
    if (!is_array($data) || !is_string($data['version'] ?? null)
        || !preg_match('/\A[0-9a-f]{64}\z/', $data['version'])
        || !array_key_exists('settings', $data) || !array_key_exists('previous', $data)) {
        throw new RuntimeException('Published theme data is unavailable.');
    }
    return [
        'version' => $data['version'],
        'settings' => bervas_theme_validate($data['settings']),
        'previous' => $data['previous'] === null ? null : bervas_theme_validate($data['previous']),
    ];
}

function bervas_theme_state(array $data): array
{
    return [
        'version' => $data['version'],
        'settings' => $data['settings'],
        'can_rollback' => $data['previous'] !== null,
    ];
}

function bervas_theme_current(): array
{
    return bervas_theme_state(bervas_theme_read());
}

function bervas_theme_publish(string $version, array $settings): array
{
    return bervas_theme_update($version, bervas_theme_validate($settings));
}

function bervas_theme_rollback(string $version): array
{
    return bervas_theme_update($version, null);
}

function bervas_theme_update(string $version, ?array $settings): array
{
    $lock = @fopen(BERVAS_AI_STORAGE . '/theme.lock', 'c');
    if ($lock === false) {
        throw new RuntimeException('Could not access the theme storage.');
    }

    try {
        if (!flock($lock, LOCK_EX)) {
            throw new RuntimeException('Could not lock the theme storage.');
        }
        $current = bervas_theme_read();
        if (!hash_equals($current['version'], $version)) {
            throw new DomainException('The published theme has changed. Reload and try again.');
        }
        if ($settings === null && $current['previous'] === null) {
            throw new DomainException('There is no earlier theme to restore.');
        }
        if ($settings !== null && $settings === $current['settings']) {
            return bervas_theme_state($current);
        }

        $next = [
            'version' => bin2hex(random_bytes(32)),
            'settings' => $settings ?? $current['previous'],
            'previous' => $settings === null ? null : $current['settings'],
        ];
        $json = json_encode($next, JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE);
        $temp = @tempnam(BERVAS_AI_STORAGE, '.theme-');
        if ($temp === false) {
            throw new RuntimeException('Could not prepare the theme for publishing.');
        }
        try {
            if (realpath(dirname($temp)) !== realpath(BERVAS_AI_STORAGE)
                || !chmod($temp, 0600) || file_put_contents($temp, $json) !== strlen($json)
                || !rename($temp, BERVAS_AI_STORAGE . '/theme.json')) {
                throw new RuntimeException('Could not publish the theme.');
            }
            $temp = null;
        } finally {
            if ($temp !== null && is_file($temp)) {
                unlink($temp);
            }
        }
        return bervas_theme_state($next);
    } finally {
        fclose($lock);
    }
}
