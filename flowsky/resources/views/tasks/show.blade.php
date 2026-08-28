<x-app-layout>
    <div class="max-w-3xl mx-auto py-8 px-4 space-y-6">
        <x-back-link :fallback="route('projects.show', $task->project)" />
        <div class="bg-white dark:bg-slate-800 rounded-lg shadow-sm p-6">
            <div class="flex items-center justify-between mb-3">
                <x-priority-badge :priority="$task->priority" />
                <div class="flex items-center gap-3">
                    <span class="text-xs font-medium text-slate-500 dark:text-slate-400 uppercase tracking-wide">
                        {{ str_replace('_', ' ', $task->status) }}
                    </span>
                    @can('update', $task)
                        <a href="{{ route('tasks.edit', $task) }}"
                           class="text-sm text-brand hover:text-brand-dark font-medium">
                            Modifier
                        </a>
                    @endcan
                </div>
            </div>

            <h1 class="text-xl font-bold text-slate-900 dark:text-white">{{ $task->title }}</h1>

            @if($task->description)
                <p class="text-slate-500 dark:text-slate-400 mt-2 text-sm leading-relaxed">{{ $task->description }}</p>
            @endif

            @if($task->due_date)
                <div class="mt-4 pt-4 border-t border-slate-100 dark:border-slate-700 text-sm text-slate-500 dark:text-slate-400">
                    Échéance : {{ $task->due_date->format('d/m/Y') }}
                </div>
            @endif

            @if($task->assignees->isNotEmpty())
                <div class="mt-4 pt-4 border-t border-slate-100 dark:border-slate-700">
                    <p class="text-xs font-semibold text-slate-400 uppercase tracking-wide mb-2">Assigné(e) à</p>
                    <div class="flex flex-wrap gap-3">
                        @foreach($task->assignees as $assignee)
                            <div class="flex items-center gap-2">
                                <div class="w-8 h-8 rounded-full bg-brand flex items-center justify-center text-white text-xs font-semibold">
                                    {{ strtoupper(substr($assignee->name, 0, 2)) }}
                                </div>
                                <span class="text-sm text-slate-700 dark:text-slate-200">{{ $assignee->name }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>
            @else
                <div class="mt-4 pt-4 border-t border-slate-100 dark:border-slate-700 text-sm text-slate-400">
                    Aucun assigné pour le moment.
                </div>
            @endif
        </div>

        @include('tasks.partials.notes', ['task' => $task])

    </div>
</x-app-layout>