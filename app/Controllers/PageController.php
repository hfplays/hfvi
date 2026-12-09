<?php

namespace App\Controllers;

use App\Models\LauncherModel;
use App\Models\LauncherTutorialModel;
use Config\Services;

class PageController extends BaseController
{
    public function about(): string
    {
        return view('pages/about', [
            'pageTitle'       => 'About HF VI — Launcher Project Catalog',
            'pageDescription' => 'Learn about HF VI, an independent catalog for launcher project information and documentation.',
            'activeNav'       => 'about',
        ]);
    }

    public function privacyPolicy(): string
    {
        return view('pages/privacy_policy', [
            'pageTitle'       => 'Privacy Policy — HF VI',
            'pageDescription' => 'How HF VI handles browser preferences, comments, contact messages, and third-party content.',
            'activeNav'       => 'privacy',
        ]);
    }

    public function sitemap()
    {
        $siteUrl       = Services::hfviConfig()->siteUrl;
        $launcherModel = new LauncherModel();
        $tutorialModel = new LauncherTutorialModel();

        $launchers = $launcherModel->select('slug, updated_at')->where('published', 1)->findAll();
        $tutorials = $tutorialModel->getSitemapRows();

        $xml  = "<?xml version=\"1.0\" encoding=\"UTF-8\"?>\n";
        $xml .= "<urlset xmlns=\"http://www.sitemaps.org/schemas/sitemap/0.9\">\n";

        $staticPages = [
            ['loc' => '/', 'priority' => '1.0', 'changefreq' => 'daily'],
            ['loc' => '/launchers', 'priority' => '0.9', 'changefreq' => 'daily'],
            ['loc' => '/about', 'priority' => '0.6', 'changefreq' => 'monthly'],
            ['loc' => '/contact', 'priority' => '0.6', 'changefreq' => 'monthly'],
            ['loc' => '/privacy-policy', 'priority' => '0.4', 'changefreq' => 'yearly'],
        ];

        foreach ($staticPages as $page) {
            $loc  = htmlspecialchars($siteUrl . $page['loc'], ENT_XML1, 'UTF-8');
            $xml .= "  <url>\n    <loc>{$loc}</loc>\n    <changefreq>{$page['changefreq']}</changefreq>\n    <priority>{$page['priority']}</priority>\n  </url>\n";
        }

        foreach ($launchers as $launcher) {
            $date = ! empty($launcher['updated_at']) ? explode(' ', (string) $launcher['updated_at'])[0] : '';
            $loc  = htmlspecialchars($siteUrl . '/launchers/' . rawurlencode((string) $launcher['slug']), ENT_XML1, 'UTF-8');
            $mod  = $date !== '' ? "<lastmod>{$date}</lastmod>\n    " : '';
            $xml .= "  <url>\n    <loc>{$loc}</loc>\n    {$mod}<changefreq>weekly</changefreq>\n    <priority>0.8</priority>\n  </url>\n";
        }

        foreach ($tutorials as $tutorial) {
            $date = ! empty($tutorial['updated_at']) ? explode(' ', (string) $tutorial['updated_at'])[0] : '';
            $loc  = htmlspecialchars(
                $siteUrl . '/launchers/' . rawurlencode((string) $tutorial['launcher_slug'])
                . '/releases/' . (int) $tutorial['release_id']
                . '/tutorials/' . rawurlencode((string) $tutorial['tutorial_slug']),
                ENT_XML1,
                'UTF-8'
            );
            $mod  = $date !== '' ? "<lastmod>{$date}</lastmod>\n    " : '';
            $xml .= "  <url>\n    <loc>{$loc}</loc>\n    {$mod}<changefreq>monthly</changefreq>\n    <priority>0.7</priority>\n  </url>\n";
        }

        $xml .= '</urlset>';

        return $this->response
            ->setHeader('Content-Type', 'application/xml; charset=UTF-8')
            ->setBody($xml);
    }

    public function robots()
    {
        $siteUrl = Services::hfviConfig()->siteUrl;
        $robots  = "User-agent: *\nAllow: /\nDisallow: /admin\nDisallow: /admin/*\nDisallow: /hf-admin\nDisallow: /hf-admin/*\nDisallow: /api/*\n\nSitemap: {$siteUrl}/sitemap.xml\n";

        return $this->response
            ->setHeader('Content-Type', 'text/plain; charset=UTF-8')
            ->setBody($robots);
    }

    public function notFound()
    {
        $uri        = $this->request->getUri();
        $currentUrl = '/' . ltrim($uri->getPath(), '/') . ($uri->getQuery() !== '' ? '?' . $uri->getQuery() : '');

        return $this->response
            ->setStatusCode(404)
            ->setBody(view('pages/errors/404', [
                'pageTitle'       => 'Page Not Found — HF VI',
                'pageDescription' => 'The launcher, guide, or page you are looking for could not be found in the HF VI catalog.',
                'currentUrl'      => $currentUrl,
                'activeNav'       => '',
            ]));
    }
}
