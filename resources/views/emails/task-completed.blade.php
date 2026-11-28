<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Task Completed</title>
    <style>
        body {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
            background: #f8fafc;
            color: #0f172a;
            margin: 0;
            padding: 2rem;
        }
        .container {
            max-width: 560px;
            margin: 0 auto;
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 0.75rem;
            padding: 2rem;
        }
        .header {
            border-bottom: 1px solid #e2e8f0;
            padding-bottom: 1rem;
            margin-bottom: 1.5rem;
        }
        .brand {
            font-weight: 700;
            font-size: 1.25rem;
            color: #1d4ed8;
        }
        h1 {
            font-size: 1.25rem;
            margin: 0 0 0.5rem;
        }
        .badge {
            display: inline-block;
            background: #dcfce7;
            color: #166534;
            padding: 0.2rem 0.6rem;
            border-radius: 9999px;
            font-size: 0.75rem;
            font-weight: 600;
        }
        .detail-row {
            display: flex;
            padding: 0.5rem 0;
            border-bottom: 1px solid #f1f5f9;
        }
        .detail-label {
            width: 120px;
            font-size: 0.8rem;
            color: #64748b;
            text-transform: uppercase;
            letter-spacing: 0.04em;
        }
        .detail-value {
            font-weight: 500;
        }
        .footer {
            margin-top: 1.5rem;
            font-size: 0.8rem;
            color: #94a3b8;
            text-align: center;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <span class="brand">TaskFlow</span>
        </div>

        <h1>✅ Task Marked as Done</h1>
        <p>A task has just been completed. Here are the details:</p>

        <div class="detail-row">
            <span class="detail-label">Title</span>
            <span class="detail-value">{{ $task->title }}</span>
        </div>
        <div class="detail-row">
            <span class="detail-label">Status</span>
            <span class="detail-value"><span class="badge">Done</span></span>
        </div>
        <div class="detail-row">
            <span class="detail-label">Scheduled</span>
            <span class="detail-value">{{ $task->task_date->format('F j, Y') }}</span>
        </div>
        <div class="detail-row">
            <span class="detail-label">Completed at</span>
            <span class="detail-value">{{ $task->updated_at->format('F j, Y g:i A') }}</span>
        </div>

        <div class="footer">
            This notification was sent automatically by TaskFlow.
        </div>
    </div>
</body>
</html>
