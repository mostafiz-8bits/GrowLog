<form method="POST" action="{{ route('learning-topics.store') }}" class="p-6 space-y-5">
    @csrf

    <h2 class="text-lg font-semibold text-gray-800 dark:text-gray-100">
        Add New Learning Topic
    </h2>

    <div>
        <x-input-label for="title" :value="__('Title')" />
        <x-text-input id="title" name="title" type="text" class="mt-1 block" required />
        <x-input-error :messages="$errors->get('title')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="description" :value="__('Description')" />
        <x-textarea id="description" name="description" class="mt-1 block" rows="3"/>
        <x-input-error :messages="$errors->get('description')" class="mt-2" />
    </div>

    <div class="flex flex-col sm:flex-row gap-4">
        <div class="flex-1">
            <x-input-label for="category" :value="__('Category')" />
            <x-text-input id="category" name="category" type="text" class="mt-1 block" />
        </div>

        <div class="flex-1">
            <x-input-label for="progress" :value="__('Progress')" />
            <x-select 
                id="progress"
                name="progress"
                label="Status"
                :options="[
                    'Not Started' => 'Not Started',
                    'In Progress' => 'In Progress',
                    'Completed' => 'Completed',
                ]"
                :selected="old('progress', 'Not Started')"
                class="mt-1 block"
            />
        </div>
    </div>

    <div>
        <x-input-label for="resource_link" :value="__('Resource Link')" />
        <x-text-input id="resource_link" name="resource_link" type="url" class="mt-1 block" />
    </div>

    <div class="flex justify-end gap-3 pt-3">
        <x-secondary-button x-on:click="$dispatch('close-modal', 'add-topic-modal')">
            Cancel
        </x-secondary-button>

        <x-primary-button>
            Save Topic
        </x-primary-button>
    </div>
</form>
