<?php

namespace App\Console\Commands;

use App\Models\HistoryEventBlock;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class AddEventRecords extends Command
{
    protected $signature = 'events:add-records {ids : Comma-separated record IDs}';

    public function handle(): int
    {
        $ids = array_map('trim', explode(',', $this->argument('ids')));

        $blocks = HistoryEventBlock::join('events', 'events.id', '=', 'events_videos.event_id')
            ->orderBy('events.title')
            ->orderBy('events_videos.order')
            ->get(['events_videos.id', 'events.title', 'events_videos.order', 'events_videos.description'])
            ->keyBy('id');

        if ($blocks->isEmpty()) {
            $this->error('No history event blocks found.');
            return self::FAILURE;
        }

        $this->table(['ID', 'Event', 'Block', 'Description'], $blocks->map(fn ($block) => [
            $block->id, $block->title, $block->order + 1, Str::limit(strip_tags($block->description ?? ''), 60),
        ])->all());
        $blockId = $this->ask('Which block should receive the videos? Enter its ID');
        if (!$blocks->has($blockId)) {
            $this->error('Invalid block ID.');
            return self::INVALID;
        }

        $added = DB::transaction(function () use ($blockId, $ids) {
            $block = HistoryEventBlock::lockForUpdate()->findOrFail($blockId);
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

        $this->info("Added {$added} record(s) to block {$blockId}.");
        return self::SUCCESS;
    }
}
