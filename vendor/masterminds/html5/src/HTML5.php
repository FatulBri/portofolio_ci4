<?php
/**
 * Stub class untuk Masterminds\HTML5
 * Fallback menggunakan DOMDocument standar PHP
 */

namespace Masterminds;

class HTML5
{
    private $options = [];

    public function __construct(array $options = [])
    {
        $this->options = $options;
    }

    public function loadHTML($html)
    {
        // Use standard DOMDocument as fallback
        $dom = new \DOMDocument('1.0', $this->options['encoding'] ?? 'UTF-8');
        
        // Suppress warnings for malformed HTML
        libxml_use_internal_errors(true);
        
        // Load HTML
        $dom->loadHTML('<?xml encoding="' . ($this->options['encoding'] ?? 'UTF-8') . '"?>' . $html, LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD);
        
        // Clear errors
        libxml_clear_errors();
        
        return $dom->documentElement;
    }

    public function saveHTML($dom)
    {
        if ($dom instanceof \DOMNode) {
            $doc = new \DOMDocument('1.0', 'UTF-8');
            $doc->appendChild($doc->importNode($dom, true));
            return $doc->saveHTML();
        }
        return '';
    }
}
