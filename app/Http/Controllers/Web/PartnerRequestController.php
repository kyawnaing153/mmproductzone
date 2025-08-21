<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\PartnerRequest;
use App\Models\User;
use Illuminate\Http\Request;

class PartnerRequestController extends Controller
{
    public function sendRequest(Request $request)
    {
        $validator = validator([
            'name' => 'required|string',
            'phone' => 'required|string',
            'email' => 'required|string',
            'note' => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }
        #dd($request->user_id);
        $partnerRequest = PartnerRequest::create([
            'user_id' => $request->user_id,
            'shop_id' => $request->shop_id,
            'name' => $request->name,
            'phone' => $request->phone,
            'email' => $request->email,
            'status' => 'pending',
            'note' => $request->note,
        ]);
        
        return back()->with('success', 'Request sent successfully!');
    }

    public function showRequestToVendor($id){
        $requested_partners = PartnerRequest::where('shop_id', $id)->get();
        $minimumOrderAmountStatus = '';
        $freeDeliveryStatus  = '';
        $shop = '';
        foreach($requested_partners as $request){
            $shop = $request->shop_id;
        }
        return view('vendor-views.partner.index', compact('requested_partners', 'shop','minimumOrderAmountStatus', 'freeDeliveryStatus'));
    }

    public function detailViewRequestToVendor($id){
        $requested_partner = PartnerRequest::where('user_id', $id)->first();
        $customerDetail = User::where('id', $requested_partner->user_id)->first();
        #dd($requested_partner, $customerDetail);
        return view('vendor-views.partner.view', compact('requested_partner', 'customerDetail'));
    }

    public function updateStatus(Request $request, $id)
    {
        $partnerRequest = PartnerRequest::findOrFail($id);
        $partnerRequest->status = $request->status;
        $partnerRequest->save();

        return redirect()->back();
    }
}
