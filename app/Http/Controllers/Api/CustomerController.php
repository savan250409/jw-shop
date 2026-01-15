<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Customer;
use App\Models\Item;
use App\Models\Bill;
use App\Models\BillItem;
use App\Models\Cost;
use App\Models\Total;
use App\Models\Billss;
use App\Models\Register;
use App\Models\Login;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use Termwind\Components\Raw;
use App\Models\User;

class CustomerController extends Controller
{

  //customers add
          public function store(Request $request)
          {
              $validator = Validator::make($request->all(), [
                  'customer_name' => 'required|string|max:255',
                  'customer_number' => 'nullable|numeric',
                  'user_id' => 'required', // Ensure user_id exists in the users table
              ]);
          
              if ($validator->fails()) {
                  return response()->json(['error' => $validator->messages()], 422);
              }
          
              $user = User::where('id', $request->user_id)->first();
              if (!$user) {
                  return response()->json(['error' => 'User not found .'], 404);
              }
          
              $customer = Customer::where('user_id', $request->user_id)->first();
          
              if (!$customer) {
                  $validatedData = $validator->validated();
                  $newCustomer = Customer::create($validatedData);
          
                  return response()->json([
                      'message' => 'First customer added successfully',
                      'data' => $newCustomer
                  ], 201);
              }
          
              if ($customer->is_subscription) {
                  $validatedData = $validator->validated();
                  $newCustomer = Customer::create($validatedData);
          
                  return response()->json([
                      'message' => 'Customer added successfully',
                      'data' => $newCustomer
                  ], 201);
              } else {
                  if ($user->is_subscription === 'false') {
                    $customerCount = Customer::where('user_id', $request->user_id)->count();

                    if ($customerCount >= 5) {
                        return response()->json(['error' => 'User is allowed to create only 5 customers.'], 403);
                    }
                }
                  $validatedData = $validator->validated();
                  $newCustomer = Customer::create($validatedData);
          
                  return response()->json([
                      'message' => 'Customer added successfully',
                      'data' => $newCustomer
                  ], 201);
              }
          }
          
            public function showBills($id)
        {
            $customer = Customer::with('bills')->findOrFail($id);
        
            return view('customer.bills', compact('customer'));
        }


// customer update

        public function update(Request $request, $id)
        {
            $customer = Customer::where('id', $id)->first();
    
            if (!$customer) {
                return response()->json(['error' => 'Customer not found'], 404);
            }
    
            $validator = Validator::make($request->all(), [
                'customer_name' => 'required|string|max:255',
                'customer_number' => 'nullable|number',
            ]);
    
            if ($validator->fails()) {
                return response()->json(['errors' => $validator->errors()], 422);
            }
    
            $customer->update($validator->validated());
    
            return response()->json([
                'message' => 'Customer updated successfully',
                'data' => $customer
            ], 200);
        }

        public function show(Request $request, $userId)
        {
            $customers = Customer::where('user_id', $userId)->get();
         foreach ($customers as &$customer) {
                $customer['total_bill'] = (int) $customer['total_bill'];
                $customer['remain_fine_cost'] = number_format((float)$customer['remain_fine_cost'], 3, '.', '');

            }
            unset($customer);
        
            return response()->json([
                'message' => 'Customer details retrieved successfully',
                'data' => $customers
            ], 200);
        }


        public function storeitem(Request $request)
        {
            $validator = Validator::make($request->all(), [
                'item_name' => 'required|string|max:255',
                'item_code' => 'required|alpha_num',
            ]);
    
            if ($validator->fails()) {
                return response()->json(['errors' => $validator->errors()], 422);
            }
    
            $item = Item::create($validator->validated());
    
            return response()->json([
                'message' => 'Item add successfully',
                'data' => $item
            ], 201);
        }
    
    //item update
    
        public function updateitem(Request $request, $id)
        {
            $item = Item::where('id', $id)->first();
    
            if (!$item) {
                return response()->json(['error' => 'Item not found'], 404);
            }
    
            $validator = Validator::make($request->all(), [
                'item_name' => 'required|string|max:255',
                'item_code' => 'required|alpha_num',
    
            ]);
    
            if ($validator->fails()) {
                return response()->json(['errors' => $validator->errors()], 422);
            }
    
            $item->update($validator->validated());
    
            return response()->json([
                'message' => 'Item update successfully',
                'data' => $item
            ], 200);
        }
    
