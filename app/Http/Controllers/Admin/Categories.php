<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Categories as Category;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
class Categories extends Controller
{
    public function home(){
        $data = Category::query()->where('is_delete', 0)->get();
        return view('admin.categories.home', compact('data'));
    }
    public function insert(Request $request){

        $messages = [
            'title.required' => 'Lütfen başlık girin.',
            'color.required' => 'Lütfen renk seçin.',
            'logo.required' => 'Lütfen simge seçin.',
        ];
        $validator = Validator::make($request->all(), [
            'title' => 'required',
            'logo' => 'required',
            'color' => 'required',
            'status' => 'required',
        ], $messages);

        if ($validator->fails())
            return response($validator->errors()->first());

        $category = new Category();
        $category->title = $request->title;
        $category->logo = $request->logo;
        $category->color = $request->color;
        $category->status = $request->status;
        $category->save();

        return response($category->id);
    }
    public function update(Request $request){
        $messages = [
            'title.required' => 'Lütfen başlık girin.',
            'logo.required' => 'Lütfen simge girin.',
            'color.required' => 'Lütfen renk seçin.',
        ];
        $validator = Validator::make($request->all(), [
            'title' => 'required',
            'logo' => 'required',
            'color' => 'required',
        ], $messages);

        if ($validator->fails())
            return response($validator->errors()->first());

        $category = Category::find($request->id);
        $category->title = $request->title;
        $category->logo = $request->logo;
        $category->color = $request->color;
        $category->status = $request->status;
        $category->save();

        return response('Kategori başarıyla güncellendi!');
    }
    public function get(Request $request){
        if(!$request->id)
            exit;
        $find = Category::query()->find($request->id);
        if($find === null)
            exit;
        return response($find);
    }
    public function delete($id)
    {
        if(!$id)
            exit;
        Category::query()->where('id', $id)->update(['is_delete' => 1]);
        return back()->with('success','Kategori başarıyla silindi!');
    }

    public function sortable(Request $request){
        foreach($request->item as $k => $v){
            Category::query()->where('id', intval($v))->update(['must' => intval($k)]);
        }
        return response('OK',200);
    }
}
