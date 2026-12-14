<?php
/** @package Joomla.Plugin */
\defined('_JEXEC') or die;

use Joomla\CMS\Plugin\CMSPlugin;
use Joomla\CMS\Factory;

final class PlgSystemWmparticlessection extends CMSPlugin
{
    protected $autoloadLanguage = true;

    public function onBeforeCompileHead(): void
    {
        $app = Factory::getApplication();
        if (!$app || !$app->isClient('site')) { return; }
        $wa = $app->getDocument()->getWebAssetManager();
        // The plugin ships its own copy of the full module engine. It therefore
        // remains functional even if the standalone module is uninstalled.
        $wa->registerAndUseStyle('plg_system_wmparticlessection.module.styles', 'media/plg_system_wmparticlessection/css/wm-particles-module.css');
        $wa->registerAndUseScript('plg_system_wmparticlessection.module.script', 'media/plg_system_wmparticlessection/js/wm-particles-module.js', [], ['defer' => true]);
    }

    public function onAfterRender(): void
    {
        $app = Factory::getApplication();
        if (!$app || !$app->isClient('site')) { return; }
        $body = $app->getBody();
        if (stripos($body, 'wml-particles') === false) { return; }

        $p = $this->params;
        $int = static function($key,$default,$min,$max) use ($p) { return max($min,min($max,(int)$p->get($key,$default))); };
        $float = static function($key,$default,$min,$max) use ($p) { return max($min,min($max,(float)$p->get($key,$default))); };
        $hex = static function($key,$default) use ($p) { $v=(string)$p->get($key,$default); return preg_match('/^#[0-9a-fA-F]{6}$/',$v)?$v:$default; };
        $cfg = [
            'displayMode'=> $p->get('display_mode','standard') === 'winter' ? 'winter' : 'standard',
            'count'=>$int('particle_count',65,10,180), 'mobileCount'=>$int('mobile_count',30,5,100),
            'size'=>$int('particle_size',4,1,10), 'speed'=>$float('speed',2,0,20), 'distance'=>$int('link_distance',140,40,300),
            'lineOpacity'=>$float('line_opacity',0.35,0,1), 'lineWidth'=>$float('line_width',1,0.25,10),
            'particleColor'=>$hex('particle_color','#1aa4e0'), 'lineColor'=>$hex('line_color','#1aa4e0'),
            'interaction'=>in_array($p->get('interaction','none'),['drag','grab','both','none'],true)?$p->get('interaction','none'):'none',
            'clickPush'=>(int)$p->get('click_push',0)===1, 'reduceMotion'=>(int)$p->get('respect_motion',1)===1,
        ];
        $json = htmlspecialchars(json_encode($cfg, JSON_UNESCAPED_SLASHES|JSON_HEX_APOS|JSON_HEX_QUOT|JSON_HEX_TAG|JSON_HEX_AMP), ENT_QUOTES, 'UTF-8');
        $bgType = $p->get('background_type','transparent');
        $bg = 'transparent';
        if ($bgType === 'color') {
            $choice=$p->get('background','custom');
            $bg=$choice==='dark'?'#071923':($choice==='white'?'#ffffff':$hex('background_color','#071923'));
        }
        // Only normal Joomla module wrappers are enhanced. The public class is
        // entered in the module's Advanced -> Module Class field; Astroid is not required.
        $moduleIndex = 0;
        $body=preg_replace_callback('~<([a-z][a-z0-9:-]*)\b([^>]*)>~i', function($m) use (&$moduleIndex,$p,$int,$float,$hex,$bg) {
            $tag=$m[0];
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
            $moduleJson=htmlspecialchars(json_encode($moduleCfg, JSON_UNESCAPED_SLASHES|JSON_HEX_APOS|JSON_HEX_QUOT|JSON_HEX_TAG|JSON_HEX_AMP), ENT_QUOTES, 'UTF-8');
            if (!in_array('wm-particles-module', $classes, true)) $classes[]='wm-particles-module';
            $newClass='class='.$classMatch[1].trim(implode(' ', array_unique($classes))).$classMatch[1];
            $tag=preg_replace('/\bclass\s*=\s*(["\'])(.*?)\1/i', $newClass, $tag, 1);

            // Merge into an existing style attribute instead of emitting a second
            // style attribute (which browsers may ignore). Set the chosen plugin
            // background explicitly so it is visible behind the existing content.
            $declarations='--wm-particles-height:320px;--wm-particles-bg:'.$bg.';--wm-particles-z:0;background:'.$bg.';';
            if (preg_match('/\bstyle\s*=\s*(["\'])(.*?)\1/i', $tag, $styleMatch)) {
                $merged=rtrim(trim($styleMatch[2]), ';').';'.$declarations;
                $newStyle='style='.$styleMatch[1].$merged.$styleMatch[1];
                $tag=preg_replace('/\bstyle\s*=\s*(["\'])(.*?)\1/i', $newStyle, $tag, 1);
            } else {
                $tag=preg_replace('/>$/', ' style="'.$declarations.'">', $tag);
            }
            $tag=preg_replace('/>$/', ' data-wm-particles="wml-particles-plugin-'.$moduleIndex.'" data-wm-config="'.$moduleJson.'">', $tag);
            return $tag.'<div class="wm-particles-canvas" aria-hidden="true"></div>';
        }, $body);
        $app->setBody($body);
    }
}
