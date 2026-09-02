<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Symfony\Component\HttpFoundation\Response;

class ParseRawMultipartBody
{
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->isMethodSafe()) {
            return $next($request);
        }

        if (in_array($request->getMethod(), ['POST', 'PUT', 'PATCH', 'DELETE'], true) === false) {
            return $next($request);
        }

        if ($request->getMethod() === 'POST') {
            return $next($request);
        }

        $contentType = (string) $request->header('Content-Type');

        if (! str_contains($contentType, 'multipart/form-data')) {
            return $next($request);
        }

        $raw = (string) $request->getContent();

        if ($raw === '') {
            return $next($request);
        }

        $this->parseMultipart($request, $contentType, $raw);

        return $next($request);
    }

    private function parseMultipart(Request $request, string $contentType, string $raw): void
    {
        if (! preg_match('/boundary=(?:"([^"]+)"|([^;\s]+))/i', $contentType, $matches)) {
            return;
        }

        $boundary = $matches[1] !== '' ? $matches[1] : $matches[2];
        $delimiter = '--'.$boundary;

        $sections = explode($delimiter, $raw);

        foreach ($sections as $section) {
            $section = ltrim($section, "\r\n");

            if ($section === '' || str_starts_with($section, '--')) {
                continue;
            }

            $parts = explode("\r\n\r\n", $section, 2);

            if (count($parts) !== 2) {
                continue;
            }

            [$headers, $content] = $parts;

            $headers = preg_split('/\r\n/', $headers);
            $name = null;
            $filename = null;
            $partContentType = null;

            foreach ($headers as $header) {
                if (preg_match('/^Content-Disposition:\s*form-data;\s*name="([^"]+)"(?:;\s*filename="([^"]*)")?/i', $header, $headerMatches)) {
                    $name = $headerMatches[1];
                    $filename = $headerMatches[2] ?? null;
                } elseif (preg_match('/^Content-Type:\s*(.+)$/i', $header, $headerMatches)) {
                    $partContentType = trim($headerMatches[1]);
                }
            }

            if ($name === null) {
                continue;
            }

            $content = rtrim($content, "\r\n");

            if ($filename !== null && $filename !== '') {
                $tempPath = tempnam(sys_get_temp_dir(), 'php');
                file_put_contents($tempPath, $content);

                $uploadedFile = new UploadedFile($tempPath, $filename, $partContentType, null, true);

                $request->files->set($name, $uploadedFile);

                continue;
            }

            $this->setField($request, $name, $content);
        }
    }

    private function setField(Request $request, string $name, string $value): void
    {
        $bag = $request->request;

        if (str_ends_with($name, '[]')) {
            $base = substr($name, 0, -2);
            $items = $bag->get($base, []);
            $items[] = $value;
            $bag->set($base, $items);

            return;
        }

        $bag->set($name, $value);
    }
}
