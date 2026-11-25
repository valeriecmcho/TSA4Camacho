@extends('layouts.app')

@section('title', 'Welcome - Today\'s Tasks')

@section('content')
    <div class="card">
        <h1>Today's Tasks</h1>
        <p class="subtitle">Showing tasks scheduled for {{ $today->format('F j, Y') }}</p>

        @if ($tasks->isEmpty())
            <p class="empty">No tasks scheduled for today.</p>
        @else
            <table>
                <thead>
                    <tr>
                        <th>Title</th>
                        <th>Status</th>
                        <th>Date</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($tasks as $task)
                        <tr>
                            <td>{{ $task->title }}</td>
                            <td>
                                <span class="badge badge-{{ $task->status }}">
                                    {{ str_replace('_', ' ', $task->status) }}
                                </span>
                            </td>
                            <td>{{ $task->task_date->format('Y-m-d') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>
@endsection
