<?php

namespace App\Helpers;

class ContentParser
{
    /**
     * Parse markdown content into structured sections
     */
    public static function parseContent(string $content): array
    {
        if (empty(trim($content))) {
            return [];
        }
        
        $lines = explode("\n", $content);
        $sections = [];
        $currentSection = null;
        $currentSubsection = null;
        $currentContent = [];
        $hasSections = false;
        
        foreach ($lines as $line) {
            $originalLine = $line;
            $trimmed = trim($line);
            
            // Check for main heading (##)
            if (preg_match('/^##\s+(.+)$/', $trimmed, $matches)) {
                $hasSections = true;
                
                // Save previous section if exists
                if ($currentSection !== null) {
                    if ($currentSubsection !== null) {
                        $currentSubsection['content'] = trim(implode("\n", $currentContent));
                        $currentSection['subsections'][] = $currentSubsection;
                        $currentSubsection = null;
                    } else {
                        $currentSection['content'] = trim(implode("\n", $currentContent));
                    }
                    if (!empty($currentSection['content']) || !empty($currentSection['subsections'])) {
                        $sections[] = $currentSection;
                    }
                }
                
                // Start new section
                $currentSection = [
                    'title' => trim($matches[1]),
                    'level' => 2,
                    'subsections' => [],
                    'content' => '',
                ];
                $currentContent = [];
            }
            // Check for subheading (###)
            elseif (preg_match('/^###\s+(.+)$/', $trimmed, $matches)) {
                $hasSections = true;
                
                // If no current section, create one
                if ($currentSection === null) {
                    $currentSection = [
                        'title' => 'Introduction',
                        'level' => 2,
                        'subsections' => [],
                        'content' => '',
                    ];
                }
                
                // Save previous subsection if exists
                if ($currentSubsection !== null) {
                    $currentSubsection['content'] = trim(implode("\n", $currentContent));
                    $currentSection['subsections'][] = $currentSubsection;
                } else {
                    // Save content to section if no subsection
                    if (!empty($currentContent)) {
                        $currentSection['content'] = trim(implode("\n", $currentContent));
                    }
                }
                
                // Start new subsection
                $currentSubsection = [
                    'title' => trim($matches[1]),
                    'level' => 3,
                    'content' => '',
                ];
                $currentContent = [];
            }
            // Check for sub-subheading (####)
            elseif (preg_match('/^####\s+(.+)$/', $trimmed, $matches)) {
                $hasSections = true;
                
                // If no current section, create one
                if ($currentSection === null) {
                    $currentSection = [
                        'title' => 'Introduction',
                        'level' => 2,
                        'subsections' => [],
                        'content' => '',
                    ];
                }
                
                // Save current subsection if exists
                if ($currentSubsection !== null) {
                    $currentSubsection['content'] = trim(implode("\n", $currentContent));
                    $currentSection['subsections'][] = $currentSubsection;
                } else {
                    // Save content to section if no subsection
                    if (!empty($currentContent)) {
                        $currentSection['content'] = trim(implode("\n", $currentContent));
                    }
                }
                
                // Start new sub-subsection
                $currentSubsection = [
                    'title' => trim($matches[1]),
                    'level' => 4,
                    'content' => '',
                ];
                $currentContent = [];
            }
            // Regular content line
            else {
                $currentContent[] = $originalLine;
            }
        }
        
        // Save last section
        if ($currentSection !== null) {
            if ($currentSubsection !== null) {
                $currentSubsection['content'] = trim(implode("\n", $currentContent));
                $currentSection['subsections'][] = $currentSubsection;
            } else {
                $currentSection['content'] = trim(implode("\n", $currentContent));
            }
            if (!empty($currentSection['content']) || !empty($currentSection['subsections'])) {
                $sections[] = $currentSection;
            }
        }
        
        // If no sections found, try to break by paragraphs or create one section
        if (empty($sections) || !$hasSections) {
            // Try to create sections from content
            $paragraphs = preg_split('/\n\s*\n/', $content);
            $introContent = [];
            $otherSections = [];
            
            foreach ($paragraphs as $para) {
                $para = trim($para);
                if (empty($para)) continue;
                
                if (preg_match('/^#\s+(.+)$/m', $para, $matches)) {
                    // This looks like a main title
                    $otherSections[] = [
                        'title' => trim($matches[1]),
                        'level' => 1,
                        'subsections' => [],
                        'content' => preg_replace('/^#\s+.+\n?/m', '', $para),
                    ];
                } else {
                    $introContent[] = $para;
                }
            }
            
            if (!empty($introContent)) {
                array_unshift($otherSections, [
                    'title' => 'Introduction',
                    'level' => 2,
                    'subsections' => [],
                    'content' => implode("\n\n", $introContent),
                ]);
            }
            
            if (!empty($otherSections)) {
                $sections = $otherSections;
            } else {
                // Last resort: single section
                $sections[] = [
                    'title' => 'Content',
                    'level' => 2,
                    'subsections' => [],
                    'content' => $content,
                ];
            }
        }
        
        return $sections;
    }
    
