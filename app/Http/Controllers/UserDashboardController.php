<?php

namespace App\Http\Controllers;

use App\Models\Billss;
use App\Models\User;
use App\Models\Item;
use App\Models\Cost;
use Illuminate\Http\Request;
use App\Models\Customer;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
// use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;




class UserDashboardController extends Controller
{
    public function index()
    {
        return view('client.dashboard');
    }

    public function customer()
    {
        $user = Auth::user();

        $customers = Customer::where('user_id', Auth::id())->get();

        $customerExists = $customers->isNotEmpty();
        $customerLimitReached = ($user->is_subscription !== 'true' && $customers->count() >= 5);

        return view('client.customer', compact('customers', 'customerExists','customerLimitReached'));
    }

    // public function bill()
    // {

    //     $bills = Billss::where('user_id', Auth::id())->get();

    //     $billLimitReached = $bills->count() >= 5;

    //     return view('client.bill', compact('bills', 'billLimitReached'));
    // }
    public function bill()
    {
        $user = Auth::user();
        $bills = Billss::where('user_id', $user->id)->get();
    
        // Check if the bill limit is reached for non-subscribed users
        $billLimitReached = ($user->is_subscription !== 'true' && $bills->count() >= 5);
    
        return view('client.bill', compact('bills', 'billLimitReached'));
    }
    
    public function updateProfile(Request $request)
    {
        $user = Auth::guard('web')->user();

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'shop_name' => 'required|string|max:255',
            'profile_image' => 'nullable|image|max:10240',
            'password' => 'nullable|min:6',
        ]);

        $user->name = $request->name;
        $user->email = $request->email;
        $user->shop_name = $request->shop_name;

        if ($request->hasFile('profile_image')) {

            $destinationPath = public_path('profile_images');

            if (!file_exists($destinationPath)) {
                mkdir($destinationPath, 0777, true);
            }

            if ($user->profile_image && file_exists(public_path($user->profile_image))) {
                unlink(public_path($user->profile_image));
            }

            $image = $request->file('profile_image');
            $imageName = time() . '.' . $image->getClientOriginalExtension();
            $image->move($destinationPath, $imageName);

            $user->profile_image = 'profile_images/' . $imageName;
        }

        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }

        $user->save();

        return redirect()->back()->with('success', 'Profile updated successfully!');
    }




    public function count()
    {
        $user = Auth::user();

        if (!$user) {
            return redirect()->route('login')->with('error', 'Please log in first.');
        }

        $customerCount = Customer::where('user_id', $user->id)->count();
        $remainLaborCostCount = Customer::where('user_id', $user->id)->whereNotNull('remain_labor_cost')->sum('remain_labor_cost');
        $remainFineCostCount = Customer::where('user_id', $user->id)->whereNotNull('remain_fine_cost')->sum('remain_fine_cost');

        $billCount = Billss::where('user_id', $user->id)->count();
        $totalLaborCostCount = Billss::where('user_id', $user->id)->whereNotNull('total_labor_cost')->sum('total_labor_cost');
        $totalFineCostCount = Billss::where('user_id', $user->id)->whereNotNull('total_fine_cost')->sum('total_fine_cost');


$receiveLaborCostSum = Cost::whereIn('customer_id', function($query) {
    $query->select('id')
          ->from('customers')
          ->where('user_id', Auth::id());
})->sum('receive_labor_cost');

$receiveFineCostSum = Cost::whereIn('customer_id', function($query) {
    $query->select('id')
          ->from('customers')
          ->where('user_id', Auth::id());
})->sum('receive_fine_cost');


        return view('client.dashboard', compact('customerCount',  'billCount', 'remainLaborCostCount', 'remainFineCostCount', 'totalLaborCostCount', 'totalFineCostCount','receiveFineCostSum','receiveLaborCostSum'));
    }

    public function showCustomerBills($id)
{
    $user = Auth::user();

    $customer = Customer::where('id', $id)
                        ->where('user_id', $user->id)
                        ->firstOrFail();

    $bills = Billss::where('customer_id', $id)->get();

    return view('client.customerbill', compact('customer', 'bills'));
}


// public function store(Request $request)
// {

//     if (!Auth::check()) {
//         return redirect()->route('login')->with('error', 'Please log in first.');
//     }

//     if (Customer::where('user_id', Auth::id())->exists()) {
//         return redirect()->back()->with('error', 'You can only add one customer.');
//     }

//     $request->validate([
//         'customer_name' => 'required|string|max:255',
//         'customer_number' => 'required|string|max:10|unique:customers,customer_number',
//     ]);

