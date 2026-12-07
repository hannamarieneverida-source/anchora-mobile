<?php
namespace App\Http\Controllers;
use App\Models\Reservation; use App\Models\Announcement; use Illuminate\Http\Request; use Illuminate\Support\Str;
class CustomerController extends Controller {
 public function home(){ $news=Announcement::where('status','published')->orderByDesc('is_pinned')->latest()->take(3)->get(); return view('customer.home',compact('news')); }
 public function booking(Request $request){ $cottages=['Single Shed - ₱400'=>400,'Small Kubo - ₱500'=>500,'Medium Kubo - ₱600'=>600,'Twin Shed - ₱750'=>750,'Large Kubo - ₱1,000'=>1000]; return view('customer.booking',['cottages'=>$cottages,'selected'=>$request->query('cottage')]); }
 public function storeBooking(Request $request){ $data=$request->validate(['guest_name'=>'required|string|max:255','contact_number'=>'required|string|max:30','email'=>'nullable|email|max:255','reservation_type'=>'required|in:Day Swimming,Night Swimming','accommodation'=>'required|string','check_in'=>'required|date|after_or_equal:today','notes'=>'nullable|string|max:1000']);
 $prices=['Single Shed - ₱400'=>400,'Small Kubo - ₱500'=>500,'Medium Kubo - ₱600'=>600,'Twin Shed - ₱750'=>750,'Large Kubo - ₱1,000'=>1000]; if(!array_key_exists($data['accommodation'],$prices)) return back()->withErrors(['accommodation'=>'Please select a valid cottage.'])->withInput();
 $duplicate=Reservation::whereDate('check_in',$data['check_in'])->where('reservation_type',$data['reservation_type'])->where('accommodation',$data['accommodation'])->whereNotIn('status',['Cancelled'])->exists(); if($duplicate) return back()->withErrors(['accommodation'=>'This cottage is already reserved for that swimming schedule and date.'])->withInput();
 $r=Reservation::create($data+['reservation_code'=>'ANC-'.strtoupper(Str::random(7)),'total_amount'=>$prices[$data['accommodation']],'status'=>'Pending']); return redirect()->route('customer.confirmation',$r); }
 public function confirmation(Reservation $reservation){ return view('customer.confirmation',compact('reservation')); }
 public function news(){ $announcements=Announcement::where('status','published')->orderByDesc('is_pinned')->latest()->paginate(8); return view('customer.news',compact('announcements')); }
 public function showNews(Announcement $announcement){ abort_unless($announcement->status==='published',404); return view('customer.news-show',compact('announcement')); }
}
