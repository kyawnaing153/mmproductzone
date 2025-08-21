@extends('layouts.back-end.app-seller')

@section('title', translate('product_Preview'))

@section('content')
<div class="content container-fluid">
    <div class="mb-3">
        <h2 class="h1 mb-0 d-flex gap-10">
            <img src="{{ dynamicAsset(path: 'public/assets/back-end/img/new-brand-setup.png') }}" alt="">
            {{ translate('category_Setup') }}
        </h2>
    </div>
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-body text-start">
                    <form action="{{ route('vendor.category.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <ul class="nav nav-tabs w-fit-content mb-4">
                            @foreach($languages as $lang)
                            <li class="nav-item text-capitalize">
                                <span
                                    class="nav-link form-system-language-tab cursor-pointer {{ $lang == $defaultLanguage? 'active':''}}"
                                    id="{{ $lang}}-link">
                                    {{ucfirst(getLanguageName($lang)).'('.strtoupper($lang).')'}}
                                </span>
                            </li>
                            @endforeach
                        </ul>
                        <div class="row">
                            <div class="col-lg-6">
                                <div>
                                    @foreach($languages as $lang)
                                    <div
                                        class="form-group {{ $lang != $defaultLanguage ? 'd-none':''}} form-system-language-form"
                                        id="{{ $lang}}-form">
                                        <label class="title-color">{{ translate('category_Name') }}<span
                                                class="text-danger">*</span> ({{strtoupper($lang) }})</label>
                                        <input type="text" name="name[]" class="form-control"
                                            placeholder="{{ translate('new_Category') }}" {{ $lang == $defaultLanguage? 'required':''}}>
                                    </div>
                                    <input type="hidden" name="lang[]" value="{{ $lang}}">
                                    @php
                                        $seller = \App\Models\Shop::where('seller_id', auth('seller')->id())->first();
                                    @endphp
                                    <input type="hidden" name="added_by" value="{{$seller->name}}">
                                    @endforeach
                                    <input name="position" value="0" class="d-none">
                                </div>
                                <div class="form-group">
                                    <label class="title-color" for="priority">{{ translate('priority') }}
                                        <span>
                                            <i class="tio-info-outined" data-toggle="tooltip" data-placement="top"
                                                title="{{ translate('the_lowest_number_will_get_the_highest_priority') }}"></i>
                                        </span>
                                    </label>

                                    <select class="form-control" name="priority" id="" required>
                                        <option disabled selected>{{ translate('recommended_set_Priority') }}</option>
                                        @for ($i = 0; $i <= 10; $i++)
                                            <option value="{{ $i}}">{{ $i}}</option>
                                            @endfor
                                    </select>
                                </div>
                                <div class="from_part_2">
                                    <label class="title-color">{{ translate('category_Logo') }}</label>
                                    <span class="text-info"><span class="text-danger">*</span> {{ THEME_RATIO[theme_root_path()]['Category Image'] }}</span>
                                    <div class="custom-file text-left">
                                        <input type="file" name="image" id="category-image"
                                            class="custom-file-input image-preview-before-upload"
                                            data-preview="#viewer"
                                            accept=".jpg, .png, .jpeg, .gif, .bmp, .tif, .tiff|image/*"
                                            required>
                                        <label class="custom-file-label"
                                            for="category-image">{{ translate('choose_File') }}</label>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-6 mt-4 mt-lg-0 from_part_2">
                                <div class="form-group">
                                    <div class="text-center mx-auto">
                                        <img class="upload-img-view" id="viewer" alt=""
                                            src="{{ dynamicAsset(path: 'public/assets/back-end/img/image-place-holder.png') }}">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="d-flex flex-wrap gap-2 justify-content-end">
                            <button type="reset" id="reset"
                                class="btn btn-secondary">{{ translate('reset') }}</button>
                            <button type="submit" class="btn btn--primary">{{ translate('submit') }}</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <div class="row mt-20" id="cate-table">
        <div class="col-md-12">
            <div class="card">
                <div class="px-3 py-4">
                    <div class="d-flex flex-wrap justify-content-between gap-3 align-items-center">
                        <div class="">
                            <h5 class="text-capitalize d-flex gap-1">
                                {{ translate('category_list') }}
                                <span
                                    class="badge badge-soft-dark radius-50 fz-12">{{ $categories->total() }}</span>
                            </h5>
                        </div>
                        <div class="d-flex flex-wrap gap-3 align-items-center">
                            <form action="{{ url()->current() }}" method="GET">
                                <div class="input-group input-group-custom input-group-merge">
                                    <div class="input-group-prepend">
                                        <div class="input-group-text">
                                            <i class="tio-search"></i>
                                        </div>
                                    </div>
                                    <input id="" type="search" name="searchValue" class="form-control"
                                        placeholder="{{ translate('search_by_category_name') }}"
                                        value="{{ request('searchValue') }}">
                                    <button type="submit"
                                        class="btn btn--primary">{{ translate('search') }}</button>
                                </div>
                            </form>
                        </div>

                    </div>
                </div>

                <div class="table-responsive">
                    <table
                        class="table table-hover table-borderless table-thead-bordered table-nowrap table-align-middle card-table w-100 text-start">
                        <thead class="thead-light thead-50 text-capitalize">
                            <tr>
                                <th>{{ translate('ID') }}</th>
                                <th class="text-center">{{ translate('category_Image') }}</th>
                                <th>{{ translate('name') }}</th>
                                <th>{{ translate('added_by') }}</th>
                                <th class="text-center">{{ translate('priority') }}</th>
                                <th class="text-center">{{ translate('category_status') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($categories as $key=>$category)
                            <tr>
                                <td>{{ ++$key }}</td>
                                <td class="d-flex justify-content-center">
                                    <div class="avatar-60 d-flex align-items-center rounded">
                                        <img class="img-fluid" alt=""
                                            src="{{ getStorageImages(path: $category->icon_full_url, type: 'backend-category') }}">
                                    </div>
                                </td>
                                <td>{{ $category['defaultname'] }}</td>
                                <td class="text-capitalize">{{ ucfirst($category['added_by']) }}</td>
                                <td class="text-center">
                                    {{ $category['priority'] }}
                                </td>
                                <td class="text-center">
                                    <span class="badge {{ $category['home_status'] == 1 ? 'badge-success' : 'badge-warning' }}">
                                        {{ $category['home_status'] == 1 ? 'Active' : 'Pending' }}
                                    </span>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="table-responsive mt-4">
                    <div class="d-flex justify-content-lg-end">
                        {{ $categories->links() }}
                    </div>
                </div>
                @if(count($categories) == 0)
                @include('layouts.back-end._empty-state',['text'=>'no_category_found'],['image'=>'default'])
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

@push('script')
<script src="{{ dynamicAsset(path: 'public/assets/back-end/js/products-management.js') }}"></script>
@endpush