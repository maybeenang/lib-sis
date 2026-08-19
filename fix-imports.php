<?php
$files = [
    '/Users/dedet/elang/library-management/app/Http/Controllers/Admin/LibraryVisitController.php',
    '/Users/dedet/elang/library-management/app/Http/Controllers/Admin/LoanController.php',
    '/Users/dedet/elang/library-management/app/Http/Controllers/Admin/ReturnController.php',
    '/Users/dedet/elang/library-management/app/Http/Controllers/Admin/FineController.php'
];

foreach ($files as $file) {
    $content = file_get_contents($file);
    // remove the duplicated "use Illuminate\Http\Request;"
    // We only remove the first one after the inserted namespace stuff, or just use a regex
    // Actually, there's already `use Illuminate\Http\Request;` lower down. We can just replace our specifically injected `use Illuminate\Http\Request;\n` 
    $content = preg_replace('/use Illuminate\\\Http\\\Request;\n/', '', $content, 1);
    file_put_contents($file, $content);
}
