<?php

namespace App\Http\Controllers;

use App\Models\LearningTopic;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LearningTopicController extends Controller
{
    /**
     * Show all topics for logged-in user.
     */
    public function index()
    {
        $topics = LearningTopic::where('user_id', Auth::id())
                    ->orderBy('created_at', 'desc')
                    ->get();

        return view('learning-topics.index', compact('topics'));
    }

    /**
     * Show create form.
     */
    public function create()
    {
        return view('learning-topics.create');
    }

    /**
     * Store a newly created topic.
     */
    public function store(Request $request)
    {
        //dd($request->all());

        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'category' => 'nullable|string|max:100',
            'progress' => 'nullable|in:Not Started,In Progress,Completed',
            'resource_link' => 'nullable|url',
        ]);

        LearningTopic::create([
            'user_id' => Auth::id(),
            'title' => $request->title,
            'description' => $request->description,
            'category' => $request->category,
            'progress' => $request->progress ?? 'Not Started',
            'resource_link' => $request->resource_link,
        ]);

        return redirect()->route('learning-topics.index')
                         ->with('success', 'Topic added successfully!');
    }

    /**
     * Show edit form.
     */
    public function edit(LearningTopic $topic)
    {
        $this->authorizeAccess($topic);
        return view('topics.edit', compact('topic'));
    }

    /**
     * Update an existing topic.
     */
    public function update(Request $request, LearningTopic $topic)
    {
        $this->authorizeAccess($topic);

        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'category' => 'nullable|string|max:100',
            'progress' => 'nullable|in:Not Started,In Progress,Completed',
            'resource_link' => 'nullable|url',
        ]);

        $topic->update($request->all());

        return redirect()->route('learning-topics.index')
                         ->with('success', 'Topic updated successfully!');
    }

    /**
     * Delete a topic.
     */
    public function destroy(LearningTopic $topic)
    {
        $this->authorizeAccess($topic);

        $topic->delete();

        return redirect()->route('learning-topics.index')
                         ->with('success', 'Topic deleted successfully!');
    }

    /**
     * Ensure topic belongs to logged-in user.
     */
    private function authorizeAccess(LearningTopic $topic)
    {
        if ($topic->user_id !== Auth::id()) {
            abort(403, 'Unauthorized action.');
        }
    }
}

/* Update
<?php

namespace App\Http\Controllers;

use App\Models\LearningTopic;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LearningTopicController extends Controller
{
    public function index()
    {
        $topics = LearningTopic::where('user_id', Auth::id())
                    ->orderBy('created_at', 'desc')
                    ->get();

        return view('learning-learning-topics.index', compact('topics'));
    }

    public function create()
    {
        return view('learning-learning-topics.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'category' => 'nullable|string|max:100',
            'description' => 'nullable|string',
            'status' => 'required|in:planned,learning,completed',
            'progress' => 'nullable|integer|min:0|max:100',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
        ]);

        $validated['user_id'] = Auth::id();

        LearningTopic::create($validated);

        return redirect()->route('learning-learning-topics.index')->with('success', 'New topic added!');
    }
}
*/