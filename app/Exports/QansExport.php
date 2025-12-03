<?php

namespace App\Exports;

use App\Models\Qansjson;
use App\Models\Ques;
use App\Models\Ouser;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;


class QansExport implements FromCollection, WithHeadings, WithMapping
{
    protected $latestIds;

    public function __construct()
    {
        // Get latest answer IDs for each user
        $this->latestIds = Qansjson::selectRaw('MAX(id) as id')
            ->groupBy('user_id')
            ->pluck('id');
    }

    public function collection()
    {
        return Qansjson::with('user')->whereIn('id', $this->latestIds)->get();
    }

    public function headings(): array
    {
        $questionList = Ques::orderBy('qid')->get();
        $titleQues = $questionList->pluck('qbang')->toArray(); // বাংলা প্রশ্ন
        return array_merge(['User ID','User Name','Lang Type','Answered By'], $titleQues);
    }

    public function map($row): array
    {
        $ansArray = json_decode($row->ansjson, true);
        $ansList = [];

        if(is_array($ansArray)) {
            foreach($ansArray as $ans) {
                $ansList[] = is_array($ans[1]) ? implode(", ", $ans[1]) : $ans[1];
            }
        }

        return [
            $row->user_id,
            optional($row->user)->fulname ?? '',
            $row->langtype,
            $row->ansby,
        ] + $ansList;
    }
}
