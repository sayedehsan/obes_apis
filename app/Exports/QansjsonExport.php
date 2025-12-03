<?php

namespace App\Exports;

use App\Models\Qansjson;
use App\Models\Ouser;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class QansjsonExport //implements FromCollection, WithHeadings
{
    public function collection()
    {
        // Get last answer entry for each user
        $latestIds = Qansjson::selectRaw('MAX(id) as id')->groupBy('user_id')->pluck('id');
        $lastJsons = Qansjson::whereIn('id', $latestIds)->get();

        $export = collect();
        foreach ($lastJsons as $json) {
            $user = Ouser::find($json->user_id);
            $export->push([
                'user_id' => $json->user_id,
                'user_name' => $user ? $user->fulname : '',
                'langtype' => $json->langtype,
                'ansby' => $json->ansby,
                'ansjson' => $json->ansjson,
            ]);
        }
        return $export;
    }

    public function headings(): array
    {
        return [
            'User ID',
            'User Name',
            'Lang Type',
            'Answered By',
            'Answers (JSON)',
        ];
    }
}
