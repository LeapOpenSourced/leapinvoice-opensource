<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Str;
use League\CommonMark\Environment\Environment;
use League\CommonMark\Extension\CommonMark\CommonMarkCoreExtension;
use League\CommonMark\Extension\FrontMatter\FrontMatterExtension;
use League\CommonMark\Extension\FrontMatter\Output\RenderedContentWithFrontMatter;
use League\CommonMark\Extension\GithubFlavoredMarkdownExtension;
use League\CommonMark\MarkdownConverter;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class ContentController extends Controller
{
    //
    public function terms_of_service(Request $request, $locale = null)
    {
        $path = $this->legalFile('terms-of-services.md');
        return view('public.terms-of-service',['content' => $this->parse($path, includeBody: true)]);
    }

    public function privacy_policy(Request $request, $locale = null){
        $path = $this->legalFile('privacy-policy.md');
        return view('public.privacy-policy',['content' => $this->parse($path, includeBody: true)]);
    }



    /**
     * Legal texts from BRAND_LEGAL_PATH when the file exists there, else the
     * bundled LeapInvoice versions in resources/content.
     */
    private function legalFile(string $file): string
    {
        $custom = config('branding.legal_path');

        if ($custom && is_file(rtrim($custom, '/').'/'.$file)) {
            return rtrim($custom, '/').'/'.$file;
        }

        return resource_path('content/'.$file);
    }

     private function parse(string $path, bool $includeBody): array
    {
        $slug = pathinfo($path, PATHINFO_FILENAME);
        $rendered = $this->converter()->convert(file_get_contents($path));

        $frontMatter = $rendered instanceof RenderedContentWithFrontMatter
            ? (array) $rendered->getFrontMatter()
            : [];

        $title = $frontMatter['title'] ?? Str::headline($slug);
        $date = $this->normalizeDate($frontMatter['date'] ?? null);

        return [
            'slug' => $slug,
            'title' => $title,
            'description' => $frontMatter['description'] ?? null,
            'date' => $date,
            'author' => $frontMatter['author'] ?? null,
            'html' => $includeBody ? $rendered->getContent() : null,
        ];
    }

    private function normalizeDate(mixed $value): ?string
    {
        if ($value === null || $value === '') {
            return null;
        }

        if (is_int($value)) {
            return date('Y-m-d', $value);
        }

        if ($value instanceof \DateTimeInterface) {
            return $value->format('Y-m-d');
        }

        return (string) $value;
    }

    private function converter(): MarkdownConverter
    {
        $env = new Environment();
        $env->addExtension(new CommonMarkCoreExtension());
        $env->addExtension(new GithubFlavoredMarkdownExtension);
        $env->addExtension(new FrontMatterExtension);

        return new MarkdownConverter($env);
    }
}
