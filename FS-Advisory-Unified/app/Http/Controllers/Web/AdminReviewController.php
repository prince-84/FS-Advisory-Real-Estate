<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class AdminReviewController extends Controller
{
    /**
     * List all client reviews
     */
    public function index()
    {
        $reviews = Review::orderBy('order', 'asc')->orderBy('id', 'desc')->paginate(20);
        return view('admin.reviews.index', compact('reviews'));
    }

    /**
     * Show form to create new review
     */
    public function create()
    {
        $review = new Review([
            'rating' => 5,
            'order' => Review::max('order') + 1,
            'is_active' => true,
        ]);
        return view('admin.reviews.form', compact('review'));
    }

    /**
     * Store new review
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'client_name' => 'required|string|max:255',
            'client_role' => 'nullable|string|max:255',
            'rating' => 'required|integer|min:1|max:5',
            'review_text' => 'required|string',
            'order' => 'nullable|integer',
            'is_active' => 'nullable|boolean',
            'avatar_file' => 'nullable|image|mimes:jpeg,png,jpg,webp,svg|max:5120',
            'avatar' => 'nullable|string',
        ]);

        $avatarPath = $validated['avatar'] ?? null;

        if ($request->hasFile('avatar_file') && $request->file('avatar_file')->isValid()) {
            $file = $request->file('avatar_file');
            $uploadDir = public_path('uploads/reviews');
            if (!file_exists($uploadDir)) {
                mkdir($uploadDir, 0755, true);
            }
            $ext = $file->getClientOriginalExtension() ?: 'jpg';
            $safeName = time() . '_' . Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)) . '.' . $ext;
            $file->move($uploadDir, $safeName);
            $avatarPath = '/uploads/reviews/' . $safeName;
        }

        Review::create([
            'client_name' => $validated['client_name'],
            'client_role' => $validated['client_role'] ?? 'Verified Client',
            'avatar' => $avatarPath,
            'rating' => $validated['rating'],
            'review_text' => $validated['review_text'],
            'order' => $validated['order'] ?? (Review::max('order') + 1),
            'is_active' => $request->has('is_active') ? (bool) $request->input('is_active') : true,
        ]);

        return redirect()->route('admin.reviews.index')->with('success', 'Review created successfully.');
    }

    /**
     * Show form to edit review
     */
    public function edit($id)
    {
        $review = Review::findOrFail($id);
        return view('admin.reviews.form', compact('review'));
    }

    /**
     * Update existing review
     */
    public function update(Request $request, $id)
    {
        $review = Review::findOrFail($id);

        $validated = $request->validate([
            'client_name' => 'required|string|max:255',
            'client_role' => 'nullable|string|max:255',
            'rating' => 'required|integer|min:1|max:5',
            'review_text' => 'required|string',
            'order' => 'nullable|integer',
            'is_active' => 'nullable|boolean',
            'avatar_file' => 'nullable|image|mimes:jpeg,png,jpg,webp,svg|max:5120',
            'avatar' => 'nullable|string',
        ]);

        $avatarPath = $request->input('avatar', $review->avatar);

        if ($request->hasFile('avatar_file') && $request->file('avatar_file')->isValid()) {
            $file = $request->file('avatar_file');
            $uploadDir = public_path('uploads/reviews');
            if (!file_exists($uploadDir)) {
                mkdir($uploadDir, 0755, true);
            }
            $ext = $file->getClientOriginalExtension() ?: 'jpg';
            $safeName = time() . '_' . Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)) . '.' . $ext;
            $file->move($uploadDir, $safeName);
            $avatarPath = '/uploads/reviews/' . $safeName;
        }

        $review->update([
            'client_name' => $validated['client_name'],
            'client_role' => $validated['client_role'] ?? 'Verified Client',
            'avatar' => $avatarPath,
            'rating' => $validated['rating'],
            'review_text' => $validated['review_text'],
            'order' => $validated['order'] ?? $review->order,
            'is_active' => $request->has('is_active') ? (bool) $request->input('is_active') : false,
        ]);

        return redirect()->route('admin.reviews.index')->with('success', 'Review updated successfully.');
    }

    /**
     * Delete review
     */
    public function destroy($id)
    {
        $review = Review::findOrFail($id);
        $review->delete();

        return redirect()->route('admin.reviews.index')->with('success', 'Review deleted successfully.');
    }
}
