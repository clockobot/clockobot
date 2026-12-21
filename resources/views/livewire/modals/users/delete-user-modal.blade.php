<x-ui.confirm :title="__('ui.delete_title', ['name' => $user_to_delete->name])" action="confirmDelete" :button="__('timer.delete_user')">
    {{ __('ui.delete_user_text', ['time' => $time]) }}
</x-ui.confirm>
