<div x-data="toasts" x-on:notify.window="push($event.detail[0] ?? $event.detail)" @if(session('toast')) x-init="push({{ Js::from(session('toast')) }})" @endif role="status" class="pointer-events-none fixed right-4 bottom-20 left-4 z-50 flex flex-col items-end gap-3 md:right-8 md:bottom-7 md:left-auto md:w-[360px]">
    <template x-for="toast in list" :key="toast.id">
        <div x-transition class="border-line bg-bg pointer-events-auto flex w-full items-center gap-3 rounded-xl border py-2.5 pr-3 pl-3 shadow-[0_6px_20px_rgba(23,31,38,.14)]">
            <img :src="{ success: '{{ asset('images/mascot/head-happy.svg') }}', info: '{{ asset('images/mascot/head.svg') }}' }[toast.type] ?? '{{ asset('images/mascot/head-worried.svg') }}'" alt="" width="36" height="30">
            <span x-text="toast.message" class="flex-1 font-medium"></span>
            <button x-show="toast.action" type="button" x-text="toast.action?.label" x-on:click="act(toast)" class="btn btn-text"></button>
            <button x-show="!toast.action" type="button" x-on:click="remove(toast.id)" aria-label="{{ __('ui.close') }}" class="text-muted hover:bg-track grid size-8 place-items-center rounded-lg"><x-ui.icon name="close" size="16" /></button>
        </div>
    </template>
</div>
