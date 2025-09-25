<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\activitylog;

class ActivitylogController extends Controller
{
    public function index()
    {
        $activitylog = activitylog::orderBy('log_name')->get();
        return view('layouts.admin.activitylog.index', compact('activitylog'));
    }

    public function destroy($id)
    {
        $activitylog = activitylog::findOrFail($id);
        $activitylog->delete();

        return redirect()->route('activitylog.index')->with('success', 'Activity log berhasil di hapus.');
    }
}
