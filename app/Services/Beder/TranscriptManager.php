<?php

namespace App\Services\Beder;

use SimpleSoftwareIO\QrCode\Facades\QrCode;

class TranscriptManager 
{
    public function getTranscriptQr($transcriptKey)
    {
        $qr = QrCode::format('svg')
            // ->merge(public_path('favicon.png'), 1, true) // TODO: Add Beder logo in the center?
//            ->size(58)
            ->size(90)
            ->generate('https://bis.beder.edu.al/_vst?i=' . urlencode($transcriptKey));

        $qr = \Str::after($qr, "\n"); // remove <?xml ... >
        return $qr;
    }
}