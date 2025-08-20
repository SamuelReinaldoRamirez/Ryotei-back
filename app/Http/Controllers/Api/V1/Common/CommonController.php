<?php

namespace App\Http\Controllers\Api\V1\Common;

use App\Http\Controllers\ApiController;
use Illuminate\Http\Request;
use App\Models\Admin\DriverTip;
use App\Models\Cms\FrontPage;
use Illuminate\Support\Facades\Storage;
use Mpdf\Mpdf;
use App\Models\Request\Request as RequestRequest;
use Illuminate\Support\Facades\Log;

class CommonController extends ApiController
{
    public function invoice(Request $request)
    {
        // Validate request_id
        $request->validate([
            'request_id' => 'required|string|exists:requests,id',
            'type' => 'required|string|in:customer,driver',
        ]);

        $request_id = $request->request_id;
        $request_detail = RequestRequest::with(['userDetail', 'ownerDetail.user'])->where('id', $request_id)->first();

        if (!$request_detail) {
            return response()->json([
                'success' => false,
                'message' => 'Request not found',
            ], 404);
        }

        $driver_tip = DriverTip::where('request_id', $request_id)->first();
        $data  = $request_detail;
        $links = FrontPage::first();
        $p1 = str_replace(url('/'), public_path(), str_replace('public/', '', $data->customer_invoice));

        $Newpath = str_replace('\\', '/', $p1);
        if (empty($data->customer_invoice) || !file_exists($Newpath)) {
            $html = view('email.customer_invoice_direct', compact("data", "links", "driver_tip"))->render();
            $path = $this->saveInvoicePdf($html, $request_id, $request_detail, $request);
        } else {
            $path = $data->customer_invoice;
        }

        if ($path) {
            return response()->json([
                'success' => true,
                'message' => 'Invoice generated successfully',
                'pdf_path' => $path,
            ], 200);
        } else {
            return response()->json([
                'success' => false,
                'message' => 'Failed to generate invoice',
            ], 500);
        }
    }

    private function saveInvoicePdf($html, $request_id, $request_detail, $request)
    {
        try {
            // Initialize MPDF
            $mpdf = new Mpdf();
            $mpdf->WriteHTML($html);

            // Define folder path

            if ($request->input('type') == "customer") {
                $invoiceDir = public_path('invoices/customer/' . $request_id);
            } elseif ($request->input('type') == "driver") {
                $invoiceDir = public_path('invoices/driver/' . $request_id);
            }

            // Create folder if not exists
            if (!file_exists($invoiceDir)) {
                mkdir($invoiceDir, 0777, true);
            } else {
                // Delete any existing PDF
                array_map('unlink', glob($invoiceDir . "/*.pdf"));
            }
            // Define PDF file path
            $filename = time() . '_document' . '.pdf';
            $fullPdfPath = $invoiceDir . '/' . $filename;
            // Save PDF
            $mpdf->Output($fullPdfPath, \Mpdf\Output\Destination::FILE);

            if ($request->input('type') == "customer") {
                $relativePath = "public/invoices/customer/{$request_id}/{$filename}";
            } elseif ($request->input('type') == "driver") {
                $relativePath = "public/invoices/driver/{$request_id}/{$filename}";
            }

            return asset($relativePath);
        } catch (\Exception $e) {
            return false;
        }
    }

    public function uploadPDF(Request $request)
    {
        if ($request->hasFile('pdf')) {
            $file = $request->file('pdf');
            $request_id = $request->input('request_id');
            // Folder path inside public

            if ($request->input('type') == "customer") {
                $folderPath = public_path("invoices/customer/{$request_id}");
            } elseif ($request->input('type') == "driver") {
                $folderPath = public_path("invoices/driver/{$request_id}");
            }
            
            // Delete existing files
            if (is_dir($folderPath)) {
                $files = glob($folderPath . '/*');
                foreach ($files as $fileToDelete) {
                    if (is_file($fileToDelete)) {
                        unlink($fileToDelete);
                    }
                }
            } else {
                // Create folder if not exists
                mkdir($folderPath, 0777, true);
            }
            // Save new file
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move($folderPath, $filename);
            // Save relative path to database

            if ($request->input('type') == "customer") {
                $relativePath = "public/invoices/customer/{$request_id}/{$filename}";
            } elseif ($request->input('type') == "driver") {
                $relativePath = "public/invoices/driver/{$request_id}/{$filename}";
            }
            $request_detail = RequestRequest::where('id', $request_id)->first();
            if ($request_detail) {
                if ($request->input('type') == "customer") {
                    $request_detail->customer_invoice = asset($relativePath);
                } elseif ($request->input('type') == "driver") {
                    $request_detail->driver_invoice = asset($relativePath);
                }
                $request_detail->save();
            }
            // Convert to URL
            $fileUrl = asset($relativePath);
            return response()->json([
                'success' => true,
                'file_url' => $fileUrl // Return URL instead of file path
            ]);
        }
        return response()->json(['success' => false, 'message' => 'No file received']);
    }
}