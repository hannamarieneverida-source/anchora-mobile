<?php
namespace App\Http\Controllers;
use App\Models\Announcement; use Illuminate\Http\Request;
class AnnouncementController extends Controller {
 public function index(){ $announcements=Announcement::latest()->paginate(12); return view('admin.announcements.index',compact('announcements')); }
 public function create(){ $announcement=new Announcement(); return view('admin.announcements.form',compact('announcement')); }
 public function store(Request $request){ $data=$request->validate(['title'=>'required|string|max:255','content'=>'required|string','status'=>'required|in:draft,published','is_pinned'=>'nullable|boolean']); Announcement::create($data+['is_pinned'=>$request->boolean('is_pinned')]); return redirect()->route('announcements.index')->with('success','Announcement created.'); }
 public function edit(Announcement $announcement){ return view('admin.announcements.form',compact('announcement')); }
 public function update(Request $request,Announcement $announcement){ $data=$request->validate(['title'=>'required|string|max:255','content'=>'required|string','status'=>'required|in:draft,published','is_pinned'=>'nullable|boolean']); $announcement->update($data+['is_pinned'=>$request->boolean('is_pinned')]); return redirect()->route('announcements.index')->with('success','Announcement updated.'); }
 public function destroy(Announcement $announcement){ $announcement->delete(); return back()->with('success','Announcement deleted.'); }
}
