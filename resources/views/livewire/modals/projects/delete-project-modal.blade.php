<x-ui.confirm :title="__('ui.delete_title', ['name' => $project_to_delete->title])" action="confirmDelete" :button="__('timer.delete_project')">
    {{ __('ui.delete_project_text', ['time' => $time]) }}
</x-ui.confirm>
