<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Categories as Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class Notification extends Controller
{
    public function announcementHome(){
        $data = DB::table('announcements')->get();
        return view('admin.notification.home', compact('data'));
    }
    public function announcementInsert(Request $request){
        $messages = [
            'content.required' => 'Lütfen duyuru içeriğini girin.'
        ];
        $validator = Validator::make($request->all(), [
            'content' => 'required',
            'status' => 'required',
        ], $messages);

        if ($validator->fails())
            return response($validator->errors()->first());

        DB::table('announcements')->insert([
           'content' => $request->content,
           'status' => $request->status,
        ]);

        return response(1);
    }
    public function announcementUpdate(Request $request){
        $messages = [
            'content.required' => 'Lütfen duyuru içeriğini girin.'
        ];
        $validator = Validator::make($request->all(), [
            'content' => 'required',
            'status' => 'required',
        ], $messages);

        if ($validator->fails())
            return response($validator->errors()->first());

        DB::table('announcements')->where('id', $request->id)->update([
           'content' => $request->content,
           'status' => $request->status,
        ]);

        return response(1);
    }
    public function announcementGet(Request $request){
        if(!$request->id)
            exit;
        $find = DB::table('announcements')->where('id', $request->id)->first();
        if($find === null)
            exit;
        return response()->json($find);
    }
    public function announcementDelete($id)
    {
        if(!$id)
            exit;
        $find = DB::table('announcements')->where('id', $id)->first();
        if($find === null)
            exit;
        DB::table('announcements')->where('id', $id)->delete();

        return back()->with('success','Kategori başarıyla silindi!');
    }

    public function bellHome(){
        $data = DB::table('bells')->get();
        return view('admin.notification.bell', compact('data'));
    }
    public function bellInsert(Request $request){
        $messages = [
            'content.required' => 'Lütfen duyuru içeriğini girin.',
            'title.required' => 'Lütfen başlık girin.'
        ];
        $validator = Validator::make($request->all(), [
            'title' => 'required',
            'content' => 'required',
            'status' => 'required',
        ], $messages);

        if ($validator->fails())
            return response($validator->errors()->first());

        DB::table('bells')->insert([
           'title' => $request->title,
           'content' => $request->content,
           'status' => $request->status,
        ]);

        return response(1);
    }
    public function bellUpdate(Request $request){
        $messages = [
            'content.required' => 'Lütfen duyuru içeriğini girin.',
            'title.required' => 'Lütfen başlık girin.'
        ];
        $validator = Validator::make($request->all(), [
            'title' => 'required',
            'content' => 'required',
            'status' => 'required',
        ], $messages);

        if ($validator->fails())
            return response($validator->errors()->first());

        DB::table('bells')->where('id', $request->id)->update([
            'title' => $request->title,
            'content' => $request->content,
            'status' => $request->status,
        ]);

        return response(1);
    }
    public function bellGet(Request $request){
        if(!$request->id)
            exit;
        $find = DB::table('bells')->where('id', $request->id)->first();
        if($find === null)
            exit;
        return response()->json($find);
    }
    public function bellDelete($id)
    {
        if(!$id)
            exit;
        $find = DB::table('bells')->where('id', $id)->first();
        if($find === null)
            exit;
        DB::table('bells')->where('id', $id)->delete();

        return back()->with('success','Bildirim başarıyla silindi!');
    }
    public function faqHome(){
        $data = DB::table('faqs')->get();
        return view('admin.notification.faq', compact('data'));
    }
    public function faqInsert(Request $request){
        $messages = [
            'question.required' => 'Lütfen soruyu girin.',
            'answer.required' => 'Lütfen cevabı girin.'
        ];
        $validator = Validator::make($request->all(), [
            'question' => 'required',
            'answer' => 'required',
            'status' => 'required',
        ], $messages);

        if ($validator->fails())
            return response($validator->errors()->first());

        DB::table('faqs')->insert([
            'question' => $request->question,
            'answer' => $request->answer,
            'status' => $request->status,
        ]);

        return response(1);
    }
    public function faqUpdate(Request $request){
        $messages = [
            'question.required' => 'Lütfen soruyu girin.',
            'answer.required' => 'Lütfen cevabı girin.'
        ];
        $validator = Validator::make($request->all(), [
            'question' => 'required',
            'answer' => 'required',
            'status' => 'required',
        ], $messages);

        if ($validator->fails())
            return response($validator->errors()->first());

        DB::table('faqs')->where('id', $request->id)->update([
            'question' => $request->question,
            'answer' => $request->answer,
            'status' => $request->status,
        ]);

        return response(1);
    }
    public function faqGet(Request $request){
        if(!$request->id)
            exit;
        $find = DB::table('faqs')->where('id', $request->id)->first();
        if($find === null)
            exit;
        return response()->json($find);
    }
    public function faqDelete($id)
    {
        if(!$id)
            exit;
        $find = DB::table('faqs')->where('id', $id)->first();
        if($find === null)
            exit;
        DB::table('faqs')->where('id', $id)->delete();

        return back()->with('success','S.S.S başarıyla silindi!');
    }

    public function contactHome(){
        $data = DB::table('contact_forms')
            ->orderBy('contact_forms.id', 'desc')
            ->join('users', 'users.id', '=', 'contact_forms.user_id')
            ->select('contact_forms.*', 'users.name as userName', 'users.email as userEmail')
            ->get();
        return view('admin.notification.contact', compact('data'));
    }
    public function contactGet(Request $request){
        if(!$request->id)
            exit;
        $find = DB::table('contact_forms')
            ->where('contact_forms.id', $request->id)
            ->join('users', 'users.id', '=', 'contact_forms.user_id')
            ->select('contact_forms.*', 'users.name as userName', 'users.email as userEmail')
            ->first();
        if($find === null)
            exit;
        if(!$find->status){
            DB::table('contact_forms')->where('id', $request->id)->update([
                'status' => 1
            ]);
        }
        return response()->json($find);
    }

}
