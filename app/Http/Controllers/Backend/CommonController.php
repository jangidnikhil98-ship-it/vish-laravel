<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use DB;

class CommonController extends Controller
{
    public function changeStatus(Request $request)
    {
        $input = $request->all();
        try {
            DB::table($input['table'])->where('id', $input['id'])->update(['is_active' => $input['status']]);
        } catch (\Illuminate\Database\QueryException $e) {
            return back()->withError($e->getMessage())->withInput();
        }
        $output = array('status' => 'success');
        echo json_encode($output);
    }
}
