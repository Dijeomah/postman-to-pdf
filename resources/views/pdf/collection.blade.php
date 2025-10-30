<!DOCTYPE html>
<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>Postman Collection Documentation</title>
    <style>
        @php
            $methodColors = [
                'GET' => '#10b981',
                'POST' => '#3b82f6',
                'PUT' => '#f59e0b',
                'DELETE' => '#ef4444',
                'PATCH' => '#8b5cf6'
            ];
        @endphp

        body {
            font-family: DejaVu Sans, sans-serif;
            line-height: 1.6;
            color: #333;
            font-size: 12px;
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 2px solid #e2e8f0;
        }
        .folder-section {
            margin-bottom: 25px;
            page-break-inside: avoid;
        }
        .folder-title {
            background-color: #f7fafc;
            padding: 12px;
            border-left: 4px solid #4299e1;
            margin-bottom: 15px;
            font-weight: bold;
            font-size: 16px;
            color: #2d3748;
        }
        .request {
            margin-bottom: 20px;
            padding: 15px;
            border: 1px solid #e2e8f0;
            border-radius: 5px;
            page-break-inside: avoid;
        }
        .method {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 4px;
            font-weight: bold;
            font-size: 11px;
            color: white;
            margin-right: 10px;
        }
        .url {
            font-family: 'DejaVu Sans Mono', monospace;
            background-color: #f1f5f9;
            padding: 8px;
            border-radius: 3px;
            font-size: 11px;
            word-break: break-all;
        }
        .description {
            margin: 12px 0;
            color: #64748b;
            font-size: 11px;
        }
        .section-title {
            font-weight: bold;
            margin: 15px 0 8px 0;
            color: #2d3748;
            font-size: 13px;
        }
        .parameters {
            margin-top: 12px;
        }
        .parameter-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 10px;
            margin: 8px 0;
        }
        .parameter-table th, .parameter-table td {
            border: 1px solid #e2e8f0;
            padding: 6px 8px;
            text-align: left;
        }
        .parameter-table th {
            background-color: #f8fafc;
            font-weight: bold;
            color: #4a5568;
        }
        .code-block {
            background-color: #1e293b;
            color: #e2e8f0;
            padding: 12px;
            border-radius: 4px;
            font-family: 'DejaVu Sans Mono', monospace;
            font-size: 10px;
            white-space: pre-wrap;
            margin: 10px 0;
            line-height: 1.4;
        }
        .response-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 10px;
            margin: 10px 0;
            background-color: #f8fafc;
        }
        .response-table th, .response-table td {
            border: 1px solid #e2e8f0;
            padding: 6px 8px;
            text-align: left;
        }
        .response-table th {
            background-color: #e2e8f0;
            font-weight: bold;
        }
        .page-break {
            page-break-before: always;
        }
        .request-header {
            display: flex;
            align-items: center;
            margin-bottom: 10px;
            flex-wrap: wrap;
            gap: 8px;
        }
        .info-table {
            width: 100%;
            border-collapse: collapse;
            margin: 10px 0;
            font-size: 10px;
        }
        .info-table td {
            padding: 4px 8px;
            border-bottom: 1px solid #f1f5f9;
        }
        .info-table td:first-child {
            font-weight: bold;
            color: #4a5568;
            width: 30%;
        }
        .raw-body {
            background-color: #f8fafc;
            padding: 10px;
            border: 1px solid #e2e8f0;
            border-radius: 4px;
            font-family: 'DejaVu Sans Mono', monospace;
            font-size: 10px;
            white-space: pre-wrap;
            margin: 8px 0;
        }
    </style>
</head>
<body>
<div class="header">
    <h1 style="font-size: 24px; color: #2d3748; margin-bottom: 10px;">{{ $collection['info']['name'] ?? 'Postman Collection' }}</h1>
    @if(isset($collection['info']['description']))
        <div class="description" style="font-size: 14px; max-width: 80%; margin: 0 auto;">
            {!! nl2br(e($collection['info']['description'])) !!}
        </div>
    @endif

    @if(isset($collection['info']['_postman_id']))
        <div style="margin-top: 10px; color: #718096; font-size: 11px;">
            Postman ID: {{ $collection['info']['_postman_id'] }}
        </div>
    @endif

    <div style="margin-top: 15px; color: #718096; font-size: 11px;">
        Generated on: {{ now()->format('Y-m-d H:i:s') }}
    </div>
</div>

@php
    function parseHtmlTables($description) {
        if (!$description) return $description;

        // Convert simple HTML tables to plain text tables
        $description = preg_replace('/<table[^>]*>/', "\n", $description);
        $description = preg_replace('/<\/table>/', "\n", $description);
        $description = preg_replace('/<tr[^>]*>/', "", $description);
        $description = preg_replace('/<\/tr>/', "\n", $description);
        $description = preg_replace('/<td[^>]*>/', "  ", $description);
        $description = preg_replace('/<\/td>/', "", $description);
        $description = preg_replace('/<th[^>]*>/', "  ", $description);
        $description = preg_replace('/<\/th>/', "", $description);
        $description = preg_replace('/<b>/', "**", $description);
        $description = preg_replace('/<\/b>/', "**", $description);

        return $description;
    }

    function cleanUrl($url) {
        if (is_array($url)) {
            return $url['raw'] ?? $url['path'] ?? 'N/A';
        }
        return $url ?? 'N/A';
    }

    function getMethodColor($method) {
        $colors = [
            'GET' => '#10b981',
            'POST' => '#3b82f6',
            'PUT' => '#f59e0b',
            'DELETE' => '#ef4444',
            'PATCH' => '#8b5cf6'
        ];
        return $colors[strtoupper($method)] ?? '#6b7280';
    }
@endphp

@if(isset($collection['item']))
    @foreach($collection['item'] as $index => $item)
        <div class="folder-section {{ $index > 0 ? 'page-break' : '' }}">
            @if(isset($item['name']))
                <h2 class="folder-title">{{ $item['name'] }}</h2>
            @endif

            @if(isset($item['item']))
                <!-- This is a folder with multiple requests -->
                @foreach($item['item'] as $requestIndex => $request)
                    <div class="request {{ $requestIndex > 0 ? 'mt-6' : '' }}">
                        @include('pdf.request', [
                            'request' => $request,
                            'parseHtmlTables' => 'parseHtmlTables',
                            'cleanUrl' => 'cleanUrl',
                            'getMethodColor' => 'getMethodColor'
                        ])
                    </div>
                @endforeach
            @else
                <!-- This is a single request -->
                <div class="request">
                    @include('pdf.request', [
                        'request' => $item,
                        'parseHtmlTables' => 'parseHtmlTables',
                        'cleanUrl' => 'cleanUrl',
                        'getMethodColor' => 'getMethodColor'
                    ])
                </div>
            @endif
        </div>
    @endforeach
@else
    <p>No items found in the collection.</p>
@endif
</body>
</html>
