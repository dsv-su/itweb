@extends('layouts.app')
@section('content')
    @nocache('dsvheader')
    <!-- PP header -->
    @include('pp.partials.header')

    @include('pp.partials.breadcrumb')

    @include('pp.partials.flashmessage')

    @include('stats.partials.tabs')

    <section class="bg-white dark:bg-gray-900">
        <div class="max-w-6xl px-4 py-8 mx-auto lg:py-16">
            @include('stats.partials.heading', ['title' => isset($pipelineChart) ? 'Proposal outcomes' : 'Proposal stats are unavailable'])

            <div class="mt-8 space-y-8">
                @include('stats.partials.outcome-charts')
            </div>
        </div>
    </section>
@endsection
