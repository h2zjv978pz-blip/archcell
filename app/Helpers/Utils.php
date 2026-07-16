<?php

namespace App\Helpers;

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Str;

class Utils
{
    public static function extractMapEmbedLink($link)
    {
        $p = 'https://www.google.com/maps';
        $p_start = strpos($link, $p);
        $str = null;

        if ($p_start !== false) {
            $str = substr($link, $p_start);
        }

        $p_end = strpos($str, '"');

        if ($p_end !== false) {
            $str = substr($str, 0, $p_end);
        }

        return $str;
    }

    public static function getWordCount($text)
    {
        $text = self::getPlainText($text);

        return str_word_count($text);
    }

    public static function getReadingTime($text)
    {
        return ceil(self::getWordCount($text) / 150);
    }

    public static function getPlainText($text)
    {
        return strip_tags($text);
    }

    public static function getUserLevel($role)
    {

    }

    public static function getBookUrl($book)
    {
        if ($book->prop('book_url')) {
            return $book->prop('book_url');
        }
        elseif ($book->prop('book_pdf')) {
            return asset('storage/doc/' . $book->prop('book_pdf'));
        }

        return '';
    }

    public static function getBookReaderUrl($book)
    {
        $book_url = self::getBookUrl($book);

        if (Str::contains($book_url, '.pdf')) {
            return self::getGDriveReadUrl($book_url);
        }

        return $book_url;
    }

    public static function getGDriveReadUrl($pdf_url): string
    {
        return "https://docs.google.com/viewerng/viewer?url={$pdf_url}";
    }

    public static function getContentLang()
    {
        if (!Route::is('backend*') && (request()->has('lang') || session()->has('content_lang'))) {
            return request('lang', null) ?? session()->get('content_lang');
        }

        return 'en';
    }

    public static function lingual($values)
    {
        $content_lang = self::getContentLang();

        return $content_lang == 'bn' ? ($values[1] ?? $values[0] ?? '') : $values[0];
    }

    public static function langSwitchUrl($lang)
    {
        return request()->fullUrlWithQuery(['lang' => $lang]);
    }

    public static function isYouTubeVideo($video)
    {
        return !Str::endsWith($video, '.mp4');
    }

    public static function getNavItems()
    {
        return [
            'home'          => ['label' => ['HOME', 'হোম'], 'href' => route('home')],
            'projects'      => ['label' => ['PROJECTS', 'প্রজেক্ট'], 'href' => route('home') . '#projects'],
            'video'         => ['label' => ['VIDEO', 'ভিডিও'], 'href' => route('video')],
            'about'         => ['label' => ['ABOUT', 'আমাদের সম্পর্কে'], 'href' => route('about-us')],
            'services'      => ['label' => ['SERVICES', 'সেবা'], 'href' => route('home') . '#services'],
            'publications'  => ['label' => ['PUBLICATIONS', 'প্রকাশনা'], 'href' => route('blogs.index')],
            'team'          => ['label' => ['TEAM', 'টিম'], 'href' => route('team-members.index')],
            'gallery'       => ['label' => ['GALLERY', 'গ্যালারি'], 'href' => route('gallery')],
            'seismic'       => ['label' => ['SEISMIC INTELLIGENCE', 'সিসমিক ইন্টেলিজেন্স'], 'href' => route('seismic-dashboard')],
            'contact'       => ['label' => ['CONTACT', 'যোগাযোগ'], 'href' => route('contact')],
        ];
    }

    public static function getOrderedNavItems($navOrder)
    {
        $navItems = self::getNavItems();
        $navOrder = !empty($navOrder) ? $navOrder : array_keys($navItems);
        $navOrder = array_unique(array_merge($navOrder, array_keys($navItems)));

        return collect($navOrder)
            ->filter(fn ($key) => isset($navItems[$key]))
            ->mapWithKeys(fn ($key) => [$key => $navItems[$key]]);
    }

    public static function hexToRgb($hex)
    {
        $hex = ltrim($hex, '#');

        if (strlen($hex) === 3) {
            $hex = $hex[0] . $hex[0] . $hex[1] . $hex[1] . $hex[2] . $hex[2];
        }

        return implode(', ', [
            hexdec(substr($hex, 0, 2)),
            hexdec(substr($hex, 2, 2)),
            hexdec(substr($hex, 4, 2)),
        ]);
    }

    public static function extractYouTubeId($url)
    {
        $pattern =
            '%^# Match any YouTube URL
            (?:https?://)?
            (?:www\.)?
            (?: 
                youtu\.be/
                | youtube\.com
                (?:
                    /embed/
                    | /v/
                    | .*v=
                )
            )
            ([\w-]{11}) %x';

        if (preg_match($pattern, $url, $matches)) {
            return $matches[1];
        }

        return null;
    }

    /**
     * Break up long rich-text content by weaving in one gallery image after
     * every $paragraphInterval paragraphs, so mobile readers aren't faced
     * with a wall of text. Deliberately places a single image per break
     * (never a cluster/grid) so the body reads as an elegant editorial
     * article rather than a scattered photo dump. Every image is wrapped in
     * a link so it opens in the site's lightbox (magnific-popup via the
     * .pop-up-gallery container) rather than just sitting there inert. Any
     * images left over once the paragraphs run out are appended as a
     * closing gallery grid after the last paragraph, so a project with a
     * large gallery still shows every photo — just grouped neatly at the
     * end instead of scattered through the text.
     */
    public static function interleaveImagesIntoHtml($html, $imageUrls, $altText = '', $paragraphInterval = 3)
    {
        $html = trim((string) $html);
        $imageUrls = array_values(array_filter($imageUrls ?: []));

        if ($html === '' || empty($imageUrls)) {
            return $html;
        }

        $parts = preg_split('/(<\/p>)/i', $html, -1, PREG_SPLIT_DELIM_CAPTURE | PREG_SPLIT_NO_EMPTY);

        $output = '';
        $paragraphCount = 0;
        $imageIndex = 0;

        foreach ($parts as $part) {
            $output .= $part;

            if (strcasecmp($part, '</p>') === 0) {
                $paragraphCount++;

                if ($paragraphCount % $paragraphInterval === 0 && $imageIndex < count($imageUrls)) {
                    $url = $imageUrls[$imageIndex];
                    $alt = trim($altText . ($altText !== '' ? ' — image ' . ($imageIndex + 1) : ''));
                    $output .= '<a href="' . e($url) . '" class="pop-img-link"><img src="' . e($url) . '" alt="' . e($alt) . '" loading="lazy" class="project-description-inline-img"></a>';
                    $imageIndex++;
                }
            }
        }

        $remainingImages = array_slice($imageUrls, $imageIndex);

        if (!empty($remainingImages)) {
            $output .= '<div class="project-description-closing-gallery">';

            foreach ($remainingImages as $i => $url) {
                $alt = trim($altText . ($altText !== '' ? ' — image ' . ($imageIndex + $i + 1) : ''));
                $output .= '<a href="' . e($url) . '" class="pop-img-link"><img src="' . e($url) . '" alt="' . e($alt) . '" loading="lazy"></a>';
            }

            $output .= '</div>';
        }

        return $output;
    }
}
