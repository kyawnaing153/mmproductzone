@extends('layouts.back-end.app-seller')

@section('title', translate('shop_view'))

@section('content')
<div class="content container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="mb-3">
                <h2 class="h1 mb-0 text-capitalize d-flex align-items-center gap-2">
                    <img width="20" src="{{dynamicAsset(path: 'public/assets/back-end/img/shop-info.png')}}" alt="">
                    {{translate('shop_info')}}
                </h2>
            </div>
            <div class="inline-page-menu my-4">
                <ul class="list-unstyled">
                    <li class="{{ Request::is('vendor/shop/index') && !request()->has('pagetype') ?'active':'' }}"><a href="{{route('vendor.shop.index')}}">{{translate('general')}}</a></li>
                    <li class="{{ Request::is('vendor/shop/show-partner-request') && !request()->has('pagetype') ?'active':'' }}"><a href="{{route('vendor.shop.show-partner-request', $shop)}}">{{translate('partner_request')}}</a></li>
                    @if (($minimumOrderAmountStatus && $minimumOrderAmountByVendor ) || ($freeDeliveryStatus && $freeDeliveryResponsibility == 'seller'))
                    <li class="{{ Request::is('vendor/shop/index') && request('pagetype') == 'order_settings' ?'active':'' }}">
                        <a href="{{ route('vendor.shop.index',['pagetype'=>'order_settings']) }}">{{translate('order_settings')}}</a>
                    </li>
                    @endif
                </ul>
            </div>
        </div>
    </div>

    <div class="card mb-3">
        <div class="card-header">
            <div class="px-3 py-4">
                <h5 class="text-capitalize mb-0 d-flex align-items-center gap-2">
                    <img width="20" src="{{dynamicAsset(path: 'public/assets/back-end/img/delivery.png')}}" alt="">
                    {{translate('view_requested_partner')}}
                    <span class="badge badge-soft-dark radius-50 fz-12">{{ $requested_partners->count() }}</span>
                </h5>
            </div>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table id="datatable"
                    class="table table-hover table-borderless table-thead-bordered table-nowrap table-align-middle card-table text-start">
                    <thead class="thead-light thead-50 text-capitalize">
                        <tr>
                            <th>{{translate('SL')}}</th>
                            <th>{{translate('name')}}</th>
                            <th>{{translate('phone')}}</th>
                            <th>{{translate('email')}}</th>
                            <th>{{translate('status')}}</th>
                            <th class="text-center">{{translate('action')}}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($requested_partners as $k=>$request)
                        <tr>
                            <th>{{++$k}}</th>
                            <td>{{$request['name']}}</td>
                            <td>{{$request['phone']}}</td>
                            <td>{{$request['email']}}</td>
                            <td>
                                @if(str_contains($request->status, 'pending'))
                                <label class="badge badge-soft-warning">{{ $request->status }}</label>
                                @elseif(str_contains($request->status, 'reject'))
                                <label class="badge badge-soft-alert">{{ $request->status }}</label>
                                @else
                                <label class="badge badge-soft-success">{{ $request->status }}</label>
                                @endif
                            </td>
                            <td>
                                <div class="d-flex gap-2 justify-content-center">
                                    <a class="btn btn-outline--primary btn-sm square-btn"
                                        title="{{ translate('view') }}"
                                        href="{{ route('vendor.shop.detail-view-partner-request', $request->user_id) }}">
                                        <i class="tio-invisible"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection