<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Str;

class PostmanConverterController extends Controller
{
    public function index(): \Illuminate\Contracts\View\Factory|\Illuminate\Contracts\View\View|\Illuminate\Contracts\Foundation\Application
    {
        return view('upload');
    }

    public function convert(Request $request): \Illuminate\Http\RedirectResponse
    {
        $request->validate([
            'postman_file' => 'required|file|mimes:json'
        ]);

        try {
            $file = $request->file('postman_file');
            $jsonContent = json_decode(file_get_contents($file->getPathname()), true);

            if (json_last_error() !== JSON_ERROR_NONE) {
                return back()->with('error', 'Invalid JSON file');
            }

            // Process the collection data to handle HTML and formatting
            $processedCollection = $this->processCollection($jsonContent);

            // Generate PDF
            $filename = 'postman-collection-' . Str::random(10) . '.pdf';
            $pdf = Pdf::loadView('pdf.collection', ['collection' => $processedCollection]);
            $pdf->setPaper('a4', 'portrait');
            $pdf->setOptions([
                'isHtml5ParserEnabled' => true,
                'isRemoteEnabled' => true,
                'defaultFont' => 'dejavu sans'
            ]);

            // Store PDF
            Storage::disk('local')->put('pdfs/' . $filename, $pdf->output());

            return redirect()->route('download', ['filename' => $filename])
                ->with('success', 'PDF generated successfully!');

        } catch (\Exception $e) {
            return back()->with('error', 'Error processing file: ' . $e->getMessage());
        }
    }

    /**
     * Process collection data to handle HTML and clean up formatting
     */
    private function processCollection($collection): array
    {
        // Process collection info
        if (isset($collection['info']['description'])) {
            $collection['info']['description'] = $this->cleanDescription($collection['info']['description']);
        }

        // Process items recursively
        if (isset($collection['item'])) {
            $collection['item'] = $this->processItems($collection['item']);
        }

        return $collection;
    }

    /**
     * Process items recursively
     */
    private function processItems($items)
    {
        foreach ($items as &$item) {
            // Process request description
            if (isset($item['request']['description'])) {
                $item['request']['description'] = $this->cleanDescription($item['request']['description']);
            }

            // Process URL
            if (isset($item['request']['url'])) {
                $item['request']['url'] = $this->cleanUrl($item['request']['url']);
            }

            // Process responses
            if (isset($item['response'])) {
                foreach ($item['response'] as &$response) {
                    if (isset($response['body'])) {
                        $response['body'] = $this->cleanResponseBody($response['body']);
                    }
                }
            }

            // Process nested items (folders)
            if (isset($item['item'])) {
                $item['item'] = $this->processItems($item['item']);
            }
        }

        return $items;
    }

    /**
     * Clean description by removing HTML tags and formatting tables
     */
    private function cleanDescription($description): string
    {
        if (empty($description)) {
            return $description;
        }

        // Convert HTML line breaks
        $description = str_replace(['<br>', '<br/>', '<br />'], "\n", $description);

        // Remove other HTML tags but preserve content
        $description = strip_tags($description);

        // Clean up multiple spaces and line breaks
        $description = preg_replace('/\s+/', ' ', $description);
        return trim($description);
    }

    /**
     * Clean URL data
     */
    private function cleanUrl($url)
    {
        if (is_array($url)) {
            // Handle Postman URL object
            if (isset($url['raw'])) {
                $url['raw'] = $this->cleanUrlString($url['raw']);
            }
            if (isset($url['path'])) {
                if (is_array($url['path'])) {
                    $url['path'] = implode('/', $url['path']);
                }
                $url['path'] = $this->cleanUrlString($url['path']);
            }
        } else {
            // Handle string URL
            $url = $this->cleanUrlString($url);
        }

        return $url;
    }

    /**
     * Clean URL string
     */
    private function cleanUrlString($url): array|string
    {
        return str_replace(['{{', '}}', '{', '}'], '', $url);
    }

    /**
     * Clean response body
     */
    private function cleanResponseBody($body): bool|string
    {
        // Try to pretty print JSON
        $json = json_decode($body);
        if (json_last_error() === JSON_ERROR_NONE) {
            return json_encode($json, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
        }

        return $body;
    }

    public function download($filename): \Symfony\Component\HttpFoundation\BinaryFileResponse
    {
        if (!Storage::disk('local')->exists('pdfs/' . $filename)) {
            abort(404);
        }

        return response()->download(
            storage_path('app/pdfs/' . $filename),
            'postman-collection.pdf'
        );
    }
}