//     Customer::create([
//         'user_id' => Auth::id(),
//         'customer_name' => $request->customer_name,
//         'customer_number' => $request->customer_number,
//         'remain_labor_cost' => 0,
//         'remain_fine_cost' => 0,
//         'total_bill' => 0,
//     ]);

//     return redirect()->back()->with('success', 'Customer added successfully!');
// }

public function store(Request $request)
{
    // Validate the request first
    $request->validate([
        'customer_name' => 'required|string|max:255',
        'customer_number' => 'required', // Ensure the customer number is unique
    ]);

    // Check if the user is logged in
    if (Auth::check()) {
        $user = Auth::user();
// dd($user);
        // Debugging: Check if subscription is 'true' or 'false'
        // dd($user->is_subscription); // You can remove this after confirming the result

        // Fetch the first customer of the logged-in user (if any)
        $customerExists = Customer::where('user_id', $user->id)->first();

        // If the user does not have a customer yet, allow adding the first one
        if (!$customerExists) {
            Customer::create([
                'user_id' => $user->id,
                'customer_name' => $request->customer_name,
                'customer_number' => $request->customer_number,
                'remain_labor_cost' => 0,
                'remain_fine_cost' => 0,
                'total_bill' => 0,
            ]);

            return redirect()->back()->with('success', 'Customer added successfully!');
        }

        // If `is_subscription` is "true", allow unlimited customers
        if ($user->is_subscription === 'true') {
            Customer::create([
                'user_id' => $user->id,
                'customer_name' => $request->customer_name,
                'customer_number' => $request->customer_number,
                'remain_labor_cost' => 0,
                'remain_fine_cost' => 0,
                'total_bill' => 0,
            ]);

            return redirect()->back()->with('success', 'Customer added successfully!');
        }

        // If `is_subscription` is "false", limit customers to 5
        $customerCount = Customer::where('user_id', $user->id)->count();
        if ($customerCount >= 5) {
            return redirect()->back()->with('error', 'You can only add up to 5 customers.');
        }

        // Allow adding another customer within the limit
        Customer::create([
            'user_id' => $user->id,
            'customer_name' => $request->customer_name,
            'customer_number' => $request->customer_number,
            'remain_labor_cost' => 0,
            'remain_fine_cost' => 0,
            'total_bill' => 0,
        ]);

        return redirect()->back()->with('success', 'Customer added successfully!');
    }

    // If the user is NOT logged in, allow adding a customer without a user ID (guest users)
    Customer::create([
        'user_id' => null,  // No user ID for guest users
        'customer_name' => $request->customer_name,
        'customer_number' => $request->customer_number,
        'remain_labor_cost' => 0,
        'remain_fine_cost' => 0,
        'total_bill' => 0,
    ]);

    return redirect()->back()->with('success', 'Customer added successfully !');
}



// public function customeradd()
// {
//     $customerExists = Customer::where('user_id', Auth::id())->exists();

//     return view('client.customer', compact('customerExists'));
// }


////////////////////////////////////////////////////////////////////////////////////



public function showAllCustomerBills($id)
{
    $user = Auth::user();

    $customer = Customer::where('id', $id)
                        ->where('user_id', $user->id)
                        ->firstOrFail();

    $bills = Billss::where('customer_id', $id)->get();

    $allItemCodes = [];
    foreach ($bills as $bill) {
        $codes = json_decode($bill->item_code, true) ?? [];
        $allItemCodes = array_merge($allItemCodes, $codes);
    }

    $items = Item::whereIn('item_code', $allItemCodes)->pluck('item_name', 'item_code');

    $costs = Cost::where('customer_id', $id)->get();
    $received_labor_cost = $costs->sum(function($cost) {
        return (float)$cost->receive_labor_cost;
    });
    $received_fine_cost = $costs->sum(function($cost) {
        return (float)$cost->receive_fine_cost;
    });
    $total_remain_labor_cost = $bills->sum(function($bill) {
        return (float)$bill->remain_labor_cost;
    });
    $total_remain_fine_cost = $bills->sum(function($bill) {
        return (float)$bill->remain_fine_cost;
    });
    $costs = Cost::where('customer_id', $id)->get();
    $received_labor_costs = $costs->map(function($cost) {
        return (float)$cost->receive_labor_cost;
    })->toArray();
    $fine_costs = $costs->map(function($cost) {
        return (float)$cost->receive_fine_cost;
    })->toArray();

    return view('client.allbillshow', compact(
        'bills', 'customer', 'items',
        'received_labor_cost', 'received_fine_cost',
        'total_remain_labor_cost', 'total_remain_fine_cost'
    ));
}

