<x-app-layout>
        <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-white leading-tight">
                Mes tâches
            </h2>
            <div class="flex items-center gap-1 bg-slate-100 dark:bg-slate-800 rounded-lg p-1">
                <a href="{{ route('my-tasks.index') }}"
                   class="flex items-center gap-1.5 px-3 py-1.5 text-sm font-medium rounded-md text-slate-500 dark:text-slate-400 hover:text-slate-700 dark:hover:text-slate-200 hover:bg-slate-200 dark:hover:bg-slate-700/50">
                    <i class="ti ti-list"></i> Liste
                </a>
                <a href="{{ route('my-tasks.kanban') }}"
                   class="flex items-center gap-1.5 px-3 py-1.5 text-sm font-medium rounded-md bg-white dark:bg-slate-700 text-slate-900 dark:text-white shadow-sm">
                    <i class="ti ti-layout-kanban"></i> Kanban
                </a>
            </div>
        </div>
    </x-slot>
    <div class="py-6">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">

                @php
                    $statusConfig = [
                        'todo' => ['label' => 'À faire', 'badge' => 'bg-gray-100 text-gray-700'],
                        'in_progress' => ['label' => 'En cours', 'badge' => 'bg-blue-100 text-blue-700'],
                        'done' => ['label' => 'Terminé', 'badge' => 'bg-green-100 text-green-700'],
                    ];
                @endphp

                @foreach ($statusConfig as $status => $config)
                    <div class="bg-slate-50 dark:bg-slate-900 rounded-xl p-3">

                        <div class="flex items-center gap-2 mb-3 px-1">
                            <span class="font-semibold text-slate-900 dark:text-white">
                                {{ $config['label'] }}
                            </span>
                            <span class="{{ $config['badge'] }} text-xs font-medium px-2 py-0.5 rounded-full">
                                {{ $columns[$status]->count() }}
                            </span>
                        </div>

                        <div class="space-y-3">
                            @forelse ($columns[$status] as $task)
                                @include('projects.partials.kanban-card', ['task' => $task, 'showProject' => true])
                            @empty
                                <p class="text-sm text-slate-400 text-center py-6">
                                    Aucune tâche
                                </p>
                            @endforelse
                        </div>

                    </div>
                @endforeach

            </div>
        </div>
    </div>
</x-app-layout>
<script>
function moveTask(taskId, newStatus, buttonEl) {
    fetch(`/tasks/${taskId}/status`, {
        method: 'PATCH',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            'Accept': 'application/json',
        },
        body: JSON.stringify({ status: newStatus }),
    })
    .then(response => {
        if (!response.ok) throw new Error('Erreur lors du déplacement');
        return response.json();
    })
    .then(data => {
        window.location.reload();
    })
    .catch(error => {
        alert('Impossible de déplacer la tâche.');
        console.error(error);
    });
}
</script>