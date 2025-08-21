@extends('layouts.back-end.app-seller')

@section('title', translate('shop_view'))

@section('content')
<div class="content container-fluid text-start">
    <div class="row g-2 mt-3">
        <div class="col-md-6">
            <div class="card h-100">
                <div class="card-header bg--primary--light">
                    <h5 class="card-title text-capitalize">{{translate('about_partner')}}</h5>
                </div>
                <div class="card-body">
                    <div>
                        <h6 class="mb-3 text-capitalize">
                            {{ $requested_partner->name }}
                        </h6>
                    </div>
                    <p class="text-capitalize">
                        {{ $requested_partner->note }}
                    </p>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card h-100">
                <div class="card-header bg--primary--light">
                    <h5 class="card-title text-capitalize">{{translate('partner_details')}}</h5>
                </div>
                <div class="card-body">
                    <div class="row gy-3 flex-grow-1 w-100">
                        <div class="col-6">
                            <div class="pair-list">
                                <div>
                                    <span class="key">{{translate('name')}}</span>
                                    <span>:</span>
                                    <span class="value text-capitalize">{{$requested_partner->name}}</span>
                                </div>
                                <div>
                                    <span class="key">{{translate('phone')}}</span>
                                    <span>:</span>
                                    <span class="value">{{$requested_partner->phone}}</span>
                                </div>
                                <div>
                                    <span class="key">{{translate('name')}}</span>
                                    <span>:</span>
                                    <span class="value">{{$requested_partner->email}}</span>
                                </div>
                                <div>
                                    <span class="key">{{ translate('status') }}</span>
                                    <span>:</span>
                                    <span class="badge value text-capitalize
                                        @if($requested_partner->status == 'pending') badge-soft-warning
                                        @elseif($requested_partner->status == 'approved') badge-soft-success
                                        @elseif($requested_partner->status == 'rejected') badge-soft-danger
                                        @endif">
                                        {{ $requested_partner->status }}
                                    </span>
                                </div>

                            </div>
                        </div>

                        <div class="col-6 d-flex gap-2 justify-content-center align-items-center">
                            <form action="{{ route('vendor.shop.update-partner-status', $requested_partner->id) }}" method="post">
                                @csrf
                                @method('PUT')
                                <input type="hidden" name="status" value="pending">
                                <button type="submit" class="btn btn-warning">
                                    {{ translate('Pending') }}
                                </button>
                            </form>

                            <form action="{{ route('vendor.shop.update-partner-status', $requested_partner->id) }}" method="post">
                                @csrf
                                @method('PUT')
                                <input type="hidden" name="status" value="approved">
                                <button type="submit" class="btn btn-success">
                                    {{ translate('Approved') }}
                                </button>
                            </form>

                            <form action="{{ route('vendor.shop.update-partner-status', $requested_partner->id) }}" method="post">
                                @csrf
                                @method('PUT')
                                <input type="hidden" name="status" value="rejected">
                                <button type="submit" class="btn btn-danger">
                                    {{ translate('Rejected') }}
                                </button>
                            </form>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection