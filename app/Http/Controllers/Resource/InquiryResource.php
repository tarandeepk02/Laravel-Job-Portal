<?php

namespace App\Http\Controllers\Resource;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class InquiryResource extends Controller
{
    public function index()
    {
        $inquiries = DB::table('contacts')->orderByDesc('created_at')->get();
        return view('admin.inquiry.index', compact('inquiries'));
    }
    public function show($id)
    {
        $inquiry = DB::table('contacts')->where('id', $id)->first();
        abort_if(!$inquiry, 404);
        return view('admin.inquiry.show', compact('inquiry'));
    }
    public function destroy($id)
    {
        $deleted = DB::table('contacts')->where('id', $id)->delete();
        abort_if(!$deleted, 404);
        return redirect()->route('admin.inquiry.index')->with('success', 'Inquiry deleted successfully.');
    }
}
