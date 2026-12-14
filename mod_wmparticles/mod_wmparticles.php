<?php
/**
 * @package     Joomla.Site
 * @subpackage  mod_wmparticles
 * @copyright   Copyright (C) WM-Loose – Webdesign & Medien. All rights reserved.
 * @license     GNU General Public License version 2 or later; see LICENSE.txt
 */
defined('_JEXEC') or die;

use Joomla\CMS\Helper\ModuleHelper;
use Joomla\CMS\HTML\HTMLHelper;

// Escaped once in the layout on output.
$moduleclass_sfx = (string) $params->get('moduleclass_sfx', '');
require ModuleHelper::getLayoutPath('mod_wmparticles', $params->get('layout', 'default'));
