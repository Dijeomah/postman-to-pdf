<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Postman to PDF Converter</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 min-h-screen">
<div class="container mx-auto px-4 py-8">
    <!-- Header -->
    <div class="text-center mb-12">
        <h1 class="text-4xl font-bold text-gray-800 mb-4">Postman Collection to PDF Converter</h1>
        <p class="text-lg text-gray-600 max-w-2xl mx-auto">
            Upload your Postman collection JSON file and convert it to a beautifully formatted PDF document.
        </p>
    </div>

    <!-- Upload Card -->
    <div class="max-w-2xl mx-auto bg-white rounded-xl shadow-lg p-8">
        @if(session('success'))
            <div class="mb-6 p-4 bg-green-50 border border-green-200 rounded-lg">
                <p class="text-green-700">{{ session('success') }}</p>
            </div>
        @endif

        @if(session('error'))
            <div class="mb-6 p-4 bg-red-50 border border-red-200 rounded-lg">
                <p class="text-red-700">{{ session('error') }}</p>
            </div>
        @endif

        <form action="{{ route('convert') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf

            <!-- File Upload -->
            <div class="border-2 border-dashed border-gray-300 rounded-lg p-8 text-center hover:border-blue-400 transition-colors">
                <div class="flex flex-col items-center justify-center">
                    <svg class="w-16 h-16 text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"></path>
                    </svg>
                    <p class="text-lg font-medium text-gray-700 mb-2">Upload Postman Collection</p>
                    <p class="text-sm text-gray-500 mb-4">Drag and drop your JSON file or click to browse</p>

                    <input type="file" name="postman_file" id="postman_file"
                           accept=".json"
                           class="hidden" required>
                    <label for="postman_file"
                           class="cursor-pointer bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700 transition-colors">
                        Choose File
                    </label>
                </div>
                <p id="file-name" class="text-sm text-gray-500 mt-4"></p>
            </div>

            <!-- Submit Button -->
            <button type="submit"
                    class="w-full bg-green-600 text-white py-3 px-4 rounded-lg hover:bg-green-700 transition-colors font-medium text-lg">
                Convert to PDF
            </button>
        </form>

        <!-- Instructions -->
        <div class="mt-8 p-6 bg-blue-50 rounded-lg">
            <h3 class="font-semibold text-blue-800 mb-2">How to export from Postman:</h3>
            <ol class="list-decimal list-inside text-blue-700 space-y-1 text-sm">
                <li>Open your collection in Postman</li>
                <li>Click the three dots (...) next to your collection name</li>
                <li>Select "Export"</li>
                <li>Choose "Collection v2.1" format</li>
                <li>Download the JSON file</li>
            </ol>
        </div>
    </div>
</div>

<script>
    document.getElementById('postman_file').addEventListener('change', function(e) {
        const fileName = e.target.files[0]?.name;
        const fileDisplay = document.getElementById('file-name');

        if (fileName) {
            fileDisplay.textContent = `Selected file: ${fileName}`;
            fileDisplay.className = 'text-sm text-green-600 mt-4';
        } else {
            fileDisplay.textContent = '';
        }
    });

    // Drag and drop functionality
    const dropArea = document.querySelector('.border-dashed');
    ['dragenter', 'dragover', 'dragleave', 'drop'].forEach(eventName => {
        dropArea.addEventListener(eventName, preventDefaults, false);
    });

    function preventDefaults(e) {
        e.preventDefault();
        e.stopPropagation();
    }

    ['dragenter', 'dragover'].forEach(eventName => {
        dropArea.addEventListener(eventName, highlight, false);
    });

    ['dragleave', 'drop'].forEach(eventName => {
        dropArea.addEventListener(eventName, unhighlight, false);
    });

    function highlight() {
        dropArea.classList.add('border-blue-400', 'bg-blue-50');
    }

    function unhighlight() {
        dropArea.classList.remove('border-blue-400', 'bg-blue-50');
    }

    dropArea.addEventListener('drop', handleDrop, false);

    function handleDrop(e) {
        const dt = e.dataTransfer;
        const files = dt.files;
        const input = document.getElementById('postman_file');

        if (files.length > 0) {
            input.files = files;

            const fileName = files[0].name;
            const fileDisplay = document.getElementById('file-name');
            fileDisplay.textContent = `Selected file: ${fileName}`;
            fileDisplay.className = 'text-sm text-green-600 mt-4';
        }
    }
</script>
</body>
</html>
