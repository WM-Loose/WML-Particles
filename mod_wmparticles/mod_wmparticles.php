<?php
/**
 * @package     Joomla.Site
 * @subpackage  mod_wmparticles
 * @copyright   Copyright (C) OpenAI. All rights reserved.
 * @license     GNU General Public License version 2 or later; see LICENSE.txt
 */
defined('_JEXEC') or die;

use Joomla\CMS\Helper\ModuleHelper;
use Joomla\CMS\HTML\HTMLHelper;

$moduleclass_sfx = htmlspecialchars($params->get('moduleclass_sfx', ''), ENT_QUOTES, 'UTF-8');
require ModuleHelper::getLayoutPath('mod_wmparticles', $params->get('layout', 'default'));
