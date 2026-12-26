{{-- Penyaring akademi, wilayah, dan mode. --}}
@use(App\Domain\Execution\DeliveryMode)
@use(App\Domain\Shared\WorkRegion)
@foreach ([
    'akademi' => ['Akademi', $filter->academies->mapWithKeys(fn ($academy) => [$academy->id => $academy->code])],
    'wilayah' => ['Wilayah', collect(WorkRegion::cases())->mapWithKeys(fn ($option) => [$option->value => $option->label()])],
    'mode' => ['Mode', collect(DeliveryMode::cases())->mapWithKeys(fn ($option) => [$option->value => $option->label()])],
] as $name => [$label, $options])
    <x-select-field :name="$name" :label="$label" :value="(string) ($filter->query()[$name] ?? '')" :options="$options" placeholder="Semua" />
@endforeach
