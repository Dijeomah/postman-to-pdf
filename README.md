# GitHub Repository Description

**Postman to PDF Converter** - A Laravel application that converts Postman collections into beautifully formatted PDF documentation. Perfect for API documentation sharing and offline reference.

---

# Postman to PDF Converter - README

![Laravel](https://img.shields.io/badge/Laravel-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)
![Tailwind CSS](https://img.shields.io/badge/Tailwind_CSS-38B2AC?style=for-the-badge&logo=tailwind-css&logoColor=white)
![PDF](https://img.shields.io/badge/PDF-Export-FF6B6B?style=for-the-badge)

A powerful Laravel application that converts Postman collection JSON files into professional PDF documentation. Perfect for developers who need to share API documentation in a portable, printable format.

## Features

- **Easy Upload**: Drag & drop or click to upload Postman collection JSON files
- **Beautiful PDF Output**: Professionally formatted PDF with color-coded HTTP methods
- **Postman v2.1 Support**: Full compatibility with Postman Collection v2.1 format
- **Responsive UI**: Clean, modern interface built with Tailwind CSS
- **HTML Content Handling**: Properly processes HTML descriptions and tables
- **JSON Pretty Printing**: Automatically formats JSON request/response bodies
- **Batch Processing**: Handles collections with multiple folders and requests
- **Download Ready**: Instant PDF download after conversion

## Prerequisites

- PHP 8.0 or higher
- Composer
- Laravel 9.x or higher
- DOM PDF dependencies

## Installation

1. **Clone the repository**
   ```bash
   git clone https://github.com/Dijeomah/postman-to-pdf.git
   cd postman-to-pdf
   ```

2. **Install PHP dependencies**
   ```bash
   composer install
   ```

3. **Install Node.js dependencies (for frontend assets)**
   ```bash
   npm install
   ```

4. **Environment setup**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

5. **Configure environment** (optional)
   Edit `.env` file if you need to modify any settings.

6. **Link storage**
   ```bash
   php artisan storage:link
   ```

7. **Serve the application**
   ```bash
   php artisan serve
   ```

Visit `http://localhost:8000` to use the application.

## Project Structure

```
postman-to-pdf-converter/
├── app/
│   └── Http/Controllers/
│       └── PostmanConverterController.php
├── resources/views/
│   ├── upload.blade.php          # Main upload interface
│   └── pdf/
│       ├── collection.blade.php  # Main PDF template
│       └── request.blade.php     # Request partial template
├── routes/
│   └── web.php                   # Application routes
├── config/
│   └── dompdf.php               # PDF configuration
└── storage/
    └── app/
        └── pdfs/                # Generated PDF storage
```

## Usage

### 1. Export from Postman
- Open your collection in Postman
- Click the three dots (...) next to your collection name
- Select "Export"
- Choose "Collection v2.1" format
- Download the JSON file

### 2. Convert to PDF
1. Visit the application homepage
2. Drag & drop your Postman JSON file or click to browse
3. Click "Convert to PDF"
4. Download your beautifully formatted documentation

### 3. PDF Features
The generated PDF includes:
- **Color-coded HTTP methods** (GET, POST, PUT, DELETE, PATCH)
- **Request headers and parameters**
- **Formatted JSON bodies**
- **Query parameters**
- **Response examples**
- **Clean, professional layout**

## Customization

### Styling
Modify the PDF appearance by editing:
- `resources/views/pdf/collection.blade.php` - Main PDF template
- `resources/views/pdf/request.blade.php` - Individual request styling

### Configuration
Adjust PDF settings in:
- `config/dompdf.php` - PDF generation settings

## API Endpoints

| Method | Endpoint | Description |
|--------|----------|-------------|
| GET | `/` | Homepage with upload form |
| POST | `/convert` | Process Postman JSON and generate PDF |
| GET | `/download/{filename}` | Download generated PDF |

## Supported Postman Features

- Collection folders and organization
- HTTP methods (GET, POST, PUT, DELETE, PATCH)
- Request headers
- Query parameters
- Request bodies (raw JSON, form-data, x-www-form-urlencoded)
- Response examples
- Collection and request descriptions
- URL variables and path parameters

## Troubleshooting

### Common Issues

1. **Invalid JSON file**
    - Ensure you're exporting as "Collection v2.1" from Postman
    - Verify the JSON is valid using a JSON validator

2. **PDF generation fails**
    - Check that DOM PDF dependencies are installed
    - Verify storage permissions

3. **Styling issues in PDF**
    - Check that custom fonts are properly configured
    - Verify CSS is compatible with DOM PDF

### Logs
Check Laravel logs for detailed error information:
```bash
tail -f storage/logs/laravel.log
```

## Contributing

We welcome contributions! Please feel free to submit pull requests or open issues for bugs and feature requests.

### Development Setup
1. Fork the repository
2. Create a feature branch: `git checkout -b feature/amazing-feature`
3. Commit your changes: `git commit -m 'Add amazing feature'`
4. Push to the branch: `git push origin feature/amazing-feature`
5. Open a pull request

## License

This project is licensed under the MIT License - see the [LICENSE](LICENSE) file for details.

## Acknowledgments

- [Laravel](https://laravel.com) - The PHP framework
- [Tailwind CSS](https://tailwindcss.com) - CSS framework
- [DOM PDF](https://github.com/dompdf/dompdf) - PDF generation
- [Postman](https://postman.com) - API development environment

## Support

If you encounter any issues or have questions:

1. Check the [troubleshooting](#troubleshooting) section
2. Search [existing issues](https://github.com/Dijeomah/postman-to-pdf/issues)
3. Create a new issue with detailed information

## Future Enhancements

- [ ] Support for Postman environments
- [ ] Custom PDF templates
- [ ] Batch collection processing
- [ ] API endpoint for automated conversion
- [ ] Integration with Postman API
- [ ] Advanced formatting options

---

**Happy Documenting!**

Convert your Postman collections into beautiful PDF documentation with ease.
