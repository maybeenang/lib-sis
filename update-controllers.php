<?php
$files = [
    '/Users/dedet/elang/library-management/app/Http/Controllers/Admin/LibraryVisitController.php' => [
        'use App\Exports\VisitsExport;',
        'use Maatwebsite\Excel\Facades\Excel;',
        'use Illuminate\Http\Request;',
        "    public function export(Request \$request)\n    {\n        return Excel::download(new VisitsExport(\$request->start_date, \$request->end_date), 'data-kunjungan.xlsx');\n    }\n"
    ],
    '/Users/dedet/elang/library-management/app/Http/Controllers/Admin/LoanController.php' => [
        'use App\Exports\LoansExport;',
        'use Maatwebsite\Excel\Facades\Excel;',
        'use Illuminate\Http\Request;',
        "    public function export(Request \$request)\n    {\n        return Excel::download(new LoansExport(\$request->start_date, \$request->end_date), 'data-peminjaman.xlsx');\n    }\n"
    ],
    '/Users/dedet/elang/library-management/app/Http/Controllers/Admin/ReturnController.php' => [
        'use App\Exports\ReturnsExport;',
        'use Maatwebsite\Excel\Facades\Excel;',
        'use Illuminate\Http\Request;',
        "    public function export(Request \$request)\n    {\n        return Excel::download(new ReturnsExport(\$request->start_date, \$request->end_date), 'data-pengembalian.xlsx');\n    }\n"
    ],
    '/Users/dedet/elang/library-management/app/Http/Controllers/Admin/FineController.php' => [
        'use App\Exports\FinesExport;',
        'use Maatwebsite\Excel\Facades\Excel;',
        'use Illuminate\Http\Request;',
        "    public function export(Request \$request)\n    {\n        return Excel::download(new FinesExport(\$request->start_date, \$request->end_date), 'data-denda.xlsx');\n    }\n"
    ]
];

foreach ($files as $file => $data) {
    $content = file_get_contents($file);
    
    // Add imports if not exist
    $imports = $data[0] . "\n" . $data[1] . "\n" . $data[2];
    if (strpos($content, 'use Maatwebsite\Excel\Facades\Excel;') === false) {
        $content = preg_replace('/namespace App\\\Http\\\Controllers\\\Admin;\n/', "namespace App\Http\Controllers\Admin;\n\n" . $imports . "\n", $content);
    }
    
    // Add export method
    if (strpos($content, 'public function export') === false) {
        $content = preg_replace('/}\n?$/', "\n" . $data[3] . "}\n", $content);
    }
    
    file_put_contents($file, $content);
}
echo "Done";
