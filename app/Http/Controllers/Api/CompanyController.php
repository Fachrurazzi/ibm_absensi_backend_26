<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class CompanyController extends Controller
{
    public function show(Request $request)
    {
        // 1. Ambil data user yang sedang login saat ini melalui token
        $user = $request->user();

        // 2. Tarik data company yang terhubung langsung dengan company_id si user
        $company = $user->company;

        if (!$company) {
            return response()->json([
                'message' => 'User belum ditempatkan di cabang perusahaan manapun.'
            ], 404);
        }

        // 3. Kembalikan data company tersebut dalam bentuk JSON
        return response()->json([
            'company' => $company
        ], 200);
    }
}
