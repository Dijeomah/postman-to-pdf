@php
    $method = $request['request']['method'] ?? 'GET';
    $url = cleanUrl($request['request']['url'] ?? 'N/A');
    $description = $request['request']['description'] ?? '';

    // Clean the description of HTML tags
    if ($description) {
        $description = parseHtmlTables($description);
        $description = strip_tags($description);
    }
@endphp

<div>
    <!-- Request Header -->
    <div class="request-header">
        <span class="method" style="background-color: {{ getMethodColor($method) }};">
            {{ $method }}
        </span>
        <span class="url">{{ $url }}</span>
    </div>

    <!-- Description -->
    @if($description)
        <div class="description">
            {!! nl2br(e(trim($description))) !!}
        </div>
    @endif

    <!-- Headers -->
    @if(isset($request['request']['header']) && count($request['request']['header']) > 0)
        <div class="parameters">
            <div class="section-title">Headers</div>
            <table class="parameter-table">
                <thead>
                <tr>
                    <th>Key</th>
                    <th>Value</th>
                    <th>Description</th>
                </tr>
                </thead>
                <tbody>
                @foreach($request['request']['header'] as $header)
                    @if(isset($header['key']) && $header['key'] !== '')
                        <tr>
                            <td>{{ $header['key'] ?? '' }}</td>
                            <td>{{ $header['value'] ?? '' }}</td>
                            <td>{{ $header['description'] ?? '' }}</td>
                        </tr>
                    @endif
                @endforeach
                </tbody>
            </table>
        </div>
    @endif

    <!-- Body -->
    @if(isset($request['request']['body']))
        <div class="mt-4">
            <div class="section-title">Body</div>

            @if(isset($request['request']['body']['mode']))
                <div style="margin-bottom: 8px;">
                    <strong>Mode:</strong> {{ $request['request']['body']['mode'] }}
                </div>
            @endif

            @if(isset($request['request']['body']['raw']))
                @php
                    $rawBody = $request['request']['body']['raw'];
                    // Try to pretty print JSON
                    $json = json_decode($rawBody);
                    if (json_last_error() === JSON_ERROR_NONE) {
                        $rawBody = json_encode($json, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
                    }
                @endphp
                <pre class="code-block">{{ $rawBody }}</pre>
            @endif

            @if(isset($request['request']['body']['formdata']))
                <table class="parameter-table">
                    <thead>
                    <tr>
                        <th>Key</th>
                        <th>Value</th>
                        <th>Type</th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach($request['request']['body']['formdata'] as $param)
                        @if(isset($param['key']) && $param['key'] !== '')
                            <tr>
                                <td>{{ $param['key'] ?? '' }}</td>
                                <td>{{ $param['value'] ?? '' }}</td>
                                <td>{{ $param['type'] ?? 'text' }}</td>
                            </tr>
                        @endif
                    @endforeach
                    </tbody>
                </table>
            @endif

            @if(isset($request['request']['body']['urlencoded']))
                <table class="parameter-table">
                    <thead>
                    <tr>
                        <th>Key</th>
                        <th>Value</th>
                        <th>Type</th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach($request['request']['body']['urlencoded'] as $param)
                        @if(isset($param['key']) && $param['key'] !== '')
                            <tr>
                                <td>{{ $param['key'] ?? '' }}</td>
                                <td>{{ $param['value'] ?? '' }}</td>
                                <td>{{ $param['type'] ?? 'text' }}</td>
                            </tr>
                        @endif
                    @endforeach
                    </tbody>
                </table>
            @endif
        </div>
    @endif

    <!-- Query Parameters -->
    @if(isset($request['request']['url']['query']) && count($request['request']['url']['query']) > 0)
        <div class="parameters mt-4">
            <div class="section-title">Query Parameters</div>
            <table class="parameter-table">
                <thead>
                <tr>
                    <th>Key</th>
                    <th>Value</th>
                    <th>Description</th>
                </tr>
                </thead>
                <tbody>
                @foreach($request['request']['url']['query'] as $param)
                    @if(isset($param['key']) && $param['key'] !== '')
                        <tr>
                            <td>{{ $param['key'] ?? '' }}</td>
                            <td>{{ $param['value'] ?? '' }}</td>
                            <td>{{ $param['description'] ?? '' }}</td>
                        </tr>
                    @endif
                @endforeach
                </tbody>
            </table>
        </div>
    @endif

    <!-- Response Examples -->
    @if(isset($request['response']) && count($request['response']) > 0)
        <div class="parameters mt-4">
            <div class="section-title">Response Examples</div>
            @foreach($request['response'] as $response)
                @if(isset($response['name']))
                    <div style="margin: 8px 0; font-weight: bold;">{{ $response['name'] }}</div>
                @endif

                @if(isset($response['body']))
                    @php
                        $responseBody = $response['body'];
                        $jsonResponse = json_decode($responseBody);
                        if (json_last_error() === JSON_ERROR_NONE) {
                            $responseBody = json_encode($jsonResponse, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
                        }
                    @endphp
                    <pre class="code-block">{{ $responseBody }}</pre>
                @endif
            @endforeach
        </div>
    @endif
</div>
