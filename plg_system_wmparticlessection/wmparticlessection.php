<?php
/** @package Joomla.Plugin */
\defined('_JEXEC') or die;

use Joomla\CMS\Factory;
use Joomla\CMS\Plugin\CMSPlugin;
use Joomla\CMS\Uri\Uri;

final class PlgSystemWmparticlessection extends CMSPlugin
{
    protected $autoloadLanguage = true;

    public function onAfterRender(): void
    {
        $app = Factory::getApplication();
        if (!$app || !$app->isClient('site')) { return; }

        // Only touch HTML documents; JSON, raw, feed or com_ajax responses stay untouched.
        $doc = $app->getDocument();
        if (!$doc || $doc->getType() !== 'html') { return; }

        $body = $app->getBody();
        if (!is_string($body) || stripos($body, 'wml-particles') === false) { return; }

        $p = $this->params;
        $int = static function($key,$default,$min,$max) use ($p) { return max($min,min($max,(int)$p->get($key,$default))); };
        $float = static function($key,$default,$min,$max) use ($p) { return max($min,min($max,(float)$p->get($key,$default))); };
        $hex = static function($key,$default) use ($p) { $v=(string)$p->get($key,$default); return preg_match('/^#[0-9a-fA-F]{6}$/',$v)?$v:$default; };
        $bgType = $p->get('background_type','transparent');
        $bg = 'transparent';
        if ($bgType === 'color') {
            $choice=$p->get('background','custom');
            $bg=$choice==='dark'?'#071923':($choice==='white'?'#ffffff':$hex('background_color','#071923'));
        }
        // Only normal Joomla module wrappers are enhanced. The public class is
        // entered in the module's Advanced -> Module Class field; Astroid is not required.
        // Contents of <script>, <style> and <textarea> elements are skipped unchanged.
        $moduleIndex = 0;
        $result=preg_replace_callback('~<!--.*?-->|<(script|style|textarea|title)\b[^>]*>.*?</\1\s*>|<([a-z][a-z0-9:-]*)\b([^>]*)>~is', function($m) use (&$moduleIndex,$p,$int,$float,$hex,$bg) {
            $tag = $m[0];
            // Keep comments and raw-text elements unchanged; their contents are not markup.
            if (strpos($tag, '<!--') === 0 || (isset($m[1]) && $m[1] !== '')) return $tag;
            if (!preg_match('/\bclass\s*=\s*(["\'])(.*?)\1/i', $tag, $classMatch)) return $tag;
            $classes=preg_split('/\s+/', trim($classMatch[2]), -1, PREG_SPLIT_NO_EMPTY);
            if (!in_array('wml-particles', $classes, true)) return $tag;
            // Require a Joomla module chrome wrapper; do not attach to Astroid sections.
            if (!in_array('moduletable', $classes, true) && !in_array('module', $classes, true)) return $tag;
            if (preg_match('/\bdata-wm-particles\s*=/i', $tag)) return $tag;

            $moduleIndex++;
            $moduleCfg = [
                'displayMode'=> $p->get('display_mode','standard') === 'winter' ? 'winter' : 'standard',
                'id'=>'wml-particles-plugin-'.$moduleIndex,
                'count'=>$int('particle_count',65,10,180), 'mobileCount'=>$int('mobile_count',30,5,100),
                'size'=>$int('particle_size',4,1,10), 'speed'=>$float('speed',2,0,20), 'distance'=>$int('link_distance',140,40,300),
                'lineOpacity'=>$float('line_opacity',0.35,0,1), 'lineWidth'=>$float('line_width',1,0.25,10),
                'particleColor'=>$hex('particle_color','#1aa4e0'), 'lineColor'=>$hex('line_color','#1aa4e0'),
                'interaction'=>in_array($p->get('interaction','none'),['drag','grab','both','none'],true)?$p->get('interaction','none'):'none',
                'clickPush'=>(int)$p->get('click_push',0)===1, 'reduceMotion'=>(int)$p->get('respect_motion',1)===1,
            ];
            $json = json_encode($moduleCfg, JSON_UNESCAPED_SLASHES | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_TAG | JSON_HEX_AMP);
            if ($json === false) {
                $moduleIndex--;
                return $tag;
            }
            $moduleJson = htmlspecialchars($json, ENT_QUOTES, 'UTF-8');
            if (!in_array('wm-particles-module', $classes, true)) $classes[]='wm-particles-module';
            $newClass='class='.$classMatch[1].trim(implode(' ', array_unique($classes))).$classMatch[1];
            $tag=preg_replace('/\bclass\s*=\s*(["\'])(.*?)\1/i', $newClass, $tag, 1);

            // Merge into an existing style attribute instead of emitting a second
            // style attribute (which browsers may ignore). Set the chosen plugin
            // background explicitly so it is visible behind the existing content.
            $declarations='--wm-particles-height:320px;--wm-particles-bg:'.$bg.';--wm-particles-z:0;background:'.$bg.';';
            if (preg_match('/\bstyle\s*=\s*(["\'])(.*?)\1/i', $tag, $styleMatch)) {
                $existingStyle = htmlspecialchars_decode($styleMatch[2], ENT_QUOTES);
                $merged = rtrim(trim($existingStyle), ';') . ';' . $declarations;
                $newStyle='style='.$styleMatch[1].htmlspecialchars($merged, ENT_QUOTES, 'UTF-8').$styleMatch[1];
                $tag=preg_replace('/\bstyle\s*=\s*(["\'])(.*?)\1/i', $newStyle, $tag, 1);
            } else {
                $tag=preg_replace('/>$/', ' style="'.htmlspecialchars($declarations, ENT_QUOTES, 'UTF-8').'">', $tag);
            }
            $tag=preg_replace('/>$/', ' data-wm-particles="wml-particles-plugin-'.$moduleIndex.'" data-wm-config="'.$moduleJson.'">', $tag);
            return $tag.'<div class="wm-particles-canvas" aria-hidden="true"></div>';
        }, $body);

        // On a PCRE error (e.g. backtrack limit on very large pages) keep the
        // original output instead of sending an empty page.
        if ($result === null || $moduleIndex === 0) { return; }

        // Load the plugin's own engine and stylesheet only on pages that
        // actually contain an enhanced module.
        if ($moduleIndex > 0) {
            $base = rtrim(Uri::root(true), '/') . '/media/plg_system_wmparticlessection/';
            $ver = method_exists($doc, 'getMediaVersion') ? (string) $doc->getMediaVersion() : '';
            $q = $ver !== '' ? '?' . rawurlencode($ver) : '';
            $assets = '<link rel="stylesheet" href="' . htmlspecialchars($base . 'css/wm-particles-module.css' . $q, ENT_QUOTES, 'UTF-8') . '">'
                . '<script src="' . htmlspecialchars($base . 'js/wm-particles-module.js' . $q, ENT_QUOTES, 'UTF-8') . '" defer></script>';
            $pos = stripos($result, '</head>');
            if ($pos !== false) {
                $result = substr_replace($result, $assets . "\n", $pos, 0);
            } else {
                $pos = strripos($result, '</body>');
                $result = $pos !== false ? substr_replace($result, $assets . "\n", $pos, 0) : $result . $assets;
            }
        }

        $app->setBody($result);
    }
}
