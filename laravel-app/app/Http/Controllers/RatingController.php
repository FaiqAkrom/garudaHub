<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Project;

class RatingController extends Controller
{
    //
    public function store(Request $request, Project $project)
    {
        abort_unless($project->client_id === $request->user()->id, 403);
        abort_unless($project->status === 'awarded', 403);
        abort_if($project->rating()->exists(), 403);

        $data = $request->validate([
            'score'   => ['required', 'integer', 'between:1,5'],
            'comment' => ['nullable', 'string', 'max:1000'],
        ]);

        $winner = $project->bids()->where('status', 'won')->firstOrFail();

        $project->rating()->create([
            'client_id'    => $request->user()->id,
            'developer_id' => $winner->developer_id,
            'score'        => $data['score'],
            'comment'      => isset($data['comment']) ? strip_tags($data['comment']) : null,
        ]);

        return redirect()->route('projects.show', $project)->with('success', 'Rating berhasil dikirim.');
    }
}
