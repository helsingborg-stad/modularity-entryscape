@if ($hasContent)
    <!-- Mountpoint -->
    @if(($entryscapeViewtype ?? '') === 'single')
        <div data-entryscape="datasetView"></div>
    @else
        <div data-entryscape="datasetFacetSearchLayout" data-entryscape-include-data-preview="false"></div>
    @endif

    <!-- Scripts -->
    <script src="https://static.entryscape.com/blocks/0.20/ext/opendata-sv.js"></script>

    <!-- Config -->
    <script>
        window.__entryscape_config = (window.__entryscape_config || []).concat([{
            block: 'config',
            entrystore: '{{$entryscapeStore}}/store',
            context: '{{ $entryscapeContextId ?? '' }}',
            clicks: {
                dataset: '/{{$entryscapeClickUrl}}/'
            },
            blocks: [
                {
                    block: 'datasetView',
                    extends: 'template',
                    clickExpand: false,
                    filterPredicates:'dcterms:title,dcterms:description',
                    htemplate: '{!! $templates->datasetView !!}',
                },
                {
                    block: 'datasetFacetSearchLayout',
                    extends: 'template',
                    includeExtras: false,
                    includeVisualizations: false,
                    includeDataPreview: false,
                    template: '{!! $templates->facetSearchLayout !!}',
                },
                {
                    block: 'datasetResults',
                    extends: 'results',
                    use: 'datasetlist',
                    live: 'polite',
                    templateFilter: '{!! $templates->filteredResults !!}',
                    templateNoFilter: '{!! $templates->results !!}',
                },
                {
                    block: 'datasetList',
                    extends: 'searchList',
                    rdftype: 'dcat:Dataset',
                    facets: true,
                    namedclick: 'dataset',
                    limit: '10',
                    hl: '2',
                    registry: false,
                    initsearch: true,
                    includeExtras: false,
                    includeVisualizations: false,
                    includeDataPreview: false,
                    includeIndicators: false,
                    dependencyproperties: 'dcterms:publisher',
                    listplaceholder: '{!! $templates->notice !!}',
                    expandTooltip: '{{$lang->moreInfo}}',
                    unexpandTooltip: '{{$lang->lessInfo}}',
                    clickExpand: false,
                    define: 'datasetlist',
                    filterPredicates: 'dcterms:title,dcterms:description,dcterms:publisher,dcat:theme,dcat:keyword',
                    rowhead: '{!! $templates->rowHead !!}',
                    rowexpand: ' ',
                    listbody: '{!! $templates->listBody !!}',
                    layout: 'raw'
                },
                {
                    block: 'facets_translated',
                    extends: 'facets',
                    showmore: '{{$lang->showMore}}',
                    showless: '{{$lang->showLess}}',
                },
                {
                    block: 'previewTable',
                    extends: 'viewMetadata',
                    template: '{!! $templates->preview !!}'
                }
            ]
        }]);
    </script>

    <script src="https://static.entryscape.com/blocks/0.20/app.js"></script>
@elseif ($canEditModules ?? false)
    @notice([
        'type' => 'info',
        'message' => [
            'title' => $lang->configurationTitle,
            'text' => $lang->configurationMessage,
        ],
        'icon' => ['name' => 'info'],
    ])
    @endnotice
@endif
