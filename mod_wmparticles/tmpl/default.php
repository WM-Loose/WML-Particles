<?php
/** @package mod_wmparticles */
defined('_JEXEC') or die;

use Joomla\CMS\Factory;
use Joomla\CMS\HTML\HTMLHelper;
use Joomla\CMS\Uri\Uri;

$app = Factory::getApplication();
$doc = $app->getDocument();
$id = 'wm-particles-' . (int) $module->id;
$toInt = static function ($value, $min, $max) { return max($min, min($max, (int) $value)); };
$toFloat = static function ($value, $min, $max) { return max($min, min($max, (float) $value)); };
$count = $toInt($params->get('particle_count', 65), 10, 180);
$mobileCount = $toInt($params->get('mobile_count', 30), 5, 100);
$particleSize = $toInt($params->get('particle_size', 4), 1, 10);
$speed = $toFloat($params->get('speed', 2), 0, 20);
$distance = $toInt($params->get('link_distance', 140), 40, 300);
$height = $toInt($params->get('height', 320), 80, 1600);
$lineOpacity = $toFloat($params->get('line_opacity', 0.35), 0, 1);
$lineWidth = $toFloat($params->get('line_width', 1), 0.25, 10);
$normalizeColor = static function ($value, $fallback = '#1aa4e0') {
    $value = trim((string) $value);
    if (preg_match('/^#([0-9a-fA-F]{6})$/', $value)) { return strtolower($value); }
    if (preg_match('/^#([0-9a-fA-F]{3})$/', $value, $match)) { return strtolower('#' . $match[1][0] . $match[1][0] . $match[1][1] . $match[1][1] . $match[1][2] . $match[1][2]); }
    return $fallback;
};
$particleColor = $normalizeColor($params->get('particle_color', '#1aa4e0'));
$lineColor = $normalizeColor($params->get('line_color', '#1aa4e0'));
$backgroundType = $params->get('background_type', 'color');
$background = $params->get('background', 'custom');
$bgColor = $params->get('background_color', '#071923');
if (!preg_match('/^#[0-9a-fA-F]{6}$/', (string) $bgColor)) { $bgColor = '#071923'; }
$bgCss = $backgroundType === 'transparent' ? 'transparent' : ($background === 'dark' ? '#071923' : ($background === 'white' ? '#ffffff' : $bgColor));
$backgroundImage = '';
if ($backgroundType === 'image') {
    $imagePath = trim((string) $params->get('background_image', ''));
    // Strip Joomla 4/5/6 media field suffix (#joomlaImage://...?width=..&height=..).
    if ($imagePath !== '') {
        $cleanImage = HTMLHelper::cleanImageURL($imagePath);
        $imagePath = is_object($cleanImage) && isset($cleanImage->url) ? (string) $cleanImage->url : '';
    }
    // Normalize the Joomla Media field value to a local path under /images.
    $imagePath = str_replace('\\', '/', $imagePath);
    $imagePath = preg_replace('~[\r\n]~', '', $imagePath);
    $imagePath = ltrim($imagePath, '/');
    if ($imagePath !== '' && strpos($imagePath, 'images/') !== 0 && strpos($imagePath, 'http://') !== 0 && strpos($imagePath, 'https://') !== 0) {
        $imagePath = 'images/' . $imagePath;
    }
    // Only allow safe relative paths from Joomla's images directory.
    if (strpos($imagePath, 'images/') === 0
        && !preg_match('~["\\\'();]~', $imagePath)
        && !preg_match('~(^|/)\.\.?(/|$)~', $imagePath)) {
        $rootPath = rtrim(Uri::root(true), '/');
        $backgroundImage = $rootPath . '/' . $imagePath;
    }
}
$imageSize = in_array($params->get('background_image_size', 'cover'), ['cover', 'contain', 'auto'], true) ? $params->get('background_image_size', 'cover') : 'cover';
$imagePosition = in_array($params->get('background_image_position', 'center center'), ['center center', 'center top', 'center bottom', 'left center', 'right center'], true) ? $params->get('background_image_position', 'center center') : 'center center';
$interaction = $params->get('interaction', 'drag');
if (!in_array($interaction, ['drag', 'grab', 'both', 'none'], true)) {
    $interaction = 'drag';
}
$zIndex = $params->get('z_index', '0') === '-1' ? -1 : 0;
$clickPush = (int) $params->get('click_push', 0) === 1;
$reduceMotion = (int) $params->get('respect_motion', 1) === 1;
$customClass = preg_replace('/[^a-zA-Z0-9_ -]/', '', (string) $params->get('custom_class', ''));
// The particle engine is bundled locally; no external CDN is required.

$doc->getWebAssetManager()->registerAndUseStyle('mod_wmparticles.styles', 'media/mod_wmparticles/css/wm-particles.css');
$doc->getWebAssetManager()->registerAndUseScript('mod_wmparticles.script', 'media/mod_wmparticles/js/wm-particles.js', [], ['defer' => true]);
$config = [
    'id' => $id,
    'displayMode' => $params->get('display_mode', 'standard') === 'winter' ? 'winter' : 'standard',
    'count' => $count,
    'mobileCount' => $mobileCount,
    'size' => $particleSize,
    'speed' => $speed,
    'distance' => $distance,
    'lineOpacity' => $lineOpacity,
    'lineWidth' => $lineWidth,
    'particleColor' => $particleColor,
    'lineColor' => $lineColor,
    'interaction' => $interaction,
    'clickPush' => $clickPush,
    'reduceMotion' => $reduceMotion,
];
$doc->addScriptOptions('mod_wmparticles.' . $id, $config);
$style = '--wm-particles-height:' . $height . 'px;--wm-particles-bg:' . $bgCss . ';--wm-particles-z:' . $zIndex . ';';
if ($backgroundImage !== '') {
    // Apply the image to the module root itself, behind the canvas and content.
    $style .= "background-image:url('" . $backgroundImage . "');background-repeat:no-repeat;background-size:" . $imageSize . ";background-position:" . $imagePosition . ';';
}
?>
<div id="<?php echo htmlspecialchars($id, ENT_QUOTES, 'UTF-8'); ?>" class="wm-particles-module <?php echo htmlspecialchars(trim($moduleclass_sfx . ' ' . $customClass), ENT_QUOTES, 'UTF-8'); ?>" style="<?php echo htmlspecialchars($style, ENT_QUOTES, 'UTF-8'); ?>" data-wm-particles="<?php echo htmlspecialchars($id, ENT_QUOTES, 'UTF-8'); ?>" data-wm-config="<?php echo htmlspecialchars(json_encode($config, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE), ENT_QUOTES, 'UTF-8'); ?>">
  <div class="wm-particles-canvas" aria-hidden="true"></div>
  <div class="wm-particles-content">
    <?php if (trim($module->content ?? '') !== '') : ?>
      <?php echo $module->content; ?>
    <?php endif; ?>
  </div>
  <noscript><div class="wm-particles-noscript">Für den animierten Hintergrund muss JavaScript aktiviert sein.</div></noscript>
</div>
