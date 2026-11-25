@extends('layouts.app')

@section('title', 'Task List')

@section('content')
    <div class="card">
        <h1>All Tasks</h1>
        <p class="subtitle">Complete task list ordered by scheduled date</p>

        @if ($tasks->isEmpty())
            <p class="empty">No tasks found.</p>
        @else
            <table>
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Title</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($tasks as $task)
                        <tr>
                            <td>{{ $task->task_date->format('Y-m-d') }}</td>
                            <td>{{ $task->title }}</td>
                            <td>
                                <span class="badge badge-{{ $task->status }}">
                                    {{ str_replace('_', ' ', $task->status) }}
                                </span>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>
@endsection
