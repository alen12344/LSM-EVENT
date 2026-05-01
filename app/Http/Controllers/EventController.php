<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use App\Models\Event;
use App\Models\Registration;
use Picqer\Barcode\BarcodeGeneratorPNG;
use chillerlan\QRCode\QRCode;
use chillerlan\QRCode\QROptions;
use chillerlan\QRCode\Output\QRGdImagePNG;
use Illuminate\Support\Str;

class EventController extends Controller
{
    public function index()
    {
        $events = Event::latest()->get();
        return view('events.index', compact('events'));
    }

    public function show(Event $event)
    {
        return view('events.show', compact('event'));
    }

    public function dashboard()
    {
        $registrations = Auth::user()->registrations()->with('event', 'certificate')->latest()->get();
        return view('user.dashboard', compact('registrations'));
    }

    public function registerForEvent(Request $request, Event $event)
    {
        // Check if already registered
        $existing = Registration::where('user_id', Auth::id())->where('event_id', $event->id)->first();
        if ($existing) {
            return back()->with('error', 'You are already registered for this event.');
        }

        $regNumber = 'REG-' . strtoupper(Str::random(8));
        
        // Generate Barcode (Code 128)
        $generator = new BarcodeGeneratorPNG();
        $barcodeData = $generator->getBarcode($regNumber, $generator::TYPE_CODE_128, 2, 60);
        $barcodeFilename = 'barcodes/' . $regNumber . '.png';
        Storage::disk('public')->put($barcodeFilename, $barcodeData);

        // Generate QR Code (scannable, links to verification page)
        $verifyUrl = url('/verify/' . $regNumber);
        $options = new QROptions([
            'outputInterface' => QRGdImagePNG::class,
            'scale' => 10,
            'outputBase64' => false,
            'imageTransparent' => false,
        ]);
        $qrcode = new QRCode($options);
        $qrImageData = $qrcode->render($verifyUrl);
        $qrFilename = 'qrcodes/' . $regNumber . '.png';
        Storage::disk('public')->put($qrFilename, $qrImageData);

        $registration = Registration::create([
            'user_id' => Auth::id(),
            'event_id' => $event->id,
            'registration_number' => $regNumber,
            'barcode_path' => $barcodeFilename,
            'qrcode_path' => $qrFilename,
            'status' => $event->is_free ? 'success' : 'pending',
        ]);

        if (!$event->is_free) {
            // Midtrans setup
            \Midtrans\Config::$serverKey = config('midtrans.server_key');
            \Midtrans\Config::$isProduction = config('midtrans.is_production');
            \Midtrans\Config::$isSanitized = config('midtrans.is_sanitized');
            \Midtrans\Config::$is3ds = config('midtrans.is_3ds');

            $params = [
                'transaction_details' => [
                    'order_id' => $regNumber,
                    'gross_amount' => $event->price,
                ],
                'customer_details' => [
                    'first_name' => Auth::user()->name,
                    'email' => Auth::user()->email,
                ],
            ];

            try {
                $snapToken = \Midtrans\Snap::getSnapToken($params);
                $registration->update(['snap_token' => $snapToken]);
            } catch (\Exception $e) {
                return back()->with('error', 'Failed to generate payment token: ' . $e->getMessage());
            }
        }

        return redirect()->route('dashboard')->with('success', 'Registration successful! Your QR Code and Barcode are ready.');
    }

    public function downloadCertificate(Registration $registration)
    {
        if ($registration->user_id !== Auth::id()) {
            abort(403);
        }

        if (!$registration->certificate) {
            return back()->with('error', 'Certificate not yet available.');
        }

        return response()->download(storage_path('app/public/' . $registration->certificate->file_path));
    }

    /**
     * Public verification page - accessible by scanning QR code
     */
    public function verify($regNumber)
    {
        $registration = Registration::where('registration_number', $regNumber)
            ->with('user', 'event', 'certificate')
            ->first();

        if (!$registration) {
            abort(404, 'Registration not found.');
        }

        return view('verify', compact('registration'));
    }

    /**
     * Public certificate download via registration number
     */
    public function downloadCertificatePublic($regNumber)
    {
        $registration = Registration::where('registration_number', $regNumber)
            ->with('certificate')
            ->first();

        if (!$registration || !$registration->certificate) {
            abort(404, 'Certificate not found.');
        }

        return response()->download(storage_path('app/public/' . $registration->certificate->file_path));
    }
}
