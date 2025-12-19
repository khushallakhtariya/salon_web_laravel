<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Contact;
use App\Models\Register;

class PageController extends Controller
{
    public function index()
    {
        return view('index');
    }

    public function login()
    {
        return view('login');
    }

    public function register()
    {
        return view('register');
    }

    public function product()
    {
        return view('product');
    }

    public function welcome()
    {
        return view('welcome');
    }

    public function about()
    {
        return view('about');
    }

    public function contact()
    {
        return view('contact');
    }

    public function contact_data(Request $request)
{
    $data = new Contact();
    $data->name = $request->name;
    $data->email = $request->email;
    $data->phone = $request->phone;
    $data->message = $request->message;
    $data->save();

    return view('contact');
}
    public function register_data(Request $request)
{
    $data = new Register();
    $data->name = $request->name;
    $data->email = $request->email;
    $data->phone = $request->phone;
    $data->password = $request->password;
    $data->save();

    return view('login');
}

}
