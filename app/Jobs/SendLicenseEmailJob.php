<?php

namespace App\Jobs;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Log;

class SendLicenseEmailJob implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new job instance.
     */
    public function __construct(public $license)
    {
        //
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        Log:: info("Lisans başarılı bir şekilde iletildi. Lisans Anahtarı: " . $this->license->key);
    }
}
