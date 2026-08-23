<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;

class GitWebhookController extends Controller
{
    public function handle(Request $request)
    {
        $payload = $request->all();

        $commitMessage = $payload['head_commit']['message'] ?? $payload['commit_message'] ?? '';
        $branch = $payload['ref'] ?? $payload['branch'] ?? '';

        // Extract task ID from commit message e.g., #15 or PRX-15
        preg_match('/(?:#|PRX-)(\d+)/i', $commitMessage, $matches);

        if (!empty($matches[1])) {
            $taskId = $matches[1];
            $task = Task::find($taskId);

            if ($task) {
                // If commit message mentions fix/closes or merged, move to qa_testing or done
                if (preg_match('/(fix|fixes|close|closes|done|merge)/i', $commitMessage)) {
                    $task->update([
                        'status' => 'qa_testing',
                        'commit_hash' => substr($payload['head_commit']['id'] ?? 'abcd123', 0, 8),
                    ]);
                } else {
                    $task->update([
                        'status' => 'in_progress',
                        'commit_hash' => substr($payload['head_commit']['id'] ?? 'abcd123', 0, 8),
                    ]);
                }

                return response()->json([
                    'status' => 'success',
                    'message' => "Task #{$task->id} auto-updated to {$task->status} via Git Webhook",
                ]);
            }
        }

        return response()->json(['status' => 'ignored', 'message' => 'No matching task ID found in commit message']);
    }
}
