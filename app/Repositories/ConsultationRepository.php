<?php

namespace App\Repositories;

use App\Models\StorageItem;

class ConsultationRepository
{
    public function findConsultation($id)
    {
        return StorageItem::ofType('consultation_requests')
            ->whereId($id)
            ->first();
    }

    public function getConsultations()
    {
        return StorageItem::ofType('consultation_requests')
            ->orderByDesc('id')
            ->paginate(30);
    }

    public function storeConsultation($request)
    {
        $cr = new StorageItem();
        $cr->type = 'consultation_requests';
        $cr->setProps([
            'name'              => $request->name,
            'organisation'      => $request->organisation,
            'email'             => $request->email,
            'phone'             => $request->phone,
            'inquiry_type'      => $request->inquiry_type,
            'description'       => $request->description,
            'preferred_date'    => $request->preferred_date,
            'preferred_time'    => $request->preferred_time,
            'language'          => $request->language,
            'ip'                => $request->ip(),
        ]);
        $cr->save();
    }
}
