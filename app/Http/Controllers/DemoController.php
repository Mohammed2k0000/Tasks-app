<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Services\TaskReminder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Smronju\NativephpLocalNotifications\Facades\LocalNotifications;

class DemoController extends Controller
{
    public function home()
    {
        $posts = Post::all();
        return view("home", ["items" => $posts]);
    }

    public function show(int $id)
    {
        $post = Post::findOrFail($id);

        return view("items.show", ["item" => $post]);
    }

    public function new()
    {
        // Ask for notification permission (the OS remembers the answer)
        LocalNotifications::requestPermission();

        return view("items.create");
    }

    public function storetask(Request $request)
    {
        $validatedData = $request->validate([
            "title" => "required|string|max:255",
            "scheduler" => "nullable|date",
            "notes" => "nullable|string",
            "priority" => "nullable|string|in:low,normal,high",
        ]);

        $post = new Post();
        $post->title = $validatedData["title"];
        $post->scheduler = $validatedData["scheduler"] ?? null;
        $post->status = "pending";
        $post->priority = $validatedData["priority"] ?? "normal";
        $post->author = Auth::id() ?? "visitor";
        $post->notes = $validatedData["notes"] ?? null;
        $post->save();

        // Schedule the reminder for this task
        TaskReminder::schedule($post);

        return redirect()
            ->route("home")
            ->with("success", "Task created successfully!");
    }

    public function updatetask($id)
    {
        $post = Post::findOrFail($id);
        $post->update(["status" => "done"]);

        // Status is "done", so this cancels the reminder
        TaskReminder::schedule($post);

        return back()->with("success", "Task updated successfully!");
    }

    public function updateundonetask($id)
    {
        $post = Post::findOrFail($id);
        $post->update(["status" => "pending"]);

        // Back to pending, so the reminder is scheduled again
        TaskReminder::schedule($post);

        return back()->with("success", "Task updated successfully!");
    }

    public function destroy($id)
    {
        $post = Post::findOrFail($id);

        // Cancel before deleting (the reminder id needs the post id)
        TaskReminder::cancel($post);
        $post->delete();

        return redirect()
            ->route("home")
            ->with("success-delete", "Task deleted successfully!");
    }
}