<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\AuditLog;

class AuditLogController extends Controller
{
    public function index(Request $request)
    {
        $query = AuditLog::with('user');

        // Jika user memilih filter tanggal, saring datanya berdasarkan tanggal tersebut
        if ($request->has('tanggal') && !empty($request->tanggal)) {
            $query->whereDate('waktu', $request->tanggal);
        }

        // Ambil data (dibatasi maksimal 100 data terbaru agar ringan)
        $audit_logs = $query->orderBy('waktu', 'desc')->take(100)->get();

        return view('tu.audit-log', compact('audit_logs'));
    }
}