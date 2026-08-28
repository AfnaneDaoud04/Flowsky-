<x-app-layout>
    <x-slot name="header">
         <x-back-link :fallback="route('tasks.show', $task)" />
        <h2 class="font-semibold text-xl text-gray-800 dark:text-white leading-tight">
            Modifier la tâche — {{ $project->name }}
        </h2>
    </x-slot>

    <div class="py-6 max-w-xl mx-auto px-4">
        <form method="POST" action="{{ route('tasks.update', $task) }}"
              class="bg-white dark:bg-slate-800 rounded-lg shadow-sm p-6">
            @csrf
            @method('PUT')

            <div class="mb-4">
                <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1">Titre</label>
                <input type="text" name="title" value="{{ old('title', $task->title) }}"
                       class="w-full border-slate-300 rounded-lg">
                @error('title')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4">
                <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1">Description</label>
                <textarea name="description" rows="3"
                          class="w-full border-slate-300 rounded-lg">{{ old('description', $task->description) }}</textarea>
            </div>

            <div class="mb-4">
                <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1">Priorité</label>
                <select name="priority" class="w-full border-slate-300 rounded-lg">
                    <option value="low" @selected(old('priority', $task->priority) === 'low')>Basse</option>
                    <option value="medium" @selected(old('priority', $task->priority) === 'medium')>Moyenne</option>
                    <option value="high" @selected(old('priority', $task->priority) === 'high')>Haute</option>
                    <option value="critical" @selected(old('priority', $task->priority) === 'critical')>Critique</option>
                </select>
            </div>

            <div class="mb-4">
                <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1">Échéance</label>
                <input type="date" name="due_date"
                       value="{{ old('due_date', $task->due_date?->format('Y-m-d')) }}"
                       class="w-full border-slate-300 rounded-lg">
            </div>

            <div class="mb-6">
                <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1">Assigner à</label>
                <select name="assignees[]" multiple class="w-full border-slate-300 rounded-lg h-32">
                    @foreach($contributors as $contributor)
                        <option value="{{ $contributor->id }}"
                            @selected(collect(old('assignees', $task->assignees->pluck('id')->toArray()))->contains($contributor->id))>
                            {{ $contributor->name }} ({{ $contributor->pivot->role }})
                        </option>
                    @endforeach
                </select>
                <p class="text-xs text-slate-400 mt-1">Maintiens Ctrl (ou Cmd) pour sélectionner plusieurs membres.</p>
                @error('assignees')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex gap-2">
                <a href="{{ route('projects.show', $project) }}"
                   class="px-4 py-2 border border-slate-300 dark:border-slate-600 text-slate-700 dark:text-white rounded-lg text-sm font-medium">
                    Annuler
                </a>
                <button type="submit"
                        class="bg-brand hover:bg-brand-dark text-white px-4 py-2 rounded-lg text-sm font-medium">
                    Enregistrer les modifications
                </button>
            </div>
        </form>

        @can('delete', $task)
            <form method="POST" action="{{ route('tasks.destroy', $task) }}"
                  class="mt-4"
                  onsubmit="return confirm('Supprimer définitivement cette tâche ? Cette action est irréversible.');">
                @csrf
                @method('DELETE')
                <button type="submit" class="text-red-600 hover:text-red-700 text-sm font-medium">
                    Supprimer cette tâche
                </button>
            </form>
        @endcan
    </div>
</x-app-layout>