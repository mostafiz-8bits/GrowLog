<form 
    method="POST" 
    x-data="{ editingTopic: $store.topics.current }" 
    x-bind:action="`/learning-topics/${editingTopic.id}`"
    class="p-6 space-y-5"
>

    @csrf
    @method('PUT')

    <h2 class="text-lg font-semibold text-gray-800 dark:text-gray-100">
        Edit Learning Topic
    </h2>

    <div>
        {{-- Title --}}
        <div>
            <x-input-label for="title" :value="__('Title')" />
            <x-text-input 
                id="title" 
                name="title" 
                type="text"
                class="mt-1 block"
                x-model="editingTopic.title"
                required
            />
            <x-input-error :messages="$errors->get('title')" class="mt-2" />
        </div>

        {{-- Description --}}
        <div>
            <x-input-label for="description" :value="__('Description')" />
            <x-textarea 
                id="description"
                name="description"
                class="block mt-1"
                x-model="editingTopic.description"
            />
        </div>

        {{-- Category & Progress --}}
        <div class="flex flex-col sm:flex-row gap-4">
            <div class="flex-1">
                <x-input-label for="category" :value="__('Category')" />
                <x-text-input 
                    id="category" 
                    name="category" 
                    type="text" 
                    class="mt-1 block"
                    x-model="editingTopic.category"
                />
            </div>

            <div class="flex-1">
                <x-input-label for="progress" :value="__('Progress')" />
                <x-select 
                    id="progress"
                    name="progress"
                    :options="[
                        'Not Started' => 'Not Started',
                        'In Progress' => 'In Progress',
                        'Completed' => 'Completed',
                    ]"
                    x-bind:selected="editingTopic.progress"
                    class="mt-1 block w-full"
                    x-model="editingTopic.progress"
                />
            </div>
        </div>

        {{-- Resource Link --}}
        <div>
            <x-input-label for="resource_link" :value="__('Resource Link')" />
            <x-text-input 
                id="resource_link" 
                name="resource_link" 
                type="url"
                class="mt-1 block"
                x-model="editingTopic.resource_link"
            />
        </div>

        {{-- Buttons --}}
        <div class="flex justify-end gap-3 pt-3">
            <x-secondary-button 
                @click="
                    $dispatch('close-modal', 'edit-topic-modal');
                    editingTopic = null;
                ">
                Cancel
            </x-secondary-button>

            <x-primary-button>
                Update
            </x-primary-button>
        </div>
    </div>
</form>
