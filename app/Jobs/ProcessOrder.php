<?php

namespace App\Jobs;

use App\Models\Order;
use App\Services\ExternalApiService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Exception;

class ProcessOrder implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(
        protected Order $order
    ) {}

    public function handle(ExternalApiService $apiService): void
    {
        try {
            $externalData = $apiService->getRandomData();

            $this->order->update([
                'external_api_data' => $externalData,
                'status' => 'processed'
            ]);

        } catch (Exception $error) {
            $this->order->update(['status' => 'failed']);
            throw $error;
        }
    }
}