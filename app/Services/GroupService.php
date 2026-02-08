<?php

namespace App\Services;

use App\Models\Career;
use App\Models\Shift;
use App\Models\Grade;
use App\Models\GroupCounter;
use Illuminate\Support\Facades\DB;

class GroupService
{
    private function two(int $n): string
    {
        return str_pad((string)$n, 2, '0', STR_PAD_LEFT);
    }

    public function preview(int $careerId, int $shiftId, int $gradeId): array
    {
        $counter = GroupCounter::firstOrCreate(
            ['career_id'=>$careerId, 'shift_id'=>$shiftId, 'grade_id'=>$gradeId],
            ['next_slot'=>1, 'active'=>1]
        );

        $career = Career::findOrFail($careerId);
        $shift  = Shift::findOrFail($shiftId);
        $grade  = Grade::findOrFail($gradeId);

        $abbr = $career->abbr;
        $grade2 = $this->two((int)$grade->grade);
        $shiftCode = $shift->code;

        $codes = [];
        for ($slot=1; $slot<=3; $slot++) {
            $codes[] = $abbr.$grade2.$this->two($slot).'-'.$shiftCode;
        }

        $next = (int)$counter->next_slot;
        $next = max(1, min(3, $next));

        return [
            'next_slot' => $next,
            'current_code' => $codes[$next-1],
            'codes' => $codes,
            'active' => (int)$counter->active,
        ];
    }

    public function assign(int $careerId, int $shiftId, int $gradeId): string
    {
        return DB::transaction(function () use ($careerId, $shiftId, $gradeId) {

            GroupCounter::firstOrCreate(
                ['career_id'=>$careerId, 'shift_id'=>$shiftId, 'grade_id'=>$gradeId],
                ['next_slot'=>1, 'active'=>1]
            );

            $counter = GroupCounter::where([
                'career_id'=>$careerId, 'shift_id'=>$shiftId, 'grade_id'=>$gradeId
            ])->lockForUpdate()->firstOrFail();

            $career = Career::findOrFail($careerId);
            $shift  = Shift::findOrFail($shiftId);
            $grade  = Grade::findOrFail($gradeId);

            $abbr = $career->abbr;
            $grade2 = $this->two((int)$grade->grade);
            $shiftCode = $shift->code;

            $slot = (int)$counter->next_slot;
            $slot = max(1, min(3, $slot));

            $groupCode = $abbr.$grade2.$this->two($slot).'-'.$shiftCode;

            $counter->next_slot = ($slot % 3) + 1;
            $counter->active = 1;
            $counter->save();

            return $groupCode;
        });
    }
}