    // items show
    
        public function showitem()
        {
            $items = Item::all();
    
            if ($items->isEmpty()) {
                return response()->json(['error' => 'Items not found'], 404);
            }
    
            return response()->json([
                'message' => 'Items details show successfully',
                'data' => $items
            ], 200);
        }

        public function storecost(Request $request)
        {
            $validator = Validator::make($request->all(), [
                'customer_id' => [
                    'required',
                    'exists:customers,id',
                    function ($attribute, $value, $fail) {
                        if (Billss::where('customer_id', $value)->doesntExist()) {
                            $fail('The ' . $attribute . ' does not have any related bills.');
                        }
                    }
                ],
                'receive_labor_cost' => ['required', 'numeric'],
                'receive_fine_cost' => ['required', 'numeric'],
            ]);
        
            if ($validator->fails()) {
                return response()->json(['errors' => $validator->messages()], 422);
            }
        
            // $totalAvailableLaborCost = Billss::where('customer_id', $request->customer_id)->sum('remain_labor_cost');
            // $totalAvailableFineCost = Billss::where('customer_id', $request->customer_id)->sum('remain_fine_cost');
        
            // if ($request->receive_labor_cost > $totalAvailableLaborCost) {
            //     return response()->json([
            //         'error' => 'Received labor cost exceeds available labor cost.',
            //     ], 422);
            // }
        
            // if ($request->receive_fine_cost > $totalAvailableFineCost) {
            //     return response()->json([
            //         'error' => 'Received fine cost exceeds available fine cost.',
            //     ], 422);
            // }
        $totalLaborReceiveAmount = $request->receive_labor_cost;
        $totalFineReceiveAmount = $request->receive_fine_cost;
        
        $getallcustomerbill = Billss::where('customer_id', $request->customer_id)
            ->orderBy('id')
            ->get();
        
        $totalLaborRemaining = 0;
        $totalFineRemaining = 0;
        
        foreach ($getallcustomerbill as $bill) {
            $totalLaborRemaining += ($bill->total_labor_cost - $bill->receive_labor_cost);
            $totalFineRemaining += ($bill->total_fine_cost - $bill->receive_fine_cost);
        }
        if ($totalLaborReceiveAmount > $totalLaborRemaining) {
            return response()->json([
                'error' => 'Receive labor amount is more than remaining labor cost.'
            ], 400);
        }
        
        if ($totalFineReceiveAmount > $totalFineRemaining) {
            return response()->json([
                'error' => 'Receive fine amount is more than remaining fine cost.'
            ], 400);
        }
        
        foreach ($getallcustomerbill as $bill) {
        
            if ($totalLaborReceiveAmount > 0) {
                $laborRemaining = $bill->total_labor_cost - $bill->receive_labor_cost;
        
                if ($laborRemaining > 0) {
                    $adjustableLabor = min($totalLaborReceiveAmount, $laborRemaining);
        
                    $bill->receive_labor_cost += $adjustableLabor;
                    $bill->remain_labor_cost = $bill->total_labor_cost - $bill->receive_labor_cost;
        
                    $totalLaborReceiveAmount -= $adjustableLabor;
                }
            }
        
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
        $totalRemainLabor = 0;
        $totalRemainFine = 0;
        foreach ($getallcustomerbill as $bill) {
            $totalRemainLabor += $bill->remain_labor_cost;
            $totalRemainFine += $bill->remain_fine_cost;
        }
        
        Customer::where('id', $request->customer_id)->update([
            'remain_labor_cost' => $totalRemainLabor,
            'remain_fine_cost' => $totalRemainFine,
        ]);
        return response()->json([
            'message' => 'Costs allocated successfully.',
            'entry' => [
                'customer_id' => (string) $request->customer_id,
                'receive_labor_cost' => (string) $request->receive_labor_cost,
                'receive_fine_cost' => (string) $request->receive_fine_cost,
                'remain_labor_cost' => number_format($totalRemainLabor, 2),
                'remain_fine_cost' => number_format($totalRemainFine, 2),
                'total_labor_cost' => number_format($bill->total_labor_cost, 2),
                'total_fine_cost' => number_format($bill->total_fine_cost, 2),
            ],
        ], 201);

        }
        
        
        //show customer details for id wise
        public function showtotalcustomer($userId)
        {
                     
            $customers = Customer::where('user_id', $userId)->get();

            if ($customers->isEmpty()) {
                return response()->json(['error' => 'No customers found'], 404);
            }
            
            $total_customer = $customers->count();
            $customerIds = $customers->pluck('id');
            
            $total_unique_invoices = Billss::whereIn('customer_id', $customerIds)
                ->get()
                ->flatMap(function ($bill) {
                    $invoices = json_decode($bill->invoice_no, true);
                    return is_array($invoices) ? $invoices : [$invoices];
                })
                ->unique()
                ->count();
            
            $total_remain_labor_cost = Customer::whereIn('id', $customerIds)->sum('remain_labor_cost');
            $total_remain_fine_cost = Customer::whereIn('id', $customerIds)->sum('remain_fine_cost');
            
            return response()->json([
                'message' => 'Data shown successfully',
                'data' => [
                    'total_customer' => $total_customer,
                    'remain_labor_cost' => number_format($total_remain_labor_cost, 2, '.', ''),
                    'remain_fine_cost' => number_format($total_remain_fine_cost, 2, '.', ''),
                    'total_bills' => $total_unique_invoices,
                ]
            ], 200);
        }
        
        public function showbillbycustomer($id)
        {
            $bills = Billss::where('customer_id', $id)->get();
        
            if ($bills->isEmpty()) {
                return response()->json(['error' => 'No bills found for the customer'], 404);
            }
        
            $firstBill = $bills->first();
        
            $billItems = $bills->flatMap(function ($bill) {
                $itemCodes = json_decode($bill->item_code, true) ?? [];
                $weights = json_decode($bill->weight, true) ?? [];
                $laborCosts = json_decode($bill->labor_cost, true) ?? [];
                $itemExtraCosts = json_decode($bill->item_extra_cost, true) ?? [];
        
                return collect($itemCodes)->map(function ($itemCode, $index) use ($weights, $laborCosts, $itemExtraCosts) {
                    $weight = isset($weights[$index]) ? $weights[$index] : 0;
                    $laborCost = isset($laborCosts[$index]) ? $laborCosts[$index] : 0;
                    $itemExtra = $itemExtraCosts[$index] ?? 0;
                    $itemFine = ($weight * $laborCost) / 100;
        
                    return [
                        'item_code' => (string)$itemCode,
                        'weight' => number_format((float)$weight, 2, '.', ''),
                        'labor_cost' => number_format((float)$laborCost, 2, '.', ''),
                        'item_extra_cost' => (string)$itemExtra,
                        'item_fine' => number_format((float)$itemFine, 2, '.', ''),
                    ];
                });
            })->values()->all();
        
            $totalLaborCost = $bills->sum(function ($bill) {
                return array_sum(json_decode($bill->item_extra_cost, true) ?? []);
            });
        
            $totalFineCost = $bills->sum(function ($bill) {
                $weights = json_decode($bill->weight, true) ?? [];
                $laborCosts = json_decode($bill->labor_cost, true) ?? [];
                return array_sum(array_map(function ($weight, $labor_cost) {
                    return ($weight * $labor_cost) / 100;
                }, $weights, $laborCosts));
            });
        
            // $receiveLaborCost = Cost::where('customer_id', $id)->sum('receive_labor_cost');
            // $receiveFineCost = Cost::where('customer_id', $id)->sum('receive_fine_cost');
        
            // $remainLaborCost = $totalLaborCost - $receiveLaborCost;
            // $remainFineCost = $totalFineCost - $receiveFineCost;
              $receiveLaborCost = $bills->sum(function ($bill) {
                return (float) $bill->receive_labor_cost;
            });

            $receiveFineCost = $bills->sum(function ($bill) {
                return (float) $bill->receive_fine_cost;
            });

            $customer = Customer::where('id', $id)->first();
            $remainLaborCost = $customer ? (float) $customer->remain_labor_cost : 0;
            $remainFineCost = $customer ? (float) $customer->remain_fine_cost : 0;
        
            return response()->json([
                'message' => 'Customer bills retrieved successfully',
                'bill_id' => $firstBill->id,
                'customer_name' => $firstBill->customer_name,
                'customer_id' => (int)$firstBill->customer_id,
                'bill_date' => $firstBill->bill_date,
                'invoice_no' => $bills->pluck('invoice_no')->flatten()->map(function ($item) {
                    $decoded = is_string($item) ? json_decode($item, true) : $item;
                    if (is_array($decoded)) {
                        $decoded = collect($decoded)->map(function ($value) {
                            return explode(',', $value);
                        })->flatten();
                    }
                    return $decoded;
                })->flatten()->unique()->map(fn($item) => (int) $item)->values()->all(),
                'total_labor_cost' => number_format((float)$totalLaborCost, 2, '.', ''),
                'total_fine_cost' => number_format((float)$totalFineCost, 2, '.', ''),
                'receive_labor_cost' => number_format((float)$receiveLaborCost, 2, '.', ''),
                'receive_fine_cost' => number_format((float)$receiveFineCost, 2, '.', ''),
                'remain_labor_cost' => number_format((float)$remainLaborCost, 2, '.', ''),
                'remain_fine_cost' => number_format((float)$remainFineCost, 2, '.', ''),
                'data' => [
                    'bill_items' => $billItems,
                ],
            ], 200);
        }
        
        public function billes(Request $request)
        {
            DB::beginTransaction();
        
            try {
               
               $user = User::find($request->user_id);

                $lastInvoiceNo = Billss::where('user_id', $request->user_id)
                    ->orderBy('invoice_no', 'desc')
                    ->lockForUpdate()
                    ->value('invoice_no');
                
                $nextInvoiceNo = is_numeric($lastInvoiceNo) ? $lastInvoiceNo + 1 : 1;
                
                while (Billss::where('user_id', $request->user_id)->where('invoice_no', $nextInvoiceNo)->exists()) {
                    $nextInvoiceNo++;
                }
                        
                $weight = json_decode($request->weight, true) ?? [];
                $labor_cost = json_decode($request->labor_cost, true) ?? [];
                $item_extra_cost = json_decode($request->item_extra_cost, true) ?? [];
                $item_code = json_decode($request->item_code, true) ?? [];
        
                $weight = is_array($weight) ? array_map('floatval', $weight) : [];
                $labor_cost = is_array($labor_cost) ? array_map('floatval', $labor_cost) : [];
                $item_extra_cost = is_array($item_extra_cost) ? array_map('floatval', $item_extra_cost) : [];
        
                // Calculate total labor cost
                $total_labor_cost = array_sum($item_extra_cost);
        
                $total_item_fine = 0;
                for ($i = 0; $i < count($weight); $i++) {
                    $w = $weight[$i] ?? 0;
                    $l = $labor_cost[$i] ?? 0;
                    $total_item_fine += ($w * $l) / 100;
                }
        
                $billCount = Billss::where('user_id', $request->user_id)->count();
                  if ($user && $user->is_subscription === 'false' && $billCount >= 5) {
                    return response()->json([
                        'error' => 'You can only add up to 5 bills.'
                    ], 403);
                }
        
                $bill = Billss::create([
                    'user_id' => $request->user_id,
                    'customer_id' => $request->customer_id,
                    'customer_name' => $request->customer_name,
                    'bill_date' => $request->bill_date,
                    'invoice_no' => $nextInvoiceNo,
                    'total_labor_cost' => $total_labor_cost,
                    'total_fine_cost' => $total_item_fine,
                    'weight' => json_encode(array_map(fn($w) => number_format($w, 2, '.', ''), $weight)),
                    'item_code' => json_encode($item_code),
                    'labor_cost' => json_encode(array_map(fn($l) => number_format($l, 2, '.', ''), $labor_cost)),
                    'item_extra_cost' => json_encode($item_extra_cost),
                    'remain_labor_cost' => $total_labor_cost - Cost::where('customer_id', $request->customer_id)->sum('receive_labor_cost'),
                    'remain_fine_cost' => $total_item_fine - Cost::where('customer_id', $request->customer_id)->sum('receive_fine_cost')
                ]);
          $customer = Customer::find($request->customer_id);
                if ($customer) {
                    $customer->remain_labor_cost += $bill->remain_labor_cost;
                    $customer->remain_fine_cost += $bill->remain_fine_cost;
                    $customer->total_bill = Billss::where('customer_id',$request->customer_id)->count();
                    $customer->save();
                }
                DB::commit();
        
                return response()->json([
                    'message' => 'Bill processed successfully',
                    'data' => $bill
                ], 200);
        
            } catch (\Exception $e) {
                DB::rollBack();
                return response()->json(['error' => $e->getMessage()], 500);
            }
        }

        public function showbillss($userId)
        {
            $billitems = Billss::whereHas('customer', function ($query) use ($userId) {
                $query->where('user_id', $userId);
            })->orderBy('id', 'desc')->get(); 
            
            if ($billitems->isEmpty()) {
                return response()->json(['error' => 'Bill not found'], 404);
            }
            
            $result = $billitems->map(function ($billitem) use ($billitems) {
                $customerId = $billitem->customer_id;
            
                $customerBills = $billitems->where('customer_id', $customerId);
            
                $totalLaborCost = sprintf("%.2f", $customerBills->sum('total_labor_cost'));
                $totalFineCost = sprintf("%.2f", $customerBills->sum('total_fine_cost'));
                $receiveLaborCost = sprintf("%.2f", $customerBills->sum('receive_labor_cost'));
                $receiveFineCost = sprintf("%.2f", $customerBills->sum('receive_fine_cost'));
                $currentreceiveLaborCost = number_format($billitem->receive_labor_cost, 2, '.', '');
                $currentreceiveFineCost = number_format($billitem->receive_fine_cost, 2, '.', '');
            
                $remainLaborCost = sprintf("%.2f", $totalLaborCost - $receiveLaborCost);
                $remainFineCost = sprintf("%.2f", $totalFineCost - $receiveFineCost);
            
                $currentLaborCost = number_format(array_sum(json_decode($billitem->item_extra_cost, true) ?? []), 2, '.', '');
            
                $currentItemFine = number_format(collect(json_decode($billitem->weight, true) ?? [])->zip(
                    json_decode($billitem->labor_cost, true) ?? []
                )->sum(function ($pair) {
                    [$weight, $laborCost] = $pair;
                    return ($weight * $laborCost) / 100;
                }), 2, '.', '');
            
                $otherBills = $customerBills->where('id', '!=', $billitem->id);
                $otherRemainLaborCost = number_format($otherBills->sum('remain_labor_cost'), 2, '.', '');
                $otherRemainFineCost = number_format($otherBills->sum('remain_fine_cost'), 2, '.', '');
            
                return [
                    'customer_id' => (int)$customerId,
                    'customer_name' => $billitem->customer_name,
                    'total_labor_cost' => $totalLaborCost,
                    'total_fine_cost' => $totalFineCost,
                    'remain_labor_cost' => $remainLaborCost,
                    'remain_fine_cost' => $remainFineCost,
                    // 'receive_labor_cost' => $receiveLaborCost,
                    // 'receive_fine_cost' => $receiveFineCost,
                    'receive_labor_cost' => $currentreceiveLaborCost,
                'receive_fine_cost' => $currentreceiveFineCost,
                    'current_labor_cost' => $currentLaborCost,
                    'current_item_fine' => $currentItemFine,
                    'other_bill_remain_labor_cost' => $otherRemainLaborCost,
                    'other_bill_remain_fine_cost' => $otherRemainFineCost,
                    'bill_data' => [
                        'bill_id' => $billitem->id,
                        'invoice_no' => $billitem->invoice_no,
                        'customer_name' => $billitem->customer_name,
                        'bill_date' => $billitem->bill_date ? date('d-m-Y', strtotime($billitem->bill_date)) : null,
                        'items' => $this->formatBillItems($billitem),
                    ],
                ];
            });

            return response()->json([
                'message' => 'Bill items retrieved successfully',
                'data' => $result->values(),
            ], 200);
        }
        private function formatBillItems($billitem)
        {
            $itemCodes = json_decode($billitem->item_code, true) ?? [];
            $weights = json_decode($billitem->weight, true) ?? [];
            $laborCosts = json_decode($billitem->labor_cost, true) ?? [];
            $itemExtraCosts = json_decode($billitem->item_extra_cost, true) ?? [];
        
            return array_map(function ($index) use ($itemCodes, $weights, $laborCosts, $itemExtraCosts) {
                return [
                    'item_code' => $itemCodes[$index] ?? '',
                    'weight' => isset($weights[$index]) ? sprintf("%.2f", $weights[$index]) : '0.00',
                    'labor_cost' => isset($laborCosts[$index]) ? sprintf("%.2f", $laborCosts[$index]) : '0.00',
                    'item_extra_cost' => isset($itemExtraCosts[$index]) ? sprintf("%.2f", $itemExtraCosts[$index]) : '0.00',
                    'item_fine' => isset($weights[$index], $laborCosts[$index])
                        ? (string)round(($weights[$index] * $laborCosts[$index] / 100), 2)
                        : '0.00',
                ];
            }, array_keys($itemCodes));
        }
        
        
        public function register(Request $request)
        {
            $validator = Validator::make($request->all(), [
                'number' => 'required|unique:register,number|digits:10',
                'password' => 'required|min:6',
            ]);
        
            if ($validator->fails()) {
                return response()->json(['errors' => $validator->messages()], 422);
            }
        
            $customer = new Register();
            $customer->number = $request->number;
            $customer->password = bcrypt($request->password);
            $customer->save();
        
            return response()->json([
                'message' => 'Customer registered successfully',
                'data' => $customer
            ], 201);
        }


        public function login(Request $request)
        {
            $validator = Validator::make($request->all(), [
                'number' => 'required|digits:10',
                'password' => 'required',
            ]);
    
            if ($validator->fails()) {
                return response()->json(['errors' => $validator->messages()], 422);
            }
    
            $customer = Register::where('number', $request->number)->first();
    
            if (!$customer || !Hash::check($request->password, $customer->password)) {
                return response()->json(['error' => 'Invalid credentials'], 401);
            }
    
            return response()->json([
                'message' => 'Customer logged in successfully',
                'data' => $customer
            ], 200);
        }

// customer id through delete customer extra

        public function deleteCustomer($id)
        {
            $customer = Customer::find($id);
        
            if (!$customer) {
                return response()->json(['error' => 'Customer not found'], 404);
            }
        
            Billss::where('customer_id', $id)->delete();
            Cost::where('customer_id', $id)->delete();
        
            $customer->delete();
        
            return response()->json(['message' => 'Customer deleted successfully'], 200);
        }
        
        public function deleteBillss($id)
        {
            $billss = Billss::find($id);
    
            if (!$billss) {
                return response()->json(['error' => 'Bill not found'], 404);
            }
    
            $billss->delete();
    
            return response()->json(['message' => 'Bill deleted successfully'], 200);
        }
        
        public function showCost()
        {
            $costs = Cost::all();
    
            if ($costs->isEmpty()) {
                return response()->json(['error' => 'No cost found'], 404);
            }
    
            $result = $costs->map(function ($cost) {
                return [
                    'id' => $cost->id,
                    'customer_id' => $cost->customer_id,
                    'receive_labor_cost' => $cost->receive_labor_cost,
                    'receive_fine_cost' => (float) number_format($cost->receive_fine_cost, 2, '.', ''),
                    'created_at' => $cost->created_at,
                    'updated_at' => $cost->updated_at,
                ];
            });
    
            return response()->json([
                'message' => 'Cost data retrieved successfully',
                'data' => $result
            ], 200);
        }

        public function dropItemNameColumn()
        {
            try {
                // Check if the column exists before attempting to drop it
                if (Schema::hasColumn('billsses', 'item_name')) {
                    Schema::table('billsses', function (Blueprint $table) {
                        $table->dropColumn('item_name');
                    });
    
                    return response()->json([
                        'message' => 'Column "item_name" dropped successfully from the "billsses" table.'
                    ], 200);
                } else {
                    return response()->json([
                        'message' => 'Column "item_name" does not exist in the "billsses" table.'
                    ], 400);
                }
            } catch (\Exception $e) {
                return response()->json([
                    'error' => 'Failed to drop column.',
                    'details' => $e->getMessage()
                ], 500);
            }
        }

    
}






