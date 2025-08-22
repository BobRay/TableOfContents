<?php
/**
 * systemSettings transport file for TableOfContents extra
 *
 * Copyright 2014-2025 Bob Ray <https://bobsguides.com>
 * Created on 08-22-2025
 *
 * @package tableofcontents
 * @subpackage build
 */

if (! function_exists('stripPhpTags')) {
    function stripPhpTags($filename) {
        $o = file_get_contents($filename);
        $o = str_replace('<' . '?' . 'php', '', $o);
        $o = str_replace('?>', '', $o);
        $o = trim($o);
        return $o;
    }
}
/* @var $modx modX */
/* @var $sources array */
/* @var xPDOObject[] $systemSettings */


$systemSettings = array();

$systemSettings[1] = $modx->newObject('modSystemSetting');
$systemSettings[1]->fromArray(array (
  'key' => 'toc_token',
  'value' => '<!--[TOC]-->',
  'xtype' => 'textfield',
  'namespace' => 'tableofcontents',
  'area' => '',
  'name' => 'setting_toc_token',
  'description' => 'setting_toc_token_desc',
), '', true, true);
return $systemSettings;
