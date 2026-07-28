<?php

/**
 * @file writers/stable-3_5_0.php
 *
 * Copyright (c) 2014-2023 Simon Fraser University
 * Copyright (c) 2003-2023 John Willinsky
 * Distributed under the GNU GPL v3. For full terms see the file LICENSE.
 *
 * @class Stable350Writer
 *
 * @brief Generates a XML file compatible with OJS 3.5.0 from an OCS paper
 */

require_once __DIR__ . '/stable-3_4_0.php';

class Stable350Writer extends Stable340Writer
{
    /**
     * Updates the given locale to match the one used by OJS 3.5
     */
    public static function getTargetLocale($locale)
    {
        $locale = parent::getTargetLocale($locale);
        $map = [
            'be@cyrillic' => 'be',
            'bs' => 'bs_Latn',
            'fr_FR' => 'fr',
            'ja_JP' => 'ja',
            'nb' => 'nb_NO',
            'pt_PT' => 'pt',
            'sr@cyrillic' => 'sr_Cyrl',
            'sr@latin' => 'sr_Latn',
            'uz@cyrillic' => 'uz',
            'uz@latin' => 'uz_Latn',
            'zh_CN' => 'zh_Hans'
        ];
        return isset($map[$locale]) ? $map[$locale] : $locale;
    }

    /**
     * Processes the author
     *
     * @param Author $author
     *
     * @return DOMElement
     */
    protected function processAuthor($author, $seq)
    {
        $authorNode = parent::processAuthor($author, $seq);

        /** @var DOMElement $affiliationNode */
        foreach ($authorNode->getElementsByTagName('affiliation') as $affiliationNode) {
            $locale = $affiliationNode->getAttribute('locale');
            $value = $affiliationNode->textContent;
            $affiliationNode->removeAttribute('locale');

            while ($affiliationNode->firstChild) {
                $affiliationNode->removeChild($affiliationNode->firstChild);
            }

            $nameNode = $this->createChildWithText($affiliationNode, 'name', $value, false);
            $nameNode->setAttribute('locale', $locale);
        }

        return $authorNode;
    }

    /**
     * Processes controlled vocabulary entries
     *
     * @param DOMElement $publicationNode
     * @param array $keywords
     * @param string $keywordsNodeName
     * @param string $keywordNodeName
     *
     * @return ?DOMElement
     */
    protected function processKeywords($publicationNode, $keywords, $keywordsNodeName, $keywordNodeName)
    {
        $keywordsNode = parent::processKeywords(
            $publicationNode,
            $keywords,
            $keywordsNodeName,
            $keywordNodeName
        );

        if (!$keywordsNode) {
            return null;
        }

        /** @var DOMElement $keywordNode */
        foreach ($keywordsNode->childNodes as $keywordNode) {
            $value = $keywordNode->textContent;
            $keywordNode->removeChild($keywordNode->firstChild);
            $this->createChildWithText($keywordNode, 'name', $value, false);
        }

        return $keywordsNode;
    }
}
