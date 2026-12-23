<?php

namespace App\Console\Commands;

use App\Models\HistoryEvent;
use App\Models\HistoryEventBlock;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use function Laravel\Prompts\select;

class AddEventRecords extends Command
{
    protected $signature = 'events:add-records {url} {ids : Comma-separated record IDs}';

    public function handle(): int
    {
        $event = HistoryEvent::where('url', $this->argument('url'))->first();
        if (!$event) {
            $this->error('Event not found');
            return self::FAILURE;
        }
        $ids = array_map('trim', explode(',', $this->argument('ids')));

        $blocks = $event->blocks;

        if ($blocks->isEmpty()) {
            $this->error('No history event blocks found.');
            return self::FAILURE;
        }

        $action = select(
            label: 'Select block',
            options: $blocks->map(function(HistoryEventBlock $block) {
                $description = strip_tags($block->description);
                return "{$block->id} - {$description}";
            })
        );

        $id = (int) Str::before($action, ' - ');
        $block = $blocks->where('id', $id)->first();

        $added = DB::transaction(function () use ($block, $ids) {
            $videos = [];
            foreach ($block->video_ids ?? [] as $video) {
                $item = is_array($video) ? $video : ['id' => (int) $video];
                $videos[(int) $item['id']] ??= $item;
            }

            $before = count($videos);
            foreach ($ids as $id) {
                $videos[(int) $id] ??= ['id' => (int) $id];
            }

            $block->video_ids = array_values($videos);
            if ($block->isDirty('video_ids')) {
                $block->save();
            }
            return count($videos) - $before;
        });

        $this->info("Added {$added} record(s) to block {$block->id}.");
        return self::SUCCESS;
    }
}
