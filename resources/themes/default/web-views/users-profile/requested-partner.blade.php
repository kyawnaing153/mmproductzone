@extends('layouts.front-end.app')

@section('title', translate('order_Details'))

@section('content')
    <div class="container pb-5 mb-2 mb-md-4 mt-3 rtl __inline-47 text-align-direction">
        <div class="row g-3">
            @include('web-views.partials._profile-aside')

            <section class="col-lg-9">
                <div class="card h-100">
                    <div class="card-body">
                        @if($requestedPartners->count() > 0)
                            <div class="table-responsive">
                                <table id="datatable" class="table table-hover table-borderless table-thead-bordered table-nowrap table-align-middle card-table w-100 text-start">
                                    <thead class="thead-light thead-50 text-capitalize">
                                        <tr>
                                            <th>{{translate('sl')}}</th>
                                            <th>{{translate('product_owner_name')}}</th>
                                            <th>{{translate('status')}}</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($requestedPartners as $key => $requestedPartner)
                                            <tr>
                                                <td>{{++$key}}</td>
                                                <td>{{$requestedPartner->shop->name}}</td>
                                                <td><span class="badge
                                                            @if($requestedPartner->status == 'pending') badge-warning 
                                                            @elseif($requestedPartner->status == 'approved') badge-success 
                                                            @elseif($requestedPartner->status == 'rejected') badge-danger 
                                                            @endif">
                                                        {{ucfirst($requestedPartner->status)}}
                                                </span>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @else
                        <div class="d-flex justify-content-center align-items-center h-100">
                            <div class="text-center py-3 text-capitalize">
                                <img src="" class="mb-4" width="70" alt="error">
                                <h5 class="fs-14">{{translate('no_partners_found')}}</h5>
                            </div>
                        </div>
                        @endif
                    </div>
                </div>
            </section>
        </div>
    </div>

    <span id="message-ratingContent"
          data-poor="{{ translate('poor') }}"
          data-average="{{ translate('average') }}"
          data-good="{{ translate('good') }}"
          data-good-message="{{ translate('the_delivery_service_is_good') }}"
          data-good2="{{ translate('very_Good') }}"
          data-good2-message="{{ translate('this_delivery_service_is_very_good_I_am_highly_impressed') }}"
          data-excellent="{{ translate('excellent') }}"
          data-excellent-message="{{ translate('best_delivery_service_highly_recommended') }}"
    ></span>
@endsection


@push('script')
    <script src="{{ theme_asset(path: 'public/assets/front-end/js/spartan-multi-image-picker.js') }}"></script>
    <script src="{{ theme_asset(path: 'public/assets/front-end/js/account-order-details.js') }}"></script>
@endpush