    /**
     * Format markdown text to HTML
     */
    public static function formatMarkdown(string $text): string
    {
        if (empty(trim($text))) {
            return '';
        }
        
        // Convert bold **text**
        $text = preg_replace('/\*\*(.+?)\*\*/', '<strong>$1</strong>', $text);
        
        // Convert italic *text* (but not if it's part of **text**)
        $text = preg_replace('/(?<!\*)\*([^*]+?)\*(?!\*)/', '<em>$1</em>', $text);
        
        // Convert bullet points and numbered lists
        $lines = explode("\n", $text);
        $formatted = [];
        $inList = false;
        $listType = null;
        
        foreach ($lines as $line) {
            $trimmed = trim($line);
            
            if (empty($trimmed)) {
                if ($inList) {
                    $formatted[] = $listType === 'ul' ? '</ul>' : '</ol>';
                    $inList = false;
                    $listType = null;
                }
                continue;
            }
            
            if (preg_match('/^-\s+(.+)$/', $trimmed, $matches)) {
                if (!$inList || $listType !== 'ul') {
                    if ($inList) {
                        $formatted[] = $listType === 'ul' ? '</ul>' : '</ol>';
                    }
                    $formatted[] = '<ul class="tt-content-list">';
                    $inList = true;
                    $listType = 'ul';
                }
                $formatted[] = '<li>' . self::formatInlineMarkdown(trim($matches[1])) . '</li>';
            } elseif (preg_match('/^\d+\.\s+(.+)$/', $trimmed, $matches)) {
                if (!$inList || $listType !== 'ol') {
                    if ($inList) {
                        $formatted[] = $listType === 'ul' ? '</ul>' : '</ol>';
                    }
                    $formatted[] = '<ol class="tt-content-list">';
                    $inList = true;
                    $listType = 'ol';
                }
                $formatted[] = '<li>' . self::formatInlineMarkdown(trim($matches[1])) . '</li>';
            } else {
                if ($inList) {
                    $formatted[] = $listType === 'ul' ? '</ul>' : '</ol>';
                    $inList = false;
                    $listType = null;
                }
                $formatted[] = '<p>' . self::formatInlineMarkdown($trimmed) . '</p>';
            }
        }
        
        if ($inList) {
            $formatted[] = $listType === 'ul' ? '</ul>' : '</ol>';
        }
        
        return implode("\n", $formatted);
    }
    
    /**
     * Format inline markdown (bold, italic, etc.)
     */
    private static function formatInlineMarkdown(string $text): string
    {
        // Convert bold **text**
        $text = preg_replace('/\*\*(.+?)\*\*/', '<strong>$1</strong>', $text);
        
        // Convert italic *text* (but not if it's part of **text**)
        $text = preg_replace('/(?<!\*)\*([^*]+?)\*(?!\*)/', '<em>$1</em>', $text);
        
        return $text;
    }
    
    /**
     * Extract key points from content
     */
    public static function extractKeyPoints(string $content): array
    {
        $keyPoints = [];
        $lines = explode("\n", $content);
        
        foreach ($lines as $line) {
            if (preg_match('/^-\s+(.+)$/', $line, $matches)) {
                $keyPoints[] = trim($matches[1]);
            }
        }
        
        return $keyPoints;
    }
}
