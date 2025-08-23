<?php
/**
 * TableOfContents plugin for TableOfContents extra
 *
 * Copyright 2025 Bob Ray <https://bobsguides.com>
 * Created on 08-22-2025
 *
 * TableOfContents is free software; you can redistribute it and/or modify it under the
 * terms of the GNU General Public License as published by the Free Software
 * Foundation; either version 2 of the License, or (at your option) any later
 * version.
 *
 * TableOfContents is distributed in the hope that it will be useful, but WITHOUT ANY
 * WARRANTY; without even the implied warranty of MERCHANTABILITY or FITNESS FOR
 * A PARTICULAR PURPOSE. See the GNU General Public License for more details.
 *
 * You should have received a copy of the GNU General Public License along with
 * TableOfContents; if not, write to the Free Software Foundation, Inc., 59 Temple
 * Place, Suite 330, Boston, MA 02111-1307 USA

 *
 * @package tableofcontents
 */

/**
 * Description
 * -----------
 * Add Table of Contents to Resource on save
 *
 * Variables
 * ---------
 * @var $modx modX
 * @var $scriptProperties array
 *
 * @package tableofcontents
 **/

/* Code goes here */

$token = $modx->getOption('toc_token', null);
/** @var modResource $resource */

$content = $resource->getContent();

/*  Abort if no toc token */
if (strpos($content, $token) === false) {
    return '';
}

require 'C:\xampp\htdocs\addons\assets\mycomponents\tableofcontents\core\components\tableofcontents\model\tableofcontents\tableofcontents.class.php';

$toc = new TableOfContents($modx, $scriptProperties);
$toc->init($content);
$newContent = $toc->process();
$resource->setContent($newContent);
$resource->save();
return;
