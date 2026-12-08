<form method="POST" action="{{ route('vice_settings.unit_heads') }}">
    @csrf
    <fieldset class="rounded-lg border border-gray-200 p-4 dark:border-gray-700">
        <legend class="px-2 text-lg font-semibold text-gray-900 dark:text-white">Unit Heads</legend>
        <p class="mb-4 text-sm text-gray-600 dark:text-gray-400">
            Select the users who can be chosen as Unit Head approvers on project proposals.
        </p>

        @php
            $selectedIds = $errors->unitHeads->any() ? (array) old('unit_head_ids', []) : $unitHeadIds;
        @endphp

        <div class="max-h-64 space-y-2 overflow-y-auto">
            @forelse($availableUsers as $user)
                <label class="flex items-center gap-2 text-sm text-gray-900 dark:text-gray-200">
                    <input type="checkbox" name="unit_head_ids[]" value="{{ $user->id }}"
                           @checked(in_array($user->id, $selectedIds, true))
                           class="rounded border-gray-300 text-blue-600 focus:ring-blue-600 dark:border-gray-600 dark:bg-gray-700">
                    <span>
                        {{ $user->name }}@if($user->unit) ({{ $user->unit }})@endif
                        <span class="text-gray-600 dark:text-gray-400">{{ $user->email }}</span>
                    </span>
                </label>
            @empty
                <p class="text-sm text-gray-600 dark:text-gray-400">No users available.</p>
            @endforelse
        </div>

        @foreach($errors->unitHeads->all() as $message)
            <p class="mt-2 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
        @endforeach

        <button type="submit" class="mt-4 rounded-lg bg-blue-700 px-4 py-2 text-sm font-medium text-white hover:bg-blue-800 focus:ring-4 focus:ring-blue-300">
            Save Unit Heads
        </button>
    </fieldset>
</form>
