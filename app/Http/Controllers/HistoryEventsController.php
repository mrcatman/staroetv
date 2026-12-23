<?php

namespace App\Http\Controllers;

use App\Constants\Actions;
use App\Helpers\ActionsLogHelper;
use App\Helpers\PermissionsHelper;
use App\Helpers\ViewsHelper;
use App\Models\HistoryEvent;
use App\Models\HistoryEventBlock;
use Carbon\Carbon;

class HistoryEventsController extends Controller
{

    public function add()
    {
        if (!PermissionsHelper::allows('historyown') && !PermissionsHelper::allows('history')) {
            return redirect('/');
        }

        return view("pages.events.form", [
            'event' => null,
        ]);
    }


    public function save()
    {
        if (!PermissionsHelper::allows('historyown') && !PermissionsHelper::allows('history')) {
            return [
                'status' => 0,
                'text' => 'Ошибка доступа'
            ];
        }
        $event = new HistoryEvent();
        if (!PermissionsHelper::allows('historyapprove')) {
            $event->pending = true;
        }
        return $this->fillData($event);
    }


    public function edit($id)
    {
        $event = HistoryEvent::find($id);
        if (!$event || !$event->can_edit) {
            return redirect('/');
        }
        foreach ($event->blocks as $block) {
            $block->loadRecords();
        }
        return view("pages.events.form", [
            'event' => $event,
        ]);
    }

    public function update($id)
    {
        $event = HistoryEvent::find($id);
        if (!$event || !$event->can_edit) {
            return [
                'status' => 0,
                'text' => 'Ошибка доступа'
            ];
        }
        return $this->fillData($event);
    }

    public function delete()
    {
        $event = HistoryEvent::find(request()->input('id'));
        if (!$event || !$event->can_edit) {
            return [
                'status' => 0,
                'text' => 'Ошибка доступа'
            ];
        }

        ActionsLogHelper::create($event, Actions::Delete);

        return [
            'status' => 1,
            'text' => 'Удалено',
            'redirect_to' => route('index')
        ];
    }

    private function fillData(HistoryEvent $event)
    {
        // HistoryEvent::where('id', '>', '0')->delete();
        //HistoryEventBlock::where('id', '>', '0')->delete();
        $data = request()->validate([
            'title' => 'required|min:1',
            'short_description' => 'sometimes',
            'url' => 'sometimes',
            'description' => 'sometimes',
            'date' => 'sometimes',
            'date_end' => 'sometimes',
            'cover_id' => 'sometimes',
            'unsorted' => 'sometimes|boolean',
        ]);
        $event->user_id = auth()->user()->id;
        $event->fill($data);

        $event->date = Carbon::parse($data['date']);
        if (isset($data['date_end'])) {
            $event->date_end = Carbon::parse($data['date_end']);
        }

        ActionsLogHelper::create($event, $event->id ? Actions::Update : Actions::Create);

        $blocks = json_decode(request()->input('records'));
        $index = 0;
        $old_block_ids = $event->blocks->pluck('id');
        $new_block_ids = collect([]);
        foreach ($blocks as $block) {
            if (!isset($block->id)) {
                $event_block = new HistoryEventBlock([
                    'event_id' => $event->id,
                ]);
            } else {
                $event_block = HistoryEventBlock::find($block->id);
            }
            $event_block->order = $index;
            $event_block->video_ids = isset($block->records) ? $block->records : [];
            $event_block->description = $block->description;
            $event_block->save();
            $index++;
            $new_block_ids->push($event_block->id);
        }
        $blocks_to_delete = $old_block_ids->diff($new_block_ids);
        HistoryEventBlock::whereIn('id', $blocks_to_delete)->delete();

        return [
            'status' => 1,
            'text' => $event->pending ? 'Добавлено. Подборка появится на сайте после премодерации' : 'Добавлено',
            'redirect_to' => route('events.show', $event)
        ];
    }

    public function show($url)
    {
        $event = HistoryEvent::where(['url' => $url])->first();
        if (!$event) {
            $event = HistoryEvent::find($url);
        }
        if (!$event) {
            return redirect(route('index'));
        }
        ViewsHelper::increment($event, 'events');

        $selected_block = null;
        $ids = [];

        if ($event->unsorted) {
            if (request()->has('category')) {
                $selected_block = $event->blocks->where('id', request()->input('category'))->first();
            }
            $ids = $selected_block ? $selected_block->getRecordIds() : $event->getRecordIds();
        } else {
            foreach ($event->blocks as $block) {
                $block->loadRecords();
            }
        }

        $records_conditions = [
            'show_years' => true,
            'id_in' => $ids
        ];

        return view("pages.events.show", [
            'event' => $event,
            'block' => $selected_block,
            'records_conditions' => $records_conditions,
        ]);
    }

    public function approve()
    {
        $event = HistoryEvent::find(request()->input('id'));
        if (!$event) {
            return [
                'status' => 0,
                'text' => 'Подборка не найдена'
            ];
        }
        $can_approve = PermissionsHelper::allows('historyapprove');
        if ($can_approve) {
            $status = request()->input('status', !$event->pending);
            $event->pending = $status;
            $event->save();
            return [
                'status' => 1,
                'data' => [
                    'approved' => !$status
                ]
            ];
        } else {
            return [
                'status' => 0,
                'text' => 'Ошибка доступа'
            ];
        }
    }

    public function index()
    {
        $events = HistoryEvent::approved()->orderBy('id', 'desc');
        $page = request()->input('page', 1);
        $big_event = null;
        if ($page == 1) {
            $big_event = HistoryEvent::approved()->orderBy('id', 'desc')->first();
            $events = $events->where('id', '!=', $big_event->id);
        }
        $events = $events->paginate(24);
        $can_add = PermissionsHelper::allows('historyown');

        return view("pages.events.index", [
            'big_event' => $big_event,
            'page' => $page,
            'can_add' => $can_add,
            'events' => $events,
        ]);
    }

}
