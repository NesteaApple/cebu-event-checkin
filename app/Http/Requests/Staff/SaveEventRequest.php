<?php

namespace App\Http\Requests\Staff;

use App\Models\Event;
use Carbon\Carbon;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SaveEventRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth('staff')->check();
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'min:3', 'max:150'],
            'code_prefix' => ['nullable', 'string', 'alpha_num', 'max:6'],
            'description' => ['required', 'string', 'min:10', 'max:2000'],
            'venue' => ['required', 'string', 'min:3', 'max:200'],
            'event_date' => ['required', 'date_format:Y-m-d'],
            'start_time' => ['required', 'date_format:H:i'],
            'end_time' => ['required', 'date_format:H:i'],
            'capacity' => ['required', 'integer', 'min:1', 'max:100000'],
            'status' => ['required', Rule::in([
                Event::STATUS_DRAFT,
                Event::STATUS_PUBLISHED,
                Event::STATUS_CLOSED,
            ])],
        ];
    }

    public function withValidator($validator): void
    {
        $validator->after(function ($validator) {
            if ($validator->errors()->hasAny(['event_date', 'start_time', 'end_time'])) {
                return;
            }

            $startsAt = $this->startsAtCarbon();
            $endsAt = $this->endsAtCarbon();

            if ($endsAt->lte($startsAt)) {
                $validator->errors()->add('end_time', 'End time must be after start time.');
            }

            /** @var ?Event $event */
            $event = $this->route('event');
            if ($event instanceof Event && ! $validator->errors()->has('capacity')) {
                $registeredCount = $event->activeCount();
                if ((int) $this->input('capacity') < $registeredCount) {
                    $validator->errors()->add(
                        'capacity',
                        "Capacity cannot be lower than the {$registeredCount} attendees already registered."
                    );
                }
            }
        });
    }

    public function startsAtCarbon(): Carbon
    {
        return Carbon::createFromFormat(
            'Y-m-d H:i',
            $this->input('event_date').' '.$this->input('start_time'),
            'Asia/Manila'
        );
    }

    public function endsAtCarbon(): Carbon
    {
        return Carbon::createFromFormat(
            'Y-m-d H:i',
            $this->input('event_date').' '.$this->input('end_time'),
            'Asia/Manila'
        );
    }

    public function derivedPrefix(): string
    {
        $explicit = strtoupper(preg_replace('/[^A-Za-z0-9]/', '', (string) $this->input('code_prefix', '')));
        if ($explicit !== '') {
            return substr($explicit, 0, 6);
        }

        $words = preg_split('/\s+/', trim((string) $this->input('title')));
        $initials = '';
        foreach ($words as $word) {
            $clean = preg_replace('/[^A-Za-z0-9]/', '', $word);
            if ($clean !== '') {
                $initials .= strtoupper($clean[0]);
            }
        }

        $prefix = substr($initials, 0, 4);

        return $prefix !== '' ? $prefix : 'EVT';
    }
}
