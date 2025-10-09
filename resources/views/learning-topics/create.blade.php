<!--<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-2xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Add New Topic') }}
        </h2>
    </x-slot>

    <div class="max-w-3xl mx-auto">
        <form action="{{ route('learning-topics.store') }}" method="POST" class="card bg-base-100 shadow-md p-6 space-y-4">
            @csrf

            <div>
                <label class="label font-medium">Title</label>
                <input type="text" name="title" class="input input-bordered w-full" required>
            </div>

            <div>
                <label class="label font-medium">Category</label>
                <input type="text" name="category" class="input input-bordered w-full">
            </div>

            <div>
                <label class="label font-medium">Description</label>
                <textarea name="description" class="textarea textarea-bordered w-full"></textarea>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="label font-medium">Status</label>
                    <select name="status" class="select select-bordered w-full">
                        <option value="planned">Planned</option>
                        <option value="learning">Learning</option>
                        <option value="completed">Completed</option>
                    </select>
                </div>

                <div>
                    <label class="label font-medium">Progress (%)</label>
                    <input type="number" name="progress" class="input input-bordered w-full" min="0" max="100">
                </div>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="label font-medium">Start Date</label>
                    <input type="date" name="start_date" class="input input-bordered w-full">
                </div>
                <div>
                    <label class="label font-medium">End Date</label>
                    <input type="date" name="end_date" class="input input-bordered w-full">
                </div>
            </div>

            <div class="flex justify-end">
                <button type="submit" class="btn btn-primary">Save Topic</button>
            </div>
        </form>
    </div>
</x-app-layout>-->

    