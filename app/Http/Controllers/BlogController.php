<?php

namespace App\Http\Controllers;

use Illuminate\Support\Str;
use League\CommonMark\Environment\Environment;
use League\CommonMark\Extension\CommonMark\CommonMarkCoreExtension;
use League\CommonMark\Extension\FrontMatter\FrontMatterExtension;
use League\CommonMark\Extension\FrontMatter\Output\RenderedContentWithFrontMatter;
use League\CommonMark\Extension\GithubFlavoredMarkdownExtension;
use League\CommonMark\MarkdownConverter;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class BlogController extends Controller
{
    public function index()
    {
        $posts = collect($this->postFiles())
            ->map(fn ($path) => $this->parse($path, includeBody: false))
            ->sortByDesc(fn ($post) => $post['date'] ?? '')
            ->values();

        return view('blog.index', ['posts' => $posts]);
    }

    public function show(string $slug)
    {
        if (! preg_match('/^[a-z0-9-]+$/i', $slug)) {
            throw new NotFoundHttpException;
        }

        $path = resource_path("blog/{$slug}.md");

        if (! is_file($path)) {
            throw new NotFoundHttpException;
        }

        return view('blog.show', ['post' => $this->parse($path, includeBody: true)]);
    }

    private function postFiles(): array
    {
        $dir = resource_path('blog');

        if (! is_dir($dir)) {
            return [];
        }

        return glob($dir . '/*.md') ?: [];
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
        $env = new Environment;
        $env->addExtension(new CommonMarkCoreExtension);
        $env->addExtension(new GithubFlavoredMarkdownExtension);
        $env->addExtension(new FrontMatterExtension);

        return new MarkdownConverter($env);
    }
}
