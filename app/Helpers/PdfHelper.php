<?php 

namespace Helpers;

use App\Helpers;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use Barryvdh\DomPDF\Facade\Pdf;
use PHPUnit\Util\Http\Downloader;

function genpdf($data, $filename = 'welcome.pdf', $disk = 'local')
{
    // dd( $data['fulname'], $filename, $disk);

    try {
        // Render the Blade view and return as HTML (for preview)
        // return view('pdfs.welcome_pdf', $data);
        // Generate the PDF from the HTML view
        $pdf = Pdf::loadView('pdfs.welcome_pdf', $data);
        // Download the PDF file
        // Storage::disk($disk)->put($filename, $pdf->output());
        // Save the PDF file to the specified disk
        Storage::disk($disk)->put($filename, $pdf->output());
        // Optionally, you can return the PDF as a response for immediate download
        return response()->download(asset("{$disk}/{$filename}"));
        // Log the successful generation of the PDF
        // Log::info("PDF generated successfully: {$filename} on disk: {$disk}");
        // Return true to indicate success
        // return response()->json(['message' => 'PDF generated successfully', 'status' => 200], 200);
        // return true;
    } catch (\Exception $e) {
        Log::error("Error generating PDF: " . $e->getMessage());
        return false;
    }
}