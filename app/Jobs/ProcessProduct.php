<?php

namespace App\Jobs;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class ProcessProduct implements ShouldQueue
{
    use Queueable;

    public $product;
    public $tries = 3;
    public $backoff = 5;

    /**
     * Create a new job instance.
     */
    public function __construct($product)
    {
        $this->product = $product;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        \Log::info("Processing product: " . $this->product['name']);
    }

    public function failed()
    {
        \Log::error("Job failed for product");
    }
}
