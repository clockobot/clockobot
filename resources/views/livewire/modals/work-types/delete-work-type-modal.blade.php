<x-ui.confirm :title="__('ui.delete_title', ['name' => $work_type_to_delete->title])" action="confirmDelete" :button="__('timer.delete_work_type')">
    {{ __('ui.delete_work_type_text', ['time' => $time]) }}
</x-ui.confirm>
