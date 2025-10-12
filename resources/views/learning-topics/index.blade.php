<x-app-layout>
    <div x-data="{ 
        editingTopic: null,
        openEditModal(topic) {
            this.editingTopic = JSON.parse(JSON.stringify(JSON.parse(topic)));
            $dispatch('open-modal', 'edit-topic-modal');
        }
    }">
    {{-- Page Header --}}
    <x-slot name="header">
        <h2 class="font-semibold text-2xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Learning Topics') }}
        </h2>
    </x-slot>

    {{-- Main Container --}}
    <div class="max-w-7xl mx-auto py-8 px-4 sm:px-6 lg:px-8">

        {{-- Header Row --}}
        <div class="flex flex-col sm:flex-row justify-between sm:items-center gap-4 mb-6">
            <div class="w-full sm:w-auto flex flex-col justify-start">
                <h2 class="text-xl font-semibold text-gray-800 dark:text-gray-100">
                    Your Learning Topics
                </h2>
                <p class="text-sm text-gray-500 dark:text-gray-300">
                    Track your learning progress and stay consistent 🌱
                </p>
            </div>
            <div class="w-full sm:w-auto flex justify-end">
                <x-secondary-button 
                    x-data 
                    @click.prevent="$dispatch('open-modal', 'add-topic-modal')">
                    + Add New Topic
                </x-secondary-button>    
            </div>            
        </div>

        {{-- Flash Message --}}
        @if(session('success'))
            <div class="alert alert-success shadow mb-5">
                {{ session('success') }}
            </div>
        @endif

        {{-- Topics List --}}
        @if($learning_topics->isEmpty())
            <div class="text-center py-16 rounded-xl bg-gray-100 dark:bg-gray-800 border border-dashed border-gray-500 dark:border-gray-300">
                <h3 class="text-lg font-medium text-gray-700 dark:text-gray-300 mb-2">No topics added yet</h3>
                <p class="text-gray-500 dark:text-gray-400 mb-4">Start your learning journey by adding your first topic!</p>
                <x-secondary-button
                    size="sm" 
                    x-data 
                    @click.prevent="$dispatch('open-modal', 'add-topic-modal')">
                    + Add Topic
                </x-secondary-button>
            </div>
        @else
            <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                @foreach($learning_topics as $learning_topic)
                    <div class="card bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 shadow-sm hover:shadow-md transition duration-200">
                        <div class="card-body p-5 flex flex-col justify-between">
                            <div>
                                <h3 class="card-title text-lg font-semibold text-gray-800 dark:text-gray-100 mb-1">
                                    {{ $learning_topic->title }}
                                </h3>

                                <p class="text-sm text-gray-500 dark:text-gray-400 mb-2">
                                    {{ $learning_topic->category ?? 'Uncategorized' }}
                                </p>

                                <p class="text-sm text-gray-600 dark:text-gray-300 leading-relaxed">
                                    {{ Str::limit($learning_topic->description, 120) }}
                                </p>
                            </div>

                            <div class="mt-4 flex items-center justify-between">
                                <span class="text-xs text-gray-500 dark:text-gray-400">
                                    Progress:
                                    <span class="font-medium">{{ $learning_topic->progress }}</span>
                                </span>

                                <div class="flex items-center gap-2">
                                    <x-secondary-button
                                        size="sm"
                                        @click.prevent="openEditModal('{{ $learning_topic->toJson() }}')">
                                            Edit
                                    </x-secondary-button>
                                    <form action="{{ route('learning-topics.destroy', $learning_topic->id) }}" method="POST"
                                          onsubmit="return confirm('Are you sure you want to delete this topic?');">
                                        @csrf
                                        @method('DELETE')
                                        <x-danger-button type="submit" size="sm">
                                            Delete
                                        </x-danger-button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>

    <x-modal name="add-topic-modal" :show="false" maxWidth="2xl">
        @include('learning-topics.partials.create-form')
    </x-modal>

    <x-modal name="edit-topic-modal" :show="false" maxWidth="2xl">
        @include('learning-topics.partials.edit-form')
    </x-modal>
    </div>
</x-app-layout>
