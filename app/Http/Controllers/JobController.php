<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;

class JobController extends Controller
{
    public function index(Request $request)
    {
        // Đây là dữ liệu mẫu, thực tế sẽ lấy từ DB
        $industries = ['Thực tập sinh', 'Nhân viên kinh doanh', 'Marketing', 'Chăm sóc khách hàng', 'Developer', 'Data Analyst'];
        $locations = ['Hà Nội', 'TP. Hồ Chí Minh', 'Đà Nẵng', 'Cần Thơ'];

        return view('job', compact('industries', 'locations'));
    }

    
}
