<?php

namespace App\Actions;

use App\Models\ExamResult;
use App\Models\User;
use App\Services\AuditLogger;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class CorrectExamResult
{
    public function __construct(private AuditLogger $audit) {}

    public function handle(User $actor, ExamResult $result, string $score, string $reason): ExamResult
    {
        if (! $actor->hasPermission('results.correct')) {
            throw new AuthorizationException;
        }
        if (trim($reason) === '') {
            throw new InvalidArgumentException('A correction reason is required.');
        }

        return DB::transaction(function () use ($actor, $result, $score, $reason) {
            $locked = ExamResult::query()->lockForUpdate()->findOrFail($result->getKey());
            $old = $locked->score;
            $locked->applyCorrection($score);
            $locked->corrections()->create([
                'old_score' => $old,
                'new_score' => $score,
                'reason' => $reason,
                'corrected_by' => $actor->getKey(),
            ]);
            $this->audit->record($actor, 'result.corrected', $locked, ['score' => $old], ['score' => $score], $reason);

            return $locked;
        });
    }
}
