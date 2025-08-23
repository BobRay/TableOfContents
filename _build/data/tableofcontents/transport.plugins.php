<?php
/**
 * plugins transport file for TableOfContents extra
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
/* @var xPDOObject[] $plugins */


$plugins = array();

$plugins[1] = $modx->newObject('modPlugin');
$plugins[1]->fromArray(array (
  'id' => 1,
  'property_preprocess' => false,
  'name' => 'TableOfContents',
  'description' => 'Add Table of Contents to Resource on save',
  'properties' =>
  array (
  ),
  'disabled' => false,
), '', true, true);
$plugins[1]->setContent(file_get_contents($sources['source_core'] . '/elements/plugins/tableofcontents.plugin.php'));

return $plugins;
