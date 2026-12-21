<x-ui.confirm :title="__('ui.delete_title', ['name' => $client_to_delete->name])" action="confirmDelete" :button="__('timer.delete_client')">
    {{ __('ui.delete_client_text', ['projects' => trans_choice('ui.projects_count', $client_to_delete->projects()->count()), 'time' => $time]) }}
</x-ui.confirm>
