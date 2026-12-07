<?php
namespace App\Http\Controllers;
use App\Models\Reservation; use Illuminate\Http\Request;
class ReservationController extends Controller {
 public function index(Request $request){ $query=Reservation::query(); if($request->filled('status')) $query->where('status',$request->status); if($request->filled('q')) $query->where(fn($q)=>$q->where('guest_name','like','%'.$request->q.'%')->orWhere('reservation_code','like','%'.$request->q.'%')); $reservations=$query->latest()->paginate(12)->withQueryString(); $counts=['all'=>Reservation::count(),'Pending'=>Reservation::where('status','Pending')->count(),'Confirmed'=>Reservation::where('status','Confirmed')->count(),'Completed'=>Reservation::where('status','Completed')->count(),'Cancelled'=>Reservation::where('status','Cancelled')->count()]; return view('admin.reservations.index',compact('reservations','counts')); }
 public function edit(Reservation $reservation){ return view('admin.reservations.edit',compact('reservation')); }
 public function update(Request $request,Reservation $reservation){ $data=$request->validate(['status'=>'required|in:Pending,Confirmed,Cancelled,Completed','notes'=>'nullable|string|max:1000']); $reservation->update($data); return redirect()->route('reservations.index')->with('success','Reservation updated.'); }
 public function destroy(Reservation $reservation){ $reservation->delete(); return back()->with('success','Reservation deleted.'); }
}
