<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use Illuminate\Http\Request;
use App\Models\Item;
use App\Models\Billss;
use App\Models\Cost;
use App\Models\User;

class CustomerController extends Controller
{

    public function index()
    {
        $customers = Customer::with('user')->get();
        return view('customerlist', compact('customers'));
    }

    public function showBiills($id)
{
    $customer = Customer::with('bills')->findOrFail($id);

    return view('customer.bills', compact('customer'));
}

    public function item()
    {
        $item = Item::all();
        return view('itemlist', compact('item'));
    }

    public function bill()
    {
        $bill = Billss::all();
        return view('billslist', compact('bill'));
    }

    public function cost()
    {
        $cost = Cost::with('customer')->get();

        return view('costlist', compact('cost'));
    }

    public function count()
    {
        $customerCount = Customer::count();
        $itemCount = Item::count();
        $billCount = Billss::count();
        $costCount = Cost::count();
        $userCount = User::count();

        return view('dashboard', compact('customerCount', 'itemCount', 'billCount', 'costCount', 'userCount'));
    }

    public function user()
    {
        $user = User::all();
        return view('userlist', compact('user'));
    }

    public function viewCustomers($id)
    {

        $customers = Customer::where('user_id', $id)->get();

        $user = \App\Models\User::findOrFail($id);

        return view('userview', compact('customers', 'user'));
    }

    public function customerbill($id)
    {

        $customer = Customer::findOrFail($id);

        $billsses = $customer->billsses;

        $user = $customer->user;

        return view('showbill', compact('customer', 'user', 'billsses'));
    }
    
    public function update(Request $request, $id)
{

    $user = User::findOrFail($id);

    $validated = $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email|unique:users,email,' . $user->id,
        'number' => 'required|string',
        'verified' => 'required|numeric',
        'set_limit' => 'required|numeric',
        'password' => 'nullable|string|min:8', 
    ]);

    $user->update([
        'name' => $request->name,
        'email' => $request->email,
        'number' => $request->number,
        'verified' => $request->verified,
        'set_limit' => $request->set_limit,
        'is_subscription' => $request->is_subscription, 

    ]);

    if ($request->filled('password')) {
        $user->password = bcrypt($request->password); 
    }

    $user->save();

    return redirect()->route('client.user')->with('success', 'Client updated successfully');
}





}
