@isset($pipelineChart)
    @include('stats.partials.unit-chart', [
        'heading' => 'Proposal by submission deadline year',
        'unitChart' => $pipelineChart,
        'badge' => 'All years',
        'note' => 'Each proposal is counted once. Sent proposals without a recorded funder decision are shown as awaiting decision.',
    ])
    @include('stats.partials.unit-chart', [
        'heading' => 'Success rate by funding agency',
        'unitChart' => $agencySuccessChart,
        'badge' => $fromYear,
        'note' => $agencySuccessChart->get('labels') === []
            ? 'No submitted proposals for this deadline year.'
            : 'Success rate is grants divided by recorded decisions (granted or rejected). Agencies awaiting all decisions have no rate.',
    ])
@endisset
