<?php

namespace App\Models;
use App\Helpers\PermissionsHelper;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

class HistoryEvent extends Model {

    protected $guarded = [];
    protected $table = "events";
    protected $casts = [
        'unsorted' => 'boolean',
    ];

    public function getCanEditAttribute() {
        if (PermissionsHelper::allows("history")) {
            return true;
        }
        $user = auth()->user();
        if ($user) {
            return $this->user_id == $user->id && PermissionsHelper::allows("historyown");
        }
        return false;
    }

    public function blocks() {
        return $this->hasMany(HistoryEventBlock::class, 'event_id', 'id')->orderBy('order', 'asc');
    }

    public function getRecordIds() {
        $ids = [];
        foreach ($this->blocks as $block) {
            $ids = array_merge($ids, $block->getRecordIds());
        }
        return $ids;
    }

    public function getRecordsCountAttribute() {
        return $this->blocks->sum('records_count');
    }

    public function coverPicture() {
        return $this->hasOne(Picture::class, 'id', 'cover_id');
    }

    public function getDateFormattedAttribute() {
        return Carbon::parse($this->date)->format('d.m.Y');
    }

    public function getFullUrlAttribute() {
        return route('events.show', $this->url ?? $this->id);
    }

    public function scopeApproved($query) {
        if (!PermissionsHelper::allows('viapprove')) {
            $query->where(['pending' => false]);
        }
        return $query;
    }
}
