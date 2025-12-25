<?php

namespace App\Jobs;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Spatie\MediaLibrary\Conversions\Jobs\PerformConversionsJob as SpatiePerformConversionsJob;
use Spatie\MediaLibrary\Conversions\FileManipulator;

class PerformConversionsJob extends SpatiePerformConversionsJob implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new job instance.
     */
    public function __construct()
    {
        //
    }

    public function handle(FileManipulator $fileManipulator): bool
    {
        $fileManipulator->performConversions(
            $this->conversions,
            $this->media,
            $this->onlyMissing
        );

        $this->media->model->deleteOriginalMediaIfWebpExists();

        return true;
    }
}