public function show($id)
{
    $bills = Billss::findOrFail($id);
    $itemCodes = json_decode($bills->item_code, true) ?? [];

    $items = Item::whereIn('item_code', $itemCodes)->pluck('item_name', 'item_code');
    $customerId = $bills->customer_id;

    $customer = Customer::where('id', $customerId)->first();

    $customerName = $customer->customer_name;

    $invoiceNo = $bills->invoice_no;

    $invoiceDate = $bills->bill_date;

    $laborcost = $bills->labor_cost;

    $finecost = $bills->fine_cost;

    $remainlaborcost = $bills->remain_labor_cost;

    $remainfinecost = $bills->remain_fine_cost;

    $billsData = Billss::where('customer_id', $customerId)->get();
    $totallaborcost = $billsData->sum(function($bill) {
        return array_sum(json_decode($bill->item_extra_cost, true) ?? []);
    });

    $totalfinecost = $billsData->sum('total_fine_cost');

    $billsData = Billss::where('customer_id', $customerId)->get();

    return view('client.billdetails', compact('bills', 'items', 'customer', 'customerName', 'invoiceNo', 'invoiceDate', 'laborcost', 'finecost','remainfinecost','remainlaborcost','totallaborcost','totalfinecost'));
}

public function create()
{
    $user = Auth::user();
    $customers = Customer::where('user_id', $user->id)->get();
    $items = Item::all();

    $itemsWithCodes = Item::pluck('item_name', 'item_code');

    return view('client.addBill', compact('customers', 'items', 'itemsWithCodes'));
}

public function validateItem(Request $request)
{
    $validated = $request->validate([
        'item_code' => 'required|string',
        'item_name' => 'required|string',
    ]);

    $item = Item::where('item_code', $validated['item_code'])
                ->where('item_name', $validated['item_name'])
                ->first();

    if (!$item) {
        return response()->json([
            'status' => 'error',
            'message' => 'Item code or name does not match the records!'
        ]);
    }

    return response()->json([
        'status' => 'success',
        'message' => 'Item is valid.'
    ]);
}

public function billstore(Request $request)
{
    $request->validate([
        'customer_name' => 'required|exists:customers,id',
        'bill_date' => 'required|date',
        'items' => 'required|json',
        'user_id' => 'required|exists:users,id'
    ]);

    $user = Auth::user();

    // Count the bills for this user
    $userBillCount = Billss::where('user_id', $user->id)->count();

    // Allow unlimited bills for subscribed users
    if ($user->is_subscription === 'true') {
        $allowBill = true;
    } else {
        $allowBill = $userBillCount < 5; // Allow only if bills are less than 5
    }

    if (!$allowBill) {
        return redirect()->back()->with('error', 'You can only add up to 5 bills.');
    }

    $items = json_decode($request->items, true);

    $totalLaborCost = array_sum(array_column($items, 'item_extra_cost'));
    $totalFineCost = array_sum(array_column($items, 'item_fine'));
    
    $lastInvoiceNo = Billss::where('user_id', $user->id)->latest()->value('invoice_no') ?? 0;
    $nextInvoiceNo = (int) $lastInvoiceNo + 1;

    $bill = Billss::create([
        'customer_id' => $request->customer_name,
        'customer_name' => Customer::where('id', $request->customer_name)->value('customer_name'),
        'user_id' => $user->id,
        'bill_date' => $request->bill_date,
        'total_labor_cost' => $totalLaborCost,
        'total_fine_cost' => $totalFineCost,
        'item_code' => json_encode(array_column($items, 'item_code')),
        'item_fine' => 0,
        'weight' => json_encode(array_map('strval', array_column($items, 'weight'))),
        'labor_cost' => json_encode(array_map('strval', array_column($items, 'labor_cost'))),
        'item_extra_cost' => json_encode(array_map('strval', array_column($items, 'item_extra_cost'))),
        'invoice_no' => $nextInvoiceNo, // ✅ Store as an integer
        'remain_labor_cost' => $totalLaborCost,
        'remain_fine_cost' => $totalFineCost,
    ]);

    $customer = Customer::where('id', $request->customer_name)->first();
    $customer->remain_labor_cost += $totalLaborCost;
    $customer->remain_fine_cost += $totalFineCost;
    $customer->total_bill = Billss::where('customer_id', $request->customer_name)->count();
    $customer->save();

    return redirect()->route('client.bills')->with('success', 'Bill saved successfully.');
}





public function getItemByCode(Request $request)
{
    $item = Item::where('item_code', $request->item_code)->first();

    if ($item) {
        return response()->json([
            'success' => true,
            'item_name' => $item->item_name
        ]);
    } else {
        return response()->json([
            'success' => false,
            'message' => 'Item not found'
        ]);
    }
}

