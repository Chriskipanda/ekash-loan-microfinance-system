<?php

namespace App\Imports;

use App\Models\Member;
use App\Models\Workstation;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class MembersImport implements ToModel, WithHeadingRow
{
    public function model(array $row)
    {
        // 1. Skip rows that don't have a name
        if (empty($row['jina_la_mteja'])) {
            return null;
        }

        // 2. Find or create the Workstation automatically
        $workstation = Workstation::firstOrCreate([
            'name' => $row['kituo_cha_kazi'] ?? 'GENERAL'
        ]);

        // 3. Create the Member linked to that workstation
        return new Member([
            'workstation_id' => $workstation->id,
            'full_name'      => $row['jina_la_mteja'],
            'phone_number'   => $row['cm_no'] ?? null,
            'check_number'   => $row['cno'] ?? null,
        ]);
    }
}