<div class="contents">
    <x-ui.heading :title="__('timer.reporting')">
        <x-ui.button variant="main" wire:click="export" wire:loading.attr="disabled" wire:target="export">{{ __('ui.export_excel') }}</x-ui.button>
    </x-ui.heading>

    <div class="flex flex-wrap items-center gap-2.5">
        <div class="flex items-center gap-2">
            <input type="date" wire:model.live="start_date" max="{{ $end_date }}" aria-label="{{ __('timer.date_start') }}" class="chip">
            <span aria-hidden="true" class="text-muted">{{ __('ui.to') }}</span>
            <input type="date" wire:model.live="end_date" min="{{ $start_date }}" aria-label="{{ __('timer.date_end') }}" class="chip">
        </div>
        <select wire:model.live="client_id" aria-label="{{ __('timer.client') }}" class="chip">
            <option value="">{{ __('ui.all_clients') }}</option>
            @foreach($this->clients as $client)<option value="{{ $client->id }}">{{ $client->name }}</option>@endforeach
        </select>
        <select wire:model.live="project_id" aria-label="{{ __('timer.project') }}" class="chip">
            <option value="">{{ __('ui.all_projects') }}</option>
            @foreach($this->projects as $project)<option value="{{ $project->id }}">{{ $project->title }}</option>@endforeach
        </select>
        @if(Auth::user()->is_admin)
            <select wire:model.live="user_id" aria-label="{{ __('timer.user') }}" class="chip">
                <option value="">{{ __('ui.whole_team') }}</option>
                @foreach($this->users as $user)<option value="{{ $user->id }}">{{ $user->name }}</option>@endforeach
            </select>
        @endif
        <x-ui.button variant="text" wire:click="resetData">{{ __('timer.reset') }}</x-ui.button>
    </div>

    <dl class="flex flex-wrap gap-x-16 gap-y-5">
        @foreach([[$this->totals->total, __('ui.in_total')], [$this->totals->billable, __('ui.billable_plural')], [$this->totals->free, __('ui.non_billable_plural')]] as [$minutes, $label])
            <div class="flex flex-col-reverse gap-0.5"><dt class="text-muted">{{ $label }}</dt><dd class="font-display text-[26px] leading-tight font-medium tracking-[-.01em] md:text-[32px]">{{ format_minutes($minutes) }}</dd></div>
        @endforeach
    </dl>

    <section class="flex flex-col gap-1.5">
        <div class="border-line flex gap-x-[22px] overflow-x-auto border-b">
            @foreach(App\Livewire\Reporting\ReportingIndex::GROUPS as $value)
                @continue($value === 'user' && ! Auth::user()->is_admin)
                <button type="button" wire:click="$set('group', '{{ $value }}')" aria-pressed="{{ $group === $value ? 'true' : 'false' }}" class="min-h-[42px] border-b-2 text-[14.5px] whitespace-nowrap {{ $group === $value ? 'border-app-deep font-semibold' : 'text-muted border-transparent font-medium' }}">{{ __('ui.group_'.$value) }}</button>
            @endforeach
        </div>

        @if($this->time_entries->isEmpty())
            <x-ui.empty :title="__('timer.no_entry')">{{ __('ui.try_other_filters') }}</x-ui.empty>
        @elseif($group === 'entries')
            <ul>
                @foreach($this->time_entries as $entry)
                    <li wire:key="entry-{{ $entry->id }}" class="row-line flex flex-wrap items-center gap-x-6 py-2">
                        <div class="flex min-w-0 flex-[999_1_300px] items-center gap-3">
                            @if(Auth::user()->is_admin)<x-ui.avatar :user="$entry->user" />@endif
                            <div class="min-w-0"><x-ui.entry :entry="$entry" /></div>
                        </div>
                        <div class="flex flex-[1_1_460px] items-center gap-4 max-md:flex-[1_1_100%]">
                            <span class="min-w-0 flex-1 truncate">{{ $entry->work_type->title }}</span>
                            <span class="text-muted w-40 whitespace-nowrap max-md:w-auto">{{ $entry->start->isoFormat('D MMMM, HH:mm') }}</span>
                            <span class="font-display w-20 text-right text-base font-semibold whitespace-nowrap max-md:w-auto">{{ format_minutes($entry->minutes()) }}</span>
                            <div class="w-10"><x-ui.entry-menu :entry="$entry" /></div>
                        </div>
                    </li>
                @endforeach
            </ul>
        @else
            @php $largest = max(1, $this->rows->max('total')); @endphp
            <table class="tbl">
                <thead>
                    <tr>
                        <th scope="col" class="w-[24%]">{{ __('timer.'.$group) }}</th>
                        <th scope="col" class="max-md:hidden">{{ __('ui.split') }}</th>
                        <th scope="col" class="num w-32 max-md:hidden">{{ __('timer.billable') }}</th>
                        <th scope="col" class="num w-36 max-md:hidden">{{ __('ui.non_billable_short') }}</th>
                        <th scope="col" class="num w-28">{{ __('timer.total') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($this->rows as $row)
                        <tr wire:key="{{ $group }}-{{ $row->id }}">
                            <th scope="row" class="!py-[13px] !font-semibold">
                                {{ $row->label }}
                                <div aria-hidden="true" class="bg-track mt-2 h-[5px] overflow-hidden rounded-full md:hidden"><div class="bg-app h-full" style="width:{{ round($row->total / $largest * 100, 1) }}%"></div></div>
                            </th>
                            <td class="max-md:hidden">
                                <div aria-hidden="true" class="flex h-3 gap-0.5">
                                    <div class="bg-app rounded-[3px]" style="width:{{ round($row->billable / $largest * 100, 1) }}%"></div>
                                    <div class="bg-free rounded-[3px]" style="width:{{ round($row->free / $largest * 100, 1) }}%"></div>
                                </div>
                            </td>
                            <td class="num text-muted max-md:hidden">{{ format_minutes($row->billable) }}</td>
                            <td class="num text-muted max-md:hidden">{{ format_minutes($row->free) }}</td>
                            <td class="num font-display text-base !font-semibold">{{ format_minutes($row->total) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </section>
</div>