public function getCustomers()
{
    $user = Auth::user();
    $customers = Customer::where('user_id', $user->id)->select('id', 'name')->get();
    return response()->json($customers);
}


public function storecost(Request $request)
{
    DB::beginTransaction();

    try {
        $validator = Validator::make($request->all(), [
            'customer_id' => ['required', 'exists:customers,id'],
            'receive_labor_cost' => ['nullable', 'numeric'],
            'receive_fine_cost' => ['nullable', 'numeric'],
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->messages()], 422);
        }

        $customer = Customer::findOrFail($request->customer_id);

        $totalAvailableLaborCost = Billss::where('customer_id', $request->customer_id)->sum('remain_labor_cost');
        $totalAvailableFineCost = Billss::where('customer_id', $request->customer_id)->sum('remain_fine_cost');

        if ($request->receive_labor_cost > $totalAvailableLaborCost) {
            return response()->json(['error' => 'Received labor cost exceeds available labor cost.'], 422);
        }

        if ($request->receive_fine_cost > $totalAvailableFineCost) {
            return response()->json(['error' => 'Received fine cost exceeds available fine cost.'], 422);
        }

        $remainingLaborCost = $request->receive_labor_cost ?? 0;
        $remainingFineCost = $request->receive_fine_cost ?? 0;

        $bills = Billss::where('customer_id', $request->customer_id)->get();

        foreach ($bills as $bill) {
            if ($remainingLaborCost > 0) {
                $deductLaborCost = min($remainingLaborCost, $bill->remain_labor_cost);
                $bill->remain_labor_cost -= $deductLaborCost;
                $remainingLaborCost -= $deductLaborCost;
            }

            if ($remainingFineCost > 0) {
                $deductFineCost = min($remainingFineCost, $bill->remain_fine_cost);
                $bill->remain_fine_cost -= $deductFineCost;
                $remainingFineCost -= $deductFineCost;
            }

            $bill->save();

            if ($remainingLaborCost <= 0 && $remainingFineCost <= 0) {
                break;
            }
        }

        $customer->remain_labor_cost = Billss::where('customer_id', $request->customer_id)->sum('remain_labor_cost');
        $customer->remain_fine_cost = Billss::where('customer_id', $request->customer_id)->sum('remain_fine_cost');
        $customer->save();

        $cost = Cost::create([
            'customer_id' => $request->customer_id,
            'receive_labor_cost' => $request->receive_labor_cost ?? 0,
            'receive_fine_cost' => $request->receive_fine_cost ?? 0,
        ]);
        
        $totalLaborReceiveAmount = $request->receive_labor_cost;
            $totalFineReceiveAmount = $request->receive_fine_cost;

            $getallcustomerbill = Billss::where('customer_id', $request->customer_id)
                ->orderBy('id')
                ->get();

            foreach ($getallcustomerbill as $bill) {

                // Process labor cost
                if ($totalLaborReceiveAmount > 0) {
                    $laborRemaining = $bill->total_labor_cost - $bill->receive_labor_cost;

                    if ($laborRemaining > 0) {
                        $adjustableLabor = min($totalLaborReceiveAmount, $laborRemaining);

                        $bill->receive_labor_cost += $adjustableLabor;
                        $bill->remain_labor_cost = $bill->total_labor_cost - $bill->receive_labor_cost;

                        $totalLaborReceiveAmount -= $adjustableLabor;
                    }
                }

                // Process fine cost
                if ($totalFineReceiveAmount > 0) {
                    $fineRemaining = $bill->total_fine_cost - $bill->receive_fine_cost;

                    if ($fineRemaining > 0) {
                        $adjustableFine = min($totalFineReceiveAmount, $fineRemaining);

                        $bill->receive_fine_cost += $adjustableFine;
                        $bill->remain_fine_cost = $bill->total_fine_cost - $bill->receive_fine_cost;

                        $totalFineReceiveAmount -= $adjustableFine;
                    }
                }

                $bill->save();

                if ($totalLaborReceiveAmount <= 0 && $totalFineReceiveAmount <= 0) {
                    break;
                }
            }

        DB::commit();

        return response()->json([
            'message' => 'Costs allocated successfully.',
            'total_remaining_labor_cost' => $customer->remain_labor_cost,
            'total_remaining_fine_cost' => $customer->remain_fine_cost,
        ], 201);

    } catch (\Exception $e) {
        DB::rollback();
        return response()->json(['error' => $e->getMessage()], 500);
    }
}



}

