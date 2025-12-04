<?php

namespace App\Http\Controllers;
use App\Models\Review;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    // --- لعرض كل اراء العملاء ---
    public function getAllReviews()
    {
        $reviews = Review::all();

        return view('review', ['reviews' => $reviews]);
    }
    // ---  لتخزين رأي العميل في DB ---
    public function StoreReview(Request $request)
    {
        // التحقق من صحة البيانات الواردة
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:20',
            'message' => 'required|string',
        ]);
       // انشاء رأي جديد وتخزينه في DB
        $review = new Review();
        $review->name = $request->name;
        $review->email = $request->email;
        $review->phone = $request->phone;
        $review->message = $request->message;
        $review->subject = $request->subject;

       // حفظ الرأي في قاعدة البيانات
        $review->save();
        // ارجاع المستخدم مع رسالة نجاح
        return redirect()->back()->with('success', 'تم إضافة رأيك بنجاح!');
    }
}
