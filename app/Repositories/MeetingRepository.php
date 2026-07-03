<?php

namespace App\Repositories;

use App\Models\StorageItem;

class MeetingRepository
{
    public function findMeeting($id)
    {
        return StorageItem::ofType('meeting_requests')
            ->whereId($id)
            ->first();
    }

    public function getMeetings()
    {
        return StorageItem::ofType('meeting_requests')
            ->orderByDesc('id')
            ->paginate(30);
    }

    public function storeMeeting($request)
    {
        $mr = new StorageItem();
        $mr->type = 'meeting_requests';
        $mr->setProps([
            'name'              => $request->name,
            'organisation'      => $request->organisation,
            'email'             => $request->email,
            'meeting_type'      => $request->meeting_type,
            'topic'             => $request->topic,
            'details'           => $request->details,
            'preferred_date'    => $request->preferred_date,
            'preferred_time'    => $request->preferred_time,
            'duration'          => $request->duration,
            'ip'                => $request->ip(),
        ]);
        $mr->save();
    }
}
