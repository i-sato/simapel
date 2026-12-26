<?php

namespace App\Http\Requests;

use App\Domain\Result\HeadCount;
use App\Domain\Result\ParticipantResult;
use App\Domain\Result\ResultStage;
use Illuminate\Foundation\Http\FormRequest;

/**
 * Hasil peserta. Aturan antarjumlah diperiksa di App\Domain\Result.
 */
final class ResultRequest extends FormRequest
{
    /**
     * @return array<string, list<string>>
     */
    public function rules(): array
    {
        $number = ['nullable', 'integer', 'min:0', 'max:'.HeadCount::MAX];
        $rules = ['totals_only' => ['sometimes', 'boolean'], 'certified' => $number, 'competent' => $number];

        foreach (ResultStage::cases() as $stage) {
            foreach (['male', 'female', 'total'] as $column) {
                $rules["{$stage->value}_{$column}"] = $number;
            }
        }

        return $rules;
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        $attributes = ['certified' => 'sertifikasi', 'competent' => 'kompeten'];

        foreach (ResultStage::cases() as $stage) {
            $label = mb_strtolower($stage->label());
            $attributes += ["{$stage->value}_male" => "{$label} L", "{$stage->value}_female" => "{$label} P", "{$stage->value}_total" => "total {$label}"];
        }

        return $attributes;
    }

    public function toResult(): ParticipantResult
    {
        return new ParticipantResult(
            $this->boolean('totals_only'),
            $this->headCount(ResultStage::Registered),
            $this->headCount(ResultStage::Accepted),
            $this->headCount(ResultStage::Onboarded),
            $this->headCount(ResultStage::Passed),
            $this->number('certified'),
            $this->number('competent'),
        );
    }

    private function headCount(ResultStage $stage): HeadCount
    {
        return $this->boolean('totals_only')
            ? HeadCount::totalOnly($this->number("{$stage->value}_total"), $stage)
            : HeadCount::split($this->number("{$stage->value}_male"), $this->number("{$stage->value}_female"), $stage);
    }

    private function number(string $field): ?int
    {
        return $this->filled($field) ? $this->integer($field) : null;
    }
}
