<?php
use App\Http\Controllers\HomeController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Cache;
Route::get('/', function () {
    return view('welcome');
});

// Route::get('/trang-chu', [HomeController::class,'index']);

//gom nhóm route chung controller HomeController
Route::controller(HomeController::class)->group(function(){
    Route::get('/trang-chu','index');
    Route::get('/trang-chu-2','index2');
    Route::get('/trang-chu-3','index3');
});

//admin/user - admin/dashboard
Route::prefix('admin')->name('admin.')->group(function(){
    Route::get('/user', function () {
       return  'Router User - Admin';
    });

    Route::get('/dashboard', function () {
       return  'Router Dashboard - Admin';
    });
});


Route::match(['get','post'],'/tin-tuc', function (Request $request) {
    // kiểm tra phương thức post
    if($request->isMethod('post')){
        return ' đây là phương thức post';
    }
    // mặc định hiển thị form là get
    return view('tintuc');
});

Route::post('/tin-tuc', function () {
    return view('post-new');
})->name('post-new');

Route::get('/user/{id}/{type}', function ($id, $type) {
    return 'ID người dùng: ' . $id .'type='.$type;
});

// cập nhật tên người dùng
Route::put('/user', function (Request $request) {
    // lưu tên ngườni dùng vào session
    $newName = $request->input('name');
    session(['name'=> $newName]);
    return'tên hiện tại là: ' . session('name');
})->name('user-get');

Route::get('/thong-bao', function () {
    $so1= app('thongBao');
    $so2= app('thongBao');
    $so3= app('thongBao');
    return $so1->index().'</br>'.$so2->index().'</br>'.$so3->index();
});

Route::get('/cache-put', function(){
    // lưu giá trị cache truyền thống
    $cache = app()->make('cache'); // lấy service từ container
    $cache->put('name','Khoa',60);

    return 'Đã lưu cache thành công';
});

Route::get('/cache-get', function(){
    // lấy giá trị cache truyền thống
    $cache = app()->make('cache'); // lấy service từ container
    $name = $cache->get('name');

    return 'Giá trị cache: ' . $name;
});

//===== Dùng Facade Cache =====
Route::get('/cache-put-fa', function(){
    Cache::put('name','Khoa dep zai',60);

    return 'Đã lưu cache thành công';
})->name('cache-facade-put');

Route::get('/cache-get-fa', function(){
    $name = Cache::get('name');

    return 'Giá trị cache: ' . $name;
});
