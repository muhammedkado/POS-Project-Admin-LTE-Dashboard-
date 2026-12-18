@extends('layouts.dashboard.app')

@section('content')

    <div class="content-wrapper">

        <section class="content-header">

            <h1>{{ __('Products') }}</h1>
            <ol class="breadcrumb">
                <li><a href="{{route('dashboard.index')}}"><i class="fa fa-dashboard"></i> {{ __('Dashboard') }}</a>
                </li>
                <li class="active"> {{ __('Products') }}</li>
            </ol>
        </section>

        <section class="content">
                <div class="box box-primary">
                    <div class="box-header with-border">
                        <h3 class="box-title" style="margin-bottom: 15px">{{__('Products')}}</h3>
                        <form action="{{route('dashboard.products.index')}}" method="get">
                            <div class="row">
                                <div class="col-md-3">
                                    <input type="text" name="search" class="form-control" placeholder="{{__('Search')}}">
                                </div>
                                <div class="form-group col-md-3">
                                    {{--<label>{{__('Categories')}}</label>--}}
                                    <select class="form-control select2" name="category_id" style="width: 100%;">
                                        <option value="" selected>{{__('All Category')}}</option>
                                        @foreach($categories as $category)
                                            <option value="{{$category->id}}" {{ request()->category_id == $category->id ? 'selected' : ''}}>{{$category->display_name}}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-3">
                                    <button type="submit" class="btn btn-primary"><li class="fa fa-search mr-2"></li>{{__('Search')}}</button>
                                    @if(auth()->user()->hasPermission('products_create'))
                                        <a href="{{route('dashboard.products.create')}}" class="btn btn-primary "><li class="fa fa-plus mr-2"> </li>{{__('Add')}}</a>
                                    @else
                                        <a href="#" class="btn btn-primary disabled"><li class="fa fa-plus mr-2"> </li>{{__('Add')}}</a>
                                    @endif
                                </div>

                            </div>
                        </form>
                    </div>
                    <div class="box-body">
                        <div class="table-responsive">
                        <table class="table table-bordered products-table">
                            <thead>
                            <tr>
                                <th>#</th>
                                <th>{{__('Name')}}</th>
                                <th>{{__('Description')}}</th>
                                <th>{{__('Category')}}</th>
                                <th class="hidden-xs">{{__('Image')}}</th>
                                <th class="num">{{__('Purchasing Price')}}</th>
                                <th class="num">{{__('Selling Price')}}</th>
                                <th class="num">{{__('Profit Percent')}} %</th>
                                <th class="num">{{__('Stock')}}</th>
                                <th>{{__('Action')}}</th>
                            </tr>
                            </thead>
                            <tbody>
                            @forelse($products as $index => $product)
                                <tr>
                                    <td>{{$index +1}}</td>
                                    <td>{{$product->name}}</td>
                                    <td class="products-desc">{{ html_entity_decode(strip_tags($product->description), ENT_QUOTES | ENT_HTML5) }}</td>
                                    <td>{{$product->category?->display_name}}</td>
                                    <td class="hidden-xs">
                                        @if($product->hasCustomImage())
                                            <img src="{{$product->image_path}}" alt="{{$product->name}}" width="40" height="40" class="product-thumb">
                                        @else
                                            <span class="product-thumb product-thumb-placeholder" aria-hidden="true">{{$product->initials}}</span>
                                        @endif
                                    </td>
                                    <td class="num">{{$product->purchasing_price}}</td>
                                    <td class="num">{{$product->selling_price}}</td>
                                    <td class="num">{{$product->profit_percent}} %</td>
                                    <td class="num">
                                        @if($product->stock < 5)
                                            <span class="label label-danger">{{$product->stock}}</span>
                                        @else
                                            {{$product->stock}}
                                        @endif
                                    </td>
                                    <td class="products-actions">
                                        @if(auth()->user()->hasPermission('products_update'))
                                            <a href="{{ route('dashboard.products.edit', ['product' => $product->id]) }}" class="btn btn-info btn-sm"><li class="fa fa-edit mr-2"> </li>{{ __('Edit') }}</a>
                                        @else
                                            <a href="#" class="btn btn-info btn-sm disabled"><li class="fa fa-edit mr-2"> </li>{{ __('Edit') }}</a>
                                       @endif

                                        @if(auth()->user()->hasPermission('products_delete'))
                                            <form action="{{ route('dashboard.products.destroy', ['product' => $product->id]) }}" method="post" style="display: inline-block">
                                                @csrf
                                                {{method_field('delete')}}
                                                <button type="submit" class="btn btn-default btn-xs delete"><li class="fa fa-trash text-danger mr-2"> </li>{{__('Delete')}}</button>
                                            </form>
                                        @else
                                            <button type="submit" class="btn btn-default btn-xs disabled"><li class="fa fa-trash text-danger mr-2"> </li>{{__('Delete')}}</button>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="10" class="text-center">{{__('No Data Found')}}</td>
                                </tr>
                            @endforelse
                            </tbody>
                        </table>
                        </div>
                        {{$products->appends(request()->query())->links()}}
                    </div>
                </div>


        </section><!-- end of content -->

    </div><!-- end of content wrapper -->

@endsection
