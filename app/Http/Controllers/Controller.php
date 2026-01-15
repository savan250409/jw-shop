<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Bus\DispatchesJobs;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController;

class Controller extends BaseController
{
    use AuthorizesRequests, DispatchesJobs, ValidatesRequests;
}

// public function showbillbycustomer($id)
// {
//     $bills = Billss::where('customer_id', $id)->get();

//     if ($bills->isEmpty()) {
//         return response()->json(['error' => 'No bills found for the customer'], 404);
//     }

//     $result = $bills->map(function ($bill) {
//         $billItems = collect(json_decode($bill->item_name, true))->map(function ($itemName, $index) use ($bill) {
//             return [
//                 'item_name' => $itemName,
//                 'item_code' => json_decode($bill->item_code, true)[$index],
//                 'weight' => (intval(json_decode($bill->weight, true)[$index]) == json_decode($bill->weight, true)[$index])
//                     ? number_format(json_decode($bill->weight, true)[$index], 2, '.', '')
//                     : json_decode($bill->weight, true)[$index],
//                 // 'labor_cost' => round((float)json_decode($bill->labor_cost, true)[$index],2),
//                 // 'labor_cost' => number_format((float)(json_decode($bill->labor_cost, true)[$index] ?? 0), 2, '.', ''),
// 'labor_cost' => (intval(json_decode($bill->labor_cost, true)[$index]) == json_decode($bill->labor_cost, true)[$index])
// ? number_format(json_decode($bill->labor_cost, true)[$index], 2, '.', '')
// : json_decode($bill->labor_cost, true)[$index],
//                 'item_extra_cost' => (string)json_decode($bill->item_extra_cost, true)[$index],
//                 'item_fine' => (string)round((float)(json_decode($bill->weight, true)[$index] * json_decode($bill->labor_cost, true)[$index] / 100), 2),
//             ];


//         });

//         return [
//             'bill_id' => $bill->id,
//             'customer_name' => $bill->customer_name,
//             'customer_id' => $bill->customer_id,
//             'bill_date' => $bill->bill_date,
//             'invoice_no' => json_decode($bill->invoice_no, true),
//             'bill_items' => $billItems,

//         ];
//     });

//     return response()->json([
//         'message' => 'Customer bills retrieved successfully',
//         'total_labor_cost' => (string)$bills->sum(function ($bill) {
//             return array_sum(json_decode($bill->item_extra_cost, true));
//         }),
//         'total_fine_cost' => (string)round((float)$bills->sum(function ($bill) {
//             return array_sum(array_map(function ($weight, $labor_cost) {
//                 return ($weight * $labor_cost) / 100;
//             }, json_decode($bill->weight, true), json_decode($bill->labor_cost, true)));
//         }), 2),
//         'receive_labor_cost' => (string)Cost::where('customer_id', $bills->first()->customer_id)->sum('receive_labor_cost'),
//         'receive_fine_cost' => (string)Cost::where('customer_id', $bills->first()->customer_id)->sum('receive_fine_cost'),
//         'remain_labor_cost' => (string)$bills->first()->remain_labor_cost,
//         'remain_fine_cost' => (string)$bills->first()->remain_fine_cost,
//         'data' => $result
//     ], 200);
// }



// public function showbillss(Request $request)
// {
//     $billitems = Billss::all();

//     if ($billitems->isEmpty()) {
//         return response()->json(['error' => 'Bill not found'], 404);
//     }

//     $result = $billitems->map(function ($billitem) {
//         return [
//             'bill_id' => $billitem->id,
//             'customer_id' => $billitem->customer_id,
//             'customer_name' => $billitem->customer_name,
//             'bill_date' => $billitem->bill_date,
//             'invoice_no' => json_decode($billitem->invoice_no, true),
//             'total_labor_cost' => sprintf("%.2f", $billitem->total_labor_cost),
//             'total_fine_cost' => sprintf("%.2f", $billitem->total_fine_cost),
//             'weight' => array_map(function ($value) {
//                 return sprintf("%.2f", $value);
//             }, json_decode($billitem->weight, true)),
//             'item_name' => json_decode($billitem->item_name, true),
//             'labor_cost' => array_map(fn($value) => sprintf("%.2f", $value), json_decode($billitem->labor_cost, true)),
//             'item_extra_cost' => array_map(fn($value) => sprintf("%.2f", $value), json_decode($billitem->item_extra_cost, true)),
//             'remain_labor_cost' => sprintf("%.2f", $billitem->remain_labor_cost),
//             'remain_fine_cost' => sprintf("%.2f", $billitem->remain_fine_cost),
//             'receive_labor_cost' => sprintf("%.2f", Cost::where('customer_id', $billitem->customer_id)->sum('receive_labor_cost')),
//             'receive_fine_cost' => sprintf("%.2f", Cost::where('customer_id', $billitem->customer_id)->sum('receive_fine_cost')),
//             'current_labor_cost' => sprintf("%.2f", array_sum(json_decode($billitem->item_extra_cost, true))),
//             'current_item_fine' => sprintf("%.2f", $billitem->item_fine ?? 0),
//         ];
//     });

//     return response()->json([
//         'message' => 'Bill items retrieved successfully',
//         'data' => $result
//     ], 200);
// }
