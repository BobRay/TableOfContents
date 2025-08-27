<?php
/**
 * TableOfContents class file for TableOfContents extra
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


class TableOfContents {
    public modX $modx;
    public array $props;
    public string $prefix;
    public string $token;
    public string $content;

    function __construct(&$modx, &$config = array()) {
        $this->modx =& $modx;
        $this->props =& $config;
    }

    public function init($content) {
        $this->prefix = $this->modx->getVersionData()['version'] >= 3;
        $this->token = $this->modx->getOption('toc_token', null);
        $this->content = $content;
    }

    public function getHeadings(string $text): array {
        $pattern = '/<[hH](\d)>([^<]+)<\/[hH]\d>/m';
        preg_match_all($pattern, $text, $matches);
        return $matches;
    }
    public function createArrays(string $content): array {
        $matches = $this->getHeadings($content);

        return $matches;
    }

    /* Create URL-friendly anchor by replacing any non-pattern
       characters with hyphen; add result to $matches[3] */
    public function slugify ($matches): array {
        $i = 0;
        foreach ($matches[2] as $match) {
            $pattern = '/[^a-zA-Z0-9]/um';
            $replace = '-';
            $newAnchor = preg_replace($pattern, $replace, $match);
            $matches[3][$i] = $newAnchor;
            $i++;
        }

        return $matches;
    }

    public function strReplaceAssoc(array $replace, $subject) {
        return str_replace(array_keys($replace), array_values($replace), $subject);
    }

    /* Create Table of Contents with forward links to headings */
    public function createToc($modx, $matches): string {
        $i = 0;
        $toc = array();

        $chunk = $this->getChunk('TocRowTpl');
        if (!empty($chunk)) {
            $lineTpl = $chunk->getContent();
        } else {
            return ('Failed to get chunk TocRowTpl');
        }

        foreach ($matches[2] as $match) {
            $replacements = array(
                '[[+href]]' => $matches[3][$i],
                '[[+depth]]' => $matches[1][$i],
                '[[+link]]' => $matches[0][$i],
                '[[+heading]]' => $matches[2][$i],
            );


            $line = $this->strReplaceAssoc($replacements, $lineTpl);

            $toc[] = $line;

            $i++;
        }
        return implode("\n", $toc);
    }

    public function placeAnchors($matches, $text): string {
        $i = 0;
        foreach ($matches[0] as $match) {
            $depth = $matches[1][$i];
            $search = '<h' . $depth . '>';
            $replace = '<h' . $depth . ' id="' . $matches[3][$i] . '">';
            $newMatch = str_replace($search, $replace, $match);
            $text = str_replace($match, $newMatch, $text);
            $i++;
        }

        return $text;
    }

    public function getChunk($name) : object | null {
        $chunk = null;

        /* Try custom chunk first */
        $chunkName = 'My' . $name;
        $chunk = $this->modx->getObject($this->prefix . 'modChunk', array('name' => 'My' . $name));

        /* Try standard name */
        $chunkName = $name;
        if (empty ($chunk)) {
            $chunk = $this->modx->getObject($this->prefix . 'modChunk', array('name' => $name));
        }

        return $chunk;
    }

    public function process(): string {
        $token = $this->modx->getOption('toc_token', null);
        $matches = $this->getHeadings($this->content);
        /* At this point
            $matches[0] contains all the headings
            $matches[1] contains the numeric level of each heading
            $matches[2] contains the  headings without their <h#> tags
            $matches[3] will be created by slugifying $matches[2]
        */
        $matches = $this->slugify($matches);
        /* $matches[3] now contains the slugified anchors */

        /* Get outer Tpl */
        $tocOuter = $this->getChunk( 'TocOuterTpl');
        if (! empty ($tocOuter)) {
            $tocOuter = $tocOuter->getContent();
            $toc = $this->createToc($this->modx, $matches);

            $fullToc = str_replace('[[+toc]]', $toc, $tocOuter);
        } else {
            $fullToc = 'Could not find Outer Tpl chunk';
        }

        $name = 'MyTocInjectCSS';
        $snippet = $this->modx->getObject($this->prefix . 'modSnippet', array ('name' => $name));

        if (!$snippet) {
            $name = 'TocInjectCSS';
            $snippet = $this->modx->getObject($this->prefix . 'modSnippet', array('name' => $name));
        }

        $tag = $snippet? "[[!{$name}]]" : '';


        $fullToc = $tag . "\n" . $fullToc;
        /* replace token with Completed Table of Contents */
        $this->content = str_replace($token, $fullToc, $this->content);

        /* Now modify headings to include anchor tags */
        $this->content = $this->placeAnchors($matches, $this->content);
        return $this->content;
    }
}
